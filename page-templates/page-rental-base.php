<?php
/* Template Name: レンタルページ */
get_header('rental');
$slug = get_post_field('post_name', get_the_ID());

// トップページ判定（スラッグが top または camera-rental）
$is_top = in_array( $slug, array( 'top', 'camera-rental' ), true );

?>
<main class="l-main">
<?php
// トップ以外のページにページタイトルを表示
if ( ! $is_top ) : ?>
<div class="rental-pagetitle">
	<div class="rental-pagetitle__content">
		<h1 class="rental-pagetitle__title"><?php the_title(); ?></h1>
	</div>
</div>
<?php endif; ?>

<?php
$template_slug = $is_top ? 'top' : $slug;
get_template_part('template-parts/rental/' . $template_slug);

// トップ以外のページにフッター上コンタクトCTAを表示
if ( ! $is_top ) : ?>
<section class="rental-contact-cta">
	<div class="rental-contact-cta__inner">
		<div class="rental-contact-cta__btns">
			<a href="<?php echo esc_url( home_url( '/camera-rental/contact/' ) ); ?>" class="rental-contact-cta__btn">
				レンタルのお申込み
			</a>
			<a href="<?php echo esc_url( home_url( '/camera-rental/contact/' ) ); ?>" class="rental-contact-cta__btn">
				ご質問・お問い合わせ
			</a>
		</div>
		<div class="rental-contact-cta__phone">
			<p class="rental-contact-cta__phone-label">電話でのお問い合わせ</p>
			<div class="rental-contact-cta__phone-row">
				<a href="tel:05054457688" class="rental-contact-cta__tel">050-5445-7688</a>
				<span class="rental-contact-cta__hours">平日9:00-18:00（土日祝除く）</span>
			</div>
		</div>
	</div>
</section>
<?php endif; ?>
</main>
<?php
get_footer('rental');
?>
