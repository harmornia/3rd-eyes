<?php /* rental: 施工事例ページ */ ?>

<?php
$case_img_dir = 'http://3rd-eyes.harmornia.com/wp-content/uploads/2026/05/';
?>

<section class="rnt-case">
  <div class="l-wrap">
    <div class="l-content">

      <!-- ── タブUI ──────────────────────────── -->
      <div class="rnt-case-tabs" role="tablist" aria-label="施工事例カテゴリ">

        <!-- タブボタン -->
        <div class="rnt-case-tabs__nav">
          <button
            class="rnt-case-tabs__tab is-active"
            role="tab"
            aria-selected="true"
            aria-controls="rnt-case-tab-mansion"
            id="rnt-case-btn-mansion"
            data-tab="mansion"
          >マンション</button>
          <button
            class="rnt-case-tabs__tab"
            role="tab"
            aria-selected="false"
            aria-controls="rnt-case-tab-factory"
            id="rnt-case-btn-factory"
            data-tab="factory"
          >工場・倉庫</button>
          <button
            class="rnt-case-tabs__tab"
            role="tab"
            aria-selected="false"
            aria-controls="rnt-case-tab-restaurant"
            id="rnt-case-btn-restaurant"
            data-tab="restaurant"
          >飲食店</button>
          <button
            class="rnt-case-tabs__tab"
            role="tab"
            aria-selected="false"
            aria-controls="rnt-case-tab-office"
            id="rnt-case-btn-office"
            data-tab="office"
          >オフィス</button>
        </div>
        <!-- // tabs nav -->

        <!-- タブコンテンツ -->
        <div class="rnt-case-tabs__panels">

          <!-- マンション -->
          <div
            class="rnt-case-tabs__panel is-active"
            id="rnt-case-tab-mansion"
            role="tabpanel"
            aria-labelledby="rnt-case-btn-mansion"
          >
            <h2 class="rnt-case__heading">よくある設置事例</h2>

            <!-- 吹き出しエリア -->
            <div class="rnt-case__speech-wrap">
              <div class="rnt-case__balloon">
                <p>マンションには死角がいっぱいあります。<br>特に挙げられるのが、</p>
                <ul class="rnt-case__balloon-list">
                  <li>自転車置き場でのいたずら</li>
                  <li>ゴミ置き場の放火</li>
                  <li>不審者</li>
                  <li>駐車場荒らし</li>
                </ul>
                <p>防犯カメラを設置することで<strong>犯罪抑制</strong>につながります。</p>
              </div>
              <div class="rnt-case__person">
                <img
                  src="<?php echo esc_url( get_template_directory_uri() ); ?>/common/images/rental/case/illu_person-bubble-pcpng.png"
                  alt=""
                  loading="lazy"
                  decoding="async"
                >
              </div>
            </div>

            <!-- 図解画像 -->
            <div class="rnt-case__diagram">
              <img
                src="<?php echo esc_url( $case_img_dir ); ?>rental-layout-apart.png"
                alt="マンションの設置事例図"
                loading="lazy"
                decoding="async"
              >
            </div>
          </div>

          <!-- 工場・倉庫 -->
          <div
            class="rnt-case-tabs__panel"
            id="rnt-case-tab-factory"
            role="tabpanel"
            aria-labelledby="rnt-case-btn-factory"
          >
            <h2 class="rnt-case__heading">よくある設置事例</h2>

            <div class="rnt-case__speech-wrap">
              <div class="rnt-case__balloon">
                <ul class="rnt-case__balloon-list">
                  <li>生産ラインでの事故や不正</li>
                  <li>資材盗難</li>
                  <li>荷物の積み下ろし</li>
                  <li>車両の出入り</li>
                  <li>搬入口を監視したりします。</li>
                </ul>
                <p>事務所にレコーダーとモニターを置いて職員の作業状況を確認する為に<strong>設置されることもあります。</strong></p>
              </div>
              <div class="rnt-case__person">
                <img
                  src="<?php echo esc_url( get_template_directory_uri() ); ?>/common/images/rental/case/illu_person-bubble-pcpng.png"
                  alt=""
                  loading="lazy"
                  decoding="async"
                >
              </div>
            </div>

            <div class="rnt-case__diagram">
              <img
                src="<?php echo esc_url( $case_img_dir ); ?>rental-layout-factory.png"
                alt="工場・倉庫の設置事例図"
                loading="lazy"
                decoding="async"
              >
            </div>
          </div>

          <!-- 飲食店 -->
          <div
            class="rnt-case-tabs__panel"
            id="rnt-case-tab-restaurant"
            role="tabpanel"
            aria-labelledby="rnt-case-btn-restaurant"
          >
            <h2 class="rnt-case__heading">よくある設置事例</h2>

            <div class="rnt-case__speech-wrap">
              <div class="rnt-case__balloon">
                <p>飲食店では、閉店後に裏口からある用に狙われるといった事件もおきています。</p>
                <ul class="rnt-case__balloon-list">
                  <li>レジ</li>
                  <li>厨房</li>
                  <li>店舗全体</li>
                  <li>閉店後の店内、裏口</li>
                </ul>
                <p>などの危険箇所がよく挙げられます。<br>また、休憩室などにモニターをおいておけば、店内が忙しくなった際にすぐに対応できます。</p>
              </div>
              <div class="rnt-case__person">
                <img
                  src="<?php echo esc_url( get_template_directory_uri() ); ?>/common/images/rental/case/illu_person-bubble-pcpng.png"
                  alt=""
                  loading="lazy"
                  decoding="async"
                >
              </div>
            </div>

            <div class="rnt-case__diagram">
              <img
                src="<?php echo esc_url( $case_img_dir ); ?>rental-layout-restaurant.png"
                alt="飲食店の設置事例図"
                loading="lazy"
                decoding="async"
              >
            </div>
          </div>

          <!-- オフィス -->
          <div
            class="rnt-case-tabs__panel"
            id="rnt-case-tab-office"
            role="tabpanel"
            aria-labelledby="rnt-case-btn-office"
          >
            <h2 class="rnt-case__heading">よくある設置事例</h2>

            <div class="rnt-case__speech-wrap">
              <div class="rnt-case__balloon">
                <p>オフィスは</p>
                <ul class="rnt-case__balloon-list">
                  <li>大切な資料や金庫などを保管している場所</li>
                  <li>出入り口</li>
                </ul>
                <p>に設置し、監視をします。</p>
              </div>
              <div class="rnt-case__person">
                <img
                  src="<?php echo esc_url( get_template_directory_uri() ); ?>/common/images/rental/case/illu_person-bubble-pcpng.png"
                  alt=""
                  loading="lazy"
                  decoding="async"
                >
              </div>
            </div>

            <div class="rnt-case__diagram">
              <img
                src="<?php echo esc_url( $case_img_dir ); ?>rental-layout-office.png"
                alt="オフィスの設置事例図"
                loading="lazy"
                decoding="async"
              >
            </div>
          </div>

        </div>
        <!-- // tabs panels -->

      </div>
      <!-- // rnt-case-tabs -->

    </div><!-- // l-content -->
  </div><!-- // l-wrap -->

  <div class="rnt-case__back">
    <div class="l-wrap">
      <a href="<?php echo esc_url( home_url( '/camera-rental/' ) ); ?>" class="btn-yellow">TOPに戻る</a>
    </div>
  </div>

</section>
<!-- // rnt-case -->
