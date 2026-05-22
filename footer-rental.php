<?php
/**
 * footer-rental.php
 * 防犯カメラレンタル事業部 専用フッター（スケルトン）
 * BEM記法で構造のみ実装
 */
?>

<footer class="rental-footer">

	<!-- フッターナビゲーション -->
	<nav class="rental-footer__nav" aria-label="フッターナビゲーション">
		<ul class="rental-footer__nav-list">
			<li class="rental-footer__nav-item"><a href="<?php echo esc_url( home_url( '/camera-rental/' ) ); ?>" class="rental-footer__nav-link">TOP</a></li>
			<li class="rental-footer__nav-item"><a href="<?php echo esc_url( home_url( '/camera-rental/equipment/' ) ); ?>" class="rental-footer__nav-link">レンタル機器</a></li>
			<li class="rental-footer__nav-item"><a href="<?php echo esc_url( home_url( '/camera-rental/faq/' ) ); ?>" class="rental-footer__nav-link">よくある質問</a></li>
			<li class="rental-footer__nav-item"><a href="<?php echo esc_url( home_url( '/camera-rental/case/' ) ); ?>" class="rental-footer__nav-link">設置事例</a></li>
			<li class="rental-footer__nav-item"><a href="<?php echo esc_url( home_url( '/camera-rental/plan/' ) ); ?>" class="rental-footer__nav-link">料金プラン</a></li>
			<li class="rental-footer__nav-item"><a href="<?php echo esc_url( home_url( '/company/' ) ); ?>" class="rental-footer__nav-link">会社案内</a></li>
			<li class="rental-footer__nav-item"><a href="<?php echo esc_url( home_url( '/camera-rental/contact/' ) ); ?>" class="rental-footer__nav-link">お申し込み</a></li>
		</ul>
	</nav>
	
	<!-- メインエリア：ロゴ・会社情報 -->
	<div class="rental-footer__main">
		<div class="rental-footer__main-inner">

			<div class="rental-footer__logo">
				<a href="<?php echo esc_url( home_url( '/camera-rental/' ) ); ?>" class="rental-footer__logo-link">
					<img
						src="<?php echo esc_url( get_template_directory_uri() ); ?>/common/images/logo.jpg"
						alt="3rd-eyes"
						class="rental-footer__logo-img"
					>
				</a>
			</div>

			<p class="rental-footer__company-name">株式会社サードアイズ</p>
			<p class="rental-footer__tagline">防犯カメラ、監視カメラのコンサルティング</p>

		</div>
	</div>

	<!-- コピーライトバー -->
	<div class="rental-footer__copy">
		<p class="rental-footer__copy-text">
			&copy; 2014 株式会社サードアイズ防犯カメラ事業部 All Rights Reserved.
		</p>
	</div>

</footer>

<?php wp_footer(); ?>
</body>
</html>
