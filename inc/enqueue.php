<?php
//----------------------------------------------------------------------------------------------------
//
//  スタイル・スクリプト読み込み（フロント専用）
//
//----------------------------------------------------------------------------------------------------

function my_enqueue_styles() {
	// 営業用ポータルは専用CSSのみ使用するため共通CSSを読み込まない
	if ( is_page_template( 'page-templates/page-salesporta.php' ) ) {
		return;
	}

	$style_path           = get_theme_file_path( '/common/css/style.css' );
	$bootstrap_path       = get_theme_file_path( '/common/css/bootstrap.css' );
	$all_path             = get_theme_file_path( '/common/css/all.css' );
	$jquery_bxslider_path = get_theme_file_path( '/common/js/plugins/bxslider/jquery.bxslider.css' );

	if ( file_exists( $style_path ) ) {
		wp_enqueue_style( 'style', get_template_directory_uri() . '/common/css/style.css', array(), filemtime( $style_path ), 'all' );
	}
	if ( file_exists( $bootstrap_path ) ) {
		wp_enqueue_style( 'bootstrap', get_template_directory_uri() . '/common/css/bootstrap.css', array(), filemtime( $bootstrap_path ), 'all' );
	}
	if ( file_exists( $all_path ) ) {
		wp_enqueue_style( 'all', get_template_directory_uri() . '/common/css/all.css', array(), filemtime( $all_path ), 'all' );
	}
	if ( file_exists( $jquery_bxslider_path ) ) {
		wp_enqueue_style( 'jquery.bxslider', get_template_directory_uri() . '/common/js/plugins/bxslider/jquery.bxslider.css', array(), filemtime( $jquery_bxslider_path ), 'all' );
	}
}
add_action( 'wp_enqueue_scripts', 'my_enqueue_styles' );

function my_enqueue_scripts() {
	wp_enqueue_script( 'jquery' );

	$js_base = get_template_directory_uri() . '/common/js/';
	$js_path = get_template_directory() . '/common/js/';

	wp_enqueue_script( 'my-bootstrap.bundle.min',    $js_base . 'bootstrap.bundle.min.js',            array( 'jquery' ), filemtime( $js_path . 'bootstrap.bundle.min.js' ),            true );
	wp_enqueue_script( 'my-imagesloaded.pkgd',       $js_base . 'plugins/imagesloaded.pkgd.js',       array( 'jquery' ), filemtime( $js_path . 'plugins/imagesloaded.pkgd.js' ),       true );
	wp_enqueue_script( 'my-jquery.easing.1.3',       $js_base . 'plugins/jquery.easing.1.3.js',       array( 'jquery' ), filemtime( $js_path . 'plugins/jquery.easing.1.3.js' ),       true );
	wp_enqueue_script( 'my-jquery.depend',           $js_base . 'plugins/jquery.depend.js',           array( 'jquery' ), filemtime( $js_path . 'plugins/jquery.depend.js' ),           true );
	wp_enqueue_script( 'my-jquery.bxslider',         $js_base . 'plugins/bxslider/jquery.bxslider.js',array( 'jquery' ), filemtime( $js_path . 'plugins/bxslider/jquery.bxslider.js' ),true );
	wp_enqueue_script( 'my-jquery.zrssfeed',         $js_base . 'plugins/jquery.zrssfeed.js',         array( 'jquery' ), filemtime( $js_path . 'plugins/jquery.zrssfeed.js' ),         true );
	wp_enqueue_script( 'my-velocity.min',            $js_base . 'plugins/velocity.min.js',            array( 'jquery' ), filemtime( $js_path . 'plugins/velocity.min.js' ),            true );
	wp_enqueue_script( 'my-utils',                   $js_base . 'utils.js',                           array( 'jquery' ), filemtime( $js_path . 'utils.js' ),                           true );
	wp_enqueue_script( 'my-contents',                $js_base . 'contents.js',                        array( 'jquery', 'my-utils' ), filemtime( $js_path . 'contents.js' ),            true );

	wp_enqueue_script( 'my-cart', $js_base . 'cart.js', array( 'jquery' ), filemtime( $js_path . 'cart.js' ), true );
	wp_localize_script( 'my-cart', 'cart_ajax', array(
		'ajax_url' => admin_url( 'admin-ajax.php' ),
		'nonce'    => wp_create_nonce( 'cart_submit_order' ),
	) );
}
add_action( 'wp_enqueue_scripts', 'my_enqueue_scripts' );

// ============================================
// レンタルページ専用アセット
// ============================================

function is_rental_page() {
	return is_page_template( [ 'page-templates/page-rental-base.php', 'page-templates/page-rental-top.php' ] );
}

function rental_enqueue_assets() {
	if ( ! is_rental_page() ) {
		return;
	}

	wp_dequeue_style( 'style' );
	wp_dequeue_style( 'bootstrap' );
	wp_dequeue_style( 'all' );
	wp_dequeue_style( 'jquery.bxslider' );

	wp_enqueue_style(
		'rental-noto-sans-jp',
		'https://fonts.googleapis.com/css2?family=Noto+Sans+JP:wght@400;500;700&display=swap',
		[],
		null
	);

	$rental_css_path = get_template_directory() . '/common/css/scss/rental.css';
	if ( file_exists( $rental_css_path ) ) {
		wp_enqueue_style( 'rental-style', get_template_directory_uri() . '/common/css/scss/rental.css', [ 'rental-noto-sans-jp' ], filemtime( $rental_css_path ) );
	}

	$rental_tabs_js = get_template_directory() . '/common/js/rental-tabs.js';
	if ( file_exists( $rental_tabs_js ) ) {
		wp_enqueue_script( 'rental-tabs', get_template_directory_uri() . '/common/js/rental-tabs.js', [], filemtime( $rental_tabs_js ), true );
	}

	$rental_apply_js = get_template_directory() . '/common/js/rental-apply.js';
	if ( file_exists( $rental_apply_js ) ) {
		wp_enqueue_script( 'rental-apply', get_template_directory_uri() . '/common/js/rental-apply.js', [], filemtime( $rental_apply_js ), true );
	}
}
add_action( 'wp_enqueue_scripts', 'rental_enqueue_assets', 20 );

// ============================================
// salesporta 専用アセット
// ============================================

function salesporta_enqueue_assets() {
	if ( ! is_page_template( 'page-templates/page-salesporta.php' ) ) {
		return;
	}

	$salesporta_css_path = get_template_directory() . '/common/css/salesporta.css';
	if ( file_exists( $salesporta_css_path ) ) {
		wp_enqueue_style( 'salesporta', get_template_directory_uri() . '/common/css/salesporta.css', array(), filemtime( $salesporta_css_path ), 'all' );
	}
}
add_action( 'wp_enqueue_scripts', 'salesporta_enqueue_assets', 20 );
