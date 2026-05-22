<?php

	global $post_name;
	global $pagetitle;

	$navi_current =  ' current';
	
	$ogtype = "article";
	
	$this_url = (empty($_SERVER["HTTPS"]) ? "http://" : "https://") . $_SERVER["HTTP_HOST"] . $_SERVER["REQUEST_URI"];
	
	if(is_home()){

		// トップページ
		$page_title = get_bloginfo('name');
		$nav_top = $navi_current;

	}
	if(is_post_type_archive()){

		// 一覧ページ共通
		$page_title =  $post_name . "：".get_bloginfo('name');

		if(is_post_type_archive('topics')){
			$nav_news = $navi_current;
		}
		if(is_post_type_archive('productlist')){
			$nav_product = $navi_current;
		}
	}
	if(is_singular()){
		
		// 詳細ページ共通
		$pagetitle = get_the_title();
		$page_title = get_the_title() . "：お知らせ：" . get_bloginfo('name');

		if(is_singular('topics')){
			$nav_news = $navi_current;
		}
		if(is_singular('productlist')){
			$nav_product = $navi_current;
		}
	}
	if(is_tax()){
		
		// タクソノミ一覧ページ共通
		global $tag_name;
		$pagetitle = $tag_name;
		$page_title = $tag_name . "：". $post_name . "：".get_bloginfo('name');
		
	}
	if(is_page()){
		
		// 固定ページ
		$pagetitle = get_the_title();
		$page_title =  get_the_title() . "：" . get_bloginfo('name');
		
		// ページタイトル
		$parent_id = $post->post_parent;
		if ($parent_id) {
			$pagetitle = get_the_title($parent_id);
			$pagesubtitle = get_the_title();
			//$page_title =  $page_title . "：" . get_the_title() . "：" . get_bloginfo('name');
		}
		
		$parent_id = $post->post_parent; //親ページのIDを取得
		$parent_slug = get_post($parent_id)->post_name; //親スラッグ
		if(is_page("service") || strcmp($parent_slug,"service")===0){
			$nav_service = $navi_current;
		}
		if(is_page("introduction") || strcmp($parent_slug,"introduction")===0){
			$nav_introduction = $navi_current;
		}
		if(is_page("support") || strcmp($parent_slug,"support")===0){
			$nav_support = $navi_current;
		}
		if(is_page("area") || strcmp($parent_slug,"area")===0){
			$nav_area = $navi_current;
		}
		if(is_page("product") || strcmp($parent_slug,"product")===0){
			$nav_product = $navi_current;
		}
		if(is_page("contact")){
			$nav_contact = $navi_current;
		}
		if(is_page("patentlist")){
			$nav_patent = $navi_current;
		}
		
	}
	if(is_search()){
		
		// 検索結果ページ
		$page_title =  "検索結果" . "：" . get_bloginfo('name');
		
	}
	
?>

<!doctype html>
<html lang="ja">
<head>
<meta charset="UTF-8">
<title><?php echo $page_title; ?>：防犯カメラ、監視カメラのコンサルティングから販売、保守まで承ります</title>
<meta name="Keywords" content="防犯カメラ、監視カメラなど防犯機器のコンサルティングをはじめ、販売、設置、保守に至るまでワンストップで承ります。">
<meta name="description" content="防犯カメラ,監視カメラ,カメラレンタル,販売,設置,防犯コンサルティング">
<meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0,maximum-scale=2,user-scalable=1">

<meta property="og:type" content="website">
<meta property="og:site_name" content="株式会社サードアイズ" />
<meta property="og:title" content="防犯カメラ、監視カメラのコンサルティング：株式会社サードアイズ">
<meta property="og:description" content="防犯カメラ、監視カメラなど防犯機器のコンサルティングをはじめ、販売、設置、保守に至るまでワンストップで承ります。">
<meta property="og:url" content="http://www.3rd-eyes.co.jp">
<meta property="og:image" content="http://www.3rd-eyes.co.jp/common/images/ogpimg.jpg">
<meta property="og:locale" content="ja_JP">

<?php
$requestUri = $_SERVER['REQUEST_URI'];
$parsedUrl = parse_url($requestUri);
$path = $parsedUrl['path'];
if($path == '/aa'): ?>
	<meta property="og:loe" content="<?php echo $path; ?>">
<?php endif; ?>

<?php wp_head(); ?>

<script src="https://kit.fontawesome.com/ee88a33cf1.js" crossorigin="anonymous"></script>

<!-- RSS Feed -->
<script src="https://www.jquery-plugins.net/js/jquery.rss.min.js"></script>
<script type="text/javascript">
  let time;

	(function($){
  $(function() {
    if ($('.rss_news')[0]) {
      $('.rss_news').rssfeed(
        'https://news.google.com/rss/search?q=%E9%98%B2%E7%8A%AF%E3%82%AB%E3%83%A1%E3%83%A9&hl=ja&gl=JP&ceid=JP:ja',
        {
          header: true,
          titletag: 'h5',
          date: true,
          content: false
        },
        function() {
          time = setInterval(check, 100);
        }
      );
    }
  });

  function check() {
    if ($(".rssBody")[0]) {
      clearInterval(time);
      $('.rssBody').append('<div class="more_content"><ul></ul></div>');
      for (let i = 3; i < 10; i++) {
        $('.more_content ul').append($('.rssBody li').eq(i));
      }
      $('.more_content ul').slideUp(0);
      // initMoreContents(); ←必要に応じて定義 or 削除
    }
  }
	})(jQuery);
</script>

</head>

<body id="page" class="top">
<header>	
	<div class="header_top_bar">
		<div class="header_top_inner">
			<div class="header_top_row wrap_lg">
				<a class="logo" href="/"><img src="<?php echo get_template_directory_uri(); ?>/common/images/logo.jpg?v202305" alt="株式会社サードアイズ"/></a>
				
				<div class="pc nav">
					<ul class="navlist">
						<li class="about"><a href="/company/">会社案内</a></li>
						<li class="news"><a href="/topics/">お知らせ</a></li>
						<li class="agency"><a href="/agency/">代理店募集</a></li>
						<li class="recruit"><a href="/recruit/">採用情報</a></li>
						<li class="sp_tb contact<?php echo $nav_contact; ?>"><a href="/contact/">お問い合わせ</a></li>
					</ul>
					<a class="header_cart_btn" href="/cart/"><i class="fas fa-shopping-cart"></i>カート</a>
				<div class="btn_blue"><a href="/contact/">お問い合わせ</a></div>
				</div>
				<!-- // nav -->
				<div class="header_cta_btns sp_tb">
					<a class="header_cart_btn" href="/cart/"><i class="fas fa-shopping-cart"></i>カート</a>
					<div class="btn_blue"><a href="/contact/">お問い合わせ</a></div>
					<div class="menubtn menu_icon"><a class="menu-trigger" href="javascript:void(0);"><span></span><span></span><span></span></a></div>
				</div>
			</div>
			<!-- // header -->
			
			<div class="menu sp_tb">
				<div class="menu_bg"></div>
				<div class="menu_nav">
					<div class="closebtn"><a href="javascript:void(0)">close</a></div>
				</div>
			</div>
		</div>
		<!-- // header_top_inner -->
	</div>
	<!-- // header_top_bar -->
	
	<div class="header_nav_bar"><div class="content_width">
		<div class="header_nav">
			<ul class="navlist">
				<li class="index<?php echo $nav_top; ?>"><a href="/">トップ</a></li>
				<li class="service<?php echo $nav_service; ?>"><a href="/service/">サービス</a>
					<div class="subnav">
						<ul>
							<li class="sec"><a href="/service/security_camera/">防犯カメラ・防犯コンサルティング</a></li>
							<li class="dfr"><a href="/service/df-r/">ネットワークカメラ録画<span class="icon">DF-R</span></a></li>
							<li class="livenet"><a href="/service/livenet/">映像遠隔観覧システム<span class="icon">LIVE NET</span></a></li>
							<li class="dfj"><a href="/service/df-j/">映像データ連動システム<span class="icon">DF-J</span></a></li>
							<li class="dfs"><a href="/service/signage-rental/">デジタルサイネージ<span class="icon">Signage-Rental</span></a></li>
							<li class="dfs"><a href="/service/asc/">ASC<span class="icon">顔認証システム</span></a></li>
							<li class="dfs"><a href="/service/cms/">CMS<span class="icon">マーケティングシステム</span></a></li>
							<li class="dfs"><a href="/service/guard/">通用口ガードマン</a></li>
							<li class="dfs"><a href="/service/floor/">エリア別混雑状況表示システム</a></li>
							<li class="blank_link"><a href="/camera-rental/">防犯カメラレンタル事業部</a></li>
						</ul>
					</div>
				</li>
				<li class="introduction<?php echo $nav_introduction; ?>"><a href="/introduction/">導入について</a>
					<div class="subnav">
						<ul>
							<li class="introduction_flow"><a href="/introduction/#flow">導入の流れ</a></li>
							<li class="introduction_flow"><a href="/introduction/#camera">防犯カメラ設置工事</a></li>
							<li class="introduction_works"><a href="/introduction/works/">導入実績</a></li>
						</ul>
					</div>
				</li>
				<li class="support<?php echo $nav_support; ?>"><a href="/support/">サポート</a></li>
				<li class="area<?php echo $nav_area; ?>"><a href="/area/">対応エリア</a>
					<div class="subnav">
						<ul>
							<li><a href="/area/camera/">カメラ・LAN工事</a></li>
							<li><a href="/area/display/">モニター・プロジェクター工事</a></li>
							<li><a href="/area/accesspoint/">アクセスポイント工事</a></li>
							<li><a href="/area/network/">ネットワークサポート</a></li>
						</ul>
					</div>
				</li>
				<li class="product<?php echo $nav_product; ?>"><a href="/product/">製品情報</a>
					<div class="subnav">
						<ul>
							<li><a href="/product/">製品情報</a></li>
							<li><a href="/productlist/t-eye_boxcam/">T-Eye：ボックス型CCDカメラ</a></li>
							<li><a href="/productlist/t-eye_domecam/">T-Eye：ドーム型カメラ</a></li>
							<li><a href="/productlist/t-eye_rec/">T-Eye：デジタルビデオレコーダー</a></li>
							<li><a href="/product/camera/">選び方のポイント：カメラ</a></li>
							<li><a href="/product/recorder/">選び方のポイント：レコーダー</a></li>
							<li><a href="/product/rec-support/">レコーダーの操作説明</a></li>
						</ul>
					</div>
				</li>
				<li class="patent<?php echo $nav_patent; ?>"><a href="/patentlist/">取得特許一覧</a></li>
			</ul>
		</div>
		<!-- // header_nav -->
	</div></div>
	<!-- // header_nav_bar -->
</header>
<main class="<?php 
	if(is_home()) echo 'page-top';
	elseif(is_page()) {
		$current_slug = get_post_field('post_name', get_the_ID());
		echo 'page-' . $current_slug;
	}
	elseif(is_post_type_archive('topics')) echo 'page-topics';
	elseif(is_post_type_archive('product')) echo 'page-product-archive';
	elseif(is_singular('topics')) echo 'page-single-topic';
	elseif(is_singular('product')) echo 'page-single-product';
	else echo 'page-default';
?>">	
	<div class="section_wrp">
