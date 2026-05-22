<?php
global $parent_slug;

function render_cart_status($active) {
	$steps = [1 => 'ショッピングカート', 2 => '支払い・配送', 3 => '入力内容の確認', 4 => '完了'];
	echo '<div class="cart_status"><ol class="cart_status_list">';
	foreach ($steps as $num => $label) {
		$cls = '';
		if ($num === $active) $cls = ' active';
		elseif ($num < $active) $cls = ' done';
		echo "<li class=\"cart_status_item{$cls}\"><span class=\"cart_status_num\">{$num}</span><span class=\"cart_status_label\">{$label}</span></li>";
	}
	echo '</ol></div><!-- // cart_status -->';
}

if (is_page('cart')) {
?>

<div class="section section_cart"><div class="section_inner">

	<?php render_cart_status(1); ?>

	<!-- 導入文 -->
	<p class="cart_intro">ご利用ありがとうございます。<br>ショッピングカートには下記の商品が入っています。</p>

	<!-- カート内商品テーブル -->
	<div class="cart_table_wrap">
		<table class="cart_table">
			<thead>
				<tr>
					<th class="col_name">商品名</th>
					<th class="col_price">単価</th>
					<th class="col_qty">数量</th>
					<th class="col_subtotal">小計</th>
					<th class="col_action">追加・削除</th>
				</tr>
			</thead>
			<tbody id="cart-items-tbody">
			</tbody>
			<tfoot>
				<tr>
					<td colspan="3" class="total_label">商品合計（税込）</td>
					<td colspan="2" class="total_price" id="cart-total-price">0円</td>
				</tr>
			</tfoot>
		</table>
		<p class="cart_table_caption">送料やお支払い手数料は、ご注文内容の確認ページにて表示されます。</p>
	</div>
	<!-- // cart_table_wrap -->

	<!-- お客様情報入力フォーム -->
	<div class="cart_form_wrap">
		<div class="wrap_sm wpforms-container">
			<form class="wpforms-form" id="wpforms-cart">
				<div class="wpforms-field-container">

					<div class="wpforms-field wpforms-field-text">
						<label class="wpforms-field-label" for="cart-field-company">会社名<span class="wpforms-required-label">*</span></label>
						<input type="text" id="cart-field-company" class="wpforms-field-large" placeholder="会社名" required>
					</div>

					<div class="wpforms-field wpforms-field-text">
						<label class="wpforms-field-label" for="cart-field-name">担当者名<span class="wpforms-required-label">*</span></label>
						<input type="text" id="cart-field-name" class="wpforms-field-large" placeholder="担当者名" required>
					</div>

					<div class="wpforms-field wpforms-field-text">
						<label class="wpforms-field-label" for="cart-field-tel">電話番号<span class="wpforms-required-label">*</span></label>
						<input type="tel" id="cart-field-tel" class="wpforms-field-large" placeholder="半角数字" required>
					</div>

					<div class="wpforms-field wpforms-field-email">
						<label class="wpforms-field-label" for="cart-field-email">メールアドレス<span class="wpforms-required-label">*</span></label>
						<input type="email" id="cart-field-email" class="wpforms-field-large" placeholder="例）info@xxx.jp" required>
					</div>

					<div class="wpforms-field wpforms-field-text">
						<label class="wpforms-field-label" for="cart-field-zip">郵便番号<span class="wpforms-required-label">*</span></label>
						<input type="text" id="cart-field-zip" class="wpforms-field-small" placeholder="半角数字" required>
					</div>

					<div class="wpforms-field wpforms-field-text">
						<label class="wpforms-field-label" for="cart-field-address">住所</label>
						<input type="text" id="cart-field-address" class="wpforms-field-large" placeholder="住所">
					</div>

				</div>
			</form>
		</div>
	</div>
	<!-- // cart_form_wrap -->

	<!-- ボタンエリア -->
	<div class="cart_btns">
		<div class="btn_black"><a href="/product/">買い物を続ける</a></div>
		<div class="btn_orange"><button type="button" id="btn_cart_proceed">購入手続きに進む</button></div>
	</div>
	<!-- // cart_btns -->

</div></div>
<!-- // section_cart -->

<?php } elseif (is_page('cart/confirm')) { ?>

<div class="section section_cart"><div class="section_inner">

	<?php render_cart_status(2); ?>

	<p class="cart_intro">お支払い方法・配送方法をご確認のうえ、次へお進みください。</p>

	<!-- お支払い方法 -->
	<div class="cart_section">
		<h2 class="cart_section_title">お支払い方法</h2>
		<div class="cart_radio_group">
			<label class="cart_radio_item">
				<input type="radio" name="payment" value="bank" checked>
				<span>銀行振込（後日ご案内）</span>
			</label>
			<label class="cart_radio_item">
				<input type="radio" name="payment" value="other">
				<span>その他（担当者よりご案内）</span>
			</label>
		</div>
	</div>
	<!-- // お支払い方法 -->

	<!-- 配送方法 -->
	<div class="cart_section">
		<h2 class="cart_section_title">配送方法</h2>
		<div class="cart_radio_group">
			<label class="cart_radio_item">
				<input type="radio" name="delivery" value="shipping" checked>
				<span>宅配便（送料別途ご案内）</span>
			</label>
			<label class="cart_radio_item">
				<input type="radio" name="delivery" value="pickup">
				<span>直接引き取り</span>
			</label>
		</div>
	</div>
	<!-- // 配送方法 -->

	<!-- ご希望納期 -->
	<div class="cart_section">
		<h2 class="cart_section_title">ご希望納期</h2>
		<div class="cart_radio_group">
			<label class="cart_radio_item">
				<input type="radio" name="delivery_date" value="asap" checked>
				<span>お急ぎ（最短納期）</span>
			</label>
			<label class="cart_radio_item">
				<input type="radio" name="delivery_date" value="normal">
				<span>通常（1〜2週間目安）</span>
			</label>
		</div>
	</div>
	<!-- // ご希望納期 -->

	<!-- 備考 -->
	<div class="cart_section">
		<h2 class="cart_section_title">備考</h2>
		<textarea class="cart_note" placeholder="ご要望・ご質問等があればこちらにご入力ください。"></textarea>
	</div>
	<!-- // 備考 -->

	<!-- ボタンエリア -->
	<div class="cart_btns">
		<div class="btn_black"><a href="/cart/">戻る</a></div>
		<div class="btn_orange"><button type="button" id="btn_confirm_proceed">確認画面へ</button></div>
	</div>
	<!-- // cart_btns -->

</div></div>
<!-- // section_cart -->

<?php } elseif (is_page('cart/review')) { ?>

<div class="section section_cart"><div class="section_inner">

	<?php render_cart_status(3); ?>

	<p class="cart_intro">入力内容をご確認のうえ、「注文を確定する」ボタンを押してください。</p>

	<!-- ご注文内容 -->
	<div class="cart_section">
		<h2 class="cart_section_title">ご注文内容</h2>
		<div class="cart_table_wrap">
			<table class="cart_table">
				<thead>
					<tr>
						<th class="col_name">商品名</th>
						<th class="col_price">単価</th>
						<th class="col_qty">数量</th>
						<th class="col_subtotal">小計</th>
					</tr>
				</thead>
				<tbody id="review-items-tbody">
				</tbody>
				<tfoot>
					<tr>
						<td colspan="2" class="total_label">商品合計（税込）</td>
						<td colspan="2" class="total_price" id="review-total-price">0円</td>
					</tr>
				</tfoot>
			</table>
		</div>
	</div>
	<!-- // ご注文内容 -->

	<!-- お客様情報 -->
	<div class="cart_section">
		<h2 class="cart_section_title">お客様情報</h2>
		<dl class="cart_review_dl" id="review-customer-dl">
		</dl>
	</div>
	<!-- // お客様情報 -->

	<!-- お支払い・配送 -->
	<div class="cart_section">
		<h2 class="cart_section_title">お支払い・配送方法</h2>
		<dl class="cart_review_dl" id="review-options-dl">
		</dl>
	</div>
	<!-- // お支払い・配送 -->

	<!-- ボタンエリア -->
	<div class="cart_btns">
		<div class="btn_black"><a href="/cart/confirm/">戻る</a></div>
		<div class="btn_orange"><button type="button" id="btn_review_submit">注文を確定する</button></div>
	</div>
	<!-- // cart_btns -->

</div></div>
<!-- // section_cart -->

<?php } elseif (is_page('cart/complete')) { ?>

<div class="section section_cart"><div class="section_inner">

	<?php render_cart_status(4); ?>

	<!-- 完了メッセージ -->
	<div class="cart_complete">
		<div class="cart_complete_icon">✓</div>
		<h2 class="cart_complete_title">ご注文を受け付けました</h2>
		<p class="cart_complete_msg">ご注文いただきありがとうございます。<br>担当者より折り返し、お見積書をメールにてお送りいたします。<br>今しばらくお待ちください。</p>
		<div class="cart_btns">
			<div class="btn_blue"><a href="/">トップページへ戻る</a></div>
		</div>
	</div>
	<!-- // cart_complete -->

</div></div>
<!-- // section_cart -->

<?php } ?>
