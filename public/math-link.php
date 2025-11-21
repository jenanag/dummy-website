<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MathML Link Test</title>
    <link rel="stylesheet" href="/style.css">
</head>
<body>
    <div class="container">
        <h1>MathML Link Test</h1>
        
        <nav>
            <ul>
                <li><a href="/index.php">Home</a></li>
            </ul>
        </nav>

        <p>This page tests links embedded within MathML notation.</p>

        <div class="math-container">
            <h3>Quadratic Formula with Link</h3>
            <math xmlns="http://www.w3.org/1998/Math/MathML" display="block">
                <mrow>
                    <mi>
                        <a href="/math-link.php" style="color: #667eea; text-decoration: none;">x</a>
                    </mi>
                    <mo>=</mo>
                    <mfrac>
                        <mrow>
                            <mo>−</mo>
                            <mi>b</mi>
                            <mo>±</mo>
                            <msqrt>
                                <msup>
                                    <mi>b</mi>
                                    <mn>2</mn>
                                </msup>
                                <mo>−</mo>
                                <mn>4</mn>
                                <mi>a</mi>
                                <mi>c</mi>
                            </msqrt>
                        </mrow>
                        <mrow>
                            <mn>2</mn>
                            <mi>
                                <a href="/index.php" style="color: #764ba2; text-decoration: none;">a</a>
                            </mi>
                        </mrow>
                    </mfrac>
                </mrow>
            </math>

            <h3>Pythagorean Theorem with Link</h3>
            <math xmlns="http://www.w3.org/1998/Math/MathML" display="block">
                <mrow>
                    <msup>
                        <mi>
                            <a href="/svg-link.php" style="color: #667eea;">a</a>
                        </mi>
                        <mn>2</mn>
                    </msup>
                    <mo>+</mo>
                    <msup>
                        <mi>b</mi>
                        <mn>2</mn>
                    </msup>
                    <mo>=</mo>
                    <msup>
                        <mi>c</mi>
                        <mn>2</mn>
                    </msup>
                </mrow>
            </math>
        </div>

        <!-- Shadow DOM -->
        <div class="shadow-host" id="math-shadow"></div>

        <!-- Deep nesting -->
        <div id="deep-nest-container" class="nested"></div>

        <a href="/index.php">Back to Home</a>

        <footer>
            <p>&copy; <?php echo date('Y'); ?> Nuclear Test Site</p>
        </footer>
    </div>

    <script src="/js/nuclear.js"></script>
</body>
</html>

