/**
 * SPOT Tracker (Sistem Pemasaran Otomatis Terpadu)
 * Script pelacak atribusi iklan & UTM sisi klien (AD-03, LP-03, LP-05)
 * PT. Razen Smart Service
 */
(function (window, document) {
    'use strict';

    const STORAGE_KEY_LAST = 'spot_attribution_last';
    const STORAGE_KEY_FIRST = 'spot_attribution_first';
    const COOKIE_DAYS = 90;

    const ATTR_KEYS = [
        'gclid',
        'fbclid',
        'ttclid',
        'utm_source',
        'utm_medium',
        'utm_campaign',
        'utm_content',
        'utm_term'
    ];

    function setCookie(name, value, days) {
        let expires = '';
        if (days) {
            const date = new Date();
            date.setTime(date.getTime() + (days * 24 * 60 * 60 * 1000));
            expires = '; expires=' + date.toUTCString();
        }
        document.cookie = name + '=' + encodeURIComponent(value || '') + expires + '; path=/; SameSite=Lax';
    }

    function getCookie(name) {
        const nameEQ = name + '=';
        const ca = document.cookie.split(';');
        for (let i = 0; i < ca.length; i++) {
            let c = ca[i];
            while (c.charAt(0) === ' ') c = c.substring(1, c.length);
            if (c.indexOf(nameEQ) === 0) return decodeURIComponent(c.substring(nameEQ.length, c.length));
        }
        return null;
    }

    function parseQueryParams() {
        const params = new URLSearchParams(window.location.search);
        const data = {};
        let hasData = false;

        ATTR_KEYS.forEach(function (key) {
            const val = params.get(key);
            if (val) {
                data[key] = val.trim();
                hasData = true;
            }
        });

        if (hasData) {
            data.halaman_mendarat = window.location.href;
            data.waktu_kunjungan = new Date().toISOString();
        }

        return hasData ? data : null;
    }

    function saveAttribution() {
        const currentData = parseQueryParams();
        let storedLast = null;

        try {
            const rawLast = localStorage.getItem(STORAGE_KEY_LAST) || getCookie(STORAGE_KEY_LAST);
            if (rawLast) storedLast = JSON.parse(rawLast);
        } catch (e) {
            storedLast = null;
        }

        let storedFirst = null;
        try {
            const rawFirst = localStorage.getItem(STORAGE_KEY_FIRST) || getCookie(STORAGE_KEY_FIRST);
            if (rawFirst) storedFirst = JSON.parse(rawFirst);
        } catch (e) {
            storedFirst = null;
        }

        if (currentData) {
            // Simpan First-Touch jika belum ada
            if (!storedFirst) {
                try {
                    localStorage.setItem(STORAGE_KEY_FIRST, JSON.stringify(currentData));
                } catch (e) {}
                setCookie(STORAGE_KEY_FIRST, JSON.stringify(currentData), COOKIE_DAYS);
            }

            // Selalu perbarui Last-Touch dengan parameter kunjungan terkini
            try {
                localStorage.setItem(STORAGE_KEY_LAST, JSON.stringify(currentData));
            } catch (e) {}
            setCookie(STORAGE_KEY_LAST, JSON.stringify(currentData), COOKIE_DAYS);
            
            // Set cookie individual untuk kompatibilitas form konvensional
            ATTR_KEYS.forEach(function (key) {
                if (currentData[key]) {
                    setCookie('spot_' + key, currentData[key], COOKIE_DAYS);
                }
            });
        }
    }

    function getActiveAttribution() {
        try {
            const raw = localStorage.getItem(STORAGE_KEY_LAST) || getCookie(STORAGE_KEY_LAST);
            if (raw) return JSON.parse(raw);
        } catch (e) {}

        // Fallback ke pembacaan cookie individual
        const fallback = {};
        ATTR_KEYS.forEach(function (key) {
            const val = getCookie('spot_' + key);
            if (val) fallback[key] = val;
        });
        return fallback;
    }

    function injectHiddenInputsToForms() {
        const attribution = getActiveAttribution();
        if (!attribution || Object.keys(attribution).length === 0) return;

        const forms = document.querySelectorAll('form');
        forms.forEach(function (form) {
            // Hindari form GET pencarian jika ada
            if (form.method && form.method.toLowerCase() === 'get') return;

            Object.keys(attribution).forEach(function (key) {
                let input = form.querySelector('input[name="' + key + '"]');
                if (!input) {
                    input = document.createElement('input');
                    input.type = 'hidden';
                    input.name = key;
                    form.appendChild(input);
                }
                input.value = attribution[key];
            });

            // Injeksi first_touch jika tersedia
            let rawFirst = null;
            try {
                rawFirst = localStorage.getItem(STORAGE_KEY_FIRST) || getCookie(STORAGE_KEY_FIRST);
            } catch (e) {}
            if (rawFirst) {
                let firstInput = form.querySelector('input[name="first_touch_atribusi"]');
                if (!firstInput) {
                    firstInput = document.createElement('input');
                    firstInput.type = 'hidden';
                    firstInput.name = 'first_touch_atribusi';
                    form.appendChild(firstInput);
                }
                firstInput.value = rawFirst;
            }
        });
    }

    function enhanceWhatsAppLinks() {
        const attribution = getActiveAttribution();
        const gclid = attribution.gclid || attribution.fbclid;
        const utmCamp = attribution.utm_campaign;

        if (!gclid && !utmCamp) return;

        const waLinks = document.querySelectorAll('a[href*="wa.me"], a[href*="api.whatsapp.com"]');
        waLinks.forEach(function (link) {
            let href = link.href;
            const refCode = '[REF:' + (utmCamp || 'ADS') + (gclid ? '-' + gclid.substring(0, 10) : '') + ']';

            if (href.indexOf('text=') !== -1) {
                if (href.indexOf(encodeURIComponent(refCode)) === -1 && href.indexOf(refCode) === -1) {
                    href = href + encodeURIComponent(' ' + refCode);
                }
            } else {
                const separator = href.indexOf('?') === -1 ? '?' : '&';
                href = href + separator + 'text=' + encodeURIComponent('Halo, saya tertarik dengan informasi ini ' + refCode);
            }

            link.href = href;
        });
    }

    // Eksekusi inisialisasi
    saveAttribution();

    function init() {
        injectHiddenInputsToForms();
        enhanceWhatsAppLinks();
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }

    // Public API
    window.SpotTracker = {
        getData: getActiveAttribution,
        refresh: init
    };

})(window, document);
