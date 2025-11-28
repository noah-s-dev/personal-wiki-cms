<?php
/**
 * Main Dashboard Page
 * Personal Wiki CMS
 */

require_once 'config/config.php';
require_once 'includes/auth.php';
require_once 'includes/pages.php';

// Require login
requireLogin();

// Update last activity
updateLastActivity();

// Get recent pages
$recentPages = getRecentPages(getCurrentUserId(), 10);

// Handle search
$searchResults = [];
$searchQuery = '';
if (isset($_GET['search']) && !empty(trim($_GET['search']))) {
    $searchQuery = sanitizeInput($_GET['search']);
    $searchResults = searchPages($searchQuery, getCurrentUserId(), 20);
}

$pageTitle = APP_NAME . ' - Dashboard';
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
                <form method="GET" action="">
                    <input type="text" name="search" placeholder="Search pages..." 
                           value="<?php echo htmlspecialchars($searchQuery); ?>">
                    <button type="submit">Search</button>
                </form>
            </div>
            
            <div class="nav-user">
                <span>Welcome, <?php echo htmlspecialchars(getCurrentUsername()); ?></span>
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

        <?php if ($searchQuery): ?>
            <div class="search-results">
                <h2>Search Results for "<?php echo htmlspecialchars($searchQuery); ?>"</h2>
                
                <?php if (empty($searchResults)): ?>
                    <p>No pages found matching your search.</p>
                    <p><a href="edit.php?title=<?php echo urlencode($searchQuery); ?>">Create a new page titled "<?php echo htmlspecialchars($searchQuery); ?>"</a></p>
                <?php else: ?>
                    <div class="page-list">
                        <?php foreach ($searchResults as $page): ?>
                            <div class="page-item">
                                <h3><a href="view.php?slug=<?php echo urlencode($page['slug']); ?>"><?php echo htmlspecialchars($page['title']); ?></a></h3>
                                <p class="page-excerpt"><?php echo htmlspecialchars($page['excerpt']); ?>...</p>
                                <div class="page-meta">
                                    <span>Updated: <?php echo date('M j, Y g:i A', strtotime($page['updated_at'])); ?></span>
                                    <a href="edit.php?id=<?php echo $page['id']; ?>">Edit</a>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
                
                <p><a href="index.php">← Back to Dashboard</a></p>
            </div>
        <?php else: ?>
            <div class="dashboard">
                <div class="dashboard-header">
                    <h2>Your Personal Wiki</h2>
                    <p>Organize your knowledge and ideas in a structured format.</p>
                </div>

                <div class="quick-actions">
                    <a href="edit.php" class="action-card">
                        <h3>Create New Page</h3>
                        <p>Start writing a new wiki page</p>
                    </a>
                    
                    <a href="pages.php" class="action-card">
                        <h3>Browse All Pages</h3>
                        <p>View and manage all your pages</p>
                    </a>
                </div>

                <?php if (!empty($recentPages)): ?>
                    <div class="recent-pages">
                        <h3>Recent Pages</h3>
                        <div class="page-list">
                            <?php foreach ($recentPages as $page): ?>
                                <div class="page-item">
                                    <h4><a href="view.php?slug=<?php echo urlencode($page['slug']); ?>"><?php echo htmlspecialchars($page['title']); ?></a></h4>
                                    <div class="page-meta">
                                        <span>Updated: <?php echo date('M j, Y g:i A', strtotime($page['updated_at'])); ?></span>
                                        <a href="edit.php?id=<?php echo $page['id']; ?>">Edit</a>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="empty-state">
                        <h3>Welcome to Your Personal Wiki!</h3>
                        <p>You haven't created any pages yet. Get started by creating your first page.</p>
                        <a href="edit.php" class="btn btn-primary">Create Your First Page</a>
                    </div>
                <?php endif; ?>
            </div>
        <?php endif; ?>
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

