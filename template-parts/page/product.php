<?php
global $parent_slug;
if (is_page('product')) {
        ?>
	
	<div class="localnav_link">
		<ul>
			<li><a href="#t-eye">T-Eyeシリーズ</a></li>
			<li><a href="#maker">取り扱いメーカー</a></li>
			<li><a href="#point">カメラ・レコーダーの選び方のポイント</a></li>
		</ul>
	</div>

	<div id="t-eye" class="section section_product_teye">
		<div class="container"><div class="delay">
			
			<div class="content wrap_sm">
				<div class="content_block">
					<p>サードアイズでは、国産メーカーはもちろんのこと、海外メーカーも含めて約100メーカー程お取り扱いがございます。<br>
						様々なメーカーと交渉を重ね、信頼性とコストパフォーマンスに優れた機器を選定し、ご提案いたします。</p>
				</div>
				<!-- // content_block -->
			</div>
			<!-- // content -->

			<div class="headline">
				<h2 class="headline_title">T-Eyeシリーズ</h2>
				<p class="read">サードアイズのオリジナルブランド、T-Eyeシリーズのご紹介です。</p>
			</div>
			<!-- // headline -->
			<div class="content">
				<div class="grid grid_3">
					<?php
					$teye_imgs = [
						'product_teye_boxcam.jpg',
						'product_teye_domecam.jpg',
						'product_teye_rec.jpg',
					];
					$teye_posts = get_posts( [
						'post_type'      => 'productlist',
						'post_status'    => 'publish',
						'posts_per_page' => -1,
						'orderby'        => 'menu_order',
						'order'          => 'ASC',
						'meta_query'     => [ [ 'key' => 'pl_maker', 'value' => 'T-Eye', 'compare' => '=' ] ],
					] );
					foreach ( $teye_posts as $i => $teye_post ) :
						$teye_img_url = get_template_directory_uri() . '/common/images/' . ( $teye_imgs[ $i ] ?? 'noimage.png' );
					?>
					<div class="grid_item linkarea">
						<figure><img src="<?php echo esc_url( $teye_img_url ); ?>" alt="<?php echo esc_attr( $teye_post->post_title ); ?>"></figure>
						<h3><span class="underline"><a href="<?php echo esc_url( get_permalink( $teye_post->ID ) ); ?>"><?php echo esc_html( $teye_post->post_title ); ?></a></span></h3>
					</div>
					<!-- // grid_item -->
					<?php endforeach; ?>
				</div>
				<!-- // grid / grid_2 -->
			</div>
			<!-- // content -->
			<div class="align_center mt40">
				<div class="btn_blue"><a href="<?php echo esc_url( get_post_type_archive_link( 'productlist' ) ); ?>">お取り扱い製品一覧はこちら</a></div>
			</div>
		</div></div>
		<!-- // container -->
	</div>
	<!-- // section_product_teye -->

	<div id="maker" class="section section_product_maker bg_graytile">
		<div class="container"><div class="delay">
			<div class="headline">
				<h2 class="headline_title">取り扱いメーカー</h2>
				<p class="read">メーカーとの強いつながりにより、低コストでのカメラ設置・ご提供が可能です。</p>
			</div>
			<div class="content maker_list">
				<ul class="cf">
					<li>i-PRO</li>
					<li>日立国際</li>
					<li>JVS</li>
					<li>TOA</li>
					<li>JVC</li>
					<li>三菱電機</li>
					<li>AXIS</li>
					<li>ROD</li>
					<li>SONY</li>
					<li>Canon</li>
					<li>GANZ</li>
					<li>NSS</li>
					<li>TAKEX</li>
					<li>ELMO</li>
					<li>MOBOTIX</li>
					<li>SHARP</li>
					<li>SAMSUNG</li>
					<li>アツミ電気</li>
					<li>AVTECH</li>
					<li>MASPRO</li>
					<li>BLANC</li>
					<li>Arecont Vision</li>
					<li>JSS</li>
					<li>BOSCH</li>
					<li>ACti</li>
					<li>Asoni</li>
					<li>D-Link</li>
					<li>AVer</li>
					<li>A・MTK</li>
					<li>BeWARD</li>
					<li>EveraFocus</li>
					<li>BASLER</li>
					<li>apexis</li>
					<li>BOLIDE</li>
					<li>arlotto</li>
					<li>MESSA</li>
					<li>3S</li>
					<li>池上通信機</li>
				</ul>
				<p class="align_center">※上記メーカー以外にも多数お取り扱いがございます。お問い合わせください。</p>
				<!-- <div class="btn_detail"><a href="/contact/?id=15">取り扱い製品についての<br class="sp">ご相談、お問い合わせはこちら</a></div> -->
			</div>
			<!-- // content -->
		</div></div>
		<!-- // container -->
	</div>
	<!-- // section_product_maker -->

	
	<div id="point" class="section section_product_point">
		<div class="container"><div class="delay">
			<div class="headline">
				<h2 class="headline_title">カメラ・レコーダーの選び方のポイント</h2>
			</div>
			<div class="content">
				<div class="grid grid_2">
					<div class="grid_1 griditem linkarea">
						<div class="photo fitimg">
							<figure><img
									src="<?php echo mlib('prod_camera_main.png'); ?>"
									alt="防犯カメラの選び方"></figure>
						</div>
						<div class="caption">
							<h4><a href="/product/camera/">防犯カメラの選び方</a></h4>
						</div>
						<!-- // caption -->
					</div>
					<!-- // grid_item -->
					<div class="grid_1 griditem linkarea">
						<div class="photo fitimg">
							<figure><img
									src="<?php echo mlib('prod_recorder_main.png'); ?>"
									alt="レコーダーの選び方"></figure>
						</div>
						<div class="caption">
							<h4><a href="/product/recorder/">レコーダーの選び方</a></h4>
						</div>
						<!-- // caption -->
					</div>
					<!-- // grid_item -->
				</div>
				<!-- // grid / grid_2 -->
			</div>
			<!-- // content -->
		</div></div>
		<!-- // container -->
	</div>
	<!-- // section_product_point -->

    <?php
} elseif (strcmp($parent_slug, "product") === 0) {
    if (is_page('product/camera')) {
    ?>

	<div class="localnav_link">
		<ul>
			<li><a href="/product/camera/">選び方のポイント：カメラ</a></li>
			<li><a href="/product/recorder/">選び方のポイント：レコーダー</a></li>
		</ul>
	</div>
	<!-- // localnav_link -->

	<div id="network" class="section section_product_camera">
		<div class="container"><div class="delay">
			<div class="headline">
				<div class="headline_icon"><?php echo file_get_contents(get_template_directory() . '/common/images/icon/camera.svg'); ?></div>
				<h2 class="headline_title">これからのカメラはネットワークカメラ！</h2>
				<p class="read">ネットワークカメラの良いところと言えば、まずその画質の良さです。<br />従来のアナログカメラでは、人の顔、車のナンバープレート、紙幣の種類など、<br />確認したい重要なポイントを拡大すると画質が粗く不鮮明ではなかったでしょうか？</p>
			</div>
			<!-- // headline -->
			<div class="content">
				<div class="grid grid_3">
					<div class="grid_item linkarea">
						<div class="fitimg">
							<img src="<?php echo mlib('prod_network-01.jpg'); ?>" alt="圧倒的な高画質" />
						</div>
						<h3><span class="underline">圧倒的な高画質</span></h3>
						<p>ネットワークカメラは100万画素以上のメガピクセルカメラが主流、圧倒的な高画質です。（従来のアナログカメラの多くは38万画素）これまで拡大してもはっきりわからなかったポイントも確認できるようになる可能性は実に高いです。</p>
					</div>
					<!-- // grid_item -->
					<div class="grid_item linkarea">
						<div class="fitimg">
							<img src="<?php echo mlib('prod_network-02.jpg'); ?>" alt="LANケーブルで接続" />
						</div>
						<h3><span class="underline">LANケーブルで接続</span></h3>
						<p>アナログカメラはその1台1台に同軸ケーブル1本、または同軸ケーブルと電源ケーブルを引く必要がありますが、ネットワークカメラではLANケーブル1本で簡単に接続できます。</p>
					</div>
					<!-- // grid_item -->
					<div class="grid_item linkarea">
						<div class="fitimg">
							<img src="<?php echo mlib('prod_network-03.jpg'); ?>" alt="ネットワーク対応" />
						</div>
						<h3><span class="underline">ネットワーク対応</span></h3>
						<p>ネットワークカメラはカメラ個別にIPアドレスを持つため、簡単にネットワークに組み込むことができます。<br />カメラの映像をパソコンなどで閲覧したり、遠隔地の映像を確認することも可能です。</p>
					</div>
					<!-- // grid_item -->
				</div>
				<!-- // grid / grid_3 -->
			</div>
			<!-- // content -->
		</div></div>
		<!-- // container -->
	</div>
	<!-- // section_product_camera -->


	<div id="comparison" class="section section_product_camera_compari bg_graytile">
		<div class="container"><div class="delay">
			<div class="headline">
				<h2 class="headline_title">ネットワークカメラとアナログカメラの比較</h2>
			</div>
			<!-- // headline -->
			<div class="content wrap_md">
				<div class="grid grid_2">
					<div class="grid_item griditem">
						<div class="fitimg">
							<video src="<?php echo mlib('prod_comparison_analog-5fps.mp4'); ?>" controls>
								<img src="<?php echo mlib('prod_camera_comparison-01.jpg'); ?>" alt="アナログカメラ" />
							</video>
						</div>
						<div class="caption">
							<h4>アナログカメラ</h4>
							<ul>
								<li>1秒間に5コマの動画</li>
							</ul>
						</div>
						<!-- // caption -->
					</div>
					<!-- // grid_item -->
					<div class="grid_item griditem">
						<div class="fitimg">
							<video src="<?php echo mlib('prod_comparison_megapixel-5fps.mp4'); ?>" controls>
								<img src="<?php echo mlib('prod_camera_comparison-02.jpg'); ?>" alt="メガピクセルカメラ" />
							</video>
						</div>
						<div class="caption">
							<h4>ネットワークカメラ（メガピクセルカメラ）</h4>
							<ul>
								<li>1秒間に5コマの動画</li>
							</ul>
						</div>
						<!-- // caption -->
					</div>
					<!-- // grid_item -->
				</div>
				<!-- // grid / grid_2 -->
			</div>
			<!-- // content -->
		</div></div>
		<!-- // container -->
	</div>
	<!-- // section_product_camera_compari -->


	<div id="function" class="section section_product_camera_function">
		<div class="container"><div class="delay">
			<div class="headline">
				<h2 class="headline_title">カメラの機能</h2>
				<p class="read">用途や設置場所によって必要なカメラの機能を選ぶ必要があります。</p>
			</div>
			<!-- // headline -->
			<div class="content wrap_md">
				<div class="grid grid_2">
					<div class="grid_item linkarea">
						<div class="fitimg">
							<img src="<?php echo mlib('prod_camera_function-01.png'); ?>" alt="カラーナイトビュー" />
						</div>
						<h3><span class="underline">カラーナイトビュー</span></h3>
						<p>カラーナイトビュー搭載のカメラは暗い場所でも被写体のカラー画像を表示することができます。</p>
					</div>
					<!-- // grid_item -->
					<div class="grid_item linkarea">
						<div class="fitimg">
							<img src="<?php echo mlib('prod_camera_function-02.png'); ?>" alt="低照度機能" />
						</div>
						<h3><span class="underline">低照度機能</span></h3>
						<p>仮想的に４つの画素を１つの画素として取り扱うことにより感度をアップし、暗い場所もよりみやすくします。</p>
					</div>
					<!-- // grid_item -->
					<div class="grid_item linkarea">
						<div class="fitimg">
							<img src="<?php echo mlib('prod_camera_function-03.png'); ?>" alt="ワイドダイナミックレンジ" />
						</div>
						<h3><span class="underline">ワイドダイナミックレンジ</span></h3>
						<p>ワイドダイナミックレンジ機能は、照度差の激しい環境下でも被写体の明るさを画素単位で補正し、自然な画像で撮影できます。</p>
					</div>
					<!-- // grid_item -->
					<div class="grid_item linkarea">
						<div class="fitimg">
							<img src="<?php echo mlib('prod_camera_function-04.jpg'); ?>" alt="PTZ機能" />
						</div>
						<h3><span class="underline">PTZ機能</span></h3>
						<p>PTZとは、パン（Pan：水平の回転）・チルト（Tilt：垂直の傾き）・ズーム（Zoom：拡大）で、固定して設置されたカメラでも広い範囲を撮影することができます。</p>
					</div>
					<!-- // grid_item -->
				</div>
				<!-- // grid / grid_2 -->
			</div>
			<!-- // content -->
		</div></div>
		<!-- // container -->
	</div>
	<!-- // section_product_camera_function -->


	<div id="point" class="section section_product_point">
		<div class="container"><div class="delay">
			<div class="headline">
				<h2 class="headline_title">カメラ・レコーダーの選び方のポイント</h2>
			</div>
			<!-- // headline -->
			<div class="content wrap_md">
				<div class="grid grid_2">
					<div class="grid_1 griditem linkarea">
						<div class="photo fitimg">
							<img src="<?php echo mlib('prod_camera_main.jpg'); ?>" alt="防犯カメラの選び方" />
						</div>
						<div class="caption">
							<h4><a href="/product/camera/">防犯カメラの選び方</a></h4>
						</div>
						<!-- // caption -->
					</div>
					<!-- // grid_item -->
					<div class="grid_1 griditem linkarea">
						<div class="photo fitimg">
							<img src="<?php echo mlib('prod_recorder_main.jpg'); ?>" alt="レコーダーの選び方" />
						</div>
						<div class="caption">
							<h4><a href="/product/recorder/">レコーダーの選び方</a></h4>
						</div>
						<!-- // caption -->
					</div>
					<!-- // grid_item -->
				</div>
				<!-- // grid / grid_2 -->
			</div>
			<!-- // content -->
		</div></div>
		<!-- // container -->
	</div>
	<!-- // section_product_point -->

	<?php
    } elseif (is_page('product/recorder')) {
    ?>

	<div class="localnav_link">
		<ul>
			<li><a href="/product/camera/">選び方のポイント：カメラ</a></li>
			<li><a href="/product/recorder/">選び方のポイント：レコーダー</a></li>
		</ul>
	</div>
	<!-- // localnav_link -->
	
	<div id="type" class="section section_product_camera">
		<div class="container"><div class="delay">
			<div class="headline">
				<!-- <div class="headline_icon"><img src="<?php echo get_template_directory_uri(); ?>/common/images/icon/recorder.png" alt="レコーダーの種類"/></div> -->
				<h2 class="headline_title">レコーダーの種類</h2>
				<p class="read">大きく分けるとレコーダーは3種類。<br />使用するカメラにあわせたレコーダーを選ぶ必要があります。</p>
			</div>
			<!-- // headline -->
			<div class="content">
				<div class="grid grid_3">
					<div class="grid_1 griditem linkarea">
						<div class="fitimg borderimg">
							<img src="<?php echo mlib('prod_recorder_type-01.jpg'); ?>" alt="デジタルビデオレコーダー" />
						</div>
						<div class="caption">
							<h4>デジタルビデオレコーダー</h4>
							<ul>
								<li>アナログカメラ専用のレコーダー</li>
							</ul>
						</div>
						<!-- // caption -->
					</div>
					<!-- // grid_item -->
					<div class="grid_1 griditem linkarea">
						<div class="fitimg borderimg">
							<img src="<?php echo mlib('prod_recorder_type-02.jpg'); ?>" alt="ネットワークディスクレコーダー" />
						</div>
						<div class="caption">
							<h4>ネットワークディスクレコーダー</h4>
							<ul>
								<li>ネットワークカメラ専用のレコーダー</li>
							</ul>
						</div>
						<!-- // caption -->
					</div>
					<!-- // grid_item -->
					<div class="grid_1 griditem linkarea">
						<div class="fitimg borderimg">
							<img src="<?php echo mlib('prod_recorder_type-03.jpg'); ?>" alt="ハイブリッドレコーダー" />
						</div>
						<div class="caption">
							<h4>ハイブリッドレコーダー</h4>
							<ul>
								<li>アナログカメラとネットワークカメラの両方に対応</li>
							</ul>
						</div>
						<!-- // caption -->
					</div>
					<!-- // grid_item -->
				</div>
				<!-- // grid / grid_3 -->
			</div>
			<!-- // content -->
		</div></div>
		<!-- // container -->
	</div>
	<!-- // section_product_camera -->

	<div id="function" class="section section_product_recorder_function">
		<div class="container"><div class="delay">
			<div class="headline">
				<h2 class="headline_title">レコーダーの機能</h2>
				<p class="read">レコーダーはカメラ映像を録画する事が目的とされていますが、<br />映像の分割やネットワークに接続する事ができるものもあります。</p>
			</div>
			<!-- // headline -->
			<div class="content wrap_md">
				<div class="grid grid_3">
					<div class="grid_item linkarea">
						<div class="fitimg">
							<img src="<?php echo mlib('prod_recorder_function-01.png'); ?>" alt="録画と再生" />
						</div>
						<h3><span class="underline">録画と再生</span></h3>
						<p>内蔵ハードディスクに記録する事により、録画映像を再生する事ができます。<br />再生中でも同時録画が可能なので録画が切れる事はありません。<br />機種によって、再生方法が異なりますが一般的には日時サーチ等があります。</p>
					</div>
					<!-- // grid_item -->
					<div class="grid_item linkarea">
						<div class="fitimg">
							<img src="<?php echo mlib('prod_recorder_function-02.png'); ?>" alt="映像の分割と自動切替" />
						</div>
						<h3><span class="underline">映像の分割と自動切替</span></h3>
						<p>複数台のカメラ映像を4分割や9分割・16分割など一つの画面で見る事ができます。また、カメラ映像を自動的に切り替える事もできます。</p>
					</div>
					<!-- // grid_item -->
					<div class="grid_item linkarea">
						<div class="fitimg">
							<img src="<?php echo mlib('prod_recorder_function-03.png'); ?>" alt="ネットワーク遠隔閲覧" />
						</div>
						<h3><span class="underline">ネットワーク遠隔閲覧</span></h3>
						<p>レコーダーをネットワークに接続し設定する事により、PC等を使用して離れた場所からライブ映像と録画映像を確認する事ができます。また、現地に行かなくてもバックアップをとる事も可能となります。</p>
					</div>
					<!-- // grid_item -->
				</div>
				<!-- // grid / grid_3 -->
			</div>
			<!-- // content -->
		</div></div>
		<!-- // container -->
	</div>
	<!-- // section_product_recorder_function -->

	<div id="point" class="section section_product_point">
		<div class="container"><div class="delay">
			<div class="headline">
				<h2 class="headline_title">カメラ・レコーダーの選び方のポイント</h2>
			</div>
			<!-- // headline -->
			<div class="content">
				<div class="grid grid_2">
					<div class="grid_1 griditem linkarea">
						<div class="photo fitimg">
							<img src="<?php echo mlib('prod_camera_main.jpg'); ?>" alt="防犯カメラの選び方" />
						</div>
						<div class="caption">
							<h4><a href="/product/camera/">防犯カメラの選び方</a></h4>
						</div>
						<!-- // caption -->
					</div>
					<!-- // grid_item -->
					<div class="grid_1 griditem linkarea">
						<div class="photo fitimg">
							<img src="<?php echo mlib('prod_recorder_main.jpg'); ?>" alt="レコーダーの選び方" />
						</div>
						<div class="caption">
							<h4><a href="/product/recorder/">レコーダーの選び方</a></h4>
						</div>
						<!-- // caption -->
					</div>
					<!-- // grid_item -->
				</div>
				<!-- // grid / grid_2 -->
			</div>
			<!-- // content -->
		</div></div>
		<!-- // container -->
	</div>
	<!-- // section_product_point -->
	
	<?php
	} elseif (is_page('product/rec-support')) {
	?>

	<div id="pana" class="section">
		<div class="container"><div class="delay">

			<div class="headline">
				<h2 class="headline_title">レコーダーの操作説明【パナソニック】</h2>
				<p class="read">レコーダーの操作についてご不明の点があれば、まずはこのページをご覧ください。</p>
			</div>
			<!-- // headline -->

			<div class="localnav_link">
				<ul>
					<li><a href="#pana">パナソニック</a></li>
					<li><a href="#dahu">ダーファ</a></li>
					<li><a href="#unim">ユニモテクノロジー</a></li>
					<li><a href="#hikv">ハイクビジョン</a></li>
					<li><a href="#seko">セコニック</a></li>
					<li><a href="#univ">uniview</a></li>
				</ul>
			</div>
			<!-- // localnav_link -->
			<div class="headbar align_center">パナソニック</div>
			<div class="content">
				<!-- YouTube -->
				<div class="grid grid_4">
					<div class="grid_item linkarea">
						<div class="fitimg youtube">
							<iframe width="330" height="315" src="https://www.youtube.com/embed/GvPIyxZRqVQ" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
						</div>
						<div class="btn_youtube mt10"><a href="https://www.youtube.com/embed/GvPIyxZRqVQ" target="_blank">YouTubeで視聴する</a></div>
						<h3>【本体操作】カメラの選択・表示の切替方法</h3>
						<div class="align_center">
							<img class="auto" src="<?php echo mlib('pl_pana_rec_qr-01.png'); ?>" alt="QRコード"/>
						</div>
					</div>
					<!-- // grid01 -->
					<div class="grid_item linkarea">
						<div class="fitimg youtube">
							<iframe width="330" height="315" src="https://www.youtube.com/embed/KPVHliMvc48" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
						</div>
						<div class="btn_youtube mt10"><a href="https://youtu.be/KPVHliMvc48" target="_blank">YouTubeで視聴する</a></div>
						<h3>【本体操作】バックアップ方法</h3>
						<div class="align_center">
							<img class="auto" src="<?php echo mlib('pl_pana_rec_qr-02.png'); ?>" alt="QRコード"/>
						</div>
					</div>
					<!-- // grid02 -->
					<div class="grid_item linkarea">
						<div class="fitimg youtube">
							<iframe width="330" height="315" src="https://www.youtube.com/embed/0sX5Do0n6yA" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
						</div>
						<div class="btn_youtube mt10"><a href="https://youtu.be/0sX5Do0n6yA" target="_blank">YouTubeで視聴する</a></div>
						<h3>【本体操作】再生方法</h3>
						<div class="align_center">
							<img class="auto" src="<?php echo mlib('pl_pana_rec_qr-03.png'); ?>" alt="QRコード"/>
						</div>
					</div>
					<!-- // grid03 -->
					<div class="grid_item linkarea">
						<div class="fitimg youtube">
							<iframe width="330" height="315" src="https://www.youtube.com/embed/3w7COZqoGDQ" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
						</div>
						<div class="btn_youtube mt10"><a href="https://youtu.be/3w7COZqoGDQ" target="_blank">YouTubeで視聴する</a></div>
						<h3>【PC操作】カメラの選択・表示の切替方法</h3>
						<div class="align_center">
							<img class="auto" src="<?php echo mlib('pl_pana_rec_qr-04.png'); ?>" alt="QRコード"/>
						</div>
					</div>
					<!-- // grid04 -->
					<div class="grid_item linkarea">
						<div class="fitimg youtube">
							<iframe width="330" height="315" src="https://www.youtube.com/embed/93_foD96uOI" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
						</div>
						<div class="btn_youtube mt10"><a href="https://youtu.be/93_foD96uOI" target="_blank">YouTubeで視聴する</a></div>
						<h3>【PC操作】バックアップ方法</h3>
						<div class="align_center">
							<img class="auto" src="<?php echo mlib('pl_pana_rec_qr-05.png'); ?>" alt="QRコード"/>
						</div>
					</div>
					<!-- // grid05 -->
					<div class="grid_item linkarea">
						<div class="fitimg youtube">
							<iframe width="330" height="315" src="https://www.youtube.com/embed/S_1C3gJhGys" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
						</div>
						<div class="btn_youtube mt10"><a href="https://youtu.be/S_1C3gJhGys" target="_blank">YouTubeで視聴する</a></div>
						<h3>【PC操作】再生方法</h3>
						<div class="align_center">
							<img class="auto" src="<?php echo mlib('pl_pana_rec_qr-06.png'); ?>" alt="QRコード"/>
						</div>
					</div>
					<!-- // grid06 -->
					<div class="grid_item linkarea">
						<div class="fitimg youtube">
							<iframe width="330" height="315" src="https://www.youtube.com/embed/spzGPQhi3vM" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
						</div>
						<div class="btn_youtube mt10"><a href="https://youtu.be/spzGPQhi3vM" target="_blank">YouTubeで視聴する</a></div>
						<h3>【PC操作】バックアップデータ再生</h3>
						<div class="align_center">
							<img class="auto" src="<?php echo mlib('pl_pana_rec_qr-07.png'); ?>" alt="QRコード"/>
						</div>
					</div>
					<!-- // grid07 -->
				</div>
				<!-- // grid / grid_4 -->
				<div class="btn_row mt40">
					<div class="btn_pdf"><a href="<?php echo mlib('pl_pana_rec_manual.pdf'); ?>" target="_blank">メーカー マニュアルpdf</a></div>
					<div class="btn_blue"><a href="https://biz.panasonic.com/jp-ja/products-services_security_support_specifications-manuals-firms" target="_blank">メーカー サポートページ</a></div>
				</div>
			</div>
			<!-- // content -->
		</div></div>
		<!-- // container -->
	</div>
	<!-- // section -->

	<div id="dahu" class="section bg_gray">
		<div class="container"><div class="delay">
			<div class="headline">
				<h2 class="headline_title">レコーダーの操作説明【ダーファ】</h2>
				<p class="read">レコーダーの操作についてご不明の点があれば、まずはこのページをご覧ください。</p>
			</div>
			<!-- // headline -->

			<div class="localnav_link">
				<ul>
					<li><a href="#pana">パナソニック</a></li>
					<li><a href="#dahu">ダーファ</a></li>
					<li><a href="#unim">ユニモテクノロジー</a></li>
					<li><a href="#hikv">ハイクビジョン</a></li>
					<li><a href="#seko">セコニック</a></li>
					<li><a href="#univ">uniview</a></li>
				</ul>
			</div>
			<!-- // localnav_link -->
			<div class="headbar align_center">ダーファ</div>
			<div class="content">
				<!-- YouTube -->
				<div class="grid grid_4">
					<div class="grid_item linkarea">
						<div class="fitimg youtube">
							<iframe width="330" height="315" src="https://www.youtube.com/embed/3WbGfxlr6dE" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
						</div>
						<div class="btn_youtube mt10"><a href="https://youtu.be/3WbGfxlr6dE" target="_blank">YouTubeで視聴する</a></div>
						<h3>【本体操作】カメラの選択・表示の切替方法</h3>
						<div class="align_center">
							<img class="auto" src="<?php echo mlib('pl_dahu_rec_qr-01.png'); ?>" alt="QRコード"/>
						</div>
					</div>
					<!-- // grid01 -->
					<div class="grid_item linkarea">
						<div class="fitimg youtube">
							<iframe width="330" height="315" src="https://www.youtube.com/embed/IhcV_VE_nSI" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
						</div>
						<div class="btn_youtube mt10"><a href="https://youtu.be/IhcV_VE_nSI" target="_blank">YouTubeで視聴する</a></div>
						<h3>【本体操作】バックアップ方法</h3>
						<div class="align_center">
							<img class="auto" src="<?php echo mlib('pl_dahu_rec_qr-02.png'); ?>" alt="QRコード"/>
						</div>
					</div>
					<!-- // grid02 -->
					<div class="grid_item linkarea">
						<div class="fitimg youtube">
							<iframe width="330" height="315" src="https://www.youtube.com/embed/8SDIy3B00bI" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
						</div>
						<div class="btn_youtube mt10"><a href="https://youtu.be/8SDIy3B00bI" target="_blank">YouTubeで視聴する</a></div>
						<h3>【本体操作】再生方法</h3>
						<div class="align_center">
							<img class="auto" src="<?php echo mlib('pl_dahu_rec_qr-03.png'); ?>" alt="QRコード"/>
						</div>
					</div>
					<!-- // grid03 -->
					<div class="grid_item linkarea">
						<div class="fitimg youtube">
							<iframe width="330" height="315" src="https://www.youtube.com/embed/ky7KF3PNgw8" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
						</div>
						<div class="btn_youtube mt10"><a href="https://youtu.be/ky7KF3PNgw8" target="_blank">YouTubeで視聴する</a></div>
						<h3>【PC操作】カメラの選択・表示の切替方法</h3>
						<div class="align_center">
							<img class="auto" src="<?php echo mlib('pl_dahu_rec_qr-04.png'); ?>" alt="QRコード"/>
						</div>
					</div>
					<!-- // grid04 -->
					<div class="grid_item linkarea">
						<div class="fitimg youtube">
							<iframe width="330" height="315" src="https://www.youtube.com/embed/hZXJbvTrwXg" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
						</div>
						<div class="btn_youtube mt10"><a href="https://youtu.be/hZXJbvTrwXg" target="_blank">YouTubeで視聴する</a></div>
						<h3>【PC操作】バックアップ方法</h3>
						<div class="align_center">
							<img class="auto" src="<?php echo mlib('pl_dahu_rec_qr-05.png'); ?>" alt="QRコード"/>
						</div>
					</div>
					<!-- // grid05 -->
					<div class="grid_item linkarea">
						<div class="fitimg youtube">
							<iframe width="330" height="315" src="https://www.youtube.com/embed/_TTJiNxxm3c" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
						</div>
						<div class="btn_youtube mt10"><a href="https://youtu.be/_TTJiNxxm3c" target="_blank">YouTubeで視聴する</a></div>
						<h3>【PC操作】再生方法</h3>
						<div class="align_center">
							<img class="auto" src="<?php echo mlib('pl_dahu_rec_qr-06.png'); ?>" alt="QRコード"/>
						</div>
					</div>
					<!-- // grid06 -->
					<div class="grid_item linkarea">
						<div class="fitimg youtube">
							<iframe width="330" height="315" src="https://www.youtube.com/embed/m6Kciyx3OLg" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
						</div>
						<div class="btn_youtube mt10"><a href="https://youtu.be/m6Kciyx3OLg" target="_blank">YouTubeで視聴する</a></div>
						<h3>【PC操作】バックアップした録画データの再生</h3>
						<div class="align_center">
							<img class="auto" src="<?php echo mlib('pl_dahu_rec_qr-07.png'); ?>" alt="QRコード"/>
						</div>
					</div>
					<!-- // grid07 -->
				</div>
				<!-- // grid / grid_4 -->
				<div class="btn_row mt40">
					<div class="btn_pdf"><a href="<?php echo mlib('pl_dahu_rec_manual.pdf'); ?>" target="_blank">メーカー マニュアルpdf</a></div>
					<div class="btn_blue"><a href="https://www.mitsuboshidiamond.com/it/docsearch/" target="_blank">メーカー サポートページ</a></div>
				</div>
			</div>
			<!-- // content id -->
		</div></div>
		<!-- // container -->
	</div>
	<!-- // section -->

	<div id="unim" class="section">
		<div class="container"><div class="delay">
			<div class="headline">
				<h2 class="headline_title">レコーダーの操作説明【ユニモテクノロジー】</h2>
				<p class="read">レコーダーの操作についてご不明の点があれば、まずはこのページをご覧ください。</p>
			</div>
			<!-- // headline -->

			<div class="localnav_link">
				<ul>
					<li><a href="#pana">パナソニック</a></li>
					<li><a href="#dahu">ダーファ</a></li>
					<li><a href="#unim">ユニモテクノロジー</a></li>
					<li><a href="#hikv">ハイクビジョン</a></li>
					<li><a href="#seko">セコニック</a></li>
					<li><a href="#univ">uniview</a></li>
				</ul>
			</div>
			<!-- // localnav_link -->
			<div class="headbar align_center">ユニモテクノロジー</div>
			<div class="content">
				<!-- YouTube -->
				<div class="grid grid_4">
					<div class="grid_item linkarea">
						<div class="fitimg youtube">
							<iframe width="330" height="315" src="https://www.youtube.com/embed/rsG0ReLIuLo" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
						</div>
						<div class="btn_youtube mt10"><a href="https://youtu.be/rsG0ReLIuLo" target="_blank">YouTubeで視聴する</a></div>
						<h3>【本体操作】バックアップ操作方法</h3>
						<div class="align_center">
							<img class="auto" src="<?php echo mlib('pl_unim_rec_qr-01.png'); ?>" alt="QRコード"/>
						</div>
					</div>
					<!-- // grid01 -->
					<div class="grid_item linkarea">
						<div class="fitimg youtube">
							<iframe width="330" height="315" src="https://www.youtube.com/embed/9X7OSKeqXYc" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
						</div>
						<div class="btn_youtube mt10"><a href="https://youtu.be/9X7OSKeqXYc" target="_blank">YouTubeで視聴する</a></div>
						<h3>【本体操作】ライブ映像操作説明</h3>
						<div class="align_center">
							<img class="auto" src="<?php echo mlib('pl_unim_rec_qr-02.png'); ?>" alt="QRコード"/>
						</div>
					</div>
					<!-- // grid02 -->
					<div class="grid_item linkarea">
						<div class="fitimg youtube">
							<iframe width="330" height="315" src="https://www.youtube.com/embed/FoG2smHE7mc" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
						</div>
						<div class="btn_youtube mt10"><a href="https://youtu.be/FoG2smHE7mc" target="_blank">YouTubeで視聴する</a></div>
						<h3>【本体操作】再生操作説明</h3>
						<div class="align_center">
							<img class="auto" src="<?php echo mlib('pl_unim_rec_qr-03.png'); ?>" alt="QRコード"/>
						</div>
					</div>
					<!-- // grid03 -->
				</div>
				<!-- // grid / grid_4 -->
				<div class="btn_row mt40">
					<div class="btn_blue"><a href="http://www.unimo.co.jp/download/" target="_blank">メーカー サポートページ</a></div>
				</div>
			</div>
			<!-- // content -->
		</div></div>
		<!-- // container -->
	</div>
	<!-- // section -->

	<div id="hikv" class="section bg_gray">
		<div class="container"><div class="delay">
			<div class="headline">
				<h2 class="headline_title">レコーダーの操作説明【ハイクビジョン】</h2>
				<p class="read">レコーダーの操作についてご不明の点があれば、まずはこのページをご覧ください。</p>
			</div>
			<!-- // headline -->

			<div class="localnav_link">
				<ul>
					<li><a href="#pana">パナソニック</a></li>
					<li><a href="#dahu">ダーファ</a></li>
					<li><a href="#unim">ユニモテクノロジー</a></li>
					<li><a href="#hikv">ハイクビジョン</a></li>
					<li><a href="#seko">セコニック</a></li>
					<li><a href="#univ">uniview</a></li>
				</ul>
			</div>
			<!-- // localnav_link -->
			<div class="headbar align_center">ハイクビジョン</div>
			<div class="content">
				<!-- YouTube -->
				<div class="grid grid_4">
					<div class="grid_item linkarea">
						<div class="fitimg youtube">
							<iframe width="330" height="315" src="https://www.youtube.com/embed/nu0ayKG4W60" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
						</div>
						<div class="btn_youtube mt10"><a href="https://youtu.be/nu0ayKG4W60" target="_blank">YouTubeで視聴する</a></div>
						<h3>【本体操作】カメラの選択・表示の切替方法</h3>
						<div class="align_center">
							<img class="auto" src="<?php echo mlib('pl_hikv_rec_qr-01.png'); ?>" alt="QRコード"/>
						</div>
					</div>
					<!-- // grid01 -->
					<div class="grid_item linkarea">
						<div class="fitimg youtube">
							<iframe width="330" height="315" src="https://www.youtube.com/embed/6p8Ns0qLbTk" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
						</div>
						<div class="btn_youtube mt10"><a href="https://youtu.be/6p8Ns0qLbTk" target="_blank">YouTubeで視聴する</a></div>
						<h3>【本体操作】バックアップ方法</h3>
						<div class="align_center">
							<img class="auto" src="<?php echo mlib('pl_hikv_rec_qr-02.png'); ?>" alt="QRコード"/>
						</div>
					</div>
					<!-- // grid02 -->
					<div class="grid_item linkarea">
						<div class="fitimg youtube">
							<iframe width="330" height="315" src="https://www.youtube.com/embed/JnYeiNaaTco" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
						</div>
						<div class="btn_youtube mt10"><a href="https://youtu.be/JnYeiNaaTco" target="_blank">YouTubeで視聴する</a></div>
						<h3>【本体操作】再生方法</h3>
						<div class="align_center">
							<img class="auto" src="<?php echo mlib('pl_hikv_rec_qr-03.png'); ?>" alt="QRコード"/>
						</div>
					</div>
					<!-- // grid03 -->
					<div class="grid_item linkarea">
						<div class="fitimg youtube">
							<iframe width="330" height="315" src="https://www.youtube.com/embed/QKtkrnJl6TU" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
						</div>
						<div class="btn_youtube mt10"><a href="https://youtu.be/QKtkrnJl6TU" target="_blank">YouTubeで視聴する</a></div>
						<h3>【PC操作】カメラの選択・表示の切替方法</h3>
						<div class="align_center">
							<img class="auto" src="<?php echo mlib('pl_hikv_rec_qr-04.png'); ?>" alt="QRコード"/>
						</div>
					</div>
					<!-- // grid04 -->
					<div class="grid_item linkarea">
						<div class="fitimg youtube">
							<iframe width="330" height="315" src="https://www.youtube.com/embed/QTqM0k64tJg" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
						</div>
						<div class="btn_youtube mt10"><a href="https://youtu.be/QTqM0k64tJg" target="_blank">YouTubeで視聴する</a></div>
						<h3>【PC操作】バックアップ方法</h3>
						<div class="align_center">
							<img class="auto" src="<?php echo mlib('pl_hikv_rec_qr-05.png'); ?>" alt="QRコード"/>
						</div>
					</div>
					<!-- // grid05 -->
					<div class="grid_item linkarea">
						<div class="fitimg youtube">
							<iframe width="330" height="315" src="https://www.youtube.com/embed/GKdFlrkwbMo" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
						</div>
						<div class="btn_youtube mt10"><a href="https://youtu.be/GKdFlrkwbMo" target="_blank">YouTubeで視聴する</a></div>
						<h3>【PC操作】再生方法</h3>
						<div class="align_center">
							<img class="auto" src="<?php echo mlib('pl_hikv_rec_qr-06.png'); ?>" alt="QRコード"/>
						</div>
					</div>
					<!-- // grid06 -->
					<div class="grid_item linkarea">
						<div class="fitimg youtube">
							<iframe width="330" height="315" src="https://www.youtube.com/embed/m4HpZZ_EClk" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
						</div>
						<div class="btn_youtube mt10"><a href="https://youtu.be/m4HpZZ_EClk" target="_blank">YouTubeで視聴する</a></div>
						<h3>【PC操作】バックアップデータ再生</h3>
						<div class="align_center">
							<img class="auto" src="<?php echo mlib('pl_hikv_rec_qr-07.png'); ?>" alt="QRコード"/>
						</div>
					</div>
					<!-- // grid07 -->
				</div>
				<!-- // grid / grid_4 -->
				<div class="btn_row mt40">
					<div class="btn_pdf"><a href="<?php echo mlib('pl_hikv_rec_manual.pdf'); ?>" target="_blank">メーカー マニュアルpdf</a></div>
					<div class="btn_blue"><a href="https://hik.dss.co.jp/support/download" target="_blank">メーカー サポートページ</a></div>
				</div>
			</div>
			<!-- // content id -->
		</div></div>
		<!-- // container -->
	</div>
	<!-- // section -->

	<div id="seko" class="section">
		<div class="container"><div class="delay">
			<div class="headline">
				<h2 class="headline_title">レコーダーの操作説明【セコニック】</h2>
				<p class="read">レコーダーの操作についてご不明の点があれば、まずはこのページをご覧ください。</p>
			</div>
			<!-- // headline -->

			<div class="localnav_link">
				<ul>
					<li><a href="#pana">パナソニック</a></li>
					<li><a href="#dahu">ダーファ</a></li>
					<li><a href="#unim">ユニモテクノロジー</a></li>
					<li><a href="#hikv">ハイクビジョン</a></li>
					<li><a href="#seko">セコニック</a></li>
					<li><a href="#univ">uniview</a></li>
				</ul>
			</div>
			<!-- // localnav_link -->
			<div class="headbar align_center">セコニック</div>
			<div class="content">
				<!-- YouTube -->
				<div class="grid grid_4">
					<div class="grid_item linkarea">
						<div class="fitimg youtube">
							<iframe width="330" height="315" src="https://www.youtube.com/embed/1Rz_AIMcyVg" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
						</div>
						<div class="btn_youtube mt10"><a href="https://youtu.be/1Rz_AIMcyVg" target="_blank">YouTubeで視聴する</a></div>
						<h3>【本体操作】カメラの選択・表示の切替方法</h3>
						<div class="align_center">
							<img class="auto" src="<?php echo mlib('pl_seco_rec_qr-01.png'); ?>" alt="QRコード"/>
						</div>
					</div>
					<!-- // grid01 -->
					<div class="grid_item linkarea">
						<div class="fitimg youtube">
							<iframe width="330" height="315" src="https://www.youtube.com/embed/oC8NzpWP-6w" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
						</div>
						<div class="btn_youtube mt10"><a href="https://youtu.be/oC8NzpWP-6w" target="_blank">YouTubeで視聴する</a></div>
						<h3>【本体操作】バックアップ方法</h3>
						<div class="align_center">
							<img class="auto" src="<?php echo mlib('pl_seco_rec_qr-02.png'); ?>" alt="QRコード"/>
						</div>
					</div>
					<!-- // grid02 -->
					<div class="grid_item linkarea">
						<div class="fitimg youtube">
							<iframe width="330" height="315" src="https://www.youtube.com/embed/nBd-0ekqc14" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
						</div>
						<div class="btn_youtube mt10"><a href="https://youtu.be/nBd-0ekqc14" target="_blank">YouTubeで視聴する</a></div>
						<h3>【本体操作】再生方法</h3>
						<div class="align_center">
							<img class="auto" src="<?php echo mlib('pl_seco_rec_qr-03.png'); ?>" alt="QRコード"/>
						</div>
					</div>
					<!-- // grid03 -->
					<div class="grid_item linkarea">
						<div class="fitimg youtube">
							<iframe width="330" height="315" src="https://www.youtube.com/embed/2ME3Dk5PyAA" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
						</div>
						<div class="btn_youtube mt10"><a href="https://youtu.be/2ME3Dk5PyAA" target="_blank">YouTubeで視聴する</a></div>
						<h3>【PC操作】カメラの選択・表示の切替方法</h3>
						<div class="align_center">
							<img class="auto" src="<?php echo mlib('pl_seco_rec_qr-04.png'); ?>" alt="QRコード"/>
						</div>
					</div>
					<!-- // grid04 -->
					<div class="grid_item linkarea">
						<div class="fitimg youtube">
							<iframe width="330" height="315" src="https://www.youtube.com/embed/K8iZIlCZy-o" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
						</div>
						<div class="btn_youtube mt10"><a href="https://youtu.be/K8iZIlCZy-o" target="_blank">YouTubeで視聴する</a></div>
						<h3>【PC操作】バックアップ方法</h3>
						<div class="align_center">
							<img class="auto" src="<?php echo mlib('pl_seco_rec_qr-05.png'); ?>" alt="QRコード"/>
						</div>
					</div>
					<!-- // grid05 -->
					<div class="grid_item linkarea">
						<div class="fitimg youtube">
							<iframe width="330" height="315" src="https://www.youtube.com/embed/x6wKR15HHfs" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
						</div>
						<div class="btn_youtube mt10"><a href="https://youtu.be/x6wKR15HHfs" target="_blank">YouTubeで視聴する</a></div>
						<h3>【PC操作】再生方法</h3>
						<div class="align_center">
							<img class="auto" src="<?php echo mlib('pl_seco_rec_qr-06.png'); ?>" alt="QRコード"/>
						</div>
					</div>
					<!-- // grid06 -->
					<div class="grid_item linkarea">
						<div class="fitimg youtube">
							<iframe width="330" height="315" src="https://www.youtube.com/embed/rkBtLkb-GmA" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
						</div>
						<div class="btn_youtube mt10"><a href="https://youtu.be/rkBtLkb-GmA" target="_blank">YouTubeで視聴する</a></div>
						<h3>【PC操作】バックアップデータ再生</h3>
						<div class="align_center">
							<img class="auto" src="<?php echo mlib('pl_seco_rec_qr-07.png'); ?>" alt="QRコード"/>
						</div>
					</div>
					<!-- // grid07 -->
				</div>
				<!-- // grid / grid_4 -->
				<div class="btn_row mt40">
					<div class="btn_pdf"><a href="<?php echo mlib('pl_seco_rec_manual.pdf'); ?>" target="_blank">メーカー マニュアルpdf</a></div>
					<div class="btn_blue"><a href="https://www.sekonic.co.jp/support/index.html" target="_blank">メーカー サポートページ</a></div>
				</div>
			</div>
			<!-- // content -->
		</div></div>
		<!-- // container -->
	</div>
	<!-- // section -->

	<div id="univ" class="section bg_gray">
		<div class="container"><div class="delay">
			<div class="headline">
				<h2 class="headline_title">レコーダーの操作説明【ユニビュー】</h2>
				<p class="read">レコーダーの操作についてご不明の点があれば、まずはこのページをご覧ください。</p>
			</div>
			<!-- // headline -->

			<div class="localnav_link">
				<ul>
					<li><a href="#pana">パナソニック</a></li>
					<li><a href="#dahu">ダーファ</a></li>
					<li><a href="#unim">ユニモテクノロジー</a></li>
					<li><a href="#hikv">ハイクビジョン</a></li>
					<li><a href="#seko">セコニック</a></li>
					<li><a href="#univ">ユニビュー</a></li>
				</ul>
			</div>
			<!-- // localnav_link -->
			<div class="headbar align_center">ユニビュー</div>
			<div class="content">
				<!-- YouTube -->
				<div class="grid grid_4">
					<div class="grid_item linkarea">
						<div class="fitimg youtube">
							<iframe width="330" height="315" src="https://www.youtube.com/embed/EmtuZoc8P7A" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
						</div>
						<div class="btn_youtube mt10"><a href="https://youtu.be/EmtuZoc8P7A" target="_blank">YouTubeで視聴する</a></div>
						<h3>【本体操作】ライブ操作方法</h3>
						<div class="align_center">
							<img class="auto" src="<?php echo mlib('pl_univ_rec_qr-01.png'); ?>" alt="QRコード"/>
						</div>
					</div>
					<!-- // grid01 -->
					<div class="grid_item linkarea">
						<div class="fitimg youtube">
							<iframe width="330" height="315" src="https://www.youtube.com/embed/eYii-6_QNHQ" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
						</div>
						<div class="btn_youtube mt10"><a href="https://youtu.be/eYii-6_QNHQ" target="_blank">YouTubeで視聴する</a></div>
						<h3>【本体操作】バックアップ方法</h3>
						<div class="align_center">
							<img class="auto" src="<?php echo mlib('pl_univ_rec_qr-02.png'); ?>" alt="QRコード"/>
						</div>
					</div>
					<!-- // grid02 -->
					<div class="grid_item linkarea">
						<div class="fitimg youtube">
							<iframe width="330" height="315" src="https://www.youtube.com/embed/AXmSW9eyZj8" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
						</div>
						<div class="btn_youtube mt10"><a href="https://youtu.be/AXmSW9eyZj8" target="_blank">YouTubeで視聴する</a></div>
						<h3>【本体操作】再生方法</h3>
						<div class="align_center">
							<img class="auto" src="<?php echo mlib('pl_univ_rec_qr-03.png'); ?>" alt="QRコード"/>
						</div>
					</div>
					<!-- // grid03 -->
					<div class="grid_item linkarea">
						<div class="fitimg youtube">
							<iframe width="330" height="315" src="https://www.youtube.com/embed/qE4pxZ48ujc" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
						</div>
						<div class="btn_youtube mt10"><a href="https://youtu.be/qE4pxZ48ujc" target="_blank">YouTubeで視聴する</a></div>
						<h3>【PC操作】遠隔操作の手順 EZStation</h3>
						<div class="align_center">
							<img class="auto" src="<?php echo mlib('pl_univ_rec_qr-04.png'); ?>" alt="QRコード"/>
						</div>
					</div>
					<!-- // grid04 -->
					<div class="grid_item linkarea">
						<div class="fitimg youtube">
							<iframe width="330" height="315" src="https://www.youtube.com/embed/Uc3xXGDxR-0" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
						</div>
						<div class="btn_youtube mt10"><a href="https://youtu.be/Uc3xXGDxR-0" target="_blank">YouTubeで視聴する</a></div>
						<h3>【スマートフォン操作】遠隔操作の手順 EZView（スマートフォン）</h3>
						<div class="align_center">
							<img class="auto" src="<?php echo mlib('pl_univ_rec_qr-05.png'); ?>" alt="QRコード"/>
						</div>
					</div>
					<!-- // grid05 -->
				</div>
				<!-- // grid / grid_4 -->
				<div class="btn_row mt40">
					<div class="btn_blue"><a href="https://uniview-ip.com/product/nvr/" target="_blank">メーカー NVR一覧ページ</a></div>
				</div>
			</div>
			<!-- // content -->
		</div></div>
		<!-- // container -->
	</div>
	<!-- // section -->

	<?php
	}

    ?>

	<?php
}
