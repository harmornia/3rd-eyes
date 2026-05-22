<?php

	// 初期処理
	$query_obj = get_queried_object();
	$taxonomy_obj = get_taxonomy($query_obj->taxonomy);
	$taxomomy_label = esc_html($taxonomy_obj->label);
	
	// 変数に格納
	$post_name = esc_html(get_post_type_object(get_post_type())->label );	// カスタム投稿名
	$post_slug = esc_html(get_post_type_object(get_post_type())->name );	// カスタム投稿名（英字）

	$paged = (get_query_var('paged')) ? get_query_var('paged') : 1;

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
				<dl>
<?php
	// ループの開始処理
	$wp_query = new WP_Query();
	$param = array(
			'posts_per_page' => '20', // 表示件数。-1なら全件表示
			'paged' => $paged,	// 現在のページ数
			'post_type' => get_post_type(), // カスタム投稿タイプの名称を入れる
			'post_status' => 'publish', // 取得するステータス。publishなら一般公開のもののみ
			'orderby' => 'date', // 投稿順に並び替え
			'order' => 'DESC'
	);
	$wp_query->query($param);
	if($wp_query->have_posts()): while($wp_query->have_posts()) : $wp_query->the_post();
		
		// タイトル
		$title = get_the_title();
		
		// 日付
		$date = get_the_time('Y/m/d');	// （）内のフォーマットどおりに指定可能
		
		// パーマリンク
		$permalink = get_the_permalink();
?>
					<dt><?php echo $date; ?></dt>
					<dd><a href="<?php echo $permalink; ?>"><?php echo $title; ?></a></dd>
<?php
	endwhile; endif;	// ループの終了
?>
			
				</dl>
			
			</div></div>
			<!-- // content -->
			
<?php
	if (function_exists('wp_pagenavi')){
			wp_pagenavi();
	}
?>
			
		
		</div></div></div>		
		<!-- // section_news -->	
		
	
<?php if(0){ ?>
			
	<div class="visual">
		<img src="<?php echo get_template_directory_uri(); ?>/common/images/visual_02.jpg" alt="インサイトレポート">
	</div>
	
	<div class="section_wrp">
		
		<div class="section section_report"><div class="section_inner"><div class="delay">
			<h2 class="title">インサイトレポート一覧</h2>
			<p class="read">クオリティ・ワン アナリシス＆モデリング では、進化を遂げるテクノロジーとそれに呼応して変貌するマーケットやクリエイティブの動態を踏まえ、各種の社会動向分析、産業動向分析を行っています。</p>
			<p class="read">世の中の社会課題や企業経営に必要な継続性・先見性のための経営課題を抽出し、それらのソリューションをインサイトレポートとして情報発信いたします。</p>
			<ul class="linklist">
<?php
    $cat_all = get_terms( "report_category", "fields=all&get=all" );
    foreach($cat_all as $value):
 ?>
				<li><a href="#<?php echo $value->slug; ?>"><?php echo $value->name;?></a></li>
<?php endforeach; ?>
<?php wp_reset_query(); ?><!-- 忘れずにリセットする必要がある -->
			</ul>
			
<?php
    $cat_all = get_terms( "report_category", "fields=all&get=all" );
    foreach($cat_all as $value):
 ?>
 			<h3 id="<?php echo $value->slug; ?>" class="headline"><?php echo $value->name;?></h3>
			
<?php
	// ループの開始処理
	$wp_query = new WP_Query();
	$param = array(
			'posts_per_page' => '20', // 表示件数。-1なら全件表示
			'paged' => page,	// 現在のページ数
			'post_type' => get_post_type(), // カスタム投稿タイプの名称を入れる
			'tax_query' => array(
            array(
				'taxonomy' =>  $value->taxonomy ,
				'field' => 'slug',
				'terms' => $value->slug 
			)
			),
			'post_status' => 'publish', // 取得するステータス。publishなら一般公開のもののみ
			'orderby' => 'date', // 投稿順に並び替え
			'order' => 'DESC'
	);
	$wp_query->query($param);
	if($wp_query->have_posts()): while($wp_query->have_posts()) : $wp_query->the_post();
		// ターム名とスラッグを取得
		// ※カテゴリを利用しない場合は不要
		$terms = wp_get_object_terms($post->ID,"report_category");	// 第2引数にカスタム投稿タイプのカテゴリ名を指定（functionsで定義したもの）
		$termname = $terms[0]->name;
		$slug = $terms[0]->slug;
		$taxonomy = $terms[0]->taxonomy;
		
		// タイトル
		$title = get_the_title();
		
		// レポート番号
		$report_no = post_custom('report_no');
		
		// リード
		$read = nl2br(post_custom('read'));
		
		// 発刊・価格
		$published = post_custom('published');
		
		// パーマリンク
		$permalink = get_the_permalink();
?>
			<div class="content">
				<div class="tags">
					<p class="tag tag_white"><?php echo $report_no; ?></p>
				</div>
				<div class="linkarea">
					<h4 class="report_title"><a href="<?php echo $permalink; ?>"><?php echo $title; ?></a></h4>
					<p class="report_read"><?php echo $read; ?></p>
					<p class="report_date"><?php echo $published; ?></p>
				</div>
			</div>
			<!-- // content -->
<?php
	endwhile; endif;	// ループの終了
?>
		
<?php
	if (function_exists('wp_pagenavi')){
		wp_pagenavi();
	}
?>
			
<?php endforeach; ?>
		</div></div></div>		
		<!-- // section_report -->		
		
		<div class="section section_detail"><div class="section_inner"><div class="delay">
		
			<p class="note">インサイトレポートのご購入は、<a href="/contact/">お申込み＆お問合せ</a>からご連絡ください。ご入金を確認のうえ、インサイトレポート（CD（PDF）等）の送付をいたします。<br>
			発刊テーマ以外の産業動向分析のお問合せも受け付けています。<a href="/contact/">お申込み＆お問合せ</a>にご連絡ください。</p>
		</div></div></div>		
		<!-- // section_detail -->		
	
	
	</div>
	<!-- // section_wrp -->
<?php } ?>

<?php get_footer(); ?>
