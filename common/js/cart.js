(function ($) {

	/*--------------------------------------------------------------
		定数・ストレージキー
	--------------------------------------------------------------*/
	var CART_KEY     = '3rd_eyes_cart';
	var CUSTOMER_KEY = '3rd_eyes_customer';
	var OPTIONS_KEY  = '3rd_eyes_options';

	/*--------------------------------------------------------------
		カートデータ操作
	--------------------------------------------------------------*/
	function getCart() {
		try {
			return JSON.parse(localStorage.getItem(CART_KEY)) || { items: [] };
		} catch (e) {
			return { items: [] };
		}
	}

	function saveCart(cart) {
		localStorage.setItem(CART_KEY, JSON.stringify(cart));
		updateHeaderBadge();
	}

	function addItem(id, name, price, qty) {
		var cart = getCart();
		var existing = null;
		for (var i = 0; i < cart.items.length; i++) {
			if (cart.items[i].id === id) { existing = cart.items[i]; break; }
		}
		if (existing) {
			existing.qty += qty;
		} else {
			cart.items.push({ id: id, name: name, price: price, qty: qty });
		}
		saveCart(cart);
	}

	function removeItem(id) {
		var cart = getCart();
		cart.items = cart.items.filter(function (i) { return i.id !== id; });
		saveCart(cart);
	}

	function updateQty(id, qty) {
		var cart = getCart();
		for (var i = 0; i < cart.items.length; i++) {
			if (cart.items[i].id === id) {
				if (qty <= 0) { removeItem(id); return; }
				cart.items[i].qty = qty;
				saveCart(cart);
				return;
			}
		}
	}

	function clearCart() {
		localStorage.removeItem(CART_KEY);
		updateHeaderBadge();
	}

	function formatPrice(price) {
		if (!price || price <= 0) return '―';
		return price.toLocaleString('ja-JP') + '円';
	}

	/*--------------------------------------------------------------
		ヘッダーカートバッジ
	--------------------------------------------------------------*/
	function updateHeaderBadge() {
		var cart  = getCart();
		var total = 0;
		for (var i = 0; i < cart.items.length; i++) { total += cart.items[i].qty; }
		var $badge = $('.cart_badge');
		if (total > 0) {
			if ($badge.length === 0) {
				$('.header_cart_btn').append('<span class="cart_badge">' + total + '</span>');
			} else {
				$badge.text(total);
			}
		} else {
			$badge.remove();
		}
	}

	/*--------------------------------------------------------------
		商品ページ：カートに追加
	--------------------------------------------------------------*/
	function initAddToCart() {
		$(document).on('click', '.btn_add_to_cart', function () {
			var $widget = $(this).closest('.cart_add_widget');
			var id    = $widget.data('product-id')    || '';
			var name  = $widget.data('product-name')  || '';
			var price = parseInt($widget.data('product-price')) || 0;
			var qty   = parseInt($widget.find('input[type="number"]').val()) || 1;
			if (!id || !name) return;
			addItem(id, name, price, qty);
			window.location.href = '/cart/';
		});
	}

	function showAddedNotification(name) {
		$('.cart_added_notice').remove();
		var $notice = $(
			'<div class="cart_added_notice">' +
				'<p class="cart_notice_msg">「' + name + '」をカートに追加しました。</p>' +
				'<div class="cart_notice_btns">' +
					'<a href="/cart/" class="btn_notice_cart">カートを見る</a>' +
					'<button type="button" class="btn_notice_continue">買い物を続ける</button>' +
				'</div>' +
			'</div>'
		);
		$('body').append($notice);
		setTimeout(function () { $notice.addClass('show'); }, 10);
		$notice.find('.btn_notice_continue').on('click', function () {
			$notice.removeClass('show');
			setTimeout(function () { $notice.remove(); }, 300);
		});
	}

	/*--------------------------------------------------------------
		カートページ Step 1：商品テーブル表示
	--------------------------------------------------------------*/
	function renderCartTable() {
		var cart   = getCart();
		var $tbody = $('#cart-items-tbody');
		var $total = $('#cart-total-price');
		if (!$tbody.length) return;

		$tbody.empty();
		if (cart.items.length === 0) {
			$tbody.html(
				'<tr><td colspan="5" class="cart_empty">' +
				'カートに商品がありません。<a href="/product/">製品情報ページへ</a>' +
				'</td></tr>'
			);
			if ($total.length) $total.text('0円');
			return;
		}

		var total    = 0;
		var hasPrice = false;
		for (var i = 0; i < cart.items.length; i++) {
			var item     = cart.items[i];
			var subtotal = item.price * item.qty;
			if (item.price > 0) { total += subtotal; hasPrice = true; }
			$tbody.append(
				'<tr data-id="' + item.id + '">' +
					'<td class="col_name">'     + item.name              + '</td>' +
					'<td class="col_price">'    + formatPrice(item.price) + '</td>' +
					'<td class="col_qty">' +
						'<div class="qty_spinner">' +
							'<button type="button" class="qty_btn qty_minus">−</button>' +
							'<input type="number" value="' + item.qty + '" min="1">' +
							'<button type="button" class="qty_btn qty_plus">+</button>' +
						'</div>' +
					'</td>' +
					'<td class="col_subtotal">' + (item.price > 0 ? formatPrice(subtotal) : '―') + '</td>' +
					'<td class="col_action">' +
						'<button type="button" class="cart_delete_btn" data-id="' + item.id + '">削除</button>' +
					'</td>' +
				'</tr>'
			);
		}
		if ($total.length) $total.text(hasPrice ? formatPrice(total) : '―（お見積もり）');
	}

	function initCartStep1() {
		renderCartTable();

		$(document).on('click', '.cart_delete_btn', function () {
			removeItem($(this).data('id'));
			renderCartTable();
		});

		$(document).on('change', '#cart-items-tbody input[type="number"]', function () {
			var id  = $(this).closest('tr').data('id');
			var qty = parseInt($(this).val()) || 1;
			updateQty(id, qty);
			renderCartTable();
		});
	}

	/*--------------------------------------------------------------
		カートページ Step 1：お客様情報フォーム
	--------------------------------------------------------------*/
	function initCustomerForm() {
		var customer = {};
		try { customer = JSON.parse(sessionStorage.getItem(CUSTOMER_KEY)) || {}; } catch (e) {}

		if (customer.company) $('#cart-field-company').val(customer.company);
		if (customer.name)    $('#cart-field-name').val(customer.name);
		if (customer.tel)     $('#cart-field-tel').val(customer.tel);
		if (customer.email)   $('#cart-field-email').val(customer.email);
		if (customer.zip)     $('#cart-field-zip').val(customer.zip);
		if (customer.address) $('#cart-field-address').val(customer.address);

		$('#btn_cart_proceed').on('click', function (e) {
			e.preventDefault();
			var cart = getCart();
			if (cart.items.length === 0) {
				alert('カートに商品がありません。');
				return;
			}
			var valid = true;
			$('#wpforms-cart [required]').each(function () {
				if (!$(this).val().trim()) {
					$(this).addClass('field_error');
					valid = false;
				} else {
					$(this).removeClass('field_error');
				}
			});
			if (!valid) {
				alert('必須項目（*）をすべて入力してください。');
				return;
			}
			sessionStorage.setItem(CUSTOMER_KEY, JSON.stringify({
				company: $('#cart-field-company').val(),
				name:    $('#cart-field-name').val(),
				tel:     $('#cart-field-tel').val(),
				email:   $('#cart-field-email').val(),
				zip:     $('#cart-field-zip').val(),
				address: $('#cart-field-address').val()
			}));
			window.location.href = '/cart/confirm/';
		});
	}

	/*--------------------------------------------------------------
		カートページ Step 2：支払い・配送
	--------------------------------------------------------------*/
	function initCartConfirm() {
		var options = {};
		try { options = JSON.parse(sessionStorage.getItem(OPTIONS_KEY)) || {}; } catch (e) {}

		if (options.payment)       $('input[name="payment"][value="'       + options.payment       + '"]').prop('checked', true);
		if (options.delivery)      $('input[name="delivery"][value="'      + options.delivery      + '"]').prop('checked', true);
		if (options.delivery_date) $('input[name="delivery_date"][value="' + options.delivery_date + '"]').prop('checked', true);
		if (options.notes)         $('.cart_note').val(options.notes);

		$('#btn_confirm_proceed').on('click', function (e) {
			e.preventDefault();
			sessionStorage.setItem(OPTIONS_KEY, JSON.stringify({
				payment:       $('input[name="payment"]:checked').val(),
				delivery:      $('input[name="delivery"]:checked').val(),
				delivery_date: $('input[name="delivery_date"]:checked').val(),
				notes:         $('.cart_note').val()
			}));
			window.location.href = '/cart/review/';
		});
	}

	/*--------------------------------------------------------------
		カートページ Step 3：確認画面
	--------------------------------------------------------------*/
	function initCartReview() {
		var cart     = getCart();
		var customer = {};
		var options  = {};
		try { customer = JSON.parse(sessionStorage.getItem(CUSTOMER_KEY)) || {}; } catch (e) {}
		try { options  = JSON.parse(sessionStorage.getItem(OPTIONS_KEY))  || {}; } catch (e) {}

		// 注文内容
		var $tbody = $('#review-items-tbody');
		var $total = $('#review-total-price');
		if ($tbody.length) {
			$tbody.empty();
			var total = 0;
			for (var i = 0; i < cart.items.length; i++) {
				var item     = cart.items[i];
				var subtotal = item.price * item.qty;
				total += subtotal;
				$tbody.append(
					'<tr>' +
						'<td class="col_name">'     + item.name              + '</td>' +
						'<td class="col_price">'    + formatPrice(item.price) + '</td>' +
						'<td class="col_qty">'      + item.qty                + '</td>' +
						'<td class="col_subtotal">' + formatPrice(subtotal)   + '</td>' +
					'</tr>'
				);
			}
			if ($total.length) $total.text(formatPrice(total));
		}

		// お客様情報
		var customerRows = [
			{ label: '会社名',         value: customer.company },
			{ label: '担当者名',        value: customer.name },
			{ label: '電話番号',        value: customer.tel },
			{ label: 'メールアドレス',   value: customer.email },
			{ label: '郵便番号',        value: customer.zip },
			{ label: '住所',           value: customer.address }
		];
		var $customerDl = $('#review-customer-dl');
		if ($customerDl.length) {
			$customerDl.empty();
			for (var j = 0; j < customerRows.length; j++) {
				var row = customerRows[j];
				if (row.value) {
					$customerDl.append(
						'<div class="cart_review_row">' +
							'<dt>' + row.label + '</dt>' +
							'<dd>' + row.value + '</dd>' +
						'</div>'
					);
				}
			}
		}

		// 支払い・配送
		var paymentLabels      = { bank: '銀行振込（後日ご案内）', other: 'その他（担当者よりご案内）' };
		var deliveryLabels     = { shipping: '宅配便（送料別途ご案内）', pickup: '直接引き取り' };
		var deliveryDateLabels = { asap: 'お急ぎ（最短納期）', normal: '通常（1〜2週間目安）' };
		var $optionsDl = $('#review-options-dl');
		if ($optionsDl.length) {
			$optionsDl.empty();
			$optionsDl.append(
				'<div class="cart_review_row"><dt>お支払い方法</dt><dd>' + (paymentLabels[options.payment]           || '') + '</dd></div>' +
				'<div class="cart_review_row"><dt>配送方法</dt><dd>'     + (deliveryLabels[options.delivery]         || '') + '</dd></div>' +
				'<div class="cart_review_row"><dt>ご希望納期</dt><dd>'   + (deliveryDateLabels[options.delivery_date]|| '') + '</dd></div>'
			);
			if (options.notes) {
				$optionsDl.append('<div class="cart_review_row"><dt>備考</dt><dd>' + options.notes + '</dd></div>');
			}
		}

		// 注文確定ボタン
		$('#btn_review_submit').on('click', function (e) {
			e.preventDefault();
			var $btn = $(this);
			$btn.prop('disabled', true).text('送信中...');

			$.ajax({
				url:  cart_ajax.ajax_url,
				type: 'POST',
				data: {
					action:   'cart_submit_order',
					nonce:    cart_ajax.nonce,
					cart:     JSON.stringify(cart.items),
					customer: JSON.stringify(customer),
					options:  JSON.stringify(options)
				},
				success: function (res) {
					if (res.success) {
						clearCart();
						sessionStorage.removeItem(CUSTOMER_KEY);
						sessionStorage.removeItem(OPTIONS_KEY);
						window.location.href = '/cart/complete/';
					} else {
						alert('送信に失敗しました。時間をおいて再度お試しください。');
						$btn.prop('disabled', false).text('注文を確定する');
					}
				},
				error: function () {
					alert('通信エラーが発生しました。');
					$btn.prop('disabled', false).text('注文を確定する');
				}
			});
		});
	}

	/*--------------------------------------------------------------
		初期化
	--------------------------------------------------------------*/
	$(document).ready(function () {
		updateHeaderBadge();
		initAddToCart();

		var path = window.location.pathname;
		if (path.indexOf('/cart/complete/') !== -1) {
			// 完了ページ：特に処理なし
		} else if (path.indexOf('/cart/review/') !== -1) {
			initCartReview();
		} else if (path.indexOf('/cart/confirm/') !== -1) {
			initCartConfirm();
		} else if (path.indexOf('/cart/') !== -1) {
			initCartStep1();
			initCustomerForm();
		}
	});

})(jQuery);
