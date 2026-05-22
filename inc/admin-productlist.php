<?php
//----------------------------------------------------------------------------------------------------
//
//  製品情報（productlist）管理画面カスタマイズ
//  ・組み込みカテゴリ・タグを非表示
//  ・一覧画面にメーカー／カテゴリーの絞り込みドロップダウン追加
//  ・一覧画面にメーカー・カテゴリー列を追加
//  ・一括編集でメーカー／カテゴリーを変更可能にする
//
//----------------------------------------------------------------------------------------------------

// 管理画面のみ実行
if ( ! is_admin() ) {
	return;
}

//----------------------------------------------------------------------------------------------------
// 1. 組み込みカテゴリ・タグを productlist から除外
//----------------------------------------------------------------------------------------------------

add_action( 'init', function () {
	unregister_taxonomy_for_object_type( 'category', 'productlist' );
	unregister_taxonomy_for_object_type( 'post_tag',  'productlist' );
}, 99 );

//----------------------------------------------------------------------------------------------------
// 2. 一覧画面にカスタム列（メーカー・カテゴリー）を追加
//----------------------------------------------------------------------------------------------------

add_filter( 'manage_productlist_posts_columns', function ( $columns ) {
	$new = [];
	foreach ( $columns as $key => $label ) {
		$new[ $key ] = $label;
		if ( $key === 'title' ) {
			$new['pl_maker']    = 'メーカー';
			$new['pl_category'] = 'カテゴリー';
		}
	}
	return $new;
} );

add_action( 'manage_productlist_posts_custom_column', function ( $column, $post_id ) {
	if ( $column === 'pl_maker' ) {
		echo esc_html( get_post_meta( $post_id, 'pl_maker', true ) );
	}
	if ( $column === 'pl_category' ) {
		echo esc_html( get_post_meta( $post_id, 'pl_category', true ) );
	}
}, 10, 2 );

//----------------------------------------------------------------------------------------------------
// 3. 一覧画面の上部に絞り込みドロップダウンを追加
//----------------------------------------------------------------------------------------------------

add_action( 'restrict_manage_posts', function ( $post_type ) {
	if ( $post_type !== 'productlist' ) {
		return;
	}

	$current_maker    = isset( $_GET['filter_pl_maker'] )    ? sanitize_text_field( wp_unslash( $_GET['filter_pl_maker'] ) )    : '';
	$current_category = isset( $_GET['filter_pl_category'] ) ? sanitize_text_field( wp_unslash( $_GET['filter_pl_category'] ) ) : '';

	// DBから登録済みメーカー一覧を取得
	global $wpdb;
	$makers = $wpdb->get_col(
		"SELECT DISTINCT pm.meta_value
		 FROM {$wpdb->postmeta} pm
		 INNER JOIN {$wpdb->posts} p ON p.ID = pm.post_id
		 WHERE pm.meta_key = 'pl_maker'
		   AND p.post_type   = 'productlist'
		   AND p.post_status = 'publish'
		   AND pm.meta_value != ''
		 ORDER BY pm.meta_value ASC"
	);

	echo '<select name="filter_pl_maker">';
	echo '<option value="">' . esc_html__( 'すべてのメーカー' ) . '</option>';
	foreach ( $makers as $maker ) {
		printf(
			'<option value="%s"%s>%s</option>',
			esc_attr( $maker ),
			selected( $current_maker, $maker, false ),
			esc_html( $maker )
		);
	}
	echo '</select>';

	$categories = [ 'レコーダー', 'カメラ', 'アクセサリー', 'その他' ];
	echo '<select name="filter_pl_category">';
	echo '<option value="">' . esc_html__( 'すべてのカテゴリー' ) . '</option>';
	foreach ( $categories as $cat ) {
		printf(
			'<option value="%s"%s>%s</option>',
			esc_attr( $cat ),
			selected( $current_category, $cat, false ),
			esc_html( $cat )
		);
	}
	echo '</select>';
} );

add_action( 'pre_get_posts', function ( $query ) {
	if ( ! is_admin() || ! $query->is_main_query() ) {
		return;
	}
	if ( $query->get( 'post_type' ) !== 'productlist' ) {
		return;
	}

	$meta_conditions = [];

	$maker    = isset( $_GET['filter_pl_maker'] )    ? sanitize_text_field( wp_unslash( $_GET['filter_pl_maker'] ) )    : '';
	$category = isset( $_GET['filter_pl_category'] ) ? sanitize_text_field( wp_unslash( $_GET['filter_pl_category'] ) ) : '';

	if ( $maker ) {
		$meta_conditions[] = [ 'key' => 'pl_maker', 'value' => $maker, 'compare' => '=' ];
	}
	if ( $category ) {
		$meta_conditions[] = [ 'key' => 'pl_category', 'value' => $category, 'compare' => '=' ];
	}
	if ( $meta_conditions ) {
		$query->set( 'meta_query', array_merge( [ 'relation' => 'AND' ], $meta_conditions ) );
	}
} );

//----------------------------------------------------------------------------------------------------
// 4. 一括編集にメーカー・カテゴリーフィールドを追加
//----------------------------------------------------------------------------------------------------

add_action( 'bulk_edit_custom_box', function ( $column_name, $post_type ) {
	if ( $post_type !== 'productlist' || $column_name !== 'pl_maker' ) {
		return;
	}

	global $wpdb;
	$makers = $wpdb->get_col(
		"SELECT DISTINCT pm.meta_value
		 FROM {$wpdb->postmeta} pm
		 INNER JOIN {$wpdb->posts} p ON p.ID = pm.post_id
		 WHERE pm.meta_key = 'pl_maker'
		   AND p.post_type   = 'productlist'
		   AND p.post_status = 'publish'
		   AND pm.meta_value != ''
		 ORDER BY pm.meta_value ASC"
	);

	$categories = [ 'レコーダー', 'カメラ', 'アクセサリー', 'その他' ];
	?>
	<fieldset class="inline-edit-col-left">
		<div class="inline-edit-col">
			<label>
				<span class="title">メーカー</span>
				<select name="bulk_pl_maker">
					<option value="-1">— 変更しない —</option>
					<?php foreach ( $makers as $m ) : ?>
					<option value="<?php echo esc_attr( $m ); ?>"><?php echo esc_html( $m ); ?></option>
					<?php endforeach; ?>
				</select>
			</label>
			<label>
				<span class="title">カテゴリー</span>
				<select name="bulk_pl_category">
					<option value="-1">— 変更しない —</option>
					<?php foreach ( $categories as $c ) : ?>
					<option value="<?php echo esc_attr( $c ); ?>"><?php echo esc_html( $c ); ?></option>
					<?php endforeach; ?>
				</select>
			</label>
		</div>
	</fieldset>
	<?php
}, 10, 2 );

//----------------------------------------------------------------------------------------------------
// 5. 一括編集の保存処理
//----------------------------------------------------------------------------------------------------

add_action( 'save_post', function ( $post_id ) {
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( get_post_type( $post_id ) !== 'productlist' ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	if ( empty( $_REQUEST['bulk_edit'] ) ) {
		return;
	}

	if ( isset( $_REQUEST['bulk_pl_maker'] ) && $_REQUEST['bulk_pl_maker'] !== '-1' ) {
		update_post_meta( $post_id, 'pl_maker', sanitize_text_field( wp_unslash( $_REQUEST['bulk_pl_maker'] ) ) );
	}
	if ( isset( $_REQUEST['bulk_pl_category'] ) && $_REQUEST['bulk_pl_category'] !== '-1' ) {
		update_post_meta( $post_id, 'pl_category', sanitize_text_field( wp_unslash( $_REQUEST['bulk_pl_category'] ) ) );
	}
} );
