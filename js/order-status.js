(function () {
  'use strict';
  var boxes = document.querySelectorAll('.orderbox[data-order-id]');
  if (!boxes.length) { return; }
  var steps = ['pending', 'preparing', 'out_for_delivery', 'delivered'];

  function apply(o) {
    var box = document.querySelector('.orderbox[data-order-id="' + o.id + '"]');
    if (!box) { return; }
    var badge = box.querySelector('[data-status-badge]');
    if (badge) {
      badge.className = 'status status--' + o.status;
      badge.textContent = o.label;
    }
    var tracker = box.querySelector('[data-tracker]');
    if (tracker) {
      tracker.classList.toggle('tracker--cancelled', o.status === 'cancelled');
      var at = steps.indexOf(o.status);
      tracker.querySelectorAll('li').forEach(function (li, i) {
        li.classList.toggle('is-done', at !== -1 && i <= at);
      });
    }
  }

  function poll() {
    if (document.hidden) { return; }
    fetch('orders_status.php', { credentials: 'same-origin', cache: 'no-store' })
      .then(function (r) { return r.ok ? r.json() : null; })
      .then(function (data) {
        if (!data) { return; }
        data.orders.forEach(apply);
        var pts = document.querySelector('.pointsbar strong');
        if (pts) { pts.textContent = data.points; }
      })
      .catch(function () {});
  }
  setInterval(poll, 15000);
})();
