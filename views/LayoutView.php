<?php

class LayoutView
{
    public static function head(string $title = 'Könyvkatalógus'): void
    {
        ?>
<!DOCTYPE html>
<html lang="hu">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($title) ?></title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; padding: 0; background: #f4f4f4; }
        nav { background: #333; padding: 10px 20px; }
        nav a { color: #fff; text-decoration: none; margin-right: 15px; font-size: 14px; }
        nav a:hover { text-decoration: underline; }
        main { max-width: 1100px; margin: 20px auto; padding: 0 20px; }
        h1 { font-size: 22px; margin-bottom: 15px; }
        h2 { font-size: 18px; margin-bottom: 10px; }
        table { width: 100%; border-collapse: collapse; background: #fff; margin-bottom: 15px; }
        table th { background: #333; color: #fff; padding: 8px 10px; text-align: left; font-size: 13px; }
        table td { padding: 7px 10px; border-bottom: 1px solid #ddd; font-size: 13px; }
        table tr:hover td { background: #f9f9f9; }
        a.btn { display: inline-block; padding: 4px 10px; border-radius: 3px; text-decoration: none; font-size: 12px; margin-right: 3px; }
        button.btn { padding: 4px 10px; border-radius: 3px; font-size: 12px; border: none; cursor: pointer; margin-right: 3px; }
        .btn-primary { background: #337ab7; color: #fff; }
        .btn-primary:hover { background: #286090; }
        .btn-success { background: #5cb85c; color: #fff; }
        .btn-success:hover { background: #449d44; }
        .btn-danger { background: #d9534f; color: #fff; }
        .btn-danger:hover { background: #c9302c; }
        .btn-default { background: #e0e0e0; color: #333; }
        .btn-default:hover { background: #ccc; }
        .filters { background: #fff; padding: 10px 15px; border: 1px solid #ddd; margin-bottom: 15px; display: flex; gap: 10px; align-items: flex-end; flex-wrap: wrap; }
        .filters label { display: block; font-size: 12px; margin-bottom: 3px; }
        select, input[type=text], input[type=number], input[type=url], textarea { padding: 5px 8px; border: 1px solid #ccc; border-radius: 3px; font-size: 13px; }
        .form-wrap { background: #fff; padding: 20px; border: 1px solid #ddd; max-width: 600px; }
        .form-group { margin-bottom: 12px; }
        .form-group label { display: block; font-size: 13px; font-weight: bold; margin-bottom: 4px; }
        .form-group input, .form-group select, .form-group textarea { width: 100%; }
        .form-group textarea { height: 80px; resize: vertical; }
        .toolbar { display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px; }
        .detail-box { background: #fff; border: 1px solid #ddd; padding: 20px; display: flex; gap: 20px; flex-wrap: wrap; margin-bottom: 15px; }
        .detail-box img { width: 150px; height: 210px; object-fit: cover; border: 1px solid #ccc; }
        .detail-info table { margin: 0; }
        .summary-box { background: #f9f9f9; border-left: 3px solid #337ab7; padding: 10px 15px; margin-top: 10px; font-size: 13px; line-height: 1.6; }
        .author-box { background: #fff; border: 1px solid #ddd; padding: 15px; display: flex; gap: 15px; flex-wrap: wrap; }
        .author-box img { width: 80px; height: 100px; object-fit: cover; border: 1px solid #ccc; }
        footer { background: #333; color: #aaa; text-align: center; padding: 10px; font-size: 12px; margin-top: 30px; }
        .msg-success { background: #dff0d8; border: 1px solid #d6e9c6; color: #3c763d; padding: 10px 15px; margin-bottom: 15px; border-radius: 3px; font-size: 13px; }
        .placeholder-img { display: flex; align-items: center; justify-content: center; background: #337ab7; color: #fff; font-weight: bold; font-size: 18px; border: 1px solid #ccc; }
        .placeholder-img.book { width: 40px; height: 55px; font-size: 12px; }
        .placeholder-img.book-lg { width: 150px; height: 210px; font-size: 40px; }
        .placeholder-img.author-sm { width: 35px; height: 45px; font-size: 14px; border-radius: 50%; }
        .placeholder-img.author-md { width: 80px; height: 100px; font-size: 28px; border-radius: 50%; }
    </style>
    <script>
        function imgFallback(img, initials, cls) {
            var div = document.createElement('div');
            div.className = 'placeholder-img ' + cls;
            div.textContent = initials;
            img.parentNode.replaceChild(div, img);
        }
    </script>
</head>
<body>
        <?php
    }

    public static function menu(): void
    {
        $v = $_GET['view'] ?? 'home';
        ?>
<nav>
    <a href="index.php?view=home">KönyvKatalógus</a>
    <a href="index.php?view=books">Könyvek</a>
    <a href="index.php?view=authors">Szerzők</a>
    <a href="index.php?view=publishers">Kiadók</a>
    <a href="index.php?view=categories">Kategóriák</a>
    <a href="index.php?view=install" style="color:#f0ad4e;">Adatbázis feltöltés</a>
</nav>
<main>
        <?php
    }

    public static function footer(): void
    {
        ?>
</main>
<footer>&copy; <?= date('Y') ?> KönyvKatalógus</footer>
</body>
</html>
        <?php
    }
}
