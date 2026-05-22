<?php
global $parent_slug;
if (is_page('introduction')) {
    // 導入について
    ?>

    <div class="localnav_link">
        <ul>
            <li><a href="#flow">導入の流れ</a></li>
            <li><a href="#camera">防犯カメラ設置工事の流れ</a></li>
            <li><a href="/introduction/works/">導入実績</a></li>
        </ul>
    </div>

    <div id="index" class="section section_intro_index">
        <div class="container"><div class="delay">

            <div class="content">
                <div class="grid grid_2">
                    <div class="grid_item linkarea">
                        <figure><img
                                src="<?php echo mlib('intro_index-01.jpg'); ?>"
                                alt="導入の流れ"></figure>
                        <div class="fitimg"></div>
                        <h3><span class="underline"><a href="#flow">導入の流れ</a></span></h3>
                    </div>
                    <!-- // grid_item -->
                    <div class="grid_item linkarea">
                        <figure><img
                                src="<?php echo mlib('intro_index-02.jpg'); ?>"
                                alt="防犯カメラ設置工事"></figure>
                        <div class="fitimg"></div>
                        <h3><span class="underline"><a href="#camera">防犯カメラ設置工事の流れ</a></span></h3>
                    </div>
                    <!-- // grid_item -->
                    <div class="grid_item linkarea">
                        <figure><img
                                src="<?php echo mlib('intro_index-03.jpg'); ?>"
                                alt="導入実績"></figure>
                        <div class="fitimg"></div>
                        <h3><span class="underline"><a href="/introduction/works/">導入実績</a></span></h3>
                    </div>
                    <!-- // grid_item -->
                </div>
                <!-- // grid / grid_2 -->
            </div>
            <!-- // content -->

        </div></div>
        <!-- // container -->

    </div>
    <!-- // section_intro_index -->

    <div id="flow" class="section section_intro_flow">
        <div class="container"><div class="delay">

            <div class="headline">
                <h2 class="headline_title">導入の流れ</h2>
            </div>
            <!-- // headline -->

            <div class="content">
                <div class="flow_cards">
                    <div class="flow_card">
                        <div class="flow_card_img">
                            <img src="<?php echo mlib('intro_flow-01.jpg'); ?>" alt="お問い合わせ・資料請求">
                        </div>
                        <div class="flow_card_body">
                            <div class="step_badge"><span class="step_label">Step</span><span class="step_num">01</span></div>
                            <h3>お問い合わせ・資料請求</h3>
                            <p>お電話でのお問い合わせは、東京営業所（03-5315-4013）となります。最寄りの営業所でも承ります（<a href="/company/#outline">営業所一覧はこちら</a>）。<br>お電話のお問い合わせは平日9時～18時で承っております。</p>
                        </div>
                    </div>
                    <!-- // flow_card -->
                    <div class="flow_card">
                        <div class="flow_card_img">
                            <img src="<?php echo mlib('intro_flow-02.jpg'); ?>" alt="ヒアリング">
                        </div>
                        <div class="flow_card_body">
                            <div class="step_badge"><span class="step_label">Step</span><span class="step_num">02</span></div>
                            <h3>ヒアリング</h3>
                            <p>お客さまのご要望を詳しくお聞かせいただき、現状の問題点を洗い出していきます。</p>
                        </div>
                    </div>
                    <!-- // flow_card -->
                    <div class="flow_card">
                        <div class="flow_card_img">
                            <img src="<?php echo mlib('intro_flow-03.jpg'); ?>" alt="プランニング">
                        </div>
                        <div class="flow_card_body">
                            <div class="step_badge"><span class="step_label">Step</span><span class="step_num">03</span></div>
                            <h3>プランニング</h3>
                            <p>ヒアリングで得た問題点の改善の検討、お客様のご要望をもとに、最適なシステムを計画し、ご提案させていただきます。</p>
                        </div>
                    </div>
                    <!-- // flow_card -->
                    <div class="flow_card">
                        <div class="flow_card_img">
                            <img src="<?php echo mlib('intro_flow-04.jpg'); ?>" alt="セッティング">
                        </div>
                        <div class="flow_card_body">
                            <div class="step_badge"><span class="step_label">Step</span><span class="step_num">04</span></div>
                            <h3>セッティング</h3>
                            <p>安全・迅速な工事スタッフがお伺いして、カメラの設置、システムの構築を行います。</p>
                            <div class="flow_card_btns">
                                <div class="btn_blue"><a href="#camera">設置工事の流れ</a></div>
                            </div>
                        </div>
                    </div>
                    <!-- // flow_card -->
                    <div class="flow_card">
                        <div class="flow_card_img">
                            <img src="<?php echo mlib('intro_flow-05.jpg'); ?>" alt="サービス開始・レクチャー">
                        </div>
                        <div class="flow_card_body">
                            <div class="step_badge"><span class="step_label">Step</span><span class="step_num">05</span></div>
                            <h3>サービス開始・レクチャー</h3>
                            <p>納入時に運用方法や注意点を詳しくご説明させていただきます。<br>なお、納入後も定期的にヒアリングをさせていただき、運用のお手伝いをさせていただきます。</p>
                            <div class="flow_card_btns">
                                <div class="btn_blue"><a href="/support/">サポートについて</a></div>
                                <div class="btn_blue"><a href="/introduction/works/">導入実績はこちら</a></div>
                            </div>
                        </div>
                    </div>
                    <!-- // flow_card -->
                </div>
                <!-- // flow_cards -->

            </div>
            <!-- // content -->

        </div></div>
        <!-- // container -->

    </div>
    <!-- // section_intro_flow -->

    <div id="camera" class="section section_intro_camera bg_white">
        <div class="container"><div class="delay">

            <div class="headline">
                <h2 class="headline_title">防犯カメラ設置工事の流れ</h2>
                <p class="read">防犯カメラの設置工事の手順についてご紹介いたします。<br>設置する目的、機器の特性や環境などにあわせて最適な場所に取り付けいたします。</p>
            </div>
            <!-- // headline -->

            <div class="content wrap_md">
                <div class="grid grid_2">
                    <div class="grid_item griditem">
                        <div class="photo fitimg">
                            <figure><img
                                    src="<?php echo mlib('intro_camera-01.jpg'); ?>"
                                    alt="天井への開口"></figure>
                        </div>
                        <h3><span class="step_badge">手順１</span>天井への開口</h3>
                        <p>カメラを設置したいポイントへ穴をあけます。</p>
                    </div>
                    <!-- // grid_item -->
                    <div class="grid_item griditem">
                        <div class="photo fitimg">
                            <figure><img
                                    src="<?php echo mlib('intro_camera-02.jpg'); ?>"
                                    alt="ケーブル通線"></figure>
                        </div>
                        <h3><span class="step_badge">手順２</span>ケーブル通線</h3>
                        <p>レコーダーとカメラをつなぐケーブルを点検口まで通します。</p>
                    </div>
                    <!-- // grid_item -->
                    <div class="grid_item griditem">
                        <div class="photo fitimg">
                            <figure><img
                                    src="<?php echo mlib('intro_camera-03.jpg'); ?>"
                                    alt="カメラ取付金具の固定"></figure>
                        </div>
                        <h3><span class="step_badge">手順３</span>カメラ取付金具の固定</h3>
                        <p>カメラ取付金具を天井に固定します。</p>
                    </div>
                    <!-- // grid_item -->
                    <div class="grid_item griditem">
                        <div class="photo fitimg">
                            <figure><img
                                    src="<?php echo mlib('intro_camera-04.jpg'); ?>"
                                    alt="カメラの取り付け"></figure>
                        </div>
                        <h3><span class="step_badge">手順４</span>カメラの取り付け</h3>
                        <p>カメラ取り付け金具にカメラを取り付け、レコーダーとカメラをつなぐケーブルを接続してカメラの設置の完了です。</p>
                    </div>
                    <!-- // grid_item -->
                </div>
                <!-- // grid / grid_2 -->

            </div>
            <!-- // content -->

        </div></div>
        <!-- // container -->

    </div>
    <!-- // section_intro_camera -->

    <?php
} elseif (strcmp($parent_slug, "introduction") === 0) {
    // 導入について個別ページ
    ?>
        <div class="localnav_link">
            <ul>
                <li><a href="/introduction/#flow">導入の流れ</a></li>
                <li><a href="/introduction/#camera">防犯カメラ設置工事の流れ</a></li>
                <li><a href="/introduction/works/">導入実績</a></li>
            </ul>
        </div>
    <?php
    if (is_page('introduction/works')) {
        ?>

        <div class="section section_intro_works">
            <div class="container"><div class="delay">

                <div class="headline">
                    <h2 class="headline_title">導入実績</h2>
                </div>
                <!-- // headline -->

                <div class="content">
                    <div class="content_block wrap_sm">
                        <p>サードアイズではこれまでに(2025年現在)、約78,000現場以上にカメラやソリューションを導入してまいりました。</p>
                    </div>
                    <!-- // content_block -->

                    <div class="grid grid_3 sp_grid_2">
                        <div class="grid_item linkarea">
                            <div class="fitimg">
                                <img src="<?php echo mlib('intro_works-01.jpg'); ?>" alt="食品小売関連" />
                            </div>
                            <h3><span class="underline">食品小売関連</span></h3>
                            <p>大手スーパーマーケットをはじめ、全国のスーパーマーケット2,000店舗以上に導入しています。</p>
                        </div>
                        <!-- // grid_item -->

                        <div class="grid_item linkarea">
                            <div class="fitimg">
                                <img src="<?php echo mlib('intro_works-02.jpg'); ?>" alt="スポーツクラブ" />
                            </div>
                            <h3><span class="underline">スポーツクラブ</span></h3>
                            <p>大手フィットネスクラブなど、全国200店舗以上のスポーツクラブに導入しています。</p>
                        </div>
                        <!-- // grid_item -->

                        <div class="grid_item linkarea">
                            <div class="fitimg">
                                <img src="<?php echo mlib('intro_works-03.jpg'); ?>" alt="リサイクルショップ" />
                            </div>
                            <h3><span class="underline">リサイクルショップ</span></h3>
                            <p>大手リサイクルショップに、サードアイズのソリューションを導入させていただきました。</p>
                        </div>
                        <!-- // grid_item -->

                        <div class="grid_item linkarea">
                            <div class="fitimg">
                                <img src="<?php echo mlib('intro_works-04.jpg'); ?>" alt="書店・文具店" />
                            </div>
                            <h3><span class="underline">書店・文具店</span></h3>
                            <p>書店、文具店など、全国100店舗以上に導入しています。</p>
                        </div>
                        <!-- // grid_item -->

                        <div class="grid_item linkarea">
                            <div class="fitimg">
                                <img src="<?php echo mlib('intro_works-05.jpg'); ?>" alt="飲食店" />
                            </div>
                            <h3><span class="underline">飲食店</span></h3>
                            <p>ラーメン店、居酒屋、カフェなど、全国200店舗以上に導入しています。</p>
                        </div>
                        <!-- // grid_item -->

                        <div class="grid_item linkarea">
                            <div class="fitimg">
                                <img src="<?php echo mlib('intro_works-06.jpg'); ?>" alt="アパレル" />
                            </div>
                            <h3><span class="underline">アパレル</span></h3>
                            <p>有名シューズショップやブランドショップ、大手衣料店にご利用いただいています。</p>
                        </div>
                        <!-- // grid_item -->

                        <div class="grid_item linkarea">
                            <div class="fitimg">
                                <img src="<?php echo mlib('intro_works-07.jpg'); ?>" alt="アミューズメント施設" />
                            </div>
                            <h3><span class="underline">アミューズメント施設</span></h3>
                            <p>ゲームセンターなどのアミューズメント施設にもご利用いただいています。</p>
                        </div>
                        <!-- // grid_item -->

                        <div class="grid_item linkarea">
                            <div class="fitimg">
                                <img src="<?php echo mlib('intro_works-08.jpg'); ?>" alt="学校法人" />
                            </div>
                            <h3><span class="underline">学校法人</span></h3>
                            <p>中学校、高等学校、国立大学、私立大学などにもご利用いただいています。</p>
                        </div>
                        <!-- // grid_item -->

                        <div class="grid_item linkarea">
                            <div class="fitimg">
                                <img src="<?php echo mlib('intro_works-09.jpg'); ?>" alt="工場、倉庫" />
                            </div>
                            <h3><span class="underline">工場、倉庫</span></h3>
                            <p>食品加工工場や惣菜センター、倉庫などにもご利用いただいています。</p>
                        </div>
                        <!-- // grid_item -->

                        <div class="grid_item linkarea">
                            <div class="fitimg">
                                <img src="<?php echo mlib('intro_works-10.jpg'); ?>" alt="道路、駐車場" />
                            </div>
                            <h3><span class="underline">道路、駐車場</span></h3>
                            <p>道路管理会社、コインパーキングの防犯カメラにご利用いただいています。</p>
                        </div>
                        <!-- // grid_item -->

                        <div class="grid_item linkarea">
                            <div class="fitimg">
                                <img src="<?php echo mlib('intro_works-11.jpg'); ?>" alt="タクシー" />
                            </div>
                            <h3><span class="underline">タクシー</span></h3>
                            <p>ドライブレコーダーの導入などにもご利用いただいています。</p>
                        </div>
                        <!-- // grid_item -->

                        <div class="grid_item linkarea">
                            <div class="fitimg">
                                <img src="<?php echo mlib('intro_works-12.jpg'); ?>" alt="不動産・ビル管理" />
                            </div>
                            <h3><span class="underline">不動産・ビル管理</span></h3>
                            <p>マンションやオフィスビルの防犯カメラにご利用いただいています。</p>
                        </div>
                        <!-- // grid_item -->

                        <div class="grid_item linkarea">
                            <div class="fitimg">
                                <img src="<?php echo mlib('intro_works-13.jpg'); ?>" alt="物販店舗" />
                            </div>
                            <h3><span class="underline">物販店舗</span></h3>
                            <p>大型ドラッグストア、大手家電量販店、カー用品、フィギュアショップなどにもご利用いただいています。</p>
                        </div>
                        <!-- // grid_item -->

                        <div class="grid_item linkarea">
                            <div class="fitimg">
                                <img src="<?php echo mlib('intro_works-14.jpg'); ?>" alt="その他の施設" />
                            </div>
                            <h3><span class="underline">その他の施設</span></h3>
                            <p>病院、青果市場、動物園、ベース、放送局などにもご利用いただいています。</p>
                        </div>
                        <!-- // grid_item -->

                    </div>
                    <!-- // grid / grid_3 -->

                </div>
                <!-- // content -->

            </div></div>
            <!-- // container -->

        </div>
        <!-- // section_intro_works -->

        <?php
    }
    ?>
    <?php
}
