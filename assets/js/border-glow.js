/* Lightweight pointer-proximity border glow for the navigation and every table.
   Vanilla JavaScript only; no framework or external dependency. */
(function () {
  'use strict';
  // Give any legacy/plain table the same glass-and-glow shell as wrapped tables.
  document.querySelectorAll('table').forEach(function (table) {
    if (table.closest('.table-wrap')) return;
    var wrapper = document.createElement('div');
    wrapper.className = 'table-wrap';
    table.parentNode.insertBefore(wrapper, table);
    wrapper.appendChild(table);
    if (!table.classList.contains('table')) table.classList.add('table');
  });

  var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  var finePointer = window.matchMedia && window.matchMedia('(hover: hover) and (pointer: fine)').matches;
  if (reduce || !finePointer) return;

  var selectors = '.app-header, .table-wrap';
  var targets = Array.prototype.slice.call(document.querySelectorAll(selectors));
  if (!targets.length) return;
  var threshold = 92;
  var active = null;

  function update(event) {
    var x = event.clientX;
    var y = event.clientY;
    var nearest = null;
    var nearestDistance = Infinity;

    targets.forEach(function (el) {
      if (!el.isConnected) return;
      var rect = el.getBoundingClientRect();
      var px = Math.max(rect.left, Math.min(x, rect.right));
      var py = Math.max(rect.top, Math.min(y, rect.bottom));
      var dx = x - px;
      var dy = y - py;
      var distance = Math.sqrt(dx * dx + dy * dy);
      if (distance < nearestDistance) {
        nearestDistance = distance;
        nearest = { el: el, rect: rect, px: px, py: py };
      }
    });

    if (active && (!nearest || active !== nearest.el)) active.classList.remove('glow-active');
    active = nearest && nearestDistance <= threshold ? nearest.el : null;
    if (!active) return;

    var nx = Math.max(0, Math.min(100, ((nearest.px - nearest.rect.left) / Math.max(1, nearest.rect.width)) * 100));
    var ny = Math.max(0, Math.min(100, ((nearest.py - nearest.rect.top) / Math.max(1, nearest.rect.height)) * 100));
    active.style.setProperty('--glow-x', nx.toFixed(2) + '%');
    active.style.setProperty('--glow-y', ny.toFixed(2) + '%');
    active.style.setProperty('--glow-angle', (Math.atan2(y - nearest.rect.top, x - nearest.rect.left) * 180 / Math.PI + 360) % 360 + 'deg');
    active.classList.add('glow-active');
  }

  function clear() {
    if (active) active.classList.remove('glow-active');
    active = null;
  }

  document.addEventListener('pointermove', update, { passive: true });
  document.addEventListener('pointerleave', clear, { passive: true });
  window.addEventListener('blur', clear);
  window.addEventListener('resize', clear, { passive: true });
})();
