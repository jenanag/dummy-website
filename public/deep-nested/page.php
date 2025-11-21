<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Deep Nested Page</title>
    <link rel="stylesheet" href="/style.css">
</head>
<body>
    <div class="container">
        <h1 class="rotate-30">Deep Nested Page</h1>
        
        <nav>
            <ul>
                <li><a href="/index.php">Home</a></li>
            </ul>
        </nav>

        <p>This page is located in a deeply nested directory structure.</p>

        <!-- Extreme deep nesting -->
        <div id="deep-nest-container" class="nested"></div>

        <!-- Template cloning -->
        <div id="template-container" class="template-container chaos-grid"></div>
        <template data-nuclear data-target="template-container" data-count="25">
            <div class="chaos-item">
                <a href="/deep-nested/page.php">Nested Link</a>
            </div>
        </template>

        <!-- Shadow DOM -->
        <div class="shadow-host" id="nested-shadow"></div>

        <a href="/index.php">Back to Home</a>

        <footer>
            <p>&copy; <?php echo date('Y'); ?> Nuclear Test Site</p>
        </footer>
    </div>

    <script src="/js/nuclear.js"></script>
</body>
</html>

