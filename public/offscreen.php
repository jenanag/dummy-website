<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Offscreen Elements Test</title>
    <link rel="stylesheet" href="/style.css">
</head>
<body>
    <div class="container">
        <h1>Offscreen Elements Test</h1>
        
        <nav>
            <ul>
                <li><a href="/index.php">Home</a></li>
            </ul>
        </nav>

        <p>This page contains offscreen elements positioned far outside the viewport:</p>

        <!-- Offscreen left -->
        <div style="position: absolute; left: -10000px;">
            <a href="/offscreen1.php">Offscreen Left Link</a>
        </div>

        <!-- Offscreen top -->
        <div style="position: absolute; top: -10000px;">
            <a href="/offscreen2.php">Offscreen Top Link</a>
        </div>

        <!-- Offscreen right -->
        <div style="position: absolute; right: -10000px;">
            <a href="/offscreen3.php">Offscreen Right Link</a>
        </div>

        <!-- Canvas link -->
        <div class="canvas-container">
            <canvas data-link="/canvas-secret.php" data-text="Offscreen Canvas"></canvas>
        </div>

        <!-- MutationObserver -->
        <div id="mutation-target" class="nested"></div>

        <p>Visible link:</p>
        <a href="/index.php">Back to Home</a>

        <footer>
            <p>&copy; <?php echo date('Y'); ?> Nuclear Test Site</p>
        </footer>
    </div>

    <script src="/js/nuclear.js"></script>
</body>
</html>

