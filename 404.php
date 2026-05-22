<?php

	// 初期処理
	$query_obj = get_queried_object();
	$taxonomy_obj = get_taxonomy($query_obj->taxonomy);
	$taxomomy_label = esc_html($taxonomy_obj->label);
	
	// パス
	$temp_dir = get_bloginfo('template_directory');	// テンプレートディレクトリ
	
	get_header(); 

?>
	
	<div class="section_wrp">
		<div id="section01" class="section"><div class="section_inner"><div class="delay">
			
			<div class="content">
				
				<div class="single_column cf">
					<div class="notfound">
						<h4>指定されたページは存在しませんでした。</h4>
						<p>以下の問題が考えられます。</p>
						<ul>
							<li>ページが移動された、または削除されている</li>
							<li>URLの入力に誤りがある</li>
							<li>ページの掲載期間が終了し公開されていない</li>
							<li>一時的な問題によりサーバにアクセスできない</li>
						</ul>
						<p>お手数ですが下記よりお探しください</p>
						<p><a href="/">トップページへ</a></p>
					</div>
					
				</div>
				<!-- // single_column -->
	
			</div>
			<!-- // content -->
			
			
			
		</div></div></div>		
		<!-- // section_about -->
	
	</div>
	<!-- // section_wrp -->
	
<?php get_footer(); ?>