<?php
/**
 * Template Name: 営業用ページ (salesporta)
 * パーマリンク: /salesporta
 * 独立デザイン・専用ヘッダー／フッター
 */

?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<meta name="robots" content="noindex, nofollow">
	<title>3rd-eyes 営業用ページ</title>
	<?php wp_head(); ?>
</head>
<body>
<div id="salesporta-wrap">

	<!-- ========================================================
		ヘッダー（ハンバーガー&スライドメニュー）
	======================================================== -->
	<header class="sales-header">
		<div class="sales-header-inner">
			<div class="sales-header-logo">
				<img src="<?php echo esc_url( get_template_directory_uri() ); ?>/common/images/logo-2022.png" alt="3rd-eyes">
			</div>
			<!-- インラインナビ（600px以上） -->
			<nav class="sales-header-nav">
				<a href="#section-intro" class="sales-header-nav-link">会社紹介</a>
				<a href="#section-support" class="sales-header-nav-link">サポート</a>
				<a href="#section-service" class="sales-header-nav-link">サービス</a>
				<a href="#section-industry" class="sales-header-nav-link">業種別資料</a>
				<a href="#section-flow" class="sales-header-nav-link">導入について</a>
			</nav>
			<!-- ハンバーガーボタン（599px以下） -->
			<button class="sales-header-menu-btn" id="menuBtn" aria-label="メニュー" aria-expanded="false">
				<span class="sales-header-menu-bar"></span>
				<span class="sales-header-menu-bar"></span>
				<span class="sales-header-menu-bar"></span>
			</button>
		</div>
	</header>

	<!-- スライドメニュー -->
	<nav class="sales-slide-nav" id="slideNav" aria-hidden="true">
		<div class="sales-slide-nav-overlay" id="slideNavOverlay"></div>
		<div class="sales-slide-nav-content">
			<button class="sales-slide-nav-close" id="slideNavClose" aria-label="メニューを閉じる">&times;</button>
			<ul class="sales-slide-nav-list">
				<li><a href="#section-intro" class="sales-slide-nav-link">会社紹介</a></li>
				<li><a href="#section-support" class="sales-slide-nav-link">サポート</a></li>
				<li><a href="#section-service" class="sales-slide-nav-link">サービス</a></li>
				<li><a href="#section-industry" class="sales-slide-nav-link">業種別資料</a></li>
				<li><a href="#section-flow" class="sales-slide-nav-link">導入について</a></li>
			</ul>
		</div>
	</nav>
	<!-- // sales-header -->

	<!-- ========================================================
		メインビジュアル
	======================================================== -->
	<div class="sales-mainvisual">
		<div class="sales-mainvisual_content">
			<img
				src="<?php echo esc_url( get_template_directory_uri() ); ?>/common/images/logo-2022.png"
				alt="3rd-eyes ロゴ"
				class="sales-mainvisual-logo"
			>
			<img
				src="<?php echo esc_url( get_template_directory_uri() ); ?>/common/images/salesporta/sales-hero.png"
				alt="3rd-eyes ヒーロー画像"
				class="sales-mainvisual-image"
			>
		</div>
	</div>
	<!-- // sales-mainvisual -->

	<!-- ========================================================
		キャッチコピー
	======================================================== -->
	<div class="sales-catch">
		<div class="sales-catch_content">
			<p>サードアイズでは防犯カメラで培った<strong class="underline">最新の映像技術とネットワーク構築力</strong>を駆使し、
				<br>お客様の<strong class="underline">ビジネスの可能性を広げるソリューション</strong>を確かな視点でご提案いたします。</p>
		</div>
	</div>
	<!-- // sales-catch -->

	<!-- ========================================================
		メインコンテンツ
	======================================================== -->
	<div class="sales-container">

		<!-- ========================================================
			CASE：会社紹介動画
		======================================================== -->
		<details id="section-intro">
			<summary>3rd-eyes 紹介動画（会社概要）</summary>
			<div class="sales-detail-content">
				<a href="https://www.youtube.com/watch?v=XiVQZr3eEhY" class="sales-video-card" target="_blank" rel="noopener noreferrer">
					<span class="sales-play-icon">▶</span>
					<span class="sales-video-label">YouTube で動画を再生する</span>
					<span class="sales-video-sub">（YouTube 公式サイトへ移動します）</span>
				</a>
				<a href="<?php echo esc_url( get_template_directory_uri() ); ?>/common/pdf/overview.pdf" class="sales-pdf-btn" target="_blank" rel="noopener noreferrer">
					会社概要資料（PDF）を開く
				</a>
			</div>
		</details>

		<!-- ========================================================
			CASE：サポート
		======================================================== -->
		<details id="section-support" open>
			<summary>サポート</summary>
			<div class="sales-detail-content">
				<p style="font-size:0.95rem; margin-bottom:24px;">
					映像の不具合・故障やトラブルのサポートについて、当社では2種類のサポートがございます。<br>
					対応エリアは全国対応。
				</p>

				<!-- フルサポート -->
				<div class="sales-support-box">
					<div class="sales-support-type-title">フルサポート</div>
					<p class="sales-support-intro">
						一定の保守料金で一年間のメンテナンスを行います。<br>
						フルサポートの料金には、定期メンテナンス年1回・基本出張料・不具合調査費が含まれます。
					</p>
					<p class="sales-support-subtitle">フルサポート内容（無償項目）</p>
					<div class="sales-support-grid">
						<div class="sales-support-item">不具合調査</div>
						<div class="sales-support-item">ピント調整</div>
						<div class="sales-support-item">画角調整</div>
						<div class="sales-support-item">レンズ清掃</div>
						<div class="sales-support-item">カメラ交換</div>
						<div class="sales-support-item">代替交換</div>
						<div class="sales-support-item">部品交換</div>
						<div class="sales-support-item">アダプター交換</div>
						<div class="sales-support-item">映像確認</div>
						<div class="sales-support-item">録画確認</div>
						<div class="sales-support-item">配線確認</div>
						<div class="sales-support-item">システム確認</div>
						<div class="sales-support-item">ネットワーク確認</div>
						<div class="sales-support-item">再設定</div>
						<div class="sales-support-item">取扱説明</div>
						<div class="sales-support-item">代替レンタル</div>
						<div class="sales-support-item">修理対応</div>
						<div class="sales-support-item">技術対応</div>
						<div class="sales-support-item">出張人件費</div>
						<div class="sales-support-item">点検作業費</div>
					</div>
					<div class="sales-note-box">
						※パッケージ、導入当初の保証期間となります。<br>
						※保守料金は導入カメラ台数によって異なります。<br>
						※人的故障、自然災害による故障はサポート対象外（実費）となります。<br>
						※訪問し、解決できない場合は後日対応となりますが、原因については当社より報告させていただきます。<br>
						※サポート外の修理（自然災害など）による出張費、技術費は別途請求となります。部品費については、サポート品以外の交換品、カメラ買い直しの場合はオプション価格となります。
					</div>
				</div>
				<!-- // フルサポート -->

				<!-- スポットメンテナンス -->
				<div class="sales-support-box sales-support-spot">
					<div class="sales-support-type-title">スポットメンテナンス</div>
					<p class="sales-support-intro">不具合などが発生した<strong class="underline">都度</strong>にお伺いするサポートです。お伺い<strong class="underline">1回ごとに料金</strong>がかかります。<br>
					メンテナンス内容や不具合により、料金は異なります。<strong>オプションで定期メンテナンスのご契約が可能です。</strong></p>
					<p class="sales-support-subtitle">【基本料金】</p>
					<table class="sales-price-table">
						<tbody>
							<tr>
								<td class="sales-price-label">基本出張費</td>
								<td class="sales-price-value"><span class="sales-price-num">8,000円</span>（税抜）〜</td>
							</tr>
							<tr>
								<td class="sales-price-label">事務手数料</td>
								<td class="sales-price-value"><span class="sales-price-num">1,000円</span>（税抜）</td>
							</tr>
							<tr>
								<td class="sales-price-label">技術対応費</td>
								<td class="sales-price-value">内容により異なります。</td>
							</tr>
						</tbody>
					</table>
					<div class="sales-maintenance-example">
						<span class="sales-example-title">【メンテナンス例】</span>
						<div class="sales-example-case">
							<div class="sales-example-question">① ピントがぼけているので直してほしい。</div>
							<div class="sales-example-answer">
								基本出張費＋事務手数料＋ピント・画角調整 ＝ <span class="sales-example-price">12,500円（税抜）</span>
							</div>
						</div>
						<div class="sales-example-case">
							<div class="sales-example-question">② レコーダーが故障したので修理してほしい。</div>
							<div class="sales-example-answer">
								1回目：<strong>基本出張費＋事務手数料＋代替交換＋代替レンタル費</strong><br>
								2回目：<strong>基本出張費＋事務手数料＋修理費＋交換費</strong>
							</div>
						</div>
					</div>
					<div class="sales-note-box">
						※調査のみの場合、別途不具合調査費がかかります。<br>
						※駐車場代は、別途実費がかかります。<br>
						※機器の保証期間内であれば、定期メンテナンスのご契約もいただけます。
					</div>
				</div>
				<!-- // スポットメンテナンス -->

				<!-- 定期メンテナンス -->
				<div class="sales-support-box sales-support-regular">
					<div class="sales-support-type-title">定期メンテナンス</div>
					<p class="sales-support-intro" style="text-align:center; font-weight:bold;">
						機器の状態を最適に保つために、定期的にメンテナンス作業を行います。<br>
						<span style="font-size:0.85rem; font-weight:normal;">
							（フルサポート：標準サービス　／　スポットメンテナンス：オプション）
						</span>
					</p>
					<table class="sales-price-table">
						<tbody>
							<tr>
								<td class="sales-price-label">作業内容</td>
								<td class="sales-price-value" style="font-size:0.85rem; font-weight:normal;">
									レンズ清掃、ピント・画角調整、動作確認、停電復旧の確認、録画映像の確認など。
								</td>
							</tr>
							<tr>
								<td class="sales-price-label">作業時期</td>
								<td class="sales-price-value" style="font-size:0.85rem; font-weight:normal;">
									年1回／年2回等ご契約タイプがございます。
								</td>
							</tr>
						</tbody>
					</table>
					<div class="sales-note-box" style="text-align:center;">
						※施工上の不具合対応については、別途サポートなしでも対応いたします。
					</div>
				</div>
				<!-- // 定期メンテナンス -->

			</div>
		</details>

		<!-- ========================================================
			CASE：サービスについて
		======================================================== -->
		<details id="section-service" open>
			<summary>サービスについて</summary>
			<div class="sales-detail-content">
				<p style="text-align:center; margin-bottom:16px;">
					<a href="http://3rd-eyes.harmornia.com/service/" class="sales-link-btn" target="_blank" rel="noopener noreferrer">サービス詳細を見る</a>
				</p>
				<div class="sales-service-grid">
					<a href="<?php echo esc_url( home_url( '/service/security_camera/' ) ); ?>" class="sales-service-card" target="_blank" rel="noopener noreferrer">
						<div class="sales-service-img">Security</div>
						<div class="sales-service-title">防犯カメラ・コンサルティング</div>
					</a>
					<a href="<?php echo esc_url( home_url( '/service/df-r/' ) ); ?>" class="sales-service-card" target="_blank" rel="noopener noreferrer">
						<div class="sales-service-img">DF-R</div>
						<div class="sales-service-title">カメラ録画 DF-R</div>
					</a>
					<a href="<?php echo esc_url( home_url( '/service/livenet/' ) ); ?>" class="sales-service-card" target="_blank" rel="noopener noreferrer">
						<div class="sales-service-img">LIVE NET</div>
						<div class="sales-service-title">遠隔映像 LIVE NET</div>
					</a>
					<a href="<?php echo esc_url( home_url( '/service/df-j/' ) ); ?>" class="sales-service-card" target="_blank" rel="noopener noreferrer">
						<div class="sales-service-img">DF-J</div>
						<div class="sales-service-title">データ連動 DF-J</div>
					</a>
					<a href="<?php echo esc_url( home_url( '/service/signage-rental/' ) ); ?>" class="sales-service-card" target="_blank" rel="noopener noreferrer">
						<div class="sales-service-img">サイネージ</div>
						<div class="sales-service-title">サイネージ レンタル</div>
					</a>
					<a href="<?php echo esc_url( home_url( '/service/asc/' ) ); ?>" class="sales-service-card" target="_blank" rel="noopener noreferrer">
						<div class="sales-service-img">ASC</div>
						<div class="sales-service-title">ASC 顔認証</div>
					</a>
					<a href="<?php echo esc_url( home_url( '/service/cms/' ) ); ?>" class="sales-service-card" target="_blank" rel="noopener noreferrer">
						<div class="sales-service-img">CMS</div>
						<div class="sales-service-title">CMS マーケティング</div>
					</a>
					<a href="<?php echo esc_url( home_url( '/service/guard/' ) ); ?>" class="sales-service-card" target="_blank" rel="noopener noreferrer">
						<div class="sales-service-img">ガードマン</div>
						<div class="sales-service-title">通用口ガードマン</div>
					</a>
				</div>
			</div>
		</details>

		<!-- ========================================================
			CASE：業種別営業資料
		======================================================== -->
		<details id="section-industry">
			<summary>業種別営業資料</summary>
			<div class="sales-detail-content">
				<p style="text-align:center; color:var(--sales-main-blue); font-weight:bold;">
					業界ごとの課題に合わせた専用ソリューションをご提案します。
				</p>
				<?php
				$raw   = get_field( 'sp_industry_items' );
				$lines = $raw ? array_filter( array_map( 'trim', explode( "\n", $raw ) ) ) : [];
				if ( $lines ) : ?>
				<div class="sales-industry-grid">
					<?php foreach ( $lines as $line ) :
						$parts = explode( '|', $line, 2 );
						$label = esc_html( trim( $parts[0] ?? '' ) );
						$url   = esc_url( trim( $parts[1] ?? '' ) );
						if ( ! $label || ! $url ) continue;
					?>
					<a href="<?php echo $url; ?>" target="_blank" rel="noopener noreferrer"><?php echo $label; ?></a>
					<?php endforeach; ?>
				</div>
				<?php else : ?>
				<p style="text-align:center; color:#999;">（資料が登録されていません）</p>
				<?php endif; ?>
			</div>
		</details>

		<!-- ========================================================
			CASE：導入について
		======================================================== -->
		<details id="section-flow">
			<summary>導入について</summary>
			<div class="sales-detail-content">
				<p style="font-size:1.05rem; color:var(--sales-main-blue); font-weight:bold; text-align:center;">
					現状のヒアリングから施工、アフターフォローまで、<br>
					ワンストップでスムーズに導入いたします。
				</p>
			</div>
		</details>

	</div>
	<!-- // sales-container -->

	<!-- ========================================================
		コンタクト
	======================================================== -->
	<section class="sales-contact">
		<div class="sales-content">
			<div class="sales-contact-btns">
				<a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="sales-contact-btn" target="_blank" rel="noopener noreferrer">
					レンタルのお申込み
				</a>
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="sales-contact-btn" target="_blank" rel="noopener noreferrer">
					ご質問・お問い合わせ
				</a>
			</div>
			<div class="sales-contact-phone">
				<p class="sales-contact-phone-label">電話でのお問い合わせ</p>
				<div class="sales-contact-phone-row">
					<a href="tel:05054457688" class="sales-contact-tel">050-5445-7688</a>
					<span class="sales-contact-hours">平日9:00-18:00（土日祝除く）</span>
				</div>
			</div>
		</div>
	</section>

	<!-- ========================================================
		フッター（専用）
	======================================================== -->
	<footer class="sales-footer">
		<img
			src="<?php echo esc_url( get_template_directory_uri() ); ?>/common/images/logo_white.png"
			alt="3rd-eyes"
			class="sales-footer-logo"
			onerror="this.style.display='none'"
		>
		<p>&copy; <?php echo date('Y'); ?> 3rd-eyes All Rights Reserved.</p>
	</footer>
	<!-- // sales-footer -->

</div>
<!-- // salesporta-wrap -->

<script>
(function() {
	const menuBtn = document.getElementById('menuBtn');
	const slideNav = document.getElementById('slideNav');
	const slideNavClose = document.getElementById('slideNavClose');
	const slideNavOverlay = document.getElementById('slideNavOverlay');
	const slideNavLinks = document.querySelectorAll('.sales-slide-nav-link');

	function openMenu() {
		menuBtn.setAttribute('aria-expanded', 'true');
		slideNav.setAttribute('aria-hidden', 'false');
		document.body.style.overflow = 'hidden';
	}

	function closeMenu() {
		menuBtn.setAttribute('aria-expanded', 'false');
		slideNav.setAttribute('aria-hidden', 'true');
		document.body.style.overflow = '';
	}

	menuBtn.addEventListener('click', openMenu);
	slideNavClose.addEventListener('click', closeMenu);
	slideNavOverlay.addEventListener('click', closeMenu);

	slideNavLinks.forEach(function(link) {
		link.addEventListener('click', function() {
			closeMenu();
		});
	});

	document.addEventListener('keydown', function(e) {
		if (e.key === 'Escape' && slideNav.getAttribute('aria-hidden') === 'false') {
			closeMenu();
		}
	});
})();
</script>

<?php wp_footer(); ?>
</body>
</html>
