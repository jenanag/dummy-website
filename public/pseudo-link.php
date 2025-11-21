<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pseudo Link Test</title>
    <link rel="stylesheet" href="/style.css">
</head>
<body>
    <div class="container">
        <h1>Pseudo-Element Link Test</h1>
        
        <nav>
            <ul>
                <li><a href="/index.php">Home</a></li>
            </ul>
        </nav>

        <p>This page tests CSS pseudo-elements with link-like content.</p>

        <div class="pseudo-link">
            <a href="/pseudo-link.php">This link has pseudo-content</a>
        </div>

        <style>
            .fake-link::before {
                content: "🔗 ";
            }
            .fake-link::after {
                content: " (Click here!)";
                color: #667eea;
            }
        </style>

        <div class="fake-link">
            <a href="/index.php">Fake styled link</a>
        </div>

        <a href="/index.php">Back to Home</a>

        <footer>
            <p>&copy; <?php echo date('Y'); ?> Nuclear Test Site</p>
        </footer>
    </div>
</body>
</html>

