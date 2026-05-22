<?php

	// 初期処理
	$title = $this_id = $pl_maker = $pl_model = $pl_description = '';
	$pl_price = $pl_cart_id = $pl_pdf_url = $pl_main_image = '';
	$pl_appearance_images = $pl_spec_headers = $pl_spec_table = '';

	while ( have_posts() ) : the_post();

		$title                = get_the_title();
		$this_id              = get_the_ID();
		$pl_maker             = get_field( 'pl_maker' );
		$pl_model             = get_field( 'pl_model' );
		$pl_description       = get_field( 'pl_description' );
		$pl_price             = get_field( 'pl_price' );
		$pl_cart_id           = get_field( 'pl_cart_id' );
		$pl_pdf_url           = get_field( 'pl_pdf_url' );
		$pl_main_image        = get_field( 'pl_main_image' );
		$pl_appearance_images = get_field( 'pl_appearance_images' );
		$pl_spec_headers      = get_field( 'pl_spec_headers' );
		$pl_spec_table        = get_field( 'pl_spec_table' );

	endwhile;
	wp_reset_query();

	get_header();

?>

	<div class="pagetitle">
		<div class="pagetitle_content">
			<h1 class="title">お取扱製品</h1>
		</div>
		<!-- // pagetitle_content -->
	</div>
	<!-- // pagetitle -->

	<nav class="breadcrumb" aria-label="パンくずリスト">
		<ol class="breadcrumb_list">
			<li class="breadcrumb_item"><a href="/">ホーム</a></li>
			<li class="breadcrumb_item"><a href="<?php echo get_post_type_archive_link('productlist'); ?>">お取扱製品</a></li>
			<li class="breadcrumb_item breadcrumb_current" aria-current="page"><?php echo esc_html( $title ); ?></li>
		</ol>
	</nav>
	<!-- // breadcrumb -->

	<?php
	if ( $pl_maker === 'T-Eye' ) :
		$sibling_posts = get_posts( array(
			'post_type'      => 'productlist',
			'posts_per_page' => -1,
			'orderby'        => array( 'menu_order' => 'ASC', 'date' => 'ASC' ),
			'meta_query'     => array(
				array(
					'key'   => 'pl_maker',
					'value' => $pl_maker,
				),
			),
		) );
		if ( count( $sibling_posts ) > 1 ) :
	?>
	<div class="localnav_link">
		<ul>
			<?php foreach ( $sibling_posts as $sibling ) : ?>
			<li><a href="<?php echo esc_url( get_permalink( $sibling->ID ) ); ?>"><?php echo esc_html( $sibling->post_title ); ?></a></li>
			<?php endforeach; ?>
		</ul>
	</div>
	<!-- // localnav_link -->
	<?php
		endif;
	endif;
	?>

	<div id="section01" class="section section_product_detail"><div class="container"><div class="delay">

		<div class="headline">
			<h2><?php echo esc_html( $title ); ?></h2>
			<?php if ( $pl_model ) : ?>
				<p class="model"><?php echo esc_html( $pl_model ); ?></p>
			<?php endif; ?>
		</div>
		<!-- // headline -->

		<?php if ( $pl_main_image ) : ?>
			<?php
			$pl_main_image_url = pl_asset_url( $pl_main_image );
			?>
			<div class="fitimg">
				<img src="<?php echo esc_url( $pl_main_image_url ); ?>" alt="<?php echo esc_attr( $title ); ?>" class="product_detail_img">
			</div>
		<?php endif; ?>

		<?php if ( $pl_description ) : ?>
		<?php
		// 新パーサー関数でHTML変換（[TABLE]、[GRID]、##見出し対応）
		echo parse_product_description( $pl_description );
		?>
		<?php endif; ?>

		<?php if ( $pl_appearance_images ) : ?>
		<div class="headbar"><h3>外観</h3></div>
		<div class="content">
			<div class="slider_contents">
				<div class="slider">
					<ul class="container">
						<?php 
						$appearance_images = explode( '|', $pl_appearance_images );
						foreach ( $appearance_images as $image ) :
							$image = trim( $image );
							if ( $image ) :
						?>
							<li><img src="<?php echo esc_url( pl_asset_url( $image ) ); ?>" alt="<?php echo esc_attr( $title ); ?> 外観画像"/></li>
						<?php 
							endif;
						endforeach; 
						?>
					</ul>
				</div>
				<!-- // slider -->
			</div>
			<!-- // slider_contents -->
		</div>
		<!-- // content -->
		<?php endif; ?>

		<?php if ( $pl_spec_table ) : ?>
		<div class="headbar"><h3>仕様</h3></div>
		<div class="content">
			<?php
			// 新レンダリング関数で仕様表を出力（colspan対応）
			echo render_spec_table( $pl_spec_headers, $pl_spec_table );
			?>
		</div>
		<!-- // content -->
		<?php endif; ?>

		<?php if ( $pl_cart_id && $pl_price ) : ?>
		<div class="cart_add_widget mt40"
			 data-product-id="<?php echo esc_attr( $pl_cart_id ); ?>"
			 data-product-name="<?php echo esc_attr( $title . ( $pl_model ? '（' . $pl_model . '）' : '' ) ); ?>"
			 data-product-price="<?php echo esc_attr( $pl_price ); ?>">
			<div class="product_action_qty">
				<label>数量</label>
				<div class="qty_spinner">
					<button type="button" class="qty_btn qty_minus">−</button>
					<input type="number" value="1" min="1">
					<button type="button" class="qty_btn qty_plus">+</button>
				</div>
			</div>
			<div class="btn_cart"><button type="button" class="btn_add_to_cart">カートに追加</button></div>
			<?php if ( $pl_pdf_url ) : ?>
			<div class="btn_pdf"><a href="<?php echo esc_url( pl_asset_url( $pl_pdf_url, '/common/pdf/' ) ); ?>" target="_blank">資料ダウンロード</a></div>
			<?php endif; ?>
		</div>
		<?php endif; ?>

		<p class="back_link"><a href="<?php echo get_post_type_archive_link('productlist'); ?>">&laquo; お取扱製品一覧に戻る</a></p>

	</div></div></div>
	<!-- // section_product_detail -->

<?php get_footer(); ?>
