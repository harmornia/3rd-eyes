<?php /* rental: レンタルのお申込み */ ?>

<section class="rnt-apply">

  <!-- SVGフィルター：アクティブステップのネイビーアウトライン -->
  <svg width="0" height="0" style="position:absolute;overflow:hidden" aria-hidden="true">
    <defs>
      <filter id="rnt-chevron-border"
              color-interpolation-filters="sRGB"
              x="-4%" y="-20%"
              width="108%" height="140%">
        <feMorphology operator="dilate" in="SourceAlpha" radius="3" result="expanded"/>
        <feFlood flood-color="#174082" result="navy"/>
        <feComposite in="navy" in2="expanded" operator="in" result="border"/>
        <feMerge>
          <feMergeNode in="border"/>
          <feMergeNode in="SourceGraphic"/>
        </feMerge>
      </filter>
    </defs>
  </svg>

  <!-- ── ステータスバー＋文言エリア（白背景） ── -->
  <div class="rnt-apply__header">
    <div class="l-wrap">
      <div class="l-content">

        <!-- ステータスバー -->
        <nav class="rnt-apply-steps" aria-label="お申込みステップ">

          <div class="rnt-apply-steps__item is-active" aria-current="step">
            <div class="rnt-apply-steps__inner">
              <span class="rnt-apply-steps__label">STEP1</span>
              <span class="rnt-apply-steps__name">お申込み情報入力</span>
            </div>
          </div>

          <div class="rnt-apply-steps__item" aria-current="false">
            <div class="rnt-apply-steps__inner">
              <span class="rnt-apply-steps__label">STEP2</span>
              <span class="rnt-apply-steps__name">お申込み情報ご確認</span>
            </div>
          </div>

          <div class="rnt-apply-steps__item" aria-current="false">
            <div class="rnt-apply-steps__inner">
              <span class="rnt-apply-steps__label">STEP3</span>
              <span class="rnt-apply-steps__name">お申込み情報完了</span>
            </div>
          </div>

        </nav>
        <!-- // rnt-apply-steps -->

      </div><!-- // l-content -->
    </div><!-- // l-wrap -->

  </div><!-- // rnt-apply__header -->

  <!-- ======================================================
    STEP1: 入力画面
  ====================================================== -->
  <div class="rnt-apply-body" id="step-input">

    <!-- 文言エリア（白背景・STEP1のみ） -->
    <div class="l-wrap">
      <div class="l-article">
        <div class="rnt-apply__notice">

          <p class="rnt-apply__notice-lead">必ず下記の注意事項をご確認のうえ、メール送信してください。</p>

          <h2 class="rnt-apply__notice-heading">■お問い合わせいただく前の注意事項</h2>

          <p class="rnt-apply__notice-text">
            個人情報の取り扱いについては、当社の個人情報保護についてをご参照ください。<br>
            また、ご契約についての注意事項をご参照のうえお申込みいただきますよう、お願い申し上げます。
          </p>

          <p class="rnt-apply__notice-text">
            <span class="rnt-apply-form__required">必須</span>
            は、ご記入必須項目です。必ずご記入してください。
          </p>

          <p class="rnt-apply__notice-note">※注1 設置は5営業日のみとなっております。ご了承ください。</p>

        </div><!-- // rnt-apply__notice -->
      </div><!-- // l-article -->
    </div><!-- // l-wrap -->

    <form class="rnt-apply-form" action="#" method="post" novalidate>

      <!-- ── お客様情報 ─────────────────────── -->
      <div class="rnt-apply-form__block">
        <div class="l-wrap">
          <div class="l-article">

            <div class="rnt-apply-form__block-title">お客様情報記入欄</div>

            <div class="rnt-apply-form__row">
              <div class="rnt-apply-form__label">
                会社名
                <span class="rnt-apply-form__required">必須</span>
              </div>
              <div class="rnt-apply-form__field">
                <input type="text" name="company" class="rnt-apply-form__input" autocomplete="organization">
              </div>
            </div>

            <div class="rnt-apply-form__row">
              <div class="rnt-apply-form__label">
                担当者名
                <span class="rnt-apply-form__required">必須</span>
              </div>
              <div class="rnt-apply-form__field">
                <input type="text" name="name" class="rnt-apply-form__input" autocomplete="name">
              </div>
            </div>

            <div class="rnt-apply-form__row">
              <div class="rnt-apply-form__label">
                電話番号(ハイフンなし)
                <span class="rnt-apply-form__required">必須</span>
              </div>
              <div class="rnt-apply-form__field">
                <input type="tel" name="tel" class="rnt-apply-form__input" autocomplete="tel-national">
              </div>
            </div>

            <div class="rnt-apply-form__row">
              <div class="rnt-apply-form__label">FAX番号(ハイフンなし)</div>
              <div class="rnt-apply-form__field">
                <input type="tel" name="fax" class="rnt-apply-form__input">
              </div>
            </div>

            <div class="rnt-apply-form__row">
              <div class="rnt-apply-form__label">メールアドレス(半角)</div>
              <div class="rnt-apply-form__field">
                <input type="email" name="email" class="rnt-apply-form__input" autocomplete="email">
              </div>
            </div>

            <div class="rnt-apply-form__row">
              <div class="rnt-apply-form__label">
                ご連絡方法
                <span class="rnt-apply-form__required">必須</span>
              </div>
              <div class="rnt-apply-form__field rnt-apply-form__field--inline">
                <label class="rnt-apply-form__radio">
                  <input type="radio" name="contact_method" value="email"> メール
                </label>
                <label class="rnt-apply-form__radio">
                  <input type="radio" name="contact_method" value="fax"> FAX
                </label>
              </div>
            </div>

          </div><!-- // l-article -->
        </div><!-- // l-wrap -->

      </div>
      <!-- // お客様情報 -->

      <!-- ── レンタルカメラ設置 詳細 ────────── -->
      <div class="rnt-apply-form__block">
        <div class="l-wrap">
          <div class="l-article">

            <div class="rnt-apply-form__block-title">レンタルカメラ設置　詳細記入欄</div>

            <div class="rnt-apply-form__row">
              <div class="rnt-apply-form__label">
                設置場所
                <span class="rnt-apply-form__required">必須</span>
              </div>
              <div class="rnt-apply-form__field">
                <input type="text" name="location" class="rnt-apply-form__input">
              </div>
            </div>

            <div class="rnt-apply-form__row">
              <div class="rnt-apply-form__label">
                郵便番号
                <span class="rnt-apply-form__required">必須</span>
              </div>
              <div class="rnt-apply-form__field">
                <input type="text" name="zip" class="rnt-apply-form__input" autocomplete="postal-code">
              </div>
            </div>

            <div class="rnt-apply-form__row">
              <div class="rnt-apply-form__label">都道府県</div>
              <div class="rnt-apply-form__field">
                <input type="text" name="prefecture" class="rnt-apply-form__input" autocomplete="address-level1">
              </div>
            </div>

            <div class="rnt-apply-form__row">
              <div class="rnt-apply-form__label">以降の住所</div>
              <div class="rnt-apply-form__field">
                <input type="text" name="address" class="rnt-apply-form__input" autocomplete="address-line1">
              </div>
            </div>

            <div class="rnt-apply-form__row">
              <div class="rnt-apply-form__label">設置場所の電話番号(ハイフンなし)</div>
              <div class="rnt-apply-form__field">
                <input type="tel" name="location_tel" class="rnt-apply-form__input">
              </div>
            </div>

            <div class="rnt-apply-form__row">
              <div class="rnt-apply-form__label">
                プラン(利用期間)
                <span class="rnt-apply-form__required">必須</span>
              </div>
              <div class="rnt-apply-form__field">
                <label class="rnt-apply-form__radio">
                  <input type="radio" name="plan" value="trial"> トライアルプラン(1か月)
                </label>
                <label class="rnt-apply-form__radio">
                  <input type="radio" name="plan" value="middle"> ミドルプラン(〜6か月)
                </label>
                <label class="rnt-apply-form__radio">
                  <input type="radio" name="plan" value="long"> ロングプラン(6か月〜)
                </label>
              </div>
            </div>

            <div class="rnt-apply-form__row">
              <div class="rnt-apply-form__label">
                利用台数
                <span class="rnt-apply-form__required">必須</span>
              </div>
              <div class="rnt-apply-form__field">
                <label class="rnt-apply-form__radio">
                  <input type="radio" name="quantity" value="1"> カメラ1台＋レコーダー1台
                </label>
                <label class="rnt-apply-form__radio">
                  <input type="radio" name="quantity" value="2"> カメラ2台＋レコーダー1台
                </label>
                <label class="rnt-apply-form__radio">
                  <input type="radio" name="quantity" value="3"> カメラ3台＋レコーダー1台
                </label>
                <label class="rnt-apply-form__radio">
                  <input type="radio" name="quantity" value="4"> カメラ4台＋レコーダー1台
                </label>
              </div>
            </div>

            <div class="rnt-apply-form__row">
              <div class="rnt-apply-form__label">モニターオプション</div>
              <div class="rnt-apply-form__field">
                <label class="rnt-apply-form__checkbox">
                  <input type="checkbox" name="monitor" value="1"> モニターの利用を希望
                </label>
              </div>
            </div>

            <div class="rnt-apply-form__row">
              <div class="rnt-apply-form__label">設置希望日(※注1)</div>
              <div class="rnt-apply-form__field">
                <div class="rnt-apply-form__date-row">
                  <span class="rnt-apply-form__date-label">第1希望日：</span>
                  <input type="date" name="date1" class="rnt-apply-form__input rnt-apply-form__input--date">
                </div>
                <div class="rnt-apply-form__date-row">
                  <span class="rnt-apply-form__date-label">第2希望日：</span>
                  <input type="date" name="date2" class="rnt-apply-form__input rnt-apply-form__input--date">
                </div>
                <div class="rnt-apply-form__date-row">
                  <span class="rnt-apply-form__date-label">第3希望日：</span>
                  <input type="date" name="date3" class="rnt-apply-form__input rnt-apply-form__input--date">
                </div>
              </div>
            </div>

            <div class="rnt-apply-form__row rnt-apply-form__row--top">
              <div class="rnt-apply-form__label">備考</div>
              <div class="rnt-apply-form__field">
                <textarea name="remarks" class="rnt-apply-form__textarea" rows="6"></textarea>
              </div>
            </div>

          </div><!-- // l-article -->
        </div><!-- // l-wrap -->
      </div>
      <!-- // レンタルカメラ設置 詳細 -->

      <!-- ── 同意チェック＆送信 ─────────────── -->
      <div class="l-wrap">
        <div class="l-article">

          <div class="rnt-apply-form__consent">
            <label class="rnt-apply-form__checkbox">
              <input type="checkbox" name="privacy" value="1">
              個人情報保護方針に同意
              <span class="rnt-apply-form__required">必須</span>
            </label>
            <label class="rnt-apply-form__checkbox">
              <input type="checkbox" name="terms" value="1">
              ご契約の注意事項を確認
              <span class="rnt-apply-form__required">必須</span>
            </label>
          </div>

          <div class="rnt-apply-form__submit">
            <button type="submit" class="rnt-apply-form__submit-btn">送信</button>
          </div>

        </div><!-- // l-article -->
      </div><!-- // l-wrap -->

    </form>

  </div>
  <!-- // step-input -->

  <!-- ======================================================
    STEP2: 確認画面
  ====================================================== -->
  <div class="rnt-apply-body rnt-apply-body--confirm" id="step-confirm" hidden>

    <!-- リード文（白背景） -->
    <div class="rnt-apply-confirm__header">
      <div class="l-wrap">
        <p class="rnt-apply-confirm__lead">以下の内容で間違いがなければ、「送信」ボタンを押してください。</p>
      </div>
    </div>

    <!-- 確認テーブル（薄青背景） -->
    <div class="rnt-apply-confirm__body">
      <div class="l-wrap">
        <div class="rnt-apply-confirm__inner">

          <div class="rnt-apply-confirm__block-title">内容確認</div>

          <dl class="rnt-apply-confirm__list">

            <div class="rnt-apply-confirm__row">
              <dt class="rnt-apply-confirm__term">会社名</dt>
              <dd class="rnt-apply-confirm__desc" data-confirm="company"></dd>
            </div>
            <div class="rnt-apply-confirm__row">
              <dt class="rnt-apply-confirm__term">担当者名</dt>
              <dd class="rnt-apply-confirm__desc" data-confirm="name"></dd>
            </div>
            <div class="rnt-apply-confirm__row">
              <dt class="rnt-apply-confirm__term">電話番号(ハイフンなし)</dt>
              <dd class="rnt-apply-confirm__desc" data-confirm="tel"></dd>
            </div>
            <div class="rnt-apply-confirm__row">
              <dt class="rnt-apply-confirm__term">FAX番号(ハイフンなし)</dt>
              <dd class="rnt-apply-confirm__desc" data-confirm="fax"></dd>
            </div>
            <div class="rnt-apply-confirm__row">
              <dt class="rnt-apply-confirm__term">メールアドレス(半角)</dt>
              <dd class="rnt-apply-confirm__desc" data-confirm="email"></dd>
            </div>
            <div class="rnt-apply-confirm__row">
              <dt class="rnt-apply-confirm__term">ご連絡方法</dt>
              <dd class="rnt-apply-confirm__desc" data-confirm="contact_method"></dd>
            </div>
            <div class="rnt-apply-confirm__row">
              <dt class="rnt-apply-confirm__term">設置場所</dt>
              <dd class="rnt-apply-confirm__desc" data-confirm="location"></dd>
            </div>
            <div class="rnt-apply-confirm__row">
              <dt class="rnt-apply-confirm__term">郵便番号</dt>
              <dd class="rnt-apply-confirm__desc" data-confirm="zip"></dd>
            </div>
            <div class="rnt-apply-confirm__row">
              <dt class="rnt-apply-confirm__term">都道府県</dt>
              <dd class="rnt-apply-confirm__desc" data-confirm="prefecture"></dd>
            </div>
            <div class="rnt-apply-confirm__row">
              <dt class="rnt-apply-confirm__term">以降の住所</dt>
              <dd class="rnt-apply-confirm__desc" data-confirm="address"></dd>
            </div>
            <div class="rnt-apply-confirm__row">
              <dt class="rnt-apply-confirm__term">設置場所の電話番号(ハイフンなし)</dt>
              <dd class="rnt-apply-confirm__desc" data-confirm="location_tel"></dd>
            </div>
            <div class="rnt-apply-confirm__row">
              <dt class="rnt-apply-confirm__term">プラン(利用期間)</dt>
              <dd class="rnt-apply-confirm__desc" data-confirm="plan"></dd>
            </div>
            <div class="rnt-apply-confirm__row">
              <dt class="rnt-apply-confirm__term">利用台数</dt>
              <dd class="rnt-apply-confirm__desc" data-confirm="quantity"></dd>
            </div>
            <div class="rnt-apply-confirm__row">
              <dt class="rnt-apply-confirm__term">モニターオプション</dt>
              <dd class="rnt-apply-confirm__desc" data-confirm="monitor"></dd>
            </div>
            <div class="rnt-apply-confirm__row">
              <dt class="rnt-apply-confirm__term">設置希望日(※注1)</dt>
              <dd class="rnt-apply-confirm__desc" data-confirm="dates"></dd>
            </div>
            <div class="rnt-apply-confirm__row">
              <dt class="rnt-apply-confirm__term">備考</dt>
              <dd class="rnt-apply-confirm__desc" data-confirm="remarks"></dd>
            </div>
            <div class="rnt-apply-confirm__row">
              <dt class="rnt-apply-confirm__term">個人情報保護方針に同意</dt>
              <dd class="rnt-apply-confirm__desc" data-confirm="privacy"></dd>
            </div>
            <div class="rnt-apply-confirm__row">
              <dt class="rnt-apply-confirm__term">ご契約の注意事項を確認</dt>
              <dd class="rnt-apply-confirm__desc" data-confirm="terms"></dd>
            </div>

          </dl>

          <div class="rnt-apply-confirm__actions">
            <button type="button" class="rnt-apply-confirm__cancel-btn">キャンセル</button>
            <button type="button" class="rnt-apply-confirm__submit-btn">送信</button>
          </div>

        </div><!-- // rnt-apply-confirm__inner -->
      </div><!-- // l-wrap -->
    </div><!-- // rnt-apply-confirm__body -->

  </div>
  <!-- // step-confirm -->

  <!-- ======================================================
    STEP3: 完了画面
  ====================================================== -->
  <div class="rnt-apply-body rnt-apply-body--complete" id="step-complete" hidden>
    <div class="l-wrap">
      <div class="rnt-apply-complete">

        <h2 class="rnt-apply-complete__title">お申し込みくださりありがとうございました！</h2>

        <p class="rnt-apply-complete__text">
          ご確認用に、登録メールアドレスへお問合せの内容のメールをお送り致しました。<br>
          弊社スタッフよりご連絡致しますので、お待ちください。<br>
          なお、7日以上経ってもご連絡がない場合は、お手数ですが再度ご連絡下さい。
        </p>

      </div><!-- // rnt-apply-complete -->
    </div><!-- // l-wrap -->
  </div>
  <!-- // step-complete -->
</section>
<!-- // rnt-apply -->
