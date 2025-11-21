<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Canvas Secret Page</title>
    <link rel="stylesheet" href="/style.css">
</head>
<body>
    <div class="container">
        <h1>🎨 Canvas Secret Page</h1>
        
        <nav>
            <ul>
                <li><a href="/index.php">Home</a></li>
            </ul>
        </nav>

        <p>This page tests Canvas-drawn clickable links.</p>

        <div class="canvas-container">
            <canvas data-link="/index.php" data-text="🏠 Home"></canvas>
            <canvas data-link="/svg-link.php" data-text="🎯 SVG Link"></canvas>
            <canvas data-link="/math-link.php" data-text="🔢 Math Link"></canvas>
        </div>

        <!-- Shadow DOM -->
        <div class="shadow-host" id="canvas-shadow"></div>

        <!-- Template cloning -->
        <div id="template-container" class="chaos-grid"></div>
        <template data-nuclear data-target="template-container" data-count="20">
            <div class="chaos-item">
                <a href="/canvas-secret.php">Canvas Template</a>
            </div>
        </template>

        <a href="/index.php">Back to Home</a>

        <footer>
            <p>&copy; <?php echo date('Y'); ?> Nuclear Test Site</p>
        </footer>
    </div>

    <script src="/js/nuclear.js"></script>
</body>
</html>

