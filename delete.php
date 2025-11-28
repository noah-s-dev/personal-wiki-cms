<?php
/**
 * Page Delete Handler
 * Personal Wiki CMS
 */

require_once 'config/config.php';
require_once 'includes/auth.php';
require_once 'includes/pages.php';

// Require login
requireLogin();

$pageId = isset($_GET['id']) ? (int)$_GET['id'] : null;
if (!$pageId) {
    redirectWithMessage('index.php', 'Invalid page ID', 'error');
}

// Get the page to verify ownership
$page = getPageById($pageId);
if (!$page) {
    redirectWithMessage('index.php', 'Page not found', 'error');
}

if ($page['user_id'] != getCurrentUserId()) {
    redirectWithMessage('index.php', 'You do not have permission to delete this page', 'error');
}

// Handle POST request for actual deletion
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Verify CSRF token
    if (!verifyCSRFToken($_POST['csrf_token'] ?? '')) {
        redirectWithMessage('index.php', 'Invalid request. Please try again.', 'error');
    }
    
    $result = deletePage($pageId, getCurrentUserId());
    if ($result['success']) {
        redirectWithMessage('index.php', $result['message'], 'success');
    } else {
        redirectWithMessage('view.php?slug=' . urlencode($page['slug']), $result['message'], 'error');
    }
}

$pageTitle = 'Delete Page - ' . APP_NAME;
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
        <div class="delete-confirmation">
            <h2>Delete Page</h2>
            
            <div class="alert alert-warning">
                <strong>Warning:</strong> This action cannot be undone.
            </div>
            
            <div class="page-preview">
                <h3><?php echo htmlspecialchars($page['title']); ?></h3>
                <p class="page-meta">
                    Created: <?php echo date('M j, Y g:i A', strtotime($page['created_at'])); ?>
                    <?php if ($page['updated_at'] != $page['created_at']): ?>
                        | Updated: <?php echo date('M j, Y g:i A', strtotime($page['updated_at'])); ?>
                    <?php endif; ?>
                </p>
                <div class="content-preview">
                    <?php echo nl2br(htmlspecialchars(substr($page['content'], 0, 300))); ?>
                    <?php if (strlen($page['content']) > 300): ?>
                        <span class="truncated">...</span>
                    <?php endif; ?>
                </div>
            </div>
            
            <p>Are you sure you want to delete this page? This action cannot be undone.</p>
            
            <form method="POST" action="" class="delete-form">
                <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                
                <div class="form-actions">
                    <button type="submit" class="btn btn-danger">Yes, Delete Page</button>
                    <a href="view.php?slug=<?php echo urlencode($page['slug']); ?>" class="btn btn-secondary">Cancel</a>
                </div>
            </form>
        </div>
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

