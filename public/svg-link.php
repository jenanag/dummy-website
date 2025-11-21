<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SVG Link Test</title>
    <link rel="stylesheet" href="/style.css">
</head>
<body>
    <div class="container">
        <h1>SVG Embedded Link Test</h1>
        
        <nav>
            <ul>
                <li><a href="/index.php">Home</a></li>
            </ul>
        </nav>

        <p>This page tests links embedded within SVG elements.</p>

        <div class="svg-container">
            <svg width="500" height="300" xmlns="http://www.w3.org/2000/svg">
                <defs>
                    <linearGradient id="grad1" x1="0%" y1="0%" x2="100%" y2="100%">
                        <stop offset="0%" style="stop-color:#667eea;stop-opacity:1" />
                        <stop offset="100%" style="stop-color:#764ba2;stop-opacity:1" />
                    </linearGradient>
                </defs>
                <rect width="500" height="300" fill="url(#grad1)" rx="10"/>
                
                <a href="/svg-link.php">
                    <text x="250" y="50" font-size="28" fill="white" text-anchor="middle">
                        SVG Link 1
                    </text>
                </a>
                
                <a href="/canvas-secret.php">
                    <circle cx="100" cy="150" r="40" fill="yellow"/>
                    <text x="100" y="155" font-size="14" fill="black" text-anchor="middle">Link 2</text>
                </a>
                
                <a href="/math-link.php">
                    <circle cx="250" cy="150" r="40" fill="cyan"/>
                    <text x="250" y="155" font-size="14" fill="black" text-anchor="middle">Link 3</text>
                </a>
                
                <a href="/index.php">
                    <circle cx="400" cy="150" r="40" fill="lime"/>
                    <text x="400" y="155" font-size="14" fill="black" text-anchor="middle">Home</text>
                </a>
                
                <a href="/hybrid1.php">
                    <rect x="50" y="220" width="100" height="50" fill="orange" rx="5"/>
                    <text x="100" y="250" font-size="16" fill="white" text-anchor="middle">Hybrid 1</text>
                </a>
                
                <a href="/hybrid2.php">
                    <rect x="200" y="220" width="100" height="50" fill="pink" rx="5"/>
                    <text x="250" y="250" font-size="16" fill="white" text-anchor="middle">Hybrid 2</text>
                </a>
            </svg>
        </div>

        <a href="/index.php">Back to Home</a>

        <footer>
            <p>&copy; <?php echo date('Y'); ?> Nuclear Test Site</p>
        </footer>
    </div>
</body>
</html>

