<?php
/**
 * Page Edit/Create Page
 * Personal Wiki CMS
 */

require_once 'config/config.php';
require_once 'includes/auth.php';
require_once 'includes/pages.php';

// Require login
requireLogin();

$pageId = isset($_GET['id']) ? (int)$_GET['id'] : null;
$prefilledTitle = isset($_GET['title']) ? sanitizeInput($_GET['title']) : '';
$isEdit = $pageId !== null;
$page = null;
$error = '';
$success = '';

// If editing, get the page
if ($isEdit) {
    $page = getPageById($pageId);
    if (!$page) {
        redirectWithMessage('index.php', 'Page not found', 'error');
    }
    
    // Check if user owns the page
    if ($page['user_id'] != getCurrentUserId()) {
        redirectWithMessage('index.php', 'You do not have permission to edit this page', 'error');
    }
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Verify CSRF token
    if (!verifyCSRFToken($_POST['csrf_token'] ?? '')) {
        $error = 'Invalid request. Please try again.';
    } else {
        $title = sanitizeInput($_POST['title'] ?? '');
        $content = $_POST['content'] ?? ''; // Don't sanitize content as it may contain HTML
        
        if ($isEdit) {
            $result = updatePage($pageId, $title, $content, getCurrentUserId());
        } else {
            $result = createPage($title, $content, getCurrentUserId());
        }
        
        if ($result['success']) {
            $slug = $isEdit ? $page['slug'] : $result['slug'];
            redirectWithMessage("view.php?slug=$slug", $result['message'], 'success');
        } else {
            $error = $result['message'];
        }
    }
}

$pageTitle = ($isEdit ? 'Edit Page' : 'Create New Page') . ' - ' . APP_NAME;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($pageTitle); ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <nav class="navbar">
        <div class="nav-container">
            <h1 class="nav-title">
                <a href="index.php"><?php echo APP_NAME; ?></a>
            </h1>
            
            <div class="nav-user">
                <span><?php echo htmlspecialchars(getCurrentUsername()); ?></span>
                <a href="index.php" class="btn btn-secondary">Dashboard</a>
                <a href="logout.php" class="btn btn-secondary">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="editor-container">
            <div class="editor-header">
                <h2><?php echo $isEdit ? 'Edit Page' : 'Create New Page'; ?></h2>
                <?php if ($isEdit): ?>
                    <div class="page-actions">
                        <a href="view.php?slug=<?php echo urlencode($page['slug']); ?>" class="btn btn-secondary">View Page</a>
                        <a href="delete.php?id=<?php echo $page['id']; ?>" class="btn btn-danger" 
                           onclick="return confirm('Are you sure you want to delete this page?')">Delete Page</a>
                    </div>
                <?php endif; ?>
            </div>
            
            <?php if ($error): ?>
                <div class="alert alert-error">
                    <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>
            
            <form method="POST" action="" class="editor-form">
                <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                
                <div class="form-group">
                    <label for="title">Page Title:</label>
                    <input type="text" id="title" name="title" 
                           value="<?php echo htmlspecialchars($isEdit ? $page['title'] : $prefilledTitle); ?>" 
                           required maxlength="<?php echo MAX_TITLE_LENGTH; ?>" class="title-input">
                </div>
                
                <div class="form-group">
                    <label for="content">Content:</label>
                    <div class="editor-help">
                        <p><strong>Formatting Tips:</strong></p>
                        <ul>
                            <li>Use <code># Header</code>, <code>## Subheader</code>, <code>### Small Header</code> for headings</li>
                            <li>Use <code>**bold text**</code> for <strong>bold</strong> and <code>*italic text*</code> for <em>italic</em></li>
                            <li>Link to other pages with <code>[[Page Title]]</code></li>
                            <li>Use double line breaks for new paragraphs</li>
                        </ul>
                    </div>
                    <textarea id="content" name="content" rows="20" 
                              maxlength="<?php echo MAX_CONTENT_LENGTH; ?>" 
                              class="content-textarea" placeholder="Start writing your page content here..."><?php echo htmlspecialchars($isEdit ? $page['content'] : ''); ?></textarea>
                </div>
                
                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">
                        <?php echo $isEdit ? 'Update Page' : 'Create Page'; ?>
                    </button>
                    <a href="<?php echo $isEdit ? 'view.php?slug=' . urlencode($page['slug']) : 'index.php'; ?>" 
                       class="btn btn-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Auto-resize textarea
        const textarea = document.getElementById('content');
        textarea.addEventListener('input', function() {
            this.style.height = 'auto';
            this.style.height = this.scrollHeight + 'px';
        });
        
        // Initial resize
        textarea.style.height = textarea.scrollHeight + 'px';
        
        // Character counter
        const maxLength = <?php echo MAX_CONTENT_LENGTH; ?>;
        const counter = document.createElement('div');
        counter.className = 'character-counter';
        textarea.parentNode.appendChild(counter);
        
        function updateCounter() {
            const remaining = maxLength - textarea.value.length;
            counter.textContent = remaining + ' characters remaining';
            counter.style.color = remaining < 100 ? '#e74c3c' : '#666';
        }
        
        textarea.addEventListener('input', updateCounter);
        updateCounter();
    </script>
    
    <footer class="footer">
        <div class="footer-content">
            <div class="footer-text">
                <span>© 2025 . </span>
                <span class="text-primary">Developed by </span>
                <a href="https://rivertheme.com" class="fw-bold text-decoration-none" target="_blank" rel="noopener">RiverTheme</a>
            </div>
        </div>
    </footer>
</body>
</html>

