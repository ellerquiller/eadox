// =========================================================
// EADOX - comportamento do site
// =========================================================

// ---------- Menu lateral (hambúrguer) ----------
(function () {
    var toggle = document.querySelector('.nav-toggle');
    var drawer = document.getElementById('site-drawer');
    var scrim = document.querySelector('.scrim');
    if (!toggle || !drawer) return;

    function isOpen() {
        return drawer.classList.contains('is-open');
    }

    function setOpen(open) {
        drawer.classList.toggle('is-open', open);
        if (scrim) scrim.classList.toggle('is-open', open);
        document.body.classList.toggle('no-scroll', open);
        toggle.setAttribute('aria-expanded', String(open));
        toggle.setAttribute('aria-label', open ? toggle.dataset.labelClose : toggle.dataset.labelOpen);

        if (open) {
            var first = drawer.querySelector('a, button');
            if (first) first.focus();
        } else {
            toggle.focus();
        }
    }

    toggle.addEventListener('click', function () {
        setOpen(!isOpen());
    });

    // Botão de fechar e fundo escurecido
    document.querySelectorAll('[data-drawer-close]').forEach(function (el) {
        el.addEventListener('click', function () {
            if (isOpen()) setOpen(false);
        });
    });

    // Fecha ao escolher uma ligação
    drawer.addEventListener('click', function (e) {
        if (e.target.closest('a')) {
            drawer.classList.remove('is-open');
            if (scrim) scrim.classList.remove('is-open');
            document.body.classList.remove('no-scroll');
            toggle.setAttribute('aria-expanded', 'false');
        }
    });

    document.addEventListener('keydown', function (e) {
        if (!isOpen()) return;

        if (e.key === 'Escape') {
            setOpen(false);
            return;
        }

        // Mantém o foco dentro do menu enquanto está aberto
        if (e.key === 'Tab') {
            var items = drawer.querySelectorAll('a, button');
            var first = items[0];
            var last = items[items.length - 1];
            if (e.shiftKey && document.activeElement === first) {
                e.preventDefault();
                last.focus();
            } else if (!e.shiftKey && document.activeElement === last) {
                e.preventDefault();
                first.focus();
            }
        }
    });
})();

// ---------- Destaca no topo a secção que está à vista (só na landing page) ----------
(function () {
    if (!('IntersectionObserver' in window)) return;

    var links = {};
    document.querySelectorAll('.nav-links a[href^="#"]').forEach(function (a) {
        links[a.getAttribute('href').slice(1)] = a;
    });

    var sections = Object.keys(links)
        .map(function (id) { return document.getElementById(id); })
        .filter(Boolean);
    if (!sections.length) return;

    var observer = new IntersectionObserver(function (entries) {
        entries.forEach(function (entry) {
            if (!entry.isIntersecting) return;
            Object.keys(links).forEach(function (id) {
                if (id === entry.target.id) {
                    links[id].setAttribute('aria-current', 'true');
                } else {
                    links[id].removeAttribute('aria-current');
                }
            });
        });
    }, { rootMargin: '-45% 0px -50% 0px' });

    sections.forEach(function (s) { observer.observe(s); });
})();

// ---------- PT | ENG: mantém a secção (#...) ao trocar de idioma ----------
(function () {
    document.querySelectorAll('.lang a').forEach(function (a) {
        a.addEventListener('click', function () {
            a.href = a.href.split('#')[0] + window.location.hash;
        });
    });
})();

// ---------- Palavras-passe: tamanho mínimo e confirmação ----------
(function () {
    document.querySelectorAll('[data-password-form]').forEach(function (form) {
        var pass = form.querySelector('input[data-msg-short]');
        var confirm = form.querySelector('input[data-match]');

        function check() {
            if (pass) {
                pass.setCustomValidity(
                    pass.value.length > 0 && pass.value.length < pass.minLength ? pass.dataset.msgShort : ''
                );
            }
            if (confirm) {
                var other = document.getElementById(confirm.dataset.match);
                confirm.setCustomValidity(
                    confirm.value !== '' && other && confirm.value !== other.value ? confirm.dataset.msgMatch : ''
                );
            }
        }

        form.addEventListener('input', check);
        form.addEventListener('submit', check);
    });
})();
