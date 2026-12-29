(function () {
    'use strict';
    var openBtn = document.getElementById('dsMobileToggle');
    var drawer = document.getElementById('dsMobileDrawer');
    var overlay = document.getElementById('dsDrawerOverlay');
    var closeBtn = document.getElementById('dsCloseDrawer');

    if (!openBtn || !drawer) {
        return;
    }

    function setOpen(state) {
        drawer.classList.toggle('is-open', state);
        if (overlay) {
            overlay.classList.toggle('is-open', state);
            overlay.setAttribute('aria-hidden', state ? 'false' : 'true');
        }
        openBtn.setAttribute('aria-expanded', state ? 'true' : 'false');
        drawer.setAttribute('aria-hidden', state ? 'false' : 'true');
        document.body.style.overflow = state ? 'hidden' : '';
    }

    openBtn.addEventListener('click', function () {
        setOpen(!drawer.classList.contains('is-open'));
    });

    if (closeBtn) {
        closeBtn.addEventListener('click', function () { setOpen(false); });
    }
    if (overlay) {
        overlay.addEventListener('click', function () { setOpen(false); });
    }
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && drawer.classList.contains('is-open')) {
            setOpen(false);
        }
    });
})();
