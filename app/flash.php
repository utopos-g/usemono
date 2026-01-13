<?php
///
/// @brief フラッシュメッセージ
///
/// セッションはどこかの共通初期化(db.php等)で session_start() 済みを想定


// フラッシュメッセージ追加（dbリザルト処理用)
function flash_add_result(array $result): void{
    $message = $result["message"] ?? '';
    $error = $result["error"] ?? '';

    if(!empty($message)){
        flash_add($message);
    }

    if(!empty($error)){
        flash_add_error($error);
    }
}

/**
 * フラッシュメッセージ追加（info用）
 * - string を渡すと単体メッセージ
 * - array を渡すと複数メッセージを一度に追加
 *
 * @param string|array $message
 */
function flash_add(string|array $message): void {
    if (!isset($_SESSION[APP_CODE]['messages'])) {
        $_SESSION[APP_CODE]['messages'] = [];
    }
    if (is_array($message)) {
        foreach ($message as $m) {
            if ($m !== '') {
                $_SESSION[APP_CODE]['messages'][] = (string)$m;
            }
        }
    } else {
        if ($message !== '') {
            $_SESSION[APP_CODE]['messages'][] = $message;
        }
    }
}

/**
 * フラッシュメッセージ追加（error用）
 * @param string|array $message
 */
function flash_add_error(string|array $message): void {
    if (!isset($_SESSION[APP_CODE]['errors'])) {
        $_SESSION[APP_CODE]['errors'] = [];
    }
    if (is_array($message)) {
        foreach ($message as $m) {
            if ($m !== '') {
                $_SESSION[APP_CODE]['errors'][] = (string)$m;
            }
        }
    } else {
        if ($message !== '') {
            $_SESSION[APP_CODE]['errors'][] = $message;
        }
    }
}

/**
 * 一度だけ取り出して消費（取り出したらセッションから削除）
 * @return array{messages: string[], errors: string[]}
 */
function flash_consume(): array {
    $messages = $_SESSION[APP_CODE]['messages'] ?? [];
    $errors   = $_SESSION[APP_CODE]['errors'] ?? [];
    unset($_SESSION[APP_CODE]['messages'], $_SESSION[APP_CODE]['errors']);
    return [
        'messages' => array_values($messages),
        'errors'   => array_values($errors),
    ];
}