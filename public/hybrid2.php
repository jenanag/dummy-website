<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hybrid Layout 2</title>
    <link rel="stylesheet" href="/style.css">
</head>
<body>
    <div class="container">
        <h1 class="rotate-30">Hybrid Layout Page 2</h1>
        
        <nav>
            <ul>
                <li><a href="/index.php">Home</a></li>
                <li><a href="/hybrid1.php">Hybrid 1</a></li>
            </ul>
        </nav>

        <p>Another page with mixed layout techniques and chaos features.</p>

        <!-- Template cloning -->
        <div id="template-container" class="chaos-grid"></div>
        <template data-nuclear data-target="template-container" data-count="25">
            <div class="chaos-item">
                <a href="/hybrid2.php">Hybrid Template</a>
            </div>
        </template>

        <!-- MutationObserver -->
        <div id="mutation-target" class="nested"></div>

        <!-- SVG -->
        <div class="svg-container">
            <svg width="400" height="150" xmlns="http://www.w3.org/2000/svg">
                <rect width="400" height="150" fill="#764ba2" rx="10"/>
                <a href="/hybrid1.php">
                    <text x="200" y="75" font-size="24" fill="white" text-anchor="middle">
                        Back to Hybrid 1
                    </text>
                </a>
            </svg>
        </div>

        <!-- Shadow DOM -->
        <div class="shadow-host" id="hybrid2-shadow"></div>

        <a href="/index.php">Back to Home</a>

        <footer>
            <p>&copy; <?php echo date('Y'); ?> Nuclear Test Site</p>
        </footer>
    </div>

    <script src="/js/nuclear.js"></script>
</body>
</html>

