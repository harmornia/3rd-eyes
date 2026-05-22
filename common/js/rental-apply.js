(function () {
  'use strict';

  // ── 要素取得 ──────────────────────────────────
  const section   = document.querySelector('.rnt-apply');
  if (!section) return;

  const stepInput   = document.getElementById('step-input');
  const stepConfirm = document.getElementById('step-confirm');
  const stepComplete = document.getElementById('step-complete');
  const stepItems   = section.querySelectorAll('.rnt-apply-steps__item');

  const form        = section.querySelector('.rnt-apply-form');
  const cancelBtn   = section.querySelector('.rnt-apply-confirm__cancel-btn');
  const submitBtn   = section.querySelector('.rnt-apply-confirm__submit-btn');

  // ── ステップ切り替え ──────────────────────────
  function goToStep(step) {
    // body の表示切り替え
    [stepInput, stepConfirm, stepComplete].forEach(function (el) {
      if (el) el.hidden = true;
    });

    // ステータスバーのアクティブ切り替え
    stepItems.forEach(function (item, i) {
      item.classList.toggle('is-active', i === step - 1);
      item.setAttribute('aria-current', i === step - 1 ? 'step' : 'false');
    });

    // 対象ステップを表示
    if (step === 1 && stepInput)    stepInput.hidden    = false;
    if (step === 2 && stepConfirm)  stepConfirm.hidden  = false;
    if (step === 3 && stepComplete) stepComplete.hidden = false;

    // ページ先頭にスクロール
    section.scrollIntoView({ behavior: 'smooth', block: 'start' });
  }

  // ── 入力値を確認画面に反映 ────────────────────
  function populateConfirm() {
    if (!form) return;

    const data = {};
    const fd   = new FormData(form);
    fd.forEach(function (val, key) { data[key] = val; });

    // radio / checkbox は FormData で取れるが複数 checkbox は上書きされるため個別処理
    // 設置希望日は3つまとめて
    const dates = [];
    ['date1', 'date2', 'date3'].forEach(function (name) {
      const el = form.elements[name];
      if (el && el.value) dates.push(el.value);
    });
    data['dates'] = dates.length ? dates.join(' / ') : '';

    // ご連絡方法ラベル変換
    const contactMap = { email: 'メール', fax: 'FAX' };
    if (data['contact_method']) {
      data['contact_method'] = contactMap[data['contact_method']] || data['contact_method'];
    }

    // プランラベル変換
    const planMap = {
      '3months': '3ヶ月プラン',
      '6months': '6ヶ月プラン',
      '12months': '12ヶ月プラン'
    };
    if (data['plan']) {
      data['plan'] = planMap[data['plan']] || data['plan'];
    }

    // モニターオプション
    const monitorEl = form.querySelector('input[name="monitor"]:checked');
    data['monitor'] = monitorEl ? (monitorEl.value === '1' ? 'あり' : 'なし') : '';

    // 同意チェック
    data['privacy'] = form.elements['privacy'] && form.elements['privacy'].checked ? '同意済み' : '未同意';
    data['terms']   = form.elements['terms']   && form.elements['terms'].checked   ? '確認済み' : '未確認';

    // 確認画面の各 dd に流し込む
    stepConfirm.querySelectorAll('[data-confirm]').forEach(function (dd) {
      const key = dd.getAttribute('data-confirm');
      dd.textContent = data[key] !== undefined ? data[key] : '';
    });
  }

  // ── バリデーション ────────────────────────────
  function validateForm() {
    if (!form) return true;
    // HTML5 標準バリデーションを利用
    return form.checkValidity();
  }

  // ── イベント：入力フォーム送信（STEP1→STEP2） ──
  if (form) {
    form.addEventListener('submit', function (e) {
      e.preventDefault();
      if (!validateForm()) {
        form.reportValidity();
        return;
      }
      populateConfirm();
      goToStep(2);
    });
  }

  // ── イベント：キャンセル（STEP2→STEP1） ────────
  if (cancelBtn) {
    cancelBtn.addEventListener('click', function () {
      goToStep(1);
    });
  }

  // ── イベント：送信（STEP2→STEP3） ───────────────
  if (submitBtn) {
    submitBtn.addEventListener('click', function () {
      goToStep(3);
    });
  }

}());
