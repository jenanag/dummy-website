<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hidden Elements Test</title>
    <link rel="stylesheet" href="/style.css">
</head>
<body>
    <div class="container">
        <h1>Hidden Elements Test</h1>
        
        <nav>
            <ul>
                <li><a href="/index.php">Home</a></li>
            </ul>
        </nav>

        <p>This page tests various hidden element techniques:</p>

        <!-- Visibility hidden -->
        <div style="visibility: hidden;">
            <a href="/secret1.php">Visibility Hidden Link</a>
        </div>

        <!-- Display none -->
        <div style="display: none;">
            <a href="/secret2.php">Display None Link</a>
        </div>

        <!-- Opacity 0 -->
        <div style="opacity: 0;">
            <a href="/secret3.php">Opacity 0 Link</a>
        </div>

        <!-- Hidden attribute -->
        <div hidden>
            <a href="/secret4.php">Hidden Attribute Link</a>
        </div>

        <!-- Template cloning -->
        <div id="template-container" class="chaos-grid"></div>
        <template data-nuclear data-target="template-container" data-count="15">
            <div class="chaos-item">
                <a href="/hidden.php">Hidden Template Link</a>
            </div>
        </template>

        <!-- Shadow DOM -->
        <div class="shadow-host" id="hidden-shadow"></div>

        <p>Visible link:</p>
        <a href="/index.php">Back to Home</a>

        <footer>
            <p>&copy; <?php echo date('Y'); ?> Nuclear Test Site</p>
        </footer>
    </div>

    <script src="/js/nuclear.js"></script>
</body>
</html>

