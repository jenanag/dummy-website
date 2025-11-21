<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Base64 Link Test</title>
    <link rel="stylesheet" href="/style.css">
</head>
<body>
    <div class="container">
        <h1>Base64 Encoded Link Test</h1>
        
        <nav>
            <ul>
                <li><a href="/index.php">Home</a></li>
            </ul>
        </nav>

        <p>This page tests Base64 encoded href attributes that are decoded by JavaScript.</p>

        <div class="hybrid-flex">
            <a data-base64-href="L2luZGV4LnBocA==">Decode to Index</a>
            <a data-base64-href="L2hpZGRlbi5waHA=">Decode to Hidden</a>
            <a data-base64-href="L3NlY3JldC5waHA=">Decode to Secret</a>
            <a data-base64-href="L3BhZ2luYXRpb24vcGFnZTEucGhw">Decode to Pagination</a>
        </div>

        <a href="/index.php">Back to Home</a>

        <footer>
            <p>&copy; <?php echo date('Y'); ?> Nuclear Test Site</p>
        </footer>
    </div>

    <script src="/js/nuclear.js"></script>
</body>
</html>

