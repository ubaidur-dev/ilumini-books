


(function () {
  
  document.addEventListener('click', function (e) {
    var a = e.target.closest('a[data-mock]');
    if (a) e.preventDefault();
  });

  
  var btn = document.getElementById('menu-btn');
  var nav = document.getElementById('main-nav');
  if (!btn || !nav) return;
  btn.addEventListener('click', function () {
    var open = nav.classList.toggle('open');
    btn.setAttribute('aria-expanded', open);
    btn.setAttribute('aria-label', open ? 'Close menu' : 'Open menu');
  });
  
  nav.addEventListener('click', function (e) {
    if (e.target.closest('a')) { nav.classList.remove('open'); btn.setAttribute('aria-expanded', false); btn.setAttribute('aria-label', 'Open menu'); }
  });
})();



(function () {
  if (!document.getElementById('kid-name')) return; 

  
  var adventures = {
    forest: { img: '/front/ilumini/img/col/pz-forest3.webp', top: 'transparent', top2: 'transparent', stop: '0%', ttop: '1.5%', spine: '#2a1a6e', t1: '#ffffff', t2: '#ffffff', shadow: 'none',
      title: function (n) {
        var fs = n.length > 7 ? Math.round(60 * 7 / n.length) : 60;
        return '<svg class="arc-title forest-arc" viewBox="0 0 400 110" aria-hidden="true"><path id="arc-forest" d="M10,86 L390,86" fill="none"/>'
          + '<text text-anchor="middle" style="font-size:' + fs + 'px"><textPath href="#arc-forest" startOffset="50%">' + n + '</textPath></text></svg>';
      },
      plain: function (n) { return n + ' & The Enchanted Forest'; } },
    david: { img: '/front/ilumini/img/col/pz-david2.webp', top: 'transparent', top2: 'transparent', stop: '0%', ttop: '4%', scale: '1.3', spine: '#123f7a', t1: '#0f2167', t2: '#0f2167', shadow: '0 0 2px #fff, 0 0 10px rgba(255,255,255,.95), 0 0 24px rgba(255,255,255,.85)',
      title: function (n) { return n; },
      plain: function (n) { return n + ' Meets David'; } },
    brother: { img: '/front/ilumini/img/col/pz-brother.webp', top: 'transparent', top2: 'transparent', stop: '0%', ttop: '1.5%', spine: '#1d4fa0', t1: '#f39a1e', t2: '#f39a1e', shadow: 'none',
      title: function (n) {
        var fs = n.length > 7 ? Math.round(64 * 7 / n.length) : 64;
        return '<svg class="arc-title" viewBox="0 0 400 110" aria-hidden="true">'
          + '<text x="200" y="78" text-anchor="middle" transform="rotate(-7 200 78)" style="font-size:' + fs + 'px">' + n + '</text></svg>';
      },
      plain: function (n) { return n + ' and his Baby Brother'; } }
  };
  var input = document.getElementById('kid-name');
  var preview = document.getElementById('preview');
  var img = document.getElementById('preview-img');
  var title = document.getElementById('preview-title');
  var spine = document.getElementById('preview-spine');
  function esc(s) { var d = document.createElement('div'); d.textContent = s; return d.innerHTML; }
  function render() {
    var key = document.querySelector('input[name="adv"]:checked').value;
    var a = adventures[key];
    var raw = input.value.trim() || 'Your child';
    if (img.getAttribute('src') !== a.img) img.setAttribute('src', a.img);
    preview.style.setProperty('--top', a.top);
    preview.style.setProperty('--top2', a.top2);
    preview.style.setProperty('--ttop', a.ttop);
    preview.style.setProperty('--tscale', a.scale || '1');
    if (a.font) preview.style.setProperty('--tfont', a.font); else preview.style.removeProperty('--tfont');
    preview.style.setProperty('--tsmall', a.small || '.52em');
    preview.style.setProperty('--tshadow', a.shadow);
    preview.style.setProperty('--stop', a.stop);
    preview.style.setProperty('--spine', a.spine);
    preview.style.setProperty('--t1', a.t1);
    preview.style.setProperty('--t2', a.t2);
    title.innerHTML = a.title(esc(raw));
    spine.textContent = a.plain(raw);
  }
  input.addEventListener('input', render);
  document.querySelectorAll('input[name="adv"]').forEach(function (r) { r.addEventListener('change', render); });
  render();

  
  document.getElementById('club-form').addEventListener('submit', function (e) {
    e.preventDefault();
    document.getElementById('club-status').textContent = 'Thank you! You\'re on the list.';
  });

})();



(function () {
  if (!document.querySelector('[data-pair]')) return; 

  
  
  
  
  
  var fallbackPairs = [
    { p: '/front/ilumini/img/how/photo.webp', c: '/front/ilumini/img/how/character.webp', pa: 'Photo of a smiling boy with curly brown hair', ca: 'The same boy as an illustrated storybook character' },
    { p: '/front/ilumini/img/how/photo3.webp', c: '/front/ilumini/img/how/character2.webp', pa: 'Photo of a smiling girl with long wavy brown hair', ca: 'The same girl as an illustrated storybook character' }
  ];
  var reduce = window.matchMedia && matchMedia('(prefers-reduced-motion: reduce)').matches;
  document.querySelectorAll('[data-pair]').forEach(function (box) {
    var ph = box.querySelector('[data-pair-photo]'), ch = box.querySelector('[data-pair-char]'), k = 0;
    if (!ph || !ch) return;

    var pairs = fallbackPairs;
    if (box.dataset.pairs) {
      try {
        var parsed = JSON.parse(box.dataset.pairs);
        if (Array.isArray(parsed) && parsed.length) pairs = parsed;
      } catch (e) {  }
    }
    pairs.forEach(function (x) { [x.p, x.c].forEach(function (s) { if (s) { var i = new Image(); i.src = s; } }); });
    if (pairs.length < 2) return; 

    setInterval(function () {
      k = (k + 1) % pairs.length;
      if (!reduce) [ph, ch].forEach(function (im) { im.style.opacity = 0; });
      setTimeout(function () {
        ph.src = pairs[k].p; ch.src = pairs[k].c;
        ph.alt = pairs[k].pa; ch.alt = pairs[k].ca;
        [ph, ch].forEach(function (im) { im.style.opacity = 1; });
      }, reduce ? 0 : 350);
    }, 4000);
  });
})();



(function () {
  if (!document.getElementById('ob-grid')) return; 

  
  
  
  var SUB_P = window.ILUMINI_PRICING || {};
  var SUB_N = SUB_P.bookCount || 4, SUB_HC = SUB_P.hc || 26.99, SUB_SC = SUB_P.sc || 21.99, SUB_SAVE = SUB_P.save || 40;

  
  var fb = document.querySelectorAll('.ob-filter'), cardsEl = document.querySelectorAll('.ob-card, .ob-subrow');
  function applyF(f) {
    fb.forEach(function (b) { var on = b.dataset.f === f; b.classList.toggle('is-on', on); b.setAttribute('aria-pressed', on); });
    cardsEl.forEach(function (c) { c.hidden = !(f === 'all' || c.dataset.col === f); });
  }
  fb.forEach(function (b) { b.addEventListener('click', function () { applyF(b.dataset.f); history.replaceState(null, '', b.dataset.f === 'all' ? location.pathname : '#' + b.dataset.f); }); });
  var h = location.hash.slice(1); if (h && document.querySelector('.ob-filter[data-f="' + h + '"]')) applyF(h);

  
  var COLS = { magical: 'Magical Adventures', faith: 'Heroes of Faith', feelings: 'The Feelings Club', nature: 'Nature’s Wonders', love: 'The Love We Share' };
  var sm = document.getElementById('sm'), smCols = document.getElementById('sm-cols'), smCovers = document.getElementById('sm-covers'), smTitle = document.getElementById('sm-title'), smPick = document.getElementById('sm-pick'), smDone = document.getElementById('sm-done');
  var cards = Array.prototype.slice.call(document.querySelectorAll('.ob-card'));
  var mixSel = [], smCol = null, smMix = false, lastFocus = null;
  function cardInfo(c) { var im = c.querySelector('.ob-art img'); return { src: im.getAttribute('src'), title: c.querySelector('h3').textContent }; }
  function cov(list) { smCovers.innerHTML = ''; list.forEach(function (b) { var i = document.createElement('img'); i.src = b.src; i.alt = b.title; smCovers.appendChild(i); }); }
  function showCol(col) {
    smCol = col; smTitle.textContent = 'Subscribe to ' + COLS[col];
    smCols.querySelectorAll('button').forEach(function (b) { b.classList.toggle('is-on', b.dataset.c === col); b.setAttribute('aria-pressed', b.dataset.c === col); });
    cov(cards.filter(function (c) { return c.dataset.col === col; }).map(cardInfo));
  }
  smCols.querySelectorAll('button[data-c]').forEach(function (b) { b.addEventListener('click', function () { showCol(b.dataset.c); }); });
  smCols.querySelector('.sm-mix').addEventListener('click', function () { closeSm(); startMix(); });
  function openSm(col, mix) {
    lastFocus = document.activeElement; smMix = !!mix; smDone.hidden = true;
    if (mix) { smPick.hidden = true; smTitle.textContent = 'Your Mix & Match Subscription'; cov(mixSel); }
    else { smPick.hidden = false; if (col) showCol(col); else { smCol = null; smTitle.textContent = 'Start Your Subscription'; smCovers.innerHTML = ''; smCols.querySelectorAll('button').forEach(function (b) { b.classList.remove('is-on'); }); } }
    sm.hidden = false; document.getElementById('sm-x').focus();
  }
  function closeSm() { sm.hidden = true; if (lastFocus) lastFocus.focus(); }
  document.getElementById('sm-x').addEventListener('click', closeSm);
  sm.addEventListener('click', function (e) { if (e.target === sm) closeSm(); });
  document.addEventListener('keydown', function (e) { if (e.key === 'Escape' && !sm.hidden) closeSm(); });
  document.getElementById('sm-go').addEventListener('click', function () {
    if (!smMix && !smCol) { smTitle.textContent = 'Choose a collection first'; return; }
    smDone.hidden = false;
  });
  document.getElementById('sub-start').addEventListener('click', function (e) { e.preventDefault(); openSm(null); });
  document.querySelectorAll('[data-sub]').forEach(function (a) { a.addEventListener('click', function (e) { e.preventDefault(); openSm(a.dataset.sub); }); });

  
  var tray = document.getElementById('mix-tray'), slots = document.querySelectorAll('.mix-slot'), mixGo = document.getElementById('mix-go'), mixCount = document.getElementById('mix-count'), mixMsg = document.getElementById('mix-msg');
  var hint = document.querySelector('.mix-hint');
  cards.forEach(function (c) {
    var b = c.querySelector('.ob-add');
    b.addEventListener('click', function () { toggleMix(c, b); });
  });
  function renderMix() {
    slots.forEach(function (s, i) { s.innerHTML = mixSel[i] ? '<img src="' + mixSel[i].src + '" alt="">' : ''; });
    mixCount.textContent = mixSel.length + ' of ' + SUB_N + ' books';
    mixMsg.textContent = mixSel.length === SUB_N ? 'All set! $' + SUB_HC.toFixed(2) + ' each · you save $' + SUB_SAVE + '.' : 'Pick ' + (SUB_N - mixSel.length) + ' more, from any collection.';
    mixGo.disabled = mixSel.length !== SUB_N;
  }
  function toggleMix(c, b) {
    var info = cardInfo(c), i = mixSel.findIndex(function (x) { return x.src === info.src; });
    if (i > -1) { mixSel.splice(i, 1); c.classList.remove('is-in'); b.classList.remove('is-in'); b.textContent = '+ Add'; }
    else if (mixSel.length >= SUB_N) { mixMsg.textContent = 'You have ' + SUB_N + ' books. Remove one to swap.'; return; }
    else { mixSel.push(info); c.classList.add('is-in'); b.classList.add('is-in'); b.textContent = '✓ Added'; }
    renderMix();
  }
  function startMix() { document.body.classList.add('is-mixing'); tray.hidden = false; applyF('all'); renderMix(); hint.scrollIntoView({ behavior: 'smooth', block: 'center' }); }
  function stopMix() { document.body.classList.remove('is-mixing'); tray.hidden = true; mixSel = []; cards.forEach(function (c) { c.classList.remove('is-in'); var b = c.querySelector('.ob-add'); b.classList.remove('is-in'); b.textContent = '+ Add'; }); }
  document.getElementById('mix-start').addEventListener('click', function (e) { e.preventDefault(); startMix(); });
  document.getElementById('mix-cancel').addEventListener('click', stopMix);
  mixGo.addEventListener('click', function () { openSm(null, true); });

  
  
  document.querySelectorAll('input[name="sm-cover"]').forEach(function (r) { r.addEventListener('change', function () {
    var s = r.value === 'soft' && r.checked, each = s ? SUB_SC : SUB_HC, single = s ? 31.99 : 36.99;
    document.getElementById('sm-p-once').textContent = '$' + (each * SUB_N).toFixed(2);
    document.getElementById('sm-p-mo').textContent = '$' + each.toFixed(2) + '/mo';
    document.getElementById('sm-save').innerHTML = '$' + each.toFixed(2) + ' per book instead of $' + single.toFixed(2) + ' \u00b7 <b>You save $' + SUB_SAVE + '</b>';
  }); });
})();



(function () {
  if (!document.getElementById('pz-name')) return; 

  
  
  
  var SUB_P = window.ILUMINI_PRICING || {};
  var SUB_N = SUB_P.bookCount || 4, SUB_HC = SUB_P.hc || 26.99, SUB_SC = SUB_P.sc || 21.99, SUB_SAVE = SUB_P.save || 40;

  var BOOKS = (window.ILUMINI_BOOKS && window.ILUMINI_BOOKS.length) ? window.ILUMINI_BOOKS : [{"s": "mag-max", "t": "Max and The Secret of The Stars", "c": "magical", "d": "A universe of endless possibilities"}, {"s": "mag-michelle", "t": "Michelle and the Dragon's Secret", "c": "magical", "d": "How a little spark of kindness changed a kingdom"}, {"s": "mag-leo", "t": "Leo and The Lost Treasure", "c": "magical", "d": "A map, a mystery and a brave little explorer"}, {"s": "mag-sophie", "t": "Sophie & The Enchanted Forest", "c": "magical", "d": "A magical night among fireflies and friends"}, {"s": "faith-adam", "t": "Adam Meets Abraham", "c": "faith", "d": "Discovering the one who made it all"}, {"s": "faith-michael", "t": "Michael Meets Moses", "c": "faith", "d": "The beginning of an extraordinary journey"}, {"s": "faith-nathan", "t": "Nathan Meets David", "c": "faith", "d": "A story of courage and believing in God"}, {"s": "faith-salo", "t": "Salo Meets Joseph", "c": "faith", "d": "A story of faith, forgiveness, and resilience"}, {"s": "feel-alex", "t": "Alex's Big Feelings", "c": "feelings", "d": "Learning to understand every feeling"}, {"s": "feel-anna", "t": "Anna and the Tantrum Queen", "c": "feelings", "d": "When big feelings try to take the crown"}, {"s": "feel-max", "t": "Max's Emotion Doors", "c": "feelings", "d": "Every feeling opens a new door"}, {"s": "feel-sophie", "t": "Sophie and the Not So Perfect Day", "c": "feelings", "d": "Finding joy in little imperfections"}, {"s": "nat-wind2", "t": "Hello Wind", "c": "nature", "d": "Daniel and the magic of letting go"}, {"s": "nat-bee", "t": "Hello Bee... I'm Carol", "c": "nature", "d": "Little wings, big purpose"}, {"s": "nat-steve", "t": "Steve and The Magic of Becoming", "c": "nature", "d": "Every change holds something beautiful"}, {"s": "nat-anna", "t": "Anna's Little Seed Adventure", "c": "nature", "d": "Little seed, big dreams"}, {"s": "love-elliot", "t": "Elliot and His Baby Brother", "c": "love", "d": "The joy of becoming a big brother"}, {"s": "love-lily", "t": "Lily and Emma's Secret Garden", "c": "love", "d": "Sisters, secrets and a garden of wonder"}, {"s": "love-oliver", "t": "Oliver and Ethan's Big Adventure", "c": "love", "d": "Brothers on the adventure of a lifetime"}, {"s": "love-val2", "t": "Val and Naomi: A Love That Grows", "c": "love", "d": "Welcoming a new little sister with love"}];
  var COLS = (window.ILUMINI_COLS && Object.keys(window.ILUMINI_COLS).length) ? window.ILUMINI_COLS : { magical: 'Magical Adventures', faith: 'Heroes of Faith', feelings: 'The Feelings Club', nature: 'Nature’s Wonders', love: 'The Love We Share' };
  var FACES = ["b1", "b2", "b3", "b4", "b5", "b6", "b7", "b8", "b9", "b10", "b11", "b12", "b13", "b14", "b15", "b16", "g1", "g2", "g3", "g4", "g5", "g6", "g7", "g8", "g9", "g10", "g11", "g12"];
  function $(id) { return document.getElementById(id); }
  function img(s) { return '/front/ilumini/img/books/' + s + '.webp'; }
  function find(s) { for (var i = 0; i < BOOKS.length; i++) if (BOOKS[i].s === s) return BOOKS[i]; return null; }
  var q = new URLSearchParams(location.search);
  var mode = 'book', book = find(q.get('b')) || BOOKS[0], plan = q.get('plan') === 'monthly' ? 'monthly' : 'once', subBooks = [], subTitle = '';
  if (q.get('sub') && COLS[q.get('sub')]) { mode = 'sub'; subTitle = COLS[q.get('sub')]; subBooks = BOOKS.filter(function (b) { return b.c === q.get('sub'); }); }
  else if (q.get('mix')) { var m = q.get('mix').split(',').map(find).filter(Boolean); if (m.length === SUB_N) { mode = 'sub'; subTitle = 'Mix & Match'; subBooks = m; } }

  function bookHc(b) { return parseFloat(b && b.hc) || 36.99; }
  function bookSc(b) { return parseFloat(b && b.sc) || 31.99; }
  if (mode === 'book') {
    $('pz-img').src = img(book.s); $('pz-img').alt = 'Cover of ' + book.t;
    $('pz-col').textContent = COLS[book.c]; $('pz-title').textContent = book.t; $('pz-desc').textContent = book.d;
    $('pz-crumb').textContent = book.t; document.title = 'Personalize ' + book.t + ' · Ilumini Books';
    $('pz-hc-p').textContent = '$' + bookHc(book).toFixed(2); $('pz-sc-p').textContent = '$' + bookSc(book).toFixed(2);
  } else {
    $('pz-cover').hidden = true; $('pz-covers4').hidden = false;
    $('pz-covers4').innerHTML = subBooks.map(function (b) { return '<img src="' + img(b.s) + '" alt="Cover of ' + b.t.replace(/"/g, '&quot;') + '">'; }).join('');
    $('pz-col').textContent = SUB_N + '-Book Subscription'; $('pz-title').textContent = subTitle;
    $('pz-desc').textContent = 'One character for all ' + SUB_N + ' books. ' + (plan === 'monthly' ? 'One book delivered each month.' : 'All ' + SUB_N + ' books shipped together.');
    $('pz-crumb').textContent = subTitle + ' Subscription'; document.title = 'Personalize ' + subTitle + ' · Ilumini Books';
    $('pz-add').textContent = 'Add Subscription to Cart';
    $('pz-hc-p').textContent = '$' + SUB_HC.toFixed(2) + ' each'; $('pz-sc-p').textContent = '$' + SUB_SC.toFixed(2) + ' each';
  }
  function coverVal() { return (document.querySelector('input[name="pz-cover"]:checked') || {}).value || 'Hardcover'; }
  function setPrice() {
    var s = coverVal() === 'Softcover';
    if (mode === 'book') { var pr = '$' + (s ? bookSc(book) : bookHc(book)).toFixed(2); $('pz-price').textContent = pr; $('pz-add').textContent = 'Add to Cart \u00b7 ' + pr; }
    else { var each = s ? SUB_SC : SUB_HC; $('pz-price').innerHTML = plan === 'monthly' ? '$' + each.toFixed(2) + '<small>per month, for ' + SUB_N + ' months</small>' : '$' + (each * SUB_N).toFixed(2) + '<small>$' + each.toFixed(2) + ' each \u00b7 you save $' + SUB_SAVE + '</small>'; }
  }
  if (q.get('cover') === 'soft') { var sc = document.querySelector('input[name="pz-cover"][value="Softcover"]'); if (sc) sc.checked = true; }
  document.querySelectorAll('input[name="pz-cover"]').forEach(function (r) { r.addEventListener('change', setPrice); });
  setPrice();

  var twoHero = mode === 'book' ? book.c === 'love' : subBooks.some(function (b) { return b.c === 'love'; });
  var name = '', photo = false, character = '', timer = null, savedId = '';
  function genderVal(n) { return (document.querySelector('input[name="' + n + '"]:checked') || {}).value || ''; }
  function setGender(n, g) { document.querySelectorAll('input[name="' + n + '"]').forEach(function (r) { r.checked = !!g && r.value === g; }); }
  function update() {
    if (twoHero) return update2();
    name = $('pz-name').value.trim();
    var gender = genderVal('pz-g');
    $('pz-rname').textContent = name || $('pz-rname').dataset.fallback || 'your little hero';
    $('st-name').classList.toggle('done', !!name && !!gender);
    
    $('st-photo').hidden = !!savedId;
    $('pz-again').hidden = !!savedId;
    $('st-char').querySelector('.pz-n').textContent = savedId ? '2' : '3';
    $('st-ded').querySelector('.pz-n').textContent = savedId ? '3' : '4';
    $('st-photo').classList.toggle('done', photo && $('pz-consent').checked);
    var canMake = !!name && !!gender && photo && $('pz-consent').checked;
    $('st-char').classList.toggle('locked', !canMake && !character);
    $('pz-make').disabled = !canMake;
    $('st-char').classList.toggle('done', !!character);
    $('st-ded').classList.toggle('done', !!$('pz-ded').value.trim());
    if (character) $('pz-meet').textContent = 'Meet ' + (name || 'your hero') + '!';
    var ready = !!name && !!gender && !!character && (!!savedId || (photo && $('pz-consent').checked));
    $('pz-add').disabled = !ready;
    $('pz-need').textContent = ready ? 'You can review everything in your cart.' : !name ? 'Add your child’s name to begin.' : !gender ? 'Choose boy or girl to continue.' : !photo ? 'Upload a photo of your child.' : !$('pz-consent').checked ? 'Please confirm you have permission to use the photo.' : 'Create their character to continue.';
  }
  $('pz-name').addEventListener('input', update);
  document.querySelectorAll('input[name="pz-g"]').forEach(function (r) { r.addEventListener('change', update); });

  
  var ACC = function () { return window.iluminiAccount; };
  function savedList() { return ACC() && ACC().signedIn() ? ACC().characters() : []; }
  function savedChips(cs, sel) {
    return cs.map(function (c) {
      return '<button type="button" class="pz-chip' + (sel === c.id ? ' on' : '') + '" data-id="' + escA(c.id) + '"><img src="' + escA(c.img) + '" alt="">' + escA(c.name) + '</button>';
    }).join('') + '<button type="button" class="pz-chip pz-chip-new' + (!sel ? ' on' : '') + '" data-id="new">+ New child</button>';
  }
  function escA(v) { return String(v).replace(/[&<>"]/g, function (c) { return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;' }[c]; }); }
  function useSaved(id) {
    var c = savedList().filter(function (x) { return x.id === id; })[0];
    clearInterval(timer); $('pz-loading').hidden = true;
    if (!c) { 
      if (savedId) { savedId = ''; character = ''; $('pz-name').value = ''; setGender('pz-g', ''); $('pz-result').hidden = true; $('pz-make').hidden = false; $('pz-charbadge').hidden = true; }
      paintSaved(); update(); $('pz-name').focus(); return;
    }
    savedId = c.id; character = c.img;
    $('pz-name').value = c.name; setGender('pz-g', c.gender);
    $('pz-char').src = c.img; $('pz-charsmall').src = c.img;
    $('pz-make').hidden = true; $('pz-result').hidden = false;
    if (mode === 'book') $('pz-charbadge').hidden = false;
    paintSaved(); update();
  }
  function paintSaved() {
    if (twoHero) return paintSaved2();
    var cs = savedList();
    if (savedId && !cs.some(function (c) { return c.id === savedId; })) { savedId = ''; character = ''; $('pz-result').hidden = true; $('pz-make').hidden = false; $('pz-charbadge').hidden = true; }
    $('pz-saved').hidden = !cs.length;
    $('pz-saved-row').innerHTML = cs.length ? savedChips(cs, savedId) : '';
  }
  $('pz-saved-row').addEventListener('click', function (e) { var b = e.target.closest('[data-id]'); if (b) useSaved(b.dataset.id === 'new' ? '' : b.dataset.id); });
  document.addEventListener('ilumini-account', function () { paintSaved(); update(); });
  $('pz-consent').addEventListener('change', update);
  $('pz-ded').addEventListener('input', function () { $('pz-dcount').textContent = this.value.length; update(); });

  function setPhoto(f) {
    if (!f || !/^image\//.test(f.type)) return;
    var r = new FileReader();
    r.onload = function () {
      $('pz-thumb').src = r.result; $('pz-fname').textContent = f.name;
      $('pz-photo').hidden = false; $('pz-drop').hidden = true; photo = true;
      character = ''; savedId = ''; $('pz-result').hidden = true; $('pz-make').hidden = false; $('pz-charbadge').hidden = true;
      update();
    };
    r.readAsDataURL(f);
  }
  $('pz-file').addEventListener('change', function () { setPhoto(this.files[0]); });
  $('pz-change').addEventListener('click', function () { $('pz-file').value = ''; $('pz-file').click(); });
  var drop = $('pz-drop');
  ['dragenter', 'dragover'].forEach(function (ev) { drop.addEventListener(ev, function (e) { e.preventDefault(); drop.classList.add('drag'); }); });
  ['dragleave', 'drop'].forEach(function (ev) { drop.addEventListener(ev, function (e) { e.preventDefault(); drop.classList.remove('drag'); }); });
  drop.addEventListener('drop', function (e) { if (e.dataTransfer.files[0]) setPhoto(e.dataTransfer.files[0]); });

  var msgs = ['Looking at the photo…', 'Sketching the face…', 'Adding color and sparkle…', 'Almost ready…'];
  function make() {
    $('pz-make').hidden = true; $('pz-result').hidden = true; $('pz-loading').hidden = false;
    var p = 0; clearInterval(timer);
    timer = setInterval(function () {
      p += 4; $('pz-bar').style.width = Math.min(p, 100) + '%';
      $('pz-loadtxt').textContent = 'Creating ' + (name || 'your hero') + '’s character… ' + msgs[Math.min(3, Math.floor(p / 26))];
      if (p >= 100) {
        clearInterval(timer);
        var g0 = genderVal('pz-g').charAt(0), pool = FACES.filter(function (x) { return !g0 || x.charAt(0) === g0; });
        var f = pool[Math.floor(Math.random() * pool.length)];
        character = '/front/ilumini/img/faces/' + f + '.webp';
        $('pz-char').src = character; $('pz-charsmall').src = character;
        $('pz-loading').hidden = true; $('pz-result').hidden = false;
        if (mode === 'book') $('pz-charbadge').hidden = false;
        update();
      }
    }, 100);
  }
  $('pz-make').addEventListener('click', make);
  $('pz-again').addEventListener('click', function () { character = ''; update(); make(); });

  $('pz-add').addEventListener('click', function () {
    if (!window.iluminiCart) return;
    var extra = twoHero ? { name: heroes.map(function (h) { return h.name; }).join(' & '), character: heroes[0].character, characters: heroes.map(function (h) { return h.character; }), genders: heroes.map(function (h) { return h.gender; }), dedication: $('pz-ded').value.trim() } : { name: name, character: character, gender: genderVal('pz-g'), dedication: $('pz-ded').value.trim() };
    
    if (ACC() && ACC().signedIn()) {
      if (twoHero) heroes.forEach(function (h) { if (!h.saved) ACC().saveCharacter({ name: h.name, gender: h.gender, img: h.character }); });
      else if (!savedId) ACC().saveCharacter({ name: name, gender: genderVal('pz-g'), img: character });
    }
    extra.lang = (document.querySelector('input[name="pz-lang"]:checked') || {}).value || 'English';
    extra.cover = coverVal();
    if (mode === 'book') window.iluminiCart.add(Object.assign({ type: 'book', title: book.t, col: COLS[book.c], img: img(book.s), hc: bookHc(book), sc: bookSc(book), key: book.s }, extra));
    else window.iluminiCart.add(Object.assign({ type: 'sub', title: subTitle, plan: plan, covers: subBooks.map(function (b) { return img(b.s); }) }, extra));
  });
  
  function heroCard(i) {
    var label = i === 0 ? 'First child' : 'Second child';
    return '<li class="pz-step pz-hero" id="hero' + i + '">' +
      '<div class="pz-sh"><span class="pz-n">' + (i + 1) + '</span><h2>' + label + '</h2></div>' +
      '<div class="pz-saved" id="h' + i + '-saved" hidden><p class="pz-saved-l">Use a saved character</p><div class="pz-saved-row" id="h' + i + '-savedrow"></div></div>' +
      '<input class="pz-input" id="h' + i + '-name" maxlength="14" autocomplete="off" placeholder="' + (i === 0 ? 'e.g. Elliot' : 'e.g. Noah') + '" aria-label="' + label + '’s name">' +
      '<div class="pz-gender" role="radiogroup" aria-label="Boy or girl"><label><input type="radio" name="h' + i + '-g" value="boy"><span>Boy</span></label><label><input type="radio" name="h' + i + '-g" value="girl"><span>Girl</span></label></div>' +
      '<label class="pz-drop pz-drop-sm" id="h' + i + '-drop"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 8h3l2-3h6l2 3h3v11H4Z"/><circle cx="12" cy="13" r="3.5"/></svg><b>Upload their photo</b><input type="file" id="h' + i + '-file" accept="image/*"></label>' +
      '<div class="pz-photo" id="h' + i + '-photo" hidden><img id="h' + i + '-thumb" src="" alt="Uploaded photo"><div><b id="h' + i + '-fname"></b><button class="pz-link" type="button" id="h' + i + '-change">Change photo</button></div></div>' +
      '<button class="pz-make" type="button" id="h' + i + '-make" disabled>&#10024; Create Character</button>' +
      '<div class="pz-loading" id="h' + i + '-loading" hidden><p id="h' + i + '-loadtxt">Creating the character…</p><div class="pz-bar"><i id="h' + i + '-bar"></i></div></div>' +
      '<div class="pz-result" id="h' + i + '-result" hidden><img id="h' + i + '-char" src="" alt="Illustrated character"><div><h3 id="h' + i + '-meet"></h3><button class="pz-link" type="button" id="h' + i + '-again">Try again</button></div></div>' +
      '</li>';
  }
  var heroes = [{ name: '', photo: false, character: '', gender: '', saved: '' }, { name: '', photo: false, character: '', gender: '', saved: '' }];
  if (twoHero) {
    ['st-name', 'st-char'].forEach(function (id) { $(id).hidden = true; });
    
    var sp = $('st-photo');
    sp.querySelector('.pz-sh').innerHTML = '<span class="pz-n pz-n-info">i</span><h2>This story stars two children</h2>';
    $('pz-drop').hidden = true;
    var note = document.createElement('p'); note.className = 'pz-hint'; note.textContent = 'Add each child’s name and photo, and we’ll create a character for both of them.';
    sp.querySelector('.pz-sh').after(note);
    sp.insertAdjacentHTML('afterend', heroCard(0) + heroCard(1));
    $('st-ded').querySelector('.pz-n').textContent = '3';
    $('pz-name').placeholder = '';
    document.querySelector('#st-photo .pz-agree span').innerHTML = 'I&rsquo;m these children&rsquo;s parent or legal guardian, or I have their permission. Photos are deleted once the characters are created. <a href="privacy.php">Privacy Policy</a>';
    $('pz-ded').placeholder = 'To Elliot and Noah, brothers and best friends forever. Love, Mom & Dad';
    heroes.forEach(function (h, i) {
      var q = function (s) { return $('h' + i + '-' + s); };
      q('name').addEventListener('input', function () { h.name = this.value.trim(); update(); });
      document.querySelectorAll('input[name="h' + i + '-g"]').forEach(function (r) { r.addEventListener('change', function () { h.gender = r.value; update(); }); });
      q('savedrow').addEventListener('click', function (e) {
        var b = e.target.closest('[data-id]'); if (!b) return;
        var c = savedList().filter(function (x) { return x.id === b.dataset.id; })[0];
        if (c) {
          h.saved = c.id; h.character = c.img; h.name = c.name; h.gender = c.gender || '';
          q('name').value = c.name; setGender('h' + i + '-g', h.gender);
          q('char').src = c.img; q('drop').hidden = true; q('photo').hidden = true; q('make').hidden = true; q('loading').hidden = true; q('result').hidden = false; q('again').hidden = true;
        } else if (h.saved) {
          h.saved = ''; h.character = ''; h.name = ''; h.gender = ''; h.photo = false;
          q('name').value = ''; setGender('h' + i + '-g', ''); q('drop').hidden = false; q('photo').hidden = true; q('make').hidden = false; q('result').hidden = true; q('again').hidden = false;
        }
        paintSaved2(); update();
      });
      function setP(f) {
        if (!f || !/^image\//.test(f.type)) return;
        var r = new FileReader();
        r.onload = function () { q('thumb').src = r.result; q('fname').textContent = f.name; q('photo').hidden = false; q('drop').hidden = true; h.photo = true; h.character = ''; h.saved = ''; q('result').hidden = true; q('make').hidden = false; q('again').hidden = false; paintSaved2(); update(); };
        r.readAsDataURL(f);
      }
      q('file').addEventListener('change', function () { setP(this.files[0]); });
      q('change').addEventListener('click', function () { q('file').value = ''; q('file').click(); });
      var d = q('drop');
      ['dragenter', 'dragover'].forEach(function (ev) { d.addEventListener(ev, function (e) { e.preventDefault(); d.classList.add('drag'); }); });
      ['dragleave', 'drop'].forEach(function (ev) { d.addEventListener(ev, function (e) { e.preventDefault(); d.classList.remove('drag'); }); });
      d.addEventListener('drop', function (e) { if (e.dataTransfer.files[0]) setP(e.dataTransfer.files[0]); });
      function mk() {
        q('make').hidden = true; q('result').hidden = true; q('loading').hidden = false;
        var p = 0, tm = setInterval(function () {
          p += 4; q('bar').style.width = Math.min(p, 100) + '%';
          q('loadtxt').textContent = 'Creating ' + (h.name || 'the') + '’s character… ' + msgs[Math.min(3, Math.floor(p / 26))];
          if (p >= 100) {
            clearInterval(tm);
            var other = heroes[1 - i].character, f;
            var pool = FACES.filter(function (x) { return !h.gender || x.charAt(0) === h.gender.charAt(0); });
            do { f = '/front/ilumini/img/faces/' + pool[Math.floor(Math.random() * pool.length)] + '.webp'; } while (f === other);
            h.character = f; q('char').src = f; q('loading').hidden = true; q('result').hidden = false; update();
          }
        }, 100);
      }
      q('make').addEventListener('click', mk);
      q('again').addEventListener('click', function () { h.character = ''; update(); mk(); });
    });
  }
  function paintSaved2() {
    var cs = savedList();
    heroes.forEach(function (h, i) {
      if (h.saved && !cs.some(function (c) { return c.id === h.saved; })) h.saved = '';
      $('h' + i + '-saved').hidden = !cs.length;
      $('h' + i + '-savedrow').innerHTML = cs.length ? savedChips(cs, h.saved) : '';
    });
  }
  function heroOk(h) { return !!(h.name && h.gender && h.character && (h.saved || h.photo)); }
  function update2() {
    var needPhoto = heroes.some(function (h) { return !h.saved; });
    var ok = $('pz-consent').checked || !needPhoto;
    $('st-photo').hidden = !needPhoto;
    $('st-photo').classList.toggle('done', ok);
    heroes.forEach(function (h, i) {
      var q = function (s) { return $('h' + i + '-' + s); };
      q('make').disabled = !(h.name && h.gender && h.photo && ok);
      $('hero' + i).classList.toggle('done', heroOk(h));
      if (h.character) q('meet').textContent = 'Meet ' + (h.name || 'your hero') + '!';
    });
    var names = heroes.map(function (h) { return h.name; }).filter(Boolean);
    $('pz-rname').textContent = names.length ? names.join(' & ') : ($('pz-rname').dataset.fallback || 'your little heroes');
    var chars = heroes.map(function (h) { return h.character; }).filter(Boolean);
    $('pz-charbadge').hidden = !chars.length || mode !== 'book';
    $('pz-charbadge').innerHTML = chars.map(function (c) { return '<img src="' + c + '" alt="">'; }).join('');
    $('pz-charbadge').classList.toggle('two', chars.length === 2);
    $('st-ded').classList.toggle('done', !!$('pz-ded').value.trim());
    var ready = ok && heroes.every(heroOk);
    $('pz-add').disabled = !ready;
    var miss = heroes.findIndex(function (h) { return !heroOk(h); }), mh = heroes[miss];
    $('pz-need').textContent = ready ? 'You can review everything in your cart.' : !ok ? 'Please confirm you have permission to use the photos.' : (mh && mh.name && !mh.gender) ? (miss === 0 ? 'Choose boy or girl for the first child.' : 'Choose boy or girl for the second child.') : (miss === 0 ? 'Add the first child’s name, photo and character.' : 'Add the second child’s name, photo and character.');
  }
  var dedEn = $('pz-ded').placeholder;
  document.querySelectorAll('input[name="pz-lang"]').forEach(function (r) { r.addEventListener('change', function () {
    $('pz-ded').placeholder = r.value === 'Spanish' ? (twoHero ? 'Para Elliot y Noah, hermanos y mejores amigos para siempre. Con amor, Mamá y Papá' : 'Para nuestra valiente Sophia, con todo nuestro amor. Mamá y Papá') : dedEn;
  }); });

  
  var REVIEWS = {
    magical: [
      ['Pure magic at bedtime', 'My son gasps every time he sees himself on the pages. We read it every single night now.', 'Daniela R.'],
      ['Worth every penny', 'The illustrations are stunning and the character really looks like her. She carries the book everywhere.', 'Michael T.'],
      ['Best birthday gift', 'We gave it for his 6th birthday and it was the gift he loved most. The quality is beautiful.', 'Laura G.'],
      ['He feels like a real hero', 'Seeing his own face in the adventure made him so proud. He asks for the next one already!', 'Jennifer P.']
    ],
    faith: [
      ['A treasure for our family', 'A beautiful way to share Bible stories. My kids love seeing themselves next to the heroes of faith.', 'Rachel S.'],
      ['Meaningful and beautiful', 'The story is gentle and full of values. Our daughter asks questions about it every night.', 'David M.'],
      ['Perfect gift from grandma', 'I gave this to my grandson and he was amazed. It is now his favorite book.', 'Sara L.'],
      ['Lovely message', 'Wonderful lessons about courage and kindness, told in a way young children understand.', 'Ana C.']
    ],
    feelings: [
      ['Helped with big emotions', 'This book gave us the words to talk about feelings. My daughter now names her emotions.', 'Nicole B.'],
      ['Our therapist loved it', 'Seeing himself work through tough moments really helped my son. Highly recommend.', 'Carlos V.'],
      ['So relatable', 'The story felt like it was written about our child. Sweet, calm and full of heart.', 'Emily W.'],
      ['A calm-down favorite', 'We read it when tantrums start, and it really helps. The illustrations are gorgeous.', 'Valeria H.']
    ],
    nature: [
      ['Sparks so much curiosity', 'After reading it we went outside to look for bees and flowers. She loves being the explorer.', 'Megan K.'],
      ['Gorgeous illustrations', 'Every page is like a painting. My son loves finding himself in the garden scenes.', 'Andrea F.'],
      ['Sweet and gentle', 'A calm, beautiful story that we love reading before bed. The quality is excellent.', 'Sophia N.'],
      ['Our new favorite', 'Personalized, beautiful and with a lovely message about nature. We will buy more.', 'Patricia D.']
    ],
    love: [
      ['Perfect for new siblings', 'We got this when the baby arrived. Our oldest felt so special seeing both of them in the book.', 'Jessica A.'],
      ['Made me cry (happy tears)', 'Seeing my two kids together on every page is priceless. A keepsake we will always treasure.', 'Mariana E.'],
      ['Brought them closer', 'My boys read it together and now call each other best friends. Such a sweet story.', 'Kevin J.'],
      ['Beautiful keepsake', 'The characters look just like my girls. The quality is amazing and it shipped quickly.', 'Lucia M.']
    ]
  };
  (function () {
    var cols = mode === 'book' ? [book.c] : subBooks.map(function (b) { return b.c; });
    var pool = [];
    cols.forEach(function (c) { (REVIEWS[c] || []).forEach(function (r) { if (pool.indexOf(r) < 0) pool.push(r); }); });
    var seed = (mode === 'book' ? book.s : subTitle).split('').reduce(function (n, ch) { return n + ch.charCodeAt(0); }, 0);
    var pick = [];
    for (var k = 0; k < 3 && pool.length; k++) pick.push(pool.splice((seed + k * 7) % pool.length, 1)[0]);
    $('rv-grid').innerHTML = pick.map(function (r) {
      return '<article class="rv-card"><span class="rv-stars" aria-label="5 out of 5 stars">★★★★★</span><h3>' + r[0] + '</h3><p>' + r[1] + '</p><div class="rv-who"><span class="rv-av" aria-hidden="true">' + r[2].charAt(0) + '</span><span>' + r[2] + '</span></div></article>';
    }).join('');
  })();
  
  var INSIDE = { 'mag-sophie': ['/front/ilumini/img/inside/sophie-1.webp', '/front/ilumini/img/inside/sophie-2.webp', '/front/ilumini/img/inside/sophie-3.webp', '/front/ilumini/img/inside/sophie-4.webp'] };
  var pages = mode === 'book' ? INSIDE[book.s] : null;
  if (pages) {
    var tr = $('pk-track'), th = $('pk-thumbs'), cur = 0;
    function go(i) { cur = (i + pages.length) % pages.length; tr.scrollTo({ left: cur * tr.clientWidth }); mark(); }
    function mark() { th.querySelectorAll('button').forEach(function (b, i) { b.classList.toggle('on', i === cur); b.setAttribute('aria-current', i === cur); }); }
    th.querySelectorAll('button').forEach(function (b, i) { b.addEventListener('click', function () { go(i); }); });
    $('pk-prev').addEventListener('click', function () { go(cur - 1); });
    $('pk-next').addEventListener('click', function () { go(cur + 1); });
    tr.addEventListener('scroll', function () { var i = Math.round(tr.scrollLeft / tr.clientWidth); if (i !== cur) { cur = i; mark(); } });
    $('pk').hidden = false; mark();
  }
  
  function initSaved() {
  paintSaved();
  
  try {
    var pick = sessionStorage.getItem('ilumini-pick-char');
    if (pick) {
      sessionStorage.removeItem('ilumini-pick-char');
      if (twoHero) { var b0 = document.querySelector('#h0-savedrow [data-id="' + pick.replace(/"/g, '') + '"]'); if (b0) b0.click(); }
      else if (savedList().some(function (c) { return c.id === pick; })) useSaved(pick);
    }
  } catch (e) { }
  update();
  }
  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', initSaved); else initSaved();
  update();
})();



(function () {
  if (!document.getElementById('contact-form')) return; 

  var cf = document.getElementById('contact-form');
  cf.addEventListener('submit', function (e) { e.preventDefault(); document.getElementById('cf-status').textContent = 'Thank you! We\'ll get back to you within 24\u201348 hours.'; cf.reset(); });
})();



(function () {

  
  var KEY = 'ilumini-cart-v2', PRICE = 36.99, CODE = 'READ15';
  
  
  
  var SUB_P = window.ILUMINI_PRICING || {};
  var SUB_N = SUB_P.bookCount || 4, SUB = SUB_P.hc || 26.99, SUB_SOFT = SUB_P.sc || 21.99;
  
  
  var SHIP = { US: 5.99, EU: 9.99 };
  function soft(i) { return i.cover === 'Softcover'; }
  function bookPrice(i) { var hc = parseFloat(i.hc), sc = parseFloat(i.sc); if (isNaN(hc)) hc = PRICE; if (isNaN(sc)) sc = 31.99; return soft(i) ? sc : hc; }
  function subPrice(i) { return soft(i) ? SUB_SOFT : SUB; }
  function off(p) { return Math.round(p * 15) / 100; }
  function discounted() { var s = []; mem.items.forEach(function (i, idx) { if (i.type === 'book') s.push(idx); }); s.sort(function (a, b) { return bookPrice(mem.items[b]) - bookPrice(mem.items[a]); }); var m = {}; if (mem.code === CODE) s.forEach(function (idx, k) { if (k % 2 === 1) m[idx] = true; }); return m; }

  
  var mem = { items: [], code: '', ship: 'US' };
  function load() { try { var s = JSON.parse(localStorage.getItem(KEY)); if (s && s.items) mem = s; } catch (e) {} if (!SHIP[mem.ship]) mem.ship = 'US'; }
  function save() { try { localStorage.setItem(KEY, JSON.stringify(mem)); } catch (e) {} }
  load();
  function money(n) { return '$' + n.toFixed(2); }
  function esc(s) { return String(s).replace(/[&<>"]/g, function (c) { return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;' }[c]; }); }

  
  var wrap = document.createElement('div');
  wrap.innerHTML =
    '<div class="cd-back" id="cd-back"></div>' +
    '<aside class="cd" id="cd" role="dialog" aria-modal="true" aria-labelledby="cd-title" aria-hidden="true">' +
      '<div class="cd-head"><h2 id="cd-title">Your Cart <span id="cd-n"></span></h2><button class="cd-x" type="button" id="cd-x" aria-label="Close cart">&times;</button></div>' +
      '<p class="cd-promo" id="cd-promo"></p>' +
      '<div class="cd-body" id="cd-body"></div>' +
      '<div class="cd-foot" id="cd-foot">' +
        '<button class="cd-keep cd-havecode" type="button" id="cd-havecode">Have a discount code?</button><form class="cd-code" id="cd-code" hidden><input id="cd-code-in" placeholder="Discount code" aria-label="Discount code" autocomplete="off"><button type="submit">Apply</button></form>' +
        '<p class="cd-codemsg" id="cd-codemsg" hidden></p>' +
        '<div class="cd-row"><span>Subtotal</span><span id="cd-sub"></span></div>' +
        '<div class="cd-row disc" id="cd-disc-row" hidden><span id="cd-disc-l"></span><span id="cd-disc"></span></div>' +
        '<div class="cd-row cd-shiprow"><label class="cd-shipto"><span>Shipping to</span><select id="cd-ship" aria-label="Shipping to"><option value="US">United States</option><option value="EU">Europe</option></select></label><span id="cd-shipcost"></span></div>' +
        '<div class="cd-row total"><span>Due today</span><span id="cd-total"></span></div>' +
        '<p class="cd-small" id="cd-later" hidden></p><p class="cd-small" id="cd-shipnote" hidden>Monthly books: shipping is charged with each book.</p><p class="cd-small">Taxes calculated at checkout.</p>' +
        '<label class="cd-agree"><input type="checkbox" id="cd-agree"><span>I understand each book is personalized just for my child and can&rsquo;t be returned. Damaged or misprinted books are always replaced. <a href="returns.php">Returns Policy</a></span></label>' +
        '<button class="cd-go" type="button" id="cd-go" disabled>Checkout</button>' +
        '<button class="cd-keep" type="button" id="cd-keep">Continue shopping</button>' +
      '</div>' +
    '</aside>' +
    '<div class="cd-toast" id="cd-toast" role="status" aria-live="polite"></div>';
  document.body.appendChild(wrap);
  function $(id) { return document.getElementById(id); }
  var cd = $('cd'), back = $('cd-back'), body = $('cd-body'), lastFocus = null;

  
  function count() { return mem.items.reduce(function (n, it) { return n + (it.type === 'sub' ? SUB_N : 1); }, 0); }
  function totals() {
    var singles = mem.items.filter(function (i) { return i.type === 'book'; });
    var sub = 0, today = 0, later = 0;
    mem.items.forEach(function (i) {
      if (i.type === 'book') { sub += bookPrice(i); today += bookPrice(i); }
      else { var sp = subPrice(i), d = i.plan === 'monthly' ? sp : sp * SUB_N; sub += d; today += d; if (i.plan === 'monthly') later += sp * (SUB_N - 1); }
    });
    var dm = discounted(), disc = 0; Object.keys(dm).forEach(function (idx) { disc += off(bookPrice(mem.items[idx])); });
    
    var rate = SHIP[mem.ship] || SHIP.US, monthlies = mem.items.filter(function (i) { return i.type === 'sub' && i.plan === 'monthly'; }).length;
    var ship = mem.items.length ? rate : 0;
    later += monthlies * rate * (SUB_N - 1);
    return { sub: sub, today: today - disc + ship, disc: disc, ship: ship, monthlies: monthlies, singles: singles.length, later: later };
  }
  function updateBadges() {
    var n = count();
    document.querySelectorAll('.cart-count').forEach(function (b) { b.textContent = n; });
    document.querySelectorAll('.cart-btn').forEach(function (b) { b.setAttribute('aria-label', 'Cart, ' + n + (n === 1 ? ' item' : ' items')); });
  }

  
  function render() {
    var t = totals(), n = count();
    $('cd-n').textContent = n ? '(' + n + ')' : '';
    var promo = $('cd-promo');
    if (mem.code === CODE && t.singles >= 2) promo.innerHTML = '&#127881; <b>READ15</b> applied: you saved ' + money(t.disc) + '!';
    else if (mem.code === CODE) promo.innerHTML = 'Add one more book to get it <b>15% off</b> with READ15.';
    else if (t.singles >= 1) promo.innerHTML = 'Buy one, get one <b>15% off</b> with code <b>READ15</b>';
    else promo.innerHTML = 'Buy one kids&rsquo; book, get one <b>15% off</b> with code <b>READ15</b>';
    if (!mem.items.length) {
      body.innerHTML = '<div class="cd-empty"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 5.5C6.5 4.3 9.3 4.3 12 6c2.7-1.7 5.5-1.7 8-.5v13c-2.5-1.2-5.3-1.2-8 .5-2.7-1.7-5.5-1.7-8-.5Z"/><path d="M12 6v13"/></svg><p>Your cart is empty.<br>Let&rsquo;s find their next favorite story!</p><a class="pill" href="our-books.php">Explore Our Books</a></div>';
      $('cd-foot').hidden = true; promo.hidden = true;
    } else {
      $('cd-foot').hidden = false; promo.hidden = false;
      
      var k = 0;
      var dmap = discounted();
      body.innerHTML = mem.items.map(function (it, idx) {
        if (it.type === 'book') {
          var half = !!dmap[idx], bp = bookPrice(it);
          return '<div class="cd-item"><span class="cd-thumb"><img src="' + esc(it.img) + '" alt=""></span><div class="cd-info"><span class="cd-tag">' + esc(it.col) + '</span><h3>' + esc(it.title) + '</h3><span class="cd-note">' + ('Personalized ' + (soft(it) ? 'softcover' : 'hardcover') + (it.lang ? ' \u00b7 ' + (it.lang === 'Spanish' ? 'Espa\u00f1ol' : 'English') : '') + (it.dedication ? ' \u00b7 with dedication' : '')) + '</span>' + (it.name ? '<span class="cd-chip">&#10024; Starring ' + esc(it.name) + '</span>' : '<span class="cd-chip">Name &amp; photo: next step</span>') + '<button class="cd-rm" type="button" data-rm="' + idx + '">Remove</button></div><div class="cd-price">' + (half ? '<s>' + money(bp) + '</s>' + money(bp - off(bp)) : money(bp)) + '</div></div>';
        }
        var monthly = it.plan === 'monthly';
        return '<div class="cd-item"><span class="cd-thumb multi">' + it.covers.map(function (c) { return '<img src="' + esc(c) + '" alt="">'; }).join('') + '</span><div class="cd-info"><span class="cd-tag">' + SUB_N + '-Book Subscription</span><h3>' + esc(it.title) + '</h3><span class="cd-note">' + (monthly ? 'One book a month for ' + SUB_N + ' months' : 'All ' + SUB_N + ' books shipped together') + (soft(it) ? ' \u00b7 Softcover' : ' \u00b7 Hardcover') + (it.lang ? ' \u00b7 ' + (it.lang === 'Spanish' ? 'Espa\u00f1ol' : 'English') : '') + '</span>' + (it.name ? '<span class="cd-chip">&#10024; Starring ' + esc(it.name) + ' &middot; You save $' + SUB_SAVE + '</span>' : '<span class="cd-chip">You save $' + SUB_SAVE + '</span>') + '<button class="cd-rm" type="button" data-rm="' + idx + '">Remove</button></div><div class="cd-price">' + (monthly ? money(subPrice(it)) + '<small>per month</small>' : '<s>' + money(bookPrice(it) * SUB_N) + '</s>' + money(subPrice(it) * SUB_N)) + '</div></div>';
      }).join('');
    }
    if (mem.code === CODE) { $('cd-havecode').hidden = true; $('cd-code').hidden = true; }
    $('cd-sub').textContent = money(t.sub);
    $('cd-disc-row').hidden = !t.disc;
    $('cd-disc-l').textContent = 'Discount (READ15)';
    if (mem.code === CODE) { var m = $('cd-codemsg'); m.hidden = false; m.className = 'cd-codemsg ok'; m.textContent = '\u2713 Code READ15 applied'; }
    $('cd-disc').textContent = '-' + money(t.disc);
    $('cd-total').textContent = money(t.today);
    $('cd-ship').value = mem.ship; $('cd-shipcost').textContent = money(t.ship);
    $('cd-shipnote').hidden = !t.monthlies;
    $('cd-later').hidden = !t.later; $('cd-later').textContent = 'Then ' + money(t.later / (SUB_N - 1)) + '/month for the next ' + (SUB_N - 1) + ' months of your subscription.';
    updateBadges();
  }

  
  function open() {
    lastFocus = document.activeElement; render();
    cd.classList.add('open'); back.classList.add('open'); cd.setAttribute('aria-hidden', 'false'); document.body.classList.add('cd-lock');
    $('cd-x').focus();
  }
  function close() {
    cd.classList.remove('open'); back.classList.remove('open'); cd.setAttribute('aria-hidden', 'true'); document.body.classList.remove('cd-lock');
    if (lastFocus && lastFocus.focus) lastFocus.focus();
  }
  var toastT;
  function toast(msg) { var el = $('cd-toast'); el.textContent = msg; el.classList.add('show'); clearTimeout(toastT); toastT = setTimeout(function () { el.classList.remove('show'); }, 2200); }
  function add(item) { mem.items.push(item); save(); updateBadges(); open(); }

  
  $('cd-x').addEventListener('click', close);
  $('cd-keep').addEventListener('click', close);
  back.addEventListener('click', close);
  document.addEventListener('keydown', function (e) { if (e.key === 'Escape' && cd.classList.contains('open')) close(); });
  body.addEventListener('click', function (e) {
    var b = e.target.closest('[data-rm]'); if (!b) return;
    mem.items.splice(+b.dataset.rm, 1); save(); render(); $('cd-x').focus();
  });
  $('cd-havecode').addEventListener('click', function () { this.hidden = true; $('cd-code').hidden = false; $('cd-code-in').focus(); });
  $('cd-code').addEventListener('submit', function (e) {
    e.preventDefault();
    var v = $('cd-code-in').value.trim().toUpperCase(), m = $('cd-codemsg');
    m.hidden = false;
    if (v === CODE) { mem.code = CODE; save(); m.className = 'cd-codemsg ok'; m.textContent = 'READ15 applied: buy one book, get one 15% off.'; }
    else { m.className = 'cd-codemsg bad'; m.textContent = v ? 'That code isn’t valid.' : 'Please enter a code.'; }
    render();
  });
  $('cd-agree').addEventListener('change', function () { $('cd-go').disabled = !this.checked; });
  $('cd-ship').addEventListener('change', function () { mem.ship = SHIP[this.value] ? this.value : 'US'; save(); render(); });
  $('cd-go').addEventListener('click', function () {
    var btn = this;
    if (btn.disabled || btn.dataset.loading) return;

    var bookItems = mem.items.filter(function (it) { return it.type === 'book'; });
    var subItems = mem.items.filter(function (it) { return it.type !== 'book'; });

    if (!bookItems.length) {
      toast(subItems.length ? 'Subscription checkout isn\u2019t connected to payment yet. Please check out single books for now.' : 'Your cart is empty.');
      return;
    }
    if (bookItems.some(function (it) { return !it.key; })) {
      toast('Please remove and re-add that book to your cart, then try checkout again.');
      return;
    }
    if (subItems.length) {
      toast('Subscriptions in your cart will be skipped \u2014 payment for them isn\u2019t connected yet.');
    }

    btn.dataset.loading = '1';
    var prevText = btn.textContent;
    btn.textContent = 'Preparing checkout\u2026';
    var csrf = (document.querySelector('meta[name="csrf-token"]') || {}).content || '';

    var chain = Promise.resolve({ ok: true });
    bookItems.forEach(function (it) {
      chain = chain.then(function (prev) {
        if (!prev.ok) return prev;
        return fetch('/cart/add-personalized', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrf },
          body: JSON.stringify({
            book_key: it.key,
            cover: soft(it) ? 'Softcover' : 'Hardcover',
            name: it.name || '',
            dedication: it.dedication || '',
            lang: it.lang || 'English',
            character: it.character || ''
          })
        }).then(function (r) { return r.json().then(function (data) { return { ok: r.ok, data: data }; }); });
      });
    });

    chain.then(function (result) {
      if (result.ok) {
        window.location.href = '/checkout';
      } else {
        toast((result.data && result.data.error) || 'Could not start checkout.');
        btn.textContent = prevText; delete btn.dataset.loading;
      }
    }).catch(function () {
      toast('Could not start checkout. Please try again.');
      btn.textContent = prevText; delete btn.dataset.loading;
    });
  });

  document.querySelectorAll('.cart-btn').forEach(function (b) {
    b.removeAttribute('data-mock');
    b.addEventListener('click', function (e) { e.preventDefault(); open(); });
  });

  
  
  var smGo = $('sm-go');
  if (smGo) smGo.addEventListener('click', function () {
    var covers = Array.prototype.map.call(document.querySelectorAll('#sm-covers img'), function (i) { return i.getAttribute('src').replace(/^.*\//, '').replace(/\.webp$/, ''); });
    if (covers.length !== SUB_N) return;
    var plan = (document.querySelector('input[name="sm-del"]:checked') || {}).value || 'once';
    var on = document.querySelector('#sm-cols button.is-on');
    var mixing = document.body.classList.contains('is-mixing');
    location.href = 'personalize.php?' + (mixing || !on ? 'mix=' + covers.join(',') : 'sub=' + on.dataset.c) + '&plan=' + plan + (((document.querySelector('input[name="sm-cover"]:checked') || {}).value === 'soft') ? '&cover=soft' : '');
  });

  
  window.iluminiCart = { add: add, open: open };
  render();
})();



(function () {

  
  var BOOKS = (window.ILUMINI_BOOKS && window.ILUMINI_BOOKS.length) ? window.ILUMINI_BOOKS : [{"s": "mag-max", "t": "Max and The Secret of The Stars", "c": "magical", "d": "A universe of endless possibilities"}, {"s": "mag-michelle", "t": "Michelle and the Dragon's Secret", "c": "magical", "d": "How a little spark of kindness changed a kingdom"}, {"s": "mag-leo", "t": "Leo and The Lost Treasure", "c": "magical", "d": "A map, a mystery and a brave little explorer"}, {"s": "mag-sophie", "t": "Sophie & The Enchanted Forest", "c": "magical", "d": "A magical night among fireflies and friends"}, {"s": "faith-adam", "t": "Adam Meets Abraham", "c": "faith", "d": "Discovering the one who made it all"}, {"s": "faith-michael", "t": "Michael Meets Moses", "c": "faith", "d": "The beginning of an extraordinary journey"}, {"s": "faith-nathan", "t": "Nathan Meets David", "c": "faith", "d": "A story of courage and believing in God"}, {"s": "faith-salo", "t": "Salo Meets Joseph", "c": "faith", "d": "A story of faith, forgiveness, and resilience"}, {"s": "feel-alex", "t": "Alex's Big Feelings", "c": "feelings", "d": "Learning to understand every feeling"}, {"s": "feel-anna", "t": "Anna and the Tantrum Queen", "c": "feelings", "d": "When big feelings try to take the crown"}, {"s": "feel-max", "t": "Max's Emotion Doors", "c": "feelings", "d": "Every feeling opens a new door"}, {"s": "feel-sophie", "t": "Sophie and the Not So Perfect Day", "c": "feelings", "d": "Finding joy in little imperfections"}, {"s": "nat-wind2", "t": "Hello Wind", "c": "nature", "d": "Daniel and the magic of letting go"}, {"s": "nat-bee", "t": "Hello Bee... I'm Carol", "c": "nature", "d": "Little wings, big purpose"}, {"s": "nat-steve", "t": "Steve and The Magic of Becoming", "c": "nature", "d": "Every change holds something beautiful"}, {"s": "nat-anna", "t": "Anna's Little Seed Adventure", "c": "nature", "d": "Little seed, big dreams"}, {"s": "love-elliot", "t": "Elliot and His Baby Brother", "c": "love", "d": "The joy of becoming a big brother"}, {"s": "love-lily", "t": "Lily and Emma's Secret Garden", "c": "love", "d": "Sisters, secrets and a garden of wonder"}, {"s": "love-oliver", "t": "Oliver and Ethan's Big Adventure", "c": "love", "d": "Brothers on the adventure of a lifetime"}, {"s": "love-val2", "t": "Val and Naomi: A Love That Grows", "c": "love", "d": "Welcoming a new little sister with love"}];
  var COLS = (window.ILUMINI_COLS && Object.keys(window.ILUMINI_COLS).length) ? window.ILUMINI_COLS : { magical: 'Magical Adventures', faith: 'Heroes of Faith', feelings: 'The Feelings Club', nature: 'Nature’s Wonders', love: 'The Love We Share' };
  function $(id) { return document.getElementById(id); }
  function esc(s) { return String(s).replace(/[&<>"]/g, function (c) { return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;' }[c]; }); }
  function norm(s) { return String(s).toLowerCase().normalize('NFD').replace(/[̀-ͯ]/g, '').replace(/[’']/g, ''); }

  
  var w = document.createElement('div');
  w.innerHTML = '<div class="sr-back" id="sr" hidden><div class="sr" role="dialog" aria-modal="true" aria-label="Search books">' +
    '<div class="sr-top"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m20 20-4-4"/></svg>' +
    '<input class="sr-in" id="sr-in" type="search" placeholder="Search books or collections" aria-label="Search books" autocomplete="off"><button class="sr-x" type="button" id="sr-x" aria-label="Close search">&times;</button></div>' +
    '<div class="sr-body" id="sr-body"></div></div></div>';
  document.body.appendChild(w);
  var sr = $('sr'), inp = $('sr-in'), body = $('sr-body'), last = null;

  
  function item(b) { return '<li><a href="personalize.php?b=' + b.s + '"><img src="/front/ilumini/img/books/' + b.s + '.webp" alt=""><span><b>' + esc(b.t) + '</b><small>' + esc(COLS[b.c]) + ' · ' + esc(b.d) + '</small></span></a></li>'; }
  function render() {
    var q = norm(inp.value.trim());
    if (!q) {
      body.innerHTML = '<p class="sr-label">Collections</p><div class="sr-chips">' + Object.keys(COLS).map(function (k) { return '<a href="our-books.php#' + k + '">' + esc(COLS[k]) + '</a>'; }).join('') + '</div>' +
        '<p class="sr-label">Popular books</p><ul class="sr-list">' + ['faith-salo', 'feel-max', 'mag-michelle', 'nat-anna'].map(function (s) { return BOOKS.filter(function (b) { return b.s === s; })[0]; }).filter(Boolean).map(item).join('') + '</ul>';
      return;
    }
    var words = q.split(/\s+/);
    var hits = BOOKS.filter(function (b) { var hay = norm(b.t + ' ' + COLS[b.c] + ' ' + b.d + ' ' + b.c); return words.every(function (wd) { return hay.indexOf(wd) > -1; }); });
    body.innerHTML = hits.length
      ? '<p class="sr-label">' + hits.length + (hits.length === 1 ? ' book' : ' books') + '</p><ul class="sr-list">' + hits.map(item).join('') + '</ul>'
      : '<p class="sr-empty">No books found for “' + esc(inp.value.trim()) + '”.<br><a href="our-books.php">See all our books</a></p>';
  }

  
  function open() { last = document.activeElement; inp.value = ''; render(); sr.hidden = false; document.body.classList.add('cd-lock'); setTimeout(function () { inp.focus(); }, 30); }
  function close() { sr.hidden = true; document.body.classList.remove('cd-lock'); if (last && last.focus) last.focus(); }
  inp.addEventListener('input', render);
  inp.addEventListener('keydown', function (e) { if (e.key === 'Enter') { var a = body.querySelector('.sr-list a'); if (a) location.href = a.getAttribute('href'); } });
  $('sr-x').addEventListener('click', close);
  sr.addEventListener('click', function (e) { if (e.target === sr) close(); });
  document.addEventListener('keydown', function (e) { if (e.key === 'Escape' && !sr.hidden) close(); });
  document.querySelectorAll('button.icon-btn[aria-label="Search"]').forEach(function (b) { b.removeAttribute('data-mock'); b.addEventListener('click', open); });
})();



var I18N_SKIP = { SCRIPT: 1, STYLE: 1, SVG: 1, TEXTAREA: 1, NOSCRIPT: 1, TEMPLATE: 1 };
var I18N_INLINE = { A: 1, B: 1, STRONG: 1, EM: 1, I: 1, SPAN: 1, BR: 1, SMALL: 1, SUP: 1, SUB: 1, U: 1, S: 1, ABBR: 1, CODE: 1 };
function i18nNorm(s) { return String(s).replace(/\s+/g, ' ').trim(); }
function i18nInlineOnly(el) {
  for (var c = el.firstChild; c; c = c.nextSibling) {
    if (c.nodeType === 3) continue;
    if (c.nodeType !== 1) return false;
    if (!I18N_INLINE[c.tagName] || !i18nInlineOnly(c)) return false;
  }
  return true;
}
function i18nWrapper(el) { if (el.children.length !== 1) return false; for (var c = el.firstChild; c; c = c.nextSibling) if (c.nodeType === 3 && i18nNorm(c.nodeValue)) return false; return true; }
function i18nWalk(el, cb) {
  if (!el || el.nodeType !== 1 || I18N_SKIP[el.tagName.toUpperCase()] || el.hasAttribute('data-noi18n')) return;
  ['placeholder', 'aria-label', 'alt', 'title'].forEach(function (a) { var v = el.getAttribute(a); if (v && i18nNorm(v)) cb({ type: 'attr', el: el, attr: a, key: i18nNorm(v) }); });
  if (el.firstChild && i18nInlineOnly(el) && i18nNorm(el.textContent) && !el.querySelector('[id]') && !i18nWrapper(el)) { if (cb({ type: 'html', el: el, key: i18nNorm(el.innerHTML) }) !== false) return; }
  for (var c = el.firstChild; c; c = c.nextSibling) {
    if (c.nodeType === 3) { if (i18nNorm(c.nodeValue)) cb({ type: 'text', node: c, key: i18nNorm(c.nodeValue) }); }
    else if (c.nodeType === 1) i18nWalk(c, cb);
  }
}


(function () {
  var DICT = {"Ilumini Books Pastel": "Ilumini Books", "Buy one kids' book, get one 15% off with code <b>READ15</b>": "Compra un libro infantil y llévate otro con 15% de descuento con el código <b>READ15</b>", "Open menu": "Abrir menú", "Ilumini Books home": "Inicio de Ilumini Books", "Main": "Principal", "<a href=\"#top\">Home</a>": "<a href=\"#top\">Inicio</a>", "<a href=\"our-books.php\">Our Books</a>": "<a href=\"our-books.php\">Nuestros libros</a>", "<a href=\"#collections\">Collections</a>": "<a href=\"#collections\">Colecciones</a>", "<a href=\"#\">Sign In</a>": "<a href=\"#\">Iniciar sesión</a>", "Search": "Buscar", "Sign In": "Iniciar sesión", "Cart, 0 items": "Carrito, 0 artículos", "<span class=\"nb\">Their Name.</span> <span class=\"nb\">Their Story.</span> <span class=\"nb\">Their Magic.</span>": "<span class=\"nb\">Su nombre.</span> <span class=\"nb\">Su historia.</span> <span class=\"nb\">Su magia.</span>", "Personalized storybooks that make your child the hero, inspire imagination, nurture values, and create memories that last a lifetime.": "Libros de cuentos personalizados que convierten a tu hijo en el héroe, inspiran su imaginación, cultivan valores y crean recuerdos para toda la vida.", "Explore Our Collections": "Explora nuestras colecciones", "Little Heroes. Big Wonder.": "Pequeños héroes. Grandes maravillas.", "Magical adventures, meaningful moments, and stories made just for them.": "Aventuras mágicas, momentos significativos e historias hechas solo para ellos.", "The beginning of an extraordinary journey": "El comienzo de un viaje extraordinario", "Personalize": "Personalizar", "Finding joy in little imperfections": "Encontrar alegría en las pequeñas imperfecciones", "A universe of endless possibilities": "Un universo de posibilidades infinitas", "Little wings, big purpose": "Pequeñas alas, un gran propósito", "Explore our collections": "Explora nuestras colecciones", "Magical Adventures collection": "Colección Aventuras Mágicas", "Magical Adventures": "Aventuras Mágicas", "Extraordinary journeys of wonder and imagination.": "Viajes extraordinarios llenos de imaginación.", "Shop the Magical Adventures collection": "Compra la colección Aventuras Mágicas", "Shop collection": "Ver colección", "Faith & Heritage collection": "Colección Fe y Tradición", "Heroes of Faith": "Héroes de la Fe", "Timeless stories of faith, courage, and wisdom.": "Historias atemporales de fe, valentía y sabiduría.", "Shop the Heroes of Faith collection": "Compra la colección Héroes de la Fe", "Feelings & Growing collection": "Colección Emociones y Crecimiento", "The Feelings Club": "El Club de las Emociones", "Meaningful stories about growing hearts.": "Historias que ayudan a entender las emociones.", "Shop The Feelings Club collection": "Compra la colección El Club de las Emociones", "Nature & Wonder collection": "Colección Naturaleza y Asombro", "Nature's Wonders": "Maravillas de la Naturaleza", "Enchanting stories of growth and discovery.": "Historias de la naturaleza y crecimiento.", "Shop the Nature's Wonders collection": "Compra la colección Maravillas de la Naturaleza", "Family & Love collection": "Colección Familia y Amor", "The Love We Share": "El Amor que Compartimos", "Heartwarming stories of family and connection.": "Historias de familia y unión.", "Shop The Love We Share collection": "Compra la colección El Amor que Compartimos", "<span class=\"nb\">Their Look.</span> <span class=\"nb\">Their Magic.</span> <span class=\"nb\">Their Story.</span>": "<span class=\"nb\">Su carita.</span> <span class=\"nb\">Su magia.</span> <span class=\"nb\">Su historia.</span>", "Make the hero of every page look just like your child.": "Tu hijo, el héroe de cada página.", "Examples of characters children can become": "Ejemplos de personajes en los que los niños pueden convertirse", "Create their character": "Crea su personaje", "Every Little Hero Has a Story.": "Cada pequeño héroe tiene una historia.", "Save 20% when you buy two personalized books.": "Ahorra 20% al comprar dos libros personalizados.", "Personalize their name, choose their adventure, and watch their imagination come alive in illustrated books that inspire confidence, kindness, and big dreams.": "Personaliza su nombre, elige su aventura y mira cómo su imaginación cobra vida en libros ilustrados que inspiran confianza, bondad y grandes sueños.", "Type your child's name": "Escribe el nombre de tu hijo", "Choose their adventure": "Elige su aventura", "Enchanted forest": "Bosque encantado", "Baby brother": "Hermanito", "Personalize this book": "Personaliza este libro", "Use code <b>SUMMER20</b> for 20% off your second book.": "Usa el código <b>SUMMER20</b> para obtener 20% de descuento en tu segundo libro.", "Example of a personalized cover": "Ejemplo de una portada personalizada", "Find their next favorite.": "Encuentra su próximo favorito.", "Girl blowing a dandelion in a meadow": "Niña soplando un diente de león en una pradera", "Nature": "Naturaleza", "Boy surrounded by colorful feeling clouds": "Niño rodeado de nubes de emociones coloridas", "Emotions": "Emociones", "Boy explorer with a map by a waterfall": "Niño explorador con un mapa junto a una cascada", "Adventures": "Aventuras", "Best selling books": "Libros más vendidos", "A story of faith, forgiveness, and resilience": "Una historia de fe, perdón y resiliencia", "Every feeling opens a new door": "Cada emoción abre una nueva puerta", "How a little spark of kindness changed a kingdom": "Cómo una pequeña chispa de bondad cambió un reino", "Little seed, big dreams": "Pequeña semilla, grandes sueños", "Loved by Families": "Amados por las familias", "5 out of 5 stars": "5 de 5 estrellas", "A Story Just for Her": "Una historia solo para ella", "“Seeing my daughter’s face light up when she found herself in the story was priceless. Such a beautiful keepsake!”": "“Ver la cara de mi hija iluminarse al encontrarse en la historia no tuvo precio. ¡Un recuerdo hermoso!”", "More Than Just a Book": "Mucho más que un libro", "“The illustrations are stunning, and I love the meaningful lessons woven into the story. My son asks to read it every night!”": "“Las ilustraciones son preciosas y me encantan las lecciones significativas que se entretejen en la historia. ¡Mi hijo pide leerlo todas las noches!”", "A Gift to Treasure": "Un regalo para atesorar", "“Such a thoughtful and unique gift! My kids absolutely loved seeing themselves as the heroes of their own adventure.”": "“¡Un regalo tan especial y único! A mis hijos les encantó verse como los héroes de su propia aventura.”", "How It Works": "Cómo funciona", "One clear photo is all it takes to make your child the hero of their own story.": "Solo necesitas una foto clara para convertir a tu hijo en el héroe de su propia historia.", "Photo of a smiling boy with curly brown hair": "Foto de un niño sonriente con cabello castaño rizado", "Their photo": "Su foto", "The same boy as an illustrated storybook character": "El mismo niño como personaje ilustrado de un libro de cuentos", "Their character": "Su personaje", "Start Their Story": "Comienza su historia", "Choose Their Story": "Elige su historia", "Pick an adventure they’ll love.": "Elige una aventura que le encantará.", "Add Their Name": "Agrega su nombre", "Their name appears right on the cover.": "Su nombre aparece directamente en la portada.", "Upload a Photo": "Sube una foto", "A clear, front-facing photo from your phone works.": "Sirve una foto clara y de frente tomada con tu teléfono.", "Create Their Character": "Crea su personaje", "We draw your child as the illustrated hero of the book.": "Dibujamos a tu hijo como el héroe ilustrado del libro.", "Delivered to Your Door": "Entregado en tu puerta", "Printed with care and shipped fast.": "Impreso con cuidado y enviado rápido.", "Frequently Asked Questions": "Preguntas frecuentes", "How do I personalize my book?": "¿Cómo personalizo mi libro?", "Choose your story, enter your child’s name, and upload a photo. We'll create a beautifully illustrated character inspired by your child.": "Elige tu historia, escribe el nombre de tu hijo y sube una foto. Crearemos un personaje bellamente ilustrado inspirado en tu hijo.", "Can I see the book before ordering?": "¿Puedo ver el libro antes de ordenarlo?", "Yes. Each book includes sample illustrations, and many include a Peek Inside with sample pages. You’ll also see your child’s character before adding the book to your cart.": "Sí. Cada libro incluye ilustraciones de muestra y muchos incluyen la opción Mira por dentro con páginas de muestra. También verás el personaje de tu hijo antes de agregar el libro a tu carrito.", "What ages are Ilumini books for?": "¿Para qué edades son los libros de Ilumini?", "Ilumini Books are thoughtfully created for children ages 2 to 8. Little ones will love sharing these magical stories with their families, while older children can enjoy exploring each adventure on their own.": "Los libros de Ilumini Books están creados con cariño para niños de 2 a 8 años. A los más pequeños les encantará compartir estas historias mágicas con su familia, mientras que los niños más grandes podrán disfrutar explorando cada aventura por su cuenta.", "What size is the book?": "¿De qué tamaño es el libro?", "Each Ilumini book is an 8″ × 8″ hardcover (16″ × 8″ when open) with 30 full-color pages.": "Cada libro de Ilumini es de tapa dura de 8″ × 8″ (16″ × 8″ abierto) con 30 páginas a todo color.", "Can I give an Ilumini book as a gift?": "¿Puedo regalar un libro de Ilumini?", "Absolutely! Our personalized books make thoughtful gifts for birthdays, holidays, and special occasions.": "¡Por supuesto! Nuestros libros personalizados son regalos especiales para cumpleaños, fiestas y ocasiones especiales.", "Can I include more than one person in a book?": "¿Puedo incluir a más de una persona en un libro?", "Yes! Our The Love We Share collection stars two children, perfect for siblings. Just add each child’s name and photo, and we’ll create a character for both of them.": "¡Sí! Nuestra colección El Amor que Compartimos tiene a dos niños como protagonistas, ideal para hermanos. Solo agrega el nombre y la foto de cada niño, y crearemos un personaje para ambos.", "Are your books available in Spanish?": "¿Sus libros están disponibles en español?", "Yes! Every Ilumini book is available in English or Spanish. Simply choose your language when you personalize the book.": "¡Sí! Todos los libros de Ilumini están disponibles en inglés o español. Solo elige tu idioma al personalizar el libro.", "How does the subscription work?": "¿Cómo funciona la suscripción?", "Get 4 personalized books for $26.99 each instead of $36.99. Choose a full collection or mix and match any 4 books, and receive them all at once or one a month. Your subscription ends after the fourth book.": "Recibe 4 libros personalizados a $26.99 cada uno en lugar de $36.99. Elige una colección completa o combina los 4 libros que quieras, y recíbelos todos a la vez o uno al mes. Tu suscripción termina después del cuarto libro.", "Do I need an account to order?": "¿Necesito una cuenta para ordenar?", "No, you can check out as a guest. Creating an account lets you track your orders, manage your subscription, and save your child’s character for future books.": "No, puedes pagar como invitado. Crear una cuenta te permite dar seguimiento a tus pedidos, administrar tu suscripción y guardar el personaje de tu hijo para futuros libros.", "Can I use the same character in another book?": "¿Puedo usar el mismo personaje en otro libro?", "Yes. When you have an account, your child’s illustrated character is saved, so you can use it in future books and in every book of your subscription without uploading a new photo.": "Sí. Cuando tienes una cuenta, el personaje ilustrado de tu hijo se guarda, así que puedes usarlo en futuros libros y en cada libro de tu suscripción sin subir una foto nueva.", "Is my child’s photo safe?": "¿La foto de mi hijo está segura?", "Yes. Your child’s photo is used only to create their personalized book. We do not store the original photo or share it with third parties for advertising or marketing purposes. Learn more in our <a href=\"privacy.php\">Privacy Policy</a>.": "Sí. La foto de tu hijo se usa únicamente para crear su libro personalizado. No guardamos la foto original ni la compartimos con terceros con fines publicitarios o de marketing. Conoce más en nuestra <a href=\"privacy.php\">Política de privacidad</a>.", "Where are Ilumini books printed, and how long does delivery take?": "¿Dónde se imprimen los libros de Ilumini y cuánto tarda la entrega?", "Each Ilumini book is made especially for you! Printing takes approximately 8–10 business days, and shipping within the US takes about 3–5 business days.": "¡Cada libro de Ilumini se hace especialmente para ti! La impresión toma aproximadamente de 8 a 10 días hábiles, y el envío dentro de EE. UU. tarda unos 3 a 5 días hábiles.", "We also ship worldwide! International shipping costs and estimated delivery times are calculated at checkout.": "¡También hacemos envíos a todo el mundo! Los costos de envío internacional y los tiempos estimados de entrega se calculan al pagar.", "Prices are listed on each book’s page. Shipping and applicable taxes are calculated at checkout.": "Los precios aparecen en la página de cada libro. El envío y los impuestos aplicables se calculan al pagar.", "Beautifully Illustrated": "Bellamente ilustrado", "Every page brings imagination and discovery to life.": "Cada página da vida a la imaginación y al descubrimiento.", "Every story is available in English or Spanish.": "Cada historia está disponible en inglés o español.", "Perfect for Gifting": "Perfecto para regalar", "Thoughtful gifts for every occasion and milestone.": "Regalos especiales para cada ocasión y cada etapa.", "Fast Shipping, Printed in the USA": "Envío rápido, impreso en EE. UU.", "Made with care and delivered right to your door.": "Hecho con cuidado y entregado directamente en tu puerta.", "New stories, straight to you.": "Nuevas historias, directo a ti.", "Be first to hear about new books and special offers.": "Sé el primero en enterarte de nuevos libros y ofertas especiales.", "Email address": "Correo electrónico", "Your email": "Tu correo electrónico", "Sign up": "Suscribirme", "About Ilumini": "Acerca de Ilumini", "<a href=\"our-story.php\">Our Story</a>": "<a href=\"our-story.php\">Nuestra historia</a>", "<a href=\"#faq\">FAQs</a>": "<a href=\"#faq\">Preguntas frecuentes</a>", "<a href=\"contact.php\">Contact Us</a>": "<a href=\"contact.php\">Contáctanos</a>", "Help &amp; Information": "Ayuda e información", "<a href=\"shipping.php\">Shipping &amp; Delivery</a>": "<a href=\"shipping.php\">Envíos y entregas</a>", "<a href=\"returns.php\">Returns Policy</a>": "<a href=\"returns.php\">Política de devoluciones</a>", "<a href=\"privacy.php\">Privacy Policy</a>": "<a href=\"privacy.php\">Política de privacidad</a>", "<a href=\"terms.php\">Terms &amp; Conditions</a>": "<a href=\"terms.php\">Términos y condiciones</a>", "Follow Us": "Síguenos", "Copyright © 2026, Ilumini Books LLC, All Rights Reserved": "Copyright © 2026, Ilumini Books LLC. Todos los derechos reservados", "Your Cart": "Tu carrito", "Close cart": "Cerrar carrito", "Buy one kids’ book, get one <b>15% off</b> with code <b>READ15</b>": "Compra un libro infantil y llévate otro con <b>15% de descuento</b> con el código <b>READ15</b>", "Your cart is empty.<br>Let’s find their next favorite story!": "Tu carrito está vacío.<br>¡Encontremos su próxima historia favorita!", "Explore Our Books": "Explora nuestros libros", "Have a discount code?": "¿Tienes un código de descuento?", "Discount code": "Código de descuento", "Apply": "Aplicar", "Discount (READ15)": "Descuento (READ15)", "Due today": "Total a pagar hoy", "Then $0.00/month for the next 3 months of your subscription.": "Luego $0.00 al mes durante los próximos 3 meses de tu suscripción.", "Shipping and taxes calculated at checkout.": "Envío e impuestos calculados al pagar.", "I understand each book is personalized just for my child and can’t be returned. Damaged or misprinted books are always replaced. <a href=\"returns.php\">Returns Policy</a>": "Entiendo que cada libro está personalizado especialmente para mi hijo y no se puede devolver. Los libros dañados o con errores de impresión siempre se reemplazan. <a href=\"returns.php\">Política de devoluciones</a>", "Checkout": "Pagar", "Continue shopping": "Seguir comprando", "Close": "Cerrar", "Create Account": "Crear cuenta", "Welcome back!": "¡Qué gusto verte de nuevo!", "Sign in with your email and password.": "Inicia sesión con tu email y contraseña.", "Email": "Correo electrónico", "Password": "Contraseña", "Show": "Mostrar", "Forgot password?": "¿Olvidaste tu contraseña?", "Email me a sign-in code instead": "Prefiero recibir un código por email", "or": "o", "Continue with Google": "Continuar con Google", "New to Ilumini?": "¿Eres nuevo en Ilumini?", "Create an account": "Crea una cuenta", "Create your account": "Crea tu cuenta", "Join the Ilumini family. It only takes a moment.": "Únete a la familia Ilumini. Solo toma un momento.", "Track your orders": "Da seguimiento a tus pedidos", "Save your child’s character for future books": "Guarda el personaje de tu hijo para futuros libros", "Manage your subscription": "Administra tu suscripción", "First name": "Nombre", "Last name": "Apellido", "At least 8 characters.": "Al menos 8 caracteres.", "Email me new stories and special offers. You can unsubscribe anytime.": "Envíame nuevas historias y ofertas especiales por correo. Puedes darte de baja en cualquier momento.", "Sign up with Google": "Regístrate con Google", "By creating an account, you agree to our <a href=\"terms.php\">Terms &amp; Conditions</a> and <a href=\"privacy.php\">Privacy Policy</a>.": "Al crear una cuenta, aceptas nuestros <a href=\"terms.php\">Términos y condiciones</a> y nuestra <a href=\"privacy.php\">Política de privacidad</a>.", "Already have an account?": "¿Ya tienes una cuenta?", "Sign in": "Inicia sesión", "Reset your password": "Restablece tu contraseña", "Enter your email and we’ll send you a link to create a new password.": "Escribe tu correo electrónico y te enviaremos un enlace para crear una nueva contraseña.", "Send Reset Link": "Enviar enlace", "Back to Sign In": "Volver a Iniciar sesión", "Check your email": "Revisa tu email", "We sent a 6-digit code to": "Enviamos un código de 6 dígitos a", "Enter it below to sign in.": "Ingrésalo abajo para iniciar sesión.", "Digit 1": "Dígito 1", "Digit 2": "Dígito 2", "Digit 3": "Dígito 3", "Digit 4": "Dígito 4", "Digit 5": "Dígito 5", "Digit 6": "Dígito 6", "Resend code": "Reenviar código", "Use a different email": "Usar otro correo electrónico", "My Account": "Mi cuenta", "Orders": "Pedidos", "Characters": "Personajes", "Subscriptions": "Suscripciones", "Details": "Datos", "Sign Out": "Cerrar sesión", "Search books": "Buscar libros", "Search books or collections": "Buscar libros o colecciones", "Close search": "Cerrar búsqueda", "Our Books · Ilumini Books": "Nuestros libros · Ilumini Books", "<a href=\"index.php\">Home</a>": "<a href=\"index.php\">Inicio</a>", "<a href=\"index.php#collections\">Collections</a>": "<a href=\"index.php#collections\">Colecciones</a>", "Our Books": "Nuestros libros", "Personalized stories where your child becomes the hero. Find the perfect adventure for your little one, in English or Spanish.": "Historias personalizadas en las que tu hijo se convierte en el héroe. Encuentra la aventura perfecta para tu pequeño, en inglés o español.", "Save $40": "Ahorra $40", "The 4-Book Subscription": "La suscripción de 4 libros", "Get 4 personalized stories for just <b>$26.99 each</b> instead of $36.99. Choose a full collection or mix &amp; match books from different collections, then get them all at once or one a month.": "Recibe 4 historias personalizadas por solo <b>$26.99 cada una</b> en lugar de $36.99. Elige una colección completa o combina a tu gusto libros de distintas colecciones, y recíbelos todos a la vez o uno al mes.", "Start Subscription": "Comenzar suscripción", "Mix &amp; Match 4 Books": "Combina a tu gusto 4 libros", "Filter by collection": "Filtrar por colección", "All": "Todos", "Mix &amp; Match: tap “Add” on any 4 books. With monthly delivery, they ship in the order you pick them.": "Combina a tu gusto: toca “Agregar” en los 4 libros que quieras. Con la entrega mensual, se envían en el orden en que los elijas.", "+ Add": "+ Agregar", "A map, a mystery and a brave little explorer": "Un mapa, un misterio y un pequeño explorador valiente", "A magical night among fireflies and friends": "Una noche mágica entre luciérnagas y amigos", "<a class=\"ob-subbtn\" href=\"#\" data-sub=\"magical\"><span class=\"ob-subname\">Subscribe to Magical Adventures</span><span class=\"ob-subdeal\">4 books · <b>$26.99</b> each</span></a>": "<a class=\"ob-subbtn\" href=\"#\" data-sub=\"magical\"><span class=\"ob-subname\">Suscríbete a Aventuras Mágicas</span><span class=\"ob-subdeal\">4 libros · <b>$26.99</b> c/u</span></a>", "Discovering the one who made it all": "Descubriendo a quien lo creó todo", "A story of courage and believing in God": "Una historia de valentía y de creer en Dios", "<a class=\"ob-subbtn\" href=\"#\" data-sub=\"faith\"><span class=\"ob-subname\">Subscribe to Heroes of Faith</span><span class=\"ob-subdeal\">4 books · <b>$26.99</b> each</span></a>": "<a class=\"ob-subbtn\" href=\"#\" data-sub=\"faith\"><span class=\"ob-subname\">Suscríbete a Héroes de la Fe</span><span class=\"ob-subdeal\">4 libros · <b>$26.99</b> c/u</span></a>", "Learning to understand every feeling": "Aprendiendo a entender cada emoción", "When big feelings try to take the crown": "Cuando las grandes emociones quieren llevarse la corona", "<a class=\"ob-subbtn\" href=\"#\" data-sub=\"feelings\"><span class=\"ob-subname\">Subscribe to The Feelings Club</span><span class=\"ob-subdeal\">4 books · <b>$26.99</b> each</span></a>": "<a class=\"ob-subbtn\" href=\"#\" data-sub=\"feelings\"><span class=\"ob-subname\">Suscríbete a El Club de las Emociones</span><span class=\"ob-subdeal\">4 libros · <b>$26.99</b> c/u</span></a>", "Daniel and the magic of letting go": "Daniel y la magia de dejar ir", "Every change holds something beautiful": "Cada cambio guarda algo hermoso", "<a class=\"ob-subbtn\" href=\"#\" data-sub=\"nature\"><span class=\"ob-subname\">Subscribe to Nature's Wonders</span><span class=\"ob-subdeal\">4 books · <b>$26.99</b> each</span></a>": "<a class=\"ob-subbtn\" href=\"#\" data-sub=\"nature\"><span class=\"ob-subname\">Suscríbete a Maravillas de la Naturaleza</span><span class=\"ob-subdeal\">4 libros · <b>$26.99</b> c/u</span></a>", "The joy of becoming a big brother": "La alegría de convertirse en hermano mayor", "Sisters, secrets and a garden of wonder": "Hermanas, secretos y un jardín lleno de maravillas", "Brothers on the adventure of a lifetime": "Hermanos en la aventura de su vida", "Welcoming a new little sister with love": "Dando la bienvenida con amor a una nueva hermanita", "<a class=\"ob-subbtn\" href=\"#\" data-sub=\"love\"><span class=\"ob-subname\">Subscribe to The Love We Share</span><span class=\"ob-subdeal\">4 books · <b>$26.99</b> each</span></a>": "<a class=\"ob-subbtn\" href=\"#\" data-sub=\"love\"><span class=\"ob-subname\">Suscríbete a El Amor que Compartimos</span><span class=\"ob-subdeal\">4 libros · <b>$26.99</b> c/u</span></a>", "Start Your Subscription": "Comienza tu suscripción", "Choose a collection": "Elige una colección", "Nature’s Wonders": "Maravillas de la Naturaleza", "Mix &amp; Match": "Combina a tu gusto", "How would you like them delivered?": "¿Cómo quieres recibirlos?", "<b>All 4 at once</b><small>Paid today, shipped together</small>": "<b>Los 4 a la vez</b><small>Pagas hoy y se envían juntos</small>", "<b>One book a month</b><small>Charged as each book ships, for 4 months</small>": "<b>Un libro al mes</b><small>Se cobra cada libro al enviarse, durante 4 meses</small>", "$26.99/mo": "$26.99/mes", "$26.99 per book instead of $36.99 · <b>You save $40</b>": "$26.99 por libro en lugar de $36.99 · <b>Ahorras $40</b>", "Continue": "Continuar", "Great choice! Next you’ll add their name and photo.": "¡Excelente elección! Ahora agregarás su nombre y su foto.", "0 of 4 books": "0 de 4 libros", "Pick any 4, from any collection.": "Elige 4, de cualquier colección.", "Cancel": "Cancelar", "<a href=\"our-books.php\" aria-current=\"page\">Our Books</a>": "<a href=\"our-books.php\" aria-current=\"page\">Nuestros libros</a>", "<a href=\"index.php#faq\">FAQs</a>": "<a href=\"index.php#faq\">Preguntas frecuentes</a>", "Our Story · Ilumini Books": "Nuestra historia · Ilumini Books", "Our <span class=\"magic\">Story</span>": "Nuestra <span class=\"magic\">historia</span>", "Every child has a story worth telling.": "Cada niño tiene una historia que merece ser contada.", "At Ilumini Books, we believe every child deserves to see themselves as the hero of an extraordinary story.": "En Ilumini Books creemos que cada niño merece verse como el héroe de una historia extraordinaria.", "Born from a love of storytelling and the joy of watching children discover the world, Ilumini began with a simple dream: to create books that would make every child feel special.": "Nacida del amor por contar historias y de la alegría de ver a los niños descubrir el mundo, Ilumini comenzó con un sueño sencillo: crear libros que hicieran sentir especial a cada niño.", "As a writer and grandmother, I have always believed that stories have the power to shape how children see themselves and the world around them. I wanted to bring that belief to life through books filled with imagination, discovery, and meaningful lessons.": "Como escritora y abuela, siempre he creído que las historias tienen el poder de moldear cómo los niños se ven a sí mismos y al mundo que los rodea. Quise dar vida a esa convicción a través de libros llenos de imaginación, descubrimiento y lecciones significativas.", "Today, we create beautifully illustrated, personalized books where children become part of the adventure. Each story is thoughtfully crafted to celebrate what makes every child unique, encouraging them to dream, explore, and believe in themselves.": "Hoy creamos libros personalizados, bellamente ilustrados, en los que los niños forman parte de la aventura. Cada historia está cuidadosamente creada para celebrar lo que hace único a cada niño, animándolo a soñar, explorar y creer en sí mismo.", "More than just books, we hope to create lasting memories, meaningful connections, and stories children will treasure for years to come.": "Más que libros, queremos crear recuerdos duraderos, conexiones significativas e historias que los niños atesorarán durante muchos años.", "Because some stories are more than stories. <span class=\"nb\">They become <span class=\"magic\">part of us.</span></span>": "Porque algunas historias son más que historias. <span class=\"nb\">Se vuelven <span class=\"magic\">parte de nosotros.</span></span>", "<a href=\"our-story.php\" aria-current=\"page\">Our Story</a>": "<a href=\"our-story.php\" aria-current=\"page\">Nuestra historia</a>", "Contact Us · Ilumini Books": "Contáctanos · Ilumini Books", "Contact Us": "Contáctanos", "We’d love to hear from you!": "¡Nos encantaría saber de ti!", "Have a question about your order, personalization, or our books? Send us a message and our team will get back to you.": "¿Tienes alguna pregunta sobre tu pedido, la personalización o nuestros libros? Envíanos un mensaje y nuestro equipo te responderá.", "<b>Email us</b><a href=\"mailto:hello@iluminibooks.com\">hello@iluminibooks.com</a>": "<b>Escríbenos</b><a href=\"mailto:hello@iluminibooks.com\">hello@iluminibooks.com</a>", "<b>Response time</b><span>We reply within 24–48 hours</span>": "<b>Tiempo de respuesta</b><span>Respondemos en 24–48 horas</span>", "<b>Follow us</b><a href=\"https://www.instagram.com/iluminibooks\" target=\"_blank\" rel=\"noopener\">@iluminibooks</a>": "<b>Síguenos</b><a href=\"https://www.instagram.com/iluminibooks\" target=\"_blank\" rel=\"noopener\">@iluminibooks</a>", "Send us a message": "Envíanos un mensaje", "Name": "Nombre", "Order number <em>(optional)</em>": "Número de pedido <em>(opcional)</em>", "Message": "Mensaje", "Send Message": "Enviar mensaje", "<a href=\"contact.php\" aria-current=\"page\">Contact Us</a>": "<a href=\"contact.php\" aria-current=\"page\">Contáctanos</a>", "Shipping &amp; Delivery · Ilumini Books": "Envíos y entregas · Ilumini Books", "Shipping &amp; Delivery": "Envíos y entregas", "Every Ilumini book is personalized and printed especially for your child. Here’s what to expect after you place your order.": "Cada libro de Ilumini se personaliza e imprime especialmente para tu hijo. Esto es lo que puedes esperar después de hacer tu pedido.", "Printing": "Impresión", "business days to print your personalized book": "días hábiles para imprimir tu libro personalizado", "US Shipping": "Envíos en EE. UU.", "business days to arrive at your door after printing": "días hábiles para llegar a tu puerta después de la impresión", "Worldwide Shipping": "Envíos internacionales", "We ship internationally. Costs and delivery times are calculated at checkout.": "Hacemos envíos internacionales. Los costos y tiempos de entrega se calculan al pagar.", "Made just for you": "Hecho especialmente para ti", "Because each book is created especially for your child, it goes into production shortly after you place your order. Our books are printed with care in the USA, then carefully packed and shipped to your door.": "Como cada libro se crea especialmente para tu hijo, entra en producción poco después de que haces tu pedido. Nuestros libros se imprimen con cuidado en EE. UU. y luego se empacan y envían con esmero hasta tu puerta.", "Delivery times": "Tiempos de entrega", "Total delivery time includes printing plus shipping. Printing takes approximately 8–10 business days, and shipping within the US takes about 3–5 business days, so most orders arrive in about 11–15 business days. Business days are Monday to Friday, excluding holidays. Delivery times are estimates and may be longer during busy seasons.": "El tiempo total de entrega incluye la impresión más el envío. La impresión tarda aproximadamente 8–10 días hábiles y el envío dentro de EE. UU. tarda unos 3–5 días hábiles, por lo que la mayoría de los pedidos llegan en unos 11–15 días hábiles. Los días hábiles son de lunes a viernes, sin incluir días festivos. Los tiempos de entrega son estimados y pueden ser mayores en temporadas de alta demanda.", "International shipping": "Envíos internacionales", "We ship worldwide. International shipping costs and estimated delivery times are shown at checkout before you pay. Any customs duties, taxes or import fees charged by your country are the responsibility of the recipient.": "Hacemos envíos a todo el mundo. Los costos de envío internacional y los tiempos de entrega estimados se muestran al pagar, antes de que completes el pago. Cualquier arancel aduanero, impuesto o cargo de importación que cobre tu país es responsabilidad del destinatario.", "Shipping costs": "Costos de envío", "Shipping costs and any applicable taxes are calculated at checkout, so you’ll always see the full price before completing your order.": "Los costos de envío y los impuestos aplicables se calculan al pagar, así que siempre verás el precio total antes de completar tu pedido.", "Order tracking": "Seguimiento del pedido", "Once your book ships, we’ll email you a tracking number so you can follow its journey to your door.": "Cuando tu libro se envíe, te mandaremos por correo electrónico un número de seguimiento para que puedas seguir su recorrido hasta tu puerta.", "Please check your address": "Revisa tu dirección", "Make sure your shipping address is complete and correct before placing your order. Since every book is personalized, we can’t always change the address once your order is in production.": "Asegúrate de que tu dirección de envío esté completa y sea correcta antes de hacer tu pedido. Como cada libro es personalizado, no siempre podemos cambiar la dirección una vez que tu pedido está en producción.", "Damaged or lost packages": "Paquetes dañados o perdidos", "If your book arrives damaged or your package doesn’t arrive, please <a href=\"contact.php\">contact us</a> within 7 days of the expected delivery date and we’ll make it right.": "Si tu libro llega dañado o tu paquete no llega, <a href=\"contact.php\">contáctanos</a> dentro de los 7 días posteriores a la fecha de entrega estimada y lo solucionaremos.", "Have another question? Visit our <a href=\"index.php#faq\">FAQs</a> or <a href=\"contact.php\">contact us</a>, and we’ll reply within 24–48 hours.": "¿Tienes otra pregunta? Visita nuestras <a href=\"index.php#faq\">Preguntas frecuentes</a> o <a href=\"contact.php\">contáctanos</a>, y te responderemos en 24–48 horas.", "<a href=\"shipping.php\" aria-current=\"page\">Shipping &amp; Delivery</a>": "<a href=\"shipping.php\" aria-current=\"page\">Envíos y entregas</a>", "Shipping & Delivery · Ilumini Books": "Envíos y entregas · Ilumini Books", "Returns Policy · Ilumini Books": "Política de devoluciones · Ilumini Books", "Returns Policy": "Política de devoluciones", "Every Ilumini book is personalized and made especially for your child. We want you to love it, and if something isn’t right, we’re here to help.": "Cada libro de Ilumini es personalizado y hecho especialmente para tu hijo. Queremos que te encante y, si algo no está bien, estamos aquí para ayudarte.", "Made Just for You": "Hecho especialmente para ti", "Personalized books can’t be returned or exchanged unless there’s a problem with your order.": "Los libros personalizados no se pueden devolver ni cambiar, a menos que haya un problema con tu pedido.", "Damaged or Printing Error?": "¿Llegó dañado o con un error de impresión?", "We’ll send a free replacement.": "Te enviaremos un reemplazo gratis.", "Let Us Know in 7 Days": "Avísanos dentro de 7 días", "Contact us within 7 days of receiving your book.": "Contáctanos dentro de los 7 días posteriores a recibir tu libro.", "Personalized books": "Libros personalizados", "Because each book is created especially for your child, with their name and personalized details, we can’t accept returns or exchanges for a change of mind or for personalization details entered incorrectly at checkout.": "Como cada libro se crea especialmente para tu hijo, con su nombre y detalles personalizados, no podemos aceptar devoluciones ni cambios por cambio de opinión ni por detalles de personalización ingresados incorrectamente al pagar.", "Damaged, defective or incorrect books": "Libros dañados, defectuosos o incorrectos", "If your book arrives damaged, has a printing defect, or doesn’t match the personalization you entered, we’ll make it right and send you a free replacement. You won’t need to send the original book back.": "Si tu libro llega dañado, tiene un defecto de impresión o no coincide con la personalización que ingresaste, lo solucionaremos y te enviaremos un reemplazo gratis. No necesitarás devolver el libro original.", "How to request a replacement": "Cómo solicitar un reemplazo", "Please <a href=\"contact.php\">contact us</a> or email <a href=\"mailto:hello@iluminibooks.com\">hello@iluminibooks.com</a> within 7 days of receiving your book. Include your order number and a clear photo of the issue, and we’ll reply within 24–48 hours.": "<a href=\"contact.php\">Contáctanos</a> o escribe a <a href=\"mailto:hello@iluminibooks.com\">hello@iluminibooks.com</a> dentro de los 7 días posteriores a recibir tu libro. Incluye tu número de pedido y una foto clara del problema, y te responderemos en 24–48 horas.", "Please review before ordering": "Revisa antes de hacer tu pedido", "Before placing your order, please check your child’s name, spelling, story choice and any personalization details carefully. Books are printed exactly as entered, so we can’t offer replacements for typos or details entered incorrectly at checkout.": "Antes de hacer tu pedido, revisa con cuidado el nombre de tu hijo, la ortografía, la historia elegida y todos los detalles de personalización. Los libros se imprimen exactamente como se ingresan, por lo que no podemos ofrecer reemplazos por errores de escritura o detalles ingresados incorrectamente al pagar.", "Order changes and cancellations": "Cambios y cancelaciones de pedidos", "Need to make a change? Contact us as soon as possible. We can update or cancel your order within 24 hours of purchase, before it goes into production. Once printing has started, we’re unable to make changes or cancel the order.": "¿Necesitas hacer un cambio? Contáctanos lo antes posible. Podemos modificar o cancelar tu pedido dentro de las 24 horas posteriores a la compra, antes de que entre en producción. Una vez iniciada la impresión, no podemos hacer cambios ni cancelar el pedido.", "If you have a subscription, you can contact us anytime to cancel future deliveries. Books that are already in production or have shipped can’t be cancelled.": "Si tienes una suscripción, puedes contactarnos en cualquier momento para cancelar las entregas futuras. Los libros que ya están en producción o que ya se enviaron no se pueden cancelar.", "Lost packages": "Paquetes perdidos", "If your package doesn’t arrive, please see our <a href=\"shipping.php\">Shipping &amp; Delivery</a> page and contact us within 7 days of the expected delivery date.": "Si tu paquete no llega, consulta nuestra página de <a href=\"shipping.php\">Envíos y entregas</a> y contáctanos dentro de los 7 días posteriores a la fecha de entrega estimada.", "Have a question about your order? <a href=\"contact.php\">Contact us</a> and we’ll be happy to help.": "¿Tienes alguna pregunta sobre tu pedido? <a href=\"contact.php\">Contáctanos</a> y con gusto te ayudaremos.", "<a href=\"returns.php\" aria-current=\"page\">Returns Policy</a>": "<a href=\"returns.php\" aria-current=\"page\">Política de devoluciones</a>", "Privacy Policy · Ilumini Books": "Política de privacidad · Ilumini Books", "Privacy Policy": "Política de privacidad", "Your family’s privacy matters to us. This policy explains what information we collect, how we use it, and how we protect it, especially your child’s photo.": "La privacidad de tu familia nos importa. Esta política explica qué información recopilamos, cómo la usamos y cómo la protegemos, en especial la foto de tu hijo.", "Effective date: November 18, 2026": "Fecha de entrada en vigor: 18 de noviembre de 2026", "We Don’t Keep Photos": "No guardamos fotos", "Your child’s photo is used only to create their character, then permanently deleted.": "La foto de tu hijo se usa solo para crear su personaje y luego se elimina de forma permanente.", "Only the Character": "Solo el personaje", "We keep the illustrated character we create, so we can use it in every book of your subscription and future orders.": "Conservamos el personaje ilustrado que creamos para poder usarlo en cada libro de tu suscripción y en pedidos futuros.", "Never Sold or Shared": "Nunca se vende ni se comparte", "We never sell your information or use your child’s photo for advertising.": "Nunca vendemos tu información ni usamos la foto de tu hijo con fines publicitarios.", "Who we are": "Quiénes somos", "Ilumini Books is owned and operated by Ilumini Books LLC, a Florida limited liability company (“Ilumini Books”, “we”, “us” or “our”). This policy explains what information we collect, how we use it, and the choices you have.": "Ilumini Books es propiedad de Ilumini Books LLC, una sociedad de responsabilidad limitada de Florida (“Ilumini Books”, “nosotros” o “nuestro”), que también la opera. Esta política explica qué información recopilamos, cómo la usamos y las opciones que tienes.", "Your child’s photo": "La foto de tu hijo", "When you upload a photo of your child, we use it for one purpose only: to create a personalized illustrated character (also called an avatar) inspired by your child, which appears in their book.": "Cuando subes una foto de tu hijo, la usamos con un único propósito: crear un personaje ilustrado personalizado (también llamado avatar) inspirado en tu hijo, que aparece en su libro.", "<b>We do not store the original photo.</b> It is permanently deleted once your child’s illustrated character has been created.": "<b>No guardamos la foto original.</b> Se elimina de forma permanente una vez creado el personaje ilustrado de tu hijo.", "<b>We keep your child’s illustrated character</b>, so we can use it in every book of your subscription, handle replacements, and create future books without asking for a new photo.": "<b>Conservamos el personaje ilustrado de tu hijo</b> para poder usarlo en cada libro de tu suscripción, gestionar reemplazos y crear libros futuros sin pedirte una foto nueva.", "<b>We never use your child’s photo or character</b> for advertising, marketing or social media without your written permission.": "<b>Nunca usamos la foto ni el personaje de tu hijo</b> para publicidad, marketing o redes sociales sin tu permiso por escrito.", "<b>We never sell or share</b> your child’s photo or character with third parties for their own purposes.": "<b>Nunca vendemos ni compartimos</b> la foto ni el personaje de tu hijo con terceros para sus propios fines.", "If you ever want us to delete your child’s illustrated character, just contact us. Please note that we would then need a new photo to create future personalized books.": "Si en algún momento quieres que eliminemos el personaje ilustrado de tu hijo, solo contáctanos. Ten en cuenta que, en ese caso, necesitaríamos una foto nueva para crear futuros libros personalizados.", "Information we collect": "Información que recopilamos", "<b>Order details:</b> your name, email address, shipping address and phone number.": "<b>Datos del pedido:</b> tu nombre, correo electrónico, dirección de envío y número de teléfono.", "<b>Personalization details:</b> your child’s name, story choice and the details you enter to personalize the book.": "<b>Datos de personalización:</b> el nombre de tu hijo, la historia elegida y los detalles que ingresas para personalizar el libro.", "<b>Payment information:</b> payments are processed securely by our payment providers. We do not store your full card number.": "<b>Información de pago:</b> los pagos se procesan de forma segura a través de nuestros proveedores de pago. No guardamos el número completo de tu tarjeta.", "<b>Website information:</b> basic information such as your device, browser and pages visited, collected through cookies to help our website work and improve.": "<b>Información del sitio web:</b> información básica, como tu dispositivo, navegador y páginas visitadas, recopilada mediante cookies para ayudar a que nuestro sitio web funcione y mejore.", "How we use your information": "Cómo usamos tu información", "To create, print and deliver your personalized book.": "Para crear, imprimir y entregar tu libro personalizado.", "To send order confirmations, shipping updates and replies to your questions.": "Para enviar confirmaciones de pedido, actualizaciones de envío y respuestas a tus preguntas.", "To manage subscriptions, if you choose one.": "Para gestionar suscripciones, si eliges una.", "To send news and special offers, only if you sign up. You can unsubscribe at any time.": "Para enviar novedades y ofertas especiales, solo si te suscribes. Puedes darte de baja en cualquier momento.", "To improve our website and keep it secure.": "Para mejorar nuestro sitio web y mantenerlo seguro.", "Who we share it with": "Con quién la compartimos", "We only share the information needed to complete your order with trusted service providers who help us run Ilumini Books, such as our online store platform, payment processors, our printing partner, shipping carriers, and the service that helps us create the illustrated characters. They may only use it to provide their services to us. We never sell your personal information.": "Solo compartimos la información necesaria para completar tu pedido con proveedores de servicios de confianza que nos ayudan a operar Ilumini Books, como nuestra plataforma de tienda en línea, los procesadores de pago, nuestro socio de impresión, las empresas de transporte y el servicio que nos ayuda a crear los personajes ilustrados. Solo pueden usarla para prestarnos sus servicios. Nunca vendemos tu información personal.", "Children’s privacy": "Privacidad de los niños", "Ilumini Books is designed for parents and adults to use. We do not knowingly collect personal information directly from children. A child’s name and photo are provided by a parent or guardian, who gives consent for us to use them to create the personalized book. If you believe a child has provided information without consent, please contact us and we will delete it.": "Ilumini Books está diseñado para que lo usen padres y adultos. No recopilamos a sabiendas información personal directamente de niños. El nombre y la foto de un niño los proporciona uno de sus padres o su tutor, quien da su consentimiento para que los usemos para crear el libro personalizado. Si crees que un niño ha proporcionado información sin consentimiento, contáctanos y la eliminaremos.", "How long we keep information": "Cuánto tiempo conservamos la información", "The original photo is deleted once the illustrated character is created. We keep your child’s illustrated character for as long as you have an active subscription or account with us, so we can create your books and future orders. We keep order details as long as needed for your orders and to meet legal and accounting requirements.": "La foto original se elimina una vez que se crea el personaje ilustrado. Conservamos el personaje ilustrado de tu hijo mientras tengas una suscripción o cuenta activa con nosotros, para poder crear tus libros y pedidos futuros. Conservamos los detalles de los pedidos durante el tiempo necesario para gestionar tus pedidos y cumplir con los requisitos legales y contables.", "Your choices and rights": "Tus opciones y derechos", "You can ask us to access, correct or delete your personal information, or your child’s illustrated character, at any time. You can also unsubscribe from our emails using the link in any message.": "Puedes pedirnos en cualquier momento acceder, corregir o eliminar tu información personal o el personaje ilustrado de tu hijo. También puedes darte de baja de nuestros correos usando el enlace incluido en cualquier mensaje.", "Keeping your information safe": "Cómo protegemos tu información", "We use reasonable security measures to protect your information. While no method is 100% secure, we work to keep your family’s information safe.": "Usamos medidas de seguridad razonables para proteger tu información. Aunque ningún método es 100% seguro, trabajamos para mantener segura la información de tu familia.", "Changes to this policy": "Cambios a esta política", "We may update this policy from time to time. When we do, we’ll change the date at the top of this page.": "Es posible que actualicemos esta política de vez en cuando. Cuando lo hagamos, cambiaremos la fecha que aparece al inicio de esta página.", "Questions about your privacy? Email <a href=\"mailto:hello@iluminibooks.com\">hello@iluminibooks.com</a> or <a href=\"contact.php\">contact us</a>.": "¿Tienes preguntas sobre tu privacidad? Escribe a <a href=\"mailto:hello@iluminibooks.com\">hello@iluminibooks.com</a> o <a href=\"contact.php\">contáctanos</a>.", "<a href=\"privacy.php\" aria-current=\"page\">Privacy Policy</a>": "<a href=\"privacy.php\" aria-current=\"page\">Política de privacidad</a>", "Terms &amp; Conditions · Ilumini Books": "Términos y condiciones · Ilumini Books", "Terms &amp; Conditions": "Términos y condiciones", "Thank you for choosing Ilumini Books. Please read these terms carefully before placing your order.": "Gracias por elegir Ilumini Books. Lee estos términos con atención antes de hacer tu pedido.", "Welcome to Ilumini Books": "Bienvenido a Ilumini Books", "These Terms &amp; Conditions apply when you visit our website, create an account or buy from Ilumini Books, owned and operated by Ilumini Books LLC, a Florida limited liability company (“Ilumini Books”, “we”, “us” or “our”). By using our website or placing an order, you agree to these terms, along with our <a href=\"privacy.php\">Privacy Policy</a>, <a href=\"shipping.php\">Shipping &amp; Delivery</a> and <a href=\"returns.php\">Returns Policy</a>. If you don’t agree, please don’t use our website.": "Estos Términos y condiciones se aplican cuando visitas nuestro sitio web, creas una cuenta o compras en Ilumini Books, propiedad de y operado por Ilumini Books LLC, una sociedad de responsabilidad limitada de Florida (“Ilumini Books”, “nosotros” o “nuestro”). Al usar nuestro sitio web o hacer un pedido, aceptas estos términos, junto con nuestra <a href=\"privacy.php\">Política de privacidad</a>, <a href=\"shipping.php\">Envíos y entregas</a> y <a href=\"returns.php\">Política de devoluciones</a>. Si no estás de acuerdo, por favor no uses nuestro sitio web.", "These terms include an arbitration agreement and class-action waiver. See <a href=\"#disputes\">Disputes and arbitration</a>.": "Estos términos incluyen un acuerdo de arbitraje y una renuncia a demandas colectivas. Consulta <a href=\"#disputes\">Disputas y arbitraje</a>.", "Who can order": "Quién puede hacer pedidos", "You must be at least 18 years old to place an order or create an account. Our books are made for children, but orders, photos and personalization details must be provided by a parent, guardian or adult with permission.": "Debes tener al menos 18 años para hacer un pedido o crear una cuenta. Nuestros libros están hechos para niños, pero los pedidos, las fotos y los detalles de personalización deben ser proporcionados por uno de los padres, un tutor o un adulto con permiso.", "Your account": "Tu cuenta", "If you create an account, please keep your information accurate and your password private. You are responsible for activity under your account. Let us know right away if you think someone has used it without permission.": "Si creas una cuenta, mantén tu información actualizada y tu contraseña en privado. Eres responsable de la actividad que se realice en tu cuenta. Avísanos de inmediato si crees que alguien la ha usado sin permiso.", "Personalization": "Personalización", "You are responsible for checking that your child’s name, spelling, story choice and all personalization details are correct before placing your order. Books are printed exactly as entered.": "Eres responsable de verificar que el nombre de tu hijo, su ortografía, la historia elegida y todos los detalles de personalización sean correctos antes de hacer tu pedido. Los libros se imprimen exactamente como se ingresan.", "How we create your child’s character": "Cómo creamos el personaje de tu hijo", "We use technology, including artificial intelligence (AI), to turn your child’s photo into an illustrated character. Each character is an artistic interpretation inspired by the photo, so it may not look exactly like your child, and small differences in features, hair or skin tone can happen.": "Usamos tecnología, incluida la inteligencia artificial (IA), para convertir la foto de tu hijo en un personaje ilustrado. Cada personaje es una interpretación artística inspirada en la foto, por lo que es posible que no se vea exactamente como tu hijo y pueden presentarse pequeñas diferencias en los rasgos, el cabello o el tono de piel.", "We use the photo only to create your child’s character, and we delete it afterwards. We keep the illustrated character so we can create your books, subscriptions and future orders, as explained in our <a href=\"privacy.php\">Privacy Policy</a>.": "Usamos la foto únicamente para crear el personaje de tu hijo y la eliminamos después. Conservamos el personaje ilustrado para poder crear tus libros, suscripciones y pedidos futuros, como se explica en nuestra <a href=\"privacy.php\">Política de privacidad</a>.", "Photos you upload": "Fotos que subes", "By uploading a photo, you confirm that you are the child’s parent or legal guardian, or have their permission, and that you have the right to share it. You keep any rights you have in your photo. You allow us, and the service providers who help us, to use it only as needed to create your child’s character and complete your order.": "Al subir una foto, confirmas que eres el padre, la madre o el tutor legal del niño, o que cuentas con su permiso, y que tienes derecho a compartirla. Conservas todos los derechos que tengas sobre tu foto. Nos autorizas, a nosotros y a los proveedores de servicios que nos ayudan, a usarla solo en la medida necesaria para crear el personaje de tu hijo y completar tu pedido.", "Keeping children safe": "Protección de los niños", "Photos must be appropriate and family-friendly. You may not upload photos that are explicit, suggestive, violent, offensive or harmful to children in any way, or photos of a child you don’t have permission to share.": "Las fotos deben ser apropiadas y aptas para toda la familia. No puedes subir fotos explícitas, sugestivas, violentas, ofensivas o dañinas para los niños de cualquier forma, ni fotos de un niño que no tengas permiso para compartir.", "We may refuse or cancel any order that breaks these rules, close the related account, and, when we believe it’s necessary, report it to law enforcement or child protection authorities.": "Podemos rechazar o cancelar cualquier pedido que incumpla estas reglas, cerrar la cuenta relacionada y, cuando lo consideremos necesario, denunciarlo ante las autoridades policiales o de protección infantil.", "Prices and payment": "Precios y pago", "Prices are shown in US dollars on each book’s page. Shipping costs and any applicable taxes are calculated at checkout. Payment is taken when you place your order. Payments are processed securely by our payment providers, and we don’t store your full card number.": "Los precios se muestran en dólares estadounidenses en la página de cada libro. Los costos de envío y los impuestos aplicables se calculan al momento de pagar. El cobro se realiza cuando haces tu pedido. Los pagos son procesados de forma segura por nuestros proveedores de pago, y no almacenamos el número completo de tu tarjeta.", "We may change prices at any time, but changes won’t affect orders already placed. If a product is listed at the wrong price by mistake, we may cancel the order and give you a full refund.": "Podemos cambiar los precios en cualquier momento, pero los cambios no afectarán los pedidos ya realizados. Si por error un producto aparece con un precio incorrecto, podemos cancelar el pedido y darte un reembolso completo.", "How orders are accepted": "Cómo se aceptan los pedidos", "When you place an order, you’ll receive an email confirming that we received it. This email doesn’t yet mean your order has been accepted. Your order is accepted when we send you a separate confirmation that it’s going into production, or when we ship it. We may refuse or cancel an order, for example if a photo doesn’t meet these terms, if there’s a pricing error, or if we suspect fraud. If we cancel an order you already paid for, we’ll give you a full refund.": "Cuando hagas un pedido, recibirás un correo confirmando que lo recibimos. Este correo todavía no significa que tu pedido haya sido aceptado. Tu pedido queda aceptado cuando te enviamos una confirmación aparte de que entra en producción, o cuando lo enviamos. Podemos rechazar o cancelar un pedido, por ejemplo, si una foto no cumple con estos términos, si hay un error de precio o si sospechamos de fraude. Si cancelamos un pedido que ya pagaste, te daremos un reembolso completo.", "You can ask us to change or cancel an order within 24 hours of purchase, before it goes into production. A change is only confirmed once we reply to you. Once printing has started, orders can’t be changed or cancelled because each book is made just for your child.": "Puedes pedirnos que modifiquemos o cancelemos un pedido dentro de las 24 horas posteriores a la compra, antes de que entre en producción. Un cambio solo queda confirmado cuando te respondemos. Una vez iniciada la impresión, los pedidos no se pueden modificar ni cancelar, porque cada libro se hace especialmente para tu hijo.", "A subscription includes 4 personalized books at the subscription price shown on our website. You can choose the 4 books of one collection, or mix and match any 4 books from different collections.": "Una suscripción incluye 4 libros personalizados al precio de suscripción que se muestra en nuestro sitio web. Puedes elegir los 4 libros de una colección, o combinar los 4 libros que quieras de distintas colecciones.", "You choose how you receive them: <b>all 4 at once</b>, paid in full at checkout, or <b>one book per month</b>, charged each month as each book is made, for 4 months. By choosing monthly delivery, you authorize us to charge your payment method for each of the 4 books. Your price stays the same for all 4 books, and your subscription ends after the fourth book.": "Tú eliges cómo recibirlos: <b>los 4 a la vez</b>, pagados en su totalidad al momento de pagar, o <b>un libro por mes</b>, con un cargo mensual a medida que se hace cada libro, durante 4 meses. Al elegir la entrega mensual, nos autorizas a cobrar a tu método de pago cada uno de los 4 libros. Tu precio se mantiene igual para los 4 libros, y tu suscripción termina después del cuarto libro.", "You can contact us to cancel future deliveries at any time. Books already in production or shipped can’t be cancelled.": "Puedes contactarnos en cualquier momento para cancelar las entregas futuras. Los libros que ya estén en producción o hayan sido enviados no se pueden cancelar.", "Discount codes": "Códigos de descuento", "Discount codes and promotions are subject to their stated conditions, can’t be exchanged for cash, and may be changed or ended at any time. Unless stated otherwise, only one code can be used per order.": "Los códigos de descuento y las promociones están sujetos a las condiciones indicadas, no se pueden canjear por dinero en efectivo y pueden modificarse o finalizar en cualquier momento. Salvo que se indique lo contrario, solo se puede usar un código por pedido.", "Shipping and delivery": "Envíos y entregas", "Delivery times are explained on our <a href=\"shipping.php\">Shipping &amp; Delivery</a> page and are estimates, not guarantees. Please make sure your shipping address is correct. We aren’t responsible for orders that can’t be delivered because of an incorrect or incomplete address. Once your order is handed to the carrier, the risk of loss passes to you, but we’re always happy to help if a package is lost or damaged.": "Los tiempos de entrega se explican en nuestra página de <a href=\"shipping.php\">Envíos y entregas</a> y son estimaciones, no garantías. Asegúrate de que tu dirección de envío sea correcta. No somos responsables de los pedidos que no puedan entregarse por una dirección incorrecta o incompleta. Una vez que tu pedido se entrega a la transportadora, el riesgo de pérdida pasa a ti, pero siempre estaremos encantados de ayudarte si un paquete se pierde o llega dañado.", "Returns and replacements": "Devoluciones y reemplazos", "Because each book is personalized and printed on demand, we don’t accept returns. If your book arrives damaged, defective or with a printing error, contact us within 7 days of delivery with your order number and photos, and we’ll send a replacement as described in our <a href=\"returns.php\">Returns Policy</a>. This doesn’t limit any rights you have under consumer protection laws.": "Como cada libro es personalizado e impreso bajo demanda, no aceptamos devoluciones. Si tu libro llega dañado, defectuoso o con un error de impresión, contáctanos dentro de los 7 días posteriores a la entrega con tu número de pedido y fotos, y te enviaremos un reemplazo según se describe en nuestra <a href=\"returns.php\">Política de devoluciones</a>. Esto no limita ningún derecho que tengas conforme a las leyes de protección al consumidor.", "Our stories and illustrations": "Nuestras historias e ilustraciones", "All stories, illustrations, characters, designs, logos and content on our website and in our books belong to Ilumini Books or our licensors and are protected by copyright and other laws. Your personalized book is for your personal, non-commercial use. You may not copy, reproduce, sell or share our content or books for commercial purposes, or use them to train or build AI tools, without our written permission.": "Todas las historias, ilustraciones, personajes, diseños, logotipos y contenidos de nuestro sitio web y de nuestros libros pertenecen a Ilumini Books o a nuestros licenciantes y están protegidos por derechos de autor y otras leyes. Tu libro personalizado es para tu uso personal y no comercial. No puedes copiar, reproducir, vender ni compartir nuestro contenido o libros con fines comerciales, ni usarlos para entrenar o desarrollar herramientas de IA, sin nuestro permiso por escrito.", "Using our website": "Uso de nuestro sitio web", "Please use our website respectfully and lawfully. You may not upload content you don’t have the right to share, use bots or automated tools to copy our website, try to get around our security, or interfere with how our website works. We may suspend or close access for anyone who breaks these terms.": "Usa nuestro sitio web de forma respetuosa y legal. No puedes subir contenido que no tengas derecho a compartir, usar bots o herramientas automatizadas para copiar nuestro sitio web, intentar eludir nuestra seguridad ni interferir con el funcionamiento de nuestro sitio web. Podemos suspender o cerrar el acceso a cualquier persona que incumpla estos términos.", "Ideas and feedback": "Ideas y comentarios", "We love hearing from you. If you send us ideas or suggestions, we may use them to improve Ilumini Books without any obligation to you.": "Nos encanta saber de ti. Si nos envías ideas o sugerencias, podemos usarlas para mejorar Ilumini Books sin ninguna obligación hacia ti.", "Other services we use": "Otros servicios que usamos", "Our website works with trusted third-party services, such as our online store and checkout platform, payment processors and shipping carriers. Your use of those services may also be subject to their own terms and privacy policies.": "Nuestro sitio web funciona con servicios de terceros de confianza, como nuestra tienda en línea y plataforma de pago, procesadores de pago y empresas de envío. El uso que hagas de esos servicios también puede estar sujeto a sus propios términos y políticas de privacidad.", "Emails and electronic communications": "Correos y comunicaciones electrónicas", "By placing an order, you agree that we can send you order updates and other important messages electronically, and that electronic records count as written ones. We’ll only send newsletters and offers if you sign up, and you can unsubscribe at any time.": "Al hacer un pedido, aceptas que podamos enviarte actualizaciones del pedido y otros mensajes importantes por medios electrónicos, y que los registros electrónicos tienen la misma validez que los escritos. Solo te enviaremos boletines y ofertas si te suscribes, y puedes darte de baja en cualquier momento.", "Disclaimer": "Exención de responsabilidad", "We work hard to make every book perfect, but to the extent allowed by law, our website and services are provided “as is” and “as available”, without warranties of any kind beyond those stated in these terms and our policies.": "Nos esforzamos para que cada libro sea perfecto, pero en la medida permitida por la ley, nuestro sitio web y servicios se ofrecen “tal cual” y “según disponibilidad”, sin garantías de ningún tipo más allá de las indicadas en estos términos y en nuestras políticas.", "Limitation of liability": "Limitación de responsabilidad", "To the extent allowed by law, Ilumini Books is not responsible for indirect, incidental or unexpected losses, and our total responsibility for any order is limited to the amount you paid for that order. Nothing in these terms limits rights you have under consumer protection laws.": "En la medida permitida por la ley, Ilumini Books no es responsable de pérdidas indirectas, incidentales o imprevistas, y nuestra responsabilidad total por cualquier pedido se limita al monto que pagaste por ese pedido. Nada de lo dispuesto en estos términos limita los derechos que tengas conforme a las leyes de protección al consumidor.", "Your responsibility": "Tu responsabilidad", "To the extent allowed by law, you agree to cover any claims, losses or costs (including reasonable legal fees) that arise because you uploaded a photo or content you didn’t have the right to share, or because you broke these terms or the law.": "En la medida permitida por la ley, aceptas cubrir cualquier reclamo, pérdida o costo (incluidos honorarios legales razonables) que surja porque subiste una foto o contenido que no tenías derecho a compartir, o porque incumpliste estos términos o la ley.", "Events beyond our control": "Hechos fuera de nuestro control", "We aren’t responsible for delays or problems caused by events beyond our reasonable control, such as natural disasters, carrier delays, printing or supplier issues, or outages of the technology services we rely on. We’ll keep you updated and do our best to fix things quickly.": "No somos responsables de retrasos o problemas causados por hechos fuera de nuestro control razonable, como desastres naturales, retrasos de la transportadora, problemas de impresión o de proveedores, o interrupciones de los servicios tecnológicos de los que dependemos. Te mantendremos informado y haremos todo lo posible para solucionarlo rápidamente.", "Changes to these terms": "Cambios a estos términos", "We may update these terms from time to time. If we make important changes, we’ll let you know on our website or by email. The version on our website when you place your order is the one that applies to it.": "Es posible que actualicemos estos términos de vez en cuando. Si hacemos cambios importantes, te avisaremos en nuestro sitio web o por correo electrónico. La versión publicada en nuestro sitio web al momento de hacer tu pedido es la que se aplica a ese pedido.", "Disputes and arbitration": "Disputas y arbitraje", "<b>Talk to us first.</b> If you have a problem, please email us at <a href=\"mailto:hello@iluminibooks.com\">hello@iluminibooks.com</a> with your name, order number and a description of the issue. Most concerns can be solved quickly and kindly. If we can’t resolve it within 60 days, either of us may start the process below.": "<b>Habla primero con nosotros.</b> Si tienes un problema, escríbenos a <a href=\"mailto:hello@iluminibooks.com\">hello@iluminibooks.com</a> con tu nombre, número de pedido y una descripción del problema. La mayoría de las inquietudes se pueden resolver de forma rápida y amable. Si no logramos resolverlo dentro de 60 días, cualquiera de las partes puede iniciar el proceso que se describe a continuación.", "<b>Binding arbitration.</b> Any dispute between you and Ilumini Books LLC relating to our website, products or these terms will be resolved by binding individual arbitration instead of in court, except that either of us may bring an individual claim in small claims court. Arbitration will be handled by the American Arbitration Association (AAA) under its Consumer Arbitration Rules. It may take place by video, phone or written submissions, or in person in the county where you live. An arbitrator can award the same individual relief a court could.": "<b>Arbitraje vinculante.</b> Cualquier disputa entre tú e Ilumini Books LLC relacionada con nuestro sitio web, nuestros productos o estos términos se resolverá mediante arbitraje individual vinculante en lugar de en un tribunal, salvo que cualquiera de las partes podrá presentar una reclamación individual ante un tribunal de reclamos menores. El arbitraje estará a cargo de la American Arbitration Association (AAA) conforme a sus Reglas de Arbitraje del Consumidor. Podrá realizarse por video, por teléfono o mediante presentaciones por escrito, o en persona en el condado donde vives. Un árbitro puede otorgar la misma reparación individual que podría otorgar un tribunal.", "<b>No class actions.</b> You and Ilumini Books LLC agree to bring claims only on an individual basis, and not as a plaintiff or class member in any class, group or representative action. You and we both give up the right to a jury trial.": "<b>Sin demandas colectivas.</b> Tú e Ilumini Books LLC acuerdan presentar reclamaciones únicamente a título individual, y no como demandante o miembro de un grupo en ninguna demanda colectiva, grupal o representativa. Tanto tú como nosotros renunciamos al derecho a un juicio con jurado.", "<b>30-day opt-out.</b> You can opt out of this arbitration agreement by emailing <a href=\"mailto:hello@iluminibooks.com\">hello@iluminibooks.com</a> within 30 days of first accepting these terms (for example, your first order). Please include your name, the email you used, and a clear statement that you want to opt out of arbitration. Opting out won’t affect your orders or your use of our website.": "<b>Exclusión en un plazo de 30 días.</b> Puedes excluirte de este acuerdo de arbitraje enviando un correo electrónico a <a href=\"mailto:hello@iluminibooks.com\">hello@iluminibooks.com</a> dentro de los 30 días posteriores a la primera vez que aceptes estos términos (por ejemplo, tu primer pedido). Incluye tu nombre, el correo electrónico que usaste y una declaración clara de que deseas excluirte del arbitraje. Excluirte no afectará tus pedidos ni tu uso de nuestro sitio web.", "<b>Governing law and venue.</b> These terms are governed by the laws of the State of Florida, United States, and the Federal Arbitration Act. Any claim that isn’t subject to arbitration will be handled in the state or federal courts located in Florida, unless the law says otherwise. Nothing in this section stops you from contacting a government agency or using rights that can’t be waived by law.": "<b>Ley aplicable y jurisdicción.</b> Estos términos se rigen por las leyes del Estado de Florida, Estados Unidos, y por la Ley Federal de Arbitraje (Federal Arbitration Act). Cualquier reclamación que no esté sujeta a arbitraje se tramitará ante los tribunales estatales o federales ubicados en Florida, salvo que la ley disponga lo contrario. Nada de lo dispuesto en esta sección te impide comunicarte con una agencia gubernamental ni ejercer derechos a los que no se puede renunciar por ley.", "General": "Disposiciones generales", "If any part of these terms can’t be enforced, the rest still applies. If we don’t enforce a part of these terms right away, we can still do so later. You may not transfer these terms to someone else without our permission. These terms, together with the policies linked above, are the full agreement between you and Ilumini Books.": "Si alguna parte de estos términos no puede hacerse cumplir, el resto seguirá siendo aplicable. Si no hacemos cumplir de inmediato alguna parte de estos términos, aún podremos hacerlo más adelante. No puedes transferir estos términos a otra persona sin nuestro permiso. Estos términos, junto con las políticas enlazadas arriba, constituyen el acuerdo completo entre tú e Ilumini Books.", "Contact information": "Información de contacto", "Ilumini Books is owned and operated by Ilumini Books LLC, a Florida limited liability company.<br>Email: <a href=\"mailto:hello@iluminibooks.com\">hello@iluminibooks.com</a>": "Ilumini Books es propiedad de Ilumini Books LLC, una sociedad de responsabilidad limitada de Florida, que también la opera.<br>Correo electrónico: <a href=\"mailto:hello@iluminibooks.com\">hello@iluminibooks.com</a>", "Questions about these terms? Email <a href=\"mailto:hello@iluminibooks.com\">hello@iluminibooks.com</a> or <a href=\"contact.php\">contact us</a>.": "¿Tienes preguntas sobre estos términos? Escribe a <a href=\"mailto:hello@iluminibooks.com\">hello@iluminibooks.com</a> o <a href=\"contact.php\">contáctanos</a>.", "<a href=\"terms.php\" aria-current=\"page\">Terms &amp; Conditions</a>": "<a href=\"terms.php\" aria-current=\"page\">Términos y condiciones</a>", "Terms & Conditions · Ilumini Books": "Términos y condiciones · Ilumini Books", "Thank you! You're on the list.": "¡Gracias! Ya estás en la lista.", "Thank you! We'll get back to you within 24–48 hours.": "¡Gracias! Te responderemos en un plazo de 24 a 48 horas.", "Choose a collection first": "Primero elige una colección", "Subscribe to Magical Adventures": "Suscríbete a Aventuras Mágicas", "Pick 4 more, from any collection.": "Elige 4 más, de cualquier colección.", "✓ Added": "✓ Agregado", "1 of 4 books": "1 de 4 libros", "Pick 3 more, from any collection.": "Elige 3 más, de cualquier colección.", "2 of 4 books": "2 de 4 libros", "Pick 2 more, from any collection.": "Elige 2 más, de cualquier colección.", "3 of 4 books": "3 de 4 libros", "Pick 1 more, from any collection.": "Elige 1 más, de cualquier colección.", "4 of 4 books": "4 de 4 libros", "All set! $26.99 each · you save $40.": "¡Listo! $26.99 cada uno · ahorras $40.", "You have 4 books. Remove one to swap.": "Ya tienes 4 libros. Quita uno para cambiarlo.", "Personalize Sophie &amp; The Enchanted Forest · Ilumini Books": "Personalizar Sophie &amp; The Enchanted Forest · Ilumini Books", "Breadcrumb": "Ruta de navegación", "Made for": "Hecho para", "your little hero": "tu pequeño héroe", "Beautiful hardcover, printed in the USA": "Hermosa tapa dura, impreso en EE. UU.", "Printed in 8–10 business days": "Impreso en 8 a 10 días hábiles", "Damaged or misprinted? We replace it": "¿Llegó dañado o mal impreso? Lo reemplazamos", "Available in English or Spanish": "Disponible en inglés o español", "Book details": "Detalles del libro", "Ages 2–8": "Edades 2–8", "30 full-color pages": "30 páginas a todo color", "8″ × 8″ hardcover": "Tapa dura de 8″ × 8″", "(16″ × 8″ open)": "(16″ × 8″ abierto)", "Book language": "Idioma del libro", "Your child’s name": "El nombre de tu hijo o hija", "e.g. Sophia": "p. ej., Sophia", "Your child's name": "El nombre de tu hijo o hija", "Exactly as you’d like it printed in the book. Up to 14 letters.": "Exactamente como quieres que aparezca impreso en el libro. Hasta 14 letras.", "Upload a photo": "Sube una foto", "Example photo": "Foto de ejemplo", "Example character": "Personaje de ejemplo", "<b>One clear photo</b> becomes their storybook character.": "<b>Una foto clara</b> se convierte en su personaje del cuento.", "Choose a photo": "Elige una foto", "or drag it here · JPG or PNG": "o arrástrala aquí · JPG o PNG", "Your uploaded photo": "Tu foto subida", "Change photo": "Cambiar foto", "Clear, front-facing face": "Rostro claro y de frente", "Good, natural light": "Buena luz natural", "Only your child in the photo": "Solo tu hijo o hija en la foto", "I’m this child’s parent or legal guardian, or I have their permission. The photo is deleted once the character is created. <a href=\"privacy.php\">Privacy Policy</a>": "Soy el padre, la madre o el tutor legal de este niño o niña, o tengo su permiso. La foto se elimina en cuanto se crea el personaje. <a href=\"privacy.php\">Política de privacidad</a>", "✨ Create My Character": "✨ Crear mi personaje", "Creating the character…": "Creando el personaje…", "Your child's illustrated character": "El personaje ilustrado de tu hijo o hija", "Meet your hero!": "¡Conoce a tu héroe!", "This is the character that will appear in the book.": "Este es el personaje que aparecerá en el libro.", "Try again": "Intentar de nuevo", "Add a dedication <span class=\"opt\">(optional)</span>": "Agrega una dedicatoria <span class=\"opt\">(opcional)</span>", "Add to Cart · $36.99": "Agregar al carrito · $36.99", "Add your child’s name to begin.": "Agrega el nombre de tu hijo para comenzar.", "Peek Inside": "Mira por dentro", "Sample pages. Your child’s name and character appear on every page.": "Páginas de muestra. El nombre y el personaje de tu hijo o hija aparecen en cada página.", "Previous page": "Página anterior", "Next page": "Página siguiente", "Show page 1": "Mostrar página 1", "Show page 2": "Mostrar página 2", "Show page 3": "Mostrar página 3", "Show page 4": "Mostrar página 4", "What Families Say": "Lo que dicen las familias", "Best birthday gift": "El mejor regalo de cumpleaños", "We gave it for his 6th birthday and it was the gift he loved most. The quality is beautiful.": "Se lo dimos en su cumpleaños número 6 y fue el regalo que más le gustó. La calidad es hermosa.", "Worth every penny": "Vale cada centavo", "The illustrations are stunning and the character really looks like her. She carries the book everywhere.": "Las ilustraciones son preciosas y el personaje de verdad se parece a ella. Lleva el libro a todas partes.", "Pure magic at bedtime": "Pura magia a la hora de dormir", "My son gasps every time he sees himself on the pages. We read it every single night now.": "Mi hijo se emociona cada vez que se ve en las páginas. Ahora lo leemos todas las noches.", "Example reviews shown for preview.": "Reseñas de ejemplo para la vista previa.", "Personalize Sophie & The Enchanted Forest · Ilumini Books": "Personalizar Sophie & The Enchanted Forest · Ilumini Books", "Personalize Elliot and His Baby Brother · Ilumini Books": "Personalizar Elliot and His Baby Brother · Ilumini Books", "your little heroes": "tus pequeños héroes", "This story stars two children": "Esta historia tiene a dos niños como protagonistas", "Add each child’s name and photo, and we’ll create a character for both of them.": "Agrega el nombre y la foto de cada niño, y crearemos un personaje para cada uno.", "I’m these children’s parent or legal guardian, or I have their permission. Photos are deleted once the characters are created. <a href=\"privacy.php\">Privacy Policy</a>": "Soy el padre, la madre o el tutor legal de estos niños, o tengo su permiso. Las fotos se eliminan en cuanto se crean los personajes. <a href=\"privacy.php\">Política de privacidad</a>", "First child": "Primer niño", "e.g. Elliot": "p. ej., Elliot", "First child’s name": "Nombre del primer niño", "Upload their photo": "Sube su foto", "Uploaded photo": "Foto subida", "✨ Create Character": "✨ Crear personaje", "Illustrated character": "Personaje ilustrado", "Second child": "Segundo niño", "e.g. Noah": "p. ej., Noah", "Second child’s name": "Nombre del segundo niño", "Please confirm you have permission to use the photos.": "Confirma que tienes permiso para usar las fotos.", "Perfect for new siblings": "Perfecto para nuevos hermanos", "We got this when the baby arrived. Our oldest felt so special seeing both of them in the book.": "Lo compramos cuando llegó el bebé. Nuestra hija mayor se sintió muy especial al verse con su hermanito en el libro.", "Beautiful keepsake": "Un recuerdo hermoso", "The characters look just like my girls. The quality is amazing and it shipped quickly.": "Los personajes se ven igualitos a mis niñas. La calidad es increíble y llegó rápido.", "Made me cry (happy tears)": "Me hizo llorar (de felicidad)", "Seeing my two kids together on every page is priceless. A keepsake we will always treasure.": "Ver a mis dos hijos juntos en cada página no tiene precio. Un recuerdo que siempre vamos a atesorar.", "Personalize The Love We Share · Ilumini Books": "Personalizar El Amor que Compartimos · Ilumini Books", "The Love We Share Subscription": "Suscripción El Amor que Compartimos", "4-Book Subscription": "Suscripción de 4 libros", "One character for all 4 books. One book delivered each month.": "Un personaje para los 4 libros. Recibes un libro cada mes.", "$26.99<small>per month, for 4 months</small>": "$26.99<small>al mes, durante 4 meses</small>", "Add Subscription to Cart": "Agregar suscripción al carrito", "Brought them closer": "Los unió más", "My boys read it together and now call each other best friends. Such a sweet story.": "Mis niños lo leen juntos y ahora se dicen mejores amigos. Una historia muy dulce.", "Personalize Heroes of Faith · Ilumini Books": "Personalizar Héroes de la Fe · Ilumini Books", "Heroes of Faith Subscription": "Suscripción Héroes de la Fe", "One character for all 4 books. All 4 books shipped together.": "Un personaje para los 4 libros. Los 4 libros se envían juntos.", "$107.96<small>$26.99 each · you save $40</small>": "$107.96<small>$26.99 cada uno · ahorras $40</small>", "Lovely message": "Un mensaje precioso", "Wonderful lessons about courage and kindness, told in a way young children understand.": "Lecciones maravillosas sobre la valentía y la bondad, contadas de una forma que los niños pequeños entienden.", "A treasure for our family": "Un tesoro para nuestra familia", "A beautiful way to share Bible stories. My kids love seeing themselves next to the heroes of faith.": "Una forma hermosa de compartir historias de la Biblia. A mis hijos les encanta verse junto a los héroes de la fe.", "Perfect gift from grandma": "El regalo perfecto de la abuela", "I gave this to my grandson and he was amazed. It is now his favorite book.": "Se lo regalé a mi nieto y quedó maravillado. Ahora es su libro favorito.", "Personalize Mix &amp; Match · Ilumini Books": "Personalizar Combina a tu gusto · Ilumini Books", "Mix &amp; Match Subscription": "Suscripción Combina a tu gusto", "Meaningful and beautiful": "Significativo y hermoso", "The story is gentle and full of values. Our daughter asks questions about it every night.": "La historia es tierna y llena de valores. Nuestra hija hace preguntas sobre ella todas las noches.", "Personalize Mix & Match · Ilumini Books": "Personalizar Combina a tu gusto · Ilumini Books", "Personalize Max and The Secret of The Stars · Ilumini Books": "Personalizar Max and The Secret of The Stars · Ilumini Books", "Upload a photo of your child.": "Sube una foto de tu hijo.", "Please confirm you have permission to use the photo.": "Confirma que tienes permiso para usar la foto.", "Create their character to continue.": "Crea su personaje para continuar.", "Creating Sophia’s character… Almost ready…": "Creando el personaje de Sophia… Ya casi está listo…", "Meet Sophia!": "¡Conoce a Sophia!", "You can review everything in your cart.": "Puedes revisar todo en tu carrito.", "Cart, 1 item": "Carrito, 1 artículo", "Buy one, get one <b>15% off</b> with code <b>READ15</b>": "Compra uno y llévate otro con <b>15% de descuento</b> con el código <b>READ15</b>", "Personalized hardcover · English": "Tapa dura personalizada · Inglés", "✨ Starring Sophia": "✨ Protagonizado por Sophia", "Remove": "Quitar", "That code isn’t valid.": "Ese código no es válido.", "Add one more book to get it <b>15% off</b> with READ15.": "Agrega un libro más y obtén <b>15% de descuento</b> con READ15.", "✓ Code READ15 applied": "✓ Código READ15 aplicado", "Cart, 10 items": "Carrito, 10 artículos", "🎉 <b>READ15</b> applied: you saved $5.55!": "🎉 <b>READ15</b> aplicado: ¡ahorraste $5.55!", "Personalized hardcover": "Tapa dura personalizada", "Name &amp; photo: next step": "Nombre y foto: siguiente paso", "One book a month for 4 months": "Un libro al mes durante 4 meses", "✨ Starring Ana · You save $40": "✨ Protagonizado por Ana · Ahorras $40", "$26.99<small>per month</small>": "$26.99<small>al mes</small>", "All 4 books shipped together": "Los 4 libros se envían juntos", "You save $40": "Ahorras $40", "Then $26.99/month for the next 3 months of your subscription.": "Después, $26.99 al mes durante los próximos 3 meses de tu suscripción.", "Next: secure checkout with Shopify.": "Siguiente: pago seguro con Shopify.", "Please enter a valid email.": "Ingresa un email válido.", "Enter your email and we’ll send you a 6-digit code. No password needed.": "Ingresa tu email y te enviaremos un código de 6 dígitos. No necesitas contraseña.", "Send Me a Code": "Envíame un código", "Sign in with a password instead": "Iniciar sesión con contraseña", "Please enter your password.": "Ingresa tu contraseña.", "Check your inbox! If an account exists for a@b.co, we’ve sent a link to reset your password.": "¡Revisa tu bandeja de entrada! Si existe una cuenta para a@b.co, te enviamos un enlace para restablecer tu contraseña.", "Please enter your first name.": "Ingresa tu nombre.", "Please choose a password with at least 8 characters.": "Elige una contraseña de al menos 8 caracteres.", "Verify your email": "Verifica tu email", "Enter it below to finish creating your account.": "Ingrésalo abajo para terminar de crear tu cuenta.", "Please enter all 6 digits.": "Ingresa los 6 dígitos.", "A new code is on its way.": "Te enviamos un nuevo código.", "<a href=\"#\">My Account</a>": "<a href=\"#\">Mi cuenta</a>", "Welcome, Ann!": "¡Bienvenida, Ann!", "No orders yet": "Aún no tienes pedidos", "When you place an order, you’ll see its status and tracking here.": "Cuando hagas un pedido, aquí verás su estado y seguimiento.", "No characters yet": "Aún no tienes personajes", "Characters you create are saved here, ready for their next adventure.": "Los personajes que crees se guardan aquí, listos para su próxima aventura.", "Create a Character": "Crear un personaje", "No active subscriptions": "No tienes suscripciones activas", "Get 4 personalized books for $26.99 each, all at once or one a month.": "Recibe 4 libros personalizados a $26.99 cada uno, todos a la vez o uno al mes.", "Start a Subscription": "Iniciar una suscripción", "<span>Name</span><b>Ann</b>": "<span>Nombre</span><b>Ann</b>", "<span>Email</span><b>a@b.co</b>": "<span>Correo electrónico</span><b>a@b.co</b>", "Email me new stories and special offers": "Envíenme nuevas historias y ofertas especiales por correo", "Need to update an order or delete your child’s character? <a class=\"ac-link\" href=\"contact.php\">Contact us</a> and we’ll help right away.": "¿Necesitas actualizar un pedido o eliminar el personaje de tu hijo o hija? <a class=\"ac-link\" href=\"contact.php\">Contáctanos</a> y te ayudaremos de inmediato.", "Collections": "Colecciones", "<a href=\"our-books.php#magical\">Magical Adventures</a><a href=\"our-books.php#faith\">Heroes of Faith</a><a href=\"our-books.php#feelings\">The Feelings Club</a><a href=\"our-books.php#nature\">Nature’s Wonders</a><a href=\"our-books.php#love\">The Love We Share</a>": "<a href=\"our-books.php#magical\">Aventuras Mágicas</a><a href=\"our-books.php#faith\">Héroes de la Fe</a><a href=\"our-books.php#feelings\">El Club de las Emociones</a><a href=\"our-books.php#nature\">Maravillas de la Naturaleza</a><a href=\"our-books.php#love\">El Amor que Compartimos</a>", "Popular books": "Libros populares", "<b>Salo Meets Joseph</b><small>Heroes of Faith · A story of faith, forgiveness, and resilience</small>": "<b>Salo Meets Joseph</b><small>Héroes de la Fe · Una historia de fe, perdón y resiliencia</small>", "<b>Max's Emotion Doors</b><small>The Feelings Club · Every feeling opens a new door</small>": "<b>Max's Emotion Doors</b><small>El Club de las Emociones · Cada emoción abre una nueva puerta</small>", "<b>Michelle and the Dragon's Secret</b><small>Magical Adventures · How a little spark of kindness changed a kingdom</small>": "<b>Michelle and the Dragon's Secret</b><small>Aventuras Mágicas · Cómo una pequeña chispa de bondad cambió un reino</small>", "<b>Anna's Little Seed Adventure</b><small>Nature’s Wonders · Little seed, big dreams</small>": "<b>Anna's Little Seed Adventure</b><small>Maravillas de la Naturaleza · Semilla pequeña, grandes sueños</small>", "4 books": "4 libros", "<b>Adam Meets Abraham</b><small>Heroes of Faith · Discovering the one who made it all</small>": "<b>Adam Meets Abraham</b><small>Héroes de la Fe · Descubriendo a quien lo creó todo</small>", "<b>Michael Meets Moses</b><small>Heroes of Faith · The beginning of an extraordinary journey</small>": "<b>Michael Meets Moses</b><small>Héroes de la Fe · El comienzo de un viaje extraordinario</small>", "<b>Nathan Meets David</b><small>Heroes of Faith · A story of courage and believing in God</small>": "<b>Nathan Meets David</b><small>Héroes de la Fe · Una historia de valentía y de creer en Dios</small>", "No books found for “zzz”.<br><a href=\"our-books.php\">See all our books</a>": "No encontramos libros para “zzz”.<br><a href=\"our-books.php\">Ver todos nuestros libros</a>", "He feels like a real hero": "Se siente un verdadero héroe", "Seeing his own face in the adventure made him so proud. He asks for the next one already!": "Ver su propia cara en la aventura lo hizo sentir muy orgulloso. ¡Ya está pidiendo el siguiente!", "Helped with big emotions": "Nos ayudó con las grandes emociones", "This book gave us the words to talk about feelings. My daughter now names her emotions.": "Este libro nos dio las palabras para hablar de sentimientos. Ahora mi hija sabe nombrar sus emociones.", "Our therapist loved it": "A nuestra terapeuta le encantó", "Seeing himself work through tough moments really helped my son. Highly recommend.": "Verse a sí mismo superando momentos difíciles de verdad ayudó a mi hijo. Lo recomiendo muchísimo.", "So relatable": "Nos sentimos identificados", "The story felt like it was written about our child. Sweet, calm and full of heart.": "La historia parecía escrita sobre nuestro hijo. Dulce, tranquila y llena de corazón.", "A calm-down favorite": "Nuestro favorito para calmarnos", "We read it when tantrums start, and it really helps. The illustrations are gorgeous.": "Lo leemos cuando empiezan los berrinches y de verdad ayuda. Las ilustraciones son hermosas.", "Sparks so much curiosity": "Despierta muchísima curiosidad", "After reading it we went outside to look for bees and flowers. She loves being the explorer.": "Después de leerlo salimos a buscar abejas y flores. Le encanta ser la exploradora.", "Gorgeous illustrations": "Ilustraciones preciosas", "Every page is like a painting. My son loves finding himself in the garden scenes.": "Cada página es como una pintura. A mi hijo le encanta encontrarse en las escenas del jardín.", "Sweet and gentle": "Dulce y tierno", "A calm, beautiful story that we love reading before bed. The quality is excellent.": "Una historia tranquila y hermosa que nos encanta leer antes de dormir. La calidad es excelente.", "Our new favorite": "Nuestro nuevo favorito", "Personalized, beautiful and with a lovely message about nature. We will buy more.": "Personalizado, hermoso y con un mensaje precioso sobre la naturaleza. Vamos a comprar más.", "Add the first child’s name, photo and character.": "Agrega el nombre, la foto y el personaje del primer niño.", "Add the second child’s name, photo and character.": "Agrega el nombre, la foto y el personaje del segundo niño.", "Please enter a code.": "Ingresa un código.", "READ15 applied: buy one book, get one 15% off.": "READ15 aplicado: compra un libro y obtén otro con 15% de descuento.", "Hide": "Ocultar", "Your Mix & Match Subscription": "Tu suscripción Combina a tu gusto", "Mix & Match": "Combina a tu gusto", "Personalized hardcover book": "Libro personalizado de tapa dura", "Name & photo: next step": "Nombre y foto: siguiente paso", "per month": "al mes", "Home": "Inicio", "Our Story": "Nuestra historia", "FAQs": "Preguntas frecuentes", "<span class=\"ob-subname\">Subscribe to Magical Adventures</span><span class=\"ob-subdeal\">4 books · <b>$26.99</b> each</span>": "<span class=\"ob-subname\">Suscríbete a Aventuras Mágicas</span><span class=\"ob-subdeal\">4 libros · <b>$26.99</b> c/u</span>", "<span class=\"ob-subname\">Subscribe to Heroes of Faith</span><span class=\"ob-subdeal\">4 books · <b>$26.99</b> each</span>": "<span class=\"ob-subname\">Suscríbete a Héroes de la Fe</span><span class=\"ob-subdeal\">4 libros · <b>$26.99</b> c/u</span>", "<span class=\"ob-subname\">Subscribe to The Feelings Club</span><span class=\"ob-subdeal\">4 books · <b>$26.99</b> each</span>": "<span class=\"ob-subname\">Suscríbete a El Club de las Emociones</span><span class=\"ob-subdeal\">4 libros · <b>$26.99</b> c/u</span>", "<span class=\"ob-subname\">Subscribe to Nature's Wonders</span><span class=\"ob-subdeal\">4 books · <b>$26.99</b> each</span>": "<span class=\"ob-subname\">Suscríbete a Maravillas de la Naturaleza</span><span class=\"ob-subdeal\">4 libros · <b>$26.99</b> c/u</span>", "<span class=\"ob-subname\">Subscribe to The Love We Share</span><span class=\"ob-subdeal\">4 books · <b>$26.99</b> each</span>": "<span class=\"ob-subname\">Suscríbete a El Amor que Compartimos</span><span class=\"ob-subdeal\">4 libros · <b>$26.99</b> c/u</span>", "Get 4 personalized stories for just <b>$26.99 each</b> instead of $36.99, or <b>$21.99</b> in softcover. Choose a full collection or mix &amp; match books from different collections, then get them all at once or one a month.": "Recibe 4 historias personalizadas por solo <b>$26.99 cada una</b> en lugar de $36.99, o <b>$21.99</b> en tapa blanda. Elige una colección completa o combina a tu gusto libros de distintas colecciones, y recíbelos todos a la vez o uno al mes.", "Each Ilumini book is 8″ × 8″ (16″ × 8″ when open) with 30 full-color pages, and comes in hardcover or softcover.": "Cada libro de Ilumini mide 8″ × 8″ (16″ × 8″ abierto), tiene 30 páginas a todo color y viene en tapa dura o tapa blanda.", "Each personalized book is $36.99 in hardcover or $31.99 in softcover. With a 4-book subscription, books are $26.99 each in hardcover or $21.99 each in softcover. Shipping and applicable taxes are calculated at checkout.": "Cada libro personalizado cuesta $36.99 en tapa dura o $31.99 en tapa blanda. Con la suscripción de 4 libros, cada libro cuesta $26.99 en tapa dura o $21.99 en tapa blanda. El envío y los impuestos aplicables se calculan al pagar.", "Get 4 personalized books for $26.99 each in hardcover (instead of $36.99) or $21.99 each in softcover (instead of $31.99). Choose a full collection or mix and match any 4 books, and receive them all at once or one a month. Your subscription ends after the fourth book.": "Recibe 4 libros personalizados a $26.99 cada uno en tapa dura (en lugar de $36.99) o a $21.99 cada uno en tapa blanda (en lugar de $31.99). Elige una colección completa o combina los 4 libros que quieras, y recíbelos todos a la vez o uno al mes. Tu suscripción termina después del cuarto libro.", "Cover": "Tapa", "Hardcover": "Tapa dura", "Softcover": "Tapa blanda", "Hardcover or softcover, printed in the USA": "Tapa dura o blanda, impreso en EE. UU.", "Softcover $31.99": "Tapa blanda $31.99", "<small>Hardcover</small> $36.99": "<small>Tapa dura</small> $36.99", "Choose your cover": "Elige tu tapa", "Hardcover<small>$26.99 each</small>": "Tapa dura<small>$26.99 c/u</small>", "Softcover<small>$21.99 each</small>": "Tapa blanda<small>$21.99 c/u</small>", "Add a dedication or gift message <span class=\"opt\">(optional)</span>": "Agrega una dedicatoria o mensaje de regalo <span class=\"opt\">(opcional)</span>", "Absolutely! Our personalized books make thoughtful gifts for birthdays, holidays, and special occasions. Add your gift message as the dedication, and it will be printed inside the book. Prices are never included in the package.": "¡Por supuesto! Nuestros libros personalizados son regalos especiales para cumpleaños, fiestas y ocasiones especiales. Escribe tu mensaje de regalo como dedicatoria y lo imprimiremos dentro del libro. Los precios nunca se incluyen en el paquete.", "Photo of a smiling girl with long wavy brown hair": "Foto de una niña sonriente con cabello largo, castaño y ondulado", "The same girl as an illustrated storybook character": "La misma niña como personaje ilustrado de cuento", "English or Spanish": "Inglés o Español", "How do I make a personalized children’s book with my child’s photo?": "¿Cómo hago un libro infantil personalizado con la foto de mi hijo?", "What kind of photo should I upload?": "¿Qué tipo de foto debo subir?", "One clear, well-lit photo of your child’s face, looking at the camera. A JPG or PNG from your phone works perfectly, and one photo is all we need to create their character.": "Una foto clara y bien iluminada de la carita de tu hijo, mirando a la cámara. Una foto JPG o PNG de tu teléfono funciona perfectamente, y con una sola foto basta para crear su personaje.", "Is a personalized book a good gift for a birthday or from grandparents?": "¿Un libro personalizado es un buen regalo de cumpleaños o de parte de los abuelos?", "Can I make a personalized book for siblings?": "¿Puedo hacer un libro personalizado para hermanos?", "Yes! Our The Love We Share collection stars two children, perfect for two brothers, two sisters, or a brother and sister. Just add each child’s name and photo, and we’ll create a character for both of them.": "¡Sí! Nuestra colección El Amor que Compartimos tiene a dos niños como protagonistas, ideal para dos hermanos, dos hermanas o un hermano y una hermana. Solo agrega el nombre y la foto de cada niño, y crearemos un personaje para ambos.", "Do you have personalized children’s books in Spanish?": "¿Tienen libros infantiles personalizados en español?", "Get 4 personalized books and save $40. Choose a full collection or mix and match any 4 books, in hardcover or softcover, and receive them all at once or one a month. Your subscription ends after the fourth book.": "Recibe 4 libros personalizados y ahorra $40. Elige una colección completa o combina los 4 libros que quieras, en tapa dura o tapa blanda, y recíbelos todos a la vez o uno al mes. Tu suscripción termina después del cuarto libro.", "Yes. Your child’s photo is used only to create their illustrated character, which we use to design their personalized books. We do not store the original photo: it is deleted once the character is created. If you have an account, you can save the character for future orders. Learn more in our <a href=\"privacy.php\">Privacy Policy</a>.": "Sí. La foto de tu hijo se usa únicamente para crear su personaje ilustrado, con el que diseñamos sus libros personalizados. No guardamos la foto original: se elimina una vez creado el personaje. Si tienes una cuenta, puedes guardar el personaje para pedidos futuros. Conoce más en nuestra <a href=\"privacy.php\">Política de privacidad</a>.", "How long does shipping take?": "¿Cuánto tarda el envío?", "Each Ilumini book is made especially for you and printed in the USA. Printing takes approximately 8–10 business days, and delivery within the US takes about 3–5 business days. We also ship worldwide, and international delivery times are shown at checkout.": "Cada libro de Ilumini se hace especialmente para ti y se imprime en EE. UU. La impresión toma aproximadamente de 8 a 10 días hábiles, y la entrega dentro de EE. UU. tarda unos 3 a 5 días hábiles. También hacemos envíos a todo el mundo, y los tiempos de entrega internacional se muestran al pagar.", "What if my book arrives damaged?": "¿Qué pasa si mi libro llega dañado?", "If your book arrives damaged, has a printing defect, or doesn’t match the personalization you entered, we’ll send you a free replacement. See our <a href=\"returns.php\">Returns Policy</a>.": "Si tu libro llega dañado, tiene un defecto de impresión o no coincide con la personalización que ingresaste, te enviaremos un reemplazo gratis. Consulta nuestra <a href=\"returns.php\">Política de devoluciones</a>.", "My Characters": "Mis personajes", "Create a character for each child once, then use it in every book, with no new photo needed.": "Crea un personaje para cada niño una sola vez y úsalo en todos los libros, sin volver a subir una foto.", "Sign in to create a new character": "Inicia sesión para crear un nuevo personaje", "Save a character for each child in your family and make new books for them anytime, without uploading a photo again.": "Guarda un personaje para cada niño de tu familia y hazles nuevos libros cuando quieras, sin volver a subir una foto.", "No account? You can still order any book as a guest from <a href=\"our-books.php\">Our Books</a>.": "¿No tienes cuenta? Puedes pedir cualquier libro como invitado desde <a href=\"our-books.php\">Nuestros libros</a>.", "Create a book": "Crear un libro", "Edit": "Editar", "Delete": "Borrar", "Boy": "Niño", "Girl": "Niña", "New character": "Nuevo personaje", "<span aria-hidden=\"true\">+</span>New character": "<span aria-hidden=\"true\">+</span>Nuevo personaje", "Edit character": "Editar personaje", "Save changes": "Guardar cambios", "Child’s name": "Nombre del niño", "Boy or girl": "Niño o niña", "Clear, front-facing face · JPG or PNG": "Cara clara y de frente · JPG o PNG", "Add the name, boy or girl, and a photo.": "Agrega el nombre, niño o niña, y una foto.", "Saved to My Characters.": "Guardado en Mis personajes.", "Who are these books for?": "¿Para quién son estos libros?", "One child for all 4": "Un niño para los 4", "A different child for each book": "Un niño distinto para cada libro", "Choose a child for each book": "Elige un niño para cada libro", "Your children": "Tus niños", "+ Add a child": "+ Agregar un niño", "Add a child": "Agrega un niño", "No children yet. Add the first one.": "Todavía no hay niños. Agrega el primero.", "Choose a child…": "Elige un niño…", "Add a child to begin.": "Agrega un niño para comenzar.", "I’m this child’s parent or legal guardian, or I have their permission. The photo is deleted once the character is created.": "Soy el padre, la madre o el tutor legal de este niño o niña, o tengo su permiso. La foto se borra en cuanto se crea el personaje.", "This story stars two brothers": "Esta historia tiene como protagonistas a dos hermanos", "This story stars two sisters": "Esta historia tiene como protagonistas a dos hermanas", "My Characters · Ilumini Books": "Mis personajes · Ilumini Books", "Done": "Listo", "Create Character": "Crear personaje", "Add the child’s name.": "Agrega el nombre del niño.", "Choose boy or girl.": "Elige niño o niña.", "Upload a photo of the child.": "Sube una foto del niño.", "Ready! Create the character.": "¡Listo! Crea el personaje.", "Use a saved character": "Usa un personaje guardado", "+ New child": "+ Nuevo niño", "Account": "Cuenta", "Save": "Guardar", "Personal details": "Datos personales", "Saved addresses": "Direcciones guardadas", "Privacy &amp; data": "Privacidad y datos", "No saved addresses yet. Your shipping address is saved securely when you check out.": "Todavía no tienes direcciones guardadas. Tu dirección de envío se guarda de forma segura al pagar.", "Your child’s photo is deleted once the character is created. You can delete characters anytime from the Characters tab.": "La foto de tu hijo se borra en cuanto se crea el personaje. Puedes borrar personajes cuando quieras desde la pestaña Personajes.", "Download my data": "Descargar mis datos", "Delete my account": "Borrar mi cuenta", "Choose a saved character on any book page to skip the photo upload. Perfect for families with several little readers.": "Elige un personaje guardado en la página de cualquier libro y no tendrás que volver a subir la foto. Ideal para familias con varios pequeños lectores.", "Characters you create are saved here, so you can make more books for each child without uploading a new photo.": "Los personajes que crees se guardan aquí para que puedas hacer más libros para cada niño sin volver a subir una foto.", "When you place an order, you’ll see its status and tracking here, and you can buy any book again in one tap.": "Cuando hagas un pedido, aquí verás su estado y el rastreo, y podrás volver a comprar cualquier libro con un toque.", "Get 4 personalized books for $26.99 each, all at once or one a month. Your upcoming books and delivery dates will show here.": "Recibe 4 libros personalizados a $26.99 cada uno, todos a la vez o uno al mes. Aquí verás tus próximos libros y fechas de entrega.", "So the story uses the right words for your child (he or she).": "Así el cuento usa las palabras correctas para tu hijo o hija (él o ella).", "Choose boy or girl to continue.": "Elige niño o niña para continuar.", "Choose boy or girl for the first child.": "Elige niño o niña para el primer niño.", "Choose boy or girl for the second child.": "Elige niño o niña para el segundo niño.", "Stories that help little hearts understand big feelings.": "Historias que ayudan a entender las emociones.", "My son loves seeing himself on the pages. We read it every single night now.": "A mi hijo le encanta verse en las páginas. Ahora lo leemos todas las noches.", "Looks just like her": "Es idéntico a ella", "Changes to my account": "Cambios en mi cuenta", "Payment methods": "Métodos de pago", "No saved payment methods yet. Payments are processed securely at checkout, and we never store your card details on our site.": "Todavía no tienes métodos de pago guardados. Los pagos se procesan de forma segura al pagar y nunca guardamos los datos de tu tarjeta en nuestro sitio.", "Delete your account?": "¿Borrar tu cuenta?", "Yes, delete my account": "Sí, borrar mi cuenta", "Keep my account": "Mantener mi cuenta", "This will permanently delete your account, your saved characters and your personal details. Your past orders stay on file for shipping and returns. This can’t be undone.": "Esto borrará para siempre tu cuenta, tus personajes guardados y tus datos personales. Tus pedidos anteriores se guardan para envíos y devoluciones. No se puede deshacer.", "Current password": "Contraseña actual", "New password": "Contraseña nueva", "Change password": "Cambiar contraseña", "Changes saved.": "Cambios guardados.", "At least 8 characters": "Mínimo 8 caracteres", "Save password": "Guardar contraseña", "Your password has been updated.": "Tu contraseña se actualizó.", "Enter your password to change your email.": "Escribe tu contraseña para cambiar tu email.", "Shipping to": "Envío a", "United States": "Estados Unidos", "Europe": "Europa", "Monthly books: shipping is charged with each book.": "Libros mensuales: el envío se cobra con cada libro.", "Taxes calculated at checkout.": "Los impuestos se calculan al pagar.", "Shipping is a flat rate per shipment, added at checkout: $5.99 within the United States and $9.99 to Europe.": "El envío tiene una tarifa fija por envío, que se agrega al pagar: $5.99 dentro de Estados Unidos y $9.99 a Europa.", "Subscriptions are charged per shipment: if you choose all 4 books at once, you pay shipping once. If you choose one book a month, shipping is charged with each monthly book.": "Las suscripciones se cobran por envío: si eliges los 4 libros a la vez, pagas el envío una sola vez. Si eliges un libro al mes, el envío se cobra con cada libro mensual.", "Any applicable taxes are calculated at checkout, so you’ll always see the full price before completing your order.": "Los impuestos aplicables se calculan al pagar, así siempre verás el precio total antes de completar tu pedido."};
  var NAMES = { 'Magical Adventures': 'Aventuras Mágicas', 'Heroes of Faith': 'Héroes de la Fe', 'The Feelings Club': 'El Club de las Emociones', 'Nature’s Wonders': 'Maravillas de la Naturaleza', "Nature's Wonders": 'Maravillas de la Naturaleza', 'The Love We Share': 'El Amor que Compartimos', 'Mix & Match': 'Combina a tu gusto' };
  var MSGS = { 'Looking at the photo…': 'Analizando la foto…', 'Sketching the face…': 'Dibujando la carita…', 'Adding color and sparkle…': 'Agregando color y brillo…', 'Almost ready…': 'Casi listo…' };
  function col(s) { return NAMES[s] || s; }
  var PATTERNS = [
    [/^Meet (.+)!$/, function (m) { return '¡Conoce a ' + m[1] + '!'; }],
    [/^Welcome, (.+)!$/, function (m) { return '¡Te damos la bienvenida, ' + m[1] + '!'; }],
    [/^Hi, (.+)!$/, function (m) { return '¡Hola, ' + m[1] + '!'; }],
    [/^Creating (.+?)’s character… (.+)$/, function (m) { return 'Creando el personaje de ' + (m[1] === 'your hero' || m[1] === 'the' ? 'tu héroe' : m[1]) + '… ' + (MSGS[m[2]] || m[2]); }],
    [/^(\d) of 4 books$/, function (m) { return m[1] + ' de 4 libros'; }],
    [/^Pick (\d) more, from any collection\.$/, function (m) { return 'Elige ' + m[1] + ' más, de cualquier colección.'; }],
    [/^(\d+) books?$/, function (m) { return m[1] + (m[1] === '1' ? ' libro' : ' libros'); }],
    [/^No books found for “(.*)”\.$/, function (m) { return 'No encontramos libros para “' + m[1] + '”.'; }],
    [/^Subscribe to (.+)$/, function (m) { return 'Suscríbete a ' + col(m[1]); }],
    [/^Personalize (.+) · Ilumini Books$/, function (m) { return 'Personaliza ' + col(m[1]) + ' · Ilumini Books'; }],
    [/^Cover of (.+)$/, function (m) { return 'Portada de ' + m[1]; }],
    [/^Sample page (\d+) of (.+)$/, function (m) { return 'Página de muestra ' + m[1] + ' de ' + m[2]; }],
    [/^Add (.+) to your 4 books$/, function (m) { return 'Agregar ' + m[1] + ' a tus 4 libros'; }],
    [/^Show page (\d+)$/, function (m) { return 'Ver página ' + m[1]; }],
    [/^Digit (\d)$/, function (m) { return 'Dígito ' + m[1]; }],
    [/^Cart, (\d+) items?$/, function (m) { return 'Carrito, ' + m[1] + (m[1] === '1' ? ' artículo' : ' artículos'); }],
    [/^(.+) Subscription$/, function (m) { return NAMES[m[1]] ? 'Suscripción ' + col(m[1]) : null; }],
    [/^(.+)’s character$/, function (m) { return 'Personaje de ' + m[1]; }],
    [/^✨ Starring (.+?)( · You save \$40)?$/, function (m) { return '✨ Protagonista: ' + m[1] + (m[2] ? ' · Ahorras $40' : ''); }],
    [/^Check your inbox! If an account exists for (.+), we’ve sent a link to reset your password\.$/, function (m) { return '¡Revisa tu bandeja de entrada! Si existe una cuenta con ' + m[1] + ', te enviamos un enlace para restablecer tu contraseña.'; }],
    [/^🎉 <b>READ15<\/b> applied: you saved (\$[\d.]+)!$/, function (m) { return '🎉 <b>READ15</b> aplicado: ¡ahorraste ' + m[1] + '!'; }],
    [/^Then (\$[\d.]+)\/month for the next 3 months of your subscription\.$/, function (m) { return 'Después, ' + m[1] + ' al mes durante los próximos 3 meses de tu suscripción.'; }],
    [/^(\$[\d.]+)\/mo$/, function (m) { return m[1] + '/mes'; }],
    [/^(\$[\d.]+) per book instead of (\$[\d.]+) \u00b7 <b>You save \$40<\/b>$/, function (m) { return m[1] + ' por libro en lugar de ' + m[2] + ' \u00b7 <b>Ahorras $40</b>'; }],
    [/^\$([\d.]+) each$/, function (m) { return '$' + m[1] + ' c/u'; }],
    [/^Add to Cart \u00b7 (\$[\d.]+)$/, function (m) { return 'Agregar al carrito \u00b7 ' + m[1]; }],
    [/^(\$[\d.]+)<small>per month, for 4 months<\/small>$/, function (m) { return m[1] + '<small>al mes, durante 4 meses</small>'; }],
    [/^(\$[\d.]+)<small>(\$[\d.]+) each \u00b7 you save \$40<\/small>$/, function (m) { return m[1] + '<small>' + m[2] + ' c/u \u00b7 ahorras $40</small>'; }],
    [/^\((\d+)\)$/, function () { return null; }]
  ];
  function lookup(k) {
    if (Object.prototype.hasOwnProperty.call(DICT, k)) return DICT[k];
    for (var i = 0; i < PATTERNS.length; i++) { var m = k.match(PATTERNS[i][0]); if (m) { var r = PATTERNS[i][1](m); if (r) return r; } }
    if (k.indexOf(' · ') > -1) { 
      var parts = k.split(' · '), any = false;
      var out = parts.map(function (p) { var t = SEG[p] || (Object.prototype.hasOwnProperty.call(DICT, p) ? DICT[p] : null) || (NAMES[p] ? col(p) : null); if (t) { any = true; return t; } return p; });
      if (any) return out.join(' · ');
    }
    return null;
  }
  var SEG = { 'Personalized hardcover': 'Tapa dura personalizada', 'Personalized softcover': 'Tapa blanda personalizada', 'Hardcover': 'Tapa dura', 'Softcover': 'Tapa blanda', 'English': 'Inglés', 'Español': 'Español', 'with dedication': 'con dedicatoria', 'One book a month for 4 months': 'Un libro al mes durante 4 meses', 'All 4 books shipped together': 'Los 4 libros se envían juntos' };
  var lang = 'en';
  try { lang = localStorage.getItem('ilumini-lang') || 'en'; } catch (e) {}
  function apply(root) {
    i18nWalk(root, function (x) {
      var t = lookup(x.key);
      if (t == null || t === x.key) return x.type === 'html' ? false : undefined;
      if (x.type === 'attr') x.el.setAttribute(x.attr, t);
      else if (x.type === 'text') { var v = x.node.nodeValue, lead = v.match(/^\s*/)[0], trail = v.match(/\s*$/)[0]; x.node.nodeValue = lead + t + trail; }
      else x.el.innerHTML = t;
    });
    var tt = lookup(i18nNorm(document.title)); if (tt) document.title = tt;
  }
  
  var acts = document.querySelector('.head-actions');
  if (acts) {
    var sw = document.createElement('div');
    sw.className = 'lang-sw'; sw.setAttribute('role', 'group'); sw.setAttribute('aria-label', 'Language / Idioma'); sw.setAttribute('data-noi18n', '');
    sw.innerHTML = '<button type="button" data-l="en" lang="en">EN</button><button type="button" data-l="es" lang="es">ES</button>';
    acts.insertBefore(sw, acts.firstChild);
    sw.querySelectorAll('button').forEach(function (b) {
      b.setAttribute('aria-pressed', b.dataset.l === lang);
      b.addEventListener('click', function () {
        if (b.dataset.l === lang) return;
        try { localStorage.setItem('ilumini-lang', b.dataset.l); } catch (e) {}
        location.reload();
      });
    });
  }
  if (lang !== 'es') return;
  document.documentElement.lang = 'es';
  
  if (/(terms|privacy|returns|shipping)\.php$/.test(location.pathname)) {
    var intro = document.querySelector('.sh-intro');
    if (intro) { var n = document.createElement('p'); n.className = 'i18n-legal'; n.setAttribute('data-noi18n', ''); n.textContent = 'Esta traducción se ofrece para tu comodidad. Si hubiera alguna diferencia, prevalece la versión en inglés.'; intro.after(n); }
  }
  apply(document.body);
  var queue = [], busy = false, scheduled = false;
  function flush() {
    scheduled = false; busy = true; var q = queue; queue = [];
    q.forEach(function (el) { if (el.isConnected) apply(el); });
    busy = false;
  }
  new MutationObserver(function (ms) {
    if (busy) return;
    ms.forEach(function (m) { var t = m.type === 'characterData' ? m.target.parentElement : m.target; if (t && queue.indexOf(t) < 0) queue.push(t); });
    if (!scheduled && queue.length) { scheduled = true; Promise.resolve().then(flush); }
  }).observe(document.body, { childList: true, subtree: true, characterData: true, attributes: true, attributeFilter: ['placeholder', 'aria-label', 'alt'] });
})();