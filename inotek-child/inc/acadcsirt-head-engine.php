<?php
/**
 * ACAD-CSIRT Early Client Fingerprinting & UI Mode Auto-Correction Engine
 * Runs synchronously in <head> at priority 1 to detect client characteristics,
 * automatically synchronize with device/OS Dark or Light mode (including Samsung Internet on Android),
 * and completely prevent FOUC / sudden theme jumps.
 */
?>
<!-- ACAD-CSIRT Native Color Scheme Meta (Prevents Samsung Internet & Chromium Forced Inversion) -->
<meta name="color-scheme" content="light dark">
<meta name="supported-color-schemes" content="light dark">
<meta name="theme-color" media="(prefers-color-scheme: light)" content="#F8FAFC">
<meta name="theme-color" media="(prefers-color-scheme: dark)" content="#080C14">

<!-- ACAD-CSIRT Critical Zero-Flicker Color Scheme Style & Anti-Force-Dark Inversion for Samsung Internet / Chromium -->
<style id="acadcsirt-critical-theme-sync">
:root, html, body {
    color-scheme: light dark;
    forced-color-adjust: none !important;
    -webkit-forced-color-adjust: none !important;
}
@media (prefers-color-scheme: dark) {
    :root:not([data-theme="light"]),
    html:not([data-theme="light"]),
    body:not([data-theme="light"]) {
        color-scheme: dark !important;
        color-scheme: only dark !important;
        background-color: #080C14 !important;
        color: #F8FAFC !important;
        forced-color-adjust: none !important;
        -webkit-forced-color-adjust: none !important;
    }
}
@media (prefers-color-scheme: light) {
    :root:not([data-theme="dark"]),
    html:not([data-theme="dark"]),
    body:not([data-theme="dark"]) {
        color-scheme: light !important;
        color-scheme: only light !important;
        background-color: #F8FAFC !important;
        color: #0F172A !important;
        forced-color-adjust: none !important;
        -webkit-forced-color-adjust: none !important;
    }
}
:root[data-theme="dark"], html[data-theme="dark"], body[data-theme="dark"], body.theme-dark {
    color-scheme: dark !important;
    color-scheme: only dark !important;
    background-color: #080C14 !important;
    color: #F8FAFC !important;
    forced-color-adjust: none !important;
    -webkit-forced-color-adjust: none !important;
}
:root[data-theme="light"], html[data-theme="light"], body[data-theme="light"], body.theme-light {
    color-scheme: light !important;
    color-scheme: only light !important;
    background-color: #F8FAFC !important;
    color: #0F172A !important;
    forced-color-adjust: none !important;
    -webkit-forced-color-adjust: none !important;
}
/* Prevent Samsung Internet & Chromium Force Dark from inverting ANY elements or graphics */
*, *::before, *::after {
    forced-color-adjust: none !important;
    -webkit-forced-color-adjust: none !important;
}
svg, img, canvas, picture, video, iframe,
.acad-hero-map-svg, .site-logo, .island-logo, .acad-island-navbar, .acad-badge, .acad-btn {
    forced-color-adjust: none !important;
    -webkit-forced-color-adjust: none !important;
    color-scheme: normal !important;
}
</style>

<!-- ACAD-CSIRT Early Client Fingerprinting & Android/Samsung Theme Engine -->
<script id="acadcsirt-early-fingerprint-engine">
(function() {
    'use strict';
    try {
        var doc = document.documentElement;
        var nav = navigator || {};
        var win = window;
        var ua = nav.userAgent || '';
        var platform = nav.platform || (nav.userAgentData && nav.userAgentData.platform) || '';

        // 1. Device Client Categorization Fingerprinting
        var w = win.innerWidth || (doc && doc.clientWidth) || 1280;
        var h = win.innerHeight || (doc && doc.clientHeight) || 800;
        var touchCapable = ('ontouchstart' in win) || (nav.maxTouchPoints > 0);
        var isMobileUA = /Android|webOS|iPhone|iPod|BlackBerry|IEMobile|Opera Mini/i.test(ua);
        var isTabletUA = /iPad|Tablet|PlayBook|Silk/i.test(ua) || (platform === 'MacIntel' && nav.maxTouchPoints > 1);

        var deviceType = 'desktop';
        if (isTabletUA || (touchCapable && w > 768 && w <= 1024)) {
            deviceType = 'tablet';
        } else if (isMobileUA || w <= 768) {
            deviceType = 'mobile';
        }

        // 2. Client Operating System Fingerprinting
        var os = 'unknown';
        if (/Win/i.test(ua) || /Win/i.test(platform)) os = 'windows';
        else if (/iPhone|iPad|iPod/i.test(ua)) os = 'ios';
        else if (/Mac/i.test(ua) || /Mac/i.test(platform)) os = 'macos';
        else if (/Android/i.test(ua)) os = 'android';
        else if (/CrOS/i.test(ua)) os = 'chromeos';
        else if (/Linux/i.test(ua) || /Linux/i.test(platform)) os = 'linux';

        // 3. Client Browser Engine Fingerprinting
        var browser = 'unknown';
        if (/SamsungBrowser/i.test(ua)) browser = 'samsung-browser';
        else if (/Edg/i.test(ua)) browser = 'edge';
        else if (/OPR|Opera/i.test(ua)) browser = 'opera';
        else if (/Chrome|CriOS/i.test(ua)) browser = 'chrome';
        else if (/Firefox|FxiOS/i.test(ua)) browser = 'firefox';
        else if (/Safari/i.test(ua) && !/Chrome/i.test(ua)) browser = 'safari';

        // 4. WebGL Hardware GPU Fingerprint Detection (Early)
        var gpuRenderer = 'unknown';
        var gpuVendor = 'unknown';
        try {
            var cgl = document.createElement('canvas');
            var gl = cgl.getContext('webgl') || cgl.getContext('experimental-webgl');
            if (gl) {
                var dbg = gl.getExtension('WEBGL_debug_renderer_info');
                if (dbg) {
                    gpuVendor = gl.getParameter(dbg.UNMASKED_VENDOR_WEBGL) || 'generic';
                    gpuRenderer = gl.getParameter(dbg.UNMASKED_RENDERER_WEBGL) || 'generic';
                }
            }
        } catch(eGpu) {}

        // 5. Anti-Spoofing & Cross-Validation Anomaly Detector
        var tamperFlags = [];
        var isWebDriver = Boolean(nav.webdriver || win.__nightmare || win._phantom || win.callPhantom || win.__selenium_unwrapped);
        if (isWebDriver) tamperFlags.push('webdriver_automation_detected');

        // Check platform vs claimed OS
        if (os === 'windows' && !/Win/i.test(platform) && platform !== '') tamperFlags.push('os_platform_mismatch_windows');
        if (os === 'macos' && !/Mac/i.test(platform) && platform !== '') tamperFlags.push('os_platform_mismatch_macos');
        if (os === 'ios' && touchCapable === false) tamperFlags.push('ios_without_touch_contradiction');

        // Check GPU vs Claimed Mobile OS
        if ((os === 'ios' || os === 'android') && /NVIDIA|GeForce|Radeon|RTX|GTX/i.test(gpuRenderer)) {
            tamperFlags.push('mobile_os_desktop_gpu_contradiction');
        }

        // Check Chrome window object
        if (browser === 'chrome' && deviceType === 'desktop' && !win.chrome) {
            tamperFlags.push('chrome_window_object_missing');
        }

        var isSpoofed = tamperFlags.length > 0;
        var trustScore = Math.max(10, 100 - (tamperFlags.length * 25));
        var trustStatus = (trustScore >= 75) ? 'verified' : 'suspicious';

        // 6. Client System UI Mode Preference Detection (Dark / Light)
        var hasMatchMedia = typeof win.matchMedia === 'function';
        var isDarkPreferred = hasMatchMedia ? win.matchMedia('(prefers-color-scheme: dark)').matches : false;
        var isLightPreferred = hasMatchMedia ? win.matchMedia('(prefers-color-scheme: light)').matches : false;

        // Auto mode follows OS / Browser preference directly
        var systemScheme = isDarkPreferred ? 'dark' : (isLightPreferred ? 'light' : 'dark');

        var highContrast = hasMatchMedia && (win.matchMedia('(forced-colors: active)').matches || win.matchMedia('(prefers-contrast: more)').matches);
        var reducedMotion = hasMatchMedia && win.matchMedia('(prefers-reduced-motion: reduce)').matches;

        // 7. Theme Preference & Persistence (User Manual Choice > System Preference)
        var urlParams = new URLSearchParams(win.location.search || '');
        var paramTheme = urlParams.get('theme'); // ?theme=dark / light

        var storedTheme = null;
        var storedThemeMode = null;
        try {
            storedTheme = localStorage.getItem('acad_theme');
            storedThemeMode = localStorage.getItem('acad_theme_mode');
        } catch(eStorage) {}

        var effectiveTheme = systemScheme;
        var effectiveMode = 'auto';

        if (paramTheme === 'dark' || paramTheme === 'light') {
            effectiveTheme = paramTheme;
            effectiveMode = 'manual';
            try {
                localStorage.setItem('acad_theme', paramTheme);
                localStorage.setItem('acad_theme_mode', 'manual');
            } catch(e) {}
        } else if (storedThemeMode === 'manual' && (storedTheme === 'dark' || storedTheme === 'light')) {
            // User EXPLICITLY chose a manual theme previously - ALWAYS RESPECT AND PRESERVE IT
            effectiveTheme = storedTheme;
            effectiveMode = 'manual';
        } else {
            // Default Auto Mode: Cleanly follows Android / Samsung Browser system style in real-time!
            if (browser === 'samsung-browser' && !isLightPreferred) {
                effectiveTheme = 'dark';
            } else {
                effectiveTheme = systemScheme;
            }
            effectiveMode = 'auto';
            // Do NOT store stale manual override in localStorage
        }

        // 8. Synchronously apply comprehensive client & theme attributes on <html> element
        doc.setAttribute('data-theme', effectiveTheme);
        doc.setAttribute('data-theme-mode', effectiveMode);
        doc.setAttribute('data-system-scheme', systemScheme);
        doc.style.colorScheme = effectiveTheme;
        doc.style.setProperty('color-scheme', 'only ' + effectiveTheme);

        try {
            var metaColScheme = document.querySelector('meta[name="color-scheme"]');
            if (metaColScheme) {
                metaColScheme.content = 'only ' + effectiveTheme;
            }
        } catch(eMeta) {}

        doc.classList.remove('theme-dark', 'theme-light');
        doc.classList.add('theme-' + effectiveTheme);

        doc.setAttribute('data-client-device', deviceType);
        doc.setAttribute('data-client-os', os);
        doc.setAttribute('data-client-browser', browser);
        doc.setAttribute('data-client-screen', w + 'x' + h);
        doc.setAttribute('data-client-orientation', (w > h) ? 'landscape' : 'portrait');
        doc.setAttribute('data-client-touch', touchCapable ? 'true' : 'false');
        doc.setAttribute('data-client-dpr', (win.devicePixelRatio || 1).toString());
        doc.setAttribute('data-contrast-mode', highContrast ? 'high' : 'normal');
        doc.setAttribute('data-reduced-motion', reducedMotion ? 'true' : 'false');
        doc.setAttribute('data-client-trust', trustStatus);
        if (gpuRenderer && gpuRenderer !== 'unknown') {
            doc.setAttribute('data-client-gpu', gpuRenderer.substring(0, 80));
        }

        // Synchronously inject CSS helper classes on <html> for zero-latency styling
        if (deviceType === 'mobile') doc.classList.add('is-mobile');
        else if (deviceType === 'tablet') doc.classList.add('is-tablet');
        else doc.classList.add('is-desktop');

        if (os !== 'unknown') doc.classList.add('is-' + os);
        if (browser !== 'unknown') doc.classList.add('is-' + browser);
        if (/samsung/i.test(ua)) doc.classList.add('is-samsung');
        if (touchCapable) doc.classList.add('is-touch');
        if (w < 480) doc.classList.add('is-xs');
        else if (w < 768) doc.classList.add('is-sm');
        else if (w < 1024) doc.classList.add('is-md');
        else doc.classList.add('is-lg');

        // 9. Real-time Live Listener for Android System Theme Switch (Dark <-> Light in Quick Settings)
        if (hasMatchMedia) {
            try {
                var sysDarkQuery = win.matchMedia('(prefers-color-scheme: dark)');
                var onSchemeChange = function(e) {
                    try {
                        if (localStorage.getItem('acad_theme_mode') !== 'manual') {
                            var newTheme = e.matches ? 'dark' : 'light';
                            doc.setAttribute('data-theme', newTheme);
                            doc.setAttribute('data-system-scheme', newTheme);
                            doc.style.colorScheme = newTheme;
                            doc.style.setProperty('color-scheme', 'only ' + newTheme);
                            doc.classList.remove('theme-dark', 'theme-light');
                            doc.classList.add('theme-' + newTheme);
                            if (document.body) {
                                document.body.setAttribute('data-theme', newTheme);
                                document.body.style.colorScheme = newTheme;
                                document.body.style.setProperty('color-scheme', 'only ' + newTheme);
                                document.body.classList.remove('theme-dark', 'theme-light');
                                document.body.classList.add('theme-' + newTheme);
                            }
                            try {
                                var metaC = document.querySelector('meta[name="color-scheme"]');
                                if (metaC) metaC.content = 'only ' + newTheme;
                            } catch(eMC) {}
                            if (win.acadTheme && typeof win.acadTheme._syncToggles === 'function') {
                                win.acadTheme._syncToggles(newTheme);
                            }
                        }
                    } catch(errScheme) {}
                };
                if (sysDarkQuery.addEventListener) {
                    sysDarkQuery.addEventListener('change', onSchemeChange);
                } else if (sysDarkQuery.addListener) {
                    sysDarkQuery.addListener(onSchemeChange);
                }
            } catch(eListener) {}
        }

        // 10. Global Safe Theme Toggle Controller
        window.__toggleAcadTheme = function(e) {
            if (e && e.preventDefault) e.preventDefault();
            var current = doc.getAttribute('data-theme') || 'dark';
            var next = current === 'dark' ? 'light' : 'dark';
            doc.setAttribute('data-theme', next);
            doc.setAttribute('data-theme-mode', 'manual');
            doc.style.colorScheme = next;
            doc.style.setProperty('color-scheme', 'only ' + next);
            doc.classList.remove('theme-dark', 'theme-light');
            doc.classList.add('theme-' + next);
            if (document.body) {
                document.body.setAttribute('data-theme', next);
                document.body.style.colorScheme = next;
                document.body.style.setProperty('color-scheme', 'only ' + next);
                document.body.classList.remove('theme-dark', 'theme-light');
                document.body.classList.add('theme-' + next);
            }
            try {
                var metaT = document.querySelector('meta[name="color-scheme"]');
                if (metaT) metaT.content = 'only ' + next;
            } catch(eMT) {}
            try {
                localStorage.setItem('acad_theme', next);
                localStorage.setItem('acad_theme_mode', 'manual');
            } catch(errSave) {}
            var toggles = document.querySelectorAll('.island-theme-toggle');
            toggles.forEach(function(btn) {
                var sunIcon = btn.querySelector('.icon-sun');
                var moonIcon = btn.querySelector('.icon-moon');
                if (sunIcon) sunIcon.style.display = (next === 'dark') ? 'inline-block' : 'none';
                if (moonIcon) moonIcon.style.display = (next === 'light') ? 'inline-block' : 'none';
                btn.setAttribute('aria-label', next === 'dark' ? 'Switch to Light Mode' : 'Switch to Dark Mode');
                btn.setAttribute('title', next === 'dark' ? 'Ganti ke Mode Terang' : 'Ganti ke Mode Gelap');
            });
            try {
                window.dispatchEvent(new CustomEvent('acadThemeChange', { detail: { theme: next } }));
            } catch(eEvt) {}
        };

        // Sync body as soon as DOM is ready
        document.addEventListener('DOMContentLoaded', function() {
            var activeTheme = doc.getAttribute('data-theme') || 'dark';
            if (document.body) {
                document.body.setAttribute('data-theme', activeTheme);
                document.body.style.colorScheme = activeTheme;
                document.body.style.setProperty('color-scheme', 'only ' + activeTheme);
                document.body.classList.remove('theme-dark', 'theme-light');
                document.body.classList.add('theme-' + activeTheme);
            }
            try {
                var metaD = document.querySelector('meta[name="color-scheme"]');
                if (metaD) metaD.content = 'only ' + activeTheme;
            } catch(eMD) {}
        });

        // Store early telemetry signature for background engine
        win.__acadEarlyFingerprint = {
            deviceType: deviceType,
            os: os,
            browser: browser,
            systemScheme: systemScheme,
            appliedTheme: effectiveTheme,
            mode: effectiveMode,
            screenWidth: w,
            screenHeight: h,
            touchCapable: touchCapable,
            pixelRatio: win.devicePixelRatio || 1,
            gpuRenderer: gpuRenderer,
            gpuVendor: gpuVendor,
            isSpoofed: isSpoofed,
            trustScore: trustScore,
            tamperFlags: tamperFlags,
            initTime: Date.now()
        };
    } catch(err) {
        // High-resilience fallback
        document.documentElement.setAttribute('data-theme', 'dark');
        document.documentElement.style.colorScheme = 'dark';
    }
})();
</script>

<!-- ACAD-CSIRT Zero-Lock Root Viewport Scroll Architecture -->
<style id="acad-zero-lock-scroll-architecture">
html {
    width: 100% !important;
    overflow-x: hidden !important;
    overflow-y: auto !important;
    height: auto !important;
    scroll-behavior: auto !important;
}
body {
    width: 100% !important;
    overflow-x: hidden !important;
    overflow-y: auto !important;
    min-height: 100vh !important;
    height: auto !important;
}
html.reader-open,
body.reader-open,
html.modal-open,
body.modal-open,
html.buku-modal-open,
body.buku-modal-open {
    overflow: hidden !important;
    overflow-y: hidden !important;
    height: 100% !important;
}

html.modal-open .acad-island-navbar,
body.modal-open .acad-island-navbar,
html.modal-open #acadFloatingNavbar,
body.modal-open #acadFloatingNavbar,
html.modal-open .acad-top-promo-banner,
body.modal-open .acad-top-promo-banner,
html.modal-open .reader-island-navbar,
body.modal-open .reader-island-navbar,
html.buku-modal-open .acad-island-navbar,
body.buku-modal-open .acad-island-navbar,
html.buku-modal-open #acadFloatingNavbar,
body.buku-modal-open #acadFloatingNavbar,
html.buku-modal-open .acad-top-promo-banner,
body.buku-modal-open .acad-top-promo-banner,
html.buku-modal-open .reader-island-navbar,
body.buku-modal-open .reader-island-navbar,
html.reader-open .acad-island-navbar,
body.reader-open .acad-island-navbar,
html.reader-open #acadFloatingNavbar,
body.reader-open #acadFloatingNavbar {
    opacity: 0 !important;
    visibility: hidden !important;
    pointer-events: none !important;
    z-index: -1 !important;
    transition: opacity 0.2s ease, visibility 0.2s ease;
}
.acad-home-wrapper,
.directory-page-wrapper,
.acad-history-wrapper,
#page,
.site {
    width: 100% !important;
    max-width: 100vw !important;
    overflow-x: clip !important;
    box-sizing: border-box !important;
}
.acad-modal-backdrop:not(.open):not(.active),
.acad-fullscreen-reader:not(.open):not(.active),
.adigsi-fullscreen-page-overlay:not(.is-active) {
    display: none !important;
    visibility: hidden !important;
    pointer-events: none !important;
}
</style>

<!-- Universal ACAD-CSIRT Mobile Navbar Drawer Controller -->
<script id="acadcsirt-universal-mobile-menu">
(function() {
    window.__toggleAcadMobileMenu = function(btn, e) {
        if (e) {
            if (e.preventDefault) e.preventDefault();
            if (e.stopPropagation) e.stopPropagation();
        }
        btn = btn || (e && e.target && e.target.closest('.island-mobile-toggle')) || document.getElementById('homeMobileToggle') || document.querySelector('.island-mobile-toggle');
        var navbar = (btn && btn.closest('.acad-island-navbar')) || document.getElementById('dynamicIslandHome') || document.querySelector('.acad-island-navbar') || document;
        var drawer = (navbar && navbar.querySelector('.island-mobile-drawer')) || document.getElementById('homeMobileDrawer') || document.querySelector('.island-mobile-drawer');
        if (!drawer) return;
        
        var isOpen = drawer.classList.contains('open') || drawer.classList.contains('active');
        if (isOpen) {
            drawer.classList.remove('open', 'active');
            if (btn) {
                var icon = btn.querySelector('i');
                if (icon) {
                    icon.classList.remove('fa-xmark', 'fa-times');
                    icon.classList.add('fa-bars');
                }
            }
        } else {
            drawer.classList.add('open', 'active');
            if (btn) {
                var icon = btn.querySelector('i');
                if (icon) {
                    icon.classList.remove('fa-bars');
                    icon.classList.add('fa-xmark');
                }
            }
        }
    };

    document.addEventListener('click', function(e) {
        var toggleBtn = e.target.closest('.island-mobile-toggle');
        if (toggleBtn) {
            window.__toggleAcadMobileMenu(toggleBtn, e);
            return;
        }
        var openDrawers = document.querySelectorAll('.island-mobile-drawer.open, .island-mobile-drawer.active');
        if (openDrawers.length > 0 && !e.target.closest('.island-mobile-drawer') && !e.target.closest('.island-mobile-toggle')) {
            openDrawers.forEach(function(d) {
                d.classList.remove('open', 'active');
            });
            document.querySelectorAll('.island-mobile-toggle i').forEach(function(icon) {
                icon.classList.remove('fa-xmark', 'fa-times');
                icon.classList.add('fa-bars');
            });
        }
    });
})();
</script>
<style id="acad-universal-mobile-drawer-css">
.acad-island-navbar .island-mobile-drawer.open,
.acad-island-navbar .island-mobile-drawer.active,
.island-mobile-drawer.open,
.island-mobile-drawer.active {
    display: flex !important;
    z-index: 99999999 !important;
}
</style>
