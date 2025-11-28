<?php
/**
 * All Pages Listing
 * Personal Wiki CMS
 */

require_once 'config/config.php';
require_once 'includes/auth.php';
require_once 'includes/pages.php';

// Require login
requireLogin();

$page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$limit = PAGES_PER_PAGE;
$offset = ($page - 1) * $limit;

// Get user's pages
$userPages = getUserPages(getCurrentUserId(), $limit, $offset);

// Get total count for pagination
$totalPages = fetchOne(
    "SELECT COUNT(*) as count FROM pages WHERE user_id = ?",
    [getCurrentUserId()]
)['count'];

$totalPageCount = ceil($totalPages / $limit);

$pageTitle = 'All Pages - ' . APP_NAME;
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

        <div class="pages-listing">
            <div class="pages-header">
                <h2>All Pages</h2>
                <div class="pages-stats">
                    <span><?php echo $totalPages; ?> page<?php echo $totalPages != 1 ? 's' : ''; ?> total</span>
                </div>
            </div>
            
            <?php if (empty($userPages)): ?>
                <div class="empty-state">
                    <h3>No pages found</h3>
                    <p>You haven't created any pages yet.</p>
                    <a href="edit.php" class="btn btn-primary">Create Your First Page</a>
                </div>
            <?php else: ?>
                <div class="page-list">
                    <?php foreach ($userPages as $userPage): ?>
                        <div class="page-item">
                            <h3>
                                <a href="view.php?slug=<?php echo urlencode($userPage['slug']); ?>">
                                    <?php echo htmlspecialchars($userPage['title']); ?>
                                </a>
                            </h3>
                            
                            <div class="page-meta">
                                <span>Created: <?php echo date('M j, Y', strtotime($userPage['created_at'])); ?></span>
                                <?php if ($userPage['updated_at'] != $userPage['created_at']): ?>
                                    <span>Updated: <?php echo date('M j, Y g:i A', strtotime($userPage['updated_at'])); ?></span>
                                <?php endif; ?>
                            </div>
                            
                            <div class="page-actions">
                                <a href="view.php?slug=<?php echo urlencode($userPage['slug']); ?>">View</a>
                                <a href="edit.php?id=<?php echo $userPage['id']; ?>">Edit</a>
                                <a href="delete.php?id=<?php echo $userPage['id']; ?>" 
                                   onclick="return confirm('Are you sure you want to delete this page?')">Delete</a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
                
                <?php if ($totalPageCount > 1): ?>
                    <div class="pagination">
                        <?php if ($page > 1): ?>
                            <a href="?page=<?php echo $page - 1; ?>" class="btn btn-secondary">← Previous</a>
                        <?php endif; ?>
                        
                        <span class="page-info">
                            Page <?php echo $page; ?> of <?php echo $totalPageCount; ?>
                        </span>
                        
                        <?php if ($page < $totalPageCount): ?>
                            <a href="?page=<?php echo $page + 1; ?>" class="btn btn-secondary">Next →</a>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            <?php endif; ?>
            
            <div class="back-link">
                <a href="index.php">← Back to Dashboard</a>
            </div>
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

