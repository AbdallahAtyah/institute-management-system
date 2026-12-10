/* ==========================================================================
   الملف: assets/js/app.js
   الوظيفة: رسم المخططات (Chart.js) + تأكيد الحذف + قائمة الموبايل.
   الجداول: لا يتعامل مع جداول (يستقبل الأرقام جاهزة من PHP).
   ========================================================================== */
(function () {
  'use strict';
  var nf = new Intl.NumberFormat('en-US');
  var fmt = function (n) { return nf.format(Number(n || 0)); };
  var money = function (n) { return fmt(n) + ' ج.م'; };
  var chartFont = { family: '"Segoe UI", Tahoma, Arial, sans-serif' };
  var doughnutColors = ['#0ea5e9', '#38bdf8', '#7dd3fc', '#0284c7', '#bae6fd', '#0361a1', '#64748b', '#0c4a6e'];

  function baseOptions(isRound) {
    return {
      responsive: true, maintainAspectRatio: false, animation: false,
      plugins: {
        legend: isRound
          ? { position: 'bottom', rtl: true, textDirection: 'rtl', labels: { usePointStyle: true, boxWidth: 8, padding: 10, font: chartFont } }
          : { display: false },
        tooltip: { rtl: true, textDirection: 'rtl' }
      }
    };
  }

  function lineChart(el, c) {
    var labels = c.labels || [];
    var series = c.series || [{ label: 'العدد', data: c.data || [], color: c.color || '#0ea5e9' }];
    var datasets = series.map(function (s) {
      var col = s.color || '#0ea5e9';
      return {
        label: s.label,
        data: s.data,
        borderColor: col,
        backgroundColor: col === '#f59e0b' ? 'rgba(245,158,11,.12)' : 'rgba(14,165,233,.16)',
        fill: true, tension: .35, borderWidth: 2, pointRadius: 3, pointBackgroundColor: col
      };
    });
    var opts = baseOptions(false);
    opts.interaction = { mode: 'index', intersect: false };
    opts.plugins.legend = { display: datasets.length > 1, position: 'top', rtl: true, textDirection: 'rtl',
      labels: { usePointStyle: true, boxWidth: 8, font: chartFont } };
    opts.plugins.tooltip = { rtl: true, textDirection: 'rtl', callbacks: {
      label: function (ctx) { return ' ' + ctx.dataset.label + ': ' + (c.money ? money(ctx.parsed.y) : fmt(ctx.parsed.y)); } } };
    opts.scales = {
      x: { grid: { display: false }, ticks: { font: chartFont, maxRotation: 0 } },
      y: { beginAtZero: true, grid: { color: 'rgba(12,74,110,.07)' }, ticks: { font: chartFont, callback: function (v) { return fmt(v); } } }
    };
    new Chart(el, { type: 'line', data: { labels: labels, datasets: datasets }, options: opts });
  }

  function roundChart(el, c) {
    var isRound = (c.type === 'doughnut' || c.type === 'pie');
    var colors = isRound
      ? (c.labels || []).map(function (_, i) { return doughnutColors[i % doughnutColors.length]; })
      : (c.color || '#0ea5e9');
    var opts = baseOptions(isRound);
    if (isRound) { opts.cutout = '60%'; }
    opts.plugins.tooltip = { rtl: true, textDirection: 'rtl', callbacks: {
      label: function (ctx) { return ' ' + ctx.label + ': ' + fmt(ctx.parsed) + (c.unit ? ' ' + c.unit : ''); } } };
    new Chart(el, {
      type: c.type,
      data: { labels: c.labels, datasets: [{
        data: c.data,
        backgroundColor: colors,
        borderColor: isRound ? '#fff' : (c.color || '#0ea5e9'),
        borderWidth: isRound ? 2 : 1,
        borderRadius: c.type === 'bar' ? 6 : 0
      }] },
      options: opts
    });
  }

  window.renderCharts = function (charts) {
    if (typeof Chart === 'undefined' || !charts) { return; }
    Chart.defaults.font.family = chartFont.family;
    Chart.defaults.font.size = 12;
    Chart.defaults.color = '#475569';
    charts.forEach(function (c) {
      var el = document.getElementById(c.id);
      if (!el) { return; }
      if (c.type === 'line' || c.type === 'line2') { lineChart(el, c); }
      else { roundChart(el, c); }
    });
  };

  document.addEventListener('click', function (ev) {
    var a = ev.target.closest('[data-confirm]');
    if (!a) { return; }
    if (!window.confirm(a.getAttribute('data-confirm'))) {
      ev.preventDefault();
      ev.stopPropagation();
    }
  });

  document.addEventListener('keydown', function (ev) {
    if (ev.key === 'Escape') { document.body.classList.remove('sidebar-open'); }
  });
  document.addEventListener('click', function (ev) {
    var a = ev.target.closest('.side-nav a');
    if (a) { document.body.classList.remove('sidebar-open'); }
  });
})();
