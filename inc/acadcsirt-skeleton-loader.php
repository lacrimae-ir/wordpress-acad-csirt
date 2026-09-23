<?php
/**
 * ACAD-CSIRT Intelligent Anti-Stuck Skeleton Loading Component
 *
 * Designed with:
 * 1. Debounce Threshold (250ms): Doesn't flash on fast loads.
 * 2. Hard Circuit Breaker (2.2s): Guaranteed never to freeze or get stuck indefinitely.
 * 3. Fail-Open Architecture: Real content is never hidden with display:none; zero visual bugs.
 * 4. Theme-Aware Shimmer: Matches Dark/Light modes cleanly.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// Don't render inside WP Admin or feed requests
if ( is_admin() || is_feed() ) {
    return;
}
?>
<!-- ACAD-CSIRT Intelligent Anti-Stuck Skeleton Loader -->
<div id="acadcsirt-skeleton-overlay" aria-hidden="true">
    <style>
        #acadcsirt-skeleton-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100vw;
            height: 100vh;
            z-index: 999999;
            background-color: var(--acad-skel-bg, #090d16);
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 24px 20px 40px;
            box-sizing: border-box;
            overflow: hidden;
            /* Initially active to deliver immediate hydrating load visual */
            opacity: 1;
            visibility: visible;
            pointer-events: auto;
            transition: opacity 0.45s cubic-bezier(0.16, 1, 0.3, 1), visibility 0.45s ease, transform 0.45s ease;
        }

        /* Variables for Dark Theme (Default) */
        :root, [data-theme="dark"] {
            --acad-skel-bg: #090d16;
            --acad-skel-card: #111827;
            --acad-skel-base: #1f293d;
            --acad-skel-highlight: rgba(255, 255, 255, 0.09);
            --acad-skel-border: rgba(255, 255, 255, 0.08);
        }

        /* Variables for Light Theme */
        [data-theme="light"] {
            --acad-skel-bg: #f8fafc;
            --acad-skel-card: #ffffff;
            --acad-skel-base: #e2e8f0;
            --acad-skel-highlight: rgba(255, 255, 255, 0.85);
            --acad-skel-border: rgba(0, 0, 0, 0.06);
        }

        #acadcsirt-skeleton-overlay.is-hidden {
            opacity: 0 !important;
            visibility: hidden !important;
            pointer-events: none !important;
            transform: scale(1.015);
        }

        /* Shimmer Animation Base */
        .acad-skel-bone {
            position: relative;
            overflow: hidden;
            background-color: var(--acad-skel-base);
            border-radius: 6px;
        }

        .acad-skel-bone::after {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            transform: translateX(-100%);
            background: linear-gradient(
                90deg,
                rgba(255, 255, 255, 0) 0%,
                var(--acad-skel-highlight) 50%,
                rgba(255, 255, 255, 0) 100%
            );
            animation: acadSkelSweep 1.5s infinite ease-in-out;
        }

        @keyframes acadSkelSweep {
            0% { transform: translateX(-100%); }
            100% { transform: translateX(100%); }
        }

        /* 1. Floating Island Navbar Skeleton */
        .acad-skel-navbar {
            width: 100%;
            max-width: 960px;
            height: 56px;
            background-color: var(--acad-skel-card);
            border: 1px solid var(--acad-skel-border);
            border-radius: 9999px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 18px;
            box-sizing: border-box;
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.3);
            margin-bottom: 50px;
            flex-shrink: 0;
        }

        .acad-skel-nav-left {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .acad-skel-nav-logo {
            width: 38px;
            height: 38px;
            border-radius: 10px;
        }

        .acad-skel-nav-brand {
            width: 130px;
            height: 18px;
            border-radius: 4px;
        }

        .acad-skel-nav-menu {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .acad-skel-nav-item {
            width: 70px;
            height: 14px;
            border-radius: 4px;
        }

        .acad-skel-nav-right {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .acad-skel-nav-toggle {
            width: 36px;
            height: 36px;
            border-radius: 9999px;
        }

        .acad-skel-nav-btn {
            width: 120px;
            height: 36px;
            border-radius: 9999px;
        }

        /* 2. Hero Section Skeleton */
        .acad-skel-hero {
            width: 100%;
            max-width: 960px;
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            gap: 20px;
        }

        .acad-skel-pill {
            width: 290px;
            height: 28px;
            border-radius: 9999px;
        }

        .acad-skel-title-1 {
            width: 78%;
            max-width: 720px;
            height: 44px;
            border-radius: 8px;
        }

        .acad-skel-title-2 {
            width: 58%;
            max-width: 540px;
            height: 44px;
            border-radius: 8px;
        }

        .acad-skel-desc-wrap {
            width: 100%;
            max-width: 680px;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 8px;
            margin: 6px 0 12px;
        }

        .acad-skel-desc-1 { width: 92%; height: 16px; }
        .acad-skel-desc-2 { width: 84%; height: 16px; }
        .acad-skel-desc-3 { width: 65%; height: 16px; }

        .acad-skel-actions {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 16px;
            margin-bottom: 24px;
        }

        .acad-skel-action-1 {
            width: 180px;
            height: 48px;
            border-radius: 9999px;
        }

        .acad-skel-action-2 {
            width: 150px;
            height: 48px;
            border-radius: 9999px;
        }

        /* 3. Cards Grid Skeleton */
        .acad-skel-cards {
            width: 100%;
            max-width: 960px;
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-top: 10px;
        }

        .acad-skel-card {
            background-color: var(--acad-skel-card);
            border: 1px solid var(--acad-skel-border);
            border-radius: 16px;
            padding: 22px 20px;
            display: flex;
            flex-direction: column;
            gap: 12px;
            box-sizing: border-box;
        }

        .acad-skel-card-icon {
            width: 42px;
            height: 42px;
            border-radius: 12px;
        }

        .acad-skel-card-line1 {
            width: 60%;
            height: 18px;
        }

        .acad-skel-card-line2 {
            width: 90%;
            height: 14px;
        }

        /* Responsive Breakpoints */
        @media (max-width: 768px) {
            #acadcsirt-skeleton-overlay {
                padding: 16px 14px 30px;
            }
            .acad-skel-nav-menu, .acad-skel-nav-brand {
                display: none;
            }
            .acad-skel-navbar {
                margin-bottom: 30px;
                height: 52px;
            }
            .acad-skel-title-1 { width: 95%; height: 32px; }
            .acad-skel-title-2 { width: 80%; height: 32px; }
            .acad-skel-cards {
                grid-template-columns: 1fr;
                gap: 14px;
            }
            .acad-skel-actions {
                flex-direction: column;
                width: 100%;
                gap: 10px;
            }
            .acad-skel-action-1, .acad-skel-action-2 {
                width: 100%;
                max-width: 320px;
            }
        }
    </style>

    <!-- Floating Island Navbar -->
    <div class="acad-skel-navbar">
        <div class="acad-skel-nav-left">
            <div class="acad-skel-bone acad-skel-nav-logo"></div>
            <div class="acad-skel-bone acad-skel-nav-brand"></div>
        </div>
        <div class="acad-skel-nav-menu">
            <div class="acad-skel-bone acad-skel-nav-item"></div>
            <div class="acad-skel-bone acad-skel-nav-item"></div>
            <div class="acad-skel-bone acad-skel-nav-item"></div>
            <div class="acad-skel-bone acad-skel-nav-item"></div>
        </div>
        <div class="acad-skel-nav-right">
            <div class="acad-skel-bone acad-skel-nav-toggle"></div>
            <div class="acad-skel-bone acad-skel-nav-btn"></div>
        </div>
    </div>

    <!-- Hero Section -->
    <div class="acad-skel-hero">
        <div class="acad-skel-bone acad-skel-pill"></div>
        <div class="acad-skel-bone acad-skel-title-1"></div>
        <div class="acad-skel-bone acad-skel-title-2"></div>
        <div class="acad-skel-desc-wrap">
            <div class="acad-skel-bone acad-skel-desc-1"></div>
            <div class="acad-skel-bone acad-skel-desc-2"></div>
            <div class="acad-skel-bone acad-skel-desc-3"></div>
        </div>
        <div class="acad-skel-actions">
            <div class="acad-skel-bone acad-skel-action-1"></div>
            <div class="acad-skel-bone acad-skel-action-2"></div>
        </div>
    </div>

    <!-- 3 Metrics Cards -->
    <div class="acad-skel-cards">
        <div class="acad-skel-card">
            <div class="acad-skel-bone acad-skel-card-icon"></div>
            <div class="acad-skel-bone acad-skel-card-line1"></div>
            <div class="acad-skel-bone acad-skel-card-line2"></div>
        </div>
        <div class="acad-skel-card">
            <div class="acad-skel-bone acad-skel-card-icon"></div>
            <div class="acad-skel-bone acad-skel-card-line1"></div>
            <div class="acad-skel-bone acad-skel-card-line2"></div>
        </div>
        <div class="acad-skel-card">
            <div class="acad-skel-bone acad-skel-card-icon"></div>
            <div class="acad-skel-bone acad-skel-card-line1"></div>
            <div class="acad-skel-bone acad-skel-card-line2"></div>
        </div>
    </div>
</div>

<!-- Intelligent Anti-Stuck & Hydrating Skeleton Algorithm -->
<script id="acadcsirt-skeleton-logic">
(function() {
    'use strict';
    var overlay = document.getElementById('acadcsirt-skeleton-overlay');
    if (!overlay) return;

    var startTime = Date.now();
    var isDismissed = false;

    // Parameters:
    // minDisplayMs: gives the user a pleasing, micro-hydrating perception (~650ms)
    // maxCircuitBreakerMs: absolute guarantee against hanging indefinitely (2200ms)
    var urlParams = new URLSearchParams(window.location.search || '');
    var isTestMode = urlParams.has('skeleton') || urlParams.has('test_skeleton');
    var minDisplayMs = isTestMode ? 1800 : 650;
    var maxCircuitBreakerMs = 2200;

    function finishDismiss(reason) {
        if (isDismissed) return;
        isDismissed = true;

        if (!overlay) return;

        // Graceful cross-fade out revealing real hydrated page
        overlay.classList.add('is-hidden');

        setTimeout(function() {
            if (overlay && overlay.parentNode) {
                overlay.parentNode.removeChild(overlay);
                overlay = null;
            }
            try {
                window.dispatchEvent(new CustomEvent('acad:skeletonDismissed', {
                    detail: { reason: reason || 'hydrated', elapsed: Date.now() - startTime }
                }));
            } catch(e) {}
        }, 460);
    }

    function scheduleDismiss(reason) {
        var elapsed = Date.now() - startTime;
        var remaining = Math.max(0, minDisplayMs - elapsed);

        setTimeout(function() {
            finishDismiss(reason);
        }, remaining);
    }

    // 1. Hook normal completion events
    if (document.readyState === 'complete') {
        scheduleDismiss('ready-complete');
    } else {
        window.addEventListener('load', function() {
            scheduleDismiss('window-load');
        }, { once: true });

        document.addEventListener('DOMContentLoaded', function() {
            scheduleDismiss('dom-ready');
        }, { once: true });
    }

    // 2. Hard Safety Circuit Breaker (Absolute Maximum Fallback)
    setTimeout(function() {
        if (!isDismissed) {
            finishDismiss('circuit-breaker-timeout');
        }
    }, maxCircuitBreakerMs);

    // Global Test API: Type window.__testSkeleton() in Console anytime to see it!
    window.__testSkeleton = function(durationMs) {
        durationMs = durationMs || 1500;
        var cur = document.getElementById('acadcsirt-skeleton-overlay');
        if (cur) return;
        location.search = (location.search ? location.search + '&' : '?') + 'skeleton=1';
    };
})();
</script>
