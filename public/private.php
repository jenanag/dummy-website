<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Private Page - Allowed</title>
    <link rel="stylesheet" href="/style.css">
</head>
<body>
    <div class="container">
        <h1>Private Page (Allowed in robots.txt)</h1>
        
        <nav>
            <ul>
                <li><a href="/index.php">Home</a></li>
                <li><a href="/sitemap.xml">Sitemap</a></li>
            </ul>
        </nav>

        <p>This is a private page that is explicitly allowed in robots.txt.</p>
        <p>Crawlers should be able to access this content.</p>

        <div class="hybrid-flex">
            <a href="/index.php">Back to Home</a>
            <a href="/noindex.php">Visit NoIndex Page</a>
        </div>

        <footer>
            <p>&copy; <?php echo date('Y'); ?> Nuclear Test Site</p>
        </footer>
    </div>
</body>
</html>

