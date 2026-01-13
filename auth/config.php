<?php
// config.php
declare(strict_types=1);

const DISCORD_CLIENT_ID = '1457827733269774589';
const DISCORD_CLIENT_SECRET = 'otED3SpE77IA7OyqCAYKe80DQbstMuwu';

// Developer Portal の Redirects に登録したものと完全一致させる
const DISCORD_REDIRECT_URI = 'http://localhost/layering/callback';

// 必要スコープ
const DISCORD_SCOPES = 'identify email';