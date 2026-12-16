(function () {
    function restoreButtons() {
        document.querySelectorAll('.btn-loading').forEach(function (button) {
            button.classList.remove('btn-loading');
            button.removeAttribute('aria-busy');
            if (button.dataset.loadingDisabled === 'true') {
                button.removeAttribute('disabled');
                delete button.dataset.loadingDisabled;
            }
        });

        document.querySelectorAll('[data-loading-active]').forEach(function (link) {
            link.classList.remove('btn-loading');
            link.removeAttribute('aria-busy');
            link.removeAttribute('aria-disabled');
            link.removeAttribute('data-loading-active');
        });
    }

    function initConfirmations() {
        document.addEventListener('submit', function (event) {
            var form = event.target;
            if (!(form instanceof HTMLFormElement) || !form.hasAttribute('data-confirm')) {
                return;
            }

            var message = form.getAttribute('data-confirm') || 'Yakin ingin melanjutkan?';
            if (!window.confirm(message)) {
                event.preventDefault();
            }
        });
    }

    function initLoadingStates() {
        document.addEventListener('submit', function (event) {
            var form = event.target;
            if (!(form instanceof HTMLFormElement) || event.defaultPrevented || form.hasAttribute('data-no-loading')) {
                return;
            }

            var buttons = form.querySelectorAll('button[type="submit"], button:not([type]), input[type="submit"]');
            if (!buttons.length) {
                return;
            }

            form.setAttribute('aria-busy', 'true');
            buttons.forEach(function (button) {
                if (button.hasAttribute('disabled')) {
                    return;
                }

                button.setAttribute('disabled', 'disabled');
                button.setAttribute('aria-busy', 'true');
                button.dataset.loadingDisabled = 'true';
                button.classList.add('btn-loading');
            });
        });
    }

    function initLoadingLinks() {
        document.addEventListener('click', function (event) {
            var target = event.target instanceof Element ? event.target : null;
            var link = target ? target.closest('a[data-loading-link]') : null;
            if (!link || link.hasAttribute('data-loading-active') || event.defaultPrevented) {
                return;
            }
            if (event.button !== 0 || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) {
                return;
            }

            link.setAttribute('data-loading-active', 'true');
            link.setAttribute('aria-busy', 'true');
            link.setAttribute('aria-disabled', 'true');
            link.classList.add('btn-loading');
        });
    }

    function initPasswordToggles() {
        document.querySelectorAll('[data-password-toggle]').forEach(function (button) {
            var input = button.getAttribute('data-password-target')
                ? document.getElementById(button.getAttribute('data-password-target'))
                : button.parentElement.querySelector('input[type="password"], input[type="text"]');

            if (!input) {
                return;
            }

            button.addEventListener('click', function (event) {
                event.preventDefault();
                var isPassword = input.getAttribute('type') === 'password';
                input.setAttribute('type', isPassword ? 'text' : 'password');
                button.setAttribute('aria-pressed', isPassword ? 'true' : 'false');
                button.setAttribute('aria-label', isPassword ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');

                document.querySelectorAll('[data-password-icon]').forEach(function (icon) {
                    if (icon.closest('[data-password-toggle]') !== button) {
                        return;
                    }

                    var hideIcon = icon.getAttribute('data-password-icon') === 'hide';
                    icon.hidden = hideIcon ? !isPassword : isPassword;
                });
            });
        });
    }

    function initImagePreviews() {
        document.querySelectorAll('[data-image-preview]').forEach(function (input) {
            var target = document.getElementById(input.getAttribute('data-preview-target'));
            if (!target || target.tagName !== 'IMG') {
                return;
            }

            var initialSrc = target.getAttribute('src') || '';
            input.addEventListener('change', function () {
                var file = input.files && input.files[0];
                if (!file) {
                    target.setAttribute('src', initialSrc);
                    return;
                }

                var reader = new FileReader();
                reader.onload = function () {
                    target.setAttribute('src', String(reader.result));
                };
                reader.readAsDataURL(file);
            });
        });
    }

    function initIconPreviews() {
        document.querySelectorAll('[data-icon-preview]').forEach(function (input) {
            var wrapper = document.getElementById(input.getAttribute('data-icon-preview-wrapper'));
            var display = document.getElementById(input.getAttribute('data-icon-preview-target'));

            if (!wrapper || !display) {
                return;
            }

            function render() {
                var iconClass = input.value.trim();
                var baseClass = display.getAttribute('data-icon-preview-base-class') || '';
                display.setAttribute('class', (iconClass + ' ' + baseClass).trim());
                if (iconClass) {
                    wrapper.removeAttribute('hidden');
                } else {
                    wrapper.setAttribute('hidden', 'hidden');
                }
            }

            input.addEventListener('input', render);
            render();
        });
    }

    function initAutoDismiss() {
        document.querySelectorAll('[data-auto-dismiss]').forEach(function (element) {
            var delay = Number(element.getAttribute('data-auto-dismiss')) || 6000;
            window.setTimeout(function () {
                element.classList.add('fade');
                window.setTimeout(function () {
                    element.remove();
                }, 200);
            }, delay);
        });
    }

    function init() {
        restoreButtons();
        initConfirmations();
        initLoadingStates();
        initLoadingLinks();
        initPasswordToggles();
        initImagePreviews();
        initIconPreviews();
        initAutoDismiss();
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }

    window.addEventListener('pageshow', restoreButtons);
})();
