<?php
/**
 * @brief ヘッダー表示パーツ
 */

$user = $_SESSION[APP_CODE]['user'] ?? null;

if (isset($user)) {
    $discordId = $user['discord_id'] ?? '';
    $avatar = $user['avatar'] ?? '';
    if (!empty($discordId) && !empty($avatar)) {
        $avatarUrl = "https://cdn.discordapp.com/avatars/{$discordId}/{$avatar}.png?size=64";
    }
}


?>


<header class="site-header">
    <div class="header-left">
        <a class="link" href="<?= basePath('/') ?>"><b>LAYER DOCK</b></a>
    </div>

    <button class="nav-toggle" aria-expanded="false" aria-controls="header-menu" aria-label="メニューを開閉">
        <span class="bar"></span><span class="bar"></span><span class="bar"></span>
    </button>

    <nav class="header-nav" id="header-menu">


        <?php if (isset($avatarUrl)): ?>
            <a class="link" href="<?= basePath('/') ?>">TOP</a>
            <a class="link" href="<?= basePath('/files') ?>">FILES</a>
            <a class="link" href="<?= basePath('/logout') ?>">LOGOUT</a>
            <img style="border-radius: 32px;" src="<?= $avatarUrl ?>" alt="">
        <?php else: ?>
            <button class="discord-login-btn" onclick="window.location.href='<?= basePath('/login') ?>'">ログイン
            </button>
        <?php endif; ?>
    </nav>
    <div class="nav-overlay" hidden></div>

</header>

<script>
    const toggleBtn = document.querySelector('.nav-toggle');
    const menu = document.getElementById('header-menu');
    const overlay = document.querySelector('.nav-overlay');

    function setOpen(isOpen) {
        toggleBtn.setAttribute('aria-expanded', String(isOpen));
        menu.classList.toggle('is-open', isOpen);
        document.body.classList.toggle('nav-open', isOpen);
        overlay.hidden = !isOpen;
    }

    toggleBtn.addEventListener('click', () => {
        const open = toggleBtn.getAttribute('aria-expanded') === 'true';
        setOpen(!open);
    });

    // 外側タップで閉じる
    overlay.addEventListener('click', () => setOpen(false));

    // Escで閉じる
    window.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') setOpen(false);
    });

    // リンクをタップしたら閉じる（任意）
    menu.addEventListener('click', (e) => {
        if (e.target.matches('a')) setOpen(false);
    });

    // 幅が戻ったら状態リセット
    const mql = window.matchMedia('(min-width: 980px)');
    mql.addEventListener('change', e => {
        if (e.matches) setOpen(false);
    });
</script>