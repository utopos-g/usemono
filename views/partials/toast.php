<?php
/**
 * @brief トースト表示パーツ
 */

// views/partials/toast.php
require_once __DIR__ . "/../../app/flash.php";
$flash = flash_consume();
$messagesJson = json_encode($flash['messages'] ?? [], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT);
$errorsJson = json_encode($flash['errors'] ?? [], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT);
?>
<style>
    /* 超簡易トースト */
    .toast-stack {
        position: fixed;
        right: 16px;
        bottom: 16px;
        display: flex;
        flex-direction: column;
        gap: 8px;
        z-index: 9999;
    }

    .toast {
        min-width: 240px;
        max-width: 420px;
        padding: 10px 12px;
        border-radius: 6px;
        box-shadow: 0 6px 20px rgba(0, 0, 0, .15);
        color: #f5f5f5;
        font-size: 14px;
        line-height: 1.4;
        opacity: 0;
        transform: translateY(10px);
        transition: opacity .2s ease, transform .2s ease;
        word-break: break-word;
    }

    .toast--info {
        background: #3c6c45;
    }

    /* 成功/情報 */
    .toast--error {
        background: #813333;
    }

    /* エラー   */
    .toast.show {
        opacity: 1;
        transform: translateY(0);
    }
</style>

<div class="toast-stack" id="toast-stack" aria-live="polite" aria-atomic="true"></div>
<script>
    const stack = document.getElementById('toast-stack');
    function showToast(text, type) {
        const el = document.createElement('div');
        el.className = 'toast ' + (type === 'error' ? 'toast--error' : 'toast--info');
        el.textContent = text;
        stack.appendChild(el);
        // 少し待ってからアニメーション適用
        requestAnimationFrame(() => el.classList.add('show'));
        // 4秒後に自動で閉じる
        setTimeout(() => {
            el.classList.remove('show');
            setTimeout(() => el.remove(), 200);
        }, 4000);
    }

    (function () {
        const msgs = <?php echo $messagesJson; ?>;
        const errs = <?php echo $errorsJson; ?>;



        (msgs || []).forEach(m => showToast(m, 'info'));
        (errs || []).forEach(e => showToast(e, 'error'));
    })();
</script>