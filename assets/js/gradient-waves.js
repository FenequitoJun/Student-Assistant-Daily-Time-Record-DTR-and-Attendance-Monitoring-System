/* Lightweight vanilla-JavaScript adaptation of the Gradient Waves visual idea.
   No React, Tailwind, canvas library, or external dependency is required. */
(function () {
  'use strict';
  var canvas = document.getElementById('gradient-waves-bg');
  if (!canvas) return;
  var ctx = canvas.getContext('2d', { alpha: true });
  if (!ctx) return;

  var dpr = 1, width = 0, height = 0, raf = 0;
  var reducedMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  var pointer = { x: 0.72, y: 0.28, tx: 0.72, ty: 0.28, strength: 0, targetStrength: 0 };
  var start = (window.performance && performance.now) ? performance.now() : Date.now();
  var paused = document.hidden;

  function resize() {
    width = Math.max(1, window.innerWidth);
    height = Math.max(1, window.innerHeight);
    dpr = Math.min(window.devicePixelRatio || 1, 1.5);
    canvas.width = Math.round(width * dpr);
    canvas.height = Math.round(height * dpr);
    canvas.style.width = width + 'px';
    canvas.style.height = height + 'px';
    ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
    draw(reducedMotion ? 0 : ((performance.now() - start) / 1000));
  }

  function wavePath(baseY, amplitude, phase, frequency, time, offset) {
    ctx.beginPath();
    ctx.moveTo(0, height);
    ctx.lineTo(0, baseY);
    var step = Math.max(12, Math.round(width / 90));
    for (var x = 0; x <= width + step; x += step) {
      var nx = x / Math.max(1, width);
      var y = baseY
        + Math.sin(nx * frequency + time * 0.22 + phase) * amplitude
        + Math.sin(nx * frequency * 0.48 - time * 0.13 + phase) * amplitude * 0.42
        + Math.sin(nx * 2.1 + phase + offset) * amplitude * 0.12;
      ctx.lineTo(x, y);
    }
    ctx.lineTo(width, height);
    ctx.closePath();
  }

  function draw(time) {
    ctx.clearRect(0, 0, width, height);

    // Soft blue atmospheric glow behind the wave field.
    var glowX = pointer.x * width;
    var glowY = pointer.y * height;
    var glow = ctx.createRadialGradient(glowX, glowY, 0, glowX, glowY, Math.max(width, height) * 0.72);
    glow.addColorStop(0, 'rgba(96, 165, 250, ' + (0.075 + pointer.strength * 0.045) + ')');
    glow.addColorStop(0.48, 'rgba(191, 219, 254, 0.055)');
    glow.addColorStop(1, 'rgba(239, 246, 255, 0)');
    ctx.fillStyle = glow;
    ctx.fillRect(0, 0, width, height);

    var horizon = height * 0.64;
    var layers = [
      { y: horizon + height * 0.035, a: height * 0.032, p: 0.3, f: 7.0, c1: 'rgba(191,219,254,0.18)', c2: 'rgba(96,165,250,0.10)' },
      { y: horizon + height * 0.105, a: height * 0.047, p: 2.0, f: 6.0, c1: 'rgba(96,165,250,0.16)', c2: 'rgba(37,99,235,0.09)' },
      { y: horizon + height * 0.19, a: height * 0.055, p: 4.1, f: 5.0, c1: 'rgba(37,99,235,0.12)', c2: 'rgba(24,59,102,0.08)' },
      { y: horizon + height * 0.29, a: height * 0.065, p: 5.3, f: 4.3, c1: 'rgba(24,59,102,0.10)', c2: 'rgba(96,165,250,0.06)' }
    ];

    layers.forEach(function (layer, index) {
      var gradient = ctx.createLinearGradient(0, layer.y - layer.a * 2, width, height);
      gradient.addColorStop(0, layer.c1);
      gradient.addColorStop(0.52, layer.c2);
      gradient.addColorStop(1, 'rgba(255,255,255,0)');
      wavePath(layer.y, layer.a, layer.p, layer.f, time + index * 1.4, index * 0.7);
      ctx.fillStyle = gradient;
      ctx.fill();

      ctx.save();
      ctx.globalAlpha = 0.42;
      ctx.lineWidth = 1.1;
      ctx.strokeStyle = index % 2 ? 'rgba(37,99,235,0.16)' : 'rgba(96,165,250,0.20)';
      ctx.stroke();
      ctx.restore();
    });

    // Small cursor-following highlight, softened for a light dashboard theme.
    if (pointer.strength > 0.01) {
      var radius = Math.min(width, height) * 0.24;
      var spot = ctx.createRadialGradient(glowX, glowY, 0, glowX, glowY, radius);
      spot.addColorStop(0, 'rgba(96,165,250,' + (0.12 * pointer.strength) + ')');
      spot.addColorStop(1, 'rgba(96,165,250,0)');
      ctx.fillStyle = spot;
      ctx.fillRect(0, 0, width, height);
    }
  }

  function frame(now) {
    if (paused) { raf = 0; return; }
    pointer.x += (pointer.tx - pointer.x) * 0.055;
    pointer.y += (pointer.ty - pointer.y) * 0.055;
    pointer.strength += (pointer.targetStrength - pointer.strength) * 0.045;
    draw(reducedMotion ? 0 : (now - start) / 1000);
    raf = window.requestAnimationFrame(frame);
  }

  function startAnimation() {
    if (paused || raf || reducedMotion) return;
    raf = window.requestAnimationFrame(frame);
  }
  function stopAnimation() {
    if (raf) window.cancelAnimationFrame(raf);
    raf = 0;
  }

  window.addEventListener('resize', resize, { passive: true });
  window.addEventListener('pointermove', function (event) {
    pointer.tx = event.clientX / Math.max(1, width);
    pointer.ty = event.clientY / Math.max(1, height);
    pointer.targetStrength = 1;
  }, { passive: true });
  window.addEventListener('pointerleave', function () { pointer.targetStrength = 0; }, { passive: true });
  window.addEventListener('click', function (event) {
    pointer.tx = event.clientX / Math.max(1, width);
    pointer.ty = event.clientY / Math.max(1, height);
    pointer.targetStrength = 1;
  }, { passive: true });
  document.addEventListener('visibilitychange', function () {
    paused = document.hidden;
    if (paused) stopAnimation(); else startAnimation();
  });

  resize();
  if (!reducedMotion) startAnimation();
})();
