/* ÉLAN Admin UI Helpers */
(function () {
  // Confirm destructive actions
  document.addEventListener('click', function (e) {
    var btn = e.target.closest('[data-confirm]');
    if (!btn) return;
    if (!window.confirm(btn.getAttribute('data-confirm'))) {
      e.preventDefault();
    }
  });

  // Simple HTML tag insertion toolbar for Journal / CMS body editors
  document.addEventListener('click', function (e) {
    var b = e.target.closest('[data-rt-tag]');
    if (!b) return;
    e.preventDefault();
    var targetId = b.getAttribute('data-rt-target');
    var ta = document.getElementById(targetId);
    if (!ta) return;
    var tag = b.getAttribute('data-rt-tag');
    var start = ta.selectionStart, end = ta.selectionEnd;
    var sel = ta.value.substring(start, end) || 'Text here';
    var insert = tag === 'a'
      ? '<a href="https://">' + sel + '</a>'
      : tag === 'ul'
        ? '<ul>\n  <li>' + sel + '</li>\n</ul>'
        : '<' + tag + '>' + sel + '</' + tag + '>';
    ta.value = ta.value.substring(0, start) + insert + ta.value.substring(end);
    ta.focus();
  });

  // Live slug generation from title input
  document.querySelectorAll('[data-slug-from]').forEach(function (slugInput) {
    var src = document.getElementById(slugInput.getAttribute('data-slug-from'));
    if (!src || slugInput.value.trim() !== '') return;
    src.addEventListener('input', function () {
      if (slugInput.dataset.touched) return;
      slugInput.value = src.value.toLowerCase().trim().replace(/[^a-z0-9]+/g, '-').replace(/^-|-$/g, '');
    });
    slugInput.addEventListener('input', function () { slugInput.dataset.touched = '1'; });
  });
})();
