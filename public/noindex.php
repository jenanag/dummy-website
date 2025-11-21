<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title>NoIndex Test Page</title>
    <link rel="stylesheet" href="/style.css">
</head>
<body>
    <div class="container">
        <h1>NoIndex Test Page</h1>
        
        <nav>
            <ul>
                <li><a href="/index.php">Home</a></li>
            </ul>
        </nav>

        <p>This page has a meta robots noindex tag.</p>
        <p>Search engines should not index this page.</p>

        <div class="hybrid-flex">
            <a href="/index.php">Back to Home</a>
            <a href="/private.php">Visit Private Page</a>
        </div>

        <footer>
            <p>&copy; <?php echo date('Y'); ?> Nuclear Test Site</p>
        </footer>
    </div>
</body>
</html>

