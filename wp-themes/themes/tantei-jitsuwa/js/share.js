/**
 * 記事の URL のコピー
 *
 * コピーするボタン：data-copy-url="URL"
 */
(function () {
  // https でないページでは navigator.clipboard が使えないため、選択してコピーする
  function copyBySelection(text) {
    var textarea = document.createElement('textarea');
    textarea.value = text;
    textarea.style.position = 'fixed';
    textarea.style.opacity = '0';
    document.body.appendChild(textarea);
    textarea.select();
    var ok = document.execCommand('copy');
    textarea.remove();
    return ok ? Promise.resolve() : Promise.reject(new Error('copy failed'));
  }

  document.querySelectorAll('[data-copy-url]').forEach(function (button) {
    var icon = button.querySelector('i');
    var label = button.querySelector('span');
    var iconClass = icon.className;
    var labelText = label.textContent;
    var timer;

    function show(className, text) {
      icon.className = className;
      label.textContent = text;
      clearTimeout(timer);
      timer = setTimeout(function () {
        icon.className = iconClass;
        label.textContent = labelText;
      }, 2000);
    }

    button.addEventListener('click', function () {
      var url = button.dataset.copyUrl;
      var copied = navigator.clipboard ? navigator.clipboard.writeText(url) : copyBySelection(url);
      copied.then(function () {
        button.focus();
        show('fa-solid fa-check', 'コピー済み');
      }, function () {
        show('fa-solid fa-xmark', 'コピー失敗');
      });
    });
  });
})();
