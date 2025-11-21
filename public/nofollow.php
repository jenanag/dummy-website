<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NoFollow Test Page</title>
    <link rel="stylesheet" href="/style.css">
</head>
<body>
    <div class="container">
        <h1>NoFollow Test Page</h1>
        
        <nav>
            <ul>
                <li><a href="/index.php">Home</a></li>
            </ul>
        </nav>

        <p>This page contains links with rel="nofollow" attribute.</p>

        <div class="hybrid-flex">
            <a href="/hidden.php" rel="nofollow">NoFollow Link 1</a>
            <a href="/offscreen.php" rel="nofollow">NoFollow Link 2</a>
            <a href="/external-site.com" rel="nofollow">External NoFollow</a>
        </div>

        <p>Regular link (should be followed):</p>
        <a href="/index.php">Back to Home</a>

        <footer>
            <p>&copy; <?php echo date('Y'); ?> Nuclear Test Site</p>
        </footer>
    </div>
</body>
</html>

