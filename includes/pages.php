<?php
/**
 * Page Management Functions
 * Personal Wiki CMS
 */

require_once dirname(__DIR__) . '/config/config.php';

/**
 * Create a new page
 * @param string $title
 * @param string $content
 * @param int $userId
 * @return array Result with success status and message
 */
function createPage($title, $content, $userId) {
    // Validate input
    $errors = validatePageInput($title, $content);
    if (!empty($errors)) {
        return ['success' => false, 'message' => implode(', ', $errors)];
    }
    
    $slug = generateSlug($title);
    
    // Check if slug already exists
    $existingPage = fetchOne("SELECT id FROM pages WHERE slug = ?", [$slug]);
    if ($existingPage) {
        // Generate unique slug by appending number
        $counter = 1;
        $originalSlug = $slug;
        while ($existingPage) {
            $slug = $originalSlug . '-' . $counter;
            $existingPage = fetchOne("SELECT id FROM pages WHERE slug = ?", [$slug]);
            $counter++;
        }
    }
    
    try {
        executeQuery(
            "INSERT INTO pages (title, slug, content, user_id) VALUES (?, ?, ?, ?)",
            [$title, $slug, $content, $userId]
        );
        
        return ['success' => true, 'message' => 'Page created successfully', 'slug' => $slug];
    } catch (PDOException $e) {
        error_log("Page creation error: " . $e->getMessage());
        return ['success' => false, 'message' => 'Failed to create page. Please try again.'];
    }
}

/**
 * Update an existing page
 * @param int $pageId
 * @param string $title
 * @param string $content
 * @param int $userId
 * @return array Result with success status and message
 */
function updatePage($pageId, $title, $content, $userId) {
    // Validate input
    $errors = validatePageInput($title, $content);
    if (!empty($errors)) {
        return ['success' => false, 'message' => implode(', ', $errors)];
    }
    
    // Check if page exists and user owns it
    $page = fetchOne("SELECT id, user_id FROM pages WHERE id = ?", [$pageId]);
    if (!$page) {
        return ['success' => false, 'message' => 'Page not found'];
    }
    
    if ($page['user_id'] != $userId) {
        return ['success' => false, 'message' => 'You do not have permission to edit this page'];
    }
    
    try {
        executeQuery(
            "UPDATE pages SET title = ?, content = ?, updated_at = CURRENT_TIMESTAMP WHERE id = ?",
            [$title, $content, $pageId]
        );
        
        return ['success' => true, 'message' => 'Page updated successfully'];
    } catch (PDOException $e) {
        error_log("Page update error: " . $e->getMessage());
        return ['success' => false, 'message' => 'Failed to update page. Please try again.'];
    }
}

/**
 * Delete a page
 * @param int $pageId
 * @param int $userId
 * @return array Result with success status and message
 */
function deletePage($pageId, $userId) {
    // Check if page exists and user owns it
    $page = fetchOne("SELECT id, user_id, title FROM pages WHERE id = ?", [$pageId]);
    if (!$page) {
        return ['success' => false, 'message' => 'Page not found'];
    }
    
    if ($page['user_id'] != $userId) {
        return ['success' => false, 'message' => 'You do not have permission to delete this page'];
    }
    
    try {
        executeQuery("DELETE FROM pages WHERE id = ?", [$pageId]);
        return ['success' => true, 'message' => 'Page deleted successfully'];
    } catch (PDOException $e) {
        error_log("Page deletion error: " . $e->getMessage());
        return ['success' => false, 'message' => 'Failed to delete page. Please try again.'];
    }
}

/**
 * Get a page by slug
 * @param string $slug
 * @return array|false
 */
function getPageBySlug($slug) {
    return fetchOne(
        "SELECT p.*, u.username FROM pages p 
         JOIN users u ON p.user_id = u.id 
         WHERE p.slug = ?",
        [$slug]
    );
}

/**
 * Get a page by ID
 * @param int $pageId
 * @return array|false
 */
function getPageById($pageId) {
    return fetchOne(
        "SELECT p.*, u.username FROM pages p 
         JOIN users u ON p.user_id = u.id 
         WHERE p.id = ?",
        [$pageId]
    );
}

/**
 * Get all pages for a user
 * @param int $userId
 * @param int $limit
 * @param int $offset
 * @return array
 */
function getUserPages($userId, $limit = 20, $offset = 0) {
    return fetchAll(
        "SELECT id, title, slug, created_at, updated_at 
         FROM pages 
         WHERE user_id = ? 
         ORDER BY updated_at DESC 
         LIMIT ? OFFSET ?",
        [$userId, $limit, $offset]
    );
}

/**
 * Get recent pages for a user
 * @param int $userId
 * @param int $limit
 * @return array
 */
function getRecentPages($userId, $limit = 10) {
    return fetchAll(
        "SELECT id, title, slug, updated_at 
         FROM pages 
         WHERE user_id = ? 
         ORDER BY updated_at DESC 
         LIMIT ?",
        [$userId, $limit]
    );
}

/**
 * Search pages by title and content
 * @param string $query
 * @param int $userId
 * @param int $limit
 * @return array
 */
function searchPages($query, $userId, $limit = 20) {
    $searchTerm = '%' . $query . '%';
    return fetchAll(
        "SELECT id, title, slug, 
                SUBSTRING(content, 1, 200) as excerpt,
                created_at, updated_at
         FROM pages 
         WHERE user_id = ? AND (title LIKE ? OR content LIKE ?)
         ORDER BY 
            CASE WHEN title LIKE ? THEN 1 ELSE 2 END,
            updated_at DESC
         LIMIT ?",
        [$userId, $searchTerm, $searchTerm, $searchTerm, $limit]
    );
}

/**
 * Validate page input
 * @param string $title
 * @param string $content
 * @return array Array of validation errors
 */
function validatePageInput($title, $content) {
    $errors = [];
    
    // Title validation
    if (empty(trim($title))) {
        $errors[] = 'Title is required';
    } elseif (strlen($title) > MAX_TITLE_LENGTH) {
        $errors[] = 'Title must be less than ' . MAX_TITLE_LENGTH . ' characters';
    }
    
    // Content validation
    if (strlen($content) > MAX_CONTENT_LENGTH) {
        $errors[] = 'Content must be less than ' . MAX_CONTENT_LENGTH . ' characters';
    }
    
    return $errors;
}

/**
 * Process internal links in content
 * @param string $content
 * @param int $userId
 * @return string Processed content with HTML links
 */
function processInternalLinks($content, $userId) {
    // Pattern to match [[Page Title]] syntax
    $pattern = '/\[\[([^\]]+)\]\]/';
    
    return preg_replace_callback($pattern, function($matches) use ($userId) {
        $linkText = trim($matches[1]);
        $slug = generateSlug($linkText);
        
        // Check if target page exists
        $targetPage = fetchOne(
            "SELECT id, title FROM pages WHERE slug = ? AND user_id = ?",
            [$slug, $userId]
        );
        
        if ($targetPage) {
            // Page exists, create link
            return '<a href="view.php?slug=' . urlencode($slug) . '" class="internal-link">' . 
                   htmlspecialchars($linkText) . '</a>';
        } else {
            // Page doesn't exist, create link to create it
            return '<a href="edit.php?title=' . urlencode($linkText) . '" class="internal-link missing">' . 
                   htmlspecialchars($linkText) . '</a>';
        }
    }, $content);
}

/**
 * Convert markdown-style formatting to HTML
 * @param string $content
 * @return string
 */
function formatContent($content) {
    // Basic markdown-style formatting
    $content = htmlspecialchars($content);
    
    // Headers
    $content = preg_replace('/^### (.+)$/m', '<h3>$1</h3>', $content);
    $content = preg_replace('/^## (.+)$/m', '<h2>$1</h2>', $content);
    $content = preg_replace('/^# (.+)$/m', '<h1>$1</h1>', $content);
    
    // Bold and italic
    $content = preg_replace('/\*\*(.+?)\*\*/', '<strong>$1</strong>', $content);
    $content = preg_replace('/\*(.+?)\*/', '<em>$1</em>', $content);
    
    // Line breaks
    $content = nl2br($content);
    
    return $content;
}
?>

