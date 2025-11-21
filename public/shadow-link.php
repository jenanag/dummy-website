<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shadow DOM Link Test</title>
    <link rel="stylesheet" href="/style.css">
</head>
<body>
    <div class="container">
        <h1>Shadow DOM Link Test</h1>
        
        <nav>
            <ul>
                <li><a href="/index.php">Home</a></li>
            </ul>
        </nav>

        <p>This page tests links embedded within Shadow DOM.</p>

        <div class="shadow-host" id="shadow-link-1"></div>
        <div class="shadow-host" id="shadow-link-2"></div>
        <div class="shadow-host" id="shadow-link-3"></div>

        <a href="/index.php">Back to Home</a>

        <footer>
            <p>&copy; <?php echo date('Y'); ?> Nuclear Test Site</p>
        </footer>
    </div>

    <script src="/js/nuclear.js"></script>
</body>
</html>

