<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pagination - Page 1</title>
    <link rel="stylesheet" href="/style.css">
</head>
<body>
    <div class="container">
        <h1 class="rotate-15">Pagination Test - Page 1</h1>
        
        <nav>
            <ul>
                <li><a href="/index.php">Home</a></li>
            </ul>
        </nav>

        <p>This is the first page in the pagination sequence.</p>

        <div class="hybrid-flex">
            <p>Content for page 1. Testing crawler pagination handling.</p>
        </div>

        <div class="pagination">
            <span>Previous</span>
            <a href="/pagination/page1.php" style="background: #764ba2;">1</a>
            <a href="/pagination/page2.php">2</a>
            <a href="/pagination/page3.php">3</a>
            <a href="/pagination/page2.php">Next</a>
        </div>

        <!-- Small chaos feature -->
        <div class="shadow-host" id="page1-shadow"></div>

        <footer>
            <p>&copy; <?php echo date('Y'); ?> Nuclear Test Site</p>
        </footer>
    </div>

    <script src="/js/nuclear.js"></script>
</body>
</html>

