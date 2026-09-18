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
        e.stopPropagation();
        $mobileDrawer.toggleClass('open');
      });

      $(document).on('click', function(e) {
        if (!$(e.target).closest('#dynamicIslandHome').length) {
          $mobileDrawer.removeClass('open');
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

    // 3. Client-side Category Filter Pills
    var $filterPills = $('.acad-filter-pill');
    var $cards = $('.acad-blog-card');

    $filterPills.on('click', function(e) {
      var filterValue = $(this).data('filter');
      
      // If it's a link to a full category page and user holds Ctrl, allow default
      if (filterValue === undefined) return;
      
      e.preventDefault();
      $filterPills.removeClass('active');
      $(this).addClass('active');

      if (filterValue === 'all') {
        $cards.stop().fadeIn(250);
      } else {
        $cards.each(function() {
          var cardCats = ($(this).data('category') || '').toString().toLowerCase();
          if (cardCats.indexOf(filterValue.toLowerCase()) !== -1) {
            $(this).stop().fadeIn(250);
          } else {
            $(this).stop().fadeOut(200);
          }
        });
      }
    });

    // 4. Client-side Real-time Search Filtering
    var $searchInput = $('#acadBlogSearchInput');
    if ($searchInput.length) {
      $searchInput.on('input', function() {
        var query = $(this).val().toLowerCase().trim();
        if (!query) {
          // Reset to current active filter pill
          var currentFilter = $('.acad-filter-pill.active').data('filter') || 'all';
          if (currentFilter === 'all') {
            $cards.stop().fadeIn(200);
          } else {
            $cards.each(function() {
              var cardCats = ($(this).data('category') || '').toString().toLowerCase();
              if (cardCats.indexOf(currentFilter.toLowerCase()) !== -1) {
                $(this).stop().fadeIn(200);
              } else {
                $(this).stop().fadeOut(200);
              }
            });
          }
          return;
        }

        $cards.each(function() {
          var title = $(this).find('.acad-card-title').text().toLowerCase();
          var excerpt = $(this).find('.acad-card-excerpt').text().toLowerCase();
          if (title.indexOf(query) !== -1 || excerpt.indexOf(query) !== -1) {
            $(this).stop().fadeIn(200);
          } else {
            $(this).stop().fadeOut(200);
          }
        });
      });
    }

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
