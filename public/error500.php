<?php
// 500 Internal Server Error
header("HTTP/1.1 500 Internal Server Error");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>500 Internal Server Error</title>
    <link rel="stylesheet" href="/style.css">
</head>
<body>
    <div class="container">
        <h1>500 Internal Server Error</h1>
        <p>Something went wrong on the server.</p>
        <a href="/index.php">Back to Home</a>
        
        <footer>
            <p>&copy; <?php echo date('Y'); ?> Nuclear Test Site</p>
        </footer>
    </div>
</body>
</html>

