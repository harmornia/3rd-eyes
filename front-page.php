<?php

get_header(); /* header.php */

?>

		<style>
		.mainvisual { background-image: url('<?php echo mlib('top_hero-pc.jpg'); ?>'); }
		@media screen and (max-width: 768px) {
			.mainvisual { background-image: url('<?php echo mlib('top_hero-sp.jpg'); ?>'); }
		}
		</style>

		<div class="mainvisual">
			<div class="mainvisual_content">
				<div class="mainvisual_group">
					<h1 class="mainvisual_title">防犯カメラ、<br><span>ご相談ください。</span></h1>
					<div class="badges">
						<p class="hover badge"><img src="<?php echo mlib('top_hero-badge-01.png'); ?>" width="320" height="130" alt="公益社団法人 日本防犯設備協会"/></p>
						<p class="hover badge"><a href="/introduction/works/"><img src="<?php echo mlib('top_hero-badge-02.png'); ?>" width="320" height="130" alt="導入実績 78,000現場以上"/></a></p>
					</div>
					<div class="btn_cta"><a href="/service/">詳しくはこちら</a></div>
				</div>
			</div>
			<!-- // mainvisual_content -->
		</div>
		<!-- // mainvisual -->

		<div class="section">
			<div class="section_inner">
				<div class="delay">
					<div class="content con-cta">
						<div class="bg-blue01">
							<picture>
								<source media="(max-width: 768px)" srcset="<?php echo get_template_directory_uri(); ?>/common/images/bnr/con-cta-sp.png">
								<!-- <source media="(max-width: 990px)" srcset="<?php echo get_template_directory_uri(); ?>/common/images/bnr/con-cta-tb.png"> -->
								<img src="<?php echo get_template_directory_uri(); ?>/common/images/bnr/con-cta-pc.png" alt="">
							</picture>
							<div class="btn_cta sp"><a href="/contact/">お見積り・ご相談はこちら</a></div>
						</div>
						<div class="btn_cta pc"><a href="/contact/">お見積り・ご相談はこちら</a></div>
					</div>
					
					<div class="headline">
						<h2>防犯診断、ご提案、設置。</h2>
						<p class="read">防犯カメラの販売からカメラ設置後の保守まで<br>ワンストップでサービスをご提供しております。</p>
					</div>
					<div class="content">
						<div class="grid grid_3">
							<div class="grid_item card">
								<div class="fitimg">
									<img src="<?php echo mlib('top_thum-service.jpg'); ?>" alt="Photo" />
								</div>
								<h3><a href="/service/security_camera/">防犯コンサルティング</a></h3>
								<p>多様なメーカーの製品知識を生かし、最も必要なセキュリティシステムを提案します。防犯コンサルティングは全国エリアにて対応いたします。お気軽にご相談ください。</p>
								<div class="btn_blue"><a href="/service/security_camera/">詳しく見る</a></div>
							</div>
							<div class="grid_item card">
								<div class="fitimg">
									<img src="<?php echo mlib('top_thum-product.jpg'); ?>" alt="Photo" />
								</div>
								<h3><a href="/product/">製品情報</a></h3>
								<p>サードアイズでは全ての防犯メーカーの製品の取り扱いが可能です。信頼性とコストパフォーマンスに優れた機器を選定し、ご提案いたします。</p>
								<div class="btn_blue"><a href="/product/">詳しく見る</a></div>
							</div>
							<div class="grid_item card">
								<div class="fitimg">
									<img src="<?php echo mlib('top_thum-solution.jpg'); ?>" alt="Photo" />
								</div>
								<h3><a href="/service/">ソリューション</a></h3>
								<p>ソフトウェアメーカーとして、防犯カメラの映像技術とネットワークを活用したソリューションや、オリジナルソフトの開発のご提案が可能です。</p>
								<div class="btn_blue"><a href="/service/">詳しく見る</a></div>
							</div>
							<div class="grid_item card">
								<div class="fitimg">
									<img src="<?php echo mlib('top_thum-area.jpg'); ?>" alt="Photo" />
								</div>
								<h3><a href="/area/">対応エリアは日本全国</a></h3>
								<p>防犯カメラの設置工事、サポートは日本全国どこでも対応いたします。24時間365日対応可能なコールセンターやヘルプデスクもご利用いただけます。</p>
								<div class="btn_blue"><a href="/area/">詳しく見る</a></div>
							</div>
							<div class="grid_item card">
								<div class="fitimg">
									<img src="<?php echo mlib('top_thum-flow.jpg'); ?>" alt="Photo" />
								</div>
								<h3><a href="/introduction/#flow">導入の流れ</a></h3>
								<p>防犯機器の設置場所を拝見し、お打ち合わせをしながら最適なサービスプランをご提案いたします。プランの作成、お見積りは無料ですので、まずはご相談ください。</p>
								<div class="btn_blue"><a href="/introduction/#flow">詳しく見る</a></div>
							</div>
							<div class="grid_item card">
								<div class="fitimg">
									<img src="<?php echo mlib('top_thum-works.jpg'); ?>" alt="Photo" />
								</div>
								<h3><a href="/introduction/works/">導入実績</a></h3>
								<p>スーパーマーケット、書店、アパレル、飲食店などの店舗や学校、病院、アミューズメント施設など、約78,000現場以上に防犯カメラやカメラ映像ソリューションを導入してまいりました。</p>
								<div class="btn_blue"><a href="/introduction/works/">詳しく見る</a></div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
		<!-- // section_service -->

		<div class="section section_banner">
			<div class="section_inner">
				<div class="delay">
					<ul class="bnr_list">
						<li class="hover"><a href="http://www.3rd-eyes.co.jp/camera-rental/" target="_blank"><img src="<?php echo get_template_directory_uri(); ?>/common/images/bnr/bnr_camera_rental.jpg" alt="1ヶ月 9,000円〜 防犯カメラレンタル"></a></li>
						<li class="hover"><a href="/agency/"><img src="<?php echo mlib('bnr_agency.png'); ?>" alt="代理店募集"></a></li>
						<li class="hover"><div class="ssaj_link">
							<p>株式会社サードアイズは、防犯機器、防犯システムおよびセキュリティに携わり、国民生活の安全に資することを目的とする「公益社団法人 日本防犯設備協会」の会員です。</p>
							<div class="btn_blue"><a href="http://www.ssaj.or.jp" target="_blank">公益社団法人 日本防犯設備協会</a></p>
						</div></li>
					</ul>
					<!-- // bnr_list -->
				</div>
			</div>
		</div>
		<!-- // section_banner -->

		<div id="section_top-topics" class="section section_top-topics bg_graytile">
			<div class="section_inner">
				<div class="delay" style="opacity: 1;">
					<div class="headline">
						<h2>お知らせ</h2>
					</div>
					<div class="content">
						<div class="topic_list">
							<dl>
								<?php
									$post_slug = "topics";
									$wp_query = new WP_Query();
									$param = array(
											'posts_per_page' => '6',
											'paged' => $paged,
											'post_type' => $post_slug,
											'post_status' => 'publish',
											'orderby' => 'date',
											'order' => 'DESC'
									);
									$wp_query->query($param);
									if($wp_query->have_posts()):
										while($wp_query->have_posts()) : $wp_query->the_post();
											$title = get_the_title();
											$date = get_the_time('Y/m/d');
											$permalink = get_the_permalink();
								?>
																<dt><?php echo $date; ?></dt>
																<dd><a href="<?php echo $permalink; ?>"><?php echo $title; ?></a></dd>
								<?php
										endwhile;
									endif;
									wp_reset_postdata();
								?>
							</dl>
						</div>
					</div>
				</div>
			</div>
		</div>
		<!-- // section_topics -->

<?php get_footer(); /* footer.php */?>
