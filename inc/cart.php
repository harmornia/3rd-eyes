<?php
//----------------------------------------------------------------------------------------------------
//
//  カート注文メール送信（AJAX）
//
//----------------------------------------------------------------------------------------------------

function cart_submit_order_handler() {
	if ( ! isset( $_POST['nonce'] ) || ! wp_verify_nonce( $_POST['nonce'], 'cart_submit_order' ) ) {
		wp_send_json_error( 'invalid nonce' );
	}

	$cart     = json_decode( stripslashes( $_POST['cart'] ),     true ) ?: array();
	$customer = json_decode( stripslashes( $_POST['customer'] ), true ) ?: array();
	$options  = json_decode( stripslashes( $_POST['options'] ),  true ) ?: array();

	$payment_labels       = array( 'bank' => '銀行振込（後日ご案内）', 'other' => 'その他（担当者よりご案内）' );
	$delivery_labels      = array( 'shipping' => '宅配便（送料別途ご案内）', 'pickup' => '直接引き取り' );
	$delivery_date_labels = array( 'asap' => 'お急ぎ（最短納期）', 'normal' => '通常（1〜2週間目安）' );

	$body  = "【ご注文内容】\n";
	$body .= str_repeat( '-', 40 ) . "\n";
	$total = 0;
	foreach ( $cart as $item ) {
		$name     = isset( $item['name'] )  ? sanitize_text_field( $item['name'] )  : '';
		$price    = isset( $item['price'] ) ? intval( $item['price'] )               : 0;
		$qty      = isset( $item['qty'] )   ? intval( $item['qty'] )                 : 0;
		$subtotal = $price * $qty;
		$total   += $subtotal;
		$body    .= $name . ' × ' . $qty . ' = ' . number_format( $subtotal ) . "円\n";
	}
	$body .= str_repeat( '-', 40 ) . "\n";
	$body .= "商品合計：" . number_format( $total ) . "円\n\n";

	$body .= "【お客様情報】\n";
	$body .= "会社名：" . sanitize_text_field( $customer['company'] ?? '' ) . "\n";
	$body .= "担当者名：" . sanitize_text_field( $customer['name'] ?? '' ) . "\n";
	$body .= "電話番号：" . sanitize_text_field( $customer['tel'] ?? '' ) . "\n";
	$body .= "メールアドレス：" . sanitize_email( $customer['email'] ?? '' ) . "\n";
	$body .= "郵便番号：" . sanitize_text_field( $customer['zip'] ?? '' ) . "\n";
	$body .= "住所：" . sanitize_text_field( $customer['address'] ?? '' ) . "\n\n";

	$body .= "【お支払い・配送】\n";
	$body .= "お支払い方法：" . ( $payment_labels[ $options['payment'] ?? '' ] ?? '' ) . "\n";
	$body .= "配送方法：" . ( $delivery_labels[ $options['delivery'] ?? '' ] ?? '' ) . "\n";
	$body .= "ご希望納期：" . ( $delivery_date_labels[ $options['delivery_date'] ?? '' ] ?? '' ) . "\n";
	if ( ! empty( $options['notes'] ) ) {
		$body .= "備考：" . sanitize_textarea_field( $options['notes'] ) . "\n";
	}

	$to      = get_option( 'admin_email' );
	$subject = '【サードアイズ】新規ご注文が届きました';
	$headers = array( 'Content-Type: text/plain; charset=UTF-8' );

	$customer_email = sanitize_email( $customer['email'] ?? '' );
	if ( $customer_email ) {
		$headers[] = 'Cc: ' . $customer_email;
	}

	$sent = wp_mail( $to, $subject, $body, $headers );
	if ( $sent ) {
		wp_send_json_success();
	} else {
		wp_send_json_error( 'mail failed' );
	}
}
add_action( 'wp_ajax_cart_submit_order',        'cart_submit_order_handler' );
add_action( 'wp_ajax_nopriv_cart_submit_order', 'cart_submit_order_handler' );

//----------------------------------------------------------------------------------------------------
//
//  MW WP Form フィルター処理
//
//----------------------------------------------------------------------------------------------------

function custom_checkbox_mail_text( $data ) {
	if ( $data->get_form_key() === 'mw-wp-form-16' ) {
		$checkbox_value = $data->get( '新規' );
		$new_text = ( isset( $checkbox_value[0] ) && $checkbox_value[0] === '新規申請です' )
			? '新規取引先です'
			: '取引実績あり';
		$data->set( 'new_client_status', $new_text );
	}
	return $data;
}
add_filter( 'mwform_form_data_mw-wp-form-16', 'custom_checkbox_mail_text', 10, 1 );

function my_mwform_value_mwform_2142( $value, $name ) {
	if ( $name !== 'inquiry-type' ) {
		return $value;
	}
	$map = array(
		'q01-01' => '1',
		'q01-02' => '2',
		'q01-03' => '3',
		'q01-04' => '4',
		'q01-05' => '5',
		'q01-06' => '6',
		'q01-07' => '7',
	);
	$referrer = isset( $_GET['from'] ) ? $_GET['from'] : '';
	return $map[ $referrer ] ?? $value;
}
add_filter( 'mwform_value_mw-wp-form-2142', 'my_mwform_value_mwform_2142', 10, 2 );
