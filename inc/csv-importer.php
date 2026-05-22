<?php
//----------------------------------------------------------------------------------------------------
//
//  製品情報（productlist）CSVインポーター
//  管理画面 > ツール > 製品情報インポート
//
//----------------------------------------------------------------------------------------------------

add_action( 'admin_init', 'productlist_csv_handle_download' );
add_action( 'admin_menu', 'productlist_csv_importer_menu' );
function productlist_csv_importer_menu() {
	add_submenu_page(
		'edit.php?post_type=productlist',
		'製品情報CSVインポート',
		'CSVインポート',
		'manage_options',
		'productlist-csv-import',
		'productlist_csv_importer_page'
	);
}

function productlist_csv_handle_download() {
	if (
		isset( $_GET['page'] ) && $_GET['page'] === 'productlist-csv-import' &&
		isset( $_GET['action'] ) && $_GET['action'] === 'download_sample' &&
		current_user_can( 'manage_options' )
	) {
		productlist_csv_download_sample();
		exit;
	}
}

function productlist_csv_importer_page() {
	$result = '';

	// CSVアップロード処理
	if ( isset( $_POST['submit_csv'] ) && check_admin_referer( 'productlist_csv_import' ) ) {
		if ( ! empty( $_FILES['csv_file']['tmp_name'] ) ) {
			$result = productlist_csv_process( $_FILES['csv_file']['tmp_name'] );
		} else {
			$result = '<div class="notice notice-error inline"><p>CSVファイルを選択してください。</p></div>';
		}
	}
	?>
	<div class="wrap">
		<h1>製品情報CSVインポート</h1>
		<?php echo $result; ?>

		<h2>CSVファイルをアップロード</h2>
		<p>文字コード：<strong>UTF-8</strong>（BOMあり・なし両対応）、1行目はヘッダー行です。</p>

		<form method="post" enctype="multipart/form-data">
			<?php wp_nonce_field( 'productlist_csv_import' ); ?>
			<table class="form-table">
				<tr>
					<th><label for="csv_file">CSVファイル</label></th>
					<td><input type="file" name="csv_file" id="csv_file" accept=".csv"></td>
				</tr>
			</table>
			<p class="submit">
				<input type="submit" name="submit_csv" class="button button-primary" value="インポート実行">
			</p>
		</form>

		<hr>
		<h2>CSVの列（ヘッダー）について</h2>
		<table class="widefat striped" style="max-width:900px;">
			<thead>
				<tr>
					<th>No.</th>
					<th>列名</th>
					<th>説明</th>
					<th>例</th>
				</tr>
			</thead>
			<tbody>
				<tr><td>1</td><td><code>post_title</code></td><td>製品名（必須）</td><td>T-Eye：ボックス型CCDカメラ</td></tr>
				<tr><td>2</td><td><code>pl_maker</code></td><td>メーカー名</td><td>T-Eye</td></tr>
				<tr><td>3</td><td><code>pl_category</code></td><td>カテゴリー（レコーダー／カメラ／アクセサリー／その他）</td><td>カメラ</td></tr>
				<tr><td>4</td><td><code>post_slug</code></td><td>URLスラッグ（英数字文字列、重複時は更新、自動的にカートIDともなる）</td><td>t-eye_boxcam</td></tr>
				<tr><td>5</td><td><code>pl_model</code></td><td>型番（英数字文字列）</td><td>CR-NZ10</td></tr>
				<tr><td>6</td><td><code>pl_pdf_url</code></td><td>PDF資料URL（メディアライブラリのURL、または /common/pdf/ からの相対パス）</td><td>http://3rd-eyes.harmornia.com/wp-content/uploads/2026/05/CR-NZ10.pdf</td></tr>
				<tr><td>7</td><td><code>pl_main_image</code></td><td>代表画像URL（メディアライブラリのURL推奨）</td><td>http://3rd-eyes.harmornia.com/wp-content/uploads/2026/05/teye_box_main.png</td></tr>
				<tr><td>8</td><td><code>pl_description</code></td><td>製品説明（##見出し、[TABLE]表、[GRID]画像グリッド対応。[GRID]内の画像もメディアライブラリのURL可）</td><td>## 特徴\n[TABLE]\nラベル|内容\n[/TABLE]</td></tr>
				<tr><td>9</td><td><code>pl_appearance_images</code></td><td>外観画像URL（メディアライブラリのURL、|区切りで複数指定）</td><td>https://.../img1.png|https://.../img2.png|https://.../img3.png</td></tr>
				<tr><td>10</td><td><code>pl_spec_headers</code></td><td>スペック表ヘッダー（|区切り、不要なら空欄）</td><td>広角|標準</td></tr>
				<tr><td>11</td><td><code>pl_spec_table</code></td><td>スペック表データ（||行区切り、=でcolspan結合）</td><td>外形寸法|サイズ|=|=</td></tr>
				<tr><td>12</td><td><code>pl_price</code></td><td>値段（数値）</td><td>50000</td></tr>
			</tbody>
		</table>

		<p style="margin-top:16px;">
			<a href="<?php echo esc_url( admin_url( 'tools.php?page=productlist-csv-import&action=download_sample' ) ); ?>" class="button">
				サンプルCSVをダウンロード
			</a>
		</p>
	</div>
	<?php
}

function productlist_csv_process( $file_path ) {
	$handle = fopen( $file_path, 'r' );
	if ( ! $handle ) {
		return '<div class="notice notice-error inline"><p>ファイルを開けませんでした。</p></div>';
	}

	// BOM除去（UTF-8 BOM）
	$bom = fread( $handle, 3 );
	if ( $bom !== "\xEF\xBB\xBF" ) {
		rewind( $handle );
	}

	// ヘッダー行読み込み
	$headers = fgetcsv( $handle );
	if ( ! $headers ) {
		fclose( $handle );
		return '<div class="notice notice-error inline"><p>ヘッダー行を読み込めませんでした。</p></div>';
	}
	$headers = array_map( 'trim', $headers );

	$acf_fields = array(
		'pl_maker', 'pl_category', 'pl_model', 'pl_description', 'pl_price',
		'pl_pdf_url', 'pl_main_image', 'pl_appearance_images',
		'pl_spec_headers', 'pl_spec_table',
	);

	$created = 0;
	$updated = 0;
	$errors  = array();
	$line    = 1;

	while ( ( $row = fgetcsv( $handle ) ) !== false ) {
		$line++;

		if ( count( $row ) !== count( $headers ) ) {
			$errors[] = $line . '行目：列数がヘッダーと一致しません（ヘッダー ' . count( $headers ) . ' 列、データ ' . count( $row ) . ' 列）';
			continue;
		}

		$data = array_combine( $headers, $row );

		if ( empty( trim( $data['post_title'] ) ) ) {
			$errors[] = $line . '行目：post_title が空のためスキップしました';
			continue;
		}

		// 既存投稿をスラッグで検索
		$existing_id = null;
		if ( ! empty( $data['post_slug'] ) ) {
			$existing = get_page_by_path( sanitize_title( $data['post_slug'] ), OBJECT, 'productlist' );
			if ( $existing ) {
				$existing_id = $existing->ID;
			}
		}

		$post_args = array(
			'post_title'  => sanitize_text_field( $data['post_title'] ),
			'post_type'   => 'productlist',
			'post_status' => 'publish',
		);
		if ( ! empty( $data['post_slug'] ) ) {
			$post_args['post_name'] = sanitize_title( $data['post_slug'] );
		}

		if ( $existing_id ) {
			$post_args['ID'] = $existing_id;
			$post_id = wp_update_post( $post_args, true );
			if ( ! is_wp_error( $post_id ) ) {
				$updated++;
			}
		} else {
			$post_id = wp_insert_post( $post_args, true );
			if ( ! is_wp_error( $post_id ) ) {
				$created++;
			}
		}

		if ( is_wp_error( $post_id ) ) {
			$errors[] = $line . '行目：投稿の保存に失敗しました（' . $post_id->get_error_message() . '）';
			continue;
		}

		// ACFフィールドを更新
		foreach ( $acf_fields as $field_name ) {
			if ( array_key_exists( $field_name, $data ) ) {
				update_field( $field_name, $data[ $field_name ], $post_id );
			}
		}

		// カートIDをスラッグから自動設定
		if ( ! empty( $data['post_slug'] ) ) {
			update_field( 'pl_cart_id', sanitize_title( $data['post_slug'] ), $post_id );
		}
	}

	fclose( $handle );

	$msg  = '<div class="notice notice-success inline"><p>';
	$msg .= 'インポート完了：<strong>新規 ' . $created . ' 件、更新 ' . $updated . ' 件</strong>';
	$msg .= '</p></div>';

	if ( $errors ) {
		$msg .= '<div class="notice notice-warning inline"><p>以下の行でエラーが発生しました：<br>';
		$msg .= implode( '<br>', array_map( 'esc_html', $errors ) );
		$msg .= '</p></div>';
	}

	return $msg;
}

function productlist_csv_download_sample() {
	header( 'Content-Type: text/csv; charset=UTF-8' );
	header( 'Content-Disposition: attachment; filename="productlist_sample.csv"' );

	$out = fopen( 'php://output', 'w' );

	// UTF-8 BOM（Excelで文字化けしないように）
	fputs( $out, "\xEF\xBB\xBF" );

	// ヘッダー行
	fputcsv( $out, array(
		'post_title', 'pl_maker', 'pl_category', 'post_slug', 'pl_model', 'pl_pdf_url',
		'pl_main_image', 'pl_description', 'pl_appearance_images',
		'pl_spec_headers', 'pl_spec_table', 'pl_price',
	) );

	// ボックス型CCDカメラ
	fputcsv( $out, array(
		'T-Eye：ボックス型CCDカメラ',
		'T-Eye',
		'カメラ',
		't-eye_boxcam',
		'CR-NZ10',
		'http://3rd-eyes.harmornia.com/wp-content/uploads/2026/05/pl_teye_cr-nz10_spec.pdf',
		'http://3rd-eyes.harmornia.com/wp-content/uploads/2026/05/pl_teye_cr-nz10_main.png',
		"## 製品概要\n本製品は、監視用途の屋内専用ボックス型CCDカメラです。デュアルモード採用により、1台のカメラで電源重畳モードとDC12V電源モードのデュアルモードでカメラの駆動が可能となっています。1/3インチカラー48万画素CCDの採用により、水平解像度700TV本の鮮明な画像が得られます。\n\n## オンスクリーンディスプレイで簡単設定\nオンスクリーンディスプレイ(OSD)採用で、カメラの諸設定はいたって簡単です。",
		'http://3rd-eyes.harmornia.com/wp-content/uploads/2026/05/pl_teye_cr-nz10_slide-01.png|http://3rd-eyes.harmornia.com/wp-content/uploads/2026/05/pl_teye_cr-nz10_slide-02.png|http://3rd-eyes.harmornia.com/wp-content/uploads/2026/05/pl_teye_cr-nz10_slide-03.png',
		'ボックス型CCDカメラ[CR-NZ10]',
		'信号処理|DSP||撮像素子|1/3インチインターライン転送方式CCD||有効画素数|48万画素：976(H)×494(V)||走査方式|NTSC方式　2:1インターレース||水平周波数|15.734kHz||垂直周波数|59.94Hz||水平解像度|700TV本(水平中心部)||最低被写体照度|デフォルト0.15ルクス(F1.2、50IRE)、最大0.01ルクス(AGC MAX)||S/N比|50dB以上(AGC OFF)||電子シャッター|OFF(1/60sec.)/フリッカーレス(1/100sec.)||逆行補正|OFF/BLC/HLC||AGC|AUTO/MANUAL||同期方式|内部同期||ガンマ補正|γ＝0.45||映像出力|BNC:1.0Vp-p、75Ω　サービス出力付||ホワイトバランス|ATW/PUSH/ANTI CR /他||階調補正|OFF/ON||画質調整|反転/ブライトネス/コントラスト他||プライバシーマスク|OFF/ON||ノイズリダクション|OFF/Y/C/YC||レンズ選択|DCオートアイリス/ビデオオートアイリス||デイナイト|ソフトウェアデイナイト||OSD言語|日本語、英語など全8か国語||カメラID|OFF/ON||最大伝送距離|500m(専用電源ユニット使用時、5C-2V時)||レンズマウント|CSマウント対応||電源電圧|電源重畳モード：専用電源ユニット供給 / DC12V電源モード：DC12V±10%||適合電源ユニット|PB-104E、PB-109E||消費電力|2.0W(最大)||動作温度・湿度範囲|-10℃～+50℃　80%以下(非結露)||外形寸法|約66.0(W)×57.0(H)×121.0(L)mm(突起部含まず)||重量|約200g',
		'50000',
	) );

	// ドーム型カメラ
	fputcsv( $out, array(
		'T-Eye：ドーム型カメラ',
		'T-Eye',
		'カメラ',
		't-eye_domecam',
		'DE-NZ10WT',
		'http://3rd-eyes.harmornia.com/wp-content/uploads/2026/05/pl_teye_de-nz10wt_spec.pdf',
		'http://3rd-eyes.harmornia.com/wp-content/uploads/2026/05/pl_teye_de-nz10wt_main.png',
		"## 製品概要\n有効画素数48万画素CCD採用により、水平解像度700本を実現\n従来のディップスイッチの設定からオンスクリーンディスプレイの設定に\n電源重畳でも使用できる、セカンドビデオアウト機能を搭載\nデュアルモード電源方式を採用。電源重畳モード＆DC12V電源モードに自動切替が可能\n広角と標準の2種類のレンズをご用意。用途に合わせてレンズが選べます\n電源重畳でも使用できる、セカンドビデオアウト機能を搭載\nノイズリダクション、プライバシーマスク、階調補正、ソフトウェアデイ＆ナイトなど多彩な機能を搭載",
		'http://3rd-eyes.harmornia.com/wp-content/uploads/2026/05/pl_teye_de-nz10wt_app.png',
		'DE-NZ10WT2506(広角)|DE-NZ10WT2810(標準)',
		'イメージセンサー|1/3インチカラー48万画素CCD|=||有効画素数|48万画素：976(H)×494(V)(総画素数52万画素)|=||水平解像度|700本以上(水平中心部)|=||最低被写体照度|デフォルト0.15ルクス(F1.2、50IRE)、最大0.01ルクス(AGC MAX)|=||S/N比|50dB以上|=||マニュアルシャッター|OFF、1/60、1/100、1/250、1/500、1/1000、1/2000、1/4000、1/10000|=||逆行補正|OFF/BLC/HLC|=||同期方式|内部同期|=||映像出力|VBS 1.0Vp-p、画角焦点調整用ビデオ出力有り|=||ホワイトバランス|ATW/PUSH/ANTI CR /ユーザー設定|=||階調補正|OFF/ON|=||画質調整|ミラー反転/ブライトネス/コントラスト/シャープネス他|=||プライバシーマスク|最大4ゾーン|=||ノイズリダクション|OFF/Y/C/YC|=||レンズ|f=2.5-6mm F1.2 DCアイリス H:108.2～47.6° V:80.4～35.6°|f=2.8-10mm F1.2 DCアイリス H:98.8～28.8° V:71.1～21.6°||デイナイト|ソフトウェアデイ＆ナイト|=||ドームカメラ構造|3軸稼働型(3 Axial Gimbal)、防塵タイプ|=||ドームカバー|スモーク(材質：ポリカーボネイト)|=||オプション|天井埋込：CA-DE1、壁面取付：WB-DE1、調整ケーブル：VC1|=||電源重畳モード|専用電源 PB-104E/PB-109Eから入力|=||DC12V電源モード|DC12V±10%入力　DCジャック|=||消費電力|1.8W(最大)|=||動作温度・湿度範囲|-10℃～+50℃　80%以下(非結露)|=||外形寸法|φ120×100.0(H)mm|=||重量|約250g|=',
		'80000',
	) );

	// デジタルビデオレコーダー（新記法サンプル：[TABLE]、[GRID]、colspan対応）
	fputcsv( $out, array(
		'T-Eye：デジタルビデオレコーダー',
		'T-Eye',
		'レコーダー',
		't-eye_rec',
		'T-Eye40H / T-Eye80H / T-Eye160H',
		'http://3rd-eyes.harmornia.com/wp-content/uploads/2026/05/pl_teye_dvr160h_spec.pdf',
		'http://3rd-eyes.harmornia.com/wp-content/uploads/2026/05/pl_teye_dvr160h_main.png',
		"## 特徴\n[TABLE]\n960H対応高画質|48万画素カメラに対応した高画質録画(D1も対応)\n多機能コンパクト設計|小型A4サイズとは思えないほど、多彩な機能を搭載\nモニターを選ばない ディスプレイ対応設計機能|HDMI、VGA、CVBSで接続可能。さらに4:3、16:9設定対応\nDDNSアカウントサービス！充実のネットワーク対応|DDNSアカウント無料付与。CMSやMac対応のWeb Viewer\n多彩なモバイル閲覧対応|iPhone、Android、Windows Phoneなどに対応\n[/TABLE]\n## 使いやすいGUIイメージ\n画面は一見してわかりやすく設計されており、接続したモニターのアスペクト比に合わせたインターフェースを用意しています。基本的な操作はマウスで行います。\n[GRID]\nhttp://3rd-eyes.harmornia.com/wp-content/uploads/2026/05/pl_teye_dvr160h_gui-01.png|16:9の画面\nhttp://3rd-eyes.harmornia.com/wp-content/uploads/2026/05/pl_teye_dvr160h_gui-02.png|4:3の画面\n[/GRID]",
		'http://3rd-eyes.harmornia.com/wp-content/uploads/2026/05/pl_teye_dvr160h_slide-01.png|http://3rd-eyes.harmornia.com/wp-content/uploads/2026/05/pl_teye_dvr160h_slide-02.png|http://3rd-eyes.harmornia.com/wp-content/uploads/2026/05/pl_teye_dvr160h_slide-03.png',
		'T-Eye40H(4ch)|T-Eye80H(8ch)|T-Eye160H(16ch)',
		'外形寸法|幅280mm×高さ51mm×奥行203mm|=|=||接続モニターI/F|HDMI、VGA、BNC、BNC Spotout|=|=||付属品|ACアダプター、USBマウス、リモコン、ソフトウェアCD、DDNSアドレス付与|=|=||搭載可能HDD|1TB、2TB|2TB|3TB||音声入出力|入力4、出力2 RCAピン|=|入力4、出力1 RCAピン||アラームI/O|センサー入力4、リレイアウト1|=|センサー入力8、リレイアウト1||イーサネット|10/100 Ethernet RJ45|=|=||画像圧縮方式|H.264メインプロファイル|=|=||入力信号方式|NTSC方式 複合映像信号|=|=||最大録画レート|944(H)×480(V)、30fps|944(H)×480(V)、15fps|=',
		'150000',
	) );

	fclose( $out );
}

//----------------------------------------------------------------------------------------------------
//
//  製品画像・PDF URL 解決ヘルパー
//  旧形式（ファイル名 or /common/... パス）と新形式（フル URL）の両方に対応
//
//----------------------------------------------------------------------------------------------------

function pl_asset_url( $value, $legacy_dir = '/common/images/' ) {
	if ( ! $value ) {
		return '';
	}
	if ( preg_match( '#^https?://#', $value ) ) {
		return $value;
	}
	// /common/ から始まるパスはそのままテーマ URI に結合
	if ( str_starts_with( $value, '/common/' ) ) {
		return get_template_directory_uri() . $value;
	}
	// ファイル名のみの場合はデフォルトディレクトリを補完
	return get_template_directory_uri() . $legacy_dir . $value;
}

//----------------------------------------------------------------------------------------------------
//
//  製品情報パーサー関数（pl_description の HTML変換）
//
//----------------------------------------------------------------------------------------------------

function parse_product_description( $raw ) {
	// ACF wysiwyg が \n を <br> に変換している場合に元に戻す
	$raw = preg_replace( '/<\/br>/i', "\n", $raw );
	$raw = preg_replace( '/<br\s*\/?>/i', "\n", $raw );
	$raw = preg_replace( '/<p[^>]*>/i', '', $raw );
	$raw = str_replace( '</p>', "\n\n", $raw );

	$output   = '';
	$sections = preg_split( '/^## /m', $raw, -1, PREG_SPLIT_NO_EMPTY );

	foreach ( $sections as $section ) {
		$lines   = explode( "\n", trim( $section ), 2 );
		$heading = trim( $lines[0] );
		$body    = isset( $lines[1] ) ? trim( $lines[1] ) : '';

		$output .= '<div class="headbar"><h3>' . esc_html( $heading ) . '</h3></div>';
		$output .= '<div class="content">' . parse_description_body( $body ) . '</div>';
	}

	return $output;
}

function parse_description_body( $body ) {
	$body = preg_replace_callback(
		'/\[TABLE\](.*?)\[\/TABLE\]/s',
		function ( $m ) {
			$rows = '';
			foreach ( explode( "\n", trim( $m[1] ) ) as $row ) {
				$row = trim( $row );
				if ( ! $row ) {
					continue;
				}
				$cols = explode( '|', $row, 2 );
				$rows .= '<tr>'
					   . '<th scope="row">' . esc_html( trim( $cols[0] ) ) . '</th>'
					   . '<td>' . esc_html( trim( $cols[1] ?? '' ) ) . '</td>'
					   . '</tr>';
			}
			return '<table class="spec_table"><tbody>' . $rows . '</tbody></table>';
		},
		$body
	);

	$body = preg_replace_callback(
		'/\[GRID\](.*?)\[\/GRID\]/s',
		function ( $m ) {
			$items = '';
			foreach ( explode( "\n", trim( $m[1] ) ) as $row ) {
				$row = trim( $row );
				if ( ! $row ) {
					continue;
				}
				$cols  = explode( '|', $row, 2 );
				$src   = esc_url( pl_asset_url( trim( $cols[0] ) ) );
				$alt   = esc_attr( trim( $cols[1] ?? '' ) );
				$items .= '<div class="grid_item griditem"><div class="photo fitimg"><img src="' . $src . '" alt="' . $alt . '"></div></div>';
			}
			return '<div class="grid grid_2">' . $items . '</div>';
		},
		$body
	);

	$body = preg_replace_callback(
		'/^(?![\s]*<)(.+)/m',
		function ( $m ) {
			return '<p>' . $m[1] . '</p>';
		},
		$body
	);

	return trim( $body );
}

function render_spec_table( $headers_raw, $spec_raw ) {
	if ( ! $spec_raw ) {
		return '';
	}

	$html = '<table class="spec_table">';

	if ( $headers_raw ) {
		$headers = explode( '|', $headers_raw );
		$html   .= '<thead><tr><th></th>';
		foreach ( $headers as $h ) {
			$html .= '<th>' . esc_html( trim( $h ) ) . '</th>';
		}
		$html .= '</tr></thead>';
	}

	$html .= '<tbody>';
	foreach ( explode( '||', $spec_raw ) as $row ) {
		$row = trim( $row );
		if ( ! $row ) {
			continue;
		}

		$cells  = explode( '|', $row );
		$row_th = esc_html( trim( array_shift( $cells ) ) );
		$html  .= '<tr><th scope="row">' . $row_th . '</th>';

		$i = 0;
		while ( $i < count( $cells ) ) {
			$val  = trim( $cells[ $i ] );
			$span = 1;
			while ( isset( $cells[ $i + $span ] ) && trim( $cells[ $i + $span ] ) === '=' ) {
				$span++;
			}
			$colspan_attr = $span > 1 ? ' colspan="' . $span . '"' : '';
			$html .= '<td' . $colspan_attr . '>' . esc_html( $val ) . '</td>';
			$i   += $span;
		}

		$html .= '</tr>';
	}

	$html .= '</tbody></table>';
	return $html;
}
