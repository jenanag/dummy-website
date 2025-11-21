<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hybrid Layout 1</title>
    <link rel="stylesheet" href="/style.css">
</head>
<body>
    <div class="container">
        <h1 class="rotate-15">Hybrid Layout Page 1</h1>
        
        <nav>
            <ul>
                <li><a href="/index.php">Home</a></li>
                <li><a href="/hybrid2.php">Hybrid 2</a></li>
            </ul>
        </nav>

        <p>This page combines Grid, Flexbox, and Table display modes.</p>

        <!-- Grid Layout -->
        <div class="hybrid-grid">
            <div class="chaos-item"><a href="/svg-link.php">SVG</a></div>
            <div class="chaos-item"><a href="/canvas-secret.php">Canvas</a></div>
            <div class="chaos-item"><a href="/math-link.php">Math</a></div>
            <div class="chaos-item"><a href="/shadow-link.php">Shadow</a></div>
        </div>

        <!-- Flexbox Layout -->
        <div class="hybrid-flex">
            <a href="/vertical-link.php">Vertical</a>
            <a href="/sideways-link.php">Sideways</a>
            <a href="/rtl-test.php">RTL</a>
        </div>

        <!-- Table Layout -->
        <div class="hybrid-table">
            <div class="hybrid-table-row">
                <div class="hybrid-table-cell"><a href="/pagination/page1.php">Page 1</a></div>
                <div class="hybrid-table-cell"><a href="/pagination/page2.php">Page 2</a></div>
            </div>
        </div>

        <!-- Shadow DOM -->
        <div class="shadow-host" id="hybrid1-shadow"></div>

        <!-- Canvas -->
        <div class="canvas-container">
            <canvas data-link="/hybrid2.php" data-text="Go to Hybrid 2"></canvas>
        </div>

        <a href="/index.php">Back to Home</a>

        <footer>
            <p>&copy; <?php echo date('Y'); ?> Nuclear Test Site</p>
        </footer>
    </div>

    <script src="/js/nuclear.js"></script>
</body>
</html>

