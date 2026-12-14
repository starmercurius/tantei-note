/**
 * スマホのメニュー・検索のパネル（dialog 要素）の開閉
 *
 * 開くボタン：data-open-panel="パネルの id"
 * 閉じるボタン：data-close-panel
 * Esc キーで閉じる、閉じたあとに元のボタンへフォーカスを戻す、といった動きは dialog の標準機能
 */
(function () {
  var panels = document.querySelectorAll('.panel');

  document.querySelectorAll('[data-open-panel]').forEach(function (button) {
    button.addEventListener('click', function () {
      document.getElementById(button.dataset.openPanel).showModal();
    });
  });

  panels.forEach(function (panel) {
    panel.addEventListener('click', function (event) {
      // パネルの外側（背景）、閉じるボタン、リンク（ページ内リンクで開いたままになるのを防ぐ）
      if (event.target === panel || event.target.closest('[data-close-panel], a')) {
        panel.close();
      }
    });
  });

  // 画面の回転などで PC の幅になったら閉じる
  window.matchMedia('(max-width: 1023px)').addEventListener('change', function (event) {
    if (!event.matches) {
      panels.forEach(function (panel) {
        if (panel.open) {
          panel.close();
        }
      });
    }
  });
})();
