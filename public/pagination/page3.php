<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pagination - Page 3</title>
    <link rel="stylesheet" href="/style.css">
</head>
<body>
    <div class="container">
        <h1 class="rotate-45">Pagination Test - Page 3</h1>
        
        <nav>
            <ul>
                <li><a href="/index.php">Home</a></li>
            </ul>
        </nav>

        <p>This is the third and final page in the pagination sequence.</p>

        <div class="hybrid-flex">
            <p>Content for page 3. End of pagination.</p>
        </div>

        <div class="pagination">
            <a href="/pagination/page2.php">Previous</a>
            <a href="/pagination/page1.php">1</a>
            <a href="/pagination/page2.php">2</a>
            <a href="/pagination/page3.php" style="background: #764ba2;">3</a>
            <span>Next</span>
        </div>

        <!-- Small chaos feature -->
        <div id="template-container" class="chaos-grid"></div>
        <template data-nuclear data-target="template-container" data-count="10">
            <div class="chaos-item">
                <a href="/pagination/page1.php">Back to Page 1</a>
            </div>
        </template>

        <footer>
            <p>&copy; <?php echo date('Y'); ?> Nuclear Test Site</p>
        </footer>
    </div>

    <script src="/js/nuclear.js"></script>
</body>
</html>

