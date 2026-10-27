/* EADOX – comportamento do site (sem dependências) */
(function () {
    'use strict';
    var $ = function (s, r) { return (r || document).querySelector(s); };
    var $$ = function (s, r) { return Array.prototype.slice.call((r || document).querySelectorAll(s)); };

    /* ---------- trocar idioma mantém a secção (#plans, #contact…) ---------- */
    $$('.lang-switch a').forEach(function (a) {
        a.addEventListener('click', function () {
            if (location.hash && a.href.indexOf('#') === -1) a.href += location.hash;
        });
    });

    /* ---------- menu das páginas públicas (telemóvel) ---------- */
    var siteToggle = $('.site-header .nav-toggle');
    var siteMenu = $('#site-menu');
    if (siteToggle && siteMenu) {
        var setMenu = function (open) {
            siteMenu.classList.toggle('is-open', open);
            siteToggle.setAttribute('aria-expanded', open ? 'true' : 'false');
        };
        siteToggle.addEventListener('click', function () { setMenu(!siteMenu.classList.contains('is-open')); });
        siteMenu.addEventListener('click', function (e) { if (e.target.closest('a')) setMenu(false); });
        document.addEventListener('keydown', function (e) { if (e.key === 'Escape') setMenu(false); });
    }

    /* ---------- menu lateral da área autenticada ---------- */
    var sidebar = $('#sidebar');
    if (sidebar) {
        var body = document.body;
        var toggle = $('.sidebar .nav-toggle');
        var fab = $('.nav-fab');
        var scrim = $('[data-scrim]');
        var mq = window.matchMedia('(max-width: 899px)');

        var isOpen = function () { return mq.matches ? body.classList.contains('nav-open') : !body.classList.contains('nav-collapsed'); };
        var sync = function () {
            var open = isOpen();
            if (fab) fab.hidden = open;
            if (scrim) scrim.hidden = !(mq.matches && open);
            if (toggle) {
                toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
                toggle.setAttribute('aria-label', toggle.getAttribute(open ? 'data-label-close' : 'data-label-open'));
            }
        };
        var setOpen = function (open) {
            if (mq.matches) body.classList.toggle('nav-open', open);
            else body.classList.toggle('nav-collapsed', !open);
            sync();
        };
        if (toggle) toggle.addEventListener('click', function () { setOpen(!isOpen()); });
        if (fab) fab.addEventListener('click', function () { setOpen(true); });
        if (scrim) scrim.addEventListener('click', function () { setOpen(false); });
        document.addEventListener('keydown', function (e) { if (e.key === 'Escape' && mq.matches && isOpen()) setOpen(false); });
        (mq.addEventListener ? mq.addEventListener('change', sync) : mq.addListener(sync));
        sync();
    }

    /* ---------- relógio ---------- */
    var clock = $('#clock-time');
    if (clock) {
        var tick = function () {
            var d = new Date();
            clock.textContent = ('0' + d.getHours()).slice(-2) + ':' + ('0' + d.getMinutes()).slice(-2);
        };
        tick();
        setInterval(tick, 15000);
    }

    /* ---------- notificações ---------- */
    var bell = $('.bell');
    var panel = $('#notif-panel');
    if (bell && panel) {
        var setPanel = function (open) {
            panel.hidden = !open;
            bell.setAttribute('aria-expanded', open ? 'true' : 'false');
        };
        bell.addEventListener('click', function (e) { e.stopPropagation(); setPanel(panel.hidden); });
        document.addEventListener('click', function (e) { if (!panel.hidden && !panel.contains(e.target)) setPanel(false); });
        document.addEventListener('keydown', function (e) { if (e.key === 'Escape' && !panel.hidden) { setPanel(false); bell.focus(); } });

        var markBtn = $('[data-mark-read]', panel);
        if (markBtn) markBtn.addEventListener('click', function () {
            var base = document.body.getAttribute('data-base') || '';
            fetch(base + '/api/notificacoes.php', {
                method: 'POST',
                headers: { 'X-CSRF-Token': document.body.getAttribute('data-csrf') },
                credentials: 'same-origin'
            }).then(function (r) { return r.json(); }).then(function (j) {
                if (!j.ok) return;
                var badge = $('.bell-badge');
                if (badge) badge.hidden = true;
                $$('li.is-unread', panel).forEach(function (li) { li.classList.remove('is-unread'); });
                markBtn.hidden = true;
            });
        });
    }

    /* ---------- diálogos ---------- */
    $$('[data-dialog-open]').forEach(function (b) {
        b.addEventListener('click', function () {
            var d = document.getElementById(b.getAttribute('data-dialog-open'));
            if (d && d.showModal) d.showModal();
        });
    });
    $$('[data-dialog-close]').forEach(function (b) {
        b.addEventListener('click', function () { var d = b.closest('dialog'); if (d) d.close(); });
    });
    $$('dialog').forEach(function (d) {
        d.addEventListener('click', function (e) { if (e.target === d) d.close(); });   // clique fora fecha
    });

    var justDialog = $('#just-dialog');
    if (justDialog) {
        $$('[data-just-open]').forEach(function (b) {
            b.addEventListener('click', function () {
                justDialog.querySelector('[name=falta_id]').value = b.getAttribute('data-falta');
                justDialog.querySelector('[data-just-subtitle]').textContent = b.getAttribute('data-title');
                justDialog.querySelector('form').reset();
                justDialog.querySelector('[name=falta_id]').value = b.getAttribute('data-falta');
                justDialog.showModal();
                justDialog.querySelector('textarea').focus();
            });
        });
    }

    /* ---------- calendário de presenças ---------- */
    var days = $$('[data-day]');
    if (days.length) {
        var noDay = $('[data-no-day]');
        days.forEach(function (btn) {
            btn.addEventListener('click', function () {
                var key = btn.getAttribute('data-day');
                days.forEach(function (b) { b.setAttribute('aria-pressed', b === btn ? 'true' : 'false'); });
                $$('[data-detail]').forEach(function (d) { d.hidden = d.getAttribute('data-detail') !== key; });
                if (noDay) noDay.hidden = true;
            });
        });
    }

    /* ---------- registo de presenças ---------- */
    var allPresent = $('[data-all-present]');
    if (allPresent) allPresent.addEventListener('click', function () {
        $$('.seg-present input').forEach(function (i) { i.checked = true; });
    });

    /* ---------- ordenar alunos ---------- */
    $$('[data-autosubmit]').forEach(function (s) {
        s.addEventListener('change', function () { s.form.submit(); });
    });
})();
