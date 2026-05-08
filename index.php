<!DOCTYPE html>
<html lang="ja">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1.0">
<meta name="format-detection" content="telephone=no">
<meta http-equiv="X-UA-Compatible" content="IE=edge" />
<title>お問い合わせ｜株式会社TeNet</title>
<meta name="Description" content="">
<meta name="Keywords" content="">

<link rel="shortcut icon" href="favicons/favicon.ico">
<link rel="apple-touch-icon-precomposed" href="favicons/apple-touch-icon-precomposed.png" />

<link rel="stylesheet" type="text/css" media="all" href="style.css">
<script type="text/javascript" src="jquery.min.js"></script>


<div id="container">
		<header id="header">
			<div id="header-in" class="wrapper clearfix">
				<div id="logo">
				<a class="button-open sp"><i class="fa fa-bars"></i>Menu&ensp;</a>
					<a class="button-close sp"><i class="fa fa-close"></i>Close&ensp;</a>
					<a href="index.html"><img src="logo.png" alt="株式会社TeNet" width="187"></a>
				</div>
				<nav id="nav">
					<ul class="clearfix">
						<li><a class="anchor-link" href="index.html"><span class="span01">HOME</span><span
									class="span02">HOME</span></a></li>
								<li><a class="anchor-link" href="index.html#mission"><span class="span01">MISSION</span><span
									class="span02">MISSION</span></a></li>	
						<li><a class="anchor-link" href="index.html#service"><span class="span01">BUSINESS</span><span
									class="span02">BUSINESS</span></a></li>
						
						<li><a class="anchor-link" href="index.html#company"><span class="span01">COMPANY</span><span
									class="span02">COMPANY</span></a></li>
						<li><a class="anchor-link" href="index.html#recruit"><span class="span01">RECRUIT</span><span
									class="span02">RECRUIT</span></a></li>
						<li><a class="anchor-link" href="index.html#contact"><span class="span01">CONTACT</span><span
									class="span02">CONTACT</span></a></li>
					</ul>
				</nav>
			</div>
		</header>
<!--  ココから　-->


<body>

<?php
// 変数（フラグ）の初期化
$flag = 0;

// エスケープ処理後のデータを格納するための変数
$esc = array();

// エスケープ処理
if(!empty($_POST)) {
	foreach($_POST as $key => $value) {
		$esc[$key] = htmlspecialchars($value, ENT_QUOTES);
	}
}

// バリデーションエラーを格納するための変数
$error = array();

// バリデーション関数
function validation($data) {
	$error = array();

	$selectbox = $_POST["selectbox"];
if ($selectbox === '') {
  echo '項目が選択されていません。<br>';
} else {
  echo '項目：<br>' . $selectbox . '<br>';
}

	if(empty($data['username'])) {
		$error[] = "「お名前」をご入力ください";
	}

	if(empty($data['email'])) {
		$error[] = "「メールアドレス」をご入力してください";
	} elseif(!preg_match('/^[0-9a-z_.\/?-]+@([0-9a-z-]+\.)+[0-9a-z-]+$/', $data['email'])) {
		$error[] = "「メールアドレス」は正しい形式でご入力ください";
	}

	if(empty($data['message'])) {
		$error[] = "「お問い合わせ内容」をご入力ください";
	}

	return $error;
}


// 状況に応じてフラグの切り替え
if(!empty($esc['confirm'])) {
	// 「確認画面へ」ボタンが押された時の処理

	//バリデーション
	$error = validation($esc);
	if(empty($error)) {
		$flag = 1;

		// セッション開始
		session_start();
		$_SESSION['pa'] = true;
	}

} else if(!empty($esc['submit'])) {
	session_start();
	if(!empty($_SESSION['pa']) && $_SESSION['pa'] === true) {
		// セッション削除
		unset($_SESSION['pa']);

		// 「送信」ボタンが押された時の処理
		$flag = 2;

		// タイムゾーンの設定
		date_default_timezone_set('Asia/Tokyo');

		// 使用言語（日本語）の設定
		mb_language("ja");
		mb_internal_encoding("UTF-8");

		// 自動返信メール件名
		$reply_subject = "お問い合わせいただきありがとうございます";

		// 自動返信メール本文
		$reply_text = "下記の内容でお問い合わせを受け付けました。"."\n\n";
		$reply_text .= "お問い合わせ受付日時：".date('Y-m-d H:i')."\n";
		$reply_text .= "お問い合わせ項目：".$esc['selectbox']."\n";
		$reply_text .= "お名前：".$esc['username']."\n";
		$reply_text .= "メールアドレス：".$esc['email']."\n";
		$reply_text .= "電話番号：".$esc['tel']."\n";
		$reply_text .= "お問い合わせ内容：".$esc['message']."\n\n";
		$reply_text .= "Color Piece管理人";

		// 自動返信メールヘッダー情報
		$header = "MIME-Version: 1.0\n";
		$header .= "From: Color Piece <my69mk@icloud.com>\n";
		$header .= "Reply-To: Color Piece <my69mk@icloud.com>\n";

		// 自動返信メールの送信
		mb_send_mail($esc['email'], $reply_subject, $reply_text, $header);


		// 管理者通知メールの件名
		$notice_subject = "ホームページからメッセージがありました";

		// 管理者通知メールの本文
		$notice_text = "下記の内容でお問い合わせを受け付けました。"."\n\n";
		$notice_text .= "お問い合わせ受付日時：".date('Y-m-d H:i')."\n";
		$notice_text .= "お問い合わせ項目：".$esc['selectbox']."\n";
		$notice_text .= "お名前：".$esc['username']."\n";
		$notice_text .= "メールアドレス：".$esc['email']."\n";
		$notice_text .= "電話番号：".$esc['tel']."\n";
		$notice_text .= "お問い合わせ内容：".$esc['message']."\n";

		// 管理者通知メールの送信<!--  メールアドレス　-->
		mb_send_mail('miura_y@tenet-inc.jp',$notice_subject, $notice_text, $header);

	} else {
		$flag = 0;
	}
} else {
	$flag = 0;
}


// フラグに応じて表示する画面を切り替え
if($flag === 1) {
// 確認画面のHTMLコード
$selectbox = $_POST["selectbox"];
?>

<?php

//各項目を内容を取得
$username = $_POST['username'];
$email = $_POST['email'];
$tel = $_POST['tel'];
$selectbox = $_POST['selectbox'];
$message = $_POST['message'];

?>

<div id="page">
<div id="main" class="clearfix">
<div id="content">
<section id="entry" class="scrollify">
   <div class="section wrapper">
       <h1 class="h-main taC" id="a-entry">お問い合わせ</h1>
           <div id="mw_wp_form_mw-wp-form-4" class="mw_wp_form mw_wp_form_input  ">
					 <form method="post" action="">
					 <table>
               <tbody>
               <tr>
							   <label><th>■ 項目<em>必須</em></label></th>
                  <td>
                  <?php echo $selectbox;?>
                  </td>
               </tr>
               <tr>
                 <th><label>■ お名前<em>必須</em></label></th>
                 <td>
                 <?php echo htmlspecialchars($username,ENT_QUOTES,'UTF-8');?>
                 </td>
                </tr>
                <tr>
                 <th><label>■ 電話番号<em>必須</em></label></th>
                 <td>
                 <?php echo htmlspecialchars($tel,ENT_QUOTES,'UTF-8');?>
                 </td>
                </tr>
                <tr>
                 <th><label>■ メールアドレス<em>必須</em></label></th>
                 <td>
                 <?php echo htmlspecialchars($email,ENT_QUOTES,'UTF-8');?>
                 </td>
               </tr>
               <tr>
                 <th><label>■ お問い合わせ内容<em>必須</em></label></th>
                  <td>
                  <?php echo nl2br(htmlspecialchars($message,ENT_QUOTES,'UTF-8'));?>
                  </td>
               </tr>
							 </tbody>
               </table>
						

	 	<div class="input-area">
	 		 <input type='button' onclick='history.back()' value='戻る' class="btn-border">
	 		<input type="submit" name="submit" value="送信" class="btn-border">
	 		<input type="hidden" name="username" value="<?php echo $username;?>">
	 		<input type="hidden" name="email" value="<?php echo $email;?>">
	 		<input type="hidden" name="tel" value="<?php echo $tel;?>">
	 		<input type="hidden" name="selectbox" value="<?php echo $selectbox;?>">
	 		<input type="hidden" name="message" value="<?php echo $message;?>">
	 	</div>

	</form>
				<!-- end .mw_wp_form --></div>
                                   </div><!-- /.wrapper -->
                            </section>
			</div><!-- / #content -->
		</div><!-- / #main -->
	</div><!-- / #page -->

	<!-- データを受け渡すために一時的に保存 -->
	<input type="hidden" name="selectbox" value="<?php echo $esc['selectbox'] ?>">
	<input type="hidden" name="username" value="<?php echo $esc['username'] ?>">
	<input type="hidden" name="email" value="<?php echo $esc['email'] ?>">
	<input type="hidden" name="tel" value="<?php echo $esc['tel'] ?>">
	<input type="hidden" name="message" value="<?php echo $esc['message'] ?>">
</form>
<?php

} else if($flag === 2) {
// 送信完了画面のHTMLコード
?>
<div id="page">
<div id="main" class="clearfix">
<div id="content">
<section id="entry" class="scrollify">
   <div class="section wrapper">
       <h1 class="h-main taC" id="a-entry">お問い合わせ</h1>
           <div id="mw_wp_form_mw-wp-form-4" class="mw_wp_form mw_wp_form_input  ">
					 <p class="complete">送信が完了しました。<br>
お問い合わせ、あリがとうございます。</p>
				<!-- end .mw_wp_form --></div>
                                   </div><!-- /.wrapper -->
                            </section>
			</div><!-- / #content -->
		</div><!-- / #main -->
	</div><!-- / #page -->

<?php

} else {
// お問い合わせフォームのHTMLコード
	if(!empty($error)) {
?>
	<ul class="error">
	<?php foreach($error as $value) { ?>
		<li><?php echo $value; ?></li>
	<?php } ?>
	</ul>
<?php
	}
?>

<div id="page">
<div id="main" class="clearfix">
<div id="content">
<section id="entry" class="scrollify">
   <div class="section wrapper">
       <h1 class="h-main taC" id="a-entry">お問い合わせ</h1>
           <div id="mw_wp_form_mw-wp-form-4" class="mw_wp_form mw_wp_form_input  ">
					 <form method="post" action="">
							<table  class="pagephp">
               <tbody>

               <tr>
							   <label><th>■ 項目<em>必須</em></label></th>
                  <td>
	                 <select name="selectbox">
									 <option value="">選択してください</option>
                    <option value="お問い合わせ">お問い合わせ</option>
                    <!--<option value="ホームページ制作依頼">ホームページ制作依頼</option>  -->
                    <option value="新卒採用">新卒採用</option>
                    <option value="キャリア採用">キャリア採用</option>
                   </select>
                  </td>
               </tr>

               <tr>
                 <th><label>■ お名前<em>必須</em></label></th>
                 <td>
                  <input type="text" name="username" value="<?php if(!empty($esc['username'])) {echo $esc['username'];} ?>">
                 </td>
                </tr>

               <tr>
                 <th><label>■ 電話番号<em>必須</em></label></th>
                 <td>
                  <input type="tel" name="tel" value="<?php if(!empty($esc['tel'])) {echo $esc['tel'];} ?>">
                 </td>
                </tr>

               <tr>
                 <th><label>■ メールアドレス<em>必須</em></label></th>
                 <td>
                  <input type="email" name="email" value="<?php if(!empty($esc['email'])) {echo $esc['email'];} ?>">
                 </td>
               </tr>

               <tr>
                 <th style="vertical-align: top;"><label>■ お問い合わせ内容<em>必須</em></label></th>
                  <td>
                   <textarea cols="50" rows="8" name="message"><?php if(!empty($esc['message'])) {echo $esc['message'];} ?></textarea>
                  </td>
               </tr>

                </tbody>
               </table>

                <input type="submit" name="confirm" value="確認画面へ">

             </form>

				<!-- end .mw_wp_form --></div>
                                   </div><!-- /.wrapper -->
                            </section>
			</div><!-- / #content -->
		</div><!-- / #main -->
	</div><!-- / #page -->

<?php
}
?>


<footer id="footer2">
    <div id="footer-in" class="wrapper clearfix">
  
		<div class="cntL">
					<nav id="footer-nav" class="splitColumn">
						<div class="row column-3">
							<div class="col">
								<h2>MISSION</h2>
								<ul class="clearfix">
									<li><a href="message.html">CEO Message</a></li>
								</ul>
							</div>
							<div class="col">
								<h2>SERVICE</h2>
								<ul class="clearfix">
									<li><a href="ict.html">Mobile事業</a></li>
									<li><a href="Web.html">古物買取事業</a></li>
								</ul>
							</div>
							<div class="col">
								<h2>RECRUIT</h2>
								<ul class="clearfix">
									<li><a 
                    href="recruit.html">募集要項</a></li>
                <!-- <li><a 
                    href=""></a>
                </li>
                <li><a 
                    href=""></a>
                </li>-->
								</ul>
							</div>
						</div>
					</nav>
				</div>
				<div class="shikaku"><img  src="webc.png" alt=""></div>
				<div class="cntR">
					<!--<ul class="sharecard taR clearfix">
					<li>
						<a class="facebook" href=""><i class=""></i></a>
					</li>
					<li>
						<a class="twitter" href=""><i class="f"> </i></a>
					</li>
					<p>SNS OFFICIAL WEBSITE</p>
				</ul>-->
				</div>
      <hr class="clear">
      <p class="taC"><img src="logo.png" alt="株式会社TeNet" width="50"></p>
    </div>
    <div id="copyright">
      <div class="wrapper clearfix">
        <div class="cntL">
          <ul class="list-inline">
            <li><a href="privacy.html">プライバシーポリシー</a></li>
            <li><a href="sitemap">サイトマップ</a></li>
            <li><a href="index.php">お問い合わせ</a></li>
            <!--
            <li><a href="recruit.html">採用サイト</a></li>
          　-->
          </ul>
        </div>
        <div class="cntR">
          <small>Copyright &copy; TeNet Inc. All Rights Reserved.</small>
        </div>
      </div>
    </div>
  </footer>
</div><!--/#container -->

<script type="text/javascript" src="jquery.easing.js"></script>
<script type="text/javascript" src="smoothScrollEx.js"></script>
<script type="text/javascript" src="common.js"></script>

<!-- owl.carousel -->
<script>
$(document).ready(function() {
  var owl = $('.owl-carousel');
  owl.owlCarousel({
	items: 4,
	loop: true,
	nav: true,
	dots: true,
	//margin: 10,
	autoplay: true,
	autoplayTimeout: 2200,
	autoplayHoverPause: false,
	responsiveClass:true,
	responsive:{
		0:{
		    items:2,
		    nav:true
		},
		600:{
		    items:3,
		    nav:false
		},
		1000:{
		    items:4,
		    nav:true
		}
	}
  });
})
</script>

<!-- Flexslider -->
<script type="text/javascript" src="jquery.flexslider.js"></script>
<script type="text/javascript" charset="utf-8">
//Scrollify より後に読み込む
jQuery(document).ready(function() {
//jQuery(window).load(function() {
	jQuery('.flexslider').flexslider({
		animation: "fade",
		slideshowSpeed: 4000,
		animationSpeed: 1000,
		directionNav: false,
		controlNav: true,
		//randomize: true
	  });
  });
</script>

<link rel='stylesheet' id='twentyfifteen-fonts-css'  href='https:///fonts.googleapis.com/css?family=Noto+Sans%3A400italic%2C700italic%2C400%2C700%7CNoto+Serif%3A400italic%2C700italic%2C400%2C700%7CInconsolata%3A400%2C700&#038;subset=latin%2Clatin-ext' type='text/css' media='all' />
<link rel='stylesheet' id='genericons-css'  href='genericons.css' type='text/css' media='all' />
<link rel='stylesheet' id='twentyfifteen-style-css'  href='style.css' type='text/css' media='all' />

<link rel='stylesheet' id='mw-wp-form-css'  href='style.css' type='text/css' media='all' />
<script type='text/javascript' src='skip-link-focus-fix.js'></script>
<script type='text/javascript'>
/* <![CDATA[ */
var screenReaderText = {"expand":"<span class=\"screen-reader-text\">\u30b5\u30d6\u30e1\u30cb\u30e5\u30fc\u3092\u5c55\u958b<\/span>","collapse":"<span class=\"screen-reader-text\">\u30b5\u30d6\u30e1\u30cb\u30e5\u30fc\u3092\u9589\u3058\u308b<\/span>"};
/* ]]> */
</script>
<script type='text/javascript' src='functions.js'></script>
<script type='text/javascript' src='wp-embed.min.js'></script>
<script type='text/javascript' src='form.js'></script>

</body>
</html>

</body>
</html>