<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pagination - Page 2</title>
    <link rel="stylesheet" href="/style.css">
</head>
<body>
    <div class="container">
        <h1 class="rotate-30">Pagination Test - Page 2</h1>
        
        <nav>
            <ul>
                <li><a href="/index.php">Home</a></li>
            </ul>
        </nav>

        <p>This is the second page in the pagination sequence.</p>

        <div class="hybrid-flex">
            <p>Content for page 2. More pagination testing.</p>
        </div>

        <div class="pagination">
            <a href="/pagination/page1.php">Previous</a>
            <a href="/pagination/page1.php">1</a>
            <a href="/pagination/page2.php" style="background: #764ba2;">2</a>
            <a href="/pagination/page3.php">3</a>
            <a href="/pagination/page3.php">Next</a>
        </div>

        <!-- Small chaos feature -->
        <div class="canvas-container">
            <canvas data-link="/pagination/page1.php" data-text="← Page 1"></canvas>
            <canvas data-link="/pagination/page3.php" data-text="Page 3 →"></canvas>
        </div>

        <footer>
            <p>&copy; <?php echo date('Y'); ?> Nuclear Test Site</p>
        </footer>
    </div>

    <script src="/js/nuclear.js"></script>
</body>
</html>

