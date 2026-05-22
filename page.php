<?php

// 初期処理
$query_obj = get_queried_object();
$taxonomy_obj = get_taxonomy($query_obj->taxonomy);
$taxomomy_label = esc_html($taxonomy_obj->label);

// パス
$temp_dir = get_bloginfo('template_directory');	// テンプレートディレクトリ

global $post, $pagetitle, $parent_id, $parent_slug;

get_header();

?>

<?php 

$pagetitle = get_the_title();
$parent_id = $post->post_parent; //親ページのIDを取得
$parent_slug = $parent_id ? get_post($parent_id)->post_name : ''; //親スラッグ

if (strcmp($parent_slug, "service") !== 0) {
    //////////////////////////////
    // ページタイトル表示
    //////////////////////////////
?>

    <div class="pagetitle">
        <div class="pagetitle_content">
            <h1 class="title"><?php echo $pagetitle; ?></h1>
        </div>
        <!-- // pagetitle_content -->
    </div>
    <!-- // pagetitle -->
<?php } ?>

<?php 
if (is_page('service') || strcmp($parent_slug, 'service') === 0) {
    get_template_part('template-parts/page/service');
} elseif (is_page('introduction') || strcmp($parent_slug, 'introduction') === 0) {
    get_template_part('template-parts/page/introduction');
} elseif (is_page('support')) {
    get_template_part('template-parts/page/support');
} elseif (is_page('area') || strcmp($parent_slug, 'area') === 0) {
    get_template_part('template-parts/page/area');
} elseif (is_page('product') || strcmp($parent_slug, 'product') === 0) {
    get_template_part('template-parts/page/product');
} elseif (is_page('privacy')) {
    get_template_part('template-parts/page/privacy');
} elseif (is_page('company') || strcmp($parent_slug, 'company') === 0) {
    get_template_part('template-parts/page/company');
} elseif (is_page('recruit') || strcmp($parent_slug, 'recruit') === 0) {
    get_template_part('template-parts/page/recruit');
} elseif (is_page('contact') || is_page('お問い合わせ') || strcmp($parent_slug, 'contact') === 0) {
    get_template_part('template-parts/page/contact');
} elseif (is_page('patentlist') || is_page('agency') || is_page(['sitemap', 'サイトマップ'])) {
    get_template_part('template-parts/page/misc');
} elseif (is_page('cart') || strcmp($parent_slug, 'cart') === 0) {
    get_template_part('template-parts/page/cart');
}

?>

<?php get_footer(); ?>

