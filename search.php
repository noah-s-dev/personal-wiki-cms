<?php
/**
 * Advanced Search Page
 * Personal Wiki CMS
 */

require_once 'config/config.php';
require_once 'includes/auth.php';
require_once 'includes/pages.php';

// Require login
requireLogin();

$searchQuery = '';
$searchResults = [];
$searchPerformed = false;

// Handle search
if (isset($_GET['q']) && !empty(trim($_GET['q']))) {
    $searchQuery = sanitizeInput($_GET['q']);
    $searchResults = searchPages($searchQuery, getCurrentUserId(), 50);
    $searchPerformed = true;
}

$pageTitle = 'Search - ' . APP_NAME;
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
                <a href="edit.php" class="btn btn-primary">New Page</a>
                <a href="logout.php" class="btn btn-secondary">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="search-page">
            <div class="search-header">
                <h2>Search Your Wiki</h2>
                <p>Find pages by title or content keywords</p>
            </div>
            
            <form method="GET" action="" class="search-form">
                <div class="search-input-group">
                    <input type="text" name="q" placeholder="Enter search terms..." 
                           value="<?php echo htmlspecialchars($searchQuery); ?>" 
                           class="search-input" autofocus>
                    <button type="submit" class="btn btn-primary">Search</button>
                </div>
            </form>
            
            <?php if ($searchPerformed): ?>
                <div class="search-results">
                    <div class="results-header">
                        <h3>Search Results for "<?php echo htmlspecialchars($searchQuery); ?>"</h3>
                        <span class="results-count">
                            <?php echo count($searchResults); ?> result<?php echo count($searchResults) != 1 ? 's' : ''; ?> found
                        </span>
                    </div>
                    
                    <?php if (empty($searchResults)): ?>
                        <div class="no-results">
                            <h4>No pages found</h4>
                            <p>No pages match your search criteria. Try:</p>
                            <ul>
                                <li>Using different keywords</li>
                                <li>Checking your spelling</li>
                                <li>Using more general terms</li>
                            </ul>
                            <p><a href="edit.php?title=<?php echo urlencode($searchQuery); ?>">Create a new page titled "<?php echo htmlspecialchars($searchQuery); ?>"</a></p>
                        </div>
                    <?php else: ?>
                        <div class="results-list">
                            <?php foreach ($searchResults as $result): ?>
                                <div class="result-item">
                                    <h4>
                                        <a href="view.php?slug=<?php echo urlencode($result['slug']); ?>">
                                            <?php 
                                            // Highlight search terms in title
                                            $highlightedTitle = preg_replace(
                                                '/(' . preg_quote($searchQuery, '/') . ')/i',
                                                '<mark>$1</mark>',
                                                htmlspecialchars($result['title'])
                                            );
                                            echo $highlightedTitle;
                                            ?>
                                        </a>
                                    </h4>
                                    
                                    <div class="result-excerpt">
                                        <?php 
                                        // Highlight search terms in excerpt
                                        $excerpt = $result['excerpt'];
                                        $highlightedExcerpt = preg_replace(
                                            '/(' . preg_quote($searchQuery, '/') . ')/i',
                                            '<mark>$1</mark>',
                                            htmlspecialchars($excerpt)
                                        );
                                        echo $highlightedExcerpt;
                                        ?>...
                                    </div>
                                    
                                    <div class="result-meta">
                                        <span>Updated: <?php echo date('M j, Y g:i A', strtotime($result['updated_at'])); ?></span>
                                        <a href="edit.php?id=<?php echo $result['id']; ?>">Edit</a>
                                        <a href="view.php?slug=<?php echo urlencode($result['slug']); ?>">View</a>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            <?php else: ?>
                <div class="search-tips">
                    <h3>Search Tips</h3>
                    <ul>
                        <li><strong>Simple search:</strong> Enter any word or phrase to find pages containing that text</li>
                        <li><strong>Title priority:</strong> Pages with matching titles appear first in results</li>
                        <li><strong>Content search:</strong> Search looks through both page titles and content</li>
                        <li><strong>Case insensitive:</strong> Search is not case sensitive</li>
                    </ul>
                    
                    <div class="quick-links">
                        <h4>Quick Links</h4>
                        <ul>
                            <li><a href="index.php">← Back to Dashboard</a></li>
                            <li><a href="pages.php">Browse All Pages</a></li>
                            <li><a href="edit.php">Create New Page</a></li>
                        </ul>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
    
    <script>
        // Focus search input and select text if there's a query
        const searchInput = document.querySelector('.search-input');
        if (searchInput.value) {
            searchInput.select();
        }
        
        // Add keyboard shortcut for search (Ctrl+K or Cmd+K)
        document.addEventListener('keydown', function(e) {
            if ((e.ctrlKey || e.metaKey) && e.key === 'k') {
                e.preventDefault();
                searchInput.focus();
                searchInput.select();
            }
        });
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

