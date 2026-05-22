<?php /* rental: トップページ */ ?>

<!-- ========================================================
  ヒーロー
======================================================== -->
<section class="crt-hero">
  <picture>
    <source
      media="(max-width: 640px)"
      srcset="<?php echo esc_url( get_template_directory_uri() ); ?>/common/images/rental/top/img_hero-sp.png"
    >
    <img
      src="<?php echo esc_url( get_template_directory_uri() ); ?>/common/images/rental/top/img_hero-pc.png"
      alt="防犯カメラレンタルサービス"
      class="crt-hero__img"
      fetchpriority="high"
      decoding="async"
    >
  </picture>
</section>

<!-- ========================================================
  お悩み
======================================================== -->
<section class="crt-problem">
  <div class="l-wrap">
    <picture>
      <source
        media="(max-width: 640px)"
        srcset="<?php echo esc_url( get_template_directory_uri() ); ?>/common/images/rental/top/img_problem-sp.png"
      >
      <img
        src="<?php echo esc_url( get_template_directory_uri() ); ?>/common/images/rental/top/img_problem-pc.png"
        alt="防犯カメラに関するお悩み"
        class="crt-problem__img"
        loading="lazy"
        decoding="async"
      >
    </picture>
  </div>
</section>

<!-- ========================================================
  課題解決
======================================================== -->
<section class="crt-solution">
  <div class="crt-solution__inner">
    <p class="crt-solution__lead">そんな企業様へ！！</p>
    <p class="crt-solution__text">
      <span class="crt-solution__chunk"><span class="crt-solution__accent">1ヶ月9,000円〜</span>ご利用いただける、</span><span class="crt-solution__chunk"><span class="crt-solution__accent">防犯カメラレンタルプラン</span>をご用意しました。</span>
    </p>
    <p class="crt-solution__text">設置から撤去までプロが行いますので、安心してご利用ください。</p>
  </div>
</section>

<!-- ========================================================
  レンタル機器
======================================================== -->
<section class="crt-equipment">
  <div class="l-wrap">
    <div class="crt-section-head">
      <h2 class="crt-section-head__title">レンタル機器</h2>
    </div>
    <div class="crt-equipment__grid">

      <div class="crt-equipment__card">
        <div class="crt-equipment__card-head">
          <h3 class="crt-equipment__card-title">屋外対応赤外線付きカメラ</h3>
        </div>
        <div class="crt-equipment__card-img">
          <img
            src="http://3rd-eyes.harmornia.com/wp-content/uploads/2026/05/rental-camera_01.png"
            alt="屋外対応赤外線付きカメラ"
            loading="lazy"
            decoding="async"
          >
        </div>
        <p class="crt-equipment__card-desc">SHARP製CCD搭載 赤外線暗視機能付きの屋外設置対応カメラです。</p>
      </div>

      <div class="crt-equipment__card">
        <div class="crt-equipment__card-head">
          <h3 class="crt-equipment__card-title">H.264デジタルレコーダー</h3>
        </div>
        <div class="crt-equipment__card-img">
          <img
            src="http://3rd-eyes.harmornia.com/wp-content/uploads/2026/05/rental-recorder_01.png"
            alt="H.264デジタルレコーダー"
            loading="lazy"
            decoding="async"
          >
        </div>
        <p class="crt-equipment__card-desc">HDD500GB カメラ１台で約14日録画</p>
      </div>

      <div class="crt-equipment__card">
        <div class="crt-equipment__card-head">
          <h3 class="crt-equipment__card-title">オプション　モニター</h3>
        </div>
        <div class="crt-equipment__card-img">
          <img
            src="http://3rd-eyes.harmornia.com/wp-content/uploads/2026/05/rental-monitor_01.png"
            alt="オプション モニター"
            loading="lazy"
            decoding="async"
          >
        </div>
        <p class="crt-equipment__card-desc">映像をリアルタイムに確認ができるため、バックアップをとって見るよりも便利です。</p>
      </div>

    </div><!-- /.crt-equipment__grid -->

    <div class="crt-equipment__footer">
      <a href="<?php echo esc_url( home_url( '/camera-rental/equipment/' ) ); ?>" class="btn-yellow">
        詳しくはこちら
      </a>
    </div>

  </div>
</section>

<!-- ========================================================
  選べる料金プラン
======================================================== -->
<section class="crt-plan">
  <div class="l-wrap">
    <div class="crt-section-head">
      <h2 class="crt-section-head__title">選べる料金プラン</h2>
    </div>

    <div class="crt-plan__set">
      <div class="crt-plan__set-images">
        <h4 class="crt-plan__set-images-title">セット例</h4>
        <figure class="crt-plan__set-fig">
          <img src="http://3rd-eyes.harmornia.com/wp-content/uploads/2026/05/rental-camera_01.png" alt="アナログカメラ" loading="lazy" decoding="async">
          <figcaption>アナログカメラ</figcaption>
        </figure>
        <span class="crt-plan__set-plus">＋</span>
        <figure class="crt-plan__set-fig">
          <img src="http://3rd-eyes.harmornia.com/wp-content/uploads/2026/05/rental-recorder_01.png" alt="レコーダー" loading="lazy" decoding="async">
          <figcaption>レコーダー</figcaption>
        </figure>
      </div>
      <ul class="crt-plan__set-notes">
        <li>カメラ１台から４台までお選びいただけます。<br><small>（5台以上ご希望の際は別途ご相談ください）</small></li>
        <li>ご使用のモニターにVGAケーブルが使用できれば、モニターに映すことができます。<small>（別途VGAケーブルはご用意ください）</small></li>
      </ul>
    </div>

    <div class="crt-plan__cards">

      <div class="crt-plan__card crt-plan__card--trial">
        <div class="crt-plan__card-head">
          <p class="crt-plan__card-name">トライアルプラン</p>
          <p class="crt-plan__card-period">1か月</p>
        </div>
        <div class="crt-plan__card-body">
          <p class="crt-plan__card-set">カメラ1台＋レコーダー1台</p>
          <p class="crt-plan__card-price"><span class="crt-plan__card-price-num">13,500</span>円<span class="crt-plan__card-price-unit">/月</span></p>
        </div>
      </div>

      <div class="crt-plan__card crt-plan__card--middle">
        <div class="crt-plan__card-head">
          <p class="crt-plan__card-name">ミドルプラン</p>
          <p class="crt-plan__card-period">〜6か月</p>
        </div>
        <div class="crt-plan__card-body">
          <p class="crt-plan__card-set">カメラ1台＋レコーダー1台</p>
          <p class="crt-plan__card-price"><span class="crt-plan__card-price-num">11,250</span>円<span class="crt-plan__card-price-unit">/月</span></p>
          <p class="crt-plan__card-discount">（1か月あたり -2,250円）</p>
        </div>
      </div>

      <div class="crt-plan__card crt-plan__card--long">
        <div class="crt-plan__card-head">
          <p class="crt-plan__card-name">ロングプラン</p>
          <p class="crt-plan__card-period">6か月〜</p>
        </div>
        <div class="crt-plan__card-body">
          <p class="crt-plan__card-set">カメラ1台＋レコーダー1台</p>
          <p class="crt-plan__card-price"><span class="crt-plan__card-price-num">9,000</span>円<span class="crt-plan__card-price-unit">/月</span></p>
          <p class="crt-plan__card-discount">（1か月あたり -4,500円）</p>
        </div>
      </div>

    </div><!-- /.crt-plan__cards -->

    <p class="crt-plan__note">※初期費用（工事初期費用・撤去費用）、オプションは含まれておりません。</p>

    <div class="crt-plan__footer">
      <a href="<?php echo esc_url( home_url( '/camera-rental/plan/' ) ); ?>" class="btn-yellow">
        詳しくはこちら
      </a>
    </div>

  </div>
</section>

<!-- ========================================================
  設置事例
======================================================== -->
<section class="crt-works">
  <div class="l-wrap">
    <div class="crt-section-head">
      <h2 class="crt-section-head__title">設置事例</h2>
    </div>
    <div class="crt-works__grid">

      <div class="crt-works__card">
        <div class="crt-works__card-head">
          <h3 class="crt-works__card-title">マンション</h3>
        </div>
        <div class="crt-works__card-body">
          <div class="crt-works__card-img">
            <img
              src="http://3rd-eyes.harmornia.com/wp-content/uploads/2026/05/rental-case_apartment.png"
              alt="マンションへの設置事例"
              loading="lazy"
              decoding="async"
            >
          </div>
          <div class="crt-works__card-info">
            <p class="crt-works__card-label">設置例</p>
            <ul class="crt-works__card-list">
              <li>出入り口</li>
              <li>EV周辺</li>
              <li>自転車置き場</li>
              <li>駐車場</li>
              <li>ゴミ置き場</li>
              <li>非常階段周辺など</li>
            </ul>
          </div>
        </div>
      </div>

      <div class="crt-works__card">
        <div class="crt-works__card-head">
          <h3 class="crt-works__card-title">工場・倉庫</h3>
        </div>
        <div class="crt-works__card-body">
          <div class="crt-works__card-img">
            <img
              src="http://3rd-eyes.harmornia.com/wp-content/uploads/2026/05/rental-case_factory.png"
              alt="工場・倉庫への設置事例"
              loading="lazy"
              decoding="async"
            >
          </div>
          <div class="crt-works__card-info">
            <p class="crt-works__card-label">設置例</p>
            <ul class="crt-works__card-list">
              <li>生産ラインでの事故や不正</li>
              <li>車両の出入り</li>
              <li>搬入口など</li>
            </ul>
          </div>
        </div>
      </div>

      <div class="crt-works__card">
        <div class="crt-works__card-head">
          <h3 class="crt-works__card-title">飲食店</h3>
        </div>
        <div class="crt-works__card-body">
          <div class="crt-works__card-img">
            <img
              src="http://3rd-eyes.harmornia.com/wp-content/uploads/2026/05/rental-case_restaurant.png"
              alt="飲食店への設置事例"
              loading="lazy"
              decoding="async"
            >
          </div>
          <div class="crt-works__card-info">
            <p class="crt-works__card-label">設置例</p>
            <ul class="crt-works__card-list">
              <li>レジ周辺</li>
              <li>厨房</li>
              <li>店舗全体</li>
              <li>裏口など</li>
            </ul>
          </div>
        </div>
      </div>

      <div class="crt-works__card">
        <div class="crt-works__card-head">
          <h3 class="crt-works__card-title">オフィス</h3>
        </div>
        <div class="crt-works__card-body">
          <div class="crt-works__card-img">
            <img
              src="http://3rd-eyes.harmornia.com/wp-content/uploads/2026/05/rental-case_office.png"
              alt="オフィスへの設置事例"
              loading="lazy"
              decoding="async"
            >
          </div>
          <div class="crt-works__card-info">
            <p class="crt-works__card-label">設置例</p>
            <ul class="crt-works__card-list">
              <li>金庫</li>
              <li>入り口など</li>
            </ul>
          </div>
        </div>
      </div>

    </div><!-- /.crt-works__grid -->

    <div class="crt-works__footer">
      <a href="<?php echo esc_url( home_url( '/camera-rental/case/' ) ); ?>" class="btn-yellow">
        詳しくはこちら
      </a>
    </div>

  </div>
</section>

<!-- ========================================================
  ご利用までの流れ
======================================================== -->
<section class="crt-flow">
  <div class="l-wrap">
    <div class="crt-section-head">
      <h2 class="crt-section-head__title">ご利用までの流れ</h2>
    </div>
    <ol class="crt-flow__list l-article">

      <li class="crt-flow__item">
        <div class="crt-flow__marker"></div>
        <div class="crt-flow__content">
          <p class="crt-flow__step">STEP<span class="crt-flow__step-num">01</span></p>
          <h3 class="crt-flow__title">希望の台数と期間を選ぶ</h3>
          <p class="crt-flow__desc">設置したいカメラの台数とレンタルをしたい期間をお選びください。</p>
        </div>
      </li>

      <li class="crt-flow__item">
        <div class="crt-flow__marker"></div>
        <div class="crt-flow__content">
          <p class="crt-flow__step">STEP<span class="crt-flow__step-num">02</span></p>
          <h3 class="crt-flow__title">申し込み欄を記入</h3>
          <p class="crt-flow__desc">レンタルのお申込みフォームから必要な情報をご入力ください。</p>
        </div>
      </li>

      <li class="crt-flow__item">
        <div class="crt-flow__marker"></div>
        <div class="crt-flow__content">
          <p class="crt-flow__step">STEP<span class="crt-flow__step-num">03</span></p>
          <h3 class="crt-flow__title">弊社よりご返答</h3>
          <p class="crt-flow__desc">弊社より、詳しい約款・申込書を送らせていただきます。<br>サインをいただきメールかFAXにてご返送ください。</p>
        </div>
      </li>

      <li class="crt-flow__item">
        <div class="crt-flow__marker"></div>
        <div class="crt-flow__content">
          <p class="crt-flow__step">STEP<span class="crt-flow__step-num">04</span></p>
          <h3 class="crt-flow__title">工事日程調整</h3>
          <p class="crt-flow__desc">工事の日程を調整いたします。</p>
        </div>
      </li>

      <li class="crt-flow__item">
        <div class="crt-flow__marker"></div>
        <div class="crt-flow__content">
          <p class="crt-flow__step">STEP<span class="crt-flow__step-num">05</span></p>
          <h3 class="crt-flow__title">設置工事</h3>
          <p class="crt-flow__desc">設置をして完了です。</p>
        </div>
      </li>

    </ol>
  </div>
</section>

<!-- ========================================================
  ご契約にあたって
======================================================== -->
<section class="crt-contract">
  <div class="l-wrap">
    <div class="crt-section-head">
      <h2 class="crt-section-head__title">ご契約にあたって</h2>
    </div>
    <div class="crt-contract__list l-content">

      <div class="crt-contract__item">
        <div class="crt-contract__item-head">
          <span class="crt-contract__item-label">▼お申込みの流れ</span>
        </div>
        <div class="crt-contract__item-body">
          <img src="<?php echo esc_url( get_template_directory_uri() ); ?>/common/images/rental/icon/icon_form.png" alt="" class="crt-contract__icon" loading="lazy" decoding="async">
          <p class="crt-contract__text">レンタルのお申込みフォームよりご注文ください。<br>お問い合わせが完了し次第弊社より、ご連絡いたします。</p>
        </div>
      </div>

      <div class="crt-contract__item">
        <div class="crt-contract__item-head">
          <span class="crt-contract__item-label">▼お支払</span>
        </div>
        <div class="crt-contract__item-body">
          <img src="<?php echo esc_url( get_template_directory_uri() ); ?>/common/images/rental/icon/icon_money.png" alt="" class="crt-contract__icon" loading="lazy" decoding="async">
          <p class="crt-contract__text">代金は前払いになりますので、弊社指定の口座へお振込みください。（※お振込み手数料はお客様でご負担ください）<br>お振込み確認後、工事日程を調整させていただきます。</p>
        </div>
      </div>

      <div class="crt-contract__item">
        <div class="crt-contract__item-head">
          <span class="crt-contract__item-label">▼設置工事・撤去</span>
        </div>
        <div class="crt-contract__item-body">
          <img src="<?php echo esc_url( get_template_directory_uri() ); ?>/common/images/rental/icon/icon_construction.png" alt="" class="crt-contract__icon" loading="lazy" decoding="async">
          <p class="crt-contract__text">弊社の担当者が実際にお伺いし、施工させていただきます。<br>撤去費用はかかりませんのでおまかせください。</p>
        </div>
      </div>

      <div class="crt-contract__item">
        <div class="crt-contract__item-head">
          <span class="crt-contract__item-label">▼破損・故障</span>
        </div>
        <div class="crt-contract__item-body">
          <img src="<?php echo esc_url( get_template_directory_uri() ); ?>/common/images/rental/icon/icon_repair.png" alt="" class="crt-contract__icon" loading="lazy" decoding="async">
          <p class="crt-contract__text">故意に破損されたものを除き、新しいカメラと交換いたします。</p>
        </div>
      </div>

      <div class="crt-contract__item">
        <div class="crt-contract__item-head">
          <span class="crt-contract__item-label">▼設置位置の確認</span>
        </div>
        <div class="crt-contract__item-body">
          <img src="<?php echo esc_url( get_template_directory_uri() ); ?>/common/images/rental/icon/icon_confirm.png" alt="" class="crt-contract__icon" loading="lazy" decoding="async">
          <p class="crt-contract__text">カメラのケーブルは最大17.5Mです。<br>DVRを設置する場所からカメラまでの距離が17.5Mを超える場合は、弊社でケーブルをご用意できます（別料金）<br>設置の際に壁に穴をあけますので差支えない場所、またはマンションなどオーナー様の許可が必要な場所は事前にご確認をお願いいたします。</p>
        </div>
      </div>

      <div class="crt-contract__item">
        <div class="crt-contract__item-head">
          <span class="crt-contract__item-label">▼契約期間の変更</span>
        </div>
        <div class="crt-contract__item-body">
          <img src="<?php echo esc_url( get_template_directory_uri() ); ?>/common/images/rental/icon/icon_contact.png" alt="" class="crt-contract__icon" loading="lazy" decoding="async">
          <p class="crt-contract__text">事前に弊社へご連絡ください。</p>
        </div>
      </div>

    </div><!-- /.crt-contract__list -->
  </div>
</section>

<!-- ========================================================
  よくある質問
======================================================== -->
<section class="crt-faq">
  <div class="l-wrap">
    <div class="crt-section-head">
      <h2 class="crt-section-head__title">よくある質問</h2>
    </div>
    <div class="crt-faq__list l-content">

      <div class="crt-faq__item">
        <div class="crt-faq__q">
          <span class="crt-faq__badge crt-faq__badge--q">Q</span>
          <p class="crt-faq__q-text">レンタル期間はいつまででしょうか</p>
          <span class="crt-faq__arrow">▼</span>
        </div>
        <div class="crt-faq__a">
          <span class="crt-faq__badge crt-faq__badge--a">A</span>
          <p class="crt-faq__a-text">最短１カ月となります。<br>月単位で自動更新となり、長期でレンタルされると月額費用がお安くなります。<br>5年以上レンタルをご検討される場合はリースや割賦をお勧めします。</p>
        </div>
      </div>

      <div class="crt-faq__item">
        <div class="crt-faq__q">
          <span class="crt-faq__badge crt-faq__badge--q">Q</span>
          <p class="crt-faq__q-text">故障した場合はどうしたらいいでしょうか？</p>
          <span class="crt-faq__arrow">▼</span>
        </div>
        <div class="crt-faq__a">
          <span class="crt-faq__badge crt-faq__badge--a">A</span>
          <p class="crt-faq__a-text">故意な破損、紛失以外は正常なものと交換いたします。</p>
        </div>
      </div>

      <div class="crt-faq__item">
        <div class="crt-faq__q">
          <span class="crt-faq__badge crt-faq__badge--q">Q</span>
          <p class="crt-faq__q-text">支払方法は？</p>
          <span class="crt-faq__arrow">▼</span>
        </div>
        <div class="crt-faq__a">
          <span class="crt-faq__badge crt-faq__badge--a">A</span>
          <p class="crt-faq__a-text">事前の銀行振り込みとなります。<br>お振込み手数料はお客様でご負担いただきますようお願いいたします。</p>
        </div>
      </div>

      <div class="crt-faq__item">
        <div class="crt-faq__q">
          <span class="crt-faq__badge crt-faq__badge--q">Q</span>
          <p class="crt-faq__q-text">買い取りはできますか？</p>
          <span class="crt-faq__arrow">▼</span>
        </div>
        <div class="crt-faq__a">
          <span class="crt-faq__badge crt-faq__badge--a">A</span>
          <p class="crt-faq__a-text">レンタル機器の販売は行っておりませんが、ご購入ご希望の場合は弊社で販売・施工を行っておりますので、ご相談ください。</p>
        </div>
      </div>

    </div><!-- /.crt-faq__list -->

    <div class="crt-faq__footer">
      <a href="<?php echo esc_url( home_url( '/camera-rental/faq/' ) ); ?>" class="btn-yellow">
        詳しくはこちら
      </a>
    </div>

  </div>
</section>

<script>
(function () {
  var faqItems = document.querySelectorAll('.crt-faq__item');

  faqItems.forEach(function (item) {
    var qElement = item.querySelector('.crt-faq__q');
    var aElement = item.querySelector('.crt-faq__a');
    var arrow = item.querySelector('.crt-faq__arrow');

    if (qElement && aElement && arrow) {
      // Initially hide answers with height + padding animation
      aElement.style.maxHeight = '0';
      aElement.style.overflow = 'hidden';
      aElement.style.paddingTop = '0';
      aElement.style.paddingBottom = '0';
      aElement.style.transition = 'max-height 0.3s ease-out, padding 0.3s ease-out';
      arrow.style.transform = 'rotate(0deg)';
      arrow.style.transition = 'transform 0.3s ease';

      qElement.addEventListener('click', function () {
        var isOpen = aElement.style.maxHeight !== '0px' && aElement.style.maxHeight !== '';

        if (isOpen) {
          aElement.style.maxHeight = '0';
          aElement.style.paddingTop = '0';
          aElement.style.paddingBottom = '0';
          arrow.style.transform = 'rotate(0deg)';
        } else {
          aElement.style.paddingTop = '16px';
          aElement.style.paddingBottom = '16px';
          aElement.style.maxHeight = '600px';
          arrow.style.transform = 'rotate(180deg)';
        }
      });

      // Add cursor pointer to question elements
      qElement.style.cursor = 'pointer';
    }
  });
}());
</script>

<!-- ========================================================
  CTAセクション（各ページ共通）
======================================================== -->
<section class="rental-contact-cta">
  <div class="rental-contact-cta__inner">
    <div class="rental-contact-cta__btns">
      <a href="<?php echo esc_url( home_url( '/camera-rental/contact/' ) ); ?>" class="rental-contact-cta__btn">
        レンタルのお申込み
      </a>
      <a href="<?php echo esc_url( home_url( '/camera-rental/contact/' ) ); ?>" class="rental-contact-cta__btn">
        ご質問・お問い合わせ
      </a>
    </div>
    <div class="rental-contact-cta__phone">
      <p class="rental-contact-cta__phone-label">電話でのお問い合わせ</p>
      <div class="rental-contact-cta__phone-row">
        <a href="tel:05054457688" class="rental-contact-cta__tel">050-5445-7688</a>
        <span class="rental-contact-cta__hours">平日9:00-18:00（土日祝除く）</span>
      </div>
    </div>
  </div>
</section>

<!-- ========================================================
  プライバシーポリシー
======================================================== -->
<section class="crt-privacy">
  <div class="l-wrap">
    <div class="crt-section-head">
      <h2 class="crt-section-head__title">プライバシーポリシー</h2>
    </div>
    <div class="crt-privacy__body l-article">

      <div class="crt-privacy__block">
        <h3 class="crt-privacy__heading">個人情報の利用目的について</h3>
        <p class="crt-privacy__text">ご提供いただいた個人情報は、株式会社サードアイズ(以下、当社)が、サービスをご提供する過程において、お客様の個人情報に接しております。個人情報の利用目的は以下の通りです。</p>
        <ul class="crt-privacy__list">
          <li>お客様からのお問合わせへの対応</li>
        </ul>
      </div>

      <div class="crt-privacy__block">
        <h3 class="crt-privacy__heading">個人情報の定義</h3>
        <p class="crt-privacy__text">当社がお客様から収集させていただく個人情報とは、氏名・住所・会社名・メールアドレス・電話番号・FAX番号などの個人を特定できる情報であると認識しております。</p>
        <ul class="crt-privacy__list">
          <li>収集範囲は、目的を達成するための必要最低限とし、取扱いに関しましては、個人情報保護関連の法令および社内諸規定に遵守します。</li>
        </ul>
      </div>

      <div class="crt-privacy__block">
        <h3 class="crt-privacy__heading">個人情報の第三者への開示</h3>
        <p class="crt-privacy__text">当社が収集したお客様の個人情報は、原則として第三者に開示・提供をすることはいたしません。但し、以下のような場合、個人情報の開示をできるものとします。</p>
        <ul class="crt-privacy__list">
          <li>お客様の同意をいただいている場合</li>
          <li>法令により開示・提供義務が定められている場合</li>
          <li>個人と識別することのできない情報</li>
        </ul>
      </div>

      <div class="crt-privacy__block">
        <h3 class="crt-privacy__heading">各種アクセスログの取扱い</h3>
        <p class="crt-privacy__text">当社は、お客様が当社のサイトにアクセスした際の情報をログとして自動的に収集しています。このログは、利用状況の把握および統計データの分析の為に利用しており、お客様の承諾を得ずに個人情報として利用することはいたしません。</p>
      </div>

      <div class="crt-privacy__block">
        <h3 class="crt-privacy__heading">個人情報保護方針の改正</h3>
        <p class="crt-privacy__text">当社は、個人情報保護方針を適宜見直し、改定していきます。また事前に予告なく改正することがあります。利用者の方へはその都度ご連絡いたしかねますので、ご利用の際には本ページの最新情報をご参照ください。</p>
      </div>

    </div><!-- /.crt-privacy__body -->
  </div>
</section>