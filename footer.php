<?php if (!defined('__TYPECHO_ROOT_DIR__')) exit; ?>
    </div>
</main>
<footer class="site-footer">
    <div class="container">
        <p>&copy; <?php echo date('Y'); ?> <a href="<?php $this->options->siteUrl(); ?>"><?php $this->options->title(); ?></a> · Powered by <a href="https://typecho.org" target="_blank" rel="noopener">Typecho</a></p>
        <?php if ($this->options->icp): ?>
        <p class="footer-beian"><a href="https://beian.miit.gov.cn/" target="_blank" rel="noopener"><?php $this->options->icp(); ?></a></p>
        <?php endif; ?>
        <?php if ($this->options->policeIcp): ?>
        <p class="footer-beian"><a class="footer-police" href="https://beian.mps.gov.cn/" target="_blank" rel="noopener"><svg viewBox="0 0 24 24" width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg><span><?php $this->options->policeIcp(); ?></span></a></p>
        <?php endif; ?>
        <?php if ($this->options->signature): ?>
        <p class="footer-signature"><?php $this->options->signature(); ?></p>
        <?php endif; ?>
    </div>
</footer>
<?php $this->footer(); ?>
<script>
document.addEventListener('DOMContentLoaded', function () {
  /* 移动端导航 */
  var toggle = document.querySelector('.nav-toggle');
  var menu = document.getElementById('nav-menu');
  if (toggle && menu) {
    function closeMenu() {
      menu.classList.remove('is-open');
      toggle.classList.remove('is-active');
      toggle.setAttribute('aria-expanded', 'false');
      toggle.setAttribute('aria-label', '打开菜单');
    }

    toggle.addEventListener('click', function () {
      var open = menu.classList.toggle('is-open');
      toggle.classList.toggle('is-active', open);
      toggle.setAttribute('aria-expanded', open);
      toggle.setAttribute('aria-label', open ? '关闭菜单' : '打开菜单');
    });

    menu.addEventListener('click', function (e) {
      if (e.target.tagName === 'A') closeMenu();
    });

    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape') closeMenu();
    });
  }

  /* 搜索面板 */
  var searchToggle = document.querySelector('.search-toggle');
  var searchPanel = document.getElementById('site-search');
  var searchInput = searchPanel ? searchPanel.querySelector('.search-input') : null;
  if (searchToggle && searchPanel) {
    function closeSearch() {
      searchPanel.classList.remove('is-open');
      searchToggle.classList.remove('is-active');
      searchToggle.setAttribute('aria-expanded', 'false');
    }
    searchToggle.addEventListener('click', function () {
      var open = searchPanel.classList.toggle('is-open');
      searchToggle.classList.toggle('is-active', open);
      searchToggle.setAttribute('aria-expanded', open);
      if (open && searchInput) searchInput.focus();
    });
    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape') closeSearch();
    });
  }

  /* 文章目录：自动生成 + 滚动定位高亮 */
  var toc = document.getElementById('post-toc');
  var tocList = toc ? toc.querySelector('.toc-list') : null;
  var postContent = document.querySelector('.post-content');
  if (toc && tocList && postContent) {
    var headings = postContent.querySelectorAll('h2, h3');
    if (headings.length < 2) {
      toc.parentNode.removeChild(toc);
    } else {
      var frag = document.createDocumentFragment();
      headings.forEach(function (h, i) {
        if (!h.id) h.id = 'section-' + i;
        var li = document.createElement('li');
        li.className = 'toc-item toc-' + h.tagName.toLowerCase();
        var a = document.createElement('a');
        a.href = '#' + h.id;
        a.textContent = h.textContent;
        li.appendChild(a);
        frag.appendChild(li);
      });
      tocList.appendChild(frag);

      var tocLinks = tocList.querySelectorAll('a');
      function spy() {
        var currentId = null;
        headings.forEach(function (h) {
          if (h.getBoundingClientRect().top <= 120) currentId = h.id;
        });
        tocLinks.forEach(function (a) {
          a.classList.toggle('is-active', a.getAttribute('href') === '#' + currentId);
        });
      }
      window.addEventListener('scroll', spy, { passive: true });
      window.addEventListener('resize', spy, { passive: true });
      spy();
    }
  }

  /* 代码块：黑色主题 + 一键复制 */
  var iconCopy = '<svg class="icon-copy" viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="9" y="9" width="13" height="13" rx="2"/><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/></svg>';
  var iconCheck = '<svg class="icon-check" viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg>';

  function copyText(text, done) {
    function fallback() {
      var ta = document.createElement('textarea');
      ta.value = text;
      ta.setAttribute('readonly', '');
      ta.style.position = 'fixed';
      ta.style.opacity = '0';
      document.body.appendChild(ta);
      ta.select();
      try { document.execCommand('copy'); done(); } catch (e) { /* ignore */ }
      document.body.removeChild(ta);
    }
    if (navigator.clipboard && window.isSecureContext) {
      navigator.clipboard.writeText(text).then(done, fallback);
    } else {
      fallback();
    }
  }

  document.querySelectorAll('.post-content pre').forEach(function (pre) {
    var code = pre.querySelector('code');
    var lang = '';
    if (code) {
      var m = (code.className || '').match(/lang(?:uage)?-([\w+#-]+)/i);
      if (m) lang = m[1];
    }

    var wrap = document.createElement('div');
    wrap.className = 'code-block';

    var bar = document.createElement('div');
    bar.className = 'code-bar';

    var label = document.createElement('span');
    label.className = 'code-lang';
    label.textContent = lang || 'code';

    var btn = document.createElement('button');
    btn.className = 'code-copy';
    btn.type = 'button';
    btn.setAttribute('aria-label', '复制代码');
    btn.innerHTML = iconCopy + iconCheck + '<span>复制</span>';

    btn.addEventListener('click', function () {
      var text = (code || pre).innerText.replace(/\n$/, '');
      copyText(text, function () {
        btn.classList.add('is-copied');
        btn.querySelector('span').textContent = '已复制';
        clearTimeout(btn._timer);
        btn._timer = setTimeout(function () {
          btn.classList.remove('is-copied');
          btn.querySelector('span').textContent = '复制';
        }, 2000);
      });
    });

    bar.appendChild(label);
    bar.appendChild(btn);
    pre.parentNode.insertBefore(wrap, pre);
    wrap.appendChild(bar);
    wrap.appendChild(pre);
  });
});
</script>
</body>
</html>
