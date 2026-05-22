<?php
/**
 * header-rental.php
 * 防犯カメラレンタル事業部 専用ヘッダー
 * BEM記法で実装（本サイト header.php とは独立）
 */

// 現在ページのスラッグを取得してナビのcurrent判定に使用
$rental_current_slug = '';
if ( is_page() ) {
	$rental_current_slug = get_post_field( 'post_name', get_the_ID() );
}
$rental_nav_items = array(
	'camera-rental' => '/camera-rental/',
	'equipment'     => '/camera-rental/equipment/',
	'faq'           => '/camera-rental/faq/',
	'case'          => '/camera-rental/case/',
	'plan'          => '/camera-rental/plan/',
);
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title><?php wp_title( '|', true, 'right' ); ?><?php bloginfo( 'name' ); ?></title>
	<meta name="description" content="防犯カメラのレンタルサービス。低コストで手軽に防犯カメラを導入できます。">
	<meta name="robots" content="index, follow">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>

<header class="site-header">

	<!-- ── 上段：ロゴ ／ 会社ナビ ／ CTAボタン ── -->
	<div class="site-header__top">
		<div class="site-header__top-inner">

			<div class="site-header__logo">
				<?php // TODO: レンタル用ロゴ画像に変更 ?>
				<a href="<?php echo esc_url( home_url( '/camera-rental/' ) ); ?>" class="site-header__logo-link">
					<img
						src="<?php echo esc_url( get_template_directory_uri() ); ?>/common/images/logo.jpg"
						alt="3rd-eyes"
						class="site-header__logo-img"
					>
					<span class="site-header__logo-subtitle">防犯カメラレンタル事業部</span>
				</a>
			</div>

			<div class="site-header__top-right">
				<nav class="site-header__company-nav" aria-label="会社情報ナビゲーション">
					<a href="<?php echo esc_url( home_url( '/company/' ) ); ?>" class="site-header__company-nav-link">会社案内</a>
					<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="site-header__company-nav-link site-header__company-nav-link--external" target="_blank" rel="noopener noreferrer">
						サードアイについて
						<svg class="site-header__external-icon" xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/></svg>
					</a>
				</nav>
				<a href="<?php echo esc_url( home_url( '/camera-rental/apply/' ) ); ?>" class="site-header__cta-btn">お申し込み</a>

				<button class="site-header__menu-trigger" id="rentalMenuTrigger" aria-label="メニューを開く" aria-expanded="false">
					<span class="site-header__menu-bar"></span>
					<span class="site-header__menu-bar"></span>
					<span class="site-header__menu-bar"></span>
				</button>
			</div>

		</div>
	</div>

	<!-- ── 下段：メインナビ ── -->
	<div class="site-header__nav-bar">
		<div class="site-header__nav-bar-inner">
			<nav class="site-header__nav" aria-label="メインナビゲーション">
				<ul class="site-header__nav-list">
					<?php
					$rental_nav_labels = array(
						'camera-rental' => 'TOP',
						'equipment'     => 'レンタル機器',
						'faq'           => 'よくある質問',
						'case'          => '設置事例',
						'plan'          => '料金プラン',
					);
					foreach ( $rental_nav_labels as $slug => $label ) :
						$is_current = ( $rental_current_slug === $slug ) ? ' site-header__nav-link--current' : '';
					?>
					<li class="site-header__nav-item">
						<a href="<?php echo esc_url( home_url( $rental_nav_items[ $slug ] ) ); ?>" class="site-header__nav-link<?php echo $is_current; ?>"><?php echo esc_html( $label ); ?></a>
					</li>
					<?php endforeach; ?>
				</ul>
			</nav>
		</div>
	</div>

</header>

<!-- SP スライドナビ（TB以下で表示） -->
<div class="site-header__sp-nav" id="rentalSpNav" aria-hidden="true">
	<ul class="site-header__sp-nav-list">
		<li><a href="<?php echo esc_url( home_url( '/camera-rental/' ) ); ?>">TOP</a></li>
		<li><a href="<?php echo esc_url( home_url( '/camera-rental/equipment/' ) ); ?>">レンタル機器</a></li>
		<li><a href="<?php echo esc_url( home_url( '/camera-rental/faq/' ) ); ?>">よくある質問</a></li>
		<li><a href="<?php echo esc_url( home_url( '/camera-rental/case/' ) ); ?>">設置事例</a></li>
		<li><a href="<?php echo esc_url( home_url( '/camera-rental/plan/' ) ); ?>">料金プラン</a></li>
		<li><a href="<?php echo esc_url( home_url( '/company/' ) ); ?>">会社案内</a></li>
		<li><a href="<?php echo esc_url( home_url( '/camera-rental/apply/' ) ); ?>">お申し込み</a></li>
	</ul>
	<div class="site-header__sp-nav-close">
		<button class="site-header__sp-nav-close-btn" id="rentalNavClose" aria-label="メニューを閉じる">close</button>
	</div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
	var trigger = document.getElementById('rentalMenuTrigger');
	var nav     = document.getElementById('rentalSpNav');
	var closeBtn = document.getElementById('rentalNavClose');

	function openNav() {
		nav.setAttribute('aria-hidden', 'false');
		trigger.setAttribute('aria-expanded', 'true');
		document.body.style.overflow = 'hidden';
	}

	function closeNav() {
		nav.setAttribute('aria-hidden', 'true');
		trigger.setAttribute('aria-expanded', 'false');
		document.body.style.overflow = '';
	}

	trigger.addEventListener('click', function () {
		if (trigger.getAttribute('aria-expanded') === 'true') {
			closeNav();
		} else {
			openNav();
		}
	});

	if (closeBtn) {
		closeBtn.addEventListener('click', closeNav);
	}

	nav.querySelectorAll('a').forEach(function (link) {
		link.addEventListener('click', closeNav);
	});
});
</script>
