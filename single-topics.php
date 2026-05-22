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

	// End of the loop.
	endwhile;
	wp_reset_query();
	
	get_header(); 

?>
	
		<div class="pagetitle">
			<div class="pagetitle_content">
				<h1 class="title">お知らせ</h1>
			</div>
			<!-- // pagetitle_content -->
		</div>
		<!-- // pagetitle -->
		
		<div id="section_news" class="section section_news"><div class="section_inner wrap_md"><div class="delay">
		
			
			<div class="content"><div class="cf">
			
				<p class="date"><?php echo $date; ?></p>
				<h3 class="title"><?php echo $title; ?></h3>
	
				<div class="content mceContentBody">

<?php echo $html; ?>
			
				</div>
				<!-- // content  mceContentBody -->
				
				<div class="btn_white"><a href="/topics/">お知らせ一覧に戻る</a></div>
				
			</div></div>
			<!-- // content -->
			
		
		</div></div></div>		
		<!-- // section_news -->	
	
<?php get_footer(); ?>