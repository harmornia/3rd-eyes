<?php
global $parent_slug;
if (is_page('service')) {
    // サービス
    ?>

    <div class="localnav_link">
        <ul>
            <li><a href="#section_case">ソリューション</a></li>
            <li><a href="#list">サービス一覧</a></li>
        </ul>
    </div>

    <div id="section_case" class="section section_case">
        <div class="container wrap_md"><div class="delay">

			<div class="headline">
				<div class="headline_icon">
					<img src="<?php echo get_template_directory_uri(); ?>/common/images/icon/troubled.png" alt="icon">
				</div>
				<h2 class="headline_title">こんなことでお困りではありませんか？<br><strong class="violet">サードアイズのソリューション</strong></h2>
				<p class="read">サードアイズでは防犯カメラで培った映像技術とネットワークを活用し、<br class="pc">一歩進んだカメラ・映像ソリューションを提供いたします。</p>
			</div>
			<!-- // headline -->
			<div class="content case accordion">
				<div class="accordion_title">
					<div class="icon">CASE</div>
					<h3>従業員のお客様対応が心配。</h3>
					<div class="accordion_icon">
						<div class="accordion_icon_inner"></div>
					</div>
				</div>
				<!-- // accordion_title -->
				<div class="accordion_body solution">
                    <div class="flor fig">
                        <figure><a href="/service/df-r/"><img
                                    src="<?php echo mlib('svc_dfr_main.jpg'); ?>"
                                    alt="DF-R"></a>
                        </figure>
                    </div>
                    <!-- // flor -->
                    <div class="flol txt">
                        <h3>映像と音声を40日間保存<br>ネットワークカメラ録画 <span class="violet">DF-R</span></h3>
                        <p>過去の防犯カメラ映像・音声データを検索してチェックできる機能は、防犯以外にも店舗内でのあらゆるトラブルの原因究明に役立ちます。また、40日分のデータがあれば、接客の態度を比較するなどスタッフ教育にも活用できます。
                        </p>
                        <div class="btn_black">
                            <a href="/service/df-r/">ネットワークカメラ録画[DF-R]について</a>
                        </div>
                    </div>
                    <!-- // flol -->
				</div>
				<!-- // accordion_body -->
			</div>
			<!-- // content case accordion -->
			<div class="content case accordion">
				<div class="accordion_title">
					<div class="icon">CASE</div>
					<h3>従業員による不正が行われているかもしれない。</h3>
					<div class="accordion_icon">
						<div class="accordion_icon_inner"></div>
					</div>
				</div>
				<!-- // accordion_title -->
				<div class="accordion_body solution">
						<div class="flor fig">
							<figure><a href="/service/df-j/"><img
										src="<?php echo mlib('svc_dfj_main.jpg'); ?>"
										alt="DF-J"></a>
							</figure>
						</div>
						<!-- // flor -->
						<div class="flol txt">
							<h3>POSレジ履歴と防犯カメラ映像の連動<br>ジャーナルリンク<span class="violet">DF-J</span></h3>
							<p>レシート番号、期間などのレジ履歴から防犯カメラの映像が検索できます。レジの空打ち、現金の抜き取りなど従業員による不正行為、スキャン抜け、お釣りのミスなどが発生したタイミングの防犯カメラ映像を確認することができます。
							</p>
							<div class="btn_black">
								<a href="/service/df-j/">ジャーナルリンク[DF-J]について</a>
							</div>
						</div>
						<!-- // flol -->
				</div>
				<!-- // accordion_body -->
			</div>
			<!-- // content case accordion -->
			<div class="content case accordion">
				<div class="accordion_title">
					<div class="icon">CASE</div>
					<h3>複数店舗での情報が共有できない。</h3>
					<div class="accordion_icon">
						<div class="accordion_icon_inner"></div>
					</div>
				</div>
				<!-- // accordion_title -->
				<div class="accordion_body solution">
						<div class="flor fig">
							<figure><a href="/service/livenet/"><img
										src="<?php echo mlib('svc_livenet_main.jpg'); ?>"
										alt="LIVE NET"></a></figure>
							</div>
						<!-- // flor -->
						<div class="flol txt">
							<h3>日本全国全ての拠点がつながる<br>遠隔映像配信システム<span class="violet">LIVE NET</span></h3>
							<p>複数の店舗の状況をPCやスマートフォン・タブレットでリアルタイムに確認、情報を共有できます。<br>数値だけでは見えてこない問題点を把握し、より素早く精度の高い意思決定をもたらします。
							</p>
							<div class="btn_black">
								<a href="/service/livenet/">遠隔映像配信システム [LIVE NET]について</a>
							</div>
						</div>
						<!-- // flol -->
				</div>
				<!-- // accordion_body -->
			</div>
			<!-- // content case accordion -->
			<div class="content case accordion">
				<div class="accordion_title">
					<div class="icon">CASE</div>
					<h3>不明ロス（商品ロス・棚卸ロス）が多い。</h3>
					<div class="accordion_icon">
						<div class="accordion_icon_inner"></div>
					</div>
				</div>
				<!-- // accordion_title -->
				<div class="accordion_body solution">
						<div class="flor fig">
							<figure><a href="/service/livenet/#dfl"><img
										src="<?php echo mlib('svc_dfl_main.jpg'); ?>"
										alt="DF-L"></a></figure>
							</div>
						<!-- // flor -->
						<div class="flol txt">
							<h3>不明ロスの実績データを閲覧<br>ロスの見える化プロジェクト<span class="violet">DF-L</span></h3>
							<p>サードアイズの「ロスの見える化プロジェクト（DF-L）」では、POSデータと防犯カメラ映像を独自の技術で分析し、ロスの原因を「見える化」。値引き、廃棄ロスの実績データを閲覧できることを可能にしたシステムです。
							</p>
							<div class="btn_black">
								<a href="/service/livenet/#dfl">ロスの見える化プロジェクト [DF-L]について</a>
							</div>
						</div>
						<!-- // flol -->
				</div>
				<!-- // accordion_body -->
			</div>
			<!-- // content case accordion -->
			<div class="content case accordion">
				<div class="accordion_title">
					<div class="icon">CASE</div>
					<h3>販売促進のための仕掛けが欲しい</h3>
					<div class="accordion_icon">
						<div class="accordion_icon_inner"></div>
					</div>
				</div>
				<!-- // accordion_title -->
				<div class="accordion_body solution">
						<div class="flor fig">
							<figure><a href="/service/signage-rental/"><img
										src="<?php echo mlib('svc_dfs_main.jpg'); ?>"
										alt="DF-Signage"></a></figure>
							</div>
						<!-- // flor -->
						<div class="flol txt">
							<h3>手軽にレンタルでサイネージ<br>デジタルサイネージ<br>レンタルサービス</h3>
							<p>店頭や店内、レジの前など、訴求内容に適した場所にモニターやタブレットを設置して映像コンテンツを流します。映像コンテンツの制作、運用も承りますので、お気軽にご相談ください。</p>
							<div class="btn_black">
								<a href="/service/signage-rental/">デジタルサイネージについて</a>
							</div>
						</div>
						<!-- // flol -->
				</div>
				<!-- // accordion_body -->
			</div>
			<!-- // content case accordion -->
			<div class="content case accordion">
				<div class="accordion_title">
					<div class="icon">CASE</div>
					<h3>特定の人物の顔を登録したい</h3>
					<div class="accordion_icon">
						<div class="accordion_icon_inner"></div>
					</div>
				</div>
				<!-- // accordion_title -->
				<div class="accordion_body solution">
						<div class="flor fig">
							<figure><a href="/service/asc/"><img
										src="<?php echo mlib('svc_asc_service.jpg'); ?>"
										alt="ASC顔認証システム"></a></figure>
							</div>
						<!-- // flor -->
						<div class="flol txt">
							<h3>顔認証のシステムにて<br>要注意人物を登録・通知<br>ASC 顔認証システム</h3>
							<p>ASC顔認証システムとは、事前登録した人物が来店した際、アラートメールを送信する万引き対策用のシステムです。顔認証カメラにて来店者の顔データの取得を行い、取得した顔データ一覧から、特定の人物の顔の登録を行います。
							</p>
							<div class="btn_black">
								<a href="/service/asc/">ASC 顔認証システムについて</a>
							</div>
						</div>
						<!-- // flol -->
				</div>
				<!-- // accordion_body -->
			</div>
			<!-- // content case accordion -->
			<div class="content case accordion">
				<div class="accordion_title">
					<div class="icon">CASE</div>
					<h3>来店者の分析をしたい</h3>
					<div class="accordion_icon">
						<div class="accordion_icon_inner"></div>
					</div>
				</div>
				<!-- // accordion_title -->
				<div class="accordion_body solution">
						<div class="flor fig">
							<figure><a href="/service/cms/"><img
										src="<?php echo mlib('svc_cms_service.jpg'); ?>"
										alt="CMSマーケティングシステム"></a></figure>
							</div>
						<!-- // flor -->
						<div class="flol txt">
							<h3>顔認証のシステムを利用して<br>来店者分析<br>CMSマーケティングシステム</h3>
							<p>CMSとは、顔認証のシステムを利用して、来店者数、客層(年齢・性別)の分析ができるマーケティングシステムです。2年間データを保有するので、昨年度との比較が簡単にできます。</p>
							<div class="btn_black">
								<a href="/service/cms/">CMS マーケティングシステムについて</a>
							</div>
						</div>
						<!-- // flol -->
				</div>
				<!-- // accordion_body -->
			</div>
			<!-- // content case accordion -->
			<div class="content case accordion">
				<div class="accordion_title">
					<div class="icon">CASE</div>
					<h3>スタッフの出退勤も荷物も検温もまとめてチェック</h3>
					<div class="accordion_icon">
						<div class="accordion_icon_inner"></div>
					</div>
				</div>
				<!-- // accordion_title -->
				<div class="accordion_body solution">
						<div class="flor fig">
							<figure><a href="/service/guard/"><img
										src="<?php echo mlib('svc_guard_service.jpg'); ?>"
										alt="通用口ガードマン"></a></figure>
							</div>
						<!-- // flor -->
						<div class="flol txt">
							<h3>出入口は、これで安心<br>通用口ガードマン</h3>
							<p>スタッフの出退勤時の時刻及び、顔の画像、また持ち物検査の写真をカメラで自動で記録できます。また、検温機能も有しております為、スタッフの発熱時に警備員へ通知する事も可能です。
							</p>
							<div class="btn_black">
								<a href="/service/guard/">通用口ガードマンについて</a>
							</div>
						</div>
						<!-- // flol -->
				</div>
				<!-- // accordion_body -->
			</div>
			<!-- // content case accordion -->
        </div></div>
        <!-- // container -->

    </div>
    <!-- // section_case -->

    <div id="list" class="section section_index">
        <div class="container"><div class="delay">
            <div class="content wrap_sm">
                <div class="grid grid_2">
					<div class="grid_item linkarea">
						<figure><img
								src="<?php echo mlib('svc_security_main.jpg'); ?>"
								alt="防犯カメラ・防犯コンサルティング"></figure>
							<h3><span class="underline"><a href="/service/security_camera/">防犯カメラ・<br
										class="sp">防犯コンサルティング</a></span></h3>
					</div>
					<!-- // grid_item -->
					<div class="grid_item linkarea">
						<figure><img src="<?php echo mlib('svc_dfr_main.jpg'); ?>"
								alt="ネットワークカメラ録画DF-R"></figure>
							<h3><span class="underline"><a href="/service/df-r/">ネットワークカメラ録画 <br
										class="sp">DF-R</a></span></h3>
					</div>
					<!-- // grid_item -->
					<div class="grid_item linkarea">
						<figure><img
								src="<?php echo mlib('svc_livenet_main.jpg'); ?>"
								alt="映像遠隔観覧システムLIVE NET"></figure>
							<h3><span class="underline"><a href="/service/livenet/">映像遠隔観覧システム <br class="sp">LIVE
									NET</a></span></h3>
					</div>
					<!-- // grid_item -->
					<div class="grid_item linkarea">
						<figure><img src="<?php echo mlib('svc_dfj_main.jpg'); ?>"
								alt="映像データ連動システムDF-J"></figure>
							<h3><span class="underline"><a href="/service/df-j/">映像データ連動システム <br
										class="sp">DF-J</a></span></h3>
					</div>
					<!-- // grid_item -->
					<div class="grid_item linkarea">
						<figure><img src="<?php echo mlib('svc_dfs_main.jpg'); ?>"
								alt="デジタルサイネージDF-Signage"></figure>
							<h3><span class="underline"><a href="/service/signage-rental/">デジタルサイネージ <br
										class="sp">レンタルサービス</a></span></h3>
					</div>
					<!-- // grid_item -->
					<div class="grid_item linkarea">
						<figure><img
								src="<?php echo mlib('svc_asc_service.jpg'); ?>"
								alt="ASC顔認証システム"></figure>
							<h3><span class="underline"><a href="/service/asc/">ASC <br
										class="sp">顔認証システム</a></span></h3>
					</div>
					<!-- // grid_item -->
					<div class="grid_item linkarea">
						<figure><img
								src="<?php echo mlib('svc_cms_service.jpg'); ?>"
								alt="CMSマーケティングシステム"></figure>
							<h3><span class="underline"><a href="/service/cms/">CMS <br
										class="sp">マーケティングシステム</a></span></h3>
					</div>
					<!-- // grid_item -->
					<div class="grid_item linkarea">
						<figure><img
								src="<?php echo mlib('svc_guard_service.jpg'); ?>"
								alt="通用口ガードマン"></figure>
							<h3><span class="underline"><a href="/service/guard/">通用口ガードマン</a></span></h3>
					</div>
					<!-- // grid_item -->
                </div>
                <!-- // grid / grid_2 -->

                <div class="bnr hover fitimg">
					<figure><a href="/camera-rental/" target="_blank"><img
						src="<?php echo mlib('bnr_camera-rental.jpg'); ?>"
						alt="1ヶ月 9,000円〜 防犯カメラレンタル"></a></figure>
                </div>
            </div>
            <!-- // content -->

        </div></div>
        <!-- // container -->

    </div>
    <!-- // section_index -->

    <?php
} elseif (strcmp($parent_slug, "service") === 0) {
    // サービス個別ページ
    if (is_page('service/security_camera')) {
        $pagetitle = get_the_title();
        ?>
			<div class="pagetitle">
				<div class="pagetitle_content">
					<h1 class="title"><?php echo $pagetitle; ?></h1>
				</div>
				<!-- // pagetitle_content -->
			</div>
			<!-- // pagetitle -->

			<div id="section_security" class="section section_security section_noborder">
				<div class="section_inner section_inner2"><div class="delay">
					<div class="wrap_sm">
						<p class="mt0">サードアイズはお客様のニーズに合わせ、多様なメーカーの製品知識を生かし、最も必要なセキュリティシステムをご提案いたします。業態ごとに実績を持ったスタッフが企業の課題を分析し、防犯用途だけでなく、店舗運営にも活用できる防犯カメラシステムのご提案もさせていただきます。</p>
					</div>
					<!-- // content -->
				</div>
				</div>
			</div>
			<!-- // section_security -->


			<div id="strengths" class="section section_security_3 section_noborder">
			<div class="section_inner"><div class="delay">
				<h2 class="section_title_center">3分でわかる！<br>サードアイズの3つの強み</h2>

				<div class="strength_item">
					<span class="step_badge sp"><span class="step_label">Strong</span><span class="step_num">01</span></span>
					<h3 class="sp">防犯カメラ販売会社だからできるメーカー以上の強み。確かな機器選定の目</h3>
						
					<figure class="strength_img">
						<img src="<?php echo mlib('top_strong-01.jpg'); ?>" alt="防犯カメラの機器選定" />
					</figure>
					<div class="strength_body">
						<span class="step_badge pc_tb"><span class="step_label">Strong</span><span class="step_num">01</span></span>
						<h3 class="pc_tb">防犯カメラ販売会社だからできるメーカー以上の強み。確かな機器選定の目</h3>
						<p>国内の防犯カメラ・防犯機器メーカーはもちろんのこと、海外メーカーも含めて約120社以上とお取り扱いがございます。様々なメーカーと交渉を重ね、信頼性とコストパフォーマンスに優れた防犯機器を選定し、ご提案いたします。自社でのOEM製品も有しておりますので、性能や価格など、お客様のお困りごとに対し最適なソリューションをご提案させていただいております。その内容は防犯のみに留まりません。なんでもご相談ください。</p>
						<div class="btn_blue"><a href="/product/">防犯カメラ製品情報</a></div>
					</div>
				</div>
				<!-- // strength_item 01 -->

				<div class="strength_item">
					<span class="step_badge sp"><span class="step_label">Strong</span><span class="step_num">02</span></span>
					<h3 class="sp">全国一律金額の施工を実現する、独自の工事ネットワーク</h3>
						
					<figure class="strength_img">
						<img src="<?php echo mlib('top_strong-02.jpg'); ?>" alt="全国の工事ネットワーク" />
					</figure>
					<div class="strength_body">
						<span class="step_badge pc_tb"><span class="step_label">Strong</span><span class="step_num">02</span></span>
						<h3 class="pc_tb">全国一律金額の施工を実現する、独自の工事ネットワーク</h3>
						<p>積極的に全国展開するチェーンストア様のご要望にお応えするため、各地で実績のある施工会社とネットワークを結び、場所によらない均質・同料金の内容にて施工・納品いたします。</p>
						<p>既存の機器を利用した工事のみのご依頼ももちろん承ります。防犯カメラ工事だけでなく、LAN配線や音響、電話工事などにおいてもお引き合いをいただいております。</p>
						<div class="btn_blue"><a href="/area/">対応エリアについて</a></div>
					</div>
				</div>
				<!-- // strength_item 02 -->

				<div class="strength_item">
					<span class="step_badge sp"><span class="step_label">Strong</span><span class="step_num">03</span></span>
					<h3 class="sp">素早い対応・丁寧なアフターフォロー</h3>
						
					<figure class="strength_img">
						<img src="<?php echo mlib('top_strong-03.jpg'); ?>" alt="アフターフォロー" />
					</figure>
					<div class="strength_body">
						<span class="step_badge pc_tb"><span class="step_label">Strong</span><span class="step_num">03</span></span>
						<h3 class="pc_tb">素早い対応・丁寧なアフターフォロー</h3>
						<p>弊社はスピードを重視します。ご連絡いただいてからの速やかな対応を心掛けてまいります。また、ご導入いただいた防犯機器を末長くお使いいただけるよう、操作方法から導入支援まで二人三脚でサポートさせていただきます。</p>
						<p>他の業者様にてご導入された製品も弊社にてアフターケアさせていただいているケースも多くございます。お客様の喜んだ顔を見るために、サードアイズはお客様第一主義を忘れません。</p>
						<div class="btn_blue"><a href="/support/">サポートについて</a></div>
					</div>
				</div>
				<!-- // strength_item 03 -->

			</div></div>
		</div>
		<!-- // section_security_3 -->

		<div id="cta" class="section section_noborder">
			<div class="section_inner"><div class="delay">
				<div class="tel_cta_box wrap_md mb80">
					<p class="tel_cta_label">お電話でのお問い合わせはこちら</p>
					<a href="tel:0353154013" class="tel_cta_number">03-5315-4013</a>
					<p class="tel_cta_hours">受付時間：月〜金曜日（祝祭日含む）<br class="sp">9:00〜18:00</p>
				</div>
			</div></div>
		</div>
		<!-- // section_tel_cta -->

		<?php
    } elseif (is_page('service/df-r')) {
        ?>
				<div class="pagetitle">
					<div class="pagetitle_content">
						<div class="wrap_sm">
							<p class="type">店舗オーナー・管理者向けの低価格サービス</p>
							<h1 class="title">映像と音声を40日間保存<br>ネットワークカメラ録画</h1>
							<p class="subtitle"><span class="inner">DF-R for ASP　月額5,400円〜</span></p>
							<p class="read">店舗内の様子を映像と音声で40日間保存！いつでも過去の映像と音声を検索してチェック！<br>もちろんリアルタイムでの閲覧も可能。他にも便利な機能が揃っています。</p>
						</div>
						<img class="pagetitle_illust" src="<?php echo get_template_directory_uri(); ?>/common/images/ill_camera_right.png" alt="" />
					</div>
					<!-- // pagetitle_content -->
				</div>

				<div class="localnav_link">
					<ul>
						<li><a href="#why">なぜ40日間なのか？</a></li>
						<li><a href="#function">DF-Rの主な機能</a></li>
						<li><a href="#section_price">ご利用料金</a></li>
					</ul>
				</div>
				<!-- // localnav_link -->

				<div id="section_dfr" class="section section_dfr">
					<div class="container"><div class="delay">

						<div class="headline txtbg_photo" style="background-image: url(<?php echo mlib('svc_dfr_txtbg-pos.png'); ?>);">
							<div class="headline_icon"><?php include get_template_directory() . '/common/images/icon/shop.svg'; ?></div>
							<h2>お店の防犯・トラブル対策は<br>万全ですか？</h2>
						</div>
						<!-- // headline -->

						<div class="content wrap_sm">
							<ul class="checklist checklist_2col">
								<li>万引きが減らない</li>
								<li>店内でのトラブルが多い</li>
								<li>スタッフの対応と動き方の改善</li>
								<li>お客の流れを改善したい</li>
								<li>レジ打ちミスが減らない</li>
								<li>不明ロスが多い</li>
							</ul>
						</div>
						<!-- // content -->

						<div class="box_gray wrap_md">
							<h3>店舗でよくあるトラブルを解決する。<br>DF-Rの40日間の録画</h3>
							<p>過去の映像・音声データを検索してチェックできるDF-Rの機能は、店舗内で発生するあらゆるトラブルの原因を見つけることを可能にするだけではなく、接客の改善などスタッフの成長を把握することも可能となります。</p>
						</div>
						<!-- // notes -->

					</div></div>
				</div>
				<!-- // section_dfr -->


				<div id="why" class="section section_dfr_40days">
					<div class="container"><div class="delay">
						<div class="headline">
							<div class="headline_icon"><img src="<?php echo get_template_directory_uri(); ?>/common/images/icon/fortydays.png" alt="icon"/></div>
							<h2>なぜ40日間なのか？</h2>
						</div>
						<!-- // headline -->

						<div class="content">
							<div class="fig">
								<img src="<?php echo mlib('svc_dfr_40days-chart.jpg'); ?>" alt="なぜ40日間なのか？"/>
							</div>
							<!-- // fig -->

							<div class="column wrap_sm">
								<p>数字の不一致など、不正の可能性が発覚するタイミングである売上管理や、スタッフの教育訓練の効果測定、経営会議などは１ヶ月（30日）ごとに行われます。</p>
								<p>直近の締め日で発覚した問題の原因究明や、スタッフの成長具合を測るためには、経営の周期である1ヶ月（30日）とすこし余裕をもった40日がちょうどよいのです。</p>
								<p>最適かつ必要最低限の期間を設定することで、１日120円<sup>※</sup>からという低価格でありながら高機能なサービスを提供することができるのです。</p>
								<p class="caution">※カメラ2台目以降でのご契約の場合。（月額3,600円 / 30日 = 120円）</p>
							</div>
							<!-- // column -->
						</div>
						<!-- // content -->

					</div></div>
					<!-- // container -->

				</div>
				<!-- // section_dfr_40days -->


				<div id="function" class="section section_dfr_function">
					<div class="container bg_white"><div class="delay">
						<div class="headline">
							<h2>DF-Rの主な機能</h2>
						</div>
						<!-- // headline -->

						<div class="content wrap_md">
							<div class="grid grid_2">
								<div class="grid_item griditem">
									<div class="fitimg">
										<img src="<?php echo mlib('svc_dfr_function-01.jpg'); ?>" alt="録画再生、検索機能" />
									</div>
									<div class="caption">
										<h4>録画再生、検索機能</h4>
										<ul>
											<li>・条件設定が可能な検索機能</li>
											<li>・分かりやすい検索結果表示</li>
											<li>・映像と一緒に音声も再生可能</li>
										</ul>
									</div>
									<!-- // caption -->
								</div>
								<!-- // grid_item -->

								<div class="grid_item griditem">
									<div class="fitimg">
										<img src="<?php echo mlib('svc_dfr_function-02.jpg'); ?>" alt="ライブ映像" />
									</div>
									<div class="caption">
										<h4>ライブ映像</h4>
										<ul>
											<li>・アングルの変更やズームも簡単</li>
											<li>・サムネイル画像から見たいカメラを選択</li>
											<li>・商品のバーコードラベルまで鮮明にズーム可能</li>
										</ul>
									</div>
									<!-- // caption -->
								</div>
								<!-- // grid_item -->

								<div class="grid_item griditem">
									<div class="fitimg">
										<img src="<?php echo mlib('svc_dfr_function-03.jpg'); ?>" alt="スマートフォン、タブレット対応" />
									</div>
									<div class="caption">
										<h4>スマートフォン、タブレット対応</h4>
										<ul>
											<li>・アンドロイド、iOSなどのモバイルアプリも対応</li>
										</ul>
									</div>
									<!-- // caption -->
								</div>
								<!-- // grid_item -->

								<div class="grid_item griditem">
									<div class="fitimg">
										<img src="<?php echo mlib('svc_dfr_function-04.jpg'); ?>" alt="ネットワーク対応" />
									</div>
									<div class="caption">
										<h4>ネットワーク対応</h4>
										<ul>
											<li>・複数拠点からの遠隔操作も対応</li>
										</ul>
									</div>
									<!-- // caption -->
								</div>
								<!-- // grid_item -->

							</div>
							<!-- // grid / grid_2 -->
						</div>
						<!-- // content -->
					
					</div></div>
					<!-- // container -->

					<div class="container bg_white"><div class="delay">
						<div class="headline">
							<h3>既にネットワークカメラを導入されている場合でも<br>ご利用いただけます。</h3>
						</div>
						<!-- // headline -->
						 <div class="content wrap_md">
							<p>店舗側で必要なものは、対応ネットワークカメラを設置することと、インターネット回線の敷設が必要になります。インターネット回線は、光回線(上下100Mbps、帯域制限なし)が必須環境となっております。<br />
							インターネット回線の敷設、対応ネットワークカメラ設置後、当社クラウドサーバーへ登録を行います。<br />
							クラウドサーバーへの登録後、IDとパスワードを発行することで、ご利用準備が完了となります。</p>
						 </div>
					</div></div>
					<!-- // container -->
					<p class="caption align_center mb80">※カメラの種類によりご対応の可否がございますので、ご了承ください。</p>

				</div>
				<!-- // section_dfr_function -->


				<div id="section_price" class="section section_dfr_price bg_white">
					<div class="container"><div class="delay">
						<div class="headline">
							<div class="headline_icon"><?php include get_template_directory() . '/common/images/icon/yen.svg'; ?></div>
							<h2>ご利用料金</h2>
						</div>
						<!-- // headline -->

						<div class="content">
							<table width="100%" border="0">
								<tbody>
									<tr>
										<th rowspan="2">40日録画</th>
											<td>1カメラ</td>
											<td class="right">5,400円/月</td>
										</tr>
										<tr>
											<td>2カメラ以降〜</td>
											<td class="right">3,600円/月</td>
										</tr>
										<tr>
											<th rowspan="4">7日録画</th>
											<td>1カメラ</td>
											<td class="right">3,600円/月</td>
										</tr>
										<tr>
											<td>2カメラ以降〜</td>
											<td class="right">2,400円/月</td>
										</tr>
								</tbody>
							</table>
							<p class="align_center mt40">録画日数ご相談ください。40日以上の録画、40日以下の録画も可能です。</p>
							<p class="btn_pdf mt40 mb40"><a href="<?php echo mlib('svc_dfr_pamphlet-202506.pdf'); ?>" target="_blank">資料ダウンロード</a></p>
						</div>
					</div></div>
					<!-- // container -->
				</div>
				<!-- // section_dfr_price -->

		<?php
    } elseif (is_page('service/livenet')) {
        ?>
			<div class="pagetitle">
				<div class="pagetitle_content">
					<p class="type">日本全国全ての拠点がつながる</p>
					<h1 class="title">遠隔映像配信システム<br>LIVE NET</h1>
					<p class="read">ライブネットとは、店舗力の向上を目的とする映像配信システムです。
						<br>ライブ映像を取り入れることにより、現場をリアルタイムで確認し、
						<br class="pc_tb">数値だけでは見えてこない問題点を把握してより素早く精度の高い意思決定をもたらします。</p>
					<img class="pagetitle_illust" src="<?php echo get_template_directory_uri(); ?>/common/images/ill_camera_right.png" alt="" />
				</div>
				<!-- // pagetitle_content -->
				 
			</div>
			<!-- // pagetitle -->

			<div id="section_livenet" class="section section_livenet">
				<div class="container"><div class="delay">

					<div class="headline">
						<h2 class="headline_title">LIVE NETの主な機能</h2>
					</div>
					<!-- // headline -->

					<div class="content wrap_md">
						<p class="align_center">※機能の組み合わせは自由に選ぶ事ができます</p>
						
						<div class="localnav_btns mt40">
							<ul>
								<li><a href="#mobile">モバイル対応</a></li>
								<li><a href="#learning">WEB会議・Eラーニング</a></li>
								<li><a href="#dfl">ロス管理（DF-L）</a></li>
								<li><a href="#data">売上げデータ連携</a></li>
								<li><a href="#movement">動体認証</a></li>
								<li><a href="#static">静止画保存</a></li>
							</ul>
						</div>
						<!-- // localnav_btns -->

					</div>
					<!-- // content -->

				</div></div>
				<!-- // container -->

			</div>
			<!-- // section_livenet -->


			<div id="mobile" class="section section_livenet_mobile bg_gray">
				<div class="container"><div class="delay">

					<div class="headline">
						<div class="headline_icon"><?php include get_template_directory() . '/common/images/icon/mobile.svg'; ?></div>
						<h2 class="headline_title">モバイル対応</h2>
					</div>
					<!-- // headline -->

					<div class="content wrap_md">
						<div class="fig">
							<img src="<?php echo mlib('svc_livenet_fig-01.jpg'); ?>" alt="モバイル対応"/>
						</div>
						<!-- // fig -->

						<div class="wrap_sm mt40">
							<p>iOS（iPhone、iPad）、Andoridのモバイル端末にて店舗の映像、売上データの閲覧が行えますので、移動中、外出先でも店舗の状態を気軽にモニタリングが可能です。<br />
								録画機能、データ連動等の多彩なオプションとの組み合わせが可能です。</p>
							<p>モバイルでの閲覧だけではなく、iPhone、Android端末から、映像をライブ配信、録音も可能です。天井設置型など据え置きのカメラでは行き届かない細部の映像や、活気ある売場の生の映像を配信できます。</p>
						</div>
						<!-- // wrap_sm -->
						
					</div>
					<!-- // content -->

				</div></div>
				<!-- // container -->

			</div>
			<!-- // section_livenet_mobile -->


			<div id="learning" class="section section_livenet_learning">
				<div class="container"><div class="delay">

					<div class="headline">
						<div class="headline_icon"><?php include get_template_directory() . '/common/images/icon/learning.svg'; ?></div>
						<h2 class="headline_title">WEB会議・Eラーニング</h2>
					</div>
					<!-- // headline -->

					<div class="content wrap_md">
						<div class="fig">
							<img src="<?php echo mlib('svc_livenet_fig-02.jpg'); ?>" alt="WEB会議・Eラーニング"/>
						</div>
						<!-- // fig -->

					</div>
					<!-- // content -->

					<div class="box_gray wrap_md">
						<p>LIVENETでは双方向のビデオ通話を行うことができますので、WEB会議・Eラーニングにもご利用いただけます。<br />
							売場の今の映像、今の経営データを閲覧しながら、遠隔地から議論を行い情報共有、移動時間と移動費の削減が行えます。</p>
					</div>
					<!-- // content -->

				</div></div>
				<!-- // container -->

			</div>
			<!-- // section_livenet_learning -->


			<div id="dfl" class="section section_livenet_management bg_gray">
				<div class="container"><div class="delay">
					<div class="headline">
						<div class="headline_icon"><?php include get_template_directory() . '/common/images/icon/management.svg'; ?></div>
						<h2>ロス管理</h2>
						<p>ロスの見える化プロジェクト DF-L</p>
					</div>
					<!-- // headline -->

					<div class="content wrap_md">
						<div class="fig">
							<img src="<?php echo mlib('svc_livenet_fig-03.jpg'); ?>" alt="ロス管理"/>
						</div>
						<!-- // fig -->

					</div>
					<!-- // content -->

					<div class="content wrap_sm">
						<p>値引き、廃棄ロスの実績データを閲覧できるシステムで、お総菜などの商材をいつ値引きしたかを時系列に分析することができます。値引きを何回行ったかPOSデータのみでは把握できませんが、サードアイズでは独自の方法を用いてロス管理を行うことができます。また、映像と同時に閲覧することで、リアルタイムで値引き戦略を行うことができます。</p>
					</div>
					<!-- // content -->
					<div class="content wrap_md">
						<div class="grid grid_3">
							<div class="grid_item linkarea">
								<div class="fitimg">
									<img src="<?php echo mlib('svc_dfl_analysis-01.jpg'); ?>" alt="動画分析" />
								</div>
								<h3><span class="underline">動画分析</span></h3>
								<p>何時にどの商品をいくら値引きしたか？<br class="pc">再値引きはどのように行われているか？<br class="pc">お客様の反応などを動画を使って分析。</p>
							</div>
							<!-- // grid_item -->

							<div class="grid_item linkarea">
								<div class="fitimg">
									<img src="<?php echo mlib('svc_dfl_analysis-02.jpg'); ?>" alt="リアルタイムでの分析" />
								</div>
								<h3><span class="underline">リアルタイムでの分析</span></h3>
								<p>惣菜の生産・値引き実績などをタイムリーに把握。リアルタイム時系列での分析や、日別、週別、月別などの表示も可能です。</p>
							</div>
							<!-- // grid_item -->

							<div class="grid_item linkarea">
								<div class="fitimg">
									<img src="<?php echo mlib('svc_dfl_analysis-03.jpg'); ?>" alt="見える化" />
								</div>
								<h3><span class="underline">見える化</span></h3>
								<p>データと映像でロスの原因を「見える化」し、素早い意思決定を可能にします。<br />継続的なロス対策を行う事により、効果が発揮できます。</p>
							</div>
							<!-- // grid_item -->

						</div>
						<!-- // grid / grid_3 -->

					</div>
					<!-- // content -->

				</div></div>
				<!-- // container -->

			</div>
			<!-- // section_livenet_management -->


			<div id="data" class="section section_livenet_data bg_graytile">
				<div class="container"><div class="delay">
					<div class="headline">
						<div class="headline_icon"><?php include get_template_directory() . '/common/images/icon/data.svg'; ?></div>
						<h2 class="headline_title">売上げデータ連携</h2>
					</div>
					<!-- // headline -->

					<div class="content wrap_md">
						<div class="txtbg_photo" style="background-image: url(<?php echo mlib('svc_livenet_txtbg-data.png'); ?>);">
							<div class="headline">
								<h3 class="headline_title">店舗力向上</h3>
							</div>
							<ul class="circle_list">
								<li>素早い<br class="sp">意思決定</li>
								<li>移動経費<br class="sp">削減</li>
								<li>売り場の<br>ノウハウ<br class="sp">共有</li>
							</ul>
						</div>
						<!-- // txtbg_photo -->
					</div>
					<!-- // content -->

					<div class="content wrap_sm">
						<p>リアルタイムに売上データを閲覧しながら店舗の客の入店・商品の陳列・POP・接客状況等を閲覧することによって、素早い経営判断ができます。これまでの数値のデータのみでは見れない生の映像を見る事により、データだけでは見えない問題・現場の状況を見て分析できます。また他店舗の映像とデータを比較する事により相対的に店舗の分析を行ったり、ノウハウの共有を行えます。</p>
					</div>
					<!-- // content -->

				</div></div>
				<!-- // container -->

			</div>
			<!-- // section_livenet_data -->


			<div id="movement" class="section section_livenet_movement bg_gray">
				<div class="container"><div class="delay">
					<div class="headline">
						<div class="headline_icon"><?php include get_template_directory() . '/common/images/icon/sensor.svg'; ?></div>
						<h2>動体認証</h2>
					</div>
					<!-- // headline -->

					<div class="content wrap_md">
						<div class="txtbg_photo" style="background-image: url(<?php echo mlib('svc_livenet_txtbg-sensor.png'); ?>);">
							<ul class="checklist checklist_2col">
								<li>危険物管理</li>
								<li>不法侵入</li>
								<li>機密情報漏洩</li>
								<li>金庫</li>
								<li>物品の盗難</li>
								<li>倉庫内管理</li>
							</ul>
							<!-- // list -->
						</div>
						<!-- // txtbg_photo -->

					</div>
					<!-- // content -->

					<div class="content wrap_sm">
						<p>カメラにセンサーを取り付けて、反応した際に動画、静止画、音声を記録することができます。</p>
					</div>
					<!-- // content / wrap_sm -->

				</div></div>
				<!-- // container -->

			</div>
			<!-- // section_livenet_movement -->


			<div id="static" class="section section_livenet_static">
				<div class="container"><div class="delay">
					<div class="headline">
						<div class="headline_icon"><?php include get_template_directory() . '/common/images/icon/shutter.svg'; ?></div>
						<h2 class="headline_title">静止画保存</h2>
						<div class="box_gray wrap_md">
							<p>静止画を様々な角度から指定の時間に保存できます。商品の陳列状況やPOPの状況を静止画保存することで過去と画像と比較ができ、季節陳列の分析や売場の変化を比較することができます。<br class="pc">静止画を時系列に並べると、商品の陳列管理などにもご利用いただけます。</p>
						</div>
						<!-- // column -->
						<h3 class="headline_sub">季節に合わせた展開を<br class="sp">確認することができます。</h3>

					</div>
					<!-- // headline -->

					</div>
					<!-- // content / wrap_md -->

					<div class="content wrap_md mt40">
						<div class="grid grid_3 sp_grid_2">
							<div class="grid_item">
								<div class="fitimg">
									<img src="<?php echo mlib('svc_livenet_static-01.jpg'); ?>" alt="3月" />
								</div>
							</div>
							<!-- // grid_item -->

							<div class="grid_item">
								<div class="fitimg">
									<img src="<?php echo mlib('svc_livenet_static-02.jpg'); ?>" alt="5月" />
								</div>
							</div>
							<!-- // grid_item -->

							<div class="grid_item">
								<div class="fitimg">
									<img src="<?php echo mlib('svc_livenet_static-03.jpg'); ?>" alt="8月" />
								</div>
							</div>
							<!-- // grid_item -->

							<div class="grid_item">
								<div class="fitimg">
									<img src="<?php echo mlib('svc_livenet_static-04.jpg'); ?>" alt="9月" />
								</div>
							</div>
							<!-- // grid_item -->

							<div class="grid_item">
								<div class="fitimg">
									<img src="<?php echo mlib('svc_livenet_static-05.jpg'); ?>" alt="12月" />
								</div>
							</div>
							<!-- // grid_item -->

							<div class="grid_item">
								<div class="fitimg">
									<img src="<?php echo mlib('svc_livenet_static-06.jpg'); ?>" alt="年末" />
								</div>
							</div>
							<!-- // grid_item -->

						</div>
						<!-- // grid / grid_3 -->

					</div>
					<!-- // content / wrap_md -->

				</div></div>
				<!-- // container -->

			</div>
			<!-- // section_livenet_static -->


			<div id="video" class="section section_livenet_static bg_gray">
				<div class="section_inner"><div class="delay">
					<div class="headline">
						<h2>紹介動画</h2>
					</div>
					<!-- // headline -->

					<div class="content wrap_md">
						<div class="fitimg youtube">
							<iframe src="https://www.youtube.com/embed/kADhjY2JmmM" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
						</div>
						<div class="btns mt40">
							<div class="btn_youtube"><a href="https://youtu.be/kADhjY2JmmM" target="_blank">YouTubeで視聴する</a></div>
							<div class="btn_pdf"><a href="<?php echo mlib('svc_livenet-doc-202502.pdf'); ?>" target="_blank">資料ダウンロード</a></div>
						</div>
						<!-- // btns -->

					</div>
					<!-- // content -->

				</div></div>
				<!-- // container -->

			</div>
			<!-- // section_livenet_static -->

		<?php
    } elseif (is_page('service/df-j')) {
        ?>
			<div class="pagetitle">
				<div class="pagetitle_content">
					<p class="type">月々9,800円の内部不正管理</p>
					<h1 class="title">映像検索システム<br>ジャーナルリンク</h1>
					<p class="subtitle"><span class="inner">DF-J for ASP　月額9,800円<br class="sp">（初期費用30,000円）</span></p>
					<p class="read">サーバー買取型：※応相談
						<br>POSレジの取引履歴とカメラ映像を連動、検索できる！</p>
					<img class="pagetitle_illust" src="<?php echo get_template_directory_uri(); ?>/common/images/ill_camera_right.png" alt="" />
				</div>
				<!-- // pagetitle_content -->
			</div>
			<div class="localnav_link">
				<ul>
					<li><a href="#about">ジャーナルリンクとは？</a></li>
					<li><a href="#fraud">内部不正対策</a></li>
					<li><a href="#function">DF-Jの主な機能</a></li>
					<li><a href="#section_price">ご利用料金</a></li>
				</ul>
			</div>
			<!-- // localnav_link -->

			<div id="about" class="section section_dfj_about">
				<div class="container"><div class="delay">

					<div class="headline">
						<div class="headline_icon"><?php include get_template_directory() . '/common/images/icon/lightbulb.svg'; ?></div>
						<h2 class="headline_title">ジャーナルリンク<br class="sp">（DF-J）とは？</h2>
						<p class="headline_sub">POSレジの取引履歴を元にカメラ映像を検索、<br>閲覧できる映像検索システムです。</p>
					</div>
					<!-- // headline -->

					<div class="content wrap_md">
						<div class="grid grid_3">
							<div class="grid_item linkarea">
								<div class="fitimg">
									<img src="<?php echo mlib('svc_dfj_about-01.jpg'); ?>" alt="顧客トラブルを解決" />
								</div>
								<h3><span class="underline">顧客トラブルを解決</span></h3>
								<p>レシート番号検索でいつ対応したのかすぐに発見できます。<br class="pc">メガピクセル映像で手元のお札もハッキリ録画、音声録画機能で従業員の対応も確認できます。</p>
							</div>
							<!-- // grid_item -->

							<div class="grid_item linkarea">
								<div class="fitimg">
									<img src="<?php echo mlib('svc_dfj_about-02.jpg'); ?>" alt="従業員の教育" />
								</div>
								<h3><span class="underline">従業員の教育</span></h3>
								<p>長期の録画で指導前後の比較することで、従業員の接客態度が改善したか簡単に確認できます。<br class="pc">全カメラ一括管理で他店舗との接客比較もできます。</p>
							</div>
							<!-- // grid_item -->

							<div class="grid_item linkarea">
								<div class="fitimg">
									<img src="<?php echo mlib('svc_dfj_about-03.jpg'); ?>" alt="内部不正の抑止" />
								</div>
								<h3><span class="underline">内部不正の抑止</span></h3>
								<p>取消・万券キーワード検索で内部不正が起きやすい操作をリストアップ、特定従業員の会計もレジ担当者別検索も可能。<br class="pc">遠隔閲覧で問題があった店舗も本部で確認できます。</p>
							</div>
							<!-- // grid_item -->

						</div>
						<!-- // grid / grid_3 -->

					</div>
					<!-- // content -->

					<div class="content">
						<div class="fig">
							<img src="<?php echo mlib('svc_dfj_about-fig.jpg'); ?>" alt="取引時の動画を表示　レシートの内容を表示　期間・レシート番号・キーワードで動画を検索"/>
						</div>
						<!-- // fig -->

						<p class="caption align_center">※システム構成などは自由にカスタマイズすることが可能です。</p>
					
					</div>
					<!-- // content -->

				</div></div>
				<!-- // container -->
				 
			</div>
			<!-- // section_dfj_about -->

			<div id="fraud" class="section section_dfj_fraud bg_gray">
				<div class="container"><div class="delay">

					<div class="headline">
						<h2 class="headline_title">内部不正対策</h2>
						<p class="headline_sub">不明ロスの62%は<br class="sp">内部不正から起こっています。</p>
					</div>
					<!-- // headline -->

					<div class="content wrap_sm">
						<p>不明ロスのうち62%は内部不正によるものとデータが示しています。<br />
							このほとんどは、未然に防ぐことが可能であるとみられており、なおも不明となっているのは対策が不完全なためと考えられます。<br />
							下記のデータからもわかるように、不正のほとんどはレジ周りで発生しています。</p>
					</div>
					<!-- // content -->

					<div class="content wrap_md">
						<div class="grid grid_2">
							<div class="grid_item griditem">
								<div class="fitimg borderimg">
									<img src="<?php echo mlib('svc_dfj_fraud-chart-01.jpg'); ?>" alt="業者別不明ロス率（％）"/>
								</div>
							</div>
							<!-- // grid_item -->

							<div class="grid_item griditem">
								<div class="fitimg borderimg">
									<img src="<?php echo mlib('svc_dfj_fraud-chart-02.jpg'); ?>" alt="不明ロスの内訳"/>
								</div>
							</div>
							<!-- // grid_item -->

							<div class="grid_item griditem">
								<div class="fitimg borderimg">
									<img src="<?php echo mlib('svc_dfj_fraud-chart-03.jpg'); ?>" alt="不正時間の発生場所（％）"/>
								</div>
							</div>
							<!-- // grid_item -->

							<div class="grid_item griditem">
								<div class="fitimg borderimg">
									<img src="<?php echo mlib('svc_dfj_fraud-chart-04.jpg'); ?>" alt=""/>
								</div>
							</div>
							<!-- // grid_item -->

						</div>
						<!-- // grid / grid_2 -->

					</div>
					<!-- // content -->

				</div></div>
				<!-- // container -->
					
			</div>
			<!-- // section_dfj_fraud -->

			<div id="function" class="section section_dfj_function">
				<div class="container"><div class="delay">

					<div class="headline">
						<h2 class="headline_title">DF-Jの主な機能</h2>
					</div>
					<!-- // headline -->

					<div class="content">
						<div class="grid grid_2 wrap_md">
							<div class="grid_item griditem">
								<div class="fitimg">
									<img src="<?php echo mlib('svc_dfj_function-01.jpg'); ?>" alt="Photo" />
								</div>
								<div class="caption">
									<h4>画面表示</h4>
									<ul>
										<li>・サムネイル画像</li>
										<li>・5分ごとの映像一覧</li>
										<li>・ジャーナルデータ</li>
									</ul>
								</div>
								<!-- // caption -->
							</div>
							<!-- // grid_item -->

							<div class="grid_item griditem">
								<div class="fitimg">
									<img src="<?php echo mlib('svc_dfj_function-02.jpg'); ?>" alt="検索機能" />
								</div>
								<div class="caption">
									<h4>検索機能</h4>
									<ul>
										<li>・時間、日付、レジ担当者検索</li>
										<li>・レシート番号検索</li>
										<li>・キーワード（商品名、操作）検索</li>
									</ul>
								</div>
								<!-- // caption -->
							</div>
							<!-- // grid_item -->

							<div class="grid_item griditem">
								<div class="fitimg">
									<img src="<?php echo mlib('svc_dfj_function-03.jpg'); ?>" alt="遠隔操作" />
								</div>
								<div class="caption">
									<h4>遠隔操作</h4>
									<ul>
										<li>・ライブ映像</li>
										<li>・店舗選択</li>
									</ul>
								</div>
								<!-- // caption -->
							</div>
							<!-- // grid_item -->

							<div class="grid_item griditem">
								<div class="fitimg">
									<img src="<?php echo mlib('svc_dfj_function-04.jpg'); ?>" alt="録画機能" />
								</div>
								<div class="caption">
									<h4>録画機能</h4>
									<ul>
										<li>・カメラ画像</li>
										<li>・音声</li>
									</ul>
								</div>
								<!-- // caption -->
							</div>
							<!-- // grid_item -->

						</div>
						<!-- // grid / grid_2 -->

					</div>
					<!-- // content -->

				</div></div>
				<!-- // container -->

			</div>
			<!-- // section_dfj_function -->

			<div id="section_price" class="section section_dfj_price bg_gray">
				<div class="container"><div class="delay">
					<div class="headline">
						<div class="headline_icon"><?php include get_template_directory() . '/common/images/icon/yen.svg'; ?></div>
						<h2 class="headline_title">ご利用料金</h2>
					</div>
					<!-- // headline -->

					<div class="content">
						<table width="100%" border="0">
							<tbody>
								<tr>
									<th>ASP型</th>
									<td>初期費用<p class="caption">※カメラ本体、設置工事費用は別途必要です</p></td>
									<td class="right">30,000円</td>
								</tr>
								<tr>
									<th>&nbsp;</th>
									<td>月額</td>
									<td class="right">9,800円/月</td>
								</tr>
								<tr>
									<th>サーバ買取型</th>
									<td>&nbsp;</td>
									<td class="right">ご相談ください</td>
								</tr>
							</tbody>
						</table>
					</div>
					<!-- // content -->

				</div></div>
				<!-- // container -->

			</div>
			<!-- // section_dfj_price -->

			<div id="video" class="section section_dfj_static">
				<div class="container"><div class="delay">
					<div class="headline">
						<h2 class="headline_title">紹介動画</h2>
					</div>
					<!-- // headline -->

					<div class="content wrap_md">
						<div class="fitimg youtube">
							<iframe src="https://www.youtube.com/embed/H6rv-GYd9TU" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
						</div>
						<div class="btns mt40">
							<p class="btn_youtube">
								<a href="https://www.youtube.com/watch?v=H6rv-GYd9TU" target="_blank">YouTubeで視聴する</a>
							</p>
							<p class="btn_pdf">
								<a href="<?php echo mlib('svc_jfs-doc-2020.pdf'); ?>" target="_blank">資料ダウンロード</a>
							</p>
						</div>
					</div>
					<!-- // content -->

				</div></div>
				<!-- // container -->

			</div>
			<!-- // section_dfj_static -->

		<?php
    } elseif (is_page('service/signage-rental')) {
        ?>
			<div class="pagetitle">
				<div class="pagetitle_content">
					<p class="type">手軽にレンタルでサイネージ始めませんか？</p>
					<h1 class="title">デジタルサイネージ<br>レンタルサービス</h1>
					<p class="subtitle"><span class="inner">21,800円～：台/月（税別）</span></p>
					<p class="read">店頭や店内、レジの前など訴求内容に適した場所にモニターを設置。<br>スケジュール管理した情報でお客様を逃がしません。</p>
				</div>
				<!-- // pagetitle_content -->
			</div>

			<div class="localnav_link">
					<ul>
						<li><a href="#rental">レンタルでデジタルサイネージ</a></li>
						<li><a href="#detail">レンタルサービス詳細</a></li>
						<li><a href="#function">主な機能</a></li>
						<li><a href="#section_price">ご利用料金</a></li>
					</ul>
			</div>
			<!-- // localnav_link -->

			<div id="rental" class="section section_dfs_asp">
				<div class="container"><div class="delay">

					<div class="headline">
						<div class="headline_icon"><?php include get_template_directory() . '/common/images/icon/display.svg'; ?></div>
						<h2 class="headline_title">レンタルでデジタルサイネージ</h2>
					</div>
					<!-- // headline -->

					<div class="content">
						<div class="grid grid_3">
							<div class="grid_item linkarea">
								<div class="fitimg">
									<img src="<?php echo mlib('svc_dfs_asp-01.jpg'); ?>" alt="店頭に" />
								</div>
								<h3><span class="underline">店頭に</span></h3>
								<p>遠くからでも視認性が高く、店舗への集客に効果が期待できます。</p>
							</div>
							<!-- // grid_item -->

							<div class="grid_item linkarea">
								<div class="fitimg">
									<img src="<?php echo mlib('svc_dfs_asp-02.jpg'); ?>" alt="店内に" />
							</div>
							<h3><span class="underline">店内に</span></h3>
							<p>時間帯ごとのオススメ商品の変更やイベント実施などをスケジューリングできます。</p>
							</div>
							<!-- // grid_item -->

							<div class="grid_item linkarea">
								<div class="fitimg">
									<img src="<?php echo mlib('svc_dfs_asp-03.jpg'); ?>" alt="レジ前に" />
								</div>
								<h3><span class="underline">レジ前に</span></h3>
								<p>ついで買いや、衝動買いを促します。</p>
							</div>
							<!-- // grid_item -->

						</div>
						<!-- // grid / grid_3 -->

					</div>
					<!-- // content -->

					<div class="box_gray mt30">
						<div class="wrap_sm">
							<div class="list_block">
							<h3>レンタルサービス内容</h3>
							<p>●49インチサイネージ × 1<br />
							●ネットワークSTB × 1<br />
							●LTEルータ　× 1<br />
							●サイネージ初期設定作業<br />
							●月々の通信費・事務局対応<br />（コールサポート、コンテンツ配信月1回、スケジュール登録）</p>
						</div>
							<p class="align_center mt20"><strong>これら全て含めて、<br>月々<span style="color:red;">21,800円～</span>（税別）でレンタルできます。</p>
							<p class="align_center mt10">※システム構成などは自由にカスタマイズすることが可能です。</p>
						</div>
					</div>

				</div></div>
				<!-- // container -->

			</div>
			<!-- // section_dfs_asp -->

			<div id="detail" class="section section_dfs_function bg_gray">
				<div class="container"><div class="delay">

					<div class="headline">
						<h2 class="headline_title">レンタルサービス詳細</h2>
					</div>
					<!-- // headline -->

					<div class="content wrap_md">

						<dl class="l02">
						<dt>1: レンタルだから壊れてもすべてお取り換えで対応</dt>
						<dd>（故意と判断されるもの、または天変地異によるものは範囲外とします）</dd>
						<dt>2: すべてレンタル費用に込みです</dt>
						<dd>（月々かかるネットワーク費用もレンタル代金に含まれています）</dd>
						<dt>3: WEBからのアクセスで遠隔で更新</dt>
						<dd>（番組を組んでスケジュールによる放映）</dd>
						<dt>4: 死活監視で、機器の状況も遠隔でフォロー</dt>
						<dd>（フルサポートをお求めの場合は別途ご相談ください。）</dd>
						<dt>5: コールサポート</dt>
						<dd>（操作がわからない時にフォロー）</dd>
						<dt>6: コンテンツ管理サポート</dt>
						<dd>（コンテンツ配信、スケジュール管理を代行。コンテンツ配信は月1回）</dd>
						<dt>7: 画面デザインを月3タスクまで無料。</dt>
						<dd>（画面デザインを代行します。また一部素材のフォローもご相談ください）</dd>
						<dt>8: 選べるモニターサイズ</dt>
						<dd>（49インチ以外のサイズのモニターもご案内可能です。お気軽にご相談ください。）</dd>
						</dl>

						<div style="font-size:small; margin-top:50px;">
						※初期費用について：現地でのレクチャーをご希望の場合は、交通費として18,000円（税別）必要です。<br />
						※機材の輸送費・設置費について：スタンド式サイネージでお客様にて設置の場合は月額内に含みます。天吊り・壁掛けなどの設置の場合は<br class="pc-only">別途35,000円～（税別）で承ります。別途ご相談ください。<br />
								※電気配線作業・コンセント作成等が必要な場合は別途ご相談ください。
						</div>
					</div>
					<!-- // content -->
				</div></div>
				<!-- // container -->

			</div>
			<!-- // section02 -->

			<div id="function" class="section section_dfs_function">
				<div class="container"><div class="delay">

					<div class="headline">
						<h2 class="headline_title">主な機能</h2>
					</div>
					<!-- // headline -->

					<div class="content wrap_md">
						<div class="grid grid_2">
							<div class="grid_item griditem">
								<div class="fitimg">
									<img src="<?php echo mlib('svc_dfs_function-03.jpg'); ?>" alt="映像コンテンツの管理" />
							</div>
							<div class="caption">
								<h4>映像コンテンツの管理</h4>
								<ul>
									<li>・ブラウザで簡単更新</li>
									<li>・スケジューリング機能</li>
									<li>・動画・静止画の表示</li>
								</ul>
							</div>
							<!-- // caption -->
							</div>
							<!-- // grid_item -->

							<div class="grid_item griditem">
								<div class="fitimg">
									<img src="<?php echo mlib('svc_dfs_function-04.jpg'); ?>" alt="対応モニター" />
							</div>
							<div class="caption">
								<h4>対応モニター</h4>
								<ul>
									<li>・各種モニター</li>
								</ul>
							</div>
							<!-- // caption -->
							</div>
							<!-- // grid_item -->

						</div>
						<!-- // grid / grid_2 -->

					</div>
					<!-- // content -->

				</div></div>
				<!-- // container -->

			</div>
			<!-- // section03 -->

			<!-- 20201104 YouTube -->
			<div class="section section_dfs_youtube">
				<div class="container"><div class="delay">

					<div class="headline">
						<h2 class="headline_title">紹介動画</h2>
					</div>
					<!-- // headline -->

					<div class="content wrap_md">
						<div class="grid grid_2">
							<div class="grid_item linkarea">
								<div class="fitimg youtube">
									<iframe src="https://www.youtube.com/embed/j9lNJlDZo4I" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
								</div>
								<div class="btn_youtube mt20"><a href="https://www.youtube.com/watch?v=j9lNJlDZo4I" target="_blank">YouTubeで視聴する</a></div>
								<h3>紹介動画</h3>
							</div>
							<!-- // grid_item -->

							<div class="grid_item linkarea">
								<div class="fitimg youtube">
									<iframe src="https://www.youtube.com/embed/sVhakLRPbI0" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
								</div>
								<div class="btn_youtube mt20"><a href="https://www.youtube.com/watch?v=sVhakLRPbI0" target="_blank">YouTubeで視聴する</a></div>
								<h3>制作事例</h3>
							</div>
							<!-- // grid_item -->
						</div>
						<!-- // grid / grid_2 -->

					</div>
					<!-- // content -->

				</div></div>
				<!-- // container -->

			</div>
			<!-- // section_dfs_youtube -->

			<div id="section_price" class="section section_dfs_price bg_gray">
				<div class="container"><div class="delay">

					<div class="headline">
						<div class="headline_icon"><?php include get_template_directory() . '/common/images/icon/yen.svg'; ?></div>
						<h2 class="headline_title">ご利用料金</h2>
					</div>
					<!-- // headline -->

					<div class="content">
						<table width="100%" border="0">
							<tbody>
								<tr>
									<th>初期費用</th>
									<td class="right">ご相談ください</td>
								</tr>
								<tr>
									<th>1台毎/月</th>
									<td class="right">21,800円</td>
								</tr>
							</tbody>
						</table>
						<p class="align_center mt40">導入でお悩みでしたらお気軽にご相談ください。</p>

					</div>
					<!-- // content -->

					<div class="btns btns_col mt40">
						<div class="btn_pdf"><a href="<?php echo mlib('svc_signage_nor.pdf'); ?>" target="_blank">資料ダウンロード</a></div>
						<div class="btn_pdf"><a href="<?php echo mlib('svc_signage_restaurant.pdf'); ?>" target="_blank">飲食店向け資料</a></div>
						<div class="btn_pdf"><a href="<?php echo mlib('svc_signage_apparel.pdf'); ?>" target="_blank">アパレル向け資料</a></div>
					</div>
					
				</div></div>
				<!-- // container -->

			</div>
			<!-- // section_dfs_price -->

		<?php
    } elseif (is_page('service/asc')) {
        ?>
			<div class="pagetitle">
				<div class="pagetitle_content">
					<p class="type">要注意人物を登録・通知</p>
					<h1 class="title">ASC 顔認証システム</h1>
					<p class="read">事前登録した人物が来店した際、アラートメールを送信する万引き対策用のシステムです。<br>
					登録した顔データから、顔認証のシステムにて、メール通知もしくは館内放送と連携して通知するシステムです。</p>
				</div>
				<!-- // pagetitle_content -->
			</div>

			<div class="localnav_link">
				<ul>
					<li><a href="#about">ASC 顔認証システムとは</a></li>
					<li><a href="#mobile">店内モバイル・館内放送との連携</a></li>
					<li><a href="#function">ASC 顔認証システムの主な機能</a></li>
				</ul>
			</div>
			<!-- // localnav_link -->

			<div id="about" class="section section_asc_about">
				<div class="container"><div class="delay">

					<div class="headline">
						<div class="headline_icon"><?php include get_template_directory() . '/common/images/icon/shop.svg'; ?></div>
						<h2 class="headline_title">ASC 顔認証システムとは</h2>
					</div>
					<!-- // headline -->

					<div class="content wrap_md">
						<div class="fig">
							<img src="<?php echo mlib('svc_asc_img-01.jpg'); ?>" alt="要注意人物を登録・通知"/>
						</div>
						<!-- // fig -->

						<p class="wrap_sm mt40">不明ロスのうち62%は内部不正によるものとデータが示しています。
							このほとんどは、未然に防ぐことが可能であるとみられており、
							なおも不明となっているのは対策が不完全なためと考えられます。
							下記のデータからもわかるように、不正のほとんどはレジ周りで発生しています。</p>
						
					</div>
					<!-- // content -->
						
					<div class="content wrap_sm">
						<div class="list_block">
							<h3>ASC 顔認証システムで できること</h3>
							<p>●特定人物の抽出<br />
							●顔の登録<br />
							●登録人物が来店した際の通知</p>
						</div>
					</div>
					<!-- // content -->

				</div></div>
				<!-- // container -->

			</div>
			<!-- // section_asc_about -->

			<div id="mobile" class="section section_asc_mobile bg_gray">
				<div class="container"><div class="delay">

					<div class="headline">
						<h2 class="headline_title">店内モバイル・館内放送との連携</h2>
					</div>
					<!-- // headline -->

					<div class="content wrap_md">
						<div class="fig">
							<img src="<?php echo mlib('svc_asc_img-02.jpg'); ?>" alt="店内モバイル・館内放送との連携"/>
						</div>
						<!-- // fig -->
					</div>
					<!-- // content -->

				</div></div>
				<!-- // container -->

			</div>
			<!-- // section_asc_mobile -->

			<div id="function" class="section section_asc_function">
				<div class="container"><div class="delay">

					<div class="headline">
						<h2 class="headline_title">ASC 顔認証システムの主な機能</h2>
					</div>
					<!-- // headline -->

					<div class="content wrap_md">
						<div class="grid grid_2">
							<div class="grid_item griditem">
								<div class="fitimg">
									<img src="<?php echo mlib('svc_asc_img-03.jpg'); ?>" alt="顔の登録" />
								</div>
								<div class="caption">
									<h4>顔の登録</h4>
									<p>一覧画面から登録したい人物の顔を登録</p>
									<p class="">※上記の写真の人物は株式会社サードアイズの社員であり、万引き等犯罪には一切関係ございません。</p>
								</div>
								<!-- // caption -->
							</div>
							<!-- // grid_item -->

							<div class="grid_item griditem">
								<div class="fitimg">
									<img src="<?php echo mlib('svc_asc_img-04.jpg'); ?>" alt="人物の履歴" />
								</div>
								<div class="caption">
									<h4>人物の履歴</h4>
								</div>
								<!-- // caption -->
							</div>
							<!-- // grid_item -->

							<div class="grid_item griditem">
								<div class="fitimg">
									<img src="<?php echo mlib('svc_asc_img-05.jpg'); ?>" alt="店内モバイルの連携" />
								</div>
								<div class="caption">
									<h4>店内モバイルの連携</h4>
									<p>登録された人物が、再度店舗に来店した際、指定されたメールアドレスに来店者の情報を確認できる。<br />
									アラートメールを送信。<br />
									メールに記載してあるURLから来店した人物の詳細画面へ遷移。</p>
								</div>
								<!-- // caption -->
							</div>
							<!-- // grid_item -->

							<div class="grid_item griditem">
								<div class="fitimg">
									<img src="<?php echo mlib('svc_asc_img-06.jpg'); ?>" alt="個人情報の取扱" />
								</div>
								<div class="caption">
									<h4>個人情報の取扱</h4>
								</div>
								<!-- // caption -->
							</div>
							<!-- // grid_item -->
						</div>
						<!-- // grid / grid_2 -->

					</div>
					<!-- // content -->

					<div class="btns mt40">
						<div class="btn_pdf"><a href="<?php echo mlib('svc_asc_doc.pdf'); ?>" target="_blank">資料ダウンロード</a></div>
					</div>

				</div></div>
				<!-- // container -->

			</div>
			<!-- // section_asc_function -->

		<?php
    } elseif (is_page('service/cms')) {
        ?>
			<div class="pagetitle">
				<div class="pagetitle_content">
				<p class="type">顔認証を利用した人数計測を活用</p>
				<h1 class="title">CMS<br>マーケティングシステム</h1>
				<p class="read">顔認証のシステムを利用して、<br>
				来店者数、客層(年齢・性別)の分析ができるマーケティングシステムです。</p>
				<img class="pagetitle_illust" src="<?php echo get_template_directory_uri(); ?>/common/images/ill_camera_right.png" alt="" />
			</div>
				<!-- // pagetitle_content -->
			</div>

			<div class="localnav_link">
				<ul>
					<li><a href="#about">CMS マーケティングシステムとは</a></li>
					<li><a href="#measure">来店客の計測</a></li>
					<li><a href="#function">人数計測・分析</a></li>
				</ul>
			</div>
			<!-- // localnav_link -->

			<div id="about" class="section section_cms_about">
				<div class="container"><div class="delay">

					<div class="headline">
						<div class="headline_icon"><?php include get_template_directory() . '/common/images/icon/shop.svg'; ?></div>
						<h2 class="headline_title">CMS マーケティングシステムとは</h2>
					</div>
					<!-- // headline -->

					<div class="content wrap_md">
						<div class="fig">
							<img src="<?php echo mlib('svc_cms_img-01.jpg'); ?>" alt="顔認証を利用した人数計測を活用"/>
						</div>
						<!-- // fig -->

						<div class="content_block">
						<h3>CMSとは、顔認証のシステムを利用して、<br class="pc" />
						来店者数、客層(年齢・性別)の分析ができるマーケティングシステムです。</h3>
						<p>どのようなお客様がいらして、どの位の頻度で来店されているか、どのような商品を必要とされているか、感覚や担当者の経験だけに頼っていませんか。お客様の情報を正確に把握していないと、商品のアピール方法について戦略を立てることは容易ではありません。<br />
						我々のCMS（カウントマーケティングシステム）により、店舗様の客層に合わせた商品案内とプロモーションが可能となります。<br />
						CMSで貴社の戦略を立てるお手伝いをさせていただけませんか？</p>
						<h3>同時認識は64名分の顔データ。<br />
						2年間データを保有するので、昨年度との比較が簡単。</h3>
						</div>
						<!-- // content_block -->

					</div>
					<!-- // content -->

				</div></div>
				<!-- // container -->

			</div>
			<!-- // section_cms_about -->

			<div id="measure" class="section section_cms_measure bg_gray">
				<div class="container"><div class="delay">

					<div class="headline">
						<h2 class="headline_title">来店客の計測</h2>
					</div>
					<!-- // headline -->

					<div class="content wrap_md">
						<div class="fig">
							<img src="<?php echo mlib('svc_cms_img-02.jpg'); ?>" alt="来店客の計測"/>
						</div>
						<!-- // fig -->
					</div>
					<!-- // content -->

				</div></div>
				<!-- // container -->

			</div>
			<!-- // section_cms_measure -->

			<div id="function" class="section section_cms_function">
				<div class="container"><div class="delay">

					<div class="headline">
						<h2 class="headline_title">人数計測・分析</h2>
					</div>
					<!-- // headline -->

					<div class="content wrap_sm">
						<p>来店者数を、日別、週別、月別、年別、男女別、年代別と様々な角度から計測することが出来ます。
						下図は数値で昨年と同日、週、月、年の来店者数と比較しており、右図では来店者情報をグラフで表しています。<p/>
						<p>男女比や年代別男女比グラフなど、データを見比べることが出来ます。</p>
					</div>

					<div class="content wrap_md">
						<div class="grid grid_2">
							<div class="grid_item griditem">
								<div class="caption">
									<h4>&nbsp;</h4>
								</div>
								<!-- // caption -->
								<div class="fitimg">
									<img src="<?php echo mlib('svc_cms_img-03.png'); ?>" alt="計測した数値" />
								</div>
							</div>
							<!-- // grid_item -->

							<div class="grid_item griditem">
								<div class="caption">
									<h4>グラフ一覧</h4>
								</div>
								<!-- // caption -->
								<div class="fitimg">
									<img src="<?php echo mlib('svc_cms_img-04.png'); ?>" alt="グラフ一覧" />
								</div>
							</div>
							<!-- // grid_item -->

						</div>
						<!-- // grid / grid_2 -->
					</div>
					<!-- // content -->

					<div class="btns mt40">
						<div class="btn_pdf"><a href="<?php echo mlib('svc_cms_doc.pdf'); ?>" target="_blank">資料ダウンロード</a></div>
					</div>

				</div></div>
				<!-- // container -->

			</div>
			<!-- // section_cms_function -->

		<?php
    } elseif (is_page('service/guard')) {
        ?>
				<div class="pagetitle">
					<div class="pagetitle_content">
						<p class="type">出入口は、これで安心</p>
						<h1 class="title">通用口ガードマン</h1>
						<p class="read">スタッフの出退勤も荷物などと一緒にチェック出来ます。</p>
					</div>
					<!-- // pagetitle_content -->
				</div>

				<div class="localnav_link">
					<ul>
						<li><a href="#about">通用口ガードマンとは</a></li>
						<li><a href="#function">通用口ガードマンの主な機能</a></li>
					</ul>
				</div>
				<!-- // localnav_link -->

				<div id="about" class="section section_dfr">
					<div class="container"><div class="delay">

						<div class="headline">
							<h2 class="headline_title">通用口ガードマンとは</h2>
						</div>
						<!-- // headline -->

						<div class="content wrap_md">
							<div class="content_block wrap_sm">
								<p>スタッフの出退勤時の時刻及び、顔の画像、また持ち物検査の写真をカメラで自動で記録するシステムです。このシステムを使用する事により、スタッフの不要な残業や、商品の持ち出しをチェックする事が可能です。<br />
								また、検温機能も有しております為、スタッフの発熱時に警備員へ通知する事も可能です。</p>
							</div>
							<!-- // content_block -->

							<div class="grid grid_2 mt40">
								<div class="grid_item griditem">
									<div class="fitimg">
										<img src="<?php echo mlib('svc_guard_left-img-01.jpg'); ?>" alt="俯瞰図" />
									</div>
								</div>
								<!-- // grid_item -->

								<div class="grid_item griditem">
									<div class="fitimg">
										<img src="<?php echo mlib('svc_guard_right-img-02.jpg'); ?>" alt="鳥瞰図" />
									</div>
								</div>
								<!-- // grid_item -->

							</div>
							<!-- // grid / grid_2 -->
						</div>
						<!-- // content -->

						<div class="content wrap_sm">
							<div class="content_block">
								<h3 class="red">これならまとめて<br class="sp">カンタンに管理できる！</h3>
							</div>
							<!-- // content_block -->

							<div class="list_block mt40">
								<h3>通用口ガードマンでできること</h3>
								<p>●スタッフの正しい勤怠管理ができる。<br />
								●持ち物検査の画像を残せる。<br />
								●検温機能により体調管理も可能。</p>
							</div>
							<!-- // list_block -->
						</div>
						<!-- // content -->

					</div></div>
					<!-- // container -->

				</div>
				<!-- // section_dfr -->


				<div id="function" class="section section_dfr_function bg_gray">
				<div class="container"><div class="delay">

					<div class="headline">
						<h2 class="headline_title">通用口ガードマンの主な機能</h2>
					</div>
					<!-- // headline -->

					<div class="content wrap_md">
						<div class="grid grid_2">
							<div class="grid_item griditem">
								<div class="fitimg">
									<img class="b1" src="<?php echo mlib('svc_guard_img-03.jpg'); ?>" alt="顔認証カメラによる入退室把握" />
								</div>
								<div class="caption">
									<h4>顔認証カメラによる入退室把握</h4>
									<p>従業員等スタッフのシフトと実際の入退室のチェックが可能です。勤務時間超過や、非出勤日に出勤の場合は、アラートを鳴らすことが可能です。</p>
								</div>
								<!-- // caption -->
							</div>
							<!-- // grid_item -->

							<div class="grid_item griditem">
								<div class="fitimg">
									<img class="b1" src="<?php echo mlib('svc_guard_img-04.jpg'); ?>?ver=20250623" alt="各種フラッパーゲート対応可能" />
								</div>
								<div class="caption">
									<h4>各種フラッパーゲート対応可能</h4>
									<p>認証結果をフラッパーゲートに伝えて、ゲートの開閉を連動させる事が、可能です。</p>
								</div>
								<!-- // caption -->
							</div>
							<!-- // grid_item -->

							<div class="grid_item griditem">
								<div class="fitimg">
									<img class="b1" src="<?php echo mlib('svc_guard_img-05.jpg'); ?>" alt="シフト管理" />
								</div>
								<div class="caption">
									<h4>シフト管理</h4>
									<p>シフトをプリセットとして登録できます。登録したプリセットは従業員のシフトとして入力・登録できます。シフトを登録すれば、実際の勤怠と照合・管理が可能です。</p>
								</div>
								<!-- // caption -->
							</div>
							<!-- // grid_item -->

							<div class="grid_item griditem">
								<div class="fitimg">
									<img class="b1" src="<?php echo mlib('svc_guard_img-06.jpg'); ?>" alt="検温機能" />
								</div>
								<div class="caption">
									<h4>検温機能</h4>
									<p>カメラの検温機能により、発熱している方を素早く確認することが可能です。警備員への連動も行うことが出来ます。</p>
								</div>
								<!-- // caption -->
							</div>
							<!-- // grid_item -->

						</div>
						<!-- // grid / grid_2 -->

						<div class="btns mt40">
							<div class="btn_pdf"><a href="<?php echo mlib('svc_guard_pamph-2025.pdf'); ?>" target="_blank">資料ダウンロード</a></div>
						</div>
						<!-- // btns -->

					</div>
					<!-- // content -->

				</div></div>
				<!-- // container -->

			</div>
			<!-- // section_dfr_function -->

		<?php
    } elseif (is_page('service/floor')) {
        ?>
			<div class="pagetitle">
			<div class="pagetitle_content">
				<p class="type">混雑状況がわかり、お店もお客様も安心！</p>
				<h1 class="title">エリア別混雑状況<br class="sp-only">表示システム</h1>
				<p class="read">エリア別混雑状況表示システムとは、店内の混雑状況を自動で計測・表示するシステムです。<br>
				ネットワークカメラが混雑状況をリアルタイム計測・表示するニューノーマル時代のシステムです。</p>
				<img class="pagetitle_illust" src="<?php echo get_template_directory_uri(); ?>/common/images/ill_camera_right.png" alt="" />
			</div>
			<!-- // pagetitle_content -->
		</div>
		<!-- // pagetitle -->

		<div class="localnav_link">
			<ul>
				<li><a href="#about">エリア別混雑状況表示システムとは</a></li>
				<li><a href="#linkage">店内カメラと表示端末の連携</a></li>
				<li><a href="#equipment">機器構成イメージ</a></li>
			</ul>
		</div>
		<!-- // localnav_link -->

		<div id="about" class="section section_livenet">
			<div class="container"><div class="delay">

				<div class="headline">
					<div class="headline_icon"><?php include get_template_directory() . '/common/images/icon/shop.svg'; ?></div>
					<h2 class="headline_title">エリア別混雑状況表示システムとは</h2>
				</div>
				<!-- // headline -->

				<div class="content">
					<div class="content_block wrap_sm">
						<p>エリア別混雑状況表示システムとは、店内の混雑状況を自動で計測し、PCやデジタルサイネージなどに表示させるシステムです。<br />
						店内に設置したネットワークカメラに映っている人数をリアルタイム計測し、混雑状況を即座に算出・表示いたします。<br />
						エリアごとの混雑状況が一目でわかるため、お客様が安心して店内を楽しむ事ができます。</p>
					</div>
					<!-- // content_block -->

					<div class="list_block mt40">
						<h3>エリア別混雑状況表示システムで できること</h3>
						<p>●混雑状況の自動計測<br />
						●混雑状況の即時表示</p>
					</div>
					<!-- // list_block -->
				</div>
				<!-- // content -->

			</div></div>
			<!-- // container -->

		</div>
		<!-- // section_livenet -->


			<div id="linkage" class="section section_dfr_40days bg_graytile">
			<div class="container"><div class="delay">

				<div class="headline">
					<h2 class="headline_title">店内カメラと表示端末の連携</h2>
				</div>
				<!-- // headline -->

				<div class="content wrap_md">
					<div class="fig">
						<img src="<?php echo mlib('svc_floor_img-01.jpg'); ?>" alt="店内モバイル・館内放送との連携"/>
					</div>
					<!-- // fig -->
				</div>
				<!-- // content -->

			</div></div>
			<!-- // container -->

		</div>
		<!-- // section02 -->


		<div id="equipment" class="section section_dfr_40days">
			<div class="container"><div class="delay">

				<div class="headline">
					<h2 class="headline_title">機器構成イメージ</h2>
				</div>
				<!-- // headline -->

				<div class="content wrap_md">
					<div class="fig">
						<img src="<?php echo mlib('svc_floor_img-02.jpg'); ?>" alt="機器構成イメージ"/>
					</div>
					<!-- // fig -->
				</div>
				<!-- // content -->

			</div></div>
			<!-- // container -->

		</div>
		<!-- // section03 -->


		<div id="spec" class="section section_dfr_function bg_gray">
			<div class="container"><div class="delay">

				<div class="headline">
					<h2 class="headline_title">エリア別混雑状況表示システムの主な機能</h2>
				</div>
				<!-- // headline -->

				<div class="content wrap_md">
					<div class="grid grid_2">
						<div class="grid_item griditem">
							<div class="fitimg">
								<img src="<?php echo mlib('svc_floor_img-03.jpg'); ?>" alt="表示イメージ" />
							</div>
							<div class="caption">
								<h4>表示イメージ</h4>
								<p>エリア4箇所、3段階評価の場合</p>
							</div>
							<!-- // caption -->
						</div>
						<!-- // grid_item -->

						<div class="grid_item griditem">
							<div class="fitimg">
								<img src="<?php echo mlib('svc_floor_img-04.jpg'); ?>" alt="カメラ映像イメージ" />
							</div>
							<div class="caption">
								<h4>段階別評価イメージ</h4>
								<p>3段階評価の場合</p>
							</div>
							<!-- // caption -->
						</div>
						<!-- // grid_item -->

					</div>
					<!-- // grid / grid_2 -->
				</div>
				<!-- // content -->

			</div></div>
			<!-- // container -->

		</div>
		<!-- // section_dfr_function -->


		<div id="video" class="section section_dfj_static">
			<div class="container"><div class="delay">

				<div class="headline">
					<h2 class="headline_title">紹介動画</h2>
				</div>
				<!-- // headline -->

				<div class="content wrap_sm">
					<div class="fitimg youtube">
						<iframe src="https://www.youtube.com/embed/1lRzmInGF8o" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
					</div>
					<p class="btn_youtube mt40"><a href="https://www.youtube.com/watch?v=1lRzmInGF8o" target="_blank">YouTubeで視聴する</a></p>
				</div>
				<!-- // content -->

			</div></div>
			<!-- // container -->

		</div>
		<!-- // section_dfj_static -->

		<?php
    }
}
