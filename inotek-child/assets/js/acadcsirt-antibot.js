/**
 * ACAD-CSIRT Anti-Bot Behavioral Engine
 * ═══════════════════════════════════════════════════════════════════════════
 * Runs silently in the background. Tracks behavioral signals to distinguish
 * real humans from bots/scrapers/automated tools.
 *
 * STRATEGY (5 Layers):
 *  L1. Honeypot  — hidden field injected into all forms; bots fill it
 *  L2. Timing    — form load timestamp; submissions < 4s are suspicious
 *  L3. Behavior  — mouse move, focus events, keystroke patterns
 *  L4. Entropy   — randomized token so server can verify it was generated client-side
 *  L5. DOM Integrity — detects headless Chrome, Playwright, Puppeteer flags
 *
 * Output: Hidden field  _acad_bot_token  with a signed payload:
 *   { ts, score, sig }
 *   ts    = form load timestamp (ms)
 *   score = 0-100 (higher = more human-like)
 *   sig   = lightweight HMAC-style hash to prevent easy forgery
 *
 * Server-side PHP reads _acad_bot_token and rejects if:
 *   - sig invalid (tampered)
 *   - ts too recent (< 4000ms)
 *   - score < threshold
 *   - honeypot filled
 * ═══════════════════════════════════════════════════════════════════════════
 */
(function () {
  'use strict';

  /* ── CONFIG ────────────────────────────────────────────────────────────── */
  var MIN_HUMAN_TIME_MS = 4000;   // Min ms between page load and submit
  var BOT_SCORE_THRESHOLD = 20;   // Min score to pass (0-100)
  var SECRET_SALT = 'acad_csirt_2025_antibot'; // Must match PHP constant

  /* ── STATE ─────────────────────────────────────────────────────────────── */
  var loadTime      = Date.now();
  var humanScore    = 0;
  var mouseEvents   = 0;
  var keyEvents     = 0;
  var focusEvents   = 0;
  var scrollEvents  = 0;
  var hasTouchedForm= false;

  /* ══════════════════════════════════════════════════════════════════════════
     L3. Behavioral Signal Collection
     (passive listeners — do NOT block UI)
     ══════════════════════════════════════════════════════════════════════════ */

  // Mouse movement — bots don't move mouse
  document.addEventListener('mousemove', function () {
    mouseEvents++;
    if (mouseEvents === 1)  humanScore += 15;
    if (mouseEvents === 5)  humanScore += 10;
    if (mouseEvents === 20) humanScore += 5;
  }, { passive: true });

  // Click — adds trust
  document.addEventListener('click', function () {
    humanScore += 3;
  }, { passive: true });

  // Keyboard events — typing pattern
  document.addEventListener('keydown', function () {
    keyEvents++;
    if (keyEvents === 1)  humanScore += 10;
    if (keyEvents === 5)  humanScore += 5;
  }, { passive: true });

  // Focus events — tab navigation or field selection
  document.addEventListener('focusin', function (e) {
    if (e.target && (e.target.tagName === 'INPUT' || e.target.tagName === 'TEXTAREA' || e.target.tagName === 'SELECT')) {
      focusEvents++;
      hasTouchedForm = true;
      if (focusEvents === 1) humanScore += 10;
      if (focusEvents === 3) humanScore += 5;
    }
  }, { passive: true });

  // Scroll — humans scroll
  document.addEventListener('scroll', function () {
    scrollEvents++;
    if (scrollEvents === 1) humanScore += 8;
    if (scrollEvents === 3) humanScore += 4;
  }, { passive: true });

  // Touch — mobile users
  document.addEventListener('touchstart', function () {
    humanScore += 12;
  }, { passive: true, once: true });

  /* ══════════════════════════════════════════════════════════════════════════
     L5. DOM Integrity — Detect Headless / Automation
     ══════════════════════════════════════════════════════════════════════════ */
  function detectHeadless() {
    var flags = 0;

    // Puppeteer/Playwright webdriver flag
    if (navigator.webdriver) flags++;

    // Chrome headless has no plugins
    if (navigator.plugins && navigator.plugins.length === 0 && !window.acadDevice?.isMobile) flags++;

    // Missing window properties common in real browsers
    if (typeof window.chrome === 'undefined' && /chrome/i.test(navigator.userAgent)) flags++;

    // Notification API not available in headless
    if (typeof Notification === 'undefined') flags++;

    // No outer dimensions (headless window)
    if (window.outerWidth === 0 && window.outerHeight === 0) flags++;

    // Languages should be set in real browsers
    if (!navigator.languages || navigator.languages.length === 0) flags++;

    return flags;
  }

  var headlessFlags = detectHeadless();
  // Subtract score based on headless signals
  humanScore -= (headlessFlags * 15);

  /* ══════════════════════════════════════════════════════════════════════════
     L4. Token Generation
     Lightweight signature: base64(ts + '|' + score + '|' + salt_hash)
     ══════════════════════════════════════════════════════════════════════════ */
  function simpleHash(str) {
    // djb2 hash — fast, not cryptographic, but sufficient for basic tamper detection
    var hash = 5381;
    for (var i = 0; i < str.length; i++) {
      hash = ((hash << 5) + hash) + str.charCodeAt(i);
      hash = hash & hash; // Convert to 32bit integer
    }
    return Math.abs(hash).toString(16);
  }

  function buildToken(ts, score) {
    var raw = ts + '|' + score + '|' + SECRET_SALT;
    var sig = simpleHash(raw);
    var payload = ts + ',' + score + ',' + sig;
    // base64-encode to make it opaque
    try {
      return btoa(payload);
    } catch (e) {
      return payload;
    }
  }

  /* ══════════════════════════════════════════════════════════════════════════
     L1. Honeypot Injection
     Inject hidden fields into ALL forms on page. Bots fill anything visible.
     ══════════════════════════════════════════════════════════════════════════ */
  function injectHoneypot(form) {
    if (form.querySelector('[name="_acad_hp"]')) return; // Already injected

    var hp = document.createElement('div');
    // Hide visually but keep in DOM (bots parse DOM, not CSS)
    hp.setAttribute('aria-hidden', 'true');
    hp.style.cssText = 'position:absolute;left:-9999px;top:-9999px;opacity:0;height:0;overflow:hidden;pointer-events:none;';
    hp.innerHTML = '<label for="_acad_hp_field" style="display:none;">Leave this empty</label>' +
                   '<input type="text" id="_acad_hp_field" name="_acad_hp" value="" ' +
                   'autocomplete="off" tabindex="-1" aria-hidden="true" />';
    form.appendChild(hp);
  }

  /* ══════════════════════════════════════════════════════════════════════════
     L2 + L4. Token Field Injection
     Inject _acad_bot_token into form just before submit.
     ══════════════════════════════════════════════════════════════════════════ */
  function injectBotToken(form) {
    var existing = form.querySelector('[name="_acad_bot_token"]');
    var field = existing || document.createElement('input');
    field.type  = 'hidden';
    field.name  = '_acad_bot_token';
    var ts    = loadTime;
    var score = Math.min(100, Math.max(0, humanScore));
    field.value = buildToken(ts, score);
    if (!existing) form.appendChild(field);
    return field;
  }

  /* ══════════════════════════════════════════════════════════════════════════
     Main: Setup after DOM ready
     ══════════════════════════════════════════════════════════════════════════ */
  function setup() {
    var forms = document.querySelectorAll(
      '#adigsiRegistrationForm, #acadIncidentReportForm, form[data-acad-protected]'
    );

    forms.forEach(function (form) {
      // Inject honeypot immediately
      injectHoneypot(form);

      // Inject token field (will be updated on submit with fresh score)
      injectBotToken(form);

      // Update token just before form submits (capture latest score)
      form.addEventListener('submit', function () {
        injectBotToken(form);
      }, { capture: true, passive: true });
    });

    // Also watch for dynamically added forms (JOIN NOW modal appears late)
    var observer = new MutationObserver(function (mutations) {
      mutations.forEach(function (m) {
        m.addedNodes.forEach(function (node) {
          if (node.nodeType !== 1) return;
          var newForms = node.matches
            ? (node.matches('form[id]') ? [node] : [])
            : [];
          node.querySelectorAll && node.querySelectorAll(
            '#adigsiRegistrationForm, #acadIncidentReportForm, form[data-acad-protected]'
          ).forEach(function (f) { newForms.push(f); });
          newForms.forEach(function (f) {
            injectHoneypot(f);
            injectBotToken(f);
            f.addEventListener('submit', function () { injectBotToken(f); }, { capture: true, passive: true });
          });
        });
      });
    });
    observer.observe(document.body, { childList: true, subtree: true });
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', setup);
  } else {
    setup();
  }

  /* ── Public API ─────────────────────────────────────────────────────────── */
  window.acadAntiBot = {
    getScore:  function () { return Math.min(100, Math.max(0, humanScore)); },
    getToken:  function () { return buildToken(loadTime, Math.min(100, Math.max(0, humanScore))); },
    getLoadTime: function () { return loadTime; },
    isLikelyBot: function () { return humanScore < BOT_SCORE_THRESHOLD || headlessFlags > 1; }
  };

})();
