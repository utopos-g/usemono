<?php
///
/// @brief ホーム画面
///
require_once __DIR__ . "/../app/flash.php";

?>

<div class="title-root">
    <div class="title">ウセモノ<wbr>サガシ</div>
    <div class="sub-title">- the town of missing things -</div>

    <div class="describe">
        <ruby>失くしもの<rt>ウセモノ</rt></ruby>を捜す<wbr>あなたは気付けば<ruby>此処<rt>・・</rt></ruby>にいた。<br>
        <br>
        霧立ち闇湧く朧げなこの街で、<wbr>あなたの<ruby>命と帰路<rt>ヨスガ</rt></ruby>を繋ぐのは、<br>
        <br>
        <br>
        <br>
        <span class="big">――<ruby>誰か<rt>あなた</rt></ruby>の「<ruby>捜しもの<rt>ウセモノ</rt></ruby>」、ただそれだけ。<br></span>

    </div>
</div>
<div class="root">

    <h1>ABOUT</h1>
    <span>
        <b>「ウセモノサガシ」</b>は、<wbr>何か大切なものを失くしてしまった探索者のひとりとして、<wbr>迷い込んだ霧深き街を捜索するオリジナルキャラクター登録型ブラウザゲームです。<br>
        <br>
        あなたのキャラクターの目的はふたつ。<br>
<br>
        ひとつは、<b>「<ruby>失くしもの<rt>ウセモノ</rt></ruby>」を見つけ、その手に取り戻す</b>こと。<br>
        もうひとつは、<b>闇に沈みゆくこの街から脱出する</b>ことです。<br>

    </span>

    <h1>CAUTION</h1>
    <span>このゲームへの登録・ログインを以て、<wbr>このページの記載事項に同意したものとみなします。<br><br></span>
    <span>
        登録できるのはオリジナルキャラクターのみです。<br>
        このゲームにより生じたあらゆる不都合に関して、運営者は一切の責任を持ちません。<br>
        このゲームの機能や仕様は、予告なく変更・停止される場合があります。<br>
        ユーザー登録処理にはdiscordアカウントを使用します。<br>
    </span>
    <h1>PROHIBITED ACTIVITIES</h1>
    <span>このゲームの利用にあたり、以下の行為を禁止します。<br><br></span>
    <span>
        著作権、商標権、肖像権、プライバシー権、<wbr>その他第三者の権利を侵害するファイルのアップロード<br>
        法令または公序良俗に反する内容を含むファイルのアップロード<br>
        マルウェア、ウイルス、その他有害なプログラムを含むファイルのアップロード<br>
        このゲームの動作やサーバーに過度な負荷をかける行為<br>
        このゲームを不正な目的で利用する行為<br>
        複数のアカウントでの登録・ログイン<br>
        運営者が不適切と判断するその他の行為<br>
    </span>
    <h1>SUSPENSION AND <wbr>RESTRICTION OF PLAY</h1>
    <span>
        禁止行為が確認された場合、利用者への事前通知なく、<wbr>このゲームの利用を停止・制限することがあります。<br>
        利用停止により発生した損害について、運営者は責任を負いません。<br>
    </span>

    <h1>NOTES</h1>
    <span>
        不具合、バグ、UXの不備など色々問題はあると思いますが<wbr>程々に対処したり対処しなかったりします。<br>
        DBを吹っ飛ばすレベルのポカをする可能性もあります。<br>
        許してね。
    </span>



</div>
<div class="sign-up-root">
    <button class="discord-login-btn" onclick="window.location.href='<?= basePath('/login') ?>'">discordアカウントで登録
    </button>
</div>