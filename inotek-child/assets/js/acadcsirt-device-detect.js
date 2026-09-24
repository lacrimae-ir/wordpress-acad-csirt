/**
 * ACAD-CSIRT Browser & Device Detection System
 * -----------------------------------------------
 * Runs IMMEDIATELY (before DOM ready) to prevent FOUC (Flash of Unstyled Content).
 * Adds classes to <html> element so CSS can target devices specifically.
 *
 * Classes added to <html>:
 *   Device Type  : is-mobile | is-tablet | is-desktop
 *   OS           : is-android | is-ios | is-windows | is-macos | is-linux
 *   Manufacturer : is-samsung | is-huawei | is-xiaomi | is-oppo | is-vivo
 *   Browser      : is-chrome | is-safari | is-firefox | is-edge | is-samsung-browser
 *   Touch        : is-touch | is-no-touch
 *   PWA          : is-pwa
 *   Screen Size  : is-xs (< 480px) | is-sm (480–767px) | is-md (768–1023px) | is-lg (≥ 1024px)
 */
(function () {
  'use strict';

  var html = document.documentElement;
  var ua   = navigator.userAgent || '';
  var uaL  = ua.toLowerCase();

  // ─── 1. OS Detection ─────────────────────────────────────────────────────
  var isAndroid = /android/i.test(ua);
  var isIOS     = /iphone|ipad|ipod/i.test(ua) || (navigator.platform === 'MacIntel' && navigator.maxTouchPoints > 1);
  var isWindows = /windows nt/i.test(ua);
  var isMacOS   = /macintosh/i.test(ua) && !isIOS;
  var isLinux   = /linux/i.test(ua) && !isAndroid;

  if (isAndroid) html.classList.add('is-android');
  if (isIOS)     html.classList.add('is-ios');
  if (isWindows) html.classList.add('is-windows');
  if (isMacOS)   html.classList.add('is-macos');
  if (isLinux)   html.classList.add('is-linux');

  // ─── 2. Manufacturer Detection (Android brands) ──────────────────────────
  if (/samsung/i.test(ua))                       html.classList.add('is-samsung');
  if (/huawei|honor/i.test(ua))                  html.classList.add('is-huawei');
  if (/xiaomi|redmi|poco/i.test(ua))             html.classList.add('is-xiaomi');
  if (/oppo|realme|oneplus/i.test(ua))           html.classList.add('is-oppo');
  if (/vivo/i.test(ua))                          html.classList.add('is-vivo');

  // ─── 3. Device Type Detection ────────────────────────────────────────────
  var isTablet  = /tablet|ipad/i.test(ua) || (isAndroid && !/mobile/i.test(ua));
  var isMobile  = !isTablet && (isAndroid || isIOS || /mobile|phone|blackberry|windows phone/i.test(ua));
  var isDesktop = !isMobile && !isTablet;

  if (isMobile)  html.classList.add('is-mobile');
  if (isTablet)  html.classList.add('is-tablet');
  if (isDesktop) html.classList.add('is-desktop');

  // ─── 4. Browser Detection ────────────────────────────────────────────────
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

  // ─── 5. Touch Capability ─────────────────────────────────────────────────
  var isTouch = ('ontouchstart' in window) || (navigator.maxTouchPoints > 0);
  html.classList.add(isTouch ? 'is-touch' : 'is-no-touch');

  // ─── 6. PWA / Standalone ─────────────────────────────────────────────────
  var isPWA = window.matchMedia('(display-mode: standalone)').matches
           || window.navigator.standalone === true;
  if (isPWA) html.classList.add('is-pwa');

  // ─── 7. Screen Breakpoint Class (based on initial viewport width) ─────────
  function applyBreakpointClass() {
    var w = window.innerWidth;
    html.classList.remove('is-xs', 'is-sm', 'is-md', 'is-lg');
    if      (w < 480)  html.classList.add('is-xs');
    else if (w < 768)  html.classList.add('is-sm');
    else if (w < 1024) html.classList.add('is-md');
    else               html.classList.add('is-lg');
  }

  applyBreakpointClass();
  window.addEventListener('resize', applyBreakpointClass);

  // ─── 8. Expose globally for use in other scripts ─────────────────────────
  window.acadDevice = {
    isMobile:        isMobile,
    isTablet:        isTablet,
    isDesktop:       isDesktop,
    isAndroid:       isAndroid,
    isIOS:           isIOS,
    isSamsung:       /samsung/i.test(ua),
    isSamsungBrowser:isSamsungBrowser,
    isChrome:        isChrome,
    isSafari:        isSafari,
    isFirefox:       isFirefox,
    isEdge:          isEdge,
    isTouch:         isTouch,
    isPWA:           isPWA,
    ua:              ua
  };

})();
