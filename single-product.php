
<?php

	// 初期処理
	$query_obj = get_queried_object();
	$tarms = get_the_terms(  $query_obj->ID , $category_name);
	
	// Start the loop.
	while ( have_posts() ) : the_post();

		// タイトル
		$title = get_the_title();

		// 日付
		$date = get_the_time('Y/m/d');	// （）内のフォーマットどおりに指定可能

		// 本文
		$html = get_the_content();

		// この記事のID
		$this_id = get_the_ID();

    // ACFで設定したカスタムフィールド製品名202505
    $value = get_field('item_name');

	// End of the loop.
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
		
		<div id="section_news" class="section section_news"><div class="section_inner wrap_md"><div class="delay">
		
			
			<div class="content"><div class="cf">
			
				<!-- 日付いらないので削除 -->
				<h3 class="title"><?php echo $title; ?></h3>

        <?php
$terms = get_the_terms(get_the_ID(), 'item-cam');
if ($terms && !is_wp_error($terms)) {
    foreach ($terms as $term) {
        echo '<a href="' . esc_url(get_term_link($term)) . '">' . esc_html($term->name) . '</a><br>';
    }
}
?>
        <?php var_dump(get_field('item-cam')); ?>

				<p><?php echo $value; ?></p>
	
				<div class="content mceContentBody">

<?php echo $html; ?>
			
				</div>
				<!-- // content  mceContentBody -->
				
				<div class="btn_white"><a href="/wp/product/">お取扱製品一覧に戻る</a></div>
				
			</div></div>
			<!-- // content -->
			
		
		</div></div></div>		
		<!-- // section_news -->	
	
<?php get_footer(); ?>