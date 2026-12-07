/**
 * tad_web 防跨站請求偽造：自動在本模組的 POST 表單與 AJAX 請求帶入 XOOPS token
 * token 由 PHP 端輸出至 window.tadWebToken
 */
(function () {
    'use strict';

    var tokenName = 'TAD_WEB_TOKEN_REQUEST';
    var modulePath = '/modules/tad_web/';

    function getToken() {
        return (typeof window.tadWebToken === 'string') ? window.tadWebToken : '';
    }

    // 只處理同源且位於本模組路徑的網址
    function isModuleUrl(url) {
        try {
            var u = new URL(url || location.href, location.href);
            return u.origin === location.origin && u.pathname.indexOf(modulePath) !== -1;
        } catch (e) {
            return false;
        }
    }

    function addTokenToUrl(url) {
        var token = getToken();
        if (!token) {
            return url;
        }
        try {
            var u = new URL(url || location.href, location.href);
            if (!u.searchParams.has(tokenName)) {
                u.searchParams.set(tokenName, token);
            }
            return u.toString();
        } catch (e) {
            return url;
        }
    }

    // 表單：同源、POST、指向本模組且尚未帶 token 者補上隱藏欄位
    function patchForm(form) {
        var token = getToken();
        if (!token || !form || !form.getAttribute) {
            return;
        }
        if ((form.getAttribute('method') || 'get').toLowerCase() !== 'post') {
            return;
        }
        if (!isModuleUrl(form.getAttribute('action') || location.href)) {
            return;
        }
        if (form.querySelector('input[name="' + tokenName + '"]')) {
            return;
        }
        var input = document.createElement('input');
        input.type = 'hidden';
        input.name = tokenName;
        input.value = token;
        form.appendChild(input);
    }

    function patchAllForms() {
        var forms = document.querySelectorAll('form');
        for (var i = 0; i < forms.length; i++) {
            patchForm(forms[i]);
        }
    }

    // 以 form.submit() 送出不會觸發 submit 事件，故載入時即補上；動態產生的表單於送出時再補
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', patchAllForms);
    } else {
        patchAllForms();
    }
    document.addEventListener('submit', function (e) {
        patchForm(e.target);
    }, true);

    // AJAX：攔截 XMLHttpRequest（涵蓋任何版本的 jQuery），對本模組的 POST 請求在網址加上 token
    if (window.XMLHttpRequest && XMLHttpRequest.prototype && !XMLHttpRequest.prototype._tadWebTokenPatched) {
        var originalOpen = XMLHttpRequest.prototype.open;
        XMLHttpRequest.prototype.open = function (method, url) {
            var args = Array.prototype.slice.call(arguments);
            if (typeof method === 'string' && method.toUpperCase() === 'POST' && isModuleUrl(url)) {
                args[1] = addTokenToUrl(url);
            }
            return originalOpen.apply(this, args);
        };
        XMLHttpRequest.prototype._tadWebTokenPatched = true;
    }

    // fetch：同樣只處理本模組的 POST 請求
    if (typeof window.fetch === 'function' && !window.fetch._tadWebTokenPatched) {
        var originalFetch = window.fetch;
        var patchedFetch = function (input, init) {
            var method = (init && init.method) ? String(init.method).toUpperCase() : 'GET';
            if (typeof input === 'string' && method === 'POST' && isModuleUrl(input)) {
                input = addTokenToUrl(input);
            }
            return originalFetch.call(this, input, init);
        };
        patchedFetch._tadWebTokenPatched = true;
        window.fetch = patchedFetch;
    }

    window.tadWebAddToken = addTokenToUrl;
})();
