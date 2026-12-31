@extends('front.include.app')

@section('title', $pageData['Intro']['Meta Title'] ?? 'My Characters · Ilumini Books')

@php
    $pageCss = ['my-characters'];
@endphp

@section('content')

    <main id="top">
        <section class="section mc-body">
            <div class="wrap mc-wrap">
                <div class="mc-intro">
                    <h1 class="mc-h1">{{ $pageData['Intro']['Heading'] ?? 'My Characters' }}</h1>
                    <div>{!! $pageData['Intro']['Paragraph'] ?? 'Create a character for each child once, then use it in every book, with no new photo needed.' !!}</div>
                </div>

                
                <div class="mc-guest" id="mc-guest" hidden>
                    @php
                        $defaultGuestFaces = [
                            ['Image' => asset('front/ilumini/img/char-sofia.webp')],
                            ['Image' => asset('front/ilumini/img/char-mateo.webp')],
                            ['Image' => asset('front/ilumini/img/char-lucas.webp')],
                        ];
                        $guestFaces = $pageData['Guest Faces - Data']['_items'] ?? $defaultGuestFaces;
                    @endphp
                    <div class="mc-guest-art" aria-hidden="true">
                        @foreach ($guestFaces as $face)
                            <img src="{{ $face['Image'] ?? '' }}" alt="">
                        @endforeach
                    </div>
                    <h2>{{ $pageData['Guest']['Heading'] ?? 'Sign in to create a new character' }}</h2>
                    <div>{!! $pageData['Guest']['Paragraph'] ?? 'Save a character for each child in your family and make new books for them anytime, without uploading a photo again.' !!}</div>
                    <div class="mc-guest-btns">
                        <button class="pill" type="button" id="mc-signin">{{ $pageData['Guest']['Sign In Button'] ?? 'Sign In' }}</button>
                        <button class="pill" type="button" id="mc-signup">{{ $pageData['Guest']['Create Account Button'] ?? 'Create Account' }}</button>
                    </div>
                    <div class="mc-small">{!! $pageData['Guest']['Guest Note'] ?? 'No account? You can still order any book as a guest from' !!}
                        <a href="{{ route('front.our-books') }}">Our Books</a>.</div>
                </div>

                
                <div class="mc-app" id="mc-app" hidden>
                    <ul class="mc-grid" id="mc-grid"></ul>
                </div>
            </div>
        </section>

        
        <div class="mc-back" id="mc-modal" hidden>
            <div class="mc-dialog" role="dialog" aria-modal="true" aria-labelledby="mc-new-title">
                <button class="mc-x" type="button" id="mc-x" aria-label="Close">&times;</button>
                <h2 id="mc-new-title">New character</h2>
                <label class="mc-field"><span>Child&rsquo;s name</span><input class="pz-input" id="mc-name" maxlength="14"
                        autocomplete="off" placeholder="e.g. Sophia"></label>
                <div class="pz-gender" role="radiogroup" aria-label="Boy or girl">
                    <label><input type="radio" name="mc-g" value="boy"><span>Boy</span></label>
                    <label><input type="radio" name="mc-g" value="girl"><span>Girl</span></label>
                </div>
                <div id="mc-photobox">
                    <label class="pz-drop" id="mc-drop">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                            stroke-linejoin="round" aria-hidden="true">
                            <path d="M4 8h3l2-3h6l2 3h3v11H4Z"></path>
                            <circle cx="12" cy="13" r="3.5"></circle>
                        </svg>
                        <b>Upload a photo</b><span>Clear, front-facing face &middot; JPG or PNG</span>
                        <input type="file" id="mc-file" accept="image/*">
                    </label>
                    <div class="pz-photo" id="mc-photo" hidden><img id="mc-thumb" src="" alt="Your uploaded photo">
                        <div><b id="mc-fname"></b><button class="pz-link" type="button" id="mc-change">Change photo</button>
                        </div>
                    </div>
                    <label class="pz-agree"><input type="checkbox" id="mc-consent"><span>I&rsquo;m this
                            child&rsquo;s parent or legal guardian, or I have their permission. The photo is deleted
                            once the character is created. <a href="{{ route('front.privacy') }}">Privacy Policy</a></span></label>
                </div>
                <button class="pz-make" type="button" id="mc-make" disabled>&#10024; Create Character</button>
                <div class="pz-loading" id="mc-loading" hidden>
                    <p id="mc-loadtxt">Creating the character&hellip;</p>
                    <div class="pz-bar"><i id="mc-bar"></i></div>
                </div>
                <div class="pz-result" id="mc-result" hidden><img id="mc-char" src="" alt="Illustrated character">
                    <div>
                        <h3 id="mc-meet"></h3>
                        <p>Saved to My Characters.</p>
                    </div>
                </div>
                <p class="mc-small" id="mc-need">Add the name, boy or girl, and a photo.</p>
                <button class="mc-done" type="button" id="mc-done" hidden>Done</button>
            </div>
        </div>

        <svg class="wave" style="background:#FEFDD7" viewBox="0 0 1440 100" preserveAspectRatio="none" aria-hidden="true">
            <path fill="#B1DEE1" d="M0 58C180 12 330 8 520 46s320 62 500 26 300-52 420-22v50H0Z"></path>
        </svg>
    </main>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var $ = function (id) { return document.getElementById(id); };
            var A = function () { return window.iluminiAccount; };
            function esc(s) { return String(s).replace(/[&<>"]/g, function (c) { return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;' }[c]; }); }

            
            function paint() {
                var inn = A() && A().signedIn();
                $('mc-guest').hidden = inn; $('mc-app').hidden = !inn;
                if (!inn) return;
                var cs = A().characters();
                $('mc-grid').innerHTML = cs.map(function (c) {
                    return '<li class="mc-card" data-id="' + esc(c.id) + '"><img src="' + esc(c.img) + '" alt="' + esc(c.name) + '’s character">' +
                        '<h3>' + esc(c.name) + '</h3><p>' + (c.gender === 'girl' ? 'Girl' : c.gender === 'boy' ? 'Boy' : '') + '</p>' +
                        '<a class="mc-btn on mc-wide" href="{{ route('front.our-books') }}" data-act="book">Create a book</a>' +
                        '<div class="mc-btns"><button type="button" class="mc-btn" data-act="edit">Edit</button><button type="button" class="mc-btn" data-act="del">Delete</button></div></li>';
                }).join('') + '<li class="mc-card mc-new"><button type="button" id="mc-add"><span aria-hidden="true">+</span>New character</button></li>';
            }
            document.addEventListener('ilumini-account', paint);
            paint();

            
            $('mc-signin').addEventListener('click', function () { A().open(); });
            $('mc-signup').addEventListener('click', function () { A().signUp(); });

            
            var editId = null;
            $('mc-grid').addEventListener('click', function (e) {
                var add = e.target.closest('#mc-add'); if (add) { openModal(null); return; }
                var b = e.target.closest('[data-act]'); if (!b) return;
                var li = b.closest('[data-id]'), id = li.dataset.id, act = b.dataset.act;
                if (act === 'book') { try { sessionStorage.setItem('ilumini-pick-char', id); } catch (er) { } return; }
                if (act === 'edit') openModal(id);
                if (act === 'del') {
                    var c = A().characters().filter(function (x) { return x.id === id; })[0];
                    if (c && confirm(document.documentElement.lang === 'es' ? '¿Eliminar el personaje de ' + c.name + '? No se puede deshacer.' : 'Delete ' + c.name + '’s character? This can’t be undone.')) { A().removeCharacter(id); paint(); }
                }
            });

            
            var modal = $('mc-modal'), name = $('mc-name'), file = $('mc-file'), consent = $('mc-consent'), make = $('mc-make');
            function ready() {
                var g = modal.querySelector('input[name="mc-g"]:checked');
                var ok = name.value.trim() && g && (editId || (file.files.length && consent.checked));
                make.disabled = !ok;
                var need = $('mc-need');
                need.hidden = !make.hidden ? false : true;
                if (!make.hidden) need.textContent = ok ? (editId ? '' : 'Ready! Create the character.') : !name.value.trim() ? 'Add the child’s name.' : !g ? 'Choose boy or girl.' : editId ? '' : !file.files.length ? 'Upload a photo of the child.' : 'Please confirm you have permission to use the photo.';
                if (!need.textContent) need.hidden = true;
            }
            function openModal(id) {
                editId = id;
                var c = id ? A().characters().filter(function (x) { return x.id === id; })[0] : null;
                $('mc-new-title').textContent = c ? 'Edit character' : 'New character';
                make.textContent = c ? 'Save changes' : '✨ Create Character';
                $('mc-photobox').hidden = !!c;
                name.value = c ? c.name : ''; consent.checked = false; file.value = '';
                $('mc-photo').hidden = true; $('mc-drop').hidden = false;
                modal.querySelectorAll('input[name="mc-g"]').forEach(function (r) { r.checked = !!c && r.value === c.gender; });
                clearInterval(timer); $('mc-loading').hidden = true; $('mc-result').hidden = true; $('mc-done').hidden = true;
                make.hidden = false; name.disabled = false;
                ready(); modal.hidden = false; name.focus();
            }
            var timer = null;
            function closeModal() { clearInterval(timer); modal.hidden = true; }
            $('mc-x').addEventListener('click', closeModal);
            modal.addEventListener('click', function (e) { if (e.target === modal) closeModal(); });
            document.addEventListener('keydown', function (e) { if (e.key === 'Escape') closeModal(); });
            name.addEventListener('input', ready);
            consent.addEventListener('change', ready);
            modal.querySelectorAll('input[name="mc-g"]').forEach(function (r) { r.addEventListener('change', ready); });
            file.addEventListener('change', function () {
                var f = file.files[0]; if (!f) return;
                $('mc-thumb').src = URL.createObjectURL(f); $('mc-fname').textContent = f.name;
                $('mc-photo').hidden = false; $('mc-drop').hidden = true; ready();
            });
            $('mc-change').addEventListener('click', function () { file.click(); });

            make.addEventListener('click', function () {
                var g = modal.querySelector('input[name="mc-g"]:checked').value, nm = name.value.trim();
                if (editId) { A().updateCharacter(editId, { name: nm, gender: g }); closeModal(); paint(); return; }
                
                
                
                var create = typeof window.iluminiCreateCharacter === 'function' ? window.iluminiCreateCharacter : demoCreate;
                make.hidden = true; $('mc-need').hidden = true; $('mc-photobox').hidden = true; name.disabled = true;
                $('mc-loading').hidden = false; $('mc-bar').style.width = '0%';
                var p = 0, msgs = ['Looking at the photo…', 'Sketching the face…', 'Adding color and sparkle…', 'Almost ready…'];
                clearInterval(timer);
                timer = setInterval(function () {
                    p = Math.min(p + 3, 95); $('mc-bar').style.width = p + '%';
                    $('mc-loadtxt').textContent = 'Creating ' + nm + '’s character… ' + msgs[Math.min(3, Math.floor(p / 26))];
                }, 100);
                create(nm, g, file.files[0]).then(function (img) {
                    clearInterval(timer); $('mc-bar').style.width = '100%';
                    A().saveCharacter({ name: nm, gender: g, img: img }); paint();
                    $('mc-char').src = img; $('mc-meet').textContent = 'Meet ' + nm + '!';
                    $('mc-loading').hidden = true; $('mc-result').hidden = false; $('mc-done').hidden = false; $('mc-done').focus();
                }).catch(function () {
                    clearInterval(timer); $('mc-loading').hidden = true; make.hidden = false; $('mc-photobox').hidden = false; name.disabled = false;
                    $('mc-need').hidden = false; $('mc-need').textContent = 'Something went wrong. Please try again.';
                });
            });
            $('mc-done').addEventListener('click', closeModal);
            
            var FACES = { boy: ['b1', 'b2', 'b3', 'b4', 'b5', 'b6', 'b7', 'b8', 'b9', 'b10', 'b11', 'b12', 'b13', 'b14', 'b15', 'b16'], girl: ['g1', 'g2', 'g3', 'g4', 'g5', 'g6', 'g7', 'g8', 'g9', 'g10', 'g11', 'g12'] };
            function demoCreate(nm, g) {
                return new Promise(function (res) {
                    var list = FACES[g] || FACES.boy;
                    setTimeout(function () { res('{{ asset('front/ilumini/img/faces') }}/' + list[Math.floor(Math.random() * list.length)] + '.webp'); }, 3000);
                });
            }
        });
    </script>
@endsection
