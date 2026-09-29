/**
 * ACAD-CSIRT Adaptive UI Engine
 * ═══════════════════════════════════════════════════════════════════════════
 * Runs IMMEDIATELY (inline, before DOM/CSS render) to prevent FOUC.
 * Handles TWO concerns in a single file:
 *
 * [A] DEVICE & BROWSER DETECTION
 *     Injects classes on <html> for CSS to consume:
 *     · Device   : is-mobile | is-tablet | is-desktop
 *     · OS       : is-android | is-ios | is-windows | is-macos | is-linux
 *     · Brand    : is-samsung | is-huawei | is-xiaomi | is-oppo | is-vivo
 *     · Browser  : is-chrome | is-safari | is-firefox | is-edge | is-samsung-browser
 *     · Touch    : is-touch | is-no-touch
 *     · PWA      : is-pwa
 *     · Screen   : is-xs (<480) | is-sm (480-767) | is-md (768-1023) | is-lg (≥1024)
 *
 * [B] DARK / LIGHT MODE ENGINE
 *     · Auto-detects OS preference via prefers-color-scheme
 *     · Persists manual user choice in localStorage ('acad_theme')
 *     · Syncs across all theme toggle buttons (.island-theme-toggle)
 *     · Reacts live if OS changes theme while page is open
 *     · Exposes window.__toggleAcadTheme() for toggle buttons
 *     · Exposes window.acadTheme API for other scripts
 *
 * Global APIs exposed:
 *     window.acadDevice  → { isMobile, isTablet, isDesktop, isAndroid, isIOS, ... }
 *     window.acadTheme   → { current, set(t), toggle(), onchange(fn) }
 *     window.__toggleAcadTheme(e) → called by theme toggle buttons (onclick)
 * ═══════════════════════════════════════════════════════════════════════════
 */
(function () {
  'use strict';

  var html = document.documentElement;
  var ua   = navigator.userAgent || '';

  /* ══════════════════════════════════════════════════════════════════════
     A. DEVICE & BROWSER DETECTION
     ══════════════════════════════════════════════════════════════════════ */

  // ── A1. OS ───────────────────────────────────────────────────────────────
  var isAndroid = /android/i.test(ua);
  var isIOS     = /iphone|ipad|ipod/i.test(ua) ||
                  (navigator.platform === 'MacIntel' && navigator.maxTouchPoints > 1);
  var isWindows = /windows nt/i.test(ua);
  var isMacOS   = /macintosh/i.test(ua) && !isIOS;
  var isLinux   = /linux/i.test(ua) && !isAndroid;

  if (isAndroid) html.classList.add('is-android');
  if (isIOS)     html.classList.add('is-ios');
  if (isWindows) html.classList.add('is-windows');
  if (isMacOS)   html.classList.add('is-macos');
  if (isLinux)   html.classList.add('is-linux');

  // ── A2. Brand ────────────────────────────────────────────────────────────
  if (/samsung/i.test(ua))             html.classList.add('is-samsung');
  if (/huawei|honor/i.test(ua))        html.classList.add('is-huawei');
  if (/xiaomi|redmi|poco/i.test(ua))   html.classList.add('is-xiaomi');
  if (/oppo|realme|oneplus/i.test(ua)) html.classList.add('is-oppo');
  if (/vivo/i.test(ua))                html.classList.add('is-vivo');

  // ── A3. Device Type ──────────────────────────────────────────────────────
  var isTablet  = /tablet|ipad/i.test(ua) || (isAndroid && !/mobile/i.test(ua));
  var isMobile  = !isTablet && (isAndroid || isIOS || /mobile|phone|blackberry|windows phone/i.test(ua));
  var isDesktop = !isMobile && !isTablet;

  if (isMobile)  html.classList.add('is-mobile');
  if (isTablet)  html.classList.add('is-tablet');
  if (isDesktop) html.classList.add('is-desktop');

  // ── A4. Browser ──────────────────────────────────────────────────────────
  var isSamsungBrowser = /samsungbrowser/i.test(ua);
  var isEdge    = /edg\//i.test(ua);
  var isFirefox = /firefox/i.test(ua);
  var isChrome  = /chrome/i.test(ua) && !isEdge && !isSamsungBrowser;
  var isSafari  = /safari/i.test(ua) && !isChrome && !isSamsungBrowser;

  if (isSamsungBrowser) html.classList.add('is-samsung-browser');
  if (isEdge)           html.classList.add('is-edge');
  if (isFirefox)        html.classList.add('is-firefox');
  if (isChrome)         html.classList.add('is-chrome');
  if (isSafari)         html.classList.add('is-safari');

  // ── A5. Touch ────────────────────────────────────────────────────────────
  var isTouch = ('ontouchstart' in window) || (navigator.maxTouchPoints > 0);
  html.classList.add(isTouch ? 'is-touch' : 'is-no-touch');

  // ── A6. PWA ──────────────────────────────────────────────────────────────
  var isPWA = window.matchMedia('(display-mode: standalone)').matches ||
              window.navigator.standalone === true;
  if (isPWA) html.classList.add('is-pwa');

  // ── A7. Screen Breakpoint (reactive to resize) ───────────────────────────
  function applyBreakpoint() {
    var w = window.innerWidth;
    html.classList.remove('is-xs', 'is-sm', 'is-md', 'is-lg');
    if      (w < 480)  html.classList.add('is-xs');
    else if (w < 768)  html.classList.add('is-sm');
    else if (w < 1024) html.classList.add('is-md');
    else               html.classList.add('is-lg');
  }
  applyBreakpoint();
  window.addEventListener('resize', applyBreakpoint);

  // ── A8. Global device API ─────────────────────────────────────────────────
  window.acadDevice = {
    isMobile:         isMobile,
    isTablet:         isTablet,
    isDesktop:        isDesktop,
    isAndroid:        isAndroid,
    isIOS:            isIOS,
    isSamsung:        /samsung/i.test(ua),
    isSamsungBrowser: isSamsungBrowser,
    isChrome:         isChrome,
    isSafari:         isSafari,
    isFirefox:        isFirefox,
    isEdge:           isEdge,
    isTouch:          isTouch,
    isPWA:            isPWA,
    ua:               ua
  };

  /* ══════════════════════════════════════════════════════════════════════
     B. DARK / LIGHT MODE ENGINE
     ══════════════════════════════════════════════════════════════════════ */

  var STORAGE_KEY      = 'acad_theme';        // 'dark' | 'light'
  var STORAGE_MODE_KEY = 'acad_theme_mode';   // 'auto' | 'manual'
  var _listeners       = [];

  /** OS-level preference via matchMedia */
  var sysDarkMQ = window.matchMedia ? window.matchMedia('(prefers-color-scheme: dark)') : null;

  /**
   * Resolve which theme to use:
   *   1. If user manually chose → use that.
   *   2. Else follow OS preference.
   *   3. Fallback: dark.
   */
  function resolveTheme() {
    try {
      var mode  = localStorage.getItem(STORAGE_MODE_KEY);
      var saved = localStorage.getItem(STORAGE_KEY);
      if (mode === 'manual' && (saved === 'dark' || saved === 'light')) return saved;
    } catch (e) {}
    // Auto: follow OS
    if (sysDarkMQ) return sysDarkMQ.matches ? 'dark' : 'light';
    return 'dark'; // Fallback
  }

  /**
   * Apply theme: set data-theme on <html>, update toggle icons, fire listeners.
   * @param {string} theme - 'dark' | 'light'
   * @param {boolean} [persist] - save to localStorage (default false)
   */
  function applyTheme(theme, persist) {
    theme = (theme === 'light') ? 'light' : 'dark';

    // ① Set attribute on <html>
    html.setAttribute('data-theme', theme);
    html.style.colorScheme = theme;
    html.style.setProperty('color-scheme', 'only ' + theme);

    // ② Add convenience class
    html.classList.remove('theme-dark', 'theme-light');
    html.classList.add('theme-' + theme);

    if (document.body) {
      document.body.setAttribute('data-theme', theme);
      document.body.style.colorScheme = theme;
      document.body.style.setProperty('color-scheme', 'only ' + theme);
      document.body.classList.remove('theme-dark', 'theme-light');
      document.body.classList.add('theme-' + theme);
    }

    try {
      var metaScheme = document.querySelector('meta[name="color-scheme"]');
      if (metaScheme) {
        metaScheme.content = 'only ' + theme;
      }
    } catch (eM) {}

    // ③ Persist only when explicitly requested (manual user action)
    if (persist === true) {
      try {
        localStorage.setItem(STORAGE_KEY, theme);
        localStorage.setItem(STORAGE_MODE_KEY, 'manual');
      } catch (e) {}
    }

    // ④ Sync ALL toggle buttons (icon sun/moon swap)
    function syncToggles() {
      var toggles = document.querySelectorAll('.island-theme-toggle');
      toggles.forEach(function (btn) {
        var sunIcon  = btn.querySelector('.icon-sun');
        var moonIcon = btn.querySelector('.icon-moon');
        if (sunIcon)  sunIcon.style.display  = (theme === 'dark')  ? 'inline-block' : 'none';
        if (moonIcon) moonIcon.style.display = (theme === 'light') ? 'inline-block' : 'none';
        btn.setAttribute('aria-label', theme === 'dark' ? 'Switch to Light Mode' : 'Switch to Dark Mode');
        btn.setAttribute('title', theme === 'dark' ? 'Ganti ke Mode Terang' : 'Ganti ke Mode Gelap');
      });
    }

    if (document.readyState === 'loading') {
      document.addEventListener('DOMContentLoaded', syncToggles);
    } else {
      syncToggles();
    }

    // ⑤ Fire change listeners
    _listeners.forEach(function (fn) { try { fn(theme); } catch (e) {} });

    // ⑥ Dispatch custom event for other scripts
    try {
      window.dispatchEvent(new CustomEvent('acadThemeChange', { detail: { theme: theme } }));
    } catch (e) {}
  }

  // ── B1. Initial Apply (runs before CSS paint — prevents FOUC) ────────────
  applyTheme(resolveTheme(), false);

  // ── B2. React live if OS changes theme (only when mode = 'auto') ─────────
  if (sysDarkMQ && sysDarkMQ.addEventListener) {
    sysDarkMQ.addEventListener('change', function (e) {
      try {
        if (localStorage.getItem(STORAGE_MODE_KEY) !== 'manual') {
          applyTheme(e.matches ? 'dark' : 'light', false);
        }
      } catch (err) { applyTheme(e.matches ? 'dark' : 'light', false); }
    });
  }

  // ── B3. Toggle Function (called by onclick on .island-theme-toggle) ───────
  window.__toggleAcadTheme = function (e) {
    if (e && e.preventDefault) e.preventDefault();
    var current = html.getAttribute('data-theme') || 'dark';
    var next    = (current === 'dark') ? 'light' : 'dark';
    applyTheme(next, true);
  };

  // ── B4. Public API ────────────────────────────────────────────────────────
  window.acadTheme = {
    /** Current theme string: 'dark' | 'light' */
    get current() { return html.getAttribute('data-theme') || 'dark'; },

    /** Programmatically set theme ('dark' | 'light'). Pass manual=true to persist. */
    set: function (theme, manual) {
      applyTheme(theme, true);
      if (manual) {
        try { localStorage.setItem(STORAGE_MODE_KEY, 'manual'); } catch (e) {}
      }
    },

    /** Toggle between dark and light */
    toggle: function () { window.__toggleAcadTheme(); },

    /** Reset to OS auto-detect */
    resetToAuto: function () {
      try {
        localStorage.removeItem(STORAGE_KEY);
        localStorage.removeItem(STORAGE_MODE_KEY);
      } catch (e) {}
      applyTheme(resolveTheme(), false);
    },

    /** Register callback fired whenever theme changes. fn(theme: string) */
    onchange: function (fn) { if (typeof fn === 'function') _listeners.push(fn); },

    /** Get OS preference, ignoring user override */
    osPrefers: function () { return (sysDarkMQ && sysDarkMQ.matches) ? 'dark' : 'light'; },

    /** Is user choice different from OS? */
    isOverridden: function () {
      try { return localStorage.getItem(STORAGE_MODE_KEY) === 'manual'; } catch (e) { return false; }
    }
  };

})();
