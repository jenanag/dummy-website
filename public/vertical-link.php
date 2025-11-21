<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vertical Writing Mode Test</title>
    <link rel="stylesheet" href="/style.css">
</head>
<body>
    <div class="container">
        <h1>Vertical Writing Mode Test</h1>
        
        <nav>
            <ul>
                <li><a href="/index.php">Home</a></li>
            </ul>
        </nav>

        <p>This page tests vertical-rl writing mode.</p>

        <div style="display: flex; gap: 30px; margin: 30px 0;">
            <div class="vertical-text" style="background: rgba(102, 126, 234, 0.1); padding: 20px;">
                <h2>Vertical Section</h2>
                <p>This text flows vertically from right to left.</p>
                <a href="/vertical-link.php">Vertical Link 1</a>
                <br><br>
                <a href="/sideways-link.php">Sideways Link</a>
                <br><br>
                <a href="/index.php">Home</a>
            </div>

            <div class="vertical-text" style="background: rgba(240, 147, 251, 0.1); padding: 20px;">
                <h3>More Vertical Content</h3>
                <p>Testing crawler handling of rotated text.</p>
                <a href="/rtl-test.php">RTL Test</a>
            </div>
        </div>

        <a href="/index.php">Back to Home</a>

        <footer>
            <p>&copy; <?php echo date('Y'); ?> Nuclear Test Site</p>
        </footer>
    </div>
</body>
</html>

