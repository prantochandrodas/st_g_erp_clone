/* Filters stay put: a report / list opened again (reload, menu, back) shows the last filter, search and date range used on
   it, until Clear is pressed or the filter is changed. Data-entry pages are left out so an entry never lands on an old date. */
(function () {
  var P = location.pathname, K = 'flt:' + P, C = 'fltclr:' + P;
  if (/^\/(production|m|login|logout|api)(\/|$)/.test(P)) return;
  var skip = { _: 1, csrf_token: 1, page: 1 };
  try {
    if (!location.search) {
      var sv = localStorage.getItem(K);
      if (sv && !sessionStorage.getItem(C)) { location.replace(P + sv + location.hash); return; }
      sessionStorage.removeItem(C);
    }
  } catch (e) { /* storage blocked */ }
  document.addEventListener('DOMContentLoaded', function () {
    try {
      var names = {};
      Array.prototype.forEach.call(document.querySelectorAll('form'), function (f) {
        if ((f.getAttribute('method') || 'get').toLowerCase() !== 'get') return;
        Array.prototype.forEach.call(f.elements, function (e) { if (e.name && !skip[e.name]) names[e.name] = 1; });
      });
      if (!Object.keys(names).length) return;
      var q = new URLSearchParams(location.search), keep = new URLSearchParams();
      q.forEach(function (v, k) { if (names[k]) keep.append(k, v); });
      if (location.search) {
        if (keep.toString()) localStorage.setItem(K, '?' + keep.toString()); else localStorage.removeItem(K);
      }
      if (localStorage.getItem(K)) {
        var bar = document.querySelector('form.toolbar, .toolbar form, form[method=get]');
        if (bar && !bar.querySelector('.flt-kept')) {
          var a = document.createElement('a');
          a.className = 'flt-kept no-print'; a.href = P; a.title = 'This page keeps your last filter. Click to clear it.';
          a.textContent = '📌 Filter kept · Clear';
          a.style.cssText = 'align-self:center;font-size:12px;font-weight:700;color:#1d4ed8;background:#eff6ff;border:1px solid #bfdbfe;border-radius:14px;padding:3px 10px;text-decoration:none;white-space:nowrap';
          bar.appendChild(a);
        }
      }
    } catch (e) { /* storage blocked */ }
  });
  document.addEventListener('click', function (e) {          // Clear / Reset (a link to this page with no filter)
    var a = e.target.closest && e.target.closest('a[href]');
    if (!a) return;
    try {
      var u = new URL(a.href, location.href);
      if (u.origin === location.origin && u.pathname === P && !u.search) { localStorage.removeItem(K); sessionStorage.setItem(C, '1'); }
    } catch (x) { /* old browser */ }
  }, true);
})();
