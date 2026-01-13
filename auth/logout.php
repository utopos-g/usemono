<?php
/*
 * ログアウト
 */

// ログアウト処理
unset($_SESSION[APP_CODE]);
// フラッシュに乗せる
flash_add('ログアウトしました。');

header("Location: " . basePath("/"));
exit;