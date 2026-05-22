<?php /* rental: プランページ */ ?>

<section class="rnt-plan">
  <div class="l-wrap">
    <div class="l-content">

      <!-- ── リード文 ────────────────────────── -->
      <p class="rnt-plan__lead">月々9,000円〜始められる3つの料金プランのご紹介です。</p>

      <!-- ── タブUI ──────────────────────────── -->
      <div class="rnt-plan-tabs" role="tablist">

        <!-- タブボタン -->
        <div class="rnt-plan-tabs__nav">
          <button
            class="rnt-plan-tabs__tab rnt-plan-tabs__tab--trial is-active"
            role="tab"
            aria-selected="true"
            aria-controls="rnt-tab-trial"
            data-tab="trial"
          >
            <span class="rnt-plan-tabs__tab-name">トライアルプラン</span>
            <span class="rnt-plan-tabs__tab-period">1か月</span>
          </button>
          <button
            class="rnt-plan-tabs__tab rnt-plan-tabs__tab--middle"
            role="tab"
            aria-selected="false"
            aria-controls="rnt-tab-middle"
            data-tab="middle"
          >
            <span class="rnt-plan-tabs__tab-name">ミドルプラン</span>
            <span class="rnt-plan-tabs__tab-period">〜6か月</span>
          </button>
          <button
            class="rnt-plan-tabs__tab rnt-plan-tabs__tab--long"
            role="tab"
            aria-selected="false"
            aria-controls="rnt-tab-long"
            data-tab="long"
          >
            <span class="rnt-plan-tabs__tab-name">ロングプラン</span>
            <span class="rnt-plan-tabs__tab-period">6か月〜</span>
          </button>
        </div>
        <!-- // tabs nav -->

        <!-- タブコンテンツ -->
        <div class="rnt-plan-tabs__panels">

          <!-- ── トライアルプラン ── -->
          <div
            class="rnt-plan-tabs__panel is-active"
            id="rnt-tab-trial"
            role="tabpanel"
            aria-labelledby="rnt-tab-trial"
          >
            <table class="rnt-plan-table rnt-plan-table--price">
              <tbody>
                <tr>
                  <th class="rnt-plan-table__label">カメラ1台＋レコーダー1台</th>
                  <td class="rnt-plan-table__price"><strong>13,500円</strong><span class="rnt-plan-table__unit">/月</span></td>
                </tr>
                <tr class="rnt-plan-table__row--alt">
                  <th class="rnt-plan-table__label">カメラ2台＋レコーダー1台</th>
                  <td class="rnt-plan-table__price"><strong>14,500円</strong><span class="rnt-plan-table__unit">/月</span></td>
                </tr>
                <tr>
                  <th class="rnt-plan-table__label">カメラ3台＋レコーダー1台</th>
                  <td class="rnt-plan-table__price"><strong>15,500円</strong><span class="rnt-plan-table__unit">/月</span></td>
                </tr>
                <tr class="rnt-plan-table__row--alt">
                  <th class="rnt-plan-table__label">カメラ4台＋レコーダー1台</th>
                  <td class="rnt-plan-table__price"><strong>16,500円</strong><span class="rnt-plan-table__unit">/月</span></td>
                </tr>
              </tbody>
            </table>

            <p class="rnt-plan-note">※モニターレンタルオプション：上記月額費用に+1,000円でご利用いただけます。</p>

            <table class="rnt-plan-table rnt-plan-table--cost">
              <thead>
                <tr>
                  <th class="rnt-plan-table__head-empty"></th>
                  <th>カメラ1台</th>
                  <th>カメラ2台</th>
                  <th>カメラ3台</th>
                  <th>カメラ4台</th>
                </tr>
              </thead>
              <tbody>
                <tr class="rnt-plan-table__row--alt">
                  <td class="rnt-plan-table__row-head">工事初期費用</td>
                  <td>85,000円</td>
                  <td>95,000円</td>
                  <td>105,000円</td>
                  <td>115,000円</td>
                </tr>
                <tr>
                  <td class="rnt-plan-table__row-head">撤去費用</td>
                  <td colspan="4" class="rnt-plan-table__center">0円</td>
                </tr>
              </tbody>
            </table>

            <div class="rnt-plan-example">
              <p class="rnt-plan-example__title">※ロングプランカメラ1台のお支払い例</p>
              <p class="rnt-plan-example__text">1回目：月額費用9,000円+工事初期費用85,000円＝94,000円<br>2回目以降：月額費用9,000円</p>
            </div>
          </div>

          <!-- ── ミドルプラン ── -->
          <div
            class="rnt-plan-tabs__panel"
            id="rnt-tab-middle"
            role="tabpanel"
            aria-labelledby="rnt-tab-middle"
          >
            <table class="rnt-plan-table rnt-plan-table--price">
              <tbody>
                <tr>
                  <th class="rnt-plan-table__label">カメラ1台＋レコーダー1台</th>
                  <td class="rnt-plan-table__price"><strong>11,250円</strong><span class="rnt-plan-table__unit">/月</span></td>
                </tr>
                <tr class="rnt-plan-table__row--alt">
                  <th class="rnt-plan-table__label">カメラ2台＋レコーダー1台</th>
                  <td class="rnt-plan-table__price"><strong>12,250円</strong><span class="rnt-plan-table__unit">/月</span></td>
                </tr>
                <tr>
                  <th class="rnt-plan-table__label">カメラ3台＋レコーダー1台</th>
                  <td class="rnt-plan-table__price"><strong>13,250円</strong><span class="rnt-plan-table__unit">/月</span></td>
                </tr>
                <tr class="rnt-plan-table__row--alt">
                  <th class="rnt-plan-table__label">カメラ4台＋レコーダー1台</th>
                  <td class="rnt-plan-table__price"><strong>14,250円</strong><span class="rnt-plan-table__unit">/月</span></td>
                </tr>
              </tbody>
            </table>

            <p class="rnt-plan-note">※モニターレンタルオプション：上記月額費用に+1,000円でご利用いただけます。</p>

            <table class="rnt-plan-table rnt-plan-table--cost">
              <thead>
                <tr>
                  <th class="rnt-plan-table__head-empty"></th>
                  <th>カメラ1台</th>
                  <th>カメラ2台</th>
                  <th>カメラ3台</th>
                  <th>カメラ4台</th>
                </tr>
              </thead>
              <tbody>
                <tr class="rnt-plan-table__row--alt">
                  <td class="rnt-plan-table__row-head">工事初期費用</td>
                  <td>85,000円</td>
                  <td>95,000円</td>
                  <td>105,000円</td>
                  <td>115,000円</td>
                </tr>
                <tr>
                  <td class="rnt-plan-table__row-head">撤去費用</td>
                  <td colspan="4" class="rnt-plan-table__center">0円</td>
                </tr>
              </tbody>
            </table>

            <div class="rnt-plan-example">
              <p class="rnt-plan-example__title">※ロングプランカメラ1台のお支払い例</p>
              <p class="rnt-plan-example__text">1回目：月額費用9,000円+工事初期費用85,000円＝94,000円<br>2回目以降：月額費用9,000円</p>
            </div>
          </div>

          <!-- ── ロングプラン ── -->
          <div
            class="rnt-plan-tabs__panel"
            id="rnt-tab-long"
            role="tabpanel"
            aria-labelledby="rnt-tab-long"
          >
            <table class="rnt-plan-table rnt-plan-table--price">
              <tbody>
                <tr>
                  <th class="rnt-plan-table__label">カメラ1台＋レコーダー1台</th>
                  <td class="rnt-plan-table__price"><strong>9,000円</strong><span class="rnt-plan-table__unit">/月</span></td>
                </tr>
                <tr class="rnt-plan-table__row--alt">
                  <th class="rnt-plan-table__label">カメラ2台＋レコーダー1台</th>
                  <td class="rnt-plan-table__price"><strong>10,000円</strong><span class="rnt-plan-table__unit">/月</span></td>
                </tr>
                <tr>
                  <th class="rnt-plan-table__label">カメラ3台＋レコーダー1台</th>
                  <td class="rnt-plan-table__price"><strong>11,000円</strong><span class="rnt-plan-table__unit">/月</span></td>
                </tr>
                <tr class="rnt-plan-table__row--alt">
                  <th class="rnt-plan-table__label">カメラ4台＋レコーダー1台</th>
                  <td class="rnt-plan-table__price"><strong>12,000円</strong><span class="rnt-plan-table__unit">/月</span></td>
                </tr>
              </tbody>
            </table>

            <p class="rnt-plan-note">※モニターレンタルオプション：上記月額費用に+1,000円でご利用いただけます。</p>

            <table class="rnt-plan-table rnt-plan-table--cost">
              <thead>
                <tr>
                  <th class="rnt-plan-table__head-empty"></th>
                  <th>カメラ1台</th>
                  <th>カメラ2台</th>
                  <th>カメラ3台</th>
                  <th>カメラ4台</th>
                </tr>
              </thead>
              <tbody>
                <tr class="rnt-plan-table__row--alt">
                  <td class="rnt-plan-table__row-head">工事初期費用</td>
                  <td>85,000円</td>
                  <td>95,000円</td>
                  <td>105,000円</td>
                  <td>115,000円</td>
                </tr>
                <tr>
                  <td class="rnt-plan-table__row-head">撤去費用</td>
                  <td colspan="4" class="rnt-plan-table__center">0円</td>
                </tr>
              </tbody>
            </table>

            <div class="rnt-plan-example">
              <p class="rnt-plan-example__title">※ロングプランカメラ1台のお支払い例</p>
              <p class="rnt-plan-example__text">1回目：月額費用9,000円+工事初期費用85,000円＝94,000円<br>2回目以降：月額費用9,000円</p>
            </div>
          </div>

        </div>
        <!-- // tabs panels -->

      </div>
      <!-- // rnt-plan-tabs -->

      <!-- ── TOPに戻るボタン ─────────────────── -->
      <div class="rnt-plan__back">
        <a href="<?php echo esc_url( home_url( '/camera-rental/' ) ); ?>" class="btn-yellow">TOPに戻る</a>
      </div>

    </div>
    <!-- // l-content -->
  </div>
  <!-- // l-wrap -->
</section>
<!-- // rnt-plan -->

<script>
(function () {
  var tabs    = document.querySelectorAll('.rnt-plan-tabs__tab');
  var panels  = document.querySelectorAll('.rnt-plan-tabs__panel');

  tabs.forEach(function (tab) {
    tab.addEventListener('click', function () {
      var target = tab.dataset.tab;

      tabs.forEach(function (t) {
        t.classList.remove('is-active');
        t.setAttribute('aria-selected', 'false');
      });
      panels.forEach(function (p) { p.classList.remove('is-active'); });

      tab.classList.add('is-active');
      tab.setAttribute('aria-selected', 'true');
      document.getElementById('rnt-tab-' + target).classList.add('is-active');
    });
  });
}());
</script>
