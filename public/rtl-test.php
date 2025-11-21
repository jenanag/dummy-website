<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RTL Test Page - اختبار</title>
    <link rel="stylesheet" href="/style.css">
</head>
<body>
    <div class="container rtl-text">
        <h1>RTL Test Page - صفحة اختبار</h1>

        <nav>
            <ul>
                <li><a href="/index.php">الرئيسية (Home)</a></li>
            </ul>
        </nav>

        <p>This page tests right-to-left text direction and Arabic script.</p>
        <p>هذه الصفحة تختبر اتجاه النص من اليمين إلى اليسار والنص العربي.</p>

        <div class="hybrid-flex">
            <a href="/index.php">العودة للصفحة الرئيسية</a>
            <a href="/vertical-link.php">رابط عمودي</a>
            <a href="/sideways-link.php">رابط جانبي</a>
        </div>

        <!-- Shadow DOM with RTL -->
        <div class="shadow-host" id="rtl-shadow"></div>

        <!-- Canvas -->
        <div class="canvas-container">
            <canvas data-link="/rtl-test.php" data-text="RTL Canvas Link"></canvas>
        </div>

        <footer>
            <p>&copy; <?php echo date('Y'); ?> Nuclear Test Site</p>
        </footer>
    </div>

    <script src="/js/nuclear.js"></script>
</body>
</html>

