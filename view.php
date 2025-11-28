<?php
/**
 * Page View Page
 * Personal Wiki CMS
 */

require_once 'config/config.php';
require_once 'includes/auth.php';
require_once 'includes/pages.php';

// Require login
requireLogin();

$slug = isset($_GET['slug']) ? sanitizeInput($_GET['slug']) : '';
if (empty($slug)) {
    redirectWithMessage('index.php', 'Page not found', 'error');
}

// Get the page
$page = getPageBySlug($slug);
if (!$page) {
    redirectWithMessage('index.php', 'Page not found', 'error');
}

// Check if user owns the page
if ($page['user_id'] != getCurrentUserId()) {
    redirectWithMessage('index.php', 'You do not have permission to view this page', 'error');
}

// Process content for display
$formattedContent = formatContent($page['content']);
$processedContent = processInternalLinks($formattedContent, getCurrentUserId());

$pageTitle = htmlspecialchars($page['title']) . ' - ' . APP_NAME;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle; ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <nav class="navbar">
        <div class="nav-container">
            <h1 class="nav-title">
                <a href="index.php"><?php echo APP_NAME; ?></a>
            </h1>
            
            <div class="nav-search">
                <form method="GET" action="index.php">
                    <input type="text" name="search" placeholder="Search pages...">
                    <button type="submit">Search</button>
                </form>
            </div>
            
            <div class="nav-user">
                <span><?php echo htmlspecialchars(getCurrentUsername()); ?></span>
                <a href="edit.php" class="btn btn-primary">New Page</a>
                <a href="logout.php" class="btn btn-secondary">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container">
        <?php
        $flashMessage = getFlashMessage();
        if ($flashMessage):
        ?>
            <div class="alert alert-<?php echo $flashMessage['type']; ?>">
                <?php echo htmlspecialchars($flashMessage['text']); ?>
            </div>
        <?php endif; ?>

        <article class="page-content">
            <header class="page-header">
                <h1 class="page-title"><?php echo htmlspecialchars($page['title']); ?></h1>
                
                <div class="page-meta">
                    <span>Created: <?php echo date('M j, Y g:i A', strtotime($page['created_at'])); ?></span>
                    <?php if ($page['updated_at'] != $page['created_at']): ?>
                        <span>Updated: <?php echo date('M j, Y g:i A', strtotime($page['updated_at'])); ?></span>
                    <?php endif; ?>
                    <span>By: <?php echo htmlspecialchars($page['username']); ?></span>
                </div>
                
                <div class="page-actions">
                    <a href="edit.php?id=<?php echo $page['id']; ?>" class="btn btn-primary">Edit Page</a>
                    <a href="delete.php?id=<?php echo $page['id']; ?>" class="btn btn-danger" 
                       onclick="return confirm('Are you sure you want to delete this page?')">Delete Page</a>
                    <a href="index.php" class="btn btn-secondary">← Back to Dashboard</a>
                </div>
            </header>
            
            <div class="page-body">
                <?php echo $processedContent; ?>
            </div>
        </article>
        
        <aside class="page-sidebar">
            <div class="sidebar-section">
                <h3>Quick Actions</h3>
                <ul>
                    <li><a href="edit.php?id=<?php echo $page['id']; ?>">Edit this page</a></li>
                    <li><a href="edit.php">Create new page</a></li>
                    <li><a href="pages.php">Browse all pages</a></li>
                </ul>
            </div>
            
            <?php
            // Get other recent pages
            $recentPages = getRecentPages(getCurrentUserId(), 6);
            $otherPages = array_filter($recentPages, function($p) use ($page) {
                return $p['id'] != $page['id'];
            });
            ?>
            
            <?php if (!empty($otherPages)): ?>
                <div class="sidebar-section">
                    <h3>Recent Pages</h3>
                    <ul>
                        <?php foreach (array_slice($otherPages, 0, 5) as $recentPage): ?>
                            <li>
                                <a href="view.php?slug=<?php echo urlencode($recentPage['slug']); ?>">
                                    <?php echo htmlspecialchars($recentPage['title']); ?>
                                </a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>
        </aside>
    </div>
    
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

