<?php /* rental: レンタル機器ページ */ ?>

<?php
$img_dir = 'http://3rd-eyes.harmornia.com/wp-content/uploads/2026/05/';

$camera_thumbs = [
  [ 'src' => $img_dir . 'rental-camera_01.png', 'alt' => '屋外対応赤外線付きカメラ メイン画像' ],
  [ 'src' => $img_dir . 'rental-camera_02.png', 'alt' => '屋外対応赤外線付きカメラ サブ画像2' ],
  [ 'src' => $img_dir . 'rental-camera_03.png', 'alt' => '屋外対応赤外線付きカメラ サブ画像3' ],
  [ 'src' => $img_dir . 'rental-camera_04.png', 'alt' => '屋外対応赤外線付きカメラ サブ画像4' ],
  [ 'src' => $img_dir . 'rental-camera_05.png', 'alt' => '屋外対応赤外線付きカメラ サブ画像5' ],
  [ 'src' => $img_dir . 'rental-camera_06.png', 'alt' => '屋外対応赤外線付きカメラ サブ画像6' ],
  [ 'src' => $img_dir . 'rental-camera_07.png', 'alt' => '屋外対応赤外線付きカメラ サブ画像7' ],
  [ 'src' => $img_dir . 'rental-camera_08.png', 'alt' => '屋外対応赤外線付きカメラ サブ画像8' ],
  [ 'src' => $img_dir . 'rental-camera_dvr01.png', 'alt' => '付属品 DVR サブ画像1' ],
  [ 'src' => $img_dir . 'rental-camera_dvr02.png', 'alt' => '付属品 DVR サブ画像2' ],
];

$recorder_thumbs = [
  [ 'src' => $img_dir . 'rental-recorder_01.png', 'alt' => 'H.264デジタルレコーダー メイン画像' ],
  [ 'src' => $img_dir . 'rental-recorder_02.png', 'alt' => 'H.264デジタルレコーダー サブ画像1' ],
  [ 'src' => $img_dir . 'rental-recorder_03.png', 'alt' => 'H.264デジタルレコーダー サブ画像2' ],
];

$monitor_thumbs = [
  [ 'src' => $img_dir . 'rental-monitor_01.png', 'alt' => 'オプション モニター メイン画像' ],
];
?>

<!-- ========================================================
  レンタル機器
======================================================== -->
<section class="rnt-equipment">
  <div class="l-wrap">
    <div class="l-content">

      <!-- ── 屋外対応赤外線付きカメラ ─────────────────── -->
      <div class="rnt-product-card">

        <div class="rnt-product-card__head">
          <h2 class="rnt-product-card__title">屋外対応赤外線付きカメラ</h2>
        </div>
        <!-- // card head -->

        <div class="rnt-product-card__body">

          <!-- 左カラム：メイン画像 ＋ サムネイル -->
          <div class="rnt-product-card__media">

            <div class="rnt-product-card__main-img-wrap">
              <img
                class="rnt-product-card__main-img js-main-img"
                data-group="camera"
                src="<?php echo $img_dir; ?>rental-camera_01.png"
                alt="屋外対応赤外線付きカメラ メイン画像"
                loading="eager"
                decoding="async"
              >
            </div>
            <!-- // main img -->

            <div class="rnt-product-card__thumbs">
              <?php foreach ( $camera_thumbs as $thumb ) : ?>
              <button
                class="rnt-product-card__thumb-btn js-thumb-btn"
                type="button"
                data-group="camera"
                data-main-src="<?php echo esc_attr( $thumb['src'] ); ?>"
                data-main-alt="<?php echo esc_attr( $thumb['alt'] ); ?>"
                aria-label="<?php echo esc_attr( $thumb['alt'] ); ?>に切り替え"
              >
                <img
                  class="rnt-product-card__thumb-img"
                  src="<?php echo esc_attr( $thumb['src'] ); ?>"
                  alt="<?php echo esc_attr( $thumb['alt'] ); ?>"
                  loading="lazy"
                  decoding="async"
                >
              </button>
              <?php endforeach; ?>
            </div>
            <!-- // thumbs -->

          </div>
          <!-- // media -->

          <!-- 右カラム：説明文 -->
          <div class="rnt-product-card__desc">
            <p>SHARP製CCD搭載赤外線暗視機能付きの屋外設置対応カメラです。<br>
            赤外線照射距離は約10M、昼間や明るい場所ではカラーで撮影、夜や暗い場所では24個の赤外線LEDが自動で点灯し、白黒で撮影。<br>
            24時間撮影が可能なコンパクトな防犯カメラです。</p>

            <p><strong>■付属品</strong><br>
            天井、壁面に取り付け可能な角度調節ができる取り付け台が付属。<br>
            ・ACアダプター<br>
            ・17.8mケーブル</p>

            <p>カメラ<br>
            ハウジング込：（W）5.5cm（D）8.5cm（H）5.5cm<br>
            ハウジングなし：（W）4.5cm（D）6.5cm（H）4.5cm<br>
            ※デザインと仕様は予告なく変更になる場合があります。</p>
          </div>
          <!-- // desc -->

        </div>
        <!-- // card body -->

      </div>
      <!-- // rnt-product-card (camera) -->

      <!-- ── H.264デジタルレコーダー ──────────────────── -->
      <div class="rnt-product-card">

        <div class="rnt-product-card__head">
          <h2 class="rnt-product-card__title">H.264デジタルレコーダー</h2>
        </div>
        <!-- // card head -->

        <div class="rnt-product-card__body">

          <!-- 左カラム：メイン画像 ＋ サムネイル -->
          <div class="rnt-product-card__media">

            <div class="rnt-product-card__main-img-wrap">
              <img
                class="rnt-product-card__main-img js-main-img"
                data-group="recorder"
                src="<?php echo $img_dir; ?>rental-recorder_01.png"
                alt="H.264デジタルレコーダー メイン画像"
                loading="lazy"
                decoding="async"
              >
            </div>
            <!-- // main img -->

            <div class="rnt-product-card__thumbs">
              <?php foreach ( $recorder_thumbs as $thumb ) : ?>
              <button
                class="rnt-product-card__thumb-btn js-thumb-btn"
                type="button"
                data-group="recorder"
                data-main-src="<?php echo esc_attr( $thumb['src'] ); ?>"
                data-main-alt="<?php echo esc_attr( $thumb['alt'] ); ?>"
                aria-label="<?php echo esc_attr( $thumb['alt'] ); ?>に切り替え"
              >
                <img
                  class="rnt-product-card__thumb-img"
                  src="<?php echo esc_attr( $thumb['src'] ); ?>"
                  alt="<?php echo esc_attr( $thumb['alt'] ); ?>"
                  loading="lazy"
                  decoding="async"
                >
              </button>
              <?php endforeach; ?>
            </div>
            <!-- // thumbs -->

          </div>
          <!-- // media -->

          <!-- 右カラム：説明文 -->
          <div class="rnt-product-card__desc">
            <p>HDD500GB、カメラ1台で約14日録画（*1）<br>
            H.264圧縮方式で本体に録画。USBメモリ（*2）にバックアップを取ることも可能。<br>
            モニター（*3）へ接続すると1画面と4画面表示を選べます。<br>
            リモコン、マウス、本体のボタンで操作できます。<br>
            録画がいっぱいになると、古いデータから上書きされ録画します。</p>

            <p class="rnt-product-card__note">*1…画質・コマ数・カメラ台数の設定により録画時間は変わります。<br>
            *2…USBメモリは付属しておりません。<br>
            *3…オプションでレンタル可能です。お使いのモニターを使用される場合はVGAケーブルが必要になります。</p>

            <p><strong>■付属品</strong><br>
            リモコン（電池は付属しておりません）<br>
            マウス<br>
            電源コード<br>
            PC用ソフトウェア</p>

            <p>レコーダー（W）25cm（D）23.5cm（H）4.5cm</p>
          </div>
          <!-- // desc -->

        </div>
        <!-- // card body -->

      </div>
      <!-- // rnt-product-card (recorder) -->

      <!-- ── オプション モニター ───────────────────────── -->
      <div class="rnt-product-card">

        <div class="rnt-product-card__head">
          <h2 class="rnt-product-card__title">オプション　モニター</h2>
        </div>
        <!-- // card head -->

        <div class="rnt-product-card__body">

          <!-- 左カラム：メイン画像 ＋ サムネイル -->
          <div class="rnt-product-card__media">

            <div class="rnt-product-card__main-img-wrap">
              <img
                class="rnt-product-card__main-img js-main-img"
                data-group="monitor"
                src="<?php echo $img_dir; ?>rental-monitor_01.png"
                alt="オプション モニター"
                loading="lazy"
                decoding="async"
              >
            </div>
            <!-- // main img -->

            <div class="rnt-product-card__thumbs">
              <?php foreach ( $monitor_thumbs as $thumb ) : ?>
              <button
                class="rnt-product-card__thumb-btn js-thumb-btn"
                type="button"
                data-group="monitor"
                data-main-src="<?php echo esc_url( $thumb['src'] ); ?>"
                data-main-alt="<?php echo esc_attr( $thumb['alt'] ); ?>"
              >
                <img src="<?php echo esc_url( $thumb['src'] ); ?>" alt="<?php echo esc_attr( $thumb['alt'] ); ?>" loading="lazy" decoding="async">
              </button>
              <?php endforeach; ?>
            </div>
            <!-- // thumbs -->

          </div>
          <!-- // media -->

          <!-- 右カラム：説明文 -->
          <div class="rnt-product-card__desc">
            <p><strong>■付属品：VGAケーブル</strong><br>
            録画映像をリアルタイムに確認ができるため、あとでUSBなどにバックアップをとってみるよりも便利です。<br>
            お手持ちのPCに接続も可能ですが、常時使用されているPCですと配線をさし直して閲覧しなければならないので、別にモニターをご用意されるかレンタルされることをお勧めします。</p>

            <p class="rnt-product-card__note">※お手持ちのモニターをお使いの際はVGAケーブルを別途ご用意ください。</p>
          </div>
          <!-- // desc -->

        </div>
        <!-- // card body -->

      </div>
      <!-- // rnt-product-card (monitor) -->

      <!-- ── TOPに戻るボタン ─────────────────────────── -->
      <div class="rnt-equipment__back">
        <a href="<?php echo esc_url( home_url( '/camera-rental/' ) ); ?>" class="btn-yellow">TOPに戻る</a>
      </div>

    </div>
    <!-- // l-content -->
  </div>
  <!-- // l-wrap -->
</section>
<!-- // rnt-equipment -->

<script>
(function () {
  var thumbBtns = document.querySelectorAll('.js-thumb-btn');

  thumbBtns.forEach(function (btn) {
    btn.addEventListener('click', function () {
      var group = btn.dataset.group;
      var mainImg = document.querySelector('.js-main-img[data-group="' + group + '"]');
      if (!mainImg) return;

      mainImg.src = btn.dataset.mainSrc;
      mainImg.alt = btn.dataset.mainAlt;

      document.querySelectorAll('.js-thumb-btn[data-group="' + group + '"]').forEach(function (b) {
        b.classList.remove('is-active');
      });
      btn.classList.add('is-active');
    });
  });
}());
</script>

<!-- Image Popup Modal -->
<div id="imageModal" class="image-modal" style="display: none;">
  <div class="image-modal__overlay" onclick="closeImageModal()"></div>
  <div class="image-modal__content">
    <button class="image-modal__close" onclick="closeImageModal()" aria-label="閉じる">&times;</button>
    <img id="modalImage" class="image-modal__img" src="" alt="">
  </div>
</div>

<script>
function openImageModal(src, alt) {
  var modal = document.getElementById('imageModal');
  var modalImg = document.getElementById('modalImage');
  
  modal.style.display = 'flex';
  modalImg.src = src;
  modalImg.alt = alt;
  document.body.style.overflow = 'hidden';
}

function closeImageModal() {
  var modal = document.getElementById('imageModal');
  modal.style.display = 'none';
  document.body.style.overflow = '';
}

// Add click event to main images
document.addEventListener('DOMContentLoaded', function() {
  var mainImages = document.querySelectorAll('.js-main-img');
  mainImages.forEach(function(img) {
    img.style.cursor = 'pointer';
    img.addEventListener('click', function() {
      openImageModal(this.src, this.alt);
    });
  });
});
</script>
