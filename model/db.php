<?php
///
/// @brief DB管理
///

/**
 * シングルトンなPDOを取得する
 * @return PDO
 */
function getPDO(bool $isLocal=true)
{
    $host = DB_HOST;
    $user = DB_USER;
    $pass = DB_PASS;
    $db = DB_NAME;
    static $pdo = null;
    if ($pdo === null) {
        try {
            $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $user, $pass);
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $pdo->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);
        } catch (PDOException $e) {
            exit("DB接続に失敗しました: " . $e->getMessage());
        }
    }
    return $pdo;
}
