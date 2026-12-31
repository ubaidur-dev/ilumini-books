
(function () {
  var acct = null;
  var editAcct = false, justSaved = false;
  function save() { try { document.dispatchEvent(new CustomEvent('ilumini-account')); } catch (e) {} }
  
  
  function fallbackName(em) {
    return em.split('@')[0]
      .replace(/[._-]+/g, ' ')
      .replace(/\b\w/g, function (c) { return c.toUpperCase(); })
      .trim();
  }
  
  
  
  function firstWord(s) { return s ? s.trim().split(/\s+/)[0] : ''; }
  function esc(s) { return String(s).replace(/[&<>"]/g, function (c) { return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;' }[c]; }); }
  function $(id) { return document.getElementById(id); }
  
  
  
  
  
  function freshCsrf() {
    var m = document.cookie.match(/(?:^|; )XSRF-TOKEN=([^;]*)/);
    return m ? decodeURIComponent(m[1]) : '';
  }
  function renewCsrf() {
    return fetch('/', { method: 'GET', credentials: 'same-origin', headers: { 'Accept': 'text/html' } }).catch(function () {});
  }
  function rawApi(url, method, body) {
    return fetch(url, {
      method: method,
      headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-XSRF-TOKEN': freshCsrf() },
      body: body ? JSON.stringify(body) : undefined
    }).then(function (r) {
      return r.json().catch(function () { return {}; }).then(function (data) { return { ok: r.ok, status: r.status, data: data }; });
    });
  }
  function api(url, method, body) {
    return rawApi(url, method, body).then(function (res) {
      if (res.status !== 419) return res;

      return renewCsrf().then(function () { return rawApi(url, method, body); }).then(function (retry) {
        if (retry.status === 419) {
          retry.data = { message: 'Your session expired. Please try again.' };
        }
        return retry;
      });
    });
  }
  
  
  
  
  
  function loadCharsFor(em) { try { var old = JSON.parse(localStorage.getItem(CHARS)); if (old && old.email === em) return old.list || []; } catch (e) {} return []; }
  function setSignedIn(user, justRegistered) {
    acct = { first: user.first || (user.name ? firstWord(user.name) : '') || fallbackName(user.email), last: user.last || '', email: user.email, isNew: !!justRegistered, characters: loadCharsFor(user.email) };
    syncOrderCharacters(user.email);
  }
  
  
  
  
  
  
  
  
  function syncOrderCharacters(email) {
    fetch('/my-orders?email=' + encodeURIComponent(email), { headers: { Accept: 'application/json' } })
      .then(function (r) { return r.ok ? r.json() : { orders: [] }; })
      .then(function (data) {
        if (!acct || acct.email !== email) return;
        var oldById = {};
        (acct.characters || []).forEach(function (c) { oldById[c.id] = c; });
        var seen = {}, list = [];
        (data.orders || []).forEach(function (o) {
          if (o.status === 'cancelled' || o.status === 'refunded') return;
          (o.items || []).forEach(function (it) {
            var key = it.character + '|' + it.child_name;
            if (it.character && it.child_name && !seen[key]) {
              seen[key] = 1;
              var id = 'o' + key.replace(/[^a-z0-9]/gi, '');
              var prev = oldById[id];
              list.push({ id: id, name: (prev && prev.name) || it.child_name, gender: (prev && prev.gender) || '', img: it.character });
            }
          });
        });
        acct.characters = list; save();
        if (tab === 'chars') paintTab();
      })
      .catch(function () {});
  }

  

  var I = {
    user: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="8" r="4"/><path d="M4 21c1.5-4 4.5-6 8-6s6.5 2 8 6"/></svg>',
    mail: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="3"/><path d="m4 7 8 6 8-6"/></svg>',
    box: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 7.5 12 3l9 4.5v9L12 21l-9-4.5Z"/><path d="m3 7.5 9 4.5 9-4.5M12 12v9"/></svg>',
    star: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="9" r="5"/><path d="M5 21c1.3-3.5 4-5 7-5s5.7 1.5 7 5"/></svg>',
    cal: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="5" width="18" height="16" rx="3"/><path d="M3 10h18M8 3v4M16 3v4"/></svg>',
    g: '<svg viewBox="0 0 24 24" aria-hidden="true"><path fill="#4285F4" d="M23 12.3c0-.8-.1-1.6-.2-2.3H12v4.4h6.2a5.3 5.3 0 0 1-2.3 3.5v2.9h3.7c2.2-2 3.4-5 3.4-8.5Z"/><path fill="#34A853" d="M12 23.5c3.1 0 5.7-1 7.6-2.8l-3.7-2.9c-1 .7-2.3 1.1-3.9 1.1-3 0-5.5-2-6.4-4.7H1.8v3A11.5 11.5 0 0 0 12 23.5Z"/><path fill="#FBBC05" d="M5.6 14.2a6.9 6.9 0 0 1 0-4.4v-3H1.8a11.5 11.5 0 0 0 0 10.4Z"/><path fill="#EA4335" d="M12 5.1c1.7 0 3.2.6 4.4 1.7l3.3-3.3A11.5 11.5 0 0 0 1.8 6.8l3.8 3C6.5 7.1 9 5.1 12 5.1Z"/></svg>',
    check: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 13l4 4L19 7"/></svg>',
    clock: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 7.5v5l3.5 2"/></svg>',
    truck: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="1.5" y="7" width="12.5" height="9.5"/><path d="M14 10.5h4l3.5 3v3h-7.5z"/><circle cx="6" cy="19" r="1.7"/><circle cx="17.5" cy="19" r="1.7"/></svg>',
    xmark: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg>'
  };

  var wrap = document.createElement('div');
  wrap.innerHTML =
    '<div class="ac-back" id="ac" hidden><div class="ac-modal" role="dialog" aria-modal="true" aria-labelledby="ac-title">' +
      '<button class="ac-x" type="button" id="ac-x" aria-label="Close">&times;</button>' +
      '<div class="ac-seg" role="tablist"><button type="button" id="ac-tab-in" class="on" role="tab">Sign In</button><button type="button" id="ac-tab-up" role="tab">Create Account</button></div>' +
      '<form class="ac-view" id="ac-v1" novalidate>' +
        '<h2 id="ac-title">Welcome back!</h2>' +
        '<p class="ac-sub" id="ac-sub1">Sign in with your email and password.</p>' +
        '<label class="ac-field"><span>Email</span><input class="ac-input" id="ac-email" type="email" autocomplete="email" placeholder="you@example.com"></label>' +
        '<div id="ac-pwbox">' + '<label class="ac-field"><span>Password</span><div class="ac-pw"><input class="ac-input" id="ac-pass" type="password" autocomplete="current-password"><button class="ac-show" type="button" data-show="ac-pass">Show</button></div></label>' +
        '<button class="ac-link ac-forgot" type="button" id="ac-forgot">Forgot password?</button></div>' +
        '<p class="ac-err" id="ac-err1" role="alert"></p>' +
        '<button class="ac-go" type="submit" id="ac-go1">Sign In</button>' +
        '<p class="ac-swap" style="margin-top:12px"><button class="ac-link" type="button" id="ac-mode">Email me a sign-in code instead</button></p>' +
        '<div class="ac-or">or</div>' +
        '<button class="ac-alt" type="button" id="ac-google">' + I.g + 'Continue with Google</button>' +
        '<p class="ac-swap">New to Ilumini? <button class="ac-link" type="button" data-go="up">Create an account</button></p>' +
      '</form>' +
      '<form class="ac-view" id="ac-v0" novalidate hidden>' +
        '<h2>Create your account</h2>' +
        '<p class="ac-sub">Join the Ilumini family. It only takes a moment.</p>' +
        '<ul class="ac-perks"><li>Track your orders</li><li>Save your child&rsquo;s character for future books</li><li>Manage your subscription</li></ul>' +
        '<div class="ac-two"><label class="ac-field"><span>First name</span><input class="ac-input" id="ac-first" autocomplete="given-name"></label><label class="ac-field"><span>Last name</span><input class="ac-input" id="ac-last" autocomplete="family-name"></label></div>' +
        '<label class="ac-field"><span>Email</span><input class="ac-input" id="ac-email2" type="email" autocomplete="email" placeholder="you@example.com"></label>' +
        '<label class="ac-field"><span>Password</span><div class="ac-pw"><input class="ac-input" id="ac-pass2" type="password" autocomplete="new-password"><button class="ac-show" type="button" data-show="ac-pass2">Show</button></div></label>' +
        '<p class="ac-hint2">At least 8 characters.</p>' +
        '<label class="ac-opt"><input type="checkbox" id="ac-news" checked><span>Email me new stories and special offers. You can unsubscribe anytime.</span></label>' +
        '<p class="ac-err" id="ac-err0" role="alert"></p>' +
        '<button class="ac-go" type="submit">Create Account</button>' +
        '<div class="ac-or">or</div>' +
        '<button class="ac-alt" type="button" id="ac-google2">' + I.g + 'Sign up with Google</button>' +
        '<p class="ac-fine">By creating an account, you agree to our <a href="terms.php">Terms &amp; Conditions</a> and <a href="privacy.php">Privacy Policy</a>.</p>' +
        '<p class="ac-swap">Already have an account? <button class="ac-link" type="button" data-go="in">Sign in</button></p>' +
      '</form>' +
      '<form class="ac-view" id="ac-v3" novalidate hidden>' +
        '<div class="ac-badge">' + I.mail + '</div>' +
        '<h2>Reset your password</h2>' +
        '<p class="ac-sub">Enter your email and we&rsquo;ll send you a link to create a new password.</p>' +
        '<p class="ac-ok" id="ac-ok3" hidden></p>' +
        '<label class="ac-field" id="ac-f3"><span>Email</span><input class="ac-input" id="ac-email3" type="email" autocomplete="email" placeholder="you@example.com"></label>' +
        '<p class="ac-err" id="ac-err3" role="alert"></p>' +
        '<button class="ac-go" type="submit" id="ac-go3">Send Reset Link</button>' +
        '<div class="ac-links"><button class="ac-link" type="button" data-go="in">Back to Sign In</button></div>' +
      '</form>' +
      '<form class="ac-view" id="ac-v2" novalidate hidden>' +
        '<div class="ac-badge">' + I.mail + '</div>' +
        '<h2 id="ac-h2">Check your email</h2>' +
        '<p class="ac-sub">We sent a 6-digit code to <b id="ac-to"></b>. <span id="ac-why">Enter it below to sign in.</span></p>' +
        '<div class="ac-code" id="ac-code">' + [0, 1, 2, 3, 4, 5].map(function (i) { return '<input inputmode="numeric" maxlength="1" aria-label="Digit ' + (i + 1) + '">'; }).join('') + '</div>' +
        '<p class="ac-err" id="ac-err2" role="alert"></p>' +
        '<button class="ac-go" type="submit">Sign In</button>' +
        '<div class="ac-links"><button class="ac-link" type="button" id="ac-resend">Resend code</button><button class="ac-link" type="button" id="ac-back">Use a different email</button></div>' +
      '</form>' +
    '</div></div>' +
    '<div class="cd-toast" id="ac-toast" role="status" aria-live="polite"></div>' +
    '<div class="ad-back" id="ad-back"></div>' +
    '<aside class="ad" id="ad" role="dialog" aria-modal="true" aria-labelledby="ad-title" aria-hidden="true">' +
      '<div class="ad-head"><div class="ad-hi"><span class="ad-av" id="ad-av"></span><div><h2 id="ad-title">My Account</h2><p id="ad-email"></p></div></div><button class="ac-x" style="position:static" type="button" id="ad-x" aria-label="Close">&times;</button></div>' +
      '<div class="ad-tabs" role="tablist"><button type="button" data-t="orders" class="on">Orders</button><button type="button" data-t="chars">Characters</button><button type="button" data-t="subs">Subscriptions</button><button type="button" data-t="details">Account</button></div>' +
      '<div class="ad-body" id="ad-body"></div>' +
      '<div class="ad-foot"><button class="ad-out" type="button" id="ad-out">Sign Out</button></div>' +
    '</aside>';
  document.body.appendChild(wrap);

  var ac = $('ac'), ad = $('ad'), adBack = $('ad-back'), lastFocus = null, tab = 'orders';
  var acToastT;
  function acToast(msg) { var el = $('ac-toast'); el.textContent = msg; el.classList.add('show'); clearTimeout(acToastT); acToastT = setTimeout(function () { el.classList.remove('show'); }, 2600); }
  function show(v) {
    $('ac-v0').hidden = v !== 0; $('ac-v1').hidden = v !== 1; $('ac-v3').hidden = v !== 3;
    document.querySelector('.ac-seg').hidden = v >= 2;
    $('ac-tab-in').classList.toggle('on', v === 1); $('ac-tab-up').classList.toggle('on', v === 0);
    $('ac-tab-in').setAttribute('aria-selected', v === 1); $('ac-tab-up').setAttribute('aria-selected', v === 0);
  }
  $('ac-tab-in').addEventListener('click', function () { show(1); $('ac-email').focus(); });
  $('ac-tab-up').addEventListener('click', function () { show(0); $('ac-first').focus(); });
  document.querySelectorAll('[data-go]').forEach(function (b) { b.addEventListener('click', function () { if (b.dataset.go === 'up') { show(0); $('ac-first').focus(); } else { show(1); $('ac-email').focus(); } }); });
  function openSign() { lastFocus = document.activeElement; $('ac-pass').value = ''; show(1); $('ac-err1').textContent = ''; $('ac-err0').textContent = ''; ac.hidden = false; document.body.classList.add('cd-lock'); setTimeout(function () { $('ac-email').focus(); }, 30); }
  function closeSign() { ac.hidden = true; document.body.classList.remove('cd-lock'); if (lastFocus && lastFocus.focus) lastFocus.focus(); }
  $('ac-x').addEventListener('click', closeSign);
  ac.addEventListener('click', function (e) { if (e.target === ac) closeSign(); });
  
  
  
  [$('ac-mode'), $('ac-google'), $('ac-google2'), document.querySelector('#ac-v1 .ac-or'), document.querySelector('#ac-v0 .ac-or')].forEach(function (el) { if (el) el.hidden = true; });

  $('ac-v1').addEventListener('submit', function (e) {
    e.preventDefault();
    var em = $('ac-email').value.trim();
    if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(em)) { $('ac-err1').textContent = 'Please enter a valid email.'; return; }
    if (!$('ac-pass').value) { $('ac-err1').textContent = 'Please enter your password.'; $('ac-pass').focus(); return; }
    $('ac-err1').textContent = '';
    var btn = $('ac-go1'); btn.disabled = true; var prevText = btn.textContent; btn.textContent = 'Signing in\u2026';
    api('/login', 'POST', { email: em, password: $('ac-pass').value, remember: true }).then(function (res) {
      btn.disabled = false; btn.textContent = prevText;
      if (res.ok && res.data.user) { setSignedIn(res.data.user, false); closeSign(); paintHeader(); openAccount(); }
      else { $('ac-err1').textContent = res.data.message || 'Incorrect email or password.'; }
    }).catch(function () { btn.disabled = false; btn.textContent = prevText; $('ac-err1').textContent = 'Could not reach the server. Please try again.'; });
  });
  document.querySelectorAll('[data-show]').forEach(function (b) { b.addEventListener('click', function () { var i = $(b.dataset.show); var s = i.type === 'password'; i.type = s ? 'text' : 'password'; b.textContent = s ? 'Hide' : 'Show'; i.focus(); }); });
  $('ac-forgot').addEventListener('click', function () { $('ac-email3').value = $('ac-email').value; $('ac-ok3').hidden = true; $('ac-f3').hidden = false; $('ac-go3').hidden = false; $('ac-err3').textContent = ''; show(3); $('ac-email3').focus(); });
  $('ac-v3').addEventListener('submit', function (e) {
    e.preventDefault();
    var em = $('ac-email3').value.trim();
    if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(em)) { $('ac-err3').textContent = 'Please enter a valid email.'; return; }
    $('ac-err3').textContent = ''; $('ac-f3').hidden = true; $('ac-go3').hidden = true;
    var ok = $('ac-ok3'); ok.textContent = 'Check your inbox! If an account exists for ' + em + ', we\u2019ve sent a link to reset your password.'; ok.hidden = false;
  });
  $('ac-v0').addEventListener('submit', function (e) {
    e.preventDefault();
    var f = $('ac-first').value.trim(), l = $('ac-last').value.trim(), em = $('ac-email2').value.trim(), pw = $('ac-pass2').value;
    if (!f) { $('ac-err0').textContent = 'Please enter your first name.'; $('ac-first').focus(); return; }
    if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(em)) { $('ac-err0').textContent = 'Please enter a valid email.'; $('ac-email2').focus(); return; }
    if (pw.length < 8) { $('ac-err0').textContent = 'Please choose a password with at least 8 characters.'; $('ac-pass2').focus(); return; }
    $('ac-err0').textContent = '';
    var btn = e.target.querySelector('.ac-go'); btn.disabled = true; var prevText = btn.textContent; btn.textContent = 'Creating your account\u2026';
    api('/register', 'POST', { name: (f + ' ' + l).trim(), email: em, password: pw, password_confirmation: pw }).then(function (res) {
      btn.disabled = false; btn.textContent = prevText;
      if (res.ok && res.data.user) {
        setSignedIn(res.data.user, true);
        acToast('Your account has been created!');
        closeSign(); paintHeader(); openAccount();
      } else {
        $('ac-err0').textContent = res.data.message || (res.data.errors && Object.values(res.data.errors)[0][0]) || 'Could not create your account. Please try again.';
      }
    }).catch(function () { btn.disabled = false; btn.textContent = prevText; $('ac-err0').textContent = 'Could not reach the server. Please try again.'; });
  });

  function signOut() {
    api('/logout', 'POST').catch(function () {}).then(function () {
      if (acct) { try { localStorage.setItem(CHARS, JSON.stringify({ email: acct.email, list: acct.characters || [] })); } catch (e) {} }
      acct = null; save(); closeAccount(); paintHeader();
    });
  }
  var CHARS = 'ilumini-chars-v1';
  function addChar(c) {
    if (!acct || !c || !c.img || !c.name) return null;
    acct.characters = acct.characters || [];
    for (var i = 0; i < acct.characters.length; i++) { var x = acct.characters[i]; if (x.img === c.img && x.name === c.name) { if (c.gender && !x.gender) { x.gender = c.gender; save(); } return x; } }
    var n = { id: 'c' + Date.now().toString(36) + Math.floor(Math.random() * 1e4), name: c.name, gender: c.gender || '', img: c.img };
    acct.characters.push(n); save(); return n;
  }
  window.iluminiAccount = {
    signedIn: function () { return !!acct; },
    characters: function () { return acct ? (acct.characters || []).slice() : []; },
    saveCharacter: function (c) { return addChar(c); },
    updateCharacter: function (id, f) { if (!acct) return; (acct.characters || []).forEach(function (c) { if (c.id === id) { if (f.name) c.name = f.name; if (f.gender) c.gender = f.gender; } }); save(); },
    removeCharacter: function (id) { if (!acct) return; acct.characters = (acct.characters || []).filter(function (c) { return c.id !== id; }); save(); },
    name: function () { return acct ? (acct.first || '') : ''; },
    signUp: function () { openSign(); var b = document.getElementById('ac-tab-up'); if (b) b.click(); },
    open: function () { acct ? openAccount() : openSign(); }
  };

  function paintHeader() {
    document.querySelectorAll('.signin, .nav-signin a').forEach(function (a) {
      a.removeAttribute('data-mock');
      var nm = acct && acct.first ? firstWord(acct.first) : '';
      if (nm.length > 12) nm = nm.slice(0, 11) + '\u2026';
      a.textContent = acct ? (nm || 'My Account') : 'Sign In';
      if (acct) a.setAttribute('aria-label', 'My Account'); else a.removeAttribute('aria-label');
      a.classList.toggle('is-in', !!acct && a.classList.contains('signin'));
    });
  }
  function empty(icon, title, text, btn) {
    return '<div class="ad-empty">' + icon + '<h3>' + title + '</h3><p>' + text + '</p>' + (btn ? '<a class="pill" href="our-books.php">' + btn + '</a>' : '') + '</div>';
  }
  function emptyOrders() {
    return empty(I.box, 'No orders yet', 'When you place an order, you&rsquo;ll see its status and tracking here, and you can buy any book again in one tap.', 'Explore Our Books');
  }
  function fmtDate(d) {
    if (!d) return '';
    var dt = new Date(d + 'T00:00:00');
    if (isNaN(dt)) return d;
    return dt.toLocaleDateString(ES() ? 'es' : 'en-US', { year: 'numeric', month: 'short', day: 'numeric' });
  }
  function fmtTime(at) {
    if (!at) return '';
    var dt = new Date(at);
    if (isNaN(dt)) return '';
    return dt.toLocaleTimeString(ES() ? 'es' : 'en-US', { hour: 'numeric', minute: '2-digit' });
  }
  function statusLabel(s) { return (s || '').charAt(0).toUpperCase() + (s || '').slice(1); }
  var STATUS_ICON = { pending: I.clock, paid: I.check, processing: I.clock, shipped: I.truck, delivered: I.check, cancelled: I.xmark, refunded: I.xmark };
  
  
  var JOURNEY = ['pending', 'paid', 'processing', 'shipped', 'delivered'];
  var TERMINAL = { cancelled: 1, refunded: 1 };
  
  
  
  
  
  
  
  
  function buildTimeline(order) {
    var byStatus = {};
    (order.history || []).forEach(function (h) { byStatus[h.status] = h; });
    var reached = (order.history || []).slice()
      .sort(function (a, b) { return new Date(a.at || a.date) - new Date(b.at || b.date); })
      .map(function (h) { return { status: h.status, reached: true, date: h.date, at: h.at, terminal: !!TERMINAL[h.status] }; });
    var steps = reached;
    if (!TERMINAL[order.status]) {
      
      
      
      
      var maxIdx = -1;
      reached.forEach(function (h) { var idx = JOURNEY.indexOf(h.status); if (idx > maxIdx) maxIdx = idx; });
      JOURNEY.forEach(function (s, idx) {
        if (idx > maxIdx && !byStatus[s]) steps.push({ status: s, reached: false });
      });
    }
    var lastReached = -1;
    steps.forEach(function (s, i) { if (s.reached) lastReached = i; });
    if (lastReached > -1) steps[lastReached].current = true;
    return steps;
  }
  function renderOrders(orders) {
    if (!orders || !orders.length) return emptyOrders();
    return '<ul class="ad-olist">' + orders.map(function (o, i) {
      var first = (o.items && o.items[0]) || {};
      var more = o.items && o.items.length > 1 ? ' + ' + (o.items.length - 1) + ' more' : '';
      var timeline = buildTimeline(o);
      return '<li class="ad-oitem" data-o="' + i + '">' +
        '<div class="ad-ohead">' +
          (first.image ? '<img class="ad-oimg" src="' + esc(first.image) + '" alt="">' : '<span class="ad-oimg ad-oicon">' + I.box + '</span>') +
          '<div class="ad-oinfo">' +
            '<b>' + esc(first.name || o.order_number) + esc(more) + '</b>' +
            '<p class="ad-ometa">' + esc(o.order_number) + (o.date ? ' | Placed ' + esc(fmtDate(o.date)) : '') + '</p>' +
          '</div>' +
          '<span class="ad-obadge st-' + esc(o.status || '') + '">' + esc(statusLabel(o.status)) + '</span>' +
        '</div>' +
        '<div class="ad-ofoot">' +
          '<span class="ad-ometa">' + (o.items ? o.items.length : 0) + ' item' + (o.items && o.items.length === 1 ? '' : 's') + '</span>' +
          '<span class="ad-ototal">$' + Number(o.total || 0).toFixed(2) + '</span>' +
        '</div>' +
        (timeline.length ? '<button type="button" class="ad-otoggle" data-act="history">View order history</button>' +
          '<ol class="ad-tl" hidden>' + timeline.map(function (s) {
            var icon = STATUS_ICON[s.status] || I.box;
            var cls = 'ad-tl-item st-' + esc(s.status || '') + (s.current ? ' is-current' : '') + (s.terminal ? ' is-terminal' : '') + (!s.reached ? ' is-pending' : '');
            var meta = s.reached
              ? '<span>' + esc(fmtDate(s.date)) + (s.at ? ' <span class="ad-tl-time">' + esc(fmtTime(s.at)) + '</span>' : '') + '</span>'
              : '';
            return '<li class="' + cls + '">' +
              '<span class="ad-tl-dot">' + icon + '</span>' +
              '<div class="ad-tl-body"><b>' + esc(statusLabel(s.status)) + '</b>' + meta + '</div>' +
            '</li>';
          }).join('') + '</ol>' : '') +
      '</li>';
    }).join('') + '</ul>';
  }
  var editing = null;
  function ES() { return document.documentElement.lang === 'es'; }
  function paintTab() {
    document.querySelectorAll('.ad-tabs button').forEach(function (b) { b.classList.toggle('on', b.dataset.t === tab); b.setAttribute('aria-selected', b.dataset.t === tab); });
    var body = $('ad-body');
    if (tab === 'orders') {
      body.innerHTML = '<p class="ad-muted" style="text-align:center;padding:40px 0;">Loading your orders&hellip;</p>';
      fetch('/my-orders?email=' + encodeURIComponent(acct.email), { headers: { Accept: 'application/json' } })
        .then(function (r) { return r.ok ? r.json() : { orders: [] }; })
        .then(function (data) { if (tab === 'orders') body.innerHTML = renderOrders(data.orders); })
        .catch(function () { if (tab === 'orders') body.innerHTML = emptyOrders(); });
    }
    else if (tab === 'chars') {
      var cs = acct.characters || [];
      body.innerHTML = cs.length
        ? '<ul class="ad-clist">' + cs.map(function (c) {
            if (editing === c.id) return '<li class="ad-citem is-edit" data-id="' + c.id + '"><img src="' + esc(c.img) + '" alt=""><div class="ad-cedit"><input class="ac-input" data-f="name" maxlength="14" value="' + esc(c.name) + '" aria-label="Child&rsquo;s name"><div class="ad-gsel"><button type="button" data-g="boy"' + (c.gender === 'boy' ? ' class="on"' : '') + '>Boy</button><button type="button" data-g="girl"' + (c.gender === 'girl' ? ' class="on"' : '') + '>Girl</button></div><div class="ad-cbtns"><button type="button" class="ad-mini on" data-act="save">Save</button><button type="button" class="ad-mini" data-act="cancel">Cancel</button></div></div></li>';
            return '<li class="ad-citem" data-id="' + c.id + '"><img src="' + esc(c.img) + '" alt="' + esc(c.name) + '&rsquo;s character"><div class="ad-cinfo"><b>' + esc(c.name) + '</b><span>' + (c.gender === 'girl' ? 'Girl' : c.gender === 'boy' ? 'Boy' : '') + '</span><div class="ad-cbtns"><a class="ad-mini on" href="our-books.php" data-act="book">Create a book</a><button type="button" class="ad-mini" data-act="edit">Edit</button><button type="button" class="ad-mini" data-act="del">Delete</button></div></div></li>';
          }).join('') + '</ul><p class="ad-note">Choose a saved character on any book page to skip the photo upload. Perfect for families with several little readers.</p>'
        : empty(I.star, 'No characters yet', 'Characters you create are saved here, so you can make more books for each child without uploading a new photo.', 'Create a Character');
      body.querySelectorAll('[data-act]').forEach(function (btn) {
        btn.addEventListener('click', function (e) {
          var li = btn.closest('[data-id]'), id = li.dataset.id, list = acct.characters, c = list.filter(function (x) { return x.id === id; })[0];
          var act = btn.dataset.act;
          if (act === 'book') { try { sessionStorage.setItem('ilumini-pick-char', id); } catch (er) {} return; }
          e.preventDefault();
          if (act === 'edit') { editing = id; paintTab(); var inp = body.querySelector('[data-f="name"]'); if (inp) inp.focus(); }
          else if (act === 'cancel') { editing = null; paintTab(); }
          else if (act === 'save') {
            var nm = li.querySelector('[data-f="name"]').value.trim(), g = li.querySelector('.ad-gsel .on');
            if (nm) c.name = nm; if (g) c.gender = g.dataset.g; editing = null; save(); paintTab();
          }
          else if (act === 'del') { if (confirm(ES() ? '¿Borrar el personaje de ' + c.name + '? No se puede deshacer.' : 'Delete ' + c.name + '’s character? This can’t be undone.')) { acct.characters = list.filter(function (x) { return x.id !== id; }); save(); paintTab(); } }
        });
      });
      body.querySelectorAll('.ad-gsel button').forEach(function (g) { g.addEventListener('click', function () { g.parentNode.querySelectorAll('button').forEach(function (x) { x.classList.toggle('on', x === g); }); }); });
    }
    else if (tab === 'subs') body.innerHTML = empty(I.cal, 'No active subscriptions', 'Get 4 personalized books for $26.99 each, all at once or one a month. Your upcoming books and delivery dates will show here.', 'Start a Subscription');
    else {
      var pwIn = function (id, ac) { return '<div class="ac-pw"><input class="ac-input" id="' + id + '" type="password" autocomplete="' + ac + '"><button class="ac-show" type="button" data-show="' + id + '">Show</button></div>'; };
      var row = function (k, v) { return '<div class="ad-row"><span>' + k + '</span><b>' + esc(v || '') + '</b></div>'; };
      body.innerHTML = '<h3 class="ad-h">Personal details</h3>' + (!editAcct ?
        row('First name', acct.first) + row('Last name', acct.last) + row('Email', acct.email) +
        '<p class="ad-ok" id="ad-eok"' + (justSaved ? '' : ' hidden') + '>Changes saved.</p>' +
        '<div class="ad-morewrap"><button type="button" class="ad-textlink" id="ad-editacct">Changes to my account</button></div>'
      :
        '<div class="ad-eform"><label class="ad-elab">First name<input class="ac-input" id="ad-efirst" maxlength="40" autocomplete="given-name" value="' + esc(acct.first || '') + '"></label>' +
        '<label class="ad-elab">Last name<input class="ac-input" id="ad-elast" maxlength="40" autocomplete="family-name" value="' + esc(acct.last || '') + '"></label>' +
        '<label class="ad-elab">Email<input class="ac-input" id="ad-eemail" type="email" maxlength="120" autocomplete="email" value="' + esc(acct.email) + '"></label>' +
        '<div class="ad-pwrow" id="ad-epwrow" hidden><label class="ad-elab">Current password' + pwIn('ad-epass', 'current-password') + '</label><p class="ad-hint">Enter your password to change your email.</p></div>' +
        '<p class="ad-err" id="ad-eerr" hidden></p>' +
        '<div class="ad-cbtns"><button type="button" class="ad-mini on" id="ad-esave">Save changes</button><button type="button" class="ad-mini" id="ad-ecancel">Cancel</button></div></div>' +
        '<div class="ad-more" id="ad-more">' +
          '<button type="button" class="ad-textlink" id="ad-cpwbtn">Change password</button>' +
          '<div class="ad-eform ad-sub" id="ad-cpw" hidden><label class="ad-elab">Current password' + pwIn('ad-cpold', 'current-password') + '</label><label class="ad-elab">New password' + pwIn('ad-cpnew', 'new-password') + '</label><p class="ad-hint">At least 8 characters</p><p class="ad-err" id="ad-cperr" hidden></p><div class="ad-cbtns"><button type="button" class="ad-mini on" id="ad-cpsave">Save password</button><button type="button" class="ad-mini" id="ad-cpcancel">Cancel</button></div></div>' +
          '<p class="ad-ok" id="ad-cpok" hidden>Your password has been updated.</p>' +
          '<button type="button" class="ad-textlink" data-forgot>Forgot password?</button>' +
          '<p class="ad-ok" id="ad-fpok" hidden></p>' +
          '<div id="ad-delwrap"><button type="button" class="ad-textlink" id="ad-delacct">Delete my account</button></div>' +
        '</div>');
      justSaved = false;
      if (!editAcct) { $('ad-editacct').addEventListener('click', function () { editAcct = true; paintTab(); $('ad-efirst').focus(); }); return; }
      body.querySelectorAll('[data-show]').forEach(function (b) { b.addEventListener('click', function () { var i = $(b.dataset.show); var s = i.type === 'password'; i.type = s ? 'text' : 'password'; b.textContent = s ? (ES() ? 'Ocultar' : 'Hide') : (ES() ? 'Mostrar' : 'Show'); }); });
      var emIn = $('ad-eemail'), pwRow = $('ad-epwrow'), err = $('ad-eerr');
      var fail = function (el, en, es, focus) { el.textContent = ES() ? es : en; el.hidden = false; if (focus) focus.focus(); };
      emIn.addEventListener('input', function () { pwRow.hidden = emIn.value.trim().toLowerCase() === acct.email.toLowerCase(); });
      $('ad-ecancel').addEventListener('click', function () { editAcct = false; paintTab(); });
      $('ad-esave').addEventListener('click', function () {
        err.hidden = true;
        var em = emIn.value.trim(), first = $('ad-efirst').value.trim(), last = $('ad-elast').value.trim();
        if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(em)) return fail(err, 'Please enter a valid email.', 'Escribe un email válido.', emIn);
        if (em.toLowerCase() !== acct.email.toLowerCase() && !$('ad-epass').value) return fail(err, 'Please enter your password to change your email.', 'Escribe tu contraseña para cambiar tu email.', $('ad-epass'));
        var btn = this; btn.disabled = true; var prevText = btn.textContent; btn.textContent = 'Saving\u2026';
        api('/account/profile', 'POST', { first: first, last: last, email: em, current_password: $('ad-epass').value || null }).then(function (res) {
          btn.disabled = false; btn.textContent = prevText;
          if (!res.ok) return fail(err, res.data.message || 'Could not save your changes.', res.data.message || 'No se pudieron guardar los cambios.');
          acct.first = res.data.user.first; acct.last = res.data.user.last; acct.email = res.data.user.email;
          save(); paintHeader();
          $('ad-av').textContent = (acct.first || acct.email).charAt(0); $('ad-email').textContent = acct.email;
          $('ad-title').textContent = acct.first ? (ES() ? '¡Hola, ' : 'Hi, ') + firstWord(acct.first) + '!' : (ES() ? 'Mi cuenta' : 'My Account');
          editAcct = false; justSaved = true; paintTab();
        }).catch(function () { btn.disabled = false; btn.textContent = prevText; fail(err, 'Could not reach the server. Please try again.', 'No se pudo conectar con el servidor.'); });
      });
      $('ad-cpwbtn').addEventListener('click', function () { $('ad-cpw').hidden = false; $('ad-cpok').hidden = true; this.hidden = true; $('ad-cpold').focus(); });
      $('ad-cpcancel').addEventListener('click', function () { $('ad-cpw').hidden = true; $('ad-cpwbtn').hidden = false; $('ad-cpold').value = ''; $('ad-cpnew').value = ''; $('ad-cperr').hidden = true; });
      $('ad-cpsave').addEventListener('click', function () {
        var e2 = $('ad-cperr'); e2.hidden = true;
        if (!$('ad-cpold').value) return fail(e2, 'Please enter your current password.', 'Escribe tu contraseña actual.', $('ad-cpold'));
        if ($('ad-cpnew').value.length < 8) return fail(e2, 'Please choose a password with at least 8 characters.', 'Elige una contraseña de al menos 8 caracteres.', $('ad-cpnew'));
        var btn = this; btn.disabled = true; var prevText = btn.textContent; btn.textContent = 'Saving\u2026';
        api('/account/password', 'POST', { current_password: $('ad-cpold').value, password: $('ad-cpnew').value }).then(function (res) {
          btn.disabled = false; btn.textContent = prevText;
          if (!res.ok) return fail(e2, res.data.message || 'Could not change your password.', res.data.message || 'No se pudo cambiar la contraseña.');
          $('ad-cpcancel').click(); $('ad-cpok').hidden = false;
        }).catch(function () { btn.disabled = false; btn.textContent = prevText; fail(e2, 'Could not reach the server. Please try again.', 'No se pudo conectar con el servidor.'); });
      });
      body.querySelectorAll('[data-forgot]').forEach(function (b) { b.addEventListener('click', function () { var m = $('ad-fpok'); m.textContent = ES() ? 'Revisa tu correo: te enviamos un enlace a ' + acct.email + ' para crear una contraseña nueva.' : 'Check your inbox! We sent a link to ' + acct.email + ' to create a new password.'; m.hidden = false; m.scrollIntoView({ block: 'nearest' }); }); });
      $('ad-delacct').addEventListener('click', function () {
        var w = $('ad-delwrap');
        w.innerHTML = '<div class="ad-delbox"><h3 class="ad-h">Delete your account?</h3><p class="ad-muted">This will permanently delete your account, your saved characters and your personal details. Your past orders stay on file for shipping and returns. This can&rsquo;t be undone.</p><div class="ad-delbtns"><button type="button" class="ad-delno" id="ad-delno">Keep my account</button><button type="button" class="ad-delyes" id="ad-delyes">Yes, delete my account</button></div></div>';
        w.scrollIntoView({ block: 'nearest' });
        $('ad-delno').addEventListener('click', function () { paintTab(); });
        $('ad-delyes').addEventListener('click', function () {
          var btn = this; btn.disabled = true; var prevText = btn.textContent; btn.textContent = 'Deleting\u2026';
          api('/account', 'DELETE').then(function (res) {
            if (!res.ok) { btn.disabled = false; btn.textContent = prevText; return; }
            try { localStorage.removeItem(CHARS); } catch (e) {}
            acct = null; save(); closeAccount(); paintHeader();
          }).catch(function () { btn.disabled = false; btn.textContent = prevText; });
        });
        $('ad-delno').focus();
      });
    }
  }
  function openAccount() {
    lastFocus = document.activeElement;
    $('ad-av').textContent = (acct.first || acct.email).charAt(0); $('ad-email').textContent = acct.email;
    $('ad-title').textContent = acct.first ? (acct.isNew ? 'Welcome, ' : 'Hi, ') + firstWord(acct.first) + '!' : 'My Account';
    acct.isNew = false; save();
    paintTab(); ad.classList.add('open'); adBack.classList.add('open'); ad.setAttribute('aria-hidden', 'false'); document.body.classList.add('cd-lock'); $('ad-x').focus();
  }
  function closeAccount() { editAcct = false; ad.classList.remove('open'); adBack.classList.remove('open'); ad.setAttribute('aria-hidden', 'true'); document.body.classList.remove('cd-lock'); if (lastFocus && lastFocus.focus) lastFocus.focus(); }
  $('ad-x').addEventListener('click', closeAccount);
  adBack.addEventListener('click', closeAccount);
  $('ad-out').addEventListener('click', signOut);
  $('ad-body').addEventListener('click', function (e) {
    var btn = e.target.closest('[data-act="history"]');
    if (!btn) return;
    var list = btn.nextElementSibling;
    var show = list.hidden;
    list.hidden = !show;
    btn.textContent = show ? 'Hide order history' : 'View order history';
  });
  document.querySelectorAll('.ad-tabs button').forEach(function (b) { b.addEventListener('click', function () { tab = b.dataset.t; editAcct = false; paintTab(); }); });
  document.addEventListener('keydown', function (e) { if (e.key !== 'Escape') return; if (!ac.hidden) closeSign(); else if (ad.classList.contains('open')) closeAccount(); });

  document.querySelectorAll('.signin, .nav-signin a').forEach(function (a) {
    a.addEventListener('click', function (e) {
      e.preventDefault();
      var nav = document.getElementById('main-nav'), btn = document.getElementById('menu-btn');
      if (nav && nav.classList.contains('open')) { nav.classList.remove('open'); if (btn) btn.setAttribute('aria-expanded', 'false'); }
      acct ? openAccount() : openSign();
    });
  });
  if (window.ILUMINI_USER) setSignedIn(window.ILUMINI_USER);
  paintHeader();
})();