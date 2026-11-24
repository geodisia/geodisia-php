(function () {
  'use strict';
  // Menú móvil
  var burger = document.querySelector('.gd-burger');
  var nav = document.getElementById('gd-nav');
  if (burger && nav) {
    var setOpen = function (open) {
      nav.classList.toggle('is-open', open);
      burger.setAttribute('aria-expanded', String(open));
      burger.setAttribute('aria-label', open ? burger.dataset.labelClose : burger.dataset.labelOpen);
    };
    burger.addEventListener('click', function () { setOpen(!nav.classList.contains('is-open')); });
    nav.addEventListener('click', function (e) { if (e.target.closest('a')) setOpen(false); });
    document.addEventListener('keydown', function (e) { if (e.key === 'Escape') setOpen(false); });
  }

  // Botones de servicio: seleccionar el servicio en el formulario sin recargar
  var select = document.getElementById('f-service');
  document.querySelectorAll('[data-service]').forEach(function (a) {
    a.addEventListener('click', function (e) {
      if (!select) return;
      e.preventDefault();
      select.value = a.dataset.service;
      document.getElementById('contacto').scrollIntoView({ behavior: 'smooth' });
      setTimeout(function () { select.focus({ preventScroll: true }); }, 500);
    });
  });

  // Formulario
  var form = document.getElementById('gd-form');
  if (!form) return;
  var msgs = JSON.parse(document.getElementById('gd-msgs').textContent);
  var errText = JSON.parse(form.dataset.errors);
  var status = document.getElementById('gd-form-status');
  var btn = form.querySelector('button[type=submit]');

  function setError(name, on) {
    var input = form.elements[name];
    var span = document.getElementById('e-' + name);
    if (!input || !span) return;
    if (on) { input.setAttribute('aria-invalid', 'true'); input.setAttribute('aria-describedby', 'e-' + name); span.textContent = errText[name]; span.hidden = false; }
    else { input.removeAttribute('aria-invalid'); span.hidden = true; span.textContent = ''; }
  }
  function validate() {
    var v = function (n) { return (form.elements[n].value || '').trim(); };
    var bad = {
      name: v('name').length < 2,
      email: !/^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(v('email')),
      phone: (function (d) { return d.length < 10 || d.length > 15; })(v('phone').replace(/\D/g, '')),
      service: !v('service'),
      devices: !v('devices'),
      contact_pref: !v('contact_pref'),
      message: v('message').length < 10
    };
    var first = null;
    Object.keys(bad).forEach(function (k) { setError(k, bad[k]); if (bad[k] && !first) first = k; });
    if (first) form.elements[first].focus();
    return !first;
  }

  form.addEventListener('submit', function (e) {
    e.preventDefault();
    status.innerHTML = '';
    if (!validate()) return;
    btn.disabled = true; btn.textContent = form.dataset.sending;
    fetch(form.action, {
      method: 'POST',
      body: new FormData(form),
      credentials: 'same-origin',
      headers: { 'X-Requested-With': 'fetch' }
    })
      .then(function (r) { return r.json().catch(function () { return { status: 'error' }; }); })
      .then(function (data) {
        if (data.csrf && form.elements['csrf']) form.elements['csrf'].value = data.csrf;
        if (data.ts && form.elements['ts']) form.elements['ts'].value = data.ts;

        if (data.status === 'ok') {
          status.appendChild(document.getElementById('gd-tpl-ok').content.cloneNode(true));
          if (window.dataLayer) {
            window.dataLayer.push({
              event: 'generate_lead',
              lead_service: form.elements['service'] ? form.elements['service'].value : ''
            });
          }
          var langVal = (form.elements['lang'] ? form.elements['lang'].value : 'es');
          setTimeout(function () {
            window.location.href = 'gracias.php?lang=' + encodeURIComponent(langVal);
          }, 900);
          form.reset();
        } else if (data.status === 'invalid') {
          (data.errors || []).forEach(function (k) { setError(k, true); });
        } else {
          var node = document.getElementById('gd-tpl-err').content.cloneNode(true);
          node.querySelector('[data-msg]').textContent = msgs[data.status] || msgs.error;
          status.appendChild(node);
        }
      })
      .catch(function () {
        var node = document.getElementById('gd-tpl-err').content.cloneNode(true);
        node.querySelector('[data-msg]').textContent = msgs.error;
        status.appendChild(node);
      })
      .finally(function () { btn.disabled = false; btn.textContent = form.dataset.submit; });
  });

  // Tracking de eventos de conversión para Google Ads y Analytics
  document.querySelectorAll('a[href*="wa.me"]').forEach(function (el) {
    el.addEventListener('click', function () {
      if (window.dataLayer) {
        window.dataLayer.push({ event: 'contact_whatsapp', link_url: el.href });
      }
    });
  });

  document.querySelectorAll('a[href^="tel:"]').forEach(function (el) {
    el.addEventListener('click', function () {
      if (window.dataLayer) {
        window.dataLayer.push({ event: 'contact_phone', phone_number: el.href.replace('tel:', '') });
      }
    });
  });
})();
