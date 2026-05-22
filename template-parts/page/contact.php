<?php
if (is_page('contact') || is_page('お問い合わせ')) {
?>

<div id="section_contact" class="section section_contact_form"><div class="section_inner wrap_md"><div class="delay">

	<div class="headline">
		<h2>お問い合わせはこちら</h2>
	</div>

	<div class="content">
		<div class="contact_intro">
			<p>必要事項をご入力ください。送信後、2〜3営業日を目安にご連絡いたします。</p>
		</div>
		<p class="contact_required_note"><span class="wpforms-required-label">＊</span> のついた項目は必須項目です</p>
	</div>

	<div class="contact_form_wrap">
		<div class="wpforms-container">
			<form class="wpforms-form" id="wpforms-contact">
				<div class="wpforms-field-container">

					<!-- お名前 -->
					<div class="wpforms-field wpforms-field-text">
						<label class="wpforms-field-label">お名前<span class="wpforms-required-label">*</span></label>
						<div class="wpforms-field-body">
							<input type="text" class="wpforms-field-large" placeholder="氏名">
						</div>
					</div>

					<!-- 会社区別 -->
					<div class="wpforms-field wpforms-field-radio">
						<label class="wpforms-field-label">会社区別</label>
						<div class="wpforms-field-body">
							<p class="wpforms-field-sublabel">特定のお客様のみチェックマークでお選びいただけます</p>
							<div class="wpforms-radio-group">
								<label><input type="radio" name="company_type" value="法人"> 法人</label>
								<label><input type="radio" name="company_type" value="個人"> 個人</label>
							</div>
						</div>
					</div>

					<!-- 担当者名 -->
					<div class="wpforms-field wpforms-field-text">
						<label class="wpforms-field-label">担当者名</label>
						<div class="wpforms-field-body">
							<input type="text" class="wpforms-field-large" placeholder="担当者名">
						</div>
					</div>

					<!-- 電話番号 -->
					<div class="wpforms-field wpforms-field-text">
						<label class="wpforms-field-label">電話番号</label>
						<div class="wpforms-field-body">
							<input type="tel" class="wpforms-field-large" placeholder="半角数字">
						</div>
					</div>

					<!-- 郵便番号 -->
					<div class="wpforms-field wpforms-field-text">
						<label class="wpforms-field-label">郵便番号</label>
						<div class="wpforms-field-body">
							<input type="text" class="wpforms-field-small" placeholder="半角数字">
						</div>
					</div>

					<!-- 性別 -->
					<div class="wpforms-field wpforms-field-radio">
						<label class="wpforms-field-label">性別</label>
						<div class="wpforms-field-body">
							<div class="wpforms-radio-group">
								<label><input type="radio" name="gender" value="男性"> 男性</label>
								<label><input type="radio" name="gender" value="女性"> 女性</label>
							</div>
						</div>
					</div>

					<!-- メールアドレス -->
					<div class="wpforms-field wpforms-field-email">
						<label class="wpforms-field-label">メールアドレス</label>
						<div class="wpforms-field-body">
							<input type="email" class="wpforms-field-large" placeholder="例）info@xxx.jp">
						</div>
					</div>

					<!-- ご案内の送付方法 -->
					<div class="wpforms-field wpforms-field-radio">
						<label class="wpforms-field-label">ご案内の送付方法</label>
						<div class="wpforms-field-body">
							<div class="wpforms-radio-group">
								<label><input type="radio" name="send_method" value="メール"> メール</label>
								<label><input type="radio" name="send_method" value="郵便"> 郵便</label>
							</div>
						</div>
					</div>

					<!-- お問い合わせの種類 -->
					<div class="wpforms-field wpforms-field-select">
						<label class="wpforms-field-label">お問い合わせの種類</label>
						<div class="wpforms-field-body">
							<div class="wpforms-field-select-wrap">
								<select>
									<option value="">問い合わせ内容 | 選択</option>
									<option value="ソリュ−ションについて">ソリュ−ションについて</option>
									<option value="防犯カメラについて">防犯カメラについて</option>
									<option value="DF-Rについて">DF-Rについて</option>
									<option value="LIVE NETについて">LIVE NETについて</option>
									<option value="DF-Jについて">DF-Jについて</option>
									<option value="デジタルサイネージについて">デジタルサイネージについて</option>
									<option value="ASC 顔認証システムについて">ASC 顔認証システムについて</option>
									<option value="CMSマーケティングシステムについて">CMSマーケティングシステムについて</option>
									<option value="防犯カメラ導入について">防犯カメラ導入について</option>
									<option value="防犯コンサルティングについて">防犯コンサルティングについて</option>
									<option value="防犯カメラ設置工事について">防犯カメラ設置工事について</option>
									<option value="サポートについて">サポートについて</option>
									<option value="カメラ・LAN工事">カメラ・LAN工事</option>
									<option value="モニター・プロジェクター工事">モニター・プロジェクター工事</option>
									<option value="アクセスポイント工事">アクセスポイント工事</option>
									<option value="ネットワークサポート">ネットワークサポート</option>
									<option value="取り扱い製品について">取り扱い製品について</option>
									<option value="代理店募集について">代理店募集について</option>
									<option value="採用について">採用について</option>
									<option value="上記以外その他のお問い合わせ">上記以外その他のお問い合わせ</option>
								</select>
							</div>
						</div>
					</div>

					<!-- お問い合わせ内容 -->
					<div class="wpforms-field wpforms-field-textarea">
						<label class="wpforms-field-label">お問い合わせ内容<span class="wpforms-required-label">*</span></label>
						<div class="wpforms-field-body">
							<div class="wpforms-field-textarea-wrap">
								<textarea placeholder="ご自由にお書きください"></textarea>
							</div>
							<p class="wpforms-field-note">※当社員に対する勧誘、セールスについてはご遠慮ください。個人情報の漏洩・改ざんには個人情報保護の観点から厳しく対応させていただきます。また、誹謗・中傷等のメールは受け付けません。１人のお客様につき、弊社にお問い合わせできる回数は、１ヶ月に３回までとします。意図的な複数回のお問い合わせは迷惑行為として対応させていただきます。また当社の判断において、不適切な内容のお問い合わせについてはお断りする場合がございます。</p>
						</div>
					</div>

					<!-- 画像アップロード -->
					<div class="wpforms-field wpforms-field-file">
						<label class="wpforms-field-label">画像アップロード</label>
						<div class="wpforms-field-body">
							<div class="wpforms-file-upload-wrap">
								<label class="wpforms-file-btn">ファイルを選択<input type="file"></label>
								<span class="wpforms-file-no-select">選択されていません</span>
							</div>
							<p class="wpforms-field-note">今回ご依頼の状況が分かる写真等がありましたら、アップロードしてください。対応可能なファイルはjpg、png、gif、pdf等です。ファイルのサイズ制限は20MBです。</p>
						</div>
					</div>

					<!-- 個人情報保護について -->
					<div class="wpforms-field wpforms-field-privacy">
						<label class="wpforms-field-label">お客様情報に<br>ついて</label>
						<div class="wpforms-field-body">
							<div class="wpforms-notes-wrap">
								<p>当社のウェブサービスにご提供いただく個人情報は、当社お客様情報管理規程に基づき安全に管理します。</p>
								<p>なお、ご提供いただいた個人情報は当社のサービス、商品、キャンペーン等のご案内の目的で使用することがあります。個人情報の取り扱いについては、プライバシーポリシーをご参照ください。なお、当社の事業の中に防犯カメラを取り扱う事業があることから、お問い合わせをされた方の情報を当社が保有する防犯カメラで撮影した映像と、本フォームの個人情報を突き合わせて管理することはありません。ご連絡いただいた内容の確認・共有のために、社内関係者に情報を共有することがあります。詳細につきましては<a href="/privacy/" target="_blank">プライバシーポリシー</a>をご覧ください。</p>
								<p>同意の上でお問い合わせください。</p>
							</div>
							<div class="wpforms-agree-wrap">
								<label><input type="checkbox" name="agree" value="1"> 個人情報保護方針に同意する</label>
							</div>
						</div>
					</div>

				</div>
				<!-- // wpforms-field-container -->

				<div class="wpforms-submit-wrap">
					<div class="btn_orange">
						<input type="submit" value="確認画面へ">
					</div>
				</div>

			</form>
		</div>
		<!-- // wpforms-container -->
	</div>
	<!-- // contact_form_wrap -->

</div></div></div>
<!-- // section_contact_form -->

<div class="contact_tel_section">
	<div class="contact_tel_box">
		<p class="contact_tel_label">お電話でのお問い合わせはこちら</p>
		<p class="contact_tel_num"><a href="tel:0353154013">03-5315-4013</a></p>
		<p class="contact_tel_hours">受付時間：祝祭日を除く月曜日〜金曜日 9:00〜18:00</p>
	</div>
</div>

<?php } elseif (is_page('contact/confirm')) { ?>

	<div id="confirm" class="section"><div class="container"><div class="delay">
		<div class="content wrap_sm">
			<div class="headline">
				<h2 class="headline_title">入力内容の確認</h2>
			</div>
			<p>以下の内容でよろしければ「送信する」ボタンを押してください。</p>
			<?php echo do_shortcode('[contact-form-7 id="confirm"]'); ?>
		</div>
	</div></div></div>

<?php } elseif (is_page('contact/complete')) { ?>

	<div id="complete" class="section"><div class="container"><div class="delay">
		<div class="content wrap_sm">
			<div class="headline">
				<h2 class="headline_title">送信完了</h2>
			</div>
			<p>お問い合わせありがとうございました。<br>内容を確認の上、担当者よりご連絡いたします。</p>
			<div class="align_center mt40">
				<div class="btn_blue"><a href="/">トップページへ戻る</a></div>
			</div>
		</div>
	</div></div></div>

<?php } ?>
