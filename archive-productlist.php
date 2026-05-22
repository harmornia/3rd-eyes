<?php

	$paged = ( get_query_var('paged') ) ? get_query_var('paged') : 1;
	$current_maker    = isset( $_GET['maker'] )    ? sanitize_text_field( wp_unslash( $_GET['maker'] ) )    : '';
	$current_category = isset( $_GET['category'] ) ? sanitize_text_field( wp_unslash( $_GET['category'] ) ) : '';
	$current_sort     = isset( $_GET['sort'] )     ? sanitize_text_field( wp_unslash( $_GET['sort'] ) )     : 'default';

	$category_options = [ 'レコーダー', 'カメラ', 'アクセサリー', 'その他' ];
	if ( $current_category && ! in_array( $current_category, $category_options, true ) ) {
		$current_category = '';
	}

	$sort_options = [
		'default'   => [ 'orderby' => 'menu_order', 'order' => 'ASC',  'label' => 'デフォルト順' ],
		'name_asc'  => [ 'orderby' => 'title',      'order' => 'ASC',  'label' => '製品名順（昇順）' ],
		'name_desc' => [ 'orderby' => 'title',      'order' => 'DESC', 'label' => '製品名順（降順）' ],
		'new'       => [ 'orderby' => 'date',       'order' => 'DESC', 'label' => '新着順' ],
	];
	if ( ! array_key_exists( $current_sort, $sort_options ) ) {
		$current_sort = 'default';
	}

	// 登録されている全メーカーを取得
	$all_maker_ids = get_posts( [
		'post_type'      => 'productlist',
		'post_status'    => 'publish',
		'posts_per_page' => -1,
		'fields'         => 'ids',
	] );
	$maker_list = [];
	foreach ( $all_maker_ids as $pid ) {
		$m = get_field( 'pl_maker', $pid );
		if ( $m && ! in_array( $m, $maker_list, true ) ) {
			$maker_list[] = $m;
		}
	}
	sort( $maker_list );

	get_header();

?>

	<div class="pagetitle">
		<div class="pagetitle_content">
			<h1 class="title">お取扱製品</h1>
		</div>
		<!-- // pagetitle_content -->
	</div>
	<!-- // pagetitle -->

	<div id="section01" class="section section_productlist">
		<div class="container"><div class="delay">
			<div class="content">

			<form class="product_filter" method="get" action="<?php echo esc_url( get_post_type_archive_link( 'productlist' ) ); ?>">
				<div class="product_filter_item">
					<label for="pl_maker_filter">メーカー</label>
					<select id="pl_maker_filter" name="maker" onchange="this.form.submit()">
						<option value="">すべて</option>
						<?php foreach ( $maker_list as $maker ) : ?>
						<option value="<?php echo esc_attr( $maker ); ?>"<?php selected( $current_maker, $maker ); ?>><?php echo esc_html( $maker ); ?></option>
						<?php endforeach; ?>
					</select>
				</div>
				<div class="product_filter_item">
					<label for="pl_category_filter">カテゴリー</label>
					<select id="pl_category_filter" name="category" onchange="this.form.submit()">
						<option value="">すべて</option>
						<?php foreach ( $category_options as $cat ) : ?>
						<option value="<?php echo esc_attr( $cat ); ?>"<?php selected( $current_category, $cat ); ?>><?php echo esc_html( $cat ); ?></option>
						<?php endforeach; ?>
					</select>
				</div>
				<div class="product_filter_item">
					<label for="pl_sort_filter">並び替え</label>
					<select id="pl_sort_filter" name="sort" onchange="this.form.submit()">
						<?php foreach ( $sort_options as $key => $opt ) : ?>
						<option value="<?php echo esc_attr( $key ); ?>"<?php selected( $current_sort, $key ); ?>><?php echo esc_html( $opt['label'] ); ?></option>
						<?php endforeach; ?>
					</select>
				</div>
			</form>

			<div class="product_grid">

<?php
	$sort = $sort_options[ $current_sort ];
	$query_args = [
		'post_type'      => 'productlist',
		'post_status'    => 'publish',
		'posts_per_page' => 20,
		'paged'          => $paged,
		'orderby'        => $sort['orderby'],
		'order'          => $sort['order'],
	];
	$meta_conditions = [];
	if ( $current_maker ) {
		$meta_conditions[] = [
			'key'     => 'pl_maker',
			'value'   => $current_maker,
			'compare' => '=',
		];
	}
	if ( $current_category ) {
		$meta_conditions[] = [
			'key'     => 'pl_category',
			'value'   => $current_category,
			'compare' => '=',
		];
	}
	if ( $meta_conditions ) {
		$query_args['meta_query'] = array_merge( [ 'relation' => 'AND' ], $meta_conditions );
	}
	$wp_query = new WP_Query( $query_args );

	if ( $wp_query->have_posts() ) :
		while ( $wp_query->have_posts() ) : $wp_query->the_post();

			$title         = get_the_title();
			$permalink     = get_the_permalink();
			$pl_maker      = get_field('pl_maker');
			$pl_model      = get_field('pl_model');
			$pl_price      = get_field('pl_price');
			$pl_main_image = get_field('pl_main_image');
?>
			<div class="product_card">
				<div class="product_card_img">
					<?php if ( $pl_main_image ) : ?>
					<img src="<?php echo esc_url( pl_asset_url( $pl_main_image ) ); ?>" alt="<?php echo esc_attr( $title ); ?>">
					<?php else : ?>
					<img src="<?php echo esc_url( get_template_directory_uri() ); ?>/common/images/noimage.png" alt="<?php echo esc_attr( $title ); ?>">
					<?php endif; ?>
				</div>
				<div class="product_card_body">
					<?php if ( $pl_maker ) : ?>
					<p class="product_card_maker"><?php echo esc_html( $pl_maker ); ?></p>
					<?php endif; ?>
					<h3 class="product_card_title"><a href="<?php echo esc_url( $permalink ); ?>"><?php echo esc_html( $title ); ?></a></h3>
					<?php if ( $pl_model ) : ?>
					<p class="product_card_model"><?php echo esc_html( $pl_model ); ?></p>
					<?php endif; ?>
					
					<div class="btn_blue"><a href="<?php echo esc_url( $permalink ); ?>">詳細を見る</a></div>
				</div>
				<!-- // product_card_body -->
			</div>
			<!-- // product_card -->

<?php
		endwhile;
	else :
?>
			<p>製品情報が登録されていません。</p>
<?php
	endif;
	wp_reset_postdata();
?>

			</div>
			<!-- // product_grid -->

<?php
	// ページネーション
	if ( $wp_query->max_num_pages > 1 ) : ?>
		<div class="pagination">
		<?php echo paginate_links( [
			'base'      => add_query_arg( 'paged', '%#%', add_query_arg( array_filter( [ 'maker' => $current_maker, 'category' => $current_category, 'sort' => $current_sort !== 'default' ? $current_sort : '' ] ), get_post_type_archive_link( 'productlist' ) ) ),
			'format'    => '',
			'current'   => max( 1, get_query_var( 'paged' ) ),
			'total'     => $wp_query->max_num_pages,
			'prev_text' => '&laquo; 前へ',
			'next_text' => '次へ &raquo;',
		] ); ?>
		</div>
	<?php endif; ?>

		</div>
		<!-- // content -->

	</div></div>
	<!-- // section_productlist -->

<?php get_footer(); ?>
