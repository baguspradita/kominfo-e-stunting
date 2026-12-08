/**
 * public/js/stunting-dashboard.js
 * Loader halaman PUBLIK Dashboard Stunting.
 * Pola mengikuti modules/Dashboard/Dashboard.js (versi admin) namun tanpa
 * MyApp/service.php: data dibaca dari endpoint read-only stunting-data.php.
 */
(function () {
    'use strict';

    var ASSET = 'modules/Dashboard/';
    var CHART_CDN = 'https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js';
    var LEAFLET_JS = 'https://unpkg.com/leaflet@1.9.4/dist/leaflet.js';
    var LEAFLET_CSS = 'https://unpkg.com/leaflet@1.9.4/dist/leaflet.css';

    function getNotice() {
        return document.getElementById('stuntingPublicNotice');
    }

    function getWrapper() {
        return document.querySelector('#stuntingPublicRoot .stunting-dashboard-wrapper');
    }

    function setNotice(type, text) {
        var notice = getNotice();
        if (!notice) return;
        notice.className = 'alert alert-' + type + ' m-3';
        notice.style.display = text ? '' : 'none';
        notice.textContent = text || '';
    }

    function loadCss(href) {
        if (document.querySelector('link[href*="' + href.split('/').pop() + '"]')) return;
        var link = document.createElement('link');
        link.rel = 'stylesheet';
        link.href = href;
        document.head.appendChild(link);
    }

    function loadScript(src, charset) {
        return new Promise(function (resolve, reject) {
            var s = document.createElement('script');
            s.src = src;
            if (charset) s.charset = charset;
            s.onload = function () { resolve(); };
            s.onerror = function () { reject(new Error('Gagal memuat ' + src)); };
            document.body.appendChild(s);
        });
    }

    function fetchData() {
        return fetch('stunting-data.php', { credentials: 'same-origin' })
            .then(function (resp) {
                if (!resp.ok) throw new Error('Endpoint data menolak (HTTP ' + resp.status + ').');
                return resp.json();
            })
            .then(function (json) {
                if (!json || json.success !== true) {
                    throw new Error((json && json.msg) || 'Payload data tidak valid.');
                }
                window.STUNTING_DATA = json.stunting;
                window.GEOJSON_KAP = json.geoKap;
                window.GEOJSON_KAL = json.geoKal;
            });
    }

    function start() {
        if (!document.getElementById('stuntingPublicRoot')) return;
        var wrapper = getWrapper();
        if (wrapper) wrapper.style.display = 'none';
        setNotice('secondary', 'Memuat data stunting…');

        // Versi aset sekunder (dashboard-stunting.js/.css) dipakai dari
        // window.STUNTING_ASSET_VER yang disuntikkan template public, agar
        // cache browser ikut invalidate saat file berubah. Fallback ke mtime
        // loader (via query string) lalu Date.now() bila tidak tersedia.
        var LOAD_VERSION = (function () {
            if (window.STUNTING_ASSET_VER) return String(window.STUNTING_ASSET_VER);
            try {
                var here = document.currentScript && document.currentScript.src;
                if (!here) return Date.now();
                var u = new URL(here, window.location.href);
                return u.searchParams.get('v') || Date.now();
            } catch (e) { return Date.now(); }
        })();

        loadCss(LEAFLET_CSS);
        loadCss(ASSET + 'dashboard-stunting.css?v=' + LOAD_VERSION);

        Promise.resolve()
            .then(function () { return fetchData(); })
            .then(function () { return loadScript(CHART_CDN); })
            .then(function () { return loadScript(LEAFLET_JS); })
            .then(function () { return loadScript(ASSET + 'dashboard-stunting.js?v=' + LOAD_VERSION); })
            .then(function () {
                if (typeof window.initStuntingDashboard !== 'function') {
                    throw new Error('Fungsi dashboard tidak tersedia.');
                }
                var currentWrapper = getWrapper();
                if (currentWrapper) currentWrapper.style.display = '';
                window.initStuntingDashboard();
                if (window.__stuntingDash && window.__stuntingDash.map) {
                    setTimeout(function () { window.__stuntingDash.map.invalidateSize(); }, 200);
                }
                setNotice('', '');
            })
            .catch(function (err) {
                var currentWrapper = getWrapper();
                if (currentWrapper) currentWrapper.style.display = 'none';
                setNotice('danger', 'Dashboard stunting gagal dimuat: ' + err.message);
            });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', start);
    } else {
        start();
    }
})();
