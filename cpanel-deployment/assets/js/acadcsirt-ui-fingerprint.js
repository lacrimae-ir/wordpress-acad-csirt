/**
 * ACAD-CSIRT Headless Client Fingerprinting & UI Auto-Correction Engine
 * 
 * 1. Fingerprinting detection: Detects device characteristics, browser, OS, display metrics.
 * 2. UI mode: Detects whether client/device is using Dark Mode or Light Mode.
 * 3. Dark or light mode: Automatically synchronizes with device/browser OS theme preference.
 * 4. Detect the device client: Classifies client as desktop, tablet, or mobile in real time.
 * 5. Auto correction: Automatically corrects layout, overflow, touch ergonomics, and theme state.
 * 
 * Completely automatic and invisible in the background - zero modal popups, zero footer buttons.
 *
 * @version 2.0.0
 * @author ACAD-CSIRT Technology Architecture Team
 */
(function(window, document) {
  'use strict';

  // Audit log registry for telemetry & debugging
  window.__acadThemeAuditLog = window.__acadThemeAuditLog || [];

  function recordAudit(action, detail, source) {
    var entry = {
      timestamp: new Date().toISOString(),
      action: action,
      detail: detail,
      source: source || 'engine',
      theme: document.documentElement.getAttribute('data-theme') || 'unknown',
      device: document.documentElement.getAttribute('data-client-device') || 'unknown'
    };
    window.__acadThemeAuditLog.push(entry);
    if (window.__acadThemeAuditLog.length > 50) {
      window.__acadThemeAuditLog.shift();
    }
  }

  // Fast 32-bit FNV-1a hash helper for deterministic fingerprint signature
  function generateHash(str) {
    var hash = 0x811c9dc5;
    for (var i = 0; i < str.length; i++) {
      hash ^= str.charCodeAt(i);
      hash += (hash << 1) + (hash << 4) + (hash << 7) + (hash << 8) + (hash << 24);
    }
    return ('0000000' + (hash >>> 0).toString(16)).substr(-8).toUpperCase();
  }

  // Check if a function is a genuine browser native function
  function isNativeFunction(fn) {
    return typeof fn === 'function' && /\{\s*\[native code\]\s*\}/.test(Function.prototype.toString.call(fn));
  }

  /**
   * Hardware WebGL GPU Extraction
   */
  function getWebGLHardwareInfo() {
    var info = { vendor: 'generic', renderer: 'unknown' };
    try {
      var canvas = document.createElement('canvas');
      var gl = canvas.getContext('webgl') || canvas.getContext('experimental-webgl');
      if (gl) {
        var dbg = gl.getExtension('WEBGL_debug_renderer_info');
        if (dbg) {
          info.vendor = gl.getParameter(dbg.UNMASKED_VENDOR_WEBGL) || 'generic';
          info.renderer = gl.getParameter(dbg.UNMASKED_RENDERER_WEBGL) || 'generic';
        }
      }
    } catch(e) {}
    return info;
  }

  /**
   * Hardware-dependent Canvas 2D Graphic Hash
   */
  function generateCanvasFingerprint() {
    try {
      var canvas = document.createElement('canvas');
      canvas.width = 240;
      canvas.height = 60;
      var ctx = canvas.getContext('2d');
      if (!ctx) return 'no-canvas-2d';

      ctx.textBaseline = 'top';
      ctx.font = "14px 'Arial', 'Segoe UI', sans-serif";
      ctx.textBaseline = 'alphabetic';
      ctx.fillStyle = '#b85035';
      ctx.fillRect(125, 1, 62, 20);

      ctx.fillStyle = '#0f172a';
      ctx.fillText('ACAD-CSIRT 🛡️ 2026', 4, 17);
      ctx.fillStyle = 'rgba(184, 80, 53, 0.85)';
      ctx.fillText('Tamper-Resistant Fingerprint', 4, 38);

      ctx.beginPath();
      ctx.arc(60, 48, 15, 0, Math.PI * 2, true);
      ctx.closePath();
      ctx.stroke();

      return generateHash(canvas.toDataURL());
    } catch(e) {
      return 'canvas-restricted';
    }
  }

  /**
   * Anti-Tampering & Cross-Validation Anomaly Detector
   */
  function detectTamperingAndSpoofing(metrics) {
    var flags = [];
    var nav = navigator || {};
    var win = window;

    // 1. Automated / Headless Browser Detection
    var isWebDriver = Boolean(nav.webdriver || win.__nightmare || win._phantom || win.callPhantom || win.__selenium_unwrapped);
    if (isWebDriver) {
      flags.push('webdriver_automation_detected');
    }

    // 2. Prototype Hooking Detection (Check if userAgent getter was overridden)
    try {
      var desc = Object.getOwnPropertyDescriptor(Navigator.prototype, 'userAgent');
      if (desc && desc.get && !isNativeFunction(desc.get)) {
        flags.push('navigator_useragent_getter_hooked');
      }
    } catch(e) {}

    // 3. Platform vs Claimed OS Contradictions
    var platform = metrics.platform || '';
    if (metrics.os === 'windows' && !/Win/i.test(platform) && platform !== '') {
      flags.push('os_platform_mismatch_windows');
    }
    if (metrics.os === 'macos' && !/Mac/i.test(platform) && platform !== '') {
      flags.push('os_platform_mismatch_macos');
    }
    if (metrics.os === 'ios' && metrics.touchCapable === false) {
      flags.push('ios_without_touch_contradiction');
    }

    // 4. Hardware GPU vs Claimed Mobile Device Contradictions
    var gpu = metrics.gpuRenderer || '';
    if ((metrics.os === 'ios' || metrics.os === 'android') && /NVIDIA|GeForce|Radeon|RTX|GTX/i.test(gpu)) {
      flags.push('mobile_os_desktop_gpu_contradiction');
    }

    // 5. Chrome Object vs Claimed Chrome Browser
    if (metrics.browser === 'chrome' && metrics.deviceType === 'desktop' && !win.chrome) {
      flags.push('chrome_window_object_missing');
    }

    var isSpoofed = flags.length > 0;
    var trustScore = Math.max(10, 100 - (flags.length * 25));
    var trustStatus = (trustScore >= 75) ? 'verified' : 'suspicious';

    return {
      isSpoofed: isSpoofed,
      trustScore: trustScore,
      trustStatus: trustStatus,
      tamperFlags: flags
    };
  }

  /**
   * 1 & 4. Client Fingerprinting & Device Client Detection Engine
   */
  function collectClientFingerprint() {
    var nav = navigator || {};
    var scr = window.screen || {};
    var ua = nav.userAgent || '';
    var platform = nav.platform || (nav.userAgentData && nav.userAgentData.platform) || '';

    // Screen & Viewport Metrics
    var screenWidth = scr.width || window.innerWidth;
    var screenHeight = scr.height || window.innerHeight;
    var viewportWidth = window.innerWidth || document.documentElement.clientWidth;
    var viewportHeight = window.innerHeight || document.documentElement.clientHeight;
    var pixelRatio = window.devicePixelRatio || 1;
    var orientation = (viewportWidth > viewportHeight) ? 'landscape' : 'portrait';
    var touchCapable = ('ontouchstart' in window) || (nav.maxTouchPoints > 0);

    // Device Category Fingerprinting (Mobile, Tablet, Desktop)
    var isMobileUA = /Android|webOS|iPhone|iPod|BlackBerry|IEMobile|Opera Mini/i.test(ua);
    var isTabletUA = /iPad|Tablet|PlayBook|Silk/i.test(ua) || (platform === 'MacIntel' && nav.maxTouchPoints > 1);

    var deviceType = 'desktop';
    if (isTabletUA || (touchCapable && viewportWidth > 768 && viewportWidth <= 1024)) {
      deviceType = 'tablet';
    } else if (isMobileUA || viewportWidth <= 768) {
      deviceType = 'mobile';
    }

    // OS Detection
    var os = 'unknown';
    var osVersion = '';
    if (/Win/i.test(ua) || /Win/i.test(platform)) {
      os = 'windows';
      if (/Windows NT 10.0/i.test(ua)) osVersion = '10 / 11';
      else if (/Windows NT 6.3/i.test(ua)) osVersion = '8.1';
      else if (/Windows NT 6.1/i.test(ua)) osVersion = '7';
    } else if (/iPhone|iPad|iPod/i.test(ua)) {
      os = 'ios';
      var v = ua.match(/OS (\d+)_/i);
      if (v) osVersion = v[1];
    } else if (/Mac/i.test(ua) || /Mac/i.test(platform)) {
      os = 'macos';
      var mv = ua.match(/Mac OS X (\d+[._]\d+)/i);
      if (mv) osVersion = mv[1].replace('_', '.');
    } else if (/Android/i.test(ua)) {
      os = 'android';
      var av = ua.match(/Android (\d+(\.\d+)?)/i);
      if (av) osVersion = av[1];
    } else if (/CrOS/i.test(ua)) {
      os = 'chromeos';
    } else if (/Linux/i.test(ua) || /Linux/i.test(platform)) {
      os = 'linux';
    }

    // Browser Engine Detection
    var browser = 'unknown';
    var browserVer = '';
    var edgeMatch = ua.match(/Edg\/(\d+)/i);
    var operaMatch = ua.match(/OPR\/(\d+)/i);
    var chromeMatch = ua.match(/Chrome\/(\d+)/i);
    var firefoxMatch = ua.match(/Firefox\/(\d+)/i);
    var safariMatch = ua.match(/Version\/(\d+).*Safari/i);

    if (edgeMatch) {
      browser = 'edge';
      browserVer = edgeMatch[1];
    } else if (operaMatch) {
      browser = 'opera';
      browserVer = operaMatch[1];
    } else if (chromeMatch) {
      browser = 'chrome';
      browserVer = chromeMatch[1];
    } else if (firefoxMatch) {
      browser = 'firefox';
      browserVer = firefoxMatch[1];
    } else if (safariMatch) {
      browser = 'safari';
      browserVer = safariMatch[1];
    }

    // Hardware WebGL GPU & Canvas 2D Extraction
    var gpuInfo = getWebGLHardwareInfo();
    var canvasHash = generateCanvasFingerprint();

    // Anti-Spoofing & Tamper Evaluation
    var tamperEvaluation = detectTamperingAndSpoofing({
      os: os,
      browser: browser,
      platform: platform,
      deviceType: deviceType,
      touchCapable: touchCapable,
      gpuRenderer: gpuInfo.renderer
    });

    // 2. UI Mode & System Preferences
    var hasMatchMedia = typeof window.matchMedia === 'function';
    var isDarkPreferred = hasMatchMedia ? window.matchMedia('(prefers-color-scheme: dark)').matches : false;
    var isLightPreferred = hasMatchMedia ? window.matchMedia('(prefers-color-scheme: light)').matches : false;

    // ACAD-CSIRT defaults to dark mode, and directly reflects device OS preference
    var systemScheme = isDarkPreferred ? 'dark' : (isLightPreferred ? 'light' : 'dark');

    var moreContrast = hasMatchMedia ? window.matchMedia('(prefers-contrast: more)').matches : false;
    var forcedColors = hasMatchMedia ? window.matchMedia('(forced-colors: active)').matches : false;
    var contrastPreference = (forcedColors || moreContrast) ? 'high' : 'normal';
    var reducedMotion = hasMatchMedia ? window.matchMedia('(prefers-reduced-motion: reduce)').matches : false;
    var hdrCapable = hasMatchMedia ? window.matchMedia('(dynamic-range: high)').matches : false;
    var colorGamut = hasMatchMedia ? (window.matchMedia('(color-gamut: p3)').matches ? 'P3' : 'sRGB') : 'sRGB';

    // Generate Tamper-Resistant Deterministic Fingerprint
    // Combines text metrics with hardware GPU, canvas rasterizer hash, and touch metrics
    var rawMetrics = [
      deviceType, os, osVersion, browser, browserVer,
      screenWidth, screenHeight, pixelRatio,
      touchCapable, systemScheme,
      gpuInfo.renderer, canvasHash,
      tamperEvaluation.isSpoofed ? 'tampered' : 'authentic'
    ].join('||');

    var fingerprintId = 'ACAD-' + generateHash(rawMetrics);

    return {
      fingerprintId: fingerprintId,
      deviceType: deviceType,
      os: os,
      osVersion: osVersion,
      browser: browser,
      browserVer: browserVer,
      gpuRenderer: gpuInfo.renderer,
      gpuVendor: gpuInfo.vendor,
      canvasHash: canvasHash,
      isSpoofed: tamperEvaluation.isSpoofed,
      trustScore: tamperEvaluation.trustScore,
      trustStatus: tamperEvaluation.trustStatus,
      tamperFlags: tamperEvaluation.tamperFlags,
      systemScheme: systemScheme,
      isDarkPreferred: isDarkPreferred,
      isLightPreferred: isLightPreferred,
      contrastPreference: contrastPreference,
      reducedMotion: reducedMotion,
      hdrCapable: hdrCapable,
      colorGamut: colorGamut,
      pixelRatio: pixelRatio,
      screenWidth: screenWidth,
      screenHeight: screenHeight,
      viewportWidth: viewportWidth,
      viewportHeight: viewportHeight,
      orientation: orientation,
      touchCapable: touchCapable,
      timestamp: Date.now()
    };
  }

  /**
   * 3 & 5. Headless Automatic Theme & Layout Auto-Correction Engine
   */
  var AutoCorrectionEngine = {
    fingerprint: null,
    resizeTimer: null,
    listenersAttached: false,

    init: function() {
      this.fingerprint = collectClientFingerprint();
      window.acadClientFingerprint = this.fingerprint;

      // 1. Execute automatic UI theme correction (syncing with device dark/light mode)
      this.autoCorrectTheme();

      // 2. Execute automatic layout & viewport overflow correction
      this.autoCorrectLayout();

      // 3. Attach real-time listeners (matchMedia live change, storage, resize)
      this.attachListeners();

      recordAudit('engine-ready', 'Headless auto-correction active: ' + this.fingerprint.deviceType + ' on ' + this.fingerprint.os, 'auto');
    },

    /**
     * Theme Auto-Correction:
     * Synchronizes UI mode automatically with client device OS preference.
     * Ensures dark mode on devices set to dark mode, purging stale light overrides.
     */
    autoCorrectTheme: function() {
      this.fingerprint = collectClientFingerprint();
      var doc = document.documentElement;

      var isDarkPreferred = this.fingerprint.isDarkPreferred;
      var systemScheme = this.fingerprint.systemScheme;

      var storedTheme = localStorage.getItem('acad_theme');
      var storedMode = localStorage.getItem('acad_theme_mode') || 'auto';

      var targetTheme = systemScheme;

      if (storedTheme === 'dark' || storedTheme === 'light') {
        // User explicit selection always takes precedence across navigation
        targetTheme = storedTheme;
        storedMode = (storedMode === 'auto') ? 'auto' : 'manual';
      } else {
        // Automatic: Follow client device preference
        targetTheme = systemScheme;
        storedMode = 'auto';
        try {
          localStorage.setItem('acad_theme', targetTheme);
          localStorage.setItem('acad_theme_mode', 'auto');
        } catch(e) {}
      }

      this.applyTheme(targetTheme, 'auto-system', storedMode);
    },

    applyTheme: function(theme, source, mode) {
      theme = (theme === 'light') ? 'light' : 'dark';
      mode = mode || 'auto';
      source = source || 'engine';

      var doc = document.documentElement;
      var prevTheme = doc.getAttribute('data-theme');

      // Set all client and theme attributes on root <html>
      doc.setAttribute('data-theme', theme);
      doc.setAttribute('data-theme-mode', mode);
      doc.setAttribute('data-theme-source', source);

      if (this.fingerprint) {
        doc.setAttribute('data-client-device', this.fingerprint.deviceType);
        doc.setAttribute('data-client-os', this.fingerprint.os);
        doc.setAttribute('data-client-browser', this.fingerprint.browser);
        doc.setAttribute('data-client-screen', this.fingerprint.viewportWidth + 'x' + this.fingerprint.viewportHeight);
        doc.setAttribute('data-client-orientation', this.fingerprint.orientation);
        doc.setAttribute('data-client-touch', this.fingerprint.touchCapable ? 'true' : 'false');
        doc.setAttribute('data-client-dpr', this.fingerprint.pixelRatio.toString());
        doc.setAttribute('data-system-scheme', this.fingerprint.systemScheme);
        doc.setAttribute('data-contrast-mode', this.fingerprint.contrastPreference);
        doc.setAttribute('data-reduced-motion', this.fingerprint.reducedMotion ? 'true' : 'false');
        doc.setAttribute('data-client-trust', this.fingerprint.trustStatus || 'verified');
        doc.setAttribute('data-client-spoofed', this.fingerprint.isSpoofed ? 'true' : 'false');
        if (this.fingerprint.gpuRenderer && this.fingerprint.gpuRenderer !== 'unknown') {
          doc.setAttribute('data-client-gpu', this.fingerprint.gpuRenderer.substring(0, 80));
        }
      }

      // Synchronize floating island navbar toggle state
      this.syncNavbarToggle(theme, mode);

      if (prevTheme !== theme) {
        recordAudit('theme-applied', 'Applied theme: ' + theme + ' (source: ' + source + ')', source);
        try {
          window.dispatchEvent(new CustomEvent('acad:themeChanged', {
            detail: { theme: theme, mode: mode, source: source }
          }));
        } catch(e) {}
      }
    },

    syncNavbarToggle: function(theme, mode) {
      var toggles = document.querySelectorAll('.island-theme-toggle');
      toggles.forEach(function(btn) {
        btn.setAttribute('data-active-theme', theme);
        btn.setAttribute('data-mode', mode);

        var sunIcon = btn.querySelector('.icon-sun');
        var moonIcon = btn.querySelector('.icon-moon');

        if (sunIcon && moonIcon) {
          if (theme === 'dark') {
            sunIcon.style.display = 'none';
            moonIcon.style.display = 'inline-block';
          } else {
            sunIcon.style.display = 'inline-block';
            moonIcon.style.display = 'none';
          }
        }
      });
    },

    /**
     * Layout Auto-Correction:
     * Detects layout mismatches, table/overflow issues, and automatically corrects them.
     */
    autoCorrectLayout: function() {
      var fp = this.fingerprint || collectClientFingerprint();
      var doc = document.documentElement;

      // 1. Anti-Horizontal Scroll Overflow Correction
      var scrollW = doc.scrollWidth;
      var clientW = doc.clientWidth || window.innerWidth;

      if (scrollW > clientW + 3) {
        // Horizontal overflow detected - apply strict containment
        doc.style.overflowX = 'hidden';
        if (document.body) {
          document.body.style.overflowX = 'hidden';
          document.body.style.maxWidth = '100vw';
        }
        recordAudit('layout-corrected', 'Fixed viewport overflow: ' + scrollW + 'px > ' + clientW + 'px', 'overflow-corrector');
      }

      // 2. Mobile Card Stacking Enforcement
      if (fp.deviceType === 'mobile') {
        var multiGrids = document.querySelectorAll('.research-areas-grid, .workflow-steps-grid, .expanded-posts-grid, .acad-posts-grid, .network-campus-grid, #campusCardsContainer');
        multiGrids.forEach(function(grid) {
          grid.style.setProperty('grid-template-columns', '1fr', 'important');
        });
      }

      // 3. Touch Target Ergonomics Auto-Correction
      if (fp.touchCapable || fp.deviceType !== 'desktop') {
        var interactiveItems = document.querySelectorAll('.island-link, .island-lang-btn, .acad-link-btn, .btn-acad-discover-more');
        interactiveItems.forEach(function(item) {
          if (item.offsetHeight < 42) {
            item.style.minHeight = '44px';
            item.style.display = 'inline-flex';
            item.style.alignItems = 'center';
          }
        });
      }

      // 4. Mobile Tables & Pre-Code Container Containment
      var wideBlocks = document.querySelectorAll('table, pre, code');
      wideBlocks.forEach(function(el) {
        var parent = el.parentElement;
        if (parent && parent.offsetWidth < el.offsetWidth) {
          parent.style.overflowX = 'auto';
          parent.style.webkitOverflowScrolling = 'touch';
        }
      });
    },

    attachListeners: function() {
      if (this.listenersAttached) return;
      this.listenersAttached = true;
      var self = this;

      // 1. Live OS Dark/Light Mode Preference Listener
      if (typeof window.matchMedia === 'function') {
        var darkQuery = window.matchMedia('(prefers-color-scheme: dark)');
        var handleSchemeChange = function(e) {
          var curMode = localStorage.getItem('acad_theme_mode');
          if (curMode === 'manual') {
            return; // Preserve user's manual preference
          }
          var newSystemTheme = e.matches ? 'dark' : 'light';
          recordAudit('os-scheme-changed', 'Device OS switched to ' + newSystemTheme + ' mode', 'system-listener');

          // Always synchronize automatically with device
          self.applyTheme(newSystemTheme, 'auto-system-live', 'auto');
          try {
            localStorage.setItem('acad_theme', newSystemTheme);
            localStorage.setItem('acad_theme_mode', 'auto');
          } catch(err) {}
        };

        if (darkQuery.addEventListener) {
          darkQuery.addEventListener('change', handleSchemeChange);
        } else if (darkQuery.addListener) {
          darkQuery.addListener(handleSchemeChange);
        }

        // Contrast change listener
        var contrastQuery = window.matchMedia('(prefers-contrast: more)');
        if (contrastQuery.addEventListener) {
          contrastQuery.addEventListener('change', function(e) {
            document.documentElement.setAttribute('data-contrast-mode', e.matches ? 'high' : 'normal');
          });
        }
      }

      // 2. Storage event for instant multi-tab synchronization
      window.addEventListener('storage', function(e) {
        if (e.key === 'acad_theme' || e.key === 'acad_theme_mode') {
          var updatedTheme = localStorage.getItem('acad_theme') || 'dark';
          var updatedMode = localStorage.getItem('acad_theme_mode') || 'auto';
          self.applyTheme(updatedTheme, 'cross-tab-sync', updatedMode);
        }
      });

      // 3. Debounced Window Resize & Orientation Listener
      window.addEventListener('resize', function() {
        clearTimeout(self.resizeTimer);
        self.resizeTimer = setTimeout(function() {
          self.fingerprint = collectClientFingerprint();
          window.acadClientFingerprint = self.fingerprint;
          self.autoCorrectLayout();
        }, 150);
      }, { passive: true });

      window.addEventListener('orientationchange', function() {
        setTimeout(function() {
          self.fingerprint = collectClientFingerprint();
          window.acadClientFingerprint = self.fingerprint;
          self.autoCorrectLayout();
        }, 200);
      });
    }
  };

  /**
   * Global Window APIs (Clean, Safe & Minimal)
   */
  window.__getAcadFingerprint = function() {
    return AutoCorrectionEngine.fingerprint || collectClientFingerprint();
  };

  window.__runAcadAutoCorrection = function() {
    AutoCorrectionEngine.autoCorrectTheme();
    AutoCorrectionEngine.autoCorrectLayout();
  };

  window.__setAcadTheme = function(theme) {
    AutoCorrectionEngine.applyTheme(theme, 'manual-api', 'manual');
    try {
      localStorage.setItem('acad_theme', theme);
      localStorage.setItem('acad_theme_mode', 'manual');
    } catch(e) {}
  };

  window.__setAcadThemeMode = function(mode) {
    if (mode === 'auto') {
      AutoCorrectionEngine.autoCorrectTheme();
    } else {
      var curTheme = document.documentElement.getAttribute('data-theme') || 'dark';
      AutoCorrectionEngine.applyTheme(curTheme, 'manual-mode', 'manual');
    }
  };

  // Floating Island Navbar Theme Toggle Handler
  window.__toggleAcadTheme = function(e) {
    if (e && e.preventDefault) e.preventDefault();
    var now = Date.now();
    if (window.__lastThemeToggle && (now - window.__lastThemeToggle < 200)) return;
    window.__lastThemeToggle = now;

    var current = document.documentElement.getAttribute('data-theme') || 'dark';
    var next = (current === 'dark') ? 'light' : 'dark';

    AutoCorrectionEngine.applyTheme(next, 'user-toggle', 'manual');
    try {
      localStorage.setItem('acad_theme', next);
      localStorage.setItem('acad_theme_mode', 'manual');
    } catch(err) {}

    // Micro-animation on toggle button & icon (button stays perfectly circular without container tilt)
    var toggles = document.querySelectorAll('.island-theme-toggle');
    toggles.forEach(function(btn) {
      var icon = btn.querySelector('i');
      btn.style.transform = 'scale(0.92)';
      if (icon) icon.style.transform = 'rotate(25deg)';
      setTimeout(function() {
        btn.style.transform = '';
        if (icon) icon.style.transform = '';
      }, 180);
    });
  };

  // Safe no-ops in case anything references legacy modal calls
  window.__openFingerprintModal = function() {};
  window.__closeFingerprintModal = function() {};

  // Initialize on DOM ready
  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', function() {
      AutoCorrectionEngine.init();
    });
  } else {
    AutoCorrectionEngine.init();
  }

})(window, document);
