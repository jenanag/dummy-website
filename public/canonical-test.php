<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Canonical Test - Conflicting Tags</title>
    <link rel="stylesheet" href="/style.css">
    <!-- Conflicting canonical tags -->
    <link rel="canonical" href="http://localhost:8080/canonical-test.php">
    <link rel="canonical" href="http://localhost:8080/canonical-alternative.php">
    <link rel="canonical" href="http://localhost:8080/primary-canonical">
</head>
<body>
    <div class="container">
        <h1 class="rotate-15">Canonical Test Page</h1>
        
        <nav>
            <ul>
                <li><a href="/index.php">Home</a></li>
            </ul>
        </nav>

        <p>This page has <strong>three conflicting canonical tags</strong> to test crawler handling.</p>

        <!-- Shadow DOM -->
        <div class="shadow-host" id="canonical-shadow"></div>

        <!-- SVG Link -->
        <div class="svg-container">
            <svg width="300" height="100" xmlns="http://www.w3.org/2000/svg">
                <rect width="300" height="100" fill="#667eea" rx="5"/>
                <a href="/index.php">
                    <text x="150" y="55" font-size="20" fill="white" text-anchor="middle">
                        SVG Link to Home
                    </text>
                </a>
            </svg>
        </div>

        <!-- Deep nesting -->
        <div id="deep-nest-container" class="nested"></div>

        <footer>
            <p>&copy; <?php echo date('Y'); ?> Nuclear Test Site</p>
        </footer>
    </div>

    <script src="/js/nuclear.js"></script>
</body>
</html>

