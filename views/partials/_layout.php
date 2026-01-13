<?php
/**
 * @brief 基礎レイアウト
 */


?>
<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <base href=<?= BASE_URL ?>>
    <link rel="icon" href="<?= basePath('/favicon.ico') ?>">
    <link rel="apple-touch-icon" href="<?= basePath('/apple-touch-icon.png') ?>">
    <title><?= htmlspecialchars($title ?? 'ページ') ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1"/>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Dela+Gothic+One&family=Montserrat+Underline:ital,wght@0,100..900;1,100..900&family=Montserrat:ital,wght@0,100..900;1,100..900&family=Noto+Sans+JP:wght@900&family=WDXL+Lubrifont+JP+N&display=swap"
          rel="stylesheet">
    <link rel="stylesheet" href=<?= basePath("/css/common.css") ?>>
    <link rel="stylesheet" href=<?= basePath("/css/header.css") ?>>

    <?php if (!empty($pageCss)): ?>
        <link rel="stylesheet" href=<?= basePath("/css/" . $pageCss) ?>>

    <?php endif; ?>
</head>

<body>


<?= $header ?? '' ?>


<main>
    <div class="container">
        <?= $content ?? '' ?>
    </div>
</main>

<footer>
    <small>&copy; <?= date('Y') ?> U-TOPOS</small>
</footer>

</body>

</html>