/**
 * ACAD CSIRT - Homepage Interactive GSAP Motion & Telemetry Engine
 * High-Performance, Lenis-Compatible, Zero-Bug Architecture
 */
document.addEventListener("DOMContentLoaded", function () {
  const hasGsap = typeof gsap !== "undefined";

  // ==========================================================================
  // 1. Dynamic Island Navbar Controller (ScrollSpy, Compact, Smooth Clicks)
  // ==========================================================================
  const dynamicIsland = document.getElementById("dynamicIslandHome");
  const islandLinks = document.querySelectorAll(".island-link");
  const drawerLinks = document.querySelectorAll(".island-drawer-link");
  const dropdownToggle = document.getElementById("homeNavDropdownBtn");
  const dropdown = document.querySelector(".island-dropdown");
  const mobileToggle = document.getElementById("homeMobileToggle");
  const mobileDrawer = document.getElementById("homeMobileDrawer");

  if (dynamicIsland) {
    dynamicIsland.style.opacity = "1";
    dynamicIsland.style.visibility = "visible";
  }

  function checkIslandScroll() {
    if (!dynamicIsland) return;
    if (window.scrollY > 40) {
      dynamicIsland.classList.add("island-compact");
    } else {
      dynamicIsland.classList.remove("island-compact");
    }
  }
  window.addEventListener("scroll", checkIslandScroll, { passive: true });
  checkIslandScroll();

  if (dropdownToggle && dropdown) {
    dropdownToggle.addEventListener("click", function (e) {
      e.stopPropagation();
      dropdown.classList.toggle("open");
    });

    document.addEventListener("click", function (e) {
      if (!dropdown.contains(e.target)) {
        dropdown.classList.remove("open");
      }
    });
  }

  // Services Mega Menu Dropdown Controller
  const servicesDropdown = document.getElementById("servicesDropdownWrap");
  const servicesTrigger = document.getElementById("servicesNavTrigger");
  if (servicesDropdown && servicesTrigger) {
    servicesTrigger.addEventListener("click", function(e) {
      if (window.innerWidth <= 1024 || 'ontouchstart' in window) {
        e.preventDefault();
      }
      servicesDropdown.classList.toggle("open");
      const isOpen = servicesDropdown.classList.contains("open");
      servicesTrigger.setAttribute("aria-expanded", isOpen ? "true" : "false");
    });

    document.addEventListener("click", function(e) {
      if (!servicesDropdown.contains(e.target)) {
        servicesDropdown.classList.remove("open");
        servicesTrigger.setAttribute("aria-expanded", "false");
      }
    });

    servicesDropdown.querySelectorAll('[data-action="close-menu"]').forEach(function(link) {
      link.addEventListener("click", function() {
        servicesDropdown.classList.remove("open");
        servicesTrigger.setAttribute("aria-expanded", "false");
      });
    });

    document.addEventListener("keydown", function(e) {
      if (e.key === "Escape" && servicesDropdown.classList.contains("open")) {
        servicesDropdown.classList.remove("open");
        servicesTrigger.setAttribute("aria-expanded", "false");
        servicesTrigger.focus();
      }
    });
  }

  // Mobile Drawer Services Sub-Menu Accordion Toggle
  document.querySelectorAll(".drawer-sub-toggle").forEach(function(toggle) {
    toggle.addEventListener("click", function(e) {
      e.preventDefault();
      e.stopPropagation();
      const parentGroup = this.closest(".island-drawer-group");
      if (parentGroup) parentGroup.classList.toggle("open");
    });
  });

  if (mobileToggle && mobileDrawer) {
    mobileToggle.addEventListener("click", function (e) {
      e.preventDefault();
      e.stopPropagation();
      if (typeof window.__toggleAcadMobileMenu === "function") {
        window.__toggleAcadMobileMenu(mobileToggle, e);
      } else {
        const isOpen = mobileDrawer.classList.contains("open") || mobileDrawer.classList.contains("active");
        if (isOpen) {
          mobileDrawer.classList.remove("open", "active");
          const icon = mobileToggle.querySelector("i");
          if (icon) {
            icon.classList.remove("fa-xmark", "fa-times");
            icon.classList.add("fa-bars");
          }
        } else {
          mobileDrawer.classList.add("open", "active");
          const icon = mobileToggle.querySelector("i");
          if (icon) {
            icon.classList.remove("fa-bars");
            icon.classList.add("fa-xmark");
          }
        }
      }
    });

    document.addEventListener("click", function (e) {
      if (mobileDrawer && !mobileDrawer.contains(e.target) && !mobileToggle.contains(e.target)) {
        mobileDrawer.classList.remove("open", "active");
        const icon = mobileToggle.querySelector("i");
        if (icon) {
          icon.classList.remove("fa-xmark", "fa-times");
          icon.classList.add("fa-bars");
        }
      }
    });
  }

  // Reader Mobile Drawer Toggle Controller
  const readerMobileToggle = document.getElementById("readerMobileToggle");
  const readerMobileDrawer = document.getElementById("readerMobileDrawer");
  if (readerMobileToggle && readerMobileDrawer) {
    readerMobileToggle.addEventListener("click", function(e) {
      e.preventDefault();
      e.stopPropagation();
      const isOpen = readerMobileDrawer.classList.contains("open") || readerMobileDrawer.classList.contains("active");
      if (isOpen) {
        readerMobileDrawer.classList.remove("open", "active");
        const icon = readerMobileToggle.querySelector("i");
        if (icon) {
          icon.classList.remove("fa-xmark", "fa-times");
          icon.classList.add("fa-bars");
        }
      } else {
        readerMobileDrawer.classList.add("open", "active");
        const icon = readerMobileToggle.querySelector("i");
        if (icon) {
          icon.classList.remove("fa-bars");
          icon.classList.add("fa-xmark");
        }
      }
    });

    document.addEventListener("click", function(e) {
      if (readerMobileDrawer && !readerMobileDrawer.contains(e.target) && !readerMobileToggle.contains(e.target)) {
        readerMobileDrawer.classList.remove("open", "active");
        const icon = readerMobileToggle.querySelector("i");
        if (icon) {
          icon.classList.remove("fa-xmark", "fa-times");
          icon.classList.add("fa-bars");
        }
      }
    });
  }

  function handleLinkClick(e, link) {
    const fsReader = document.getElementById("acadFullscreenReader");
    if (fsReader && fsReader.classList.contains("open")) {
      if (typeof window.closeFullscreenReader === "function") {
        window.closeFullscreenReader(false);
      } else {
        fsReader.classList.remove("open");
        fsReader.setAttribute("aria-hidden", "true");
        document.documentElement.classList.remove("reader-open");
        document.body.classList.remove("reader-open");
      }
    }
    const readerDrawer = document.getElementById("readerMobileDrawer");
    if (readerDrawer) {
      readerDrawer.classList.remove("open", "active");
    }

    const href = link.getAttribute("href") || "";
    const hashIdx = href.indexOf("#");
    const rawTargetId = link.getAttribute("data-target") || (hashIdx !== -1 ? href.substring(hashIdx + 1).split("?")[0] : "");
    const targetId = rawTargetId ? rawTargetId.trim() : "";

    if (!targetId) return;

    let targetEl = document.getElementById(targetId);
    if (!targetEl && (targetId === "blog" || targetId === "news" || targetId === "acadBlogDirectSection")) {
      targetEl = document.getElementById("news") || document.getElementById("acadBlogDirectSection") || document.querySelector('.expand-header-row');
    } else if (!targetEl && (targetId === "knowledge" || targetId === "research")) {
      targetEl = document.getElementById("knowledge") || document.getElementById("research");
    } else if (!targetEl && (targetId === "community" || targetId === "network")) {
      targetEl = document.getElementById("community");
    } else if (!targetEl && (targetId === "services" || targetId === "capability" || targetId === "pillars")) {
      targetEl = document.getElementById("services");
    }

    if (targetEl) {
      if (e && typeof e.preventDefault === "function") {
        e.preventDefault();
      }

      if (mobileDrawer) {
        mobileDrawer.classList.remove("open", "active");
        if (mobileToggle) {
          const icon = mobileToggle.querySelector("i");
          if (icon) {
            icon.classList.remove("fa-xmark", "fa-times");
            icon.classList.add("fa-bars");
          }
        }
      }

      try {
        targetEl.scrollIntoView({ behavior: "smooth", block: "start" });
      } catch (err) {}

      const headerOffset = 85;
      const elementPosition = targetEl.getBoundingClientRect().top;
      const currentScrollY = window.scrollY || window.pageYOffset || document.documentElement.scrollTop || document.body.scrollTop || 0;
      const offsetPosition = elementPosition + currentScrollY - headerOffset;

      try {
        window.scrollTo({
          top: Math.max(0, offsetPosition),
          behavior: "smooth"
        });
      } catch (err) {}
      try {
        document.documentElement.scrollTo({
          top: Math.max(0, offsetPosition),
          behavior: "smooth"
        });
      } catch (err) {}
      try {
        document.body.scrollTo({
          top: Math.max(0, offsetPosition),
          behavior: "smooth"
        });
      } catch (err) {}

      // Update hashtag in browser URL without causing a jarring page reload
      if (window.history && window.history.pushState) {
        window.history.pushState(null, "", "#" + targetId);
      } else {
        window.location.hash = targetId;
      }

      setActiveLink(targetId);
    } else if (href.startsWith("#")) {
      // If target element is not on current page and href is relative anchor, redirect to homepage with hash
      if (e && typeof e.preventDefault === "function") {
        e.preventDefault();
      }
      const siteUrl = window.ACADCSIRT_SITE_URL || "/";
      window.location.href = siteUrl.replace(/\/?$/, "/") + "#" + targetId;
    }
  }

  islandLinks.forEach(function (link) {
    link.__acadHandled = true;
    link.addEventListener("click", function (e) {
      handleLinkClick(e, link);
    });
  });

  drawerLinks.forEach(function (link) {
    link.__acadHandled = true;
    link.addEventListener("click", function (e) {
      handleLinkClick(e, link);
    });
  });

  // Delegated click listener for any dynamic or reader navbar links
  document.addEventListener("click", function (e) {
    const link = e.target.closest("a.island-link, a.island-drawer-link");
    if (!link || link.__acadHandled) return;
    handleLinkClick(e, link);
  });

  function setActiveLink(activeId) {
    let targetNav = activeId;
    if (activeId === "hero") {
      targetNav = "hero";
    } else if (activeId === "about") {
      targetNav = "about";
    } else if (activeId === "community" || activeId === "network") {
      targetNav = "community";
    } else if (activeId === "capability" || activeId === "services" || activeId === "pillars") {
      targetNav = "services";
    } else if (activeId === "incident" || activeId === "workflow") {
      targetNav = "incident";
    } else if (activeId === "research" || activeId === "knowledge") {
      targetNav = "knowledge";
    } else if (activeId === "activities") {
      targetNav = "activities";
    } else if (activeId === "blog" || activeId === "news" || activeId === "acadBlogDirectSection") {
      targetNav = "news";
    } else if (activeId === "leadership") {
      targetNav = "about";
    }

    islandLinks.forEach(function (item) {
      const href = item.getAttribute("href") || "";
      const id = item.getAttribute("data-target") || (href.indexOf("#") !== -1 ? href.split("#")[1] : "");
      if (id) {
        if (id === targetNav || (targetNav === "services" && (id === "services" || id === "capability" || id === "pillars")) || ((targetNav === "knowledge" || targetNav === "research") && (id === "knowledge" || id === "research"))) {
          item.classList.add("active");
        } else {
          item.classList.remove("active");
        }
      }
    });

    drawerLinks.forEach(function (item) {
      const href = item.getAttribute("href") || "";
      const id = item.getAttribute("data-target") || (href.indexOf("#") !== -1 ? href.split("#")[1] : "");
      if (id) {
        if (id === targetNav || (targetNav === "services" && (id === "services" || id === "capability" || id === "pillars")) || ((targetNav === "knowledge" || targetNav === "research") && (id === "knowledge" || id === "research"))) {
          item.classList.add("active");
        } else {
          item.classList.remove("active");
        }
      }
    });
  }

  // Section ScrollSpy for 7 IA Pillars
  const sectionsToWatch = ["hero", "about", "community", "services", "pillars", "capability", "incident", "research", "activities", "news", "acadBlogDirectSection", "knowledge", "workflow", "network", "leadership", "blog"];
  const sectionElements = [];

  sectionsToWatch.forEach(function (id) {
    const el = document.getElementById(id);
    if (el && !sectionElements.includes(el)) sectionElements.push(el);
  });

  if ("IntersectionObserver" in window && sectionElements.length > 0) {
    const spyObserver = new IntersectionObserver(
      function (entries) {
        entries.forEach(function (entry) {
          if (entry.isIntersecting) {
            setActiveLink(entry.target.id);
          }
        });
      },
      { rootMargin: "-20% 0px -55% 0px", threshold: 0.1 }
    );

    sectionElements.forEach(function (sec) {
      spyObserver.observe(sec);
    });
  }

  // Handle URL hash on initial load & hashchange (e.g. #about, #community, #services, #incident, #knowledge, #activities, #news)
  function scrollToHash(hash) {
    if (!hash) return;
    const hashTarget = hash.replace("#", "").split("?")[0].trim();
    if (!hashTarget) return;

    let targetEl = document.getElementById(hashTarget);
    if (!targetEl && (hashTarget === "blog" || hashTarget === "news" || hashTarget === "acadBlogDirectSection")) {
      targetEl = document.getElementById("news") || document.getElementById("acadBlogDirectSection") || document.querySelector('.expand-header-row');
    } else if (!targetEl && (hashTarget === "knowledge" || hashTarget === "research")) {
      targetEl = document.getElementById("knowledge") || document.getElementById("research");
    } else if (!targetEl && (hashTarget === "community" || hashTarget === "network")) {
      targetEl = document.getElementById("community");
    } else if (!targetEl && (hashTarget === "services" || hashTarget === "capability" || hashTarget === "pillars")) {
      targetEl = document.getElementById("services");
    }

    if (targetEl) {
      try {
        targetEl.scrollIntoView({ behavior: "smooth", block: "start" });
      } catch (err) {}

      const headerOffset = 85;
      const elementPosition = targetEl.getBoundingClientRect().top;
      const currentScrollY = window.scrollY || window.pageYOffset || document.documentElement.scrollTop || document.body.scrollTop || 0;
      const offsetPosition = elementPosition + currentScrollY - headerOffset;

      try {
        window.scrollTo({
          top: Math.max(0, offsetPosition),
          behavior: "smooth"
        });
      } catch (err) {}
      try {
        document.documentElement.scrollTo({
          top: Math.max(0, offsetPosition),
          behavior: "smooth"
        });
      } catch (err) {}
      try {
        document.body.scrollTo({
          top: Math.max(0, offsetPosition),
          behavior: "smooth"
        });
      } catch (err) {}

      setActiveLink(hashTarget);
    }
  }

  if (window.location.hash) {
    setTimeout(function () {
      scrollToHash(window.location.hash);
    }, 150);
    window.addEventListener("load", function () {
      scrollToHash(window.location.hash);
    });
  }

  window.addEventListener("hashchange", function () {
    scrollToHash(window.location.hash);
  });

  // ==========================================================================
  // 2. Hero Command Center Motion & Metric Counters
  // ==========================================================================
  function startCounters() {
    const counters = document.querySelectorAll(".counter-target");
    counters.forEach(function (counter) {
      const target = parseFloat(counter.getAttribute("data-target")) || 0;
      if (hasGsap) {
        gsap.fromTo(counter, { innerText: 0 }, {
          innerText: target,
          duration: 1.6,
          ease: "power2.out",
          snap: { innerText: 1 },
          onUpdate: function () {
            counter.innerText = Math.floor(counter.innerText);
          },
          onComplete: function () {
            counter.innerText = target;
            counter.classList.add("counter-done");
          }
        });
      } else {
        counter.innerText = target;
      }
    });
  }

  // Trigger counters immediately on load
  startCounters();

  if (hasGsap) {
    gsap.from(".hero-adigsi-kicker, .hero-org-title, .hero-org-lead, .hero-actions-group, .hero-trust-matrix, .hero-poster-card", {
      y: 15,
      duration: 0.6,
      stagger: 0.08,
      ease: "power2.out",
      clearProps: "all"
    });
  }

  // Hero Interactive Constellation Map Badges Navigation & Live Telemetry Linkage
  const heroSvg = document.getElementById("heroCyberMapSvg");
  const heroBadges = [
    { id: "badgeUniv", hub: "univ", targetId: "community" },
    { id: "badgeSoc", hub: "soc", targetId: "capability" },
    { id: "badgeResearch", hub: "research", targetId: "research" },
    { id: "badgeIR", hub: "ir", isModal: false, targetId: "incident" }
  ];

  heroBadges.forEach(function (b) {
    const el = document.getElementById(b.id);
    if (!el) return;

    el.addEventListener("mouseenter", function () {
      if (heroSvg) heroSvg.classList.add("focus-" + b.hub);
    });

    el.addEventListener("mouseleave", function () {
      if (heroSvg) heroSvg.classList.remove("focus-" + b.hub);
    });

    function navigateBadge(e) {
      if (e) e.preventDefault();
      if (b.isModal && typeof window.__openIncidentModal === "function") {
        window.__openIncidentModal();
      } else {
        const targetId = b.targetId;
        const target = document.getElementById(targetId);
        if (target) {
          if (typeof setActiveLink === "function") {
            setActiveLink(targetId);
          }
          const headerOffset = 85;
          const elementPosition = target.getBoundingClientRect().top;
          const offsetPosition = elementPosition + window.pageYOffset - headerOffset;

          window.scrollTo({
            top: offsetPosition,
            behavior: "smooth"
          });

          if (history.pushState) {
            history.pushState(null, null, "#" + targetId);
          }
        }
      }
    }

    el.addEventListener("click", navigateBadge);
    el.addEventListener("keydown", function (e) {
      if (e.key === "Enter" || e.key === " ") {
        navigateBadge(e);
      }
    });
  });

  // ==========================================================================
  // 3. Interactive Campus Network Filters
  // ==========================================================================
  const netFilterBtns = document.querySelectorAll(".net-filter-btn");
  const campusCards = document.querySelectorAll(".campus-card");

  netFilterBtns.forEach(function (btn) {
    btn.addEventListener("click", function () {
      netFilterBtns.forEach(function (b) { b.classList.remove("active"); });
      btn.classList.add("active");

      const filter = btn.getAttribute("data-filter");
      campusCards.forEach(function (card) {
        const cat = card.getAttribute("data-category");
        if (filter === "all" || cat === filter) {
          card.classList.remove("is-hidden");
          card.setAttribute("data-hidden", "false");
          card.style.removeProperty("display");
          card.style.display = "";
          if (hasGsap) {
            gsap.fromTo(card, { opacity: 0, scale: 0.96 }, { opacity: 1, scale: 1, duration: 0.35 });
          } else {
            card.style.opacity = "1";
          }
        } else {
          card.classList.add("is-hidden");
          card.setAttribute("data-hidden", "true");
          card.style.setProperty("display", "none", "important");
        }
      });
    });
  });

  // ==========================================================================
  // 5. Hero Authentic Activity Gallery Showcase (8 Ngampooz Gallery Photos)
  // ==========================================================================
  const heroMainPhoto = document.getElementById("heroMainPhoto");
  const heroGalleryPrev = document.getElementById("heroGalleryPrev");
  const heroGalleryNext = document.getElementById("heroGalleryNext");
  const galleryCounter = document.getElementById("galleryCounter");
  const heroGalleryCard = document.getElementById("heroGalleryCard");
  const thumbBtns = document.querySelectorAll("#heroGalleryThumbnails .thumb-btn");

  let currentGalleryIndex = 0;
  let galleryAutoPlayTimer = null;

  function setGalleryPhoto(index, smooth) {
    if (!heroMainPhoto || thumbBtns.length === 0) return;
    currentGalleryIndex = (index + thumbBtns.length) % thumbBtns.length;

    thumbBtns.forEach(function (b, idx) {
      if (idx === currentGalleryIndex) {
        b.classList.add("active");
        const container = document.getElementById("heroGalleryThumbnails");
        if (container) {
          const scrollPos = b.offsetLeft - container.offsetLeft - (container.clientWidth / 2) + (b.clientWidth / 2);
          container.scrollTo({ left: scrollPos, behavior: "smooth" });
        }
      } else {
        b.classList.remove("active");
      }
    });

    const activeBtn = thumbBtns[currentGalleryIndex];
    const newImg = activeBtn ? activeBtn.getAttribute("data-img") : "";

    if (galleryCounter) {
      galleryCounter.textContent = (currentGalleryIndex + 1);
    }

    if (newImg && heroMainPhoto) {
      if (smooth && hasGsap) {
        gsap.to(heroMainPhoto, {
          opacity: 0.3,
          duration: 0.18,
          onComplete: function () {
            heroMainPhoto.src = newImg;
            gsap.to(heroMainPhoto, { opacity: 1, duration: 0.3 });
          }
        });
      } else {
        heroMainPhoto.src = newImg;
      }
    }
  }

  if (heroMainPhoto && thumbBtns.length > 0) {
    thumbBtns.forEach(function (btn, idx) {
      btn.addEventListener("click", function () {
        setGalleryPhoto(idx, true);
        restartGalleryAutoPlay();
      });
    });

    if (heroGalleryPrev) {
      heroGalleryPrev.addEventListener("click", function (e) {
        e.stopPropagation();
        setGalleryPhoto(currentGalleryIndex - 1, true);
        restartGalleryAutoPlay();
      });
    }

    if (heroGalleryNext) {
      heroGalleryNext.addEventListener("click", function (e) {
        e.stopPropagation();
        setGalleryPhoto(currentGalleryIndex + 1, true);
        restartGalleryAutoPlay();
      });
    }

    function startGalleryAutoPlay() {
      stopGalleryAutoPlay();
      galleryAutoPlayTimer = setInterval(function () {
        setGalleryPhoto(currentGalleryIndex + 1, true);
      }, 4500);
    }

    function stopGalleryAutoPlay() {
      if (galleryAutoPlayTimer) {
        clearInterval(galleryAutoPlayTimer);
        galleryAutoPlayTimer = null;
      }
    }

    function restartGalleryAutoPlay() {
      stopGalleryAutoPlay();
      startGalleryAutoPlay();
    }

    if (heroGalleryCard) {
      heroGalleryCard.addEventListener("mouseenter", stopGalleryAutoPlay);
      heroGalleryCard.addEventListener("mouseleave", startGalleryAutoPlay);
    }

    // Start auto rotation
    startGalleryAutoPlay();
  }

  // ==========================================================================
  // 6. Bulletproof Intersection Observer for Cards Reveal
  // ==========================================================================
  if ("IntersectionObserver" in window) {
    const cardObserver = new IntersectionObserver(
      function (entries, observer) {
        entries.forEach(function (entry) {
          if (entry.isIntersecting) {
            const el = entry.target;
            if (hasGsap) {
              gsap.fromTo(el,
                { y: 30, opacity: 0 },
                { y: 0, opacity: 1, duration: 0.65, ease: "power2.out" }
              );
            } else {
              el.style.opacity = "1";
              el.style.transform = "none";
            }
            observer.unobserve(el);
          }
        });
      },
      { rootMargin: "0px 0px -50px 0px", threshold: 0.1 }
    );

    document.querySelectorAll(".capability-card, .campus-card, .activity-card, .advisory-card, .alliance-item").forEach(function (card) {
      cardObserver.observe(card);
    });
  }

  // ==========================================================================
  // 7. Interactive Theme Mode Toggle Controller (Dark & Light Mode Engine)
  // ==========================================================================
  function initThemeToggle() {
    const desktopToggle = document.getElementById("acadThemeToggle");
    const mobileToggle = document.getElementById("acadMobileThemeToggle");

    function executeToggle(e) {
      if (e) {
        if (e.preventDefault) e.preventDefault();
        if (e.stopPropagation) e.stopPropagation();
      }
      if (typeof window.__toggleAcadTheme === "function") {
        window.__toggleAcadTheme(e);
      }
    }

    if (desktopToggle) {
      desktopToggle.onclick = executeToggle;
    }
    if (mobileToggle) {
      mobileToggle.onclick = executeToggle;
    }
  }
  initThemeToggle();

  // ==========================================================================
  // 8. Direct Blog Feed with Load More & Fullscreen Immersive Reader
  // ==========================================================================
  const blogCards = Array.from(document.querySelectorAll(".acad-blog-card"));
  const btnLoadMore = document.getElementById("btnLoadMoreBlog");
  const loadMoreBadge = document.getElementById("loadMoreCountBadge");
  const loadMoreDoneNote = document.getElementById("loadMoreAllLoadedNote");
  const filterPills = document.querySelectorAll(".blog-filter-pill");

  const INITIAL_BATCH = 3;
  const STEP_BATCH = 3;
  let currentFilter = "all";
  let visibleCount = INITIAL_BATCH;

  function getMatchingCards() {
    return blogCards.filter(function (card) {
      const group = card.getAttribute("data-filter-group") || "";
      if (currentFilter === "all") return true;
      if (currentFilter === "event") return group.includes("event");
      return group === currentFilter;
    });
  }

  function updateBlogDisplay(isFilterChange) {
    const matching = getMatchingCards();
    const total = matching.length;

    if (isFilterChange) {
      visibleCount = Math.min(INITIAL_BATCH, total);
    }

    // Hide cards that don't match active filter
    blogCards.forEach(function (card) {
      const isMatch = matching.indexOf(card) !== -1;
      if (!isMatch) {
        card.classList.add("acad-card-hidden");
        card.style.display = "none";
      }
    });

    // For matching cards, reveal up to visibleCount
    matching.forEach(function (card, index) {
      if (index < visibleCount) {
        card.classList.remove("acad-card-hidden");
        card.style.display = "";
      } else {
        card.classList.add("acad-card-hidden");
        card.style.display = "none";
      }
    });

    // Update Load More Button & Badge
    if (btnLoadMore) {
      if (visibleCount >= total || total <= INITIAL_BATCH) {
        btnLoadMore.style.display = "none";
        if (loadMoreDoneNote) {
          loadMoreDoneNote.style.display = total > INITIAL_BATCH ? "inline-flex" : "none";
        }
      } else {
        btnLoadMore.style.display = "inline-flex";
        if (loadMoreBadge) {
          loadMoreBadge.textContent = visibleCount + " dari " + total;
        }
        if (loadMoreDoneNote) {
          loadMoreDoneNote.style.display = "none";
        }
      }
    }
  }

  // Initialize blog cards on page load (show first 4, hide rest)
  if (blogCards.length > 0) {
    updateBlogDisplay(true);
  }

  // Load More Button Click Handler
  if (btnLoadMore) {
    btnLoadMore.addEventListener("click", function () {
      const matching = getMatchingCards();
      const previousCount = visibleCount;
      visibleCount = Math.min(visibleCount + STEP_BATCH, matching.length);

      // Animate newly revealed cards
      matching.slice(previousCount, visibleCount).forEach(function (card) {
        card.classList.remove("acad-card-hidden");
        card.style.display = "";
        card.style.opacity = "0";
        card.style.transform = "translateY(16px)";
        setTimeout(function () {
          card.style.transition = "opacity 0.4s ease, transform 0.4s ease";
          card.style.opacity = "1";
          card.style.transform = "translateY(0)";
        }, 50);
      });

      // Update button status
      if (visibleCount >= matching.length) {
        btnLoadMore.style.display = "none";
        if (loadMoreDoneNote) loadMoreDoneNote.style.display = "inline-flex";
      } else {
        if (loadMoreBadge) {
          loadMoreBadge.textContent = visibleCount + " dari " + matching.length;
        }
      }
    });
  }

  // Category Filter Pills logic
  filterPills.forEach(function (pill) {
    pill.addEventListener("click", function () {
      filterPills.forEach(function (p) { p.classList.remove("active"); });
      this.classList.add("active");
      currentFilter = this.getAttribute("data-filter") || "all";
      updateBlogDisplay(true);
    });
  });

  // Stories Data Parsing
  let storiesData = {};
  try {
    const dataEl = document.getElementById("acadAllStoriesData");
    if (dataEl) {
      var rawJson = dataEl.textContent;
      try {
        storiesData = JSON.parse(rawJson);
      } catch (errJson) {
        // Fallback: replace raw unescaped newlines/tabs inside string literals
        var sanitized = rawJson.replace(/[\r\n\t]/g, function(ch) {
          if (ch === '\n') return '\\n';
          if (ch === '\r') return '\\r';
          if (ch === '\t') return '\\t';
          return ch;
        });
        storiesData = JSON.parse(sanitized);
      }
    }
  } catch (e) {
    console.error("Failed to parse stories data:", e);
  }

  function resolveAssetUrl(url) {
    if (!url) return "";
    var themeUri = window.ACADCSIRT_THEME_URI || "";
    if (!themeUri) {
      const isSubdir = window.location.pathname.toLowerCase().startsWith("/inotek");
      themeUri = (isSubdir ? "/inotek" : "") + "/wp-content/themes/inotek-child";
    }

    // Clean query parameters to get raw path
    var cleanUrl = url.split("?")[0].replace(/\\/g, "/");

    // Any uploads/acadcsirt or uploads/2026 or remote images map to local theme assets where files reside
    if (cleanUrl.indexOf("acadcsirt/") !== -1 || cleanUrl.indexOf("/uploads/") !== -1 || cleanUrl.indexOf("acad-csirt.org/wp-content/uploads/") !== -1) {
      var fname = cleanUrl.split("/").pop();
      if (fname === "11.jpg") fname = "news-audiensi-bssn.jpg";
      else if (fname === "12.jpg") fname = "news-munas-poster.jpg";
      else if (fname.indexOf("15-1") !== -1) fname = "news-pengurus-sk.jpg";
      else if (fname.indexOf("0994") !== -1) fname = "news-munas-maranatha.jpg";
      else if (fname.indexOf("1027") !== -1) fname = "IMG_1027.jpg";
      else if (fname.indexOf("7493") !== -1) fname = "IMG_7493-scaled.jpg";
      return themeUri + "/assets/images/acadcsirt/" + fname;
    }

    if (url.startsWith("http://") || url.startsWith("https://") || url.startsWith("//")) {
      return url;
    }
    const isSubdir = window.location.pathname.toLowerCase().startsWith("/inotek");
    const basePath = isSubdir ? "/inotek" : "";
    if (url.startsWith("/")) {
      return basePath + url;
    }
    return themeUri + "/assets/images/acadcsirt/" + url;
  }
  window.resolveAssetUrl = resolveAssetUrl;

  // ==========================================================================
  // Fullscreen Immersive Reader Controller (Satu Layar Penuh 100vw x 100vh)
  // ==========================================================================
  const fullscreenReader = document.getElementById("acadFullscreenReader");
  const readerScrollContainer = document.getElementById("readerScrollContainer");
  const readerProgressFill = document.getElementById("readerProgressFill");
  const readerBackBtn = document.getElementById("readerBackBtn");
  const readerCloseBtn = document.getElementById("readerCloseBtn");
  const readerFooterCloseBtn = document.getElementById("readerFooterCloseBtn");

  function calculateReadingTime(htmlContent) {
    const text = (htmlContent || "").replace(/<[^>]+>/g, " ").trim();
    const words = text.split(/\s+/).filter(Boolean).length;
    const mins = Math.max(1, Math.ceil(words / 180));
    const currentLang = document.documentElement.getAttribute("data-lang") || localStorage.getItem("acad_lang") || "id";
    return mins + (currentLang === "en" ? " min read" : " mnt baca");
  }

  function openFullscreenReader(storyId) {
    window.__currentStoryId = storyId;
    let story = (storiesData && storiesData[storyId]) ? Object.assign({}, storiesData[storyId]) : null;
    const currentLang = document.documentElement.getAttribute("data-lang") || localStorage.getItem("acad_lang") || "id";
    if (window.__getStoryForLanguage) {
      const localized = window.__getStoryForLanguage(storyId, currentLang);
      if (localized) {
        // Preserve image from original story if localized doesn't have one
        const origImage = story ? story.image : "";
        story = Object.assign({}, story || {}, localized);
        if (!story.image && origImage) {
          story.image = origImage;
        }
      }
    }
    // Fallback: extract info directly from card element if not in storiesData
    if (!story || !story.title) {
      const card = document.querySelector(`[data-story-id="${storyId}"]`);
      if (card) {
        const titleEl = card.querySelector('.blog-card-title, .acad-card-title, h4, h3');
        const catEl = card.querySelector('.blog-card-cat-pill, .acad-card-cat, .blog-card-cat');
        const dateEl = card.querySelector('.blog-meta-date');
        const imgEl = card.querySelector('.blog-card-thumb img, img');
        const excerptEl = card.querySelector('.blog-card-excerpt, p');
        story = {
          id: storyId,
          title: titleEl ? titleEl.textContent.trim() : "",
          category: catEl ? catEl.textContent.trim() : "Warta Siber",
          date: dateEl ? dateEl.textContent.trim() : "",
          author: "ACAD-CSIRT Indonesia • Publikasi Resmi",
          image: imgEl ? (imgEl.getAttribute("src") || "") : "",
          content: excerptEl ? `<p class="lead-text">${excerptEl.textContent.trim()}</p>` : "",
          link: window.location.href
        };
      }
    }
    if (!story || !fullscreenReader) return;

    // Additional Fallback: If story doesn't have an image, grab from DOM card
    if (!story.image) {
      const card = document.querySelector(`[data-story-id="${storyId}"]`);
      if (card) {
        const cardImg = card.querySelector('.acad-blog-thumb img, .activity-card-thumb img, img');
        if (cardImg && cardImg.src) {
          story.image = cardImg.src;
        }
      }
    }

    const catEl = document.getElementById("readerCategoryBadge");
    const dateEl = document.getElementById("readerDateBadge");
    const titleEl = document.getElementById("readerArticleTitle");
    const authorEl = document.getElementById("readerAuthorName");
    const imgEl = document.getElementById("readerHeroImg");
    const mediaWrap = document.getElementById("readerHeroMediaWrap");
    const bodyEl = document.getElementById("readerArticleBody");
    const origLink = document.getElementById("readerExternalLink");
    const readTimeEl = document.getElementById("readerReadingTime");

    if (catEl) catEl.textContent = story.category;
    if (dateEl) dateEl.innerHTML = '<i class="fa-regular fa-calendar"></i> ' + story.date;
    if (titleEl) titleEl.textContent = story.title;
    if (authorEl) authorEl.textContent = story.author || "ACAD-CSIRT Indonesia • Publikasi Resmi";

    if (readTimeEl) {
      readTimeEl.innerHTML = '<i class="fa-regular fa-clock"></i> ' + calculateReadingTime(story.content);
    }

    let finalImgSrc = "";
    if (imgEl && mediaWrap) {
      if (story.image) {
        finalImgSrc = resolveAssetUrl(story.image);
      }
      if (!finalImgSrc) {
        const card = document.querySelector(`[data-story-id="${storyId}"]`);
        const cardImg = card ? card.querySelector('.acad-blog-thumb img, .activity-card-thumb img, img') : null;
        if (cardImg && cardImg.src) {
          finalImgSrc = cardImg.src;
        }
      }

      if (finalImgSrc) {
        imgEl.src = finalImgSrc;
        imgEl.alt = story.title || "Warta ACAD-CSIRT";
        mediaWrap.style.display = "block";
        imgEl.onerror = function () {
          const card = document.querySelector(`[data-story-id="${storyId}"]`);
          const cardImg = card ? card.querySelector('img') : null;
          if (cardImg && cardImg.src && cardImg.src !== imgEl.src) {
            imgEl.src = cardImg.src;
          } else {
            mediaWrap.style.display = "none";
          }
        };
      } else {
        mediaWrap.style.display = "none";
      }
    }

    if (bodyEl) {
      bodyEl.innerHTML = story.content;
      // Remove redundant duplicate h1 from body if it matches or exists
      const leadingH1 = bodyEl.querySelector('h1');
      if (leadingH1) {
        leadingH1.remove();
      }
      // Clean up unreplaced placeholders from raw scraped posts and resolve all image paths
      const contentImgs = bodyEl.querySelectorAll("img");
      contentImgs.forEach(function (cImg) {
        const rawSrc = cImg.getAttribute("src") || "";
        if (!rawSrc || rawSrc.indexOf("URL_GAMBAR") !== -1 || rawSrc.trim() === "") {
          cImg.remove();
        } else {
          cImg.src = resolveAssetUrl(rawSrc);
          cImg.onerror = function () {
            const fname = rawSrc.split("/").pop().split("?")[0];
            const themeUri = window.ACADCSIRT_THEME_URI || "/wp-content/themes/inotek-child";
            const fallback = themeUri + "/assets/images/acadcsirt/" + fname;
            if (cImg.src !== fallback) {
              cImg.src = fallback;
            }
          };
        }
      });

      // Automatic Image Deduplication: Remove any image from the article body that duplicates the hero banner or repeats
      const seenImgs = new Set();
      if (finalImgSrc) {
        const heroResolved = resolveAssetUrl(finalImgSrc);
        const heroName = heroResolved.split("/").pop().split("?")[0].toLowerCase();
        if (heroName) {
          seenImgs.add(heroName);
        }
      }

      bodyEl.querySelectorAll("img").forEach(function (cImg) {
        const rawSrc = cImg.getAttribute("src") || "";
        const resolvedSrc = resolveAssetUrl(rawSrc);
        const fname = resolvedSrc.split("/").pop().split("?")[0].toLowerCase();
        if (!fname) return;

        // If this image duplicates the hero banner or has already appeared in the body
        if (seenImgs.has(fname)) {
          // Remove containing figure/div wrapper if it's primarily an image container
          const wrapper = cImg.closest("figure, div");
          if (wrapper && wrapper !== bodyEl && wrapper.querySelectorAll("img").length <= 1) {
            wrapper.remove();
          } else {
            cImg.remove();
          }
        } else {
          seenImgs.add(fname);
        }
      });


      // Clean inline colors in modal reader so CSS handles Dark/Light mode dynamically
      const textEls = bodyEl.querySelectorAll('p, div, span, li, ol, ul, table, tr, td, th, strong, em, i, b, h1, h2, h3, h4, h5, h6, a');
      textEls.forEach(function(el) {
        el.style.removeProperty('color');
      });
    }

    if (origLink) {
      origLink.href = story.link || "https://acad-csirt.org/";
    }

    // Setup Direct Link and Copy Link buttons in Reader Toolbar
    const copyLinkBtn = document.getElementById("readerCopyLinkBtn");
    const copyLinkText = document.getElementById("readerCopyLinkText");
    const directLink = document.getElementById("readerExternalLink");
    const articleFullUrl = story.link || (window.location.origin + window.location.pathname + "#story-" + storyId);

    if (directLink) {
      directLink.href = articleFullUrl;
    }

    if (copyLinkBtn) {
      copyLinkBtn.onclick = function() {
        if (navigator.clipboard && navigator.clipboard.writeText) {
          navigator.clipboard.writeText(articleFullUrl).then(function() {
            if (copyLinkText) {
              const old = copyLinkText.textContent;
              copyLinkText.textContent = "Tautan Berhasil Disalin! ✓";
              setTimeout(function() { copyLinkText.textContent = old; }, 2500);
            }
          }).catch(function() {
            window.prompt("Salin tautan warta ini:", articleFullUrl);
          });
        } else {
          window.prompt("Salin tautan warta ini:", articleFullUrl);
        }
      };
    }

    // Reset scroll and progress bar
    if (readerScrollContainer) readerScrollContainer.scrollTop = 0;
    if (readerProgressFill) readerProgressFill.style.width = "0%";

    // Display Fullscreen Reader & Lock Body Scroll
    fullscreenReader.classList.add("open");
    fullscreenReader.setAttribute("aria-hidden", "false");
    document.documentElement.classList.add("reader-open");
    document.body.classList.add("reader-open");
    document.body.style.overflow = "hidden";

    // Pause Lenis smooth scroll if active so it doesn't intercept wheel events
    if (window.lenis && typeof window.lenis.stop === "function") {
      try { window.lenis.stop(); } catch(err) {}
    }

    // Support browser native back arrow (←)
    if (window.location.hash !== "#story-" + storyId) {
      try {
        window.history.pushState({ storyReader: storyId }, document.title, "#story-" + storyId);
      } catch(err) {}
    }
  }

  function closeFullscreenReader(popHistory) {
    window.__currentStoryId = null;
    if (!fullscreenReader) return;
    fullscreenReader.classList.remove("open");
    fullscreenReader.setAttribute("aria-hidden", "true");
    document.documentElement.classList.remove("reader-open");
    document.body.classList.remove("reader-open");
    document.body.style.overflow = "";

    const rDrawer = document.getElementById("readerMobileDrawer");
    if (rDrawer) {
      rDrawer.classList.remove("open", "active");
    }
    const rToggle = document.getElementById("readerMobileToggle");
    if (rToggle) {
      const rIcon = rToggle.querySelector("i");
      if (rIcon) {
        rIcon.classList.remove("fa-xmark", "fa-times");
        rIcon.classList.add("fa-bars");
      }
    }

    // Resume Lenis smooth scroll
    if (window.lenis && typeof window.lenis.start === "function") {
      try { window.lenis.start(); } catch(err) {}
    }

    // Support browser native back arrow (←)
    if (popHistory !== false && window.location.hash.indexOf("#story-") === 0) {
      try { window.history.back(); } catch(err) {}
    }
  }

  window.closeFullscreenReader = closeFullscreenReader;
  window.__openFullscreenReader = openFullscreenReader;
  window.openFullscreenReader = openFullscreenReader;

  // Native Browser Back Button popstate listener for story reader
  window.addEventListener("popstate", function(e) {
    if (fullscreenReader && fullscreenReader.classList.contains("open")) {
      closeFullscreenReader(false);
    }
  });

  // Scroll Progress Bar calculation & Scroll Listener
  if (readerScrollContainer && readerProgressFill) {
    readerScrollContainer.addEventListener("scroll", function () {
      const maxScroll = readerScrollContainer.scrollHeight - readerScrollContainer.clientHeight;
      if (maxScroll > 0) {
        const pct = (readerScrollContainer.scrollTop / maxScroll) * 100;
        readerProgressFill.style.width = Math.min(100, Math.max(0, pct)) + "%";
      } else {
        readerProgressFill.style.width = "100%";
      }
    }, { passive: true });

    // Stop wheel propagation and drive manual scrolling to bypass any window/Lenis blockers
    readerScrollContainer.addEventListener("wheel", function (e) {
      e.stopPropagation();
      const delta = e.deltaY;
      readerScrollContainer.scrollTop += delta;
      if (e.cancelable) {
        e.preventDefault();
      }
    }, { passive: false });

    // Touch gesture handling for mobile / tablet devices
    let readerTouchStartY = 0;
    readerScrollContainer.addEventListener("touchstart", function (e) {
      if (e.touches && e.touches.length > 0) {
        readerTouchStartY = e.touches[0].clientY;
      }
    }, { passive: true });

    readerScrollContainer.addEventListener("touchmove", function (e) {
      if (e.touches && e.touches.length > 0) {
        const currentY = e.touches[0].clientY;
        const diff = readerTouchStartY - currentY;
        readerScrollContainer.scrollTop += diff;
        readerTouchStartY = currentY;
        e.stopPropagation();
      }
    }, { passive: true });
  }

  // Close Event Handlers
  if (readerBackBtn) readerBackBtn.addEventListener("click", closeFullscreenReader);
  if (readerCloseBtn) readerCloseBtn.addEventListener("click", closeFullscreenReader);
  if (readerFooterCloseBtn) readerFooterCloseBtn.addEventListener("click", closeFullscreenReader);

  // Keyboard navigation & escape listener
  document.addEventListener("keydown", function (e) {
    if (fullscreenReader && fullscreenReader.classList.contains("open")) {
      if (e.key === "Escape") {
        closeFullscreenReader();
        return;
      }
      if (readerScrollContainer) {
        if (e.key === "ArrowDown") {
          readerScrollContainer.scrollTop += 60;
          e.preventDefault();
        } else if (e.key === "ArrowUp") {
          readerScrollContainer.scrollTop -= 60;
          e.preventDefault();
        } else if (e.key === "PageDown" || (e.key === " " && !e.shiftKey)) {
          readerScrollContainer.scrollTop += readerScrollContainer.clientHeight * 0.8;
          e.preventDefault();
        } else if (e.key === "PageUp" || (e.key === " " && e.shiftKey)) {
          readerScrollContainer.scrollTop -= readerScrollContainer.clientHeight * 0.8;
          e.preventDefault();
        } else if (e.key === "Home") {
          readerScrollContainer.scrollTop = 0;
          e.preventDefault();
        } else if (e.key === "End") {
          readerScrollContainer.scrollTop = readerScrollContainer.scrollHeight;
          e.preventDefault();
        }
      }
    }
  });

  // Attach click & keydown listener using event delegation for all elements with data-story-id
  document.addEventListener("click", function (e) {
    const card = e.target.closest("[data-story-id]");
    if (!card) return;
    // Don't intercept if clicking an external link inside the card (unless it's the read button)
    if (e.target.closest("a") && !e.target.closest(".blog-read-btn")) return;
    const id = card.getAttribute("data-story-id");
    if (id) {
      e.preventDefault();
      openFullscreenReader(id);
    }
  });

  document.addEventListener("keydown", function (e) {
    if (e.key === "Enter" || e.key === " ") {
      const card = e.target.closest("[data-story-id]");
      if (card && (!e.target.closest("a") || e.target.closest(".blog-read-btn"))) {
        e.preventDefault();
        const id = card.getAttribute("data-story-id");
        if (id) openFullscreenReader(id);
      }
    }
  });

  // Auto-open story reader modal if URL has hash (e.g. #story-post-4133 or #story-4133)
  function checkUrlHashForStory() {
    const rawHash = (window.location.hash || "").trim();
    if (!rawHash) return;
    let storyId = "";
    if (rawHash.indexOf("#story-") === 0) {
      storyId = rawHash.replace("#story-", "");
    } else if (rawHash.indexOf("#post-") === 0) {
      storyId = rawHash.replace("#", "");
    }
    if (storyId) {
      setTimeout(function () {
        if (typeof openFullscreenReader === "function") {
          if ((typeof storiesData !== "undefined" && storiesData[storyId]) || document.querySelector('[data-story-id="' + storyId + '"]')) {
            openFullscreenReader(storyId);
          } else if ((typeof storiesData !== "undefined" && storiesData["post-" + storyId]) || document.querySelector('[data-story-id="post-' + storyId + '"]')) {
            openFullscreenReader("post-" + storyId);
          }
        }
      }, 400);
    }
  }
  if (document.readyState === "loading") {
    document.addEventListener("DOMContentLoaded", checkUrlHashForStory);
  } else {
    checkUrlHashForStory();
  }
  window.addEventListener("hashchange", checkUrlHashForStory);


  /* ==========================================================================
     Mini Timeline Horizontal Path Drag & Scroll Controller
     ========================================================================== */
  const miniTlScroll = document.getElementById("miniTlScrollWrapper");
  const btnMiniTlPrev = document.getElementById("btnMiniTlPrev");
  const btnMiniTlNext = document.getElementById("btnMiniTlNext");

  if (miniTlScroll && btnMiniTlPrev && btnMiniTlNext) {
    function updateMiniTlNav() {
      const maxScroll = miniTlScroll.scrollWidth - miniTlScroll.clientWidth;
      btnMiniTlPrev.disabled = miniTlScroll.scrollLeft <= 10;
      btnMiniTlNext.disabled = miniTlScroll.scrollLeft >= maxScroll - 10;
    }

    btnMiniTlPrev.addEventListener("click", function () {
      miniTlScroll.scrollBy({ left: -348, behavior: "smooth" });
    });

    btnMiniTlNext.addEventListener("click", function () {
      miniTlScroll.scrollBy({ left: 348, behavior: "smooth" });
    });

    miniTlScroll.addEventListener("scroll", updateMiniTlNav, { passive: true });
    window.addEventListener("resize", updateMiniTlNav);

    // Mouse Drag-to-Scroll
    let isDown = false;
    let startX = 0;
    let scrollLeft = 0;

    miniTlScroll.addEventListener("mousedown", function (e) {
      isDown = true;
      miniTlScroll.classList.add("is-dragging");
      startX = e.pageX - miniTlScroll.offsetLeft;
      scrollLeft = miniTlScroll.scrollLeft;
    });

    window.addEventListener("mouseup", function () {
      if (!isDown) return;
      isDown = false;
      miniTlScroll.classList.remove("is-dragging");
    });

    miniTlScroll.addEventListener("mouseleave", function () {
      if (!isDown) return;
      isDown = false;
      miniTlScroll.classList.remove("is-dragging");
    });

    miniTlScroll.addEventListener("mousemove", function (e) {
      if (!isDown) return;
      e.preventDefault();
      const x = e.pageX - miniTlScroll.offsetLeft;
      const walk = (x - startX) * 1.5;
      miniTlScroll.scrollLeft = scrollLeft - walk;
    });

    // Mouse Wheel to Horizontal Scroll
    miniTlScroll.addEventListener("wheel", function (e) {
      if (Math.abs(e.deltaY) > Math.abs(e.deltaX)) {
        const maxScroll = miniTlScroll.scrollWidth - miniTlScroll.clientWidth;
        const canScrollLeft = miniTlScroll.scrollLeft > 0 && e.deltaY < 0;
        const canScrollRight = miniTlScroll.scrollLeft < maxScroll - 1 && e.deltaY > 0;
        if (canScrollLeft || canScrollRight) {
          miniTlScroll.scrollLeft += e.deltaY;
          if (e.cancelable) {
            e.preventDefault();
          }
        }
      }
    }, { passive: false });

    updateMiniTlNav();
  }

  // Mini Timeline Card Show More / Show Less Toggle (In-Card Inline Expansion)
  if (typeof jQuery !== 'undefined') {
    jQuery(document).on('click', '.mini-tl-more-toggle', function(e) {
      e.preventDefault();
      e.stopPropagation();
      var $btn = jQuery(this);
      var $card = $btn.closest('.mini-tl-card');
      var isExpanded = $card.hasClass('is-expanded');
      var isEn = (document.documentElement.getAttribute('data-lang') === 'en');

      if (isExpanded) {
        $card.removeClass('is-expanded');
        $btn.attr('aria-expanded', 'false');
        $btn.find('.tl-more-text').text(isEn ? 'Show more' : 'Selengkapnya');
        $btn.find('i').attr('class', 'fa-solid fa-chevron-down');
      } else {
        $card.addClass('is-expanded');
        $btn.attr('aria-expanded', 'true');
        $btn.find('.tl-more-text').text(isEn ? 'Show less' : 'Sembunyikan');
        $btn.find('i').attr('class', 'fa-solid fa-chevron-up');
      }
    });
  }

  // ==========================================================================
  // Interactive Modals Engine: Incident Report & Join Community Pathway
  // ==========================================================================
  const incidentModal = document.getElementById("acadIncidentModal");
  const joinModal = document.getElementById("acadJoinModal");

  window.__openIncidentModal = function () {
    if (incidentModal) {
      incidentModal.classList.add("open");
      document.documentElement.classList.add("modal-open");
      document.body.classList.add("modal-open");
      document.body.style.overflow = "hidden";
    }
  };

  window.__closeIncidentModal = function () {
    if (incidentModal) {
      incidentModal.classList.remove("open");
      document.documentElement.classList.remove("modal-open");
      document.body.classList.remove("modal-open");
      document.body.style.overflow = "";
    }
  };

  window.__openJoinModal = function (presetProfile) {
    if (typeof window.openAcadcsirtModal === "function") {
      window.openAcadcsirtModal();
      return;
    }
    if (window.location.hash !== "#registration-form") {
      window.location.hash = "#registration-form";
    }
    if (joinModal) {
      joinModal.classList.add("open");
      document.documentElement.classList.add("modal-open");
      document.body.classList.add("modal-open");
      document.body.style.overflow = "hidden";
      if (presetProfile) {
        const select = document.getElementById("joinProfileSelect");
        if (select) select.value = presetProfile;
      }
    }
  };

  window.__closeJoinModal = function () {
    if (typeof window.closeAcadcsirtModal === "function") {
      window.closeAcadcsirtModal();
    }
    if (joinModal) {
      joinModal.classList.remove("open");
      document.documentElement.classList.remove("modal-open");
      document.body.classList.remove("modal-open");
      document.body.style.overflow = "";
    }
  };

  // Close modals on backdrop click
  [incidentModal, joinModal].forEach(function (m) {
    if (!m) return;
    m.addEventListener("click", function (e) {
      if (e.target === m) {
        m.classList.remove("open");
        document.body.style.overflow = "";
      }
    });
  });

  // Global click router: Any button or link with "Gabung CSIRT" redirects to Join Now Form
  document.addEventListener("click", function (e) {
    var trigger = e.target.closest("button, a, [role='button'], .island-btn-join, .acad-join-cta-trigger, .hero-btn-join, .track-footer-btn");
    if (!trigger) return;
    var txt = (trigger.textContent || "").trim().toLowerCase();
    if (
      txt.includes("gabung csirt") || 
      txt.includes("join csirt") ||
      trigger.classList.contains("island-btn-join") ||
      trigger.classList.contains("hero-btn-join") ||
      trigger.classList.contains("acad-join-cta-trigger")
    ) {
      e.preventDefault();
      if (typeof window.openAcadcsirtModal === "function") {
        window.openAcadcsirtModal();
      } else {
        window.location.hash = "#registration-form";
      }
    }
  }, true);

  window.addEventListener("keydown", function (e) {
    if (e.key === "Escape") {
      if (incidentModal && incidentModal.classList.contains("open")) {
        window.__closeIncidentModal();
      }
      if (joinModal && joinModal.classList.contains("open")) {
        window.__closeJoinModal();
      }
    }
  });

  // Copy Incident Details Helper
  window.__copyIncidentReportDetails = function () {
    const univ = document.getElementById("incUnivName") ? document.getElementById("incUnivName").value : "-";
    const name = document.getElementById("incReporterName") ? document.getElementById("incReporterName").value : "-";
    const contact = document.getElementById("incReporterContact") ? document.getElementById("incReporterContact").value : "-";
    const severity = document.getElementById("incSeverity") ? document.getElementById("incSeverity").value : "Sedang";
    const desc = document.getElementById("incDescription") ? document.getElementById("incDescription").value : "-";
    
    const checkedAttacks = [];
    document.querySelectorAll(".attack-checkbox:checked").forEach(function (cb) {
      checkedAttacks.push(cb.value);
    });

    const reportText = "[LAPORAN INSIDEN SIBER KAMPUS - ACAD CSIRT]\n" +
      "Institusi: " + univ + "\n" +
      "Pelapor: " + name + " (" + contact + ")\n" +
      "Tingkat Dampak: " + severity + "\n" +
      "Indikasi Serangan: " + (checkedAttacks.join(", ") || "Belum ditentukan") + "\n" +
      "Deskripsi: " + desc + "\n" +
      "Waktu Lapor: " + new Date().toLocaleString("id-ID");

    if (navigator.clipboard && navigator.clipboard.writeText) {
      navigator.clipboard.writeText(reportText).then(function () {
        const alertMsg = document.getElementById("incidentSubmitNotice");
        if (alertMsg) {
          alertMsg.style.display = "block";
          alertMsg.innerText = "✓ Draf laporan tersalin! Silakan teruskan ke insiden@acad-csirt.org atau WhatsApp Tim Triage.";
        } else {
          alert("Laporan berhasil disalin ke clipboard!");
        }
      });
    } else {
      alert("Silakan kirimkan laporan Anda ke email resmi: insiden@acad-csirt.org");
    }
  };

  // ==========================================================================
  // Indonesia Academic CSIRT Network Showcase & Directory Controller
  // ==========================================================================
  const netIslands = document.querySelectorAll(".net-island-group, .map-region-group");
  const netNodes = document.querySelectorAll(".net-node, .net-node-item, .csirt-node");
  const netTooltip = document.getElementById("networkMapTooltip") || document.getElementById("mapTooltipCard");
  const ttTitle = document.getElementById("nTooltipTitle");
  const ttDesc = document.getElementById("nTooltipDesc");
  const regionCards = document.querySelectorAll(".region-select-card");
  const dirRegionName = document.getElementById("dirCurrentRegionName");
  const dirCountNum = document.getElementById("dirCountNum");
  const netCampusCards = document.querySelectorAll(".network-campus-grid .campus-card");
  const btnExplore = document.getElementById("btnExploreDirectory");

  const regionInfo = {
    all: {
      name: "Semua Wilayah",
      count: "55 Kampus",
      univNum: "55",
      univLabel: "Perguruan Tinggi Terdaftar",
      chaptersNum: "44",
      chaptersLabel: "CSIRT Berstatus STR BSSN",
      regionsNum: "5",
      regionsLabel: "Wilayah Terkoneksi Nasional",
lead: "55 Kampus Nasional (44 Terdaftar STR BSSN, 11 Dalam Pembentukan TTIS)",
      status: "44 Kampus Terverifikasi STR BSSN"
    },
    jawa: {
      name: "Jawa & DIY (40 Kampus)",
      count: "40 Kampus",
      univNum: "40",
      univLabel: "Perguruan Tinggi Terdaftar",
      chaptersNum: "32",
      chaptersLabel: "CSIRT Berstatus STR BSSN",
      regionsNum: "32 STR",
      regionsLabel: "Status STR Jawa & DIY",
lead: "UGM, ITB, UI, ITS, UNAIR, UB, UNDIP, UNY, UMM, UII, UMY, BSI, Maranatha, IKMI, dll.",
      status: "32 Kampus STR BSSN Resmi"
    },
    sumatera: {
      name: "Sumatera (10 Kampus)",
      count: "10 Kampus",
      univNum: "10",
      univLabel: "Perguruan Tinggi Terdaftar",
      chaptersNum: "9",
      chaptersLabel: "CSIRT Berstatus STR BSSN",
      regionsNum: "9 STR",
      regionsLabel: "Status STR Sumatera",
lead: "UBBG Banda Aceh, IIB Darmajaya, IAIN Curup, Bina Darma, UAP, UM Metro, MDP, Teknokrat, UIN Suska",
      status: "9 Kampus STR BSSN Resmi"
    },
    kalimantan: {
      name: "Kalimantan (2 Kampus)",
      count: "2 Kampus",
      univNum: "2",
      univLabel: "Perguruan Tinggi Terdaftar",
      chaptersNum: "1",
      chaptersLabel: "CSIRT Berstatus STR BSSN",
      regionsNum: "1 STR",
      regionsLabel: "Status STR Kalimantan",
lead: "UINSI Samarinda (STR BSSN) & UIN Palangka Raya (Proses TTIS)",
      status: "1 Kampus STR BSSN Resmi"
    },
    sulawesi: {
      name: "Sulawesi (2 Kampus)",
      count: "2 Kampus",
      univNum: "2",
      univLabel: "Perguruan Tinggi Terdaftar",
      chaptersNum: "1",
      chaptersLabel: "CSIRT Berstatus STR BSSN",
      regionsNum: "1 STR",
      regionsLabel: "Status STR Sulawesi",
lead: "Universitas Hasanuddin (STR BSSN) & IAIN Bone (Proses TTIS)",
      status: "1 Kampus STR BSSN Resmi"
    },
    "bali-nusra": {
      name: "Bali & Nusa Tenggara (1 Kampus)",
      count: "1 Kampus",
      univNum: "1",
      univLabel: "Perguruan Tinggi Terdaftar",
      chaptersNum: "1",
      chaptersLabel: "CSIRT Berstatus STR BSSN",
      regionsNum: "1 STR",
      regionsLabel: "Status STR Bali & Nusra",
lead: "Universitas Mataram (UNRAM-CSIRT Terdaftar STR BSSN)",
      status: "1 Kampus STR BSSN Resmi"
    }
  };

  let currentSelectedRegion = "all";

  // Dynamic Vertical Stats Updater (Updates with real ACAD-CSIRT indicators)
  function updateVerticalStats(rKey) {
    const info = regionInfo[rKey] || regionInfo.all;
    const elUniv = document.getElementById("vStatUnivNum");
    const elUnivLabel = document.getElementById("vStatUnivLabel");
    const elChapters = document.getElementById("vStatChaptersNum");
    const elChaptersLabel = document.getElementById("vStatChaptersLabel");
    const elRegions = document.getElementById("vStatRegionsNum");
    const elRegionsLabel = document.getElementById("vStatRegionsLabel");

    if (elUniv) {
      if (elUniv.textContent !== info.univNum) {
        elUniv.textContent = info.univNum;
        elUniv.classList.add("stat-highlight");
        setTimeout(function () {
          elUniv.classList.remove("stat-highlight");
        }, 320);
      }
    }
    if (elUnivLabel && info.univLabel) elUnivLabel.textContent = info.univLabel;

    if (elChapters) {
      if (elChapters.textContent !== info.chaptersNum) {
        elChapters.textContent = info.chaptersNum;
        elChapters.classList.add("stat-highlight");
        setTimeout(function () {
          elChapters.classList.remove("stat-highlight");
        }, 320);
      }
    }
    if (elChaptersLabel && info.chaptersLabel) elChaptersLabel.textContent = info.chaptersLabel;

    if (elRegions) {
      if (elRegions.textContent !== info.regionsNum) {
        elRegions.textContent = info.regionsNum;
        elRegions.classList.add("stat-highlight");
        setTimeout(function () {
          elRegions.classList.remove("stat-highlight");
        }, 320);
      }
    }
    if (elRegionsLabel && info.regionsLabel) elRegionsLabel.textContent = info.regionsLabel;
  }

  // Tooltip position calculator
  function positionTooltip(e, island) {
    if (!netTooltip) return;
    const container = document.querySelector(".network-col-map") || (island && island.closest(".network-col-map"));
    if (!container) return;
    const rect = container.getBoundingClientRect();
    const x = e.clientX - rect.left + 15;
    const y = e.clientY - rect.top - 40;
    netTooltip.style.left = Math.max(10, Math.min(rect.width - 240, x)) + "px";
    netTooltip.style.top = Math.max(10, Math.min(rect.height - 70, y)) + "px";
  }

  // ==========================================================================
  // CAMPUS CSIRT DATA REGISTRY (Official BSSN TTIS Specs & Contact Profiles)
  // ==========================================================================
  const campusDataRegistry = {
    "akperhuskaya": {
        "univName": "Akademi Keperawatan Husada Karya Jaya",
        "csirtName": "AKPER HKJ-CSIRT",
        "type": "PTS",
        "regionBadge": "Jawa & DIY",
        "statusText": "Proses TTIS (Belum STR)",
        "statusClass": "status-dev",
        "leadDept": "Pusat TIK & Pengamanan Siber Akademi Keperawatan Husada Karya Jaya",
        "strNumber": "Tahap Pembentukan / Persiapan Registrasi TTIS BSSN",
        "date": "Dalam Proses Pembentukan TTIS",
        "rfcCompliance": "Penyusunan Pedoman & Profil TTIS",
        "province": "Jakarta Utara, DKI Jakarta",
        "email": "csirt@akperhuskaya.ac.id",
        "web": "-",
        "fullDesc": "Jakarta Utara, DKI Jakarta. Dalam tahap akselerasi pembentukan Tim Tanggap Insiden Siber (TTIS) dan persiapan registrasi STR BSSN.",
        "services": [
            "Pengamanan Sistem Internal Kampus",
            "Sosialisasi Kesadaran Keamanan Siber",
            "Penyusunan Prosedur Tanggap Insiden",
            "Asistensi Pembentukan TTIS BSSN"
        ]
    },
    "iainbone": {
        "univName": "Institut Agama Islam Negeri Bone",
        "csirtName": "IAIN Bone CSIRT",
        "type": "PTKIN",
        "regionBadge": "Sulawesi",
        "statusText": "Proses TTIS (Belum STR)",
        "statusClass": "status-dev",
        "leadDept": "Pusat TIK & Pengamanan Siber Institut Agama Islam Negeri Bone",
        "strNumber": "Tahap Pembentukan / Persiapan Registrasi TTIS BSSN",
        "date": "Dalam Proses Pembentukan TTIS",
        "rfcCompliance": "Penyusunan Pedoman & Profil TTIS",
        "province": "Watampone, Bone, Sulawesi Selatan",
        "email": "csirt@iainbone.ac.id",
        "web": "https://utipd.iain-bone.ac.id/",
        "fullDesc": "Watampone, Bone, Sulawesi Selatan. Dalam tahap akselerasi pembentukan Tim Tanggap Insiden Siber (TTIS) dan persiapan registrasi STR BSSN.",
        "services": [
            "Pengamanan Sistem Internal Kampus",
            "Sosialisasi Kesadaran Keamanan Siber",
            "Penyusunan Prosedur Tanggap Insiden",
            "Asistensi Pembentukan TTIS BSSN"
        ]
    },
    "iaincurup": {
        "univName": "Institut Agama Islam Negeri Curup",
        "csirtName": "IAIN Curup CSIRT",
        "type": "PTKIN",
        "regionBadge": "Sumatera",
        "statusText": "Aktif (STR BSSN)",
        "statusClass": "status-active",
        "leadDept": "Pusat TIK & Pengamanan Siber Institut Agama Islam Negeri Curup",
        "strNumber": "Terdaftar Resmi BSSN / STR ACAD",
        "date": "STR Terdaftar Resmi",
        "rfcCompliance": "Terdaftar & Terpublikasi",
        "province": "Curup, Rejang Lebong, Bengkulu",
        "email": "csirt@iaincurup.ac.id",
        "web": "https://tipd.iaincurup.ac.id/csirt/",
        "fullDesc": "Curup, Rejang Lebong, Bengkulu. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional.",
        "services": [
            "Incident Response",
            "Koordinasi Penanganan Insiden",
            "Pemantauan Jaringan & Kerentanan",
            "Edukasi & Imbauan Keamanan Siber"
        ]
    },
    "darmajaya": {
        "univName": "Institut Informatika dan Bisnis Darmaja",
        "csirtName": "Darmajaya-CSIRT",
        "type": "PTS",
        "regionBadge": "Sumatera",
        "statusText": "Aktif (STR BSSN)",
        "statusClass": "status-active",
        "leadDept": "Pusat TIK & Pengamanan Siber Institut Informatika dan Bisnis Darmaja",
        "strNumber": "Terdaftar Resmi BSSN / STR ACAD",
        "date": "STR Terdaftar Resmi",
        "rfcCompliance": "Terdaftar & Terpublikasi",
        "province": "Bandar Lampung, Lampung",
        "email": "csirt@darmajaya.ac.id",
        "web": "https://csirt.darmajaya.ac.id/",
        "fullDesc": "Bandar Lampung, Lampung. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional.",
        "services": [
            "Incident Response",
            "Koordinasi Penanganan Insiden",
            "Pemantauan Jaringan & Kerentanan",
            "Edukasi & Imbauan Keamanan Siber"
        ]
    },
    "itb": {
        "univName": "Institut Teknologi Bandung",
        "csirtName": "ITB-CSIRT",
        "type": "PTN",
        "regionBadge": "Jawa & DIY",
        "statusText": "Aktif (STR BSSN)",
        "statusClass": "status-active",
        "leadDept": "Pusat TIK & Pengamanan Siber Institut Teknologi Bandung",
        "strNumber": "Terdaftar Resmi BSSN / STR ACAD",
        "date": "STR Terdaftar Resmi",
        "rfcCompliance": "Terdaftar & Terpublikasi",
        "province": "Bandung, Jawa Barat",
        "email": "csirt@itb.ac.id",
        "web": "https://csirt.itb.ac.id/",
        "fullDesc": "Bandung, Jawa Barat. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional.",
        "services": [
            "Incident Response",
            "Koordinasi Penanganan Insiden",
            "Pemantauan Jaringan & Kerentanan",
            "Edukasi & Imbauan Keamanan Siber"
        ]
    },
    "its": {
        "univName": "Institut Teknologi Sepuluh Nopember",
        "csirtName": "ITS-CSIRT",
        "type": "PTN",
        "regionBadge": "Jawa & DIY",
        "statusText": "Aktif (STR BSSN)",
        "statusClass": "status-active",
        "leadDept": "Pusat TIK & Pengamanan Siber Institut Teknologi Sepuluh Nopember",
        "strNumber": "Terdaftar Resmi BSSN / STR ACAD",
        "date": "STR Terdaftar Resmi",
        "rfcCompliance": "Terdaftar & Terpublikasi",
        "province": "Surabaya, Jawa Timur",
        "email": "csirt@its.ac.id",
        "web": "-",
        "fullDesc": "Surabaya, Jawa Timur. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional.",
        "services": [
            "Incident Response",
            "Koordinasi Penanganan Insiden",
            "Pemantauan Jaringan & Kerentanan",
            "Edukasi & Imbauan Keamanan Siber"
        ]
    },
    "pnj": {
        "univName": "Politeknik Negeri Jakarta",
        "csirtName": "PNJ-CSIRT",
        "type": "PTN",
        "regionBadge": "Jawa & DIY",
        "statusText": "Aktif (STR BSSN)",
        "statusClass": "status-active",
        "leadDept": "Pusat TIK & Pengamanan Siber Politeknik Negeri Jakarta",
        "strNumber": "Terdaftar Resmi BSSN / STR ACAD",
        "date": "STR Terdaftar Resmi",
        "rfcCompliance": "Terdaftar & Terpublikasi",
        "province": "Depok, Jawa Barat",
        "email": "csirt@pnj.ac.id",
        "web": "https://csirt.pnj.ac.id/",
        "fullDesc": "Depok, Jawa Barat. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional.",
        "services": [
            "Incident Response",
            "Koordinasi Penanganan Insiden",
            "Pemantauan Jaringan & Kerentanan",
            "Edukasi & Imbauan Keamanan Siber"
        ]
    },
    "polteksahid": {
        "univName": "Politeknik Sahid",
        "csirtName": "Poltek Sahid CSIRT",
        "type": "PTS",
        "regionBadge": "Jawa & DIY",
        "statusText": "Proses TTIS (Belum STR)",
        "statusClass": "status-dev",
        "leadDept": "Pusat TIK & Pengamanan Siber Politeknik Sahid",
        "strNumber": "Tahap Pembentukan / Persiapan Registrasi TTIS BSSN",
        "date": "Dalam Proses Pembentukan TTIS",
        "rfcCompliance": "Penyusunan Pedoman & Profil TTIS",
        "province": "Tangerang Selatan, Banten",
        "email": "csirt@polteksahid.ac.id",
        "web": "https://ttis.polteksahid.ac.id/",
        "fullDesc": "Tangerang Selatan, Banten. Dalam tahap akselerasi pembentukan Tim Tanggap Insiden Siber (TTIS) dan persiapan registrasi STR BSSN.",
        "services": [
            "Pengamanan Sistem Internal Kampus",
            "Sosialisasi Kesadaran Keamanan Siber",
            "Penyusunan Prosedur Tanggap Insiden",
            "Asistensi Pembentukan TTIS BSSN"
        ]
    },
    "poltekssn": {
        "univName": "Politeknik Siber dan Sandi Negara",
        "csirtName": "Poltek SSN CSIRT",
        "type": "PTN",
        "regionBadge": "Jawa & DIY",
        "statusText": "Aktif (STR BSSN)",
        "statusClass": "status-active",
        "leadDept": "Pusat TIK & Pengamanan Siber Politeknik Siber dan Sandi Negara",
        "strNumber": "Terdaftar Resmi BSSN / STR ACAD",
        "date": "STR Terdaftar Resmi",
        "rfcCompliance": "Terdaftar & Terpublikasi",
        "province": "Bogor, Jawa Barat",
        "email": "csirt@poltekssn.ac.id",
        "web": "-",
        "fullDesc": "Bogor, Jawa Barat. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional.",
        "services": [
            "Incident Response",
            "Koordinasi Penanganan Insiden",
            "Pemantauan Jaringan & Kerentanan",
            "Edukasi & Imbauan Keamanan Siber"
        ]
    },
    "ikmi": {
        "univName": "Sekolah Tinggi Manajemen Informatika dan Komputer IKMI Cirebon",
        "csirtName": "ACAD IKMI CSIRT",
        "type": "PTS",
        "regionBadge": "Jawa & DIY",
        "statusText": "Aktif (STR BSSN)",
        "statusClass": "status-active",
        "leadDept": "Pusat TIK & Pengamanan Siber Sekolah Tinggi Manajemen Informatika dan Komputer IKMI Cirebon",
        "strNumber": "Terdaftar Resmi BSSN / STR ACAD",
        "date": "STR Terdaftar Resmi",
        "rfcCompliance": "Terdaftar & Terpublikasi",
        "province": "Cirebon, Jawa Barat",
        "email": "csirt@ikmi.ac.id",
        "web": "https://acad-csirt.ikmi.ac.id/",
        "fullDesc": "Cirebon, Jawa Barat. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional.",
        "services": [
            "Incident Response",
            "Koordinasi Penanganan Insiden",
            "Pemantauan Jaringan & Kerentanan",
            "Edukasi & Imbauan Keamanan Siber"
        ]
    },
    "stpn": {
        "univName": "Sekolah Tinggi Pertanahan Nasional",
        "csirtName": "STPN-CSIRT",
        "type": "PTN",
        "regionBadge": "Jawa & DIY",
        "statusText": "Aktif (STR BSSN)",
        "statusClass": "status-active",
        "leadDept": "Pusat TIK & Pengamanan Siber Sekolah Tinggi Pertanahan Nasional",
        "strNumber": "Terdaftar Resmi BSSN / STR ACAD",
        "date": "STR Terdaftar Resmi",
        "rfcCompliance": "Terdaftar & Terpublikasi",
        "province": "Sleman, D.I. Yogyakarta",
        "email": "csirt@stpn.ac.id",
        "web": "https://stpn.ac.id/teknologi-informasi-dan-komunikasi/csirt",
        "fullDesc": "Sleman, D.I. Yogyakarta. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional.",
        "services": [
            "Incident Response",
            "Koordinasi Penanganan Insiden",
            "Pemantauan Jaringan & Kerentanan",
            "Edukasi & Imbauan Keamanan Siber"
        ]
    },
    "sttbandung": {
        "univName": "Sekolah Tinggi Teknologi Bandung STT Bandung",
        "csirtName": "STTB-CSIRT",
        "type": "PTS",
        "regionBadge": "Jawa & DIY",
        "statusText": "Proses TTIS (Belum STR)",
        "statusClass": "status-dev",
        "leadDept": "Pusat TIK & Pengamanan Siber Sekolah Tinggi Teknologi Bandung STT Bandung",
        "strNumber": "Tahap Pembentukan / Persiapan Registrasi TTIS BSSN",
        "date": "Dalam Proses Pembentukan TTIS",
        "rfcCompliance": "Penyusunan Pedoman & Profil TTIS",
        "province": "Bandung, Jawa Barat",
        "email": "csirt@sttbandung.ac.id",
        "web": "-",
        "fullDesc": "Bandung, Jawa Barat. Dalam tahap akselerasi pembentukan Tim Tanggap Insiden Siber (TTIS) dan persiapan registrasi STR BSSN.",
        "services": [
            "Pengamanan Sistem Internal Kampus",
            "Sosialisasi Kesadaran Keamanan Siber",
            "Penyusunan Prosedur Tanggap Insiden",
            "Asistensi Pembentukan TTIS BSSN"
        ]
    },
    "sttiniit": {
        "univName": "Sekolah Tinggi Teknologi Informasi NIIT",
        "csirtName": "STTI NIIT CSIRT",
        "type": "PTS",
        "regionBadge": "Jawa & DIY",
        "statusText": "Proses TTIS (Belum STR)",
        "statusClass": "status-dev",
        "leadDept": "Pusat TIK & Pengamanan Siber Sekolah Tinggi Teknologi Informasi NIIT",
        "strNumber": "Tahap Pembentukan / Persiapan Registrasi TTIS BSSN",
        "date": "Dalam Proses Pembentukan TTIS",
        "rfcCompliance": "Penyusunan Pedoman & Profil TTIS",
        "province": "Jakarta Selatan, DKI Jakarta",
        "email": "csirt@sttiniit.ac.id",
        "web": "-",
        "fullDesc": "Jakarta Selatan, DKI Jakarta. Dalam tahap akselerasi pembentukan Tim Tanggap Insiden Siber (TTIS) dan persiapan registrasi STR BSSN.",
        "services": [
            "Pengamanan Sistem Internal Kampus",
            "Sosialisasi Kesadaran Keamanan Siber",
            "Penyusunan Prosedur Tanggap Insiden",
            "Asistensi Pembentukan TTIS BSSN"
        ]
    },
    "uta45": {
        "univName": "Universitas 17 Agustus 1945 Jakarta",
        "csirtName": "UTA45-CSIRT",
        "type": "PTS",
        "regionBadge": "Jawa & DIY",
        "statusText": "Aktif (STR BSSN)",
        "statusClass": "status-active",
        "leadDept": "Pusat TIK & Pengamanan Siber Universitas 17 Agustus 1945 Jakarta",
        "strNumber": "Terdaftar Resmi BSSN / STR ACAD",
        "date": "STR Terdaftar Resmi",
        "rfcCompliance": "Terdaftar & Terpublikasi",
        "province": "Jakarta Utara, DKI Jakarta",
        "email": "csirt@uta45.ac.id",
        "web": "https://www.uta45jakarta.ac.id/csirt-uta45-jakarta/",
        "fullDesc": "Jakarta Utara, DKI Jakarta. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional.",
        "services": [
            "Incident Response",
            "Koordinasi Penanganan Insiden",
            "Pemantauan Jaringan & Kerentanan",
            "Edukasi & Imbauan Keamanan Siber"
        ]
    },
    "uad": {
        "univName": "Universitas Ahmad Dahlan",
        "csirtName": "UAD-CSIRT",
        "type": "PTS",
        "regionBadge": "Jawa & DIY",
        "statusText": "Aktif (STR BSSN)",
        "statusClass": "status-active",
        "leadDept": "Pusat TIK & Pengamanan Siber Universitas Ahmad Dahlan",
        "strNumber": "Terdaftar Resmi BSSN / STR ACAD",
        "date": "STR Terdaftar Resmi",
        "rfcCompliance": "Terdaftar & Terpublikasi",
        "province": "Yogyakarta, D.I. Yogyakarta",
        "email": "csirt@uad.ac.id",
        "web": "https://csirt.uad.ac.id/",
        "fullDesc": "Yogyakarta, D.I. Yogyakarta. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional.",
        "services": [
            "Incident Response",
            "Koordinasi Penanganan Insiden",
            "Pemantauan Jaringan & Kerentanan",
            "Edukasi & Imbauan Keamanan Siber"
        ]
    },
    "unair": {
        "univName": "Universitas Airlangga",
        "csirtName": "UNAIR-CSIRT",
        "type": "PTN",
        "regionBadge": "Jawa & DIY",
        "statusText": "Aktif (STR BSSN)",
        "statusClass": "status-active",
        "leadDept": "Pusat TIK & Pengamanan Siber Universitas Airlangga",
        "strNumber": "Terdaftar Resmi BSSN / STR ACAD",
        "date": "STR Terdaftar Resmi",
        "rfcCompliance": "Terdaftar & Terpublikasi",
        "province": "Surabaya, Jawa Timur",
        "email": "csirt@unair.ac.id",
        "web": "https://csirt.unair.ac.id/",
        "fullDesc": "Surabaya, Jawa Timur. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional.",
        "services": [
            "Incident Response",
            "Koordinasi Penanganan Insiden",
            "Pemantauan Jaringan & Kerentanan",
            "Edukasi & Imbauan Keamanan Siber"
        ]
    },
    "uap": {
        "univName": "Universitas Aisyah Pringsewu",
        "csirtName": "UAP-CSIRT",
        "type": "PTS",
        "regionBadge": "Sumatera",
        "statusText": "Aktif (STR BSSN)",
        "statusClass": "status-active",
        "leadDept": "Pusat TIK & Pengamanan Siber Universitas Aisyah Pringsewu",
        "strNumber": "Terdaftar Resmi BSSN / STR ACAD",
        "date": "STR Terdaftar Resmi",
        "rfcCompliance": "Terdaftar & Terpublikasi",
        "province": "Pringsewu, Lampung",
        "email": "csirt@uap.ac.id",
        "web": "-",
        "fullDesc": "Pringsewu, Lampung. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional.",
        "services": [
            "Incident Response",
            "Koordinasi Penanganan Insiden",
            "Pemantauan Jaringan & Kerentanan",
            "Edukasi & Imbauan Keamanan Siber"
        ]
    },
    "ubharajaya": {
        "univName": "Universitas Bhayangkara Jakarta Raya",
        "csirtName": "CSIRT UBHARA JAYA",
        "type": "PTS",
        "regionBadge": "Jawa & DIY",
        "statusText": "Aktif (STR BSSN)",
        "statusClass": "status-active",
        "leadDept": "Pusat TIK & Pengamanan Siber Universitas Bhayangkara Jakarta Raya",
        "strNumber": "Terdaftar Resmi BSSN / STR ACAD",
        "date": "STR Terdaftar Resmi",
        "rfcCompliance": "Terdaftar & Terpublikasi",
        "province": "Bekasi, Jawa Barat",
        "email": "csirt@ubharajaya.ac.id",
        "web": "https://csirt.ubharajaya.ac.id/",
        "fullDesc": "Bekasi, Jawa Barat. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional.",
        "services": [
            "Incident Response",
            "Koordinasi Penanganan Insiden",
            "Pemantauan Jaringan & Kerentanan",
            "Edukasi & Imbauan Keamanan Siber"
        ]
    },
    "ubbg": {
        "univName": "Universitas Bina Bangsa Getsempena",
        "csirtName": "CSIRT UBBG",
        "type": "PTS",
        "regionBadge": "Sumatera",
        "statusText": "Aktif (STR BSSN)",
        "statusClass": "status-active",
        "leadDept": "Pusat TIK & Pengamanan Siber Universitas Bina Bangsa Getsempena",
        "strNumber": "Terdaftar Resmi BSSN / STR ACAD",
        "date": "STR Terdaftar Resmi",
        "rfcCompliance": "Terdaftar & Terpublikasi",
        "province": "Banda Aceh, Aceh",
        "email": "csirt@ubbg.ac.id",
        "web": "https://csirt.bbg.ac.id/",
        "fullDesc": "Banda Aceh, Aceh. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional.",
        "services": [
            "Incident Response",
            "Koordinasi Penanganan Insiden",
            "Pemantauan Jaringan & Kerentanan",
            "Edukasi & Imbauan Keamanan Siber"
        ]
    },
    "binadarma": {
        "univName": "Universitas Bina Darma",
        "csirtName": "UBD-CSIRT",
        "type": "PTS",
        "regionBadge": "Sumatera",
        "statusText": "Aktif (STR BSSN)",
        "statusClass": "status-active",
        "leadDept": "Pusat TIK & Pengamanan Siber Universitas Bina Darma",
        "strNumber": "Terdaftar Resmi BSSN / STR ACAD",
        "date": "STR Terdaftar Resmi",
        "rfcCompliance": "Terdaftar & Terpublikasi",
        "province": "Palembang, Sumatera Selatan",
        "email": "csirt@binadarma.ac.id",
        "web": "-",
        "fullDesc": "Palembang, Sumatera Selatan. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional.",
        "services": [
            "Incident Response",
            "Koordinasi Penanganan Insiden",
            "Pemantauan Jaringan & Kerentanan",
            "Edukasi & Imbauan Keamanan Siber"
        ]
    },
    "bsi": {
        "univName": "Universitas Bina Sarana Informatika",
        "csirtName": "ACAD UBSI CSIRT",
        "type": "PTS",
        "regionBadge": "Jawa & DIY",
        "statusText": "Aktif (STR BSSN)",
        "statusClass": "status-active",
        "leadDept": "Pusat TIK & Pengamanan Siber Universitas Bina Sarana Informatika",
        "strNumber": "Terdaftar Resmi BSSN / STR ACAD",
        "date": "STR Terdaftar Resmi",
        "rfcCompliance": "Terdaftar & Terpublikasi",
        "province": "Jakarta Timur, DKI Jakarta",
        "email": "csirt@bsi.ac.id",
        "web": "https://csirt.bsi.ac.id/",
        "fullDesc": "Jakarta Timur, DKI Jakarta. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional.",
        "services": [
            "Incident Response",
            "Koordinasi Penanganan Insiden",
            "Pemantauan Jaringan & Kerentanan",
            "Edukasi & Imbauan Keamanan Siber"
        ]
    },
    "ub": {
        "univName": "Universitas Brawijaya",
        "csirtName": "UB-CSIRT",
        "type": "PTN",
        "regionBadge": "Jawa & DIY",
        "statusText": "Aktif (STR BSSN)",
        "statusClass": "status-active",
        "leadDept": "Pusat TIK & Pengamanan Siber Universitas Brawijaya",
        "strNumber": "Terdaftar Resmi BSSN / STR ACAD",
        "date": "STR Terdaftar Resmi",
        "rfcCompliance": "Terdaftar & Terpublikasi",
        "province": "Malang, Jawa Timur",
        "email": "csirt@ub.ac.id",
        "web": "https://csirt.ub.ac.id/",
        "fullDesc": "Malang, Jawa Timur. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional.",
        "services": [
            "Incident Response",
            "Koordinasi Penanganan Insiden",
            "Pemantauan Jaringan & Kerentanan",
            "Edukasi & Imbauan Keamanan Siber"
        ]
    },
    "ubpkarawang": {
        "univName": "Universitas Buana Perjuangan Karawang",
        "csirtName": "ACAD UBP Karawang CSIRT",
        "type": "PTS",
        "regionBadge": "Jawa & DIY",
        "statusText": "Proses TTIS (Belum STR)",
        "statusClass": "status-dev",
        "leadDept": "Pusat TIK & Pengamanan Siber Universitas Buana Perjuangan Karawang",
        "strNumber": "Tahap Pembentukan / Persiapan Registrasi TTIS BSSN",
        "date": "Dalam Proses Pembentukan TTIS",
        "rfcCompliance": "Penyusunan Pedoman & Profil TTIS",
        "province": "Karawang, Jawa Barat",
        "email": "csirt@ubpkarawang.ac.id",
        "web": "-",
        "fullDesc": "Karawang, Jawa Barat. Dalam tahap akselerasi pembentukan Tim Tanggap Insiden Siber (TTIS) dan persiapan registrasi STR BSSN.",
        "services": [
            "Pengamanan Sistem Internal Kampus",
            "Sosialisasi Kesadaran Keamanan Siber",
            "Penyusunan Prosedur Tanggap Insiden",
            "Asistensi Pembentukan TTIS BSSN"
        ]
    },
    "budiluhur": {
        "univName": "Universitas Budi Luhur",
        "csirtName": "ACAD UBL CSIRT",
        "type": "PTS",
        "regionBadge": "Jawa & DIY",
        "statusText": "Aktif (STR BSSN)",
        "statusClass": "status-active",
        "leadDept": "Pusat TIK & Pengamanan Siber Universitas Budi Luhur",
        "strNumber": "Terdaftar Resmi BSSN / STR ACAD",
        "date": "STR Terdaftar Resmi",
        "rfcCompliance": "Terdaftar & Terpublikasi",
        "province": "Jakarta Selatan, DKI Jakarta",
        "email": "csirt@budiluhur.ac.id",
        "web": "https://csirt.budiluhur.ac.id/",
        "fullDesc": "Jakarta Selatan, DKI Jakarta. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional.",
        "services": [
            "Incident Response",
            "Koordinasi Penanganan Insiden",
            "Pemantauan Jaringan & Kerentanan",
            "Edukasi & Imbauan Keamanan Siber"
        ]
    },
    "udinus": {
        "univName": "Universitas Dian Nuswantoro",
        "csirtName": "UDINUS-CSIRT",
        "type": "PTS",
        "regionBadge": "Jawa & DIY",
        "statusText": "Aktif (STR BSSN)",
        "statusClass": "status-active",
        "leadDept": "Pusat TIK & Pengamanan Siber Universitas Dian Nuswantoro",
        "strNumber": "Terdaftar Resmi BSSN / STR ACAD",
        "date": "STR Terdaftar Resmi",
        "rfcCompliance": "Terdaftar & Terpublikasi",
        "province": "Semarang, Jawa Tengah",
        "email": "csirt@udinus.ac.id",
        "web": "-",
        "fullDesc": "Semarang, Jawa Tengah. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional.",
        "services": [
            "Incident Response",
            "Koordinasi Penanganan Insiden",
            "Pemantauan Jaringan & Kerentanan",
            "Edukasi & Imbauan Keamanan Siber"
        ]
    },
    "undip": {
        "univName": "Universitas Diponegoro",
        "csirtName": "UNDIP-CSIRT",
        "type": "PTN",
        "regionBadge": "Jawa & DIY",
        "statusText": "Aktif (STR BSSN)",
        "statusClass": "status-active",
        "leadDept": "Pusat TIK & Pengamanan Siber Universitas Diponegoro",
        "strNumber": "Terdaftar Resmi BSSN / STR ACAD",
        "date": "STR Terdaftar Resmi",
        "rfcCompliance": "Terdaftar & Terpublikasi",
        "province": "Semarang, Jawa Tengah",
        "email": "csirt@undip.ac.id",
        "web": "-",
        "fullDesc": "Semarang, Jawa Tengah. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional.",
        "services": [
            "Incident Response",
            "Koordinasi Penanganan Insiden",
            "Pemantauan Jaringan & Kerentanan",
            "Edukasi & Imbauan Keamanan Siber"
        ]
    },
    "ugm": {
        "univName": "Universitas Gadjah Mada",
        "csirtName": "UGM-CSIRT",
        "type": "PTN",
        "regionBadge": "Jawa & DIY",
        "statusText": "Aktif (STR BSSN)",
        "statusClass": "status-active",
        "leadDept": "Pusat TIK & Pengamanan Siber Universitas Gadjah Mada",
        "strNumber": "Terdaftar Resmi BSSN / STR ACAD",
        "date": "STR Terdaftar Resmi",
        "rfcCompliance": "Terdaftar & Terpublikasi",
        "province": "Sleman, D.I. Yogyakarta",
        "email": "csirt@ugm.ac.id",
        "web": "https://csirt.ugm.ac.id/",
        "fullDesc": "Sleman, D.I. Yogyakarta. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional.",
        "services": [
            "Incident Response",
            "Koordinasi Penanganan Insiden",
            "Pemantauan Jaringan & Kerentanan",
            "Edukasi & Imbauan Keamanan Siber"
        ]
    },
    "unhas": {
        "univName": "Universitas Hasanuddin",
        "csirtName": "UNHAS-CSIRT",
        "type": "PTN",
        "regionBadge": "Sulawesi",
        "statusText": "Aktif (STR BSSN)",
        "statusClass": "status-active",
        "leadDept": "Pusat TIK & Pengamanan Siber Universitas Hasanuddin",
        "strNumber": "Terdaftar Resmi BSSN / STR ACAD",
        "date": "STR Terdaftar Resmi",
        "rfcCompliance": "Terdaftar & Terpublikasi",
        "province": "Makassar, Sulawesi Selatan",
        "email": "csirt@unhas.ac.id",
        "web": "-",
        "fullDesc": "Makassar, Sulawesi Selatan. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional.",
        "services": [
            "Incident Response",
            "Koordinasi Penanganan Insiden",
            "Pemantauan Jaringan & Kerentanan",
            "Edukasi & Imbauan Keamanan Siber"
        ]
    },
    "ui": {
        "univName": "Universitas Indonesia",
        "csirtName": "UI-CSIRT",
        "type": "PTN",
        "regionBadge": "Jawa & DIY",
        "statusText": "Aktif (STR BSSN)",
        "statusClass": "status-active",
        "leadDept": "Pusat TIK & Pengamanan Siber Universitas Indonesia",
        "strNumber": "Terdaftar Resmi BSSN / STR ACAD",
        "date": "STR Terdaftar Resmi",
        "rfcCompliance": "Terdaftar & Terpublikasi",
        "province": "Depok, Jawa Barat",
        "email": "csirt@ui.ac.id",
        "web": "-",
        "fullDesc": "Depok, Jawa Barat. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional.",
        "services": [
            "Incident Response",
            "Koordinasi Penanganan Insiden",
            "Pemantauan Jaringan & Kerentanan",
            "Edukasi & Imbauan Keamanan Siber"
        ]
    },
    "uii": {
        "univName": "Universitas Islam Indonesia",
        "csirtName": "UII-CSIRT",
        "type": "PTS",
        "regionBadge": "Jawa & DIY",
        "statusText": "Aktif (STR BSSN)",
        "statusClass": "status-active",
        "leadDept": "Pusat TIK & Pengamanan Siber Universitas Islam Indonesia",
        "strNumber": "Terdaftar Resmi BSSN / STR ACAD",
        "date": "STR Terdaftar Resmi",
        "rfcCompliance": "Terdaftar & Terpublikasi",
        "province": "Sleman, D.I. Yogyakarta",
        "email": "csirt@uii.ac.id",
        "web": "https://soc.uii.id/csirt/",
        "fullDesc": "Sleman, D.I. Yogyakarta. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional.",
        "services": [
            "Incident Response",
            "Koordinasi Penanganan Insiden",
            "Pemantauan Jaringan & Kerentanan",
            "Edukasi & Imbauan Keamanan Siber"
        ]
    },
    "uinsaizu": {
        "univName": "Universitas Islam Negeri Prof. K.H. Saifuddin Zuhri Purwokerto",
        "csirtName": "UIN SAIZU CSIRT",
        "type": "PTKIN",
        "regionBadge": "Jawa & DIY",
        "statusText": "Aktif (STR BSSN)",
        "statusClass": "status-active",
        "leadDept": "Pusat TIK & Pengamanan Siber Universitas Islam Negeri Prof. K.H. Saifuddin Zuhri Purwokerto",
        "strNumber": "Terdaftar Resmi BSSN / STR ACAD",
        "date": "STR Terdaftar Resmi",
        "rfcCompliance": "Terdaftar & Terpublikasi",
        "province": "Purwokerto, Jawa Tengah",
        "email": "csirt@uinsaizu.ac.id",
        "web": "https://tipd.uinsaizu.ac.id/",
        "fullDesc": "Purwokerto, Jawa Tengah. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional.",
        "services": [
            "Incident Response",
            "Koordinasi Penanganan Insiden",
            "Pemantauan Jaringan & Kerentanan",
            "Edukasi & Imbauan Keamanan Siber"
        ]
    },
    "uinsi": {
        "univName": "Universitas Islam Negeri Sultan Aji Muhammad Idris Samarinda",
        "csirtName": "UINSI-CSIRT",
        "type": "PTKIN",
        "regionBadge": "Kalimantan",
        "statusText": "Aktif (STR BSSN)",
        "statusClass": "status-active",
        "leadDept": "Pusat TIK & Pengamanan Siber Universitas Islam Negeri Sultan Aji Muhammad Idris Samarinda",
        "strNumber": "Terdaftar Resmi BSSN / STR ACAD",
        "date": "STR Terdaftar Resmi",
        "rfcCompliance": "Terdaftar & Terpublikasi",
        "province": "Samarinda, Kalimantan Timur",
        "email": "csirt@uinsi.ac.id",
        "web": "https://tipd.uinsi.ac.id/computer-security-incident-response-team-csirt/",
        "fullDesc": "Samarinda, Kalimantan Timur. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional.",
        "services": [
            "Incident Response",
            "Koordinasi Penanganan Insiden",
            "Pemantauan Jaringan & Kerentanan",
            "Edukasi & Imbauan Keamanan Siber"
        ]
    },
    "uinjuraisiwo": {
        "univName": "Universitas Islam Negeri Jurai Siwo Lampung",
        "csirtName": "UIN Jurai Siwo CSIRT",
        "type": "PTKIN",
        "regionBadge": "Sumatera",
        "statusText": "Proses TTIS (Belum STR)",
        "statusClass": "status-dev",
        "leadDept": "Pusat TIK & Pengamanan Siber Universitas Islam Negeri Jurai Siwo Lampung",
        "strNumber": "Tahap Pembentukan / Persiapan Registrasi TTIS BSSN",
        "date": "Dalam Proses Pembentukan TTIS",
        "rfcCompliance": "Penyusunan Pedoman & Profil TTIS",
        "province": "Lampung",
        "email": "csirt@uinjuraisiwo.ac.id",
        "web": "-",
        "fullDesc": "Lampung. Dalam tahap akselerasi pembentukan Tim Tanggap Insiden Siber (TTIS) dan persiapan registrasi STR BSSN.",
        "services": [
            "Pengamanan Sistem Internal Kampus",
            "Sosialisasi Kesadaran Keamanan Siber",
            "Penyusunan Prosedur Tanggap Insiden",
            "Asistensi Pembentukan TTIS BSSN"
        ]
    },
    "uinponorogo": {
        "univName": "Universitas Islam Negeri Kiai Ageng Muhammad Besari Ponorogo",
        "csirtName": "UIN Ponorogo CSIRT",
        "type": "PTKIN",
        "regionBadge": "Jawa & DIY",
        "statusText": "Proses TTIS (Belum STR)",
        "statusClass": "status-dev",
        "leadDept": "Pusat TIK & Pengamanan Siber Universitas Islam Negeri Kiai Ageng Muhammad Besari Ponorogo",
        "strNumber": "Tahap Pembentukan / Persiapan Registrasi TTIS BSSN",
        "date": "Dalam Proses Pembentukan TTIS",
        "rfcCompliance": "Penyusunan Pedoman & Profil TTIS",
        "province": "Ponorogo, Jawa Timur",
        "email": "csirt@uinponorogo.ac.id",
        "web": "-",
        "fullDesc": "Ponorogo, Jawa Timur. Dalam tahap akselerasi pembentukan Tim Tanggap Insiden Siber (TTIS) dan persiapan registrasi STR BSSN.",
        "services": [
            "Pengamanan Sistem Internal Kampus",
            "Sosialisasi Kesadaran Keamanan Siber",
            "Penyusunan Prosedur Tanggap Insiden",
            "Asistensi Pembentukan TTIS BSSN"
        ]
    },
    "uinpalangka": {
        "univName": "Universitas Islam Negeri Palangka Raya",
        "csirtName": "UIN Palangka Raya CSIRT",
        "type": "PTKIN",
        "regionBadge": "Kalimantan",
        "statusText": "Proses TTIS (Belum STR)",
        "statusClass": "status-dev",
        "leadDept": "Pusat TIK & Pengamanan Siber Universitas Islam Negeri Palangka Raya",
        "strNumber": "Tahap Pembentukan / Persiapan Registrasi TTIS BSSN",
        "date": "Dalam Proses Pembentukan TTIS",
        "rfcCompliance": "Penyusunan Pedoman & Profil TTIS",
        "province": "Palangka Raya, Kalimantan Tengah",
        "email": "csirt@uinpalangka.ac.id",
        "web": "-",
        "fullDesc": "Palangka Raya, Kalimantan Tengah. Dalam tahap akselerasi pembentukan Tim Tanggap Insiden Siber (TTIS) dan persiapan registrasi STR BSSN.",
        "services": [
            "Pengamanan Sistem Internal Kampus",
            "Sosialisasi Kesadaran Keamanan Siber",
            "Penyusunan Prosedur Tanggap Insiden",
            "Asistensi Pembentukan TTIS BSSN"
        ]
    },
    "uinsuska": {
        "univName": "Universitas Islam Negeri Sultan Syarif Kasim Riau",
        "csirtName": "UIN Suska CSIRT",
        "type": "PTKIN",
        "regionBadge": "Sumatera",
        "statusText": "Aktif (STR BSSN)",
        "statusClass": "status-active",
        "leadDept": "Pusat TIK & Pengamanan Siber Universitas Islam Negeri Sultan Syarif Kasim Riau",
        "strNumber": "Terdaftar Resmi BSSN / STR ACAD",
        "date": "STR Terdaftar Resmi",
        "rfcCompliance": "Terdaftar & Terpublikasi",
        "province": "Pekanbaru, Riau",
        "email": "csirt@uinsuska.ac.id",
        "web": "-",
        "fullDesc": "Pekanbaru, Riau. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional.",
        "services": [
            "Incident Response",
            "Koordinasi Penanganan Insiden",
            "Pemantauan Jaringan & Kerentanan",
            "Edukasi & Imbauan Keamanan Siber"
        ]
    },
    "uinsgd": {
        "univName": "Universitas Islam Negeri Sunan Gunung Djati Bandung",
        "csirtName": "UIN SGD CSIRT",
        "type": "PTKIN",
        "regionBadge": "Jawa & DIY",
        "statusText": "Aktif (STR BSSN)",
        "statusClass": "status-active",
        "leadDept": "Pusat TIK & Pengamanan Siber Universitas Islam Negeri Sunan Gunung Djati Bandung",
        "strNumber": "Terdaftar Resmi BSSN / STR ACAD",
        "date": "STR Terdaftar Resmi",
        "rfcCompliance": "Terdaftar & Terpublikasi",
        "province": "Bandung, Jawa Barat",
        "email": "csirt@uinsgd.ac.id",
        "web": "-",
        "fullDesc": "Bandung, Jawa Barat. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional.",
        "services": [
            "Incident Response",
            "Koordinasi Penanganan Insiden",
            "Pemantauan Jaringan & Kerentanan",
            "Edukasi & Imbauan Keamanan Siber"
        ]
    },
    "uinmaliki": {
        "univName": "Universitas Islam Negeri Maulana Malik Ibrahim Malang",
        "csirtName": "UIN Maliki TTIS/CSIRT",
        "type": "PTKIN",
        "regionBadge": "Jawa & DIY",
        "statusText": "Aktif (STR BSSN)",
        "statusClass": "status-active",
        "leadDept": "Pusat TIK & Pengamanan Siber Universitas Islam Negeri Maulana Malik Ibrahim Malang",
        "strNumber": "Terdaftar Resmi BSSN / STR ACAD",
        "date": "STR Terdaftar Resmi",
        "rfcCompliance": "Terdaftar & Terpublikasi",
        "province": "Malang, Jawa Timur",
        "email": "csirt@uinmaliki.ac.id",
        "web": "https://ttis.uin-malang.ac.id/en/",
        "fullDesc": "Malang, Jawa Timur. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional.",
        "services": [
            "Incident Response",
            "Koordinasi Penanganan Insiden",
            "Pemantauan Jaringan & Kerentanan",
            "Edukasi & Imbauan Keamanan Siber"
        ]
    },
    "uniji": {
        "univName": "Universitas Jakarta Internasional",
        "csirtName": "UNIJI-CSIRT",
        "type": "PTS",
        "regionBadge": "Jawa & DIY",
        "statusText": "Proses TTIS (Belum STR)",
        "statusClass": "status-dev",
        "leadDept": "Pusat TIK & Pengamanan Siber Universitas Jakarta Internasional",
        "strNumber": "Tahap Pembentukan / Persiapan Registrasi TTIS BSSN",
        "date": "Dalam Proses Pembentukan TTIS",
        "rfcCompliance": "Penyusunan Pedoman & Profil TTIS",
        "province": "Jakarta Barat, DKI Jakarta",
        "email": "csirt@uniji.ac.id",
        "web": "-",
        "fullDesc": "Jakarta Barat, DKI Jakarta. Dalam tahap akselerasi pembentukan Tim Tanggap Insiden Siber (TTIS) dan persiapan registrasi STR BSSN.",
        "services": [
            "Pengamanan Sistem Internal Kampus",
            "Sosialisasi Kesadaran Keamanan Siber",
            "Penyusunan Prosedur Tanggap Insiden",
            "Asistensi Pembentukan TTIS BSSN"
        ]
    },
    "atmajaya": {
        "univName": "Universitas Katolik Atma Jaya",
        "csirtName": "Atma Jaya CSIRT",
        "type": "PTS",
        "regionBadge": "Jawa & DIY",
        "statusText": "Aktif (STR BSSN)",
        "statusClass": "status-active",
        "leadDept": "Pusat TIK & Pengamanan Siber Universitas Katolik Atma Jaya",
        "strNumber": "Terdaftar Resmi BSSN / STR ACAD",
        "date": "STR Terdaftar Resmi",
        "rfcCompliance": "Terdaftar & Terpublikasi",
        "province": "Jakarta Selatan, DKI Jakarta",
        "email": "csirt@atmajaya.ac.id",
        "web": "-",
        "fullDesc": "Jakarta Selatan, DKI Jakarta. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional.",
        "services": [
            "Incident Response",
            "Koordinasi Penanganan Insiden",
            "Pemantauan Jaringan & Kerentanan",
            "Edukasi & Imbauan Keamanan Siber"
        ]
    },
    "maranatha": {
        "univName": "Universitas Kristen Maranatha Bandung",
        "csirtName": "ACAD UK Maranatha CSIRT",
        "type": "PTS",
        "regionBadge": "Jawa & DIY",
        "statusText": "Aktif (STR BSSN)",
        "statusClass": "status-active",
        "leadDept": "Pusat TIK & Pengamanan Siber Universitas Kristen Maranatha Bandung",
        "strNumber": "Terdaftar Resmi BSSN / STR ACAD",
        "date": "STR Terdaftar Resmi",
        "rfcCompliance": "Terdaftar & Terpublikasi",
        "province": "Bandung, Jawa Barat",
        "email": "csirt@maranatha.ac.id",
        "web": "-",
        "fullDesc": "Bandung, Jawa Barat. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional.",
        "services": [
            "Incident Response",
            "Koordinasi Penanganan Insiden",
            "Pemantauan Jaringan & Kerentanan",
            "Edukasi & Imbauan Keamanan Siber"
        ]
    },
    "ukpetra": {
        "univName": "Universitas Kristen Petra",
        "csirtName": "Petra-CSIRT",
        "type": "PTS",
        "regionBadge": "Jawa & DIY",
        "statusText": "Aktif (STR BSSN)",
        "statusClass": "status-active",
        "leadDept": "Pusat TIK & Pengamanan Siber Universitas Kristen Petra",
        "strNumber": "Terdaftar Resmi BSSN / STR ACAD",
        "date": "STR Terdaftar Resmi",
        "rfcCompliance": "Terdaftar & Terpublikasi",
        "province": "Surabaya, Jawa Timur",
        "email": "csirt@ukpetra.ac.id",
        "web": "-",
        "fullDesc": "Surabaya, Jawa Timur. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional.",
        "services": [
            "Incident Response",
            "Koordinasi Penanganan Insiden",
            "Pemantauan Jaringan & Kerentanan",
            "Edukasi & Imbauan Keamanan Siber"
        ]
    },
    "uksw": {
        "univName": "Universitas Kristen Satya Wacana",
        "csirtName": "UKSW-CSIRT",
        "type": "PTS",
        "regionBadge": "Jawa & DIY",
        "statusText": "Aktif (STR BSSN)",
        "statusClass": "status-active",
        "leadDept": "Pusat TIK & Pengamanan Siber Universitas Kristen Satya Wacana",
        "strNumber": "Terdaftar Resmi BSSN / STR ACAD",
        "date": "STR Terdaftar Resmi",
        "rfcCompliance": "Terdaftar & Terpublikasi",
        "province": "Salatiga, Jawa Tengah",
        "email": "csirt@uksw.ac.id",
        "web": "-",
        "fullDesc": "Salatiga, Jawa Tengah. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional.",
        "services": [
            "Incident Response",
            "Koordinasi Penanganan Insiden",
            "Pemantauan Jaringan & Kerentanan",
            "Edukasi & Imbauan Keamanan Siber"
        ]
    },
    "uniku": {
        "univName": "Universitas Kuningan",
        "csirtName": "UNIKU-CSIRT",
        "type": "PTS",
        "regionBadge": "Jawa & DIY",
        "statusText": "Aktif (STR BSSN)",
        "statusClass": "status-active",
        "leadDept": "Pusat TIK & Pengamanan Siber Universitas Kuningan",
        "strNumber": "Terdaftar Resmi BSSN / STR ACAD",
        "date": "STR Terdaftar Resmi",
        "rfcCompliance": "Terdaftar & Terpublikasi",
        "province": "Kuningan, Jawa Barat",
        "email": "csirt@uniku.ac.id",
        "web": "https://csirt.uniku.ac.id/",
        "fullDesc": "Kuningan, Jawa Barat. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional.",
        "services": [
            "Incident Response",
            "Koordinasi Penanganan Insiden",
            "Pemantauan Jaringan & Kerentanan",
            "Edukasi & Imbauan Keamanan Siber"
        ]
    },
    "unma": {
        "univName": "Universitas Majalengka",
        "csirtName": "UNMA-CSIRT",
        "type": "PTS",
        "regionBadge": "Jawa & DIY",
        "statusText": "Proses TTIS (Belum STR)",
        "statusClass": "status-dev",
        "leadDept": "Pusat TIK & Pengamanan Siber Universitas Majalengka",
        "strNumber": "Tahap Pembentukan / Persiapan Registrasi TTIS BSSN",
        "date": "Dalam Proses Pembentukan TTIS",
        "rfcCompliance": "Penyusunan Pedoman & Profil TTIS",
        "province": "Majalengka, Jawa Barat",
        "email": "csirt@unma.ac.id",
        "web": "-",
        "fullDesc": "Majalengka, Jawa Barat. Dalam tahap akselerasi pembentukan Tim Tanggap Insiden Siber (TTIS) dan persiapan registrasi STR BSSN.",
        "services": [
            "Pengamanan Sistem Internal Kampus",
            "Sosialisasi Kesadaran Keamanan Siber",
            "Penyusunan Prosedur Tanggap Insiden",
            "Asistensi Pembentukan TTIS BSSN"
        ]
    },
    "unram": {
        "univName": "Universitas Mataram",
        "csirtName": "UNRAM-CSIRT",
        "type": "PTN",
        "regionBadge": "Bali & Nusa Tenggara",
        "statusText": "Aktif (STR BSSN)",
        "statusClass": "status-active",
        "leadDept": "Pusat TIK & Pengamanan Siber Universitas Mataram",
        "strNumber": "Terdaftar Resmi BSSN / STR ACAD",
        "date": "STR Terdaftar Resmi",
        "rfcCompliance": "Terdaftar & Terpublikasi",
        "province": "Mataram, Nusa Tenggara Barat",
        "email": "csirt@unram.ac.id",
        "web": "https://csirt.unram.ac.id/",
        "fullDesc": "Mataram, Nusa Tenggara Barat. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional.",
        "services": [
            "Incident Response",
            "Koordinasi Penanganan Insiden",
            "Pemantauan Jaringan & Kerentanan",
            "Edukasi & Imbauan Keamanan Siber"
        ]
    },
    "umm": {
        "univName": "Universitas Muhammadiyah Malang",
        "csirtName": "UMM-CSIRT",
        "type": "PTS",
        "regionBadge": "Jawa & DIY",
        "statusText": "Aktif (STR BSSN)",
        "statusClass": "status-active",
        "leadDept": "Pusat TIK & Pengamanan Siber Universitas Muhammadiyah Malang",
        "strNumber": "Terdaftar Resmi BSSN / STR ACAD",
        "date": "STR Terdaftar Resmi",
        "rfcCompliance": "Terdaftar & Terpublikasi",
        "province": "Malang, Jawa Timur",
        "email": "csirt@umm.ac.id",
        "web": "-",
        "fullDesc": "Malang, Jawa Timur. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional.",
        "services": [
            "Incident Response",
            "Koordinasi Penanganan Insiden",
            "Pemantauan Jaringan & Kerentanan",
            "Edukasi & Imbauan Keamanan Siber"
        ]
    },
    "ummetro": {
        "univName": "Universitas Muhammadiyah Metro",
        "csirtName": "UM Metro CSIRT",
        "type": "PTS",
        "regionBadge": "Sumatera",
        "statusText": "Aktif (STR BSSN)",
        "statusClass": "status-active",
        "leadDept": "Pusat TIK & Pengamanan Siber Universitas Muhammadiyah Metro",
        "strNumber": "Terdaftar Resmi BSSN / STR ACAD",
        "date": "STR Terdaftar Resmi",
        "rfcCompliance": "Terdaftar & Terpublikasi",
        "province": "Metro, Lampung",
        "email": "csirt@ummetro.ac.id",
        "web": "-",
        "fullDesc": "Metro, Lampung. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional.",
        "services": [
            "Incident Response",
            "Koordinasi Penanganan Insiden",
            "Pemantauan Jaringan & Kerentanan",
            "Edukasi & Imbauan Keamanan Siber"
        ]
    },
    "umy": {
        "univName": "Universitas Muhammadiyah Yogyakarta",
        "csirtName": "UMY-CSIRT",
        "type": "PTS",
        "regionBadge": "Jawa & DIY",
        "statusText": "Aktif (STR BSSN)",
        "statusClass": "status-active",
        "leadDept": "Pusat TIK & Pengamanan Siber Universitas Muhammadiyah Yogyakarta",
        "strNumber": "Terdaftar Resmi BSSN / STR ACAD",
        "date": "STR Terdaftar Resmi",
        "rfcCompliance": "Terdaftar & Terpublikasi",
        "province": "Bantul, D.I. Yogyakarta",
        "email": "csirt@umy.ac.id",
        "web": "https://csirt.umy.ac.id/",
        "fullDesc": "Bantul, D.I. Yogyakarta. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional.",
        "services": [
            "Incident Response",
            "Koordinasi Penanganan Insiden",
            "Pemantauan Jaringan & Kerentanan",
            "Edukasi & Imbauan Keamanan Siber"
        ]
    },
    "mdp": {
        "univName": "Universitas Multi Data Palembang",
        "csirtName": "MDP-CSIRT",
        "type": "PTS",
        "regionBadge": "Sumatera",
        "statusText": "Aktif (STR BSSN)",
        "statusClass": "status-active",
        "leadDept": "Pusat TIK & Pengamanan Siber Universitas Multi Data Palembang",
        "strNumber": "Terdaftar Resmi BSSN / STR ACAD",
        "date": "STR Terdaftar Resmi",
        "rfcCompliance": "Terdaftar & Terpublikasi",
        "province": "Palembang, Sumatera Selatan",
        "email": "csirt@mdp.ac.id",
        "web": "-",
        "fullDesc": "Palembang, Sumatera Selatan. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional.",
        "services": [
            "Incident Response",
            "Koordinasi Penanganan Insiden",
            "Pemantauan Jaringan & Kerentanan",
            "Edukasi & Imbauan Keamanan Siber"
        ]
    },
    "uny": {
        "univName": "Universitas Negeri Yogyakarta",
        "csirtName": "UNY-CSIRT",
        "type": "PTN",
        "regionBadge": "Jawa & DIY",
        "statusText": "Aktif (STR BSSN)",
        "statusClass": "status-active",
        "leadDept": "Pusat TIK & Pengamanan Siber Universitas Negeri Yogyakarta",
        "strNumber": "Terdaftar Resmi BSSN / STR ACAD",
        "date": "STR Terdaftar Resmi",
        "rfcCompliance": "Terdaftar & Terpublikasi",
        "province": "Sleman, D.I. Yogyakarta",
        "email": "csirt@uny.ac.id",
        "web": "https://csirt.uny.ac.id/",
        "fullDesc": "Sleman, D.I. Yogyakarta. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional.",
        "services": [
            "Incident Response",
            "Koordinasi Penanganan Insiden",
            "Pemantauan Jaringan & Kerentanan",
            "Edukasi & Imbauan Keamanan Siber"
        ]
    },
    "unm": {
        "univName": "Universitas Nusa Mandiri",
        "csirtName": "ACAD UNM CSIRT",
        "type": "PTS",
        "regionBadge": "Jawa & DIY",
        "statusText": "Aktif (STR BSSN)",
        "statusClass": "status-active",
        "leadDept": "Pusat TIK & Pengamanan Siber Universitas Nusa Mandiri",
        "strNumber": "Terdaftar Resmi BSSN / STR ACAD",
        "date": "STR Terdaftar Resmi",
        "rfcCompliance": "Terdaftar & Terpublikasi",
        "province": "Jakarta Timur, DKI Jakarta",
        "email": "csirt@unm.ac.id",
        "web": "https://csirt.nusamandiri.ac.id/",
        "fullDesc": "Jakarta Timur, DKI Jakarta. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional.",
        "services": [
            "Incident Response",
            "Koordinasi Penanganan Insiden",
            "Pemantauan Jaringan & Kerentanan",
            "Edukasi & Imbauan Keamanan Siber"
        ]
    },
    "uti": {
        "univName": "Universitas Teknokrat Indonesia",
        "csirtName": "UTI-CSIRT",
        "type": "PTS",
        "regionBadge": "Sumatera",
        "statusText": "Aktif (STR BSSN)",
        "statusClass": "status-active",
        "leadDept": "Pusat TIK & Pengamanan Siber Universitas Teknokrat Indonesia",
        "strNumber": "Terdaftar Resmi BSSN / STR ACAD",
        "date": "STR Terdaftar Resmi",
        "rfcCompliance": "Terdaftar & Terpublikasi",
        "province": "Bandar Lampung, Lampung",
        "email": "csirt@uti.ac.id",
        "web": "-",
        "fullDesc": "Bandar Lampung, Lampung. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional.",
        "services": [
            "Incident Response",
            "Koordinasi Penanganan Insiden",
            "Pemantauan Jaringan & Kerentanan",
            "Edukasi & Imbauan Keamanan Siber"
        ]
    },
    "ut": {
        "univName": "Universitas Terbuka",
        "csirtName": "UT-CSIRT",
        "type": "PTN",
        "regionBadge": "Jawa & DIY",
        "statusText": "Aktif (STR BSSN)",
        "statusClass": "status-active",
        "leadDept": "Pusat TIK & Pengamanan Siber Universitas Terbuka",
        "strNumber": "Terdaftar Resmi BSSN / STR ACAD",
        "date": "STR Terdaftar Resmi",
        "rfcCompliance": "Terdaftar & Terpublikasi",
        "province": "Tangerang Selatan, Banten",
        "email": "csirt@ut.ac.id",
        "web": "-",
        "fullDesc": "Tangerang Selatan, Banten. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional.",
        "services": [
            "Incident Response",
            "Koordinasi Penanganan Insiden",
            "Pemantauan Jaringan & Kerentanan",
            "Edukasi & Imbauan Keamanan Siber"
        ]
    },
    "iainmadura": {
        "univName": "IAIN Madura (Institut Agama Islam Negeri Madura)",
        "csirtName": "IAINMadura-CSIRT",
        "type": "PTKIN",
        "regionBadge": "Jawa & DIY",
        "statusText": "Aktif (STR BSSN)",
        "statusClass": "status-active",
        "leadDept": "UPT TIPD IAIN Madura",
        "strNumber": "STR Terdaftar Resmi BSSN",
        "date": "STR Terdaftar Resmi",
        "rfcCompliance": "Terdaftar & Terpublikasi",
        "province": "Pamekasan, Madura, Jawa Timur",
        "email": "csirt@iainmadura.ac.id",
        "web": "-",
        "fullDesc": "Pamekasan, Madura, Jawa Timur. Unit tanggap insiden siber resmi terdaftar STR BSSN dalam jejaring pertahanan siber akademik nasional.",
        "services": [
            "Incident Response",
            "Koordinasi Insiden",
            "Pemantauan Siber",
            "Edukasi Siber"
        ],
        "logo": "logo-iainmadura.png"
    }
};

  window.openCampusModal = function (campusId) {
    if (!campusId) return;
    const data = (window.campusDataRegistry && window.campusDataRegistry[campusId]) || campusDataRegistry[campusId];
    if (!data) return;

    const modal = document.getElementById("acadCampusModal");
    if (!modal) return;

    window.activeCampusModalId = campusId;

    // Pause Lenis smooth scroll if active so it doesn't intercept mouse wheel
    if (window.lenis && typeof window.lenis.stop === 'function') {
      try { window.lenis.stop(); } catch(err) {}
    }

    const activeLang = (document.documentElement.getAttribute("data-lang") || localStorage.getItem("acad_lang") || "id").toLowerCase();
    const isEn = (activeLang === "en");
    const enRegistry = window.campusDataRegistryEn || {};
    const enData = enRegistry[campusId] || {};

    // Header Kicker
    const elKicker = modal.querySelector(".campus-modal-kicker");
    if (elKicker) {
      elKicker.textContent = isEn ? "OFFICIAL CYBER INCIDENT RESPONSE TEAM (CSIRT) PROFILE" : "PROFIL RESMI TIM TANGGAP INSIDEN SIBER (TTIS)";
    }

    // 1. Univ Name & CSIRT Name
    const elUnivName = document.getElementById("cmUnivName");
    const elCsirtName = document.getElementById("cmCsirtName");
    if (elUnivName) elUnivName.textContent = data.univName;
    if (elCsirtName) elCsirtName.innerHTML = '<i class="fa-solid fa-shield-halved"></i> ' + data.csirtName;

    // 2. Badges in header
    const elTypeBadge = document.getElementById("cmTypeBadge");
    const elStatusBadge = document.getElementById("cmStatusBadge");
    const elRegionBadge = document.getElementById("cmRegionBadge");

    if (elTypeBadge) {
      const typeText = isEn ? (data.type === "PTN" ? "Public (PTN)" : "Private (PTS)") : data.type;
      elTypeBadge.innerHTML = '<i class="fa-solid fa-building-columns"></i> ' + typeText;
    }
    if (elStatusBadge) {
      const isAct = data.statusClass === "status-active";
      elStatusBadge.className = "cm-badge-status " + (isAct ? "status-active" : "status-forming");
      const statusText = isAct ? (isEn ? "Active (BSSN STR)" : "Aktif (STR BSSN)") : (isEn ? "In Formation" : "Dalam Pembentukan");
      elStatusBadge.innerHTML = (isAct ? '<i class="fa-solid fa-circle-check"></i> ' : '<i class="fa-solid fa-hourglass-half"></i> ') + statusText;
    }
    if (elRegionBadge) {
      let regText = data.regionBadge;
      if (isEn) {
        if (regText.includes("Jawa Timur")) regText = regText.replace("Jawa Timur", "East Java");
        if (regText.includes("Jawa Barat")) regText = regText.replace("Jawa Barat", "West Java");
        if (regText.includes("Jawa Tengah")) regText = regText.replace("Jawa Tengah", "Central Java");
        if (regText.includes("Sumatera")) regText = regText.replace("Sumatera", "Sumatra");
      }
      elRegionBadge.innerHTML = '<i class="fa-solid fa-location-dot"></i> ' + regText;
    }

    // 3. Logo handling (dynamic lookup or styled monogram badge)
    const elLogoImg = document.getElementById("cmLogoImg");
    const elLogoBadge = document.getElementById("cmLogoBadge");
    const cardImg = document.querySelector('.campus-card[data-campus-id="' + campusId + '"] img.campus-univ-logo');

    if (cardImg && elLogoImg) {
      elLogoImg.src = cardImg.src;
      elLogoImg.alt = "Logo " + data.univName;
      elLogoImg.style.display = "block";
      if (elLogoBadge) elLogoBadge.style.display = "none";
    } else if (elLogoBadge) {
      if (elLogoImg) elLogoImg.style.display = "none";
      elLogoBadge.textContent = data.monogram || "CSIRT";
      elLogoBadge.style.display = "flex";
    }

    // 4. Specs & Legal Identity
    const elLeadDept = document.getElementById("cmLeadDept");
    const elStrNumber = document.getElementById("cmStrNumber");
    const elDate = document.getElementById("cmDate");
    const elRfcCompliance = document.getElementById("cmRfcCompliance");
    const elProvince = document.getElementById("cmProvince");

    if (elLeadDept) elLeadDept.textContent = (isEn && enData.leadDept) ? enData.leadDept : data.leadDept;
    if (elStrNumber) elStrNumber.textContent = (isEn && enData.strNumber) ? enData.strNumber : data.strNumber;
    if (elDate) elDate.textContent = (isEn && enData.date) ? enData.date : data.date;
    if (elRfcCompliance) elRfcCompliance.textContent = (isEn && enData.rfcCompliance) ? enData.rfcCompliance : data.rfcCompliance;
    if (elProvince) elProvince.textContent = (isEn && enData.province) ? enData.province : data.province;

    // 5. Contacts
    const elEmailLink = document.getElementById("cmEmailLink");
    const elWebLink = document.getElementById("cmWebLink");
    const elVisitBtn = document.getElementById("cmVisitBtn");

    if (elEmailLink) {
      elEmailLink.href = "mailto:" + data.email;
      elEmailLink.textContent = data.email;
    }
    if (elWebLink) {
      if (data.web && data.web !== "-") {
        elWebLink.href = data.web;
        elWebLink.innerHTML = data.web.replace(/^https?:\/\//, "").replace(/\/$/, "") + ' <i class="fa-solid fa-arrow-up-right-from-square"></i>';
        elWebLink.style.pointerEvents = "auto";
        elWebLink.style.opacity = "1";
      } else {
        elWebLink.removeAttribute("href");
        elWebLink.innerHTML = '<span style="color: #94A3B8; font-size: 0.85rem;">- (Belum Memiliki Portal CSIRT)</span>';
        elWebLink.style.pointerEvents = "none";
        elWebLink.style.opacity = "0.75";
      }
    }
    if (elVisitBtn) {
      if (data.web && data.web !== "-") {
        elVisitBtn.href = data.web;
        elVisitBtn.style.display = "inline-flex";
      } else {
        elVisitBtn.removeAttribute("href");
        elVisitBtn.style.display = "none";
      }
    }

    // 6. Descriptions & Scope
    const elFullDesc = document.getElementById("cmFullDesc");
    const elScope = document.getElementById("cmScope");

    if (elFullDesc) elFullDesc.textContent = (isEn && enData.fullDesc) ? enData.fullDesc : data.fullDesc;
    if (elScope) elScope.textContent = (isEn && enData.scope) ? enData.scope : data.scope;

    // 7. Services Chips
    const elServicesGrid = document.getElementById("cmServicesGrid");
    const svcList = (isEn && enData.services) ? enData.services : (data.services || []);
    if (elServicesGrid) {
      elServicesGrid.innerHTML = "";
      svcList.forEach(function (svc) {
        const tag = document.createElement("span");
        tag.className = "cm-service-tag";
        tag.innerHTML = '<i class="fa-solid fa-shield-check"></i> ' + svc;
        elServicesGrid.appendChild(tag);
      });
    }

    // Alert Box Text
    const elAlertBox = document.getElementById("cmAlertBoxText");
    if (elAlertBox) {
      elAlertBox.innerHTML = isEn
        ? "This unit actively coordinates with the National Cyber Security Operations Center (Pusopskamsinas) BSSN and the Sectoral Hub of <strong>ACAD-CSIRT Indonesia</strong>."
        : "Unit ini berkoordinasi aktif dengan Pusat Operasi Keamanan Siber Nasional (Pusopskamsinas) BSSN dan Hub Sektoral <strong>ACAD-CSIRT Indonesia</strong>.";
    }

    // Footer Note & Action Buttons
    const footerNote = modal.querySelector(".cm-footer-note");
    if (footerNote) {
      footerNote.innerHTML = '<i class="fa-solid fa-database"></i> ' + (isEn ? "Official Verified Higher Education CSIRT Database" : "Database Resmi TTIS Pendidikan Tinggi Terverifikasi");
    }
    const closeBtn = modal.querySelector(".cm-footer-btns .btn-org-secondary");
    if (closeBtn) closeBtn.textContent = isEn ? "Close" : "Tutup";
    const visitBtn = modal.querySelector("#cmVisitBtn span");
    if (visitBtn) visitBtn.textContent = isEn ? "Visit Official Portal" : "Buka Portal Resmi";

    // 8. Open modal with animation
    modal.classList.add("open");
    modal.classList.add("active");
    modal.style.display = "flex";
    document.documentElement.classList.add("modal-open");
    document.body.classList.add("modal-open");
    document.body.style.overflow = "hidden";

    // Reset dialog scroll position
    const dialog = modal.querySelector(".acad-modal-dialog");
    if (dialog) dialog.scrollTop = 0;
  };

  window.__closeCampusModal = function () {
    const modal = document.getElementById("acadCampusModal");
    if (!modal) return;
    modal.classList.remove("open");
    modal.classList.remove("active");
    modal.style.display = "none";
    document.documentElement.classList.remove("modal-open");
    document.body.classList.remove("modal-open");
    document.body.style.overflow = "";
    window.activeCampusModalId = null;

    // Resume Lenis smooth scroll
    if (window.lenis && typeof window.lenis.start === 'function') {
      try { window.lenis.start(); } catch(err) {}
    }
  };

  // Close modal on backdrop click or ESC key
  const campusModalBackdrop = document.getElementById("acadCampusModal");
  if (campusModalBackdrop) {
    campusModalBackdrop.addEventListener("click", function (e) {
      if (e.target === campusModalBackdrop) {
        window.__closeCampusModal();
      }
    });
  }

  document.addEventListener("keydown", function (e) {
    if (e.key === "Escape" || e.key === "Esc") {
      const modal = document.getElementById("acadCampusModal");
      if (modal && (modal.classList.contains("active") || modal.style.display === "flex")) {
        window.__closeCampusModal();
      }
    }
  });

  // Direct Mouse-Wheel Event Listeners on Modal - strictly guarded
  const modalElem = document.getElementById("acadCampusModal");
  const dialogElem = modalElem ? modalElem.querySelector(".campus-profile-modal-dialog") : null;
  if (modalElem && dialogElem) {
    modalElem.addEventListener("wheel", function (e) {
      if (!modalElem.classList.contains("open") && !modalElem.classList.contains("active")) return;
      e.stopPropagation();
      if (e.deltaY) dialogElem.scrollTop += e.deltaY;
    }, { passive: false });
    dialogElem.addEventListener("wheel", function (e) {
      if (!modalElem.classList.contains("open") && !modalElem.classList.contains("active")) return;
      e.stopPropagation();
      if (e.deltaY) dialogElem.scrollTop += e.deltaY;
    }, { passive: false });
  }

  // ==========================================================================
  // UNIFIED DIRECTORY FILTER SUITE (Search, Status, Type, Region, Clear, Reset)
  // ==========================================================================
  const currentDirFilter = {
    region: "all"
  };

  function filterDirectory() {
    const searchInput = document.getElementById("dirLiveSearchInput");
    const statusSelect = document.getElementById("dirStatusSelect");
    const typeSelect = document.getElementById("dirTypeSelect");
    const clearBtn = document.getElementById("dirSearchClearBtn");
    const resetBtn = document.getElementById("dirResetFiltersBtn");
    const counterEl = document.getElementById("dirFilteredCount");
    const emptyState = document.getElementById("dirEmptyState");
    const cardsWrap = document.getElementById("campusCardsContainer");
    const tableWrap = document.getElementById("campusDirectoryTableWrap");
    const btnCards = document.getElementById("btnViewCards");
    const isTableView = btnCards && !btnCards.classList.contains("active");

    const query = searchInput ? searchInput.value.toLowerCase().trim() : "";
    const status = statusSelect ? statusSelect.value : "all";
    const type = typeSelect ? typeSelect.value : "all";
    const region = currentDirFilter.region || "all";

    // 1. Manage search clear button
    if (clearBtn) {
      clearBtn.style.display = query ? "flex" : "none";
    }

    // 2. Manage reset filter button visibility
    const isFiltered = (query !== "") || (status !== "all") || (type !== "all") || (region !== "all");
    if (resetBtn) {
      resetBtn.style.display = isFiltered ? "inline-flex" : "none";
    }

    // 3. Filter campus cards
    let matchCards = 0;
    const cards = document.querySelectorAll("#campusCardsContainer .campus-card");
    cards.forEach(function (card) {
      const cardRegion = card.getAttribute("data-region") || "";
      const cardType = card.getAttribute("data-type") || "";
      const cardStatus = card.getAttribute("data-status") || "";
      const cardText = card.textContent.toLowerCase();

      const matchRegion = (region === "all") || (cardRegion === region) || (region === "nasional" && cardRegion === "nasional");
      const matchType = (type === "all") || (cardType === type);
      const matchStatus = (status === "all") || (cardStatus === status);
      const matchSearch = !query || cardText.includes(query);

      if (matchRegion && matchType && matchStatus && matchSearch) {
        card.classList.remove("is-hidden");
        card.setAttribute("data-hidden", "false");
        card.style.removeProperty("display");
        card.style.display = "";
        card.style.opacity = "1";
        matchCards++;
      } else {
        card.classList.add("is-hidden");
        card.setAttribute("data-hidden", "true");
        card.style.setProperty("display", "none", "important");
      }
    });

    // 4. Filter table rows
    let matchRows = 0;
    const rows = document.querySelectorAll("#csirtDirectoryTable tbody tr");
    rows.forEach(function (row) {
      const rowRegion = row.getAttribute("data-region") || "";
      const rowType = row.getAttribute("data-type") || "";
      const rowStatus = row.getAttribute("data-status") || "";
      const rowText = row.textContent.toLowerCase();

      const matchRegion = (region === "all") || (rowRegion === region) || (region === "nasional" && rowRegion === "nasional");
      const matchType = (type === "all") || (rowType === type);
      const matchStatus = (status === "all") || (rowStatus === status);
      const matchSearch = !query || rowText.includes(query);

      if (matchRegion && matchType && matchStatus && matchSearch) {
        row.classList.remove("is-hidden");
        row.setAttribute("data-hidden", "false");
        row.style.removeProperty("display");
        row.style.display = "";
        matchRows++;
      } else {
        row.classList.add("is-hidden");
        row.setAttribute("data-hidden", "true");
        row.style.setProperty("display", "none", "important");
      }
    });

    // 5. Update summary result count
    const totalMatches = Math.max(matchCards, matchRows);
    if (counterEl) {
      counterEl.textContent = totalMatches;
    }

    // 6. Handle empty state vs normal display
    if (totalMatches === 0) {
      if (emptyState) emptyState.style.display = "block";
      if (cardsWrap) cardsWrap.style.setProperty("display", "none", "important");
      if (tableWrap) tableWrap.style.setProperty("display", "none", "important");
    } else {
      if (emptyState) emptyState.style.display = "none";
      if (isTableView) {
        if (cardsWrap) cardsWrap.style.setProperty("display", "none", "important");
        if (tableWrap) {
          tableWrap.style.removeProperty("display");
          tableWrap.style.display = "block";
        }
      } else {
        if (cardsWrap) {
          cardsWrap.style.removeProperty("display");
          cardsWrap.style.display = "";
        }
        if (tableWrap) tableWrap.style.setProperty("display", "none", "important");
      }
    }
  }

  // Core function to activate region across map, selector cards, pill buttons, and directory table
  function activateRegion(regionKey) {
    if (!regionKey) regionKey = "all";
    currentSelectedRegion = regionKey;
    currentDirFilter.region = regionKey;

    // 1. Highlight selector buttons
    regionCards.forEach(function (card) {
      const cardReg = card.getAttribute("data-region") || "all";
      if (cardReg === regionKey) {
        card.classList.add("active");
      } else {
        card.classList.remove("active");
      }
    });

    // 2. Highlight SVG island
    netIslands.forEach(function (isl) {
      const islReg = isl.getAttribute("data-region");
      if (regionKey === "all" || islReg === regionKey) {
        isl.classList.add("active-region");
      } else {
        isl.classList.remove("active-region");
      }
    });

    // 3. Highlight radar nodes
    netNodes.forEach(function (node) {
      const nodeReg = node.getAttribute("data-region");
      if (regionKey === "all" || nodeReg === regionKey) {
        node.classList.add("active");
      } else {
        node.classList.remove("active");
      }
    });

    // 4. Highlight directory pill buttons
    const pills = document.querySelectorAll(".dir-pill-btn");
    pills.forEach(function (pill) {
      const pReg = pill.getAttribute("data-region") || "all";
      if (pReg === regionKey) {
        pill.classList.add("active");
      } else {
        pill.classList.remove("active");
      }
    });

    // 5. Update Directory badge text
    const info = regionInfo[regionKey] || regionInfo.all;
    if (dirRegionName) dirRegionName.textContent = info.name;
    if (dirCountNum) dirCountNum.textContent = info.count;

    // 6. Update vertical stats
    updateVerticalStats(regionKey);

    // 7. Dynamically update Explore Directory button href with active region
    const btnExp = document.getElementById("btnExploreDirectory");
    if (btnExp) {
      let baseUrl = btnExp.getAttribute("data-base-url");
      if (!baseUrl) {
        baseUrl = btnExp.getAttribute("href") ? btnExp.getAttribute("href").split("?")[0] : "";
        btnExp.setAttribute("data-base-url", baseUrl);
      }
      if (baseUrl) {
        if (regionKey && regionKey !== "all") {
          btnExp.setAttribute("href", baseUrl + "?region=" + encodeURIComponent(regionKey));
        } else {
          btnExp.setAttribute("href", baseUrl);
        }
      }
    }

    // 8. Filter directory cards & table
    filterDirectory();
  }


  // Attach search input listener
  const liveSearchInput = document.getElementById("dirLiveSearchInput");
  if (liveSearchInput) {
    liveSearchInput.addEventListener("input", function () {
      filterDirectory();
    });
    liveSearchInput.addEventListener("keyup", function (e) {
      if (e.key === "Escape") {
        liveSearchInput.value = "";
        filterDirectory();
      }
    });
  }

  // Attach search clear button listener
  const searchClearBtn = document.getElementById("dirSearchClearBtn");
  if (searchClearBtn) {
    searchClearBtn.addEventListener("click", function () {
      if (liveSearchInput) {
        liveSearchInput.value = "";
        liveSearchInput.focus();
      }
      filterDirectory();
    });
  }

  // Attach dropdown select listeners
  const statusSelect = document.getElementById("dirStatusSelect");
  if (statusSelect) {
    statusSelect.addEventListener("change", function () {
      filterDirectory();
    });
  }

  const typeSelect = document.getElementById("dirTypeSelect");
  if (typeSelect) {
    typeSelect.addEventListener("change", function () {
      filterDirectory();
    });
  }

  // Attach interactive region pills listeners
  const regionPills = document.querySelectorAll(".dir-pill-btn");
  regionPills.forEach(function (pill) {
    pill.addEventListener("click", function () {
      const reg = pill.getAttribute("data-region") || "all";
      activateRegion(reg);
    });
  });

  // Attach reset filters buttons (top toolbar & empty state)
  function resetAllDirectoryFilters() {
    if (liveSearchInput) liveSearchInput.value = "";
    if (statusSelect) statusSelect.value = "all";
    if (typeSelect) typeSelect.value = "all";
    activateRegion("all");
  }

  const resetFiltersBtn = document.getElementById("dirResetFiltersBtn");
  if (resetFiltersBtn) {
    resetFiltersBtn.addEventListener("click", resetAllDirectoryFilters);
  }

  const emptyResetBtn = document.getElementById("dirEmptyResetBtn");
  if (emptyResetBtn) {
    emptyResetBtn.addEventListener("click", resetAllDirectoryFilters);
  }

  // ==========================================================================
  // DIRECTORY VIEW SWITCHER (Cards Grid vs Table View)
  // ==========================================================================
  window.switchDirectoryView = function (view) {
    const btnCards = document.getElementById("btnViewCards");
    const btnTable = document.getElementById("btnViewTable");
    const cardsWrap = document.getElementById("campusCardsContainer");
    const tableWrap = document.getElementById("campusDirectoryTableWrap");

    if (view === "table") {
      if (btnTable) btnTable.classList.add("active");
      if (btnCards) btnCards.classList.remove("active");
      if (cardsWrap) cardsWrap.style.display = "none";
      if (tableWrap) {
        tableWrap.style.display = "block";
        tableWrap.style.visibility = "visible";
        tableWrap.style.opacity = "1";
      }
    } else {
      if (btnCards) btnCards.classList.add("active");
      if (btnTable) btnTable.classList.remove("active");
      if (cardsWrap) {
        cardsWrap.style.display = "grid";
        cardsWrap.style.visibility = "visible";
        cardsWrap.style.opacity = "1";
      }
      if (tableWrap) tableWrap.style.display = "none";
    }
    filterDirectory();
  };

  const btnViewCards = document.getElementById("btnViewCards");
  const btnViewTable = document.getElementById("btnViewTable");
  if (btnViewCards) {
    btnViewCards.addEventListener("click", function (e) {
      e.preventDefault();
      window.switchDirectoryView("cards");
    });
  }
  if (btnViewTable) {
    btnViewTable.addEventListener("click", function (e) {
      e.preventDefault();
      window.switchDirectoryView("table");
    });
  }

  // Expose directory controls to window for inline onclick fallback
  window.filterDirectory = filterDirectory;
  window.activateRegion = activateRegion;
  window.resetDirectoryFilters = resetAllDirectoryFilters;

  // ==========================================================================
  // CLICK DELEGATION: TABLE ROWS, CARDS & ACTION BUTTONS OPEN MODAL
  // ==========================================================================
  // 1. Table rows click handler
  const csirtTable = document.getElementById("csirtDirectoryTable");
  if (csirtTable) {
    csirtTable.addEventListener("click", function (e) {
      const actionBtn = e.target.closest(".btn-open-campus-modal");
      const row = e.target.closest("tr.clickable-csirt-row");
      if (actionBtn || row) {
        const campusId = (actionBtn && actionBtn.getAttribute("data-campus-id")) || (row && row.getAttribute("data-campus-id"));
        if (campusId) {
          e.preventDefault();
          window.openCampusModal(campusId);
        }
      }
    });
  }

  // 2. Campus cards click handler
  const campusCardsGrid = document.getElementById("campusCardsContainer");
  if (campusCardsGrid) {
    campusCardsGrid.addEventListener("click", function (e) {
      const actionBtn = e.target.closest(".btn-open-campus-modal");
      const card = e.target.closest(".clickable-campus-card");
      if (actionBtn || card) {
        const campusId = (actionBtn && actionBtn.getAttribute("data-campus-id")) || (card && card.getAttribute("data-campus-id"));
        if (campusId) {
          e.preventDefault();
          window.openCampusModal(campusId);
        }
      }
    });
  }

  // Right-column cards click and hover
  regionCards.forEach(function (card) {
    const rKey = card.getAttribute("data-region") || "all";

    card.addEventListener("mouseenter", function () {
      updateVerticalStats(rKey);
      netIslands.forEach(function (isl) {
        const islReg = isl.getAttribute("data-region");
        if (rKey !== "all" && islReg === rKey) {
          isl.classList.add("hover-highlight");
        }
      });
    });

    card.addEventListener("mouseleave", function () {
      netIslands.forEach(function (isl) {
        isl.classList.remove("hover-highlight");
      });
      updateVerticalStats(currentSelectedRegion || "all");
    });

    card.addEventListener("click", function () {
      activateRegion(rKey);
    });
  });

  // SVG Island mouse events & click (Hover triggers tooltip & changes Gambar 1 stats)
  netIslands.forEach(function (island) {
    const rKey = island.getAttribute("data-region") || "jawa";
    const info = regionInfo[rKey] || regionInfo.jawa;

    island.addEventListener("mouseenter", function (e) {
      if (netTooltip) {
        if (ttTitle) ttTitle.textContent = info.name;
        if (ttDesc) ttDesc.textContent = info.count + " • " + info.lead;
        netTooltip.style.display = "block";
        netTooltip.style.opacity = "1";
        positionTooltip(e, island);
      }

      // Update vertical metrics on hover
      updateVerticalStats(rKey);

      // Subtly highlight corresponding selector card
      regionCards.forEach(function (card) {
        const cardReg = card.getAttribute("data-region") || "all";
        if (cardReg === rKey) {
          card.classList.add("hover-synced");
        } else {
          card.classList.remove("hover-synced");
        }
      });
    });

    island.addEventListener("mousemove", function (e) {
      positionTooltip(e, island);
    });

    island.addEventListener("mouseleave", function () {
      if (netTooltip) {
        netTooltip.style.display = "none";
      }
      regionCards.forEach(function (card) {
        card.classList.remove("hover-synced");
      });
      // Revert to active selected region stats
      updateVerticalStats(currentSelectedRegion || "all");
    });

    island.addEventListener("click", function () {
      activateRegion(rKey);
    });
  });

  // SVG Nodes mouse events & click
  netNodes.forEach(function (node) {
    const nodeName = node.getAttribute("data-name") || "Kampus CSIRT";
    const nodeCity = node.getAttribute("data-city") || "";
    const nodeReg = node.getAttribute("data-region") || "jawa";

    node.addEventListener("mouseenter", function (e) {
      if (netTooltip) {
        if (ttTitle) ttTitle.textContent = nodeName;
        if (ttDesc) ttDesc.textContent = "Wilayah: " + nodeCity + " • Klik untuk filter direktori";
        netTooltip.style.display = "block";
        netTooltip.style.opacity = "1";
        positionTooltip(e, node);
      }
      updateVerticalStats(nodeReg);
    });

    node.addEventListener("mouseleave", function () {
      if (netTooltip) {
        netTooltip.style.display = "none";
      }
      updateVerticalStats(currentSelectedRegion || "all");
    });

    node.addEventListener("click", function (e) {
      e.stopPropagation();
      activateRegion(nodeReg);
      const campusId = node.getAttribute("data-campus-id") || (node.id ? node.id.replace("node-", "") : "");
      if (campusId && typeof window.openCampusModal === "function") {
        window.openCampusModal(campusId);
      }
    });
  });

  // "VIEW INTERACTIVE MAP / DIREKTORI" button handler
  if (btnExplore) {
    btnExplore.addEventListener("click", function (e) {
      const target = document.getElementById("campusDirectoryGrid");
      if (target) {
        e.preventDefault();
        target.scrollIntoView({ behavior: "smooth", block: "start" });
      }
      // If campusDirectoryGrid is not on this page, let normal link navigation proceed
    });
  }

});



