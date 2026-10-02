/**
 * ACAD-CSIRT Blog Portal Interactive Script
 * Theme toggle synchronization, mobile drawer, instant category & search filtering
 */

(function($) {
  'use strict';

  // Instant zero-flicker theme toggle
  window.__toggleAcadTheme = function(e) {
    if (e && e.preventDefault) e.preventDefault();
    var now = Date.now();
    if (window.__lastThemeToggle && (now - window.__lastThemeToggle < 250)) {
      return;
    }
    window.__lastThemeToggle = now;

    var current = document.documentElement.getAttribute('data-theme') || 'dark';
    var next = current === 'dark' ? 'light' : 'dark';
    document.documentElement.setAttribute('data-theme', next);
    try {
      localStorage.setItem('acad_theme', next);
      localStorage.setItem('acad_theme_mode', 'manual');
    } catch(err) {}

    var toggles = document.querySelectorAll('.island-theme-toggle');
    toggles.forEach(function(btn) {
      btn.style.transform = 'scale(0.85)';
      setTimeout(function() {
        btn.style.transform = '';
      }, 150);
    });
  };

  $(document).ready(function() {
    // 1. Mobile Menu Drawer Toggle
    var $mobileToggle = $('#homeMobileToggle');
    var $mobileDrawer = $('#homeMobileDrawer');

    if ($mobileToggle.length && $mobileDrawer.length) {
      $mobileToggle.on('click', function(e) {
        e.preventDefault();
        e.stopPropagation();
        if (typeof window.__toggleAcadMobileMenu === 'function') {
          window.__toggleAcadMobileMenu(this, e);
        } else {
          $mobileDrawer.toggleClass('open active');
        }
      });

      $(document).on('click', function(e) {
        if (!$(e.target).closest('#dynamicIslandHome').length && !$(e.target).closest('#homeMobileToggle').length) {
          $mobileDrawer.removeClass('open active');
          $mobileToggle.find('i').removeClass('fa-xmark fa-times').addClass('fa-bars');
        }
      });
    }

    // 2. Dynamic Island Compact on Scroll
    var $navbar = $('#dynamicIslandHome');
    $(window).on('scroll', function() {
      if ($(window).scrollTop() > 40) {
        $navbar.addClass('island-compact');
      } else {
        $navbar.removeClass('island-compact');
      }
    });

    // 3. Category & Real-Time Search Filtering
    var $catPills = $('.acad-filter-pill');
    var $cards = $('.acad-blog-card');
    var $searchInput = $('#acadBlogSearchInput');

    var currentCat = 'all';
    var currentQuery = '';

    function applyFilters() {
      $cards.each(function() {
        var $c = $(this);
        var cardCats = ($c.data('category') || '').toString().toLowerCase();
        var cardTitle = $c.find('.acad-card-title').text().toLowerCase();
        var cardExcerpt = $c.find('.acad-card-excerpt').text().toLowerCase();

        var matchCat = (currentCat === 'all') || (cardCats.indexOf(currentCat) !== -1);
        var matchSearch = !currentQuery || 
                          (cardTitle.indexOf(currentQuery) !== -1) || 
                          (cardExcerpt.indexOf(currentQuery) !== -1) || 
                          (cardCats.indexOf(currentQuery) !== -1);

        if (matchCat && matchSearch) {
          $c.stop().fadeIn(200);
        } else {
          $c.stop().fadeOut(150);
        }
      });
    }

    // Category pill click
    $catPills.on('click', function(e) {
      var val = $(this).data('filter');
      if (val === undefined) return;
      e.preventDefault();
      $catPills.removeClass('active');
      $(this).addClass('active');
      currentCat = val.toString().toLowerCase();
      applyFilters();
    });

    // Real-time search
    if ($searchInput.length) {
      $searchInput.on('input', function() {
        currentQuery = $(this).val().toLowerCase().trim();
        applyFilters();
      });
    }

    // Read category from URL parameter ?cat=... or ?filter=... (e.g. from Section 6 "Publikasi" card links)
    try {
      var urlParams = new URLSearchParams(window.location.search);
      var paramCat = urlParams.get('cat') || urlParams.get('filter');
      if (paramCat) {
        paramCat = paramCat.toLowerCase().trim();
        var $targetPill = $catPills.filter(function() {
          var pillVal = ($(this).data('filter') || '').toString().toLowerCase();
          return pillVal === paramCat || 
                 pillVal.indexOf(paramCat) !== -1 || 
                 paramCat.indexOf(pillVal) !== -1;
        });
        if ($targetPill.length) {
          $catPills.removeClass('active');
          $targetPill.first().addClass('active');
          currentCat = ($targetPill.first().data('filter') || paramCat).toString().toLowerCase();
          applyFilters();
        }
      }
    } catch(err) {}

    // 5. Category Sidebar Load More Toggle
    $(document).on('click', '.acad-cat-load-more-btn', function(e) {
      e.preventDefault();
      var $btn = $(this);
      var $widget = $btn.closest('.acad-sidebar-widget');
      var $extraItems = $widget.find('.acad-cat-item-extra');
      var isExpanded = $btn.hasClass('expanded');
      var currentLang = document.documentElement.getAttribute('data-lang') || 'id';

      if (isExpanded) {
        $extraItems.stop().slideUp(200);
        $btn.removeClass('expanded');
        var text = (currentLang === 'en') ? 'Load More Categories' : 'Lihat Kategori Lainnya';
        $btn.find('.cat-load-text').text(text);
      } else {
        $extraItems.stop().slideDown(200);
        $btn.addClass('expanded');
        var text = (currentLang === 'en') ? 'Show Less' : 'Lihat Lebih Sedikit';
        $btn.find('.cat-load-text').text(text);
      }
    });
  });

})(jQuery);
