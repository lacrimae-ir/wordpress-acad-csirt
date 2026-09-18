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

  if (mobileToggle && mobileDrawer) {
    mobileToggle.addEventListener("click", function (e) {
      e.stopPropagation();
      mobileDrawer.classList.toggle("open");
      const icon = mobileToggle.querySelector("i");
      if (icon) {
        if (mobileDrawer.classList.contains("open")) {
          icon.classList.remove("fa-bars");
          icon.classList.add("fa-xmark");
        } else {
          icon.classList.remove("fa-xmark");
          icon.classList.add("fa-bars");
        }
      }
    });

    document.addEventListener("click", function (e) {
      if (mobileDrawer && !mobileDrawer.contains(e.target) && e.target !== mobileToggle) {
        mobileDrawer.classList.remove("open");
        const icon = mobileToggle.querySelector("i");
        if (icon) {
          icon.classList.remove("fa-xmark");
          icon.classList.add("fa-bars");
        }
      }
    });
  }

  function handleLinkClick(e, link) {
    const href = link.getAttribute("href") || "";
    if (href.startsWith("#")) {
      const targetId = link.getAttribute("data-target") || href.replace("#", "");
      let targetEl = document.getElementById(targetId);
      if (targetId === "blog" || targetId === "news") {
        targetEl = document.getElementById("acadBlogDirectSection") || targetEl;
      }

      if (targetEl) {
        e.preventDefault();
        setActiveLink(targetId);

        if (mobileDrawer) {
          mobileDrawer.classList.remove("open");
          if (mobileToggle) {
            const icon = mobileToggle.querySelector("i");
            if (icon) {
              icon.classList.remove("fa-xmark");
              icon.classList.add("fa-bars");
            }
          }
        }

        const headerOffset = 85;
        const elementPosition = targetEl.getBoundingClientRect().top;
        const offsetPosition = elementPosition + window.pageYOffset - headerOffset;

        window.scrollTo({
          top: offsetPosition,
          behavior: "smooth"
        });
      }
    }
  }

  islandLinks.forEach(function (link) {
    link.addEventListener("click", function (e) {
      handleLinkClick(e, link);
    });
  });

  drawerLinks.forEach(function (link) {
    link.addEventListener("click", function (e) {
      handleLinkClick(e, link);
    });
  });

  function setActiveLink(activeId) {
    let targetNav = activeId;
    if (activeId === "hero") {
      targetNav = "hero";
    } else if (activeId === "about") {
      targetNav = "about";
    } else if (activeId === "community" || activeId === "network") {
      targetNav = "community";
    } else if (activeId === "capability" || activeId === "services") {
      targetNav = "capability";
    } else if (activeId === "incident" || activeId === "workflow") {
      targetNav = "incident";
    } else if (activeId === "research") {
      targetNav = "research";
    } else if (activeId === "activities") {
      targetNav = "activities";
    } else if (activeId === "knowledge" || activeId === "blog" || activeId === "news" || activeId === "acadBlogDirectSection") {
      targetNav = "knowledge";
    } else if (activeId === "leadership") {
      targetNav = "about";
    }

    islandLinks.forEach(function (item) {
      const href = item.getAttribute("href") || "";
      if (href.startsWith("#")) {
        const id = item.getAttribute("data-target") || href.replace("#", "");
        if (id === targetNav || (targetNav === "knowledge" && (id === "knowledge" || id === "news" || id === "blog"))) {
          item.classList.add("active");
        } else {
          item.classList.remove("active");
        }
      }
    });

    drawerLinks.forEach(function (item) {
      const href = item.getAttribute("href") || "";
      if (href.startsWith("#")) {
        const id = item.getAttribute("data-target") || href.replace("#", "");
        if (id === targetNav || (targetNav === "knowledge" && (id === "knowledge" || id === "news" || id === "blog"))) {
          item.classList.add("active");
        } else {
          item.classList.remove("active");
        }
      }
    });
  }

  // Section ScrollSpy for 7 IA Pillars
  const sectionsToWatch = ["hero", "about", "community", "capability", "incident", "research", "activities", "knowledge", "workflow", "services", "network", "leadership", "blog"];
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
          duration: 1.5,
          ease: "power2.out",
          snap: { innerText: 1 },
          onUpdate: function () {
            counter.innerText = Math.floor(counter.innerText);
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
    gsap.from(".hero-org-title, .hero-org-lead, .hero-actions-group, .hero-cyber-map-wrapper", {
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
    { id: "badgeIR", hub: "ir", isModal: true, targetId: "incident-service" }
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

    el.addEventListener("click", function (e) {
      e.preventDefault();
      if (b.isModal && typeof window.__openIncidentModal === "function") {
        window.__openIncidentModal();
      } else {
        const target = document.getElementById(b.targetId);
        if (target) target.scrollIntoView({ behavior: "smooth" });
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
          card.style.display = "";
          if (hasGsap) {
            gsap.fromTo(card, { opacity: 0, scale: 0.96 }, { opacity: 1, scale: 1, duration: 0.35 });
          } else {
            card.style.opacity = "1";
          }
        } else {
          card.style.display = "none";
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
      storiesData = JSON.parse(dataEl.textContent);
    }
  } catch (e) {
    console.error("Failed to parse stories data:", e);
  }

  function resolveAssetUrl(url) {
    if (!url) return "";
    if (url.startsWith("http://") || url.startsWith("https://") || url.startsWith("//")) {
      return url;
    }
    const isSubdir = window.location.pathname.toLowerCase().startsWith("/inotek");
    const basePath = isSubdir ? "/inotek" : "";
    if (url.startsWith("/")) {
      return basePath + url;
    }
    return url;
  }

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
    return mins + " mnt baca";
  }

  function openFullscreenReader(storyId) {
    const story = storiesData[storyId];
    if (!story || !fullscreenReader) return;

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

    if (imgEl && mediaWrap) {
      if (story.image) {
        imgEl.src = resolveAssetUrl(story.image);
        imgEl.alt = story.title;
        mediaWrap.style.display = "block";
        imgEl.onerror = function () {
          mediaWrap.style.display = "none";
        };
      } else {
        mediaWrap.style.display = "none";
      }
    }

    if (bodyEl) {
      bodyEl.innerHTML = story.content;
      // Clean up unreplaced placeholders from raw scraped posts
      const contentImgs = bodyEl.querySelectorAll("img");
      contentImgs.forEach(function (cImg) {
        const rawSrc = cImg.getAttribute("src") || "";
        if (!rawSrc || rawSrc.indexOf("URL_GAMBAR") !== -1 || rawSrc.trim() === "") {
          cImg.remove();
        } else {
          cImg.src = resolveAssetUrl(rawSrc);
          cImg.addEventListener("error", function () {
            this.remove();
          });
        }
      });
    }

    if (origLink) {
      origLink.href = story.link || "https://acad-csirt.org/";
    }

    // Reset scroll and progress bar
    if (readerScrollContainer) readerScrollContainer.scrollTop = 0;
    if (readerProgressFill) readerProgressFill.style.width = "0%";

    // Display Fullscreen Reader & Lock Body Scroll
    fullscreenReader.classList.add("open");
    fullscreenReader.setAttribute("aria-hidden", "false");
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
    if (!fullscreenReader) return;
    fullscreenReader.classList.remove("open");
    fullscreenReader.setAttribute("aria-hidden", "true");
    document.body.style.overflow = "";

    // Resume Lenis smooth scroll
    if (window.lenis && typeof window.lenis.start === "function") {
      try { window.lenis.start(); } catch(err) {}
    }

    // Support browser native back arrow (←)
    if (popHistory !== false && window.location.hash.indexOf("#story-") === 0) {
      try { window.history.back(); } catch(err) {}
    }
  }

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

  // Attach click listener to every element with data-story-id (Cards & Activities)
  document.querySelectorAll("[data-story-id]").forEach(function (el) {
    el.addEventListener("click", function (e) {
      if (e.target.closest("a") && !e.target.closest(".blog-read-btn")) return;
      const id = this.getAttribute("data-story-id");
      if (id) openFullscreenReader(id);
    });

    el.addEventListener("keydown", function (e) {
      if (e.key === "Enter" || e.key === " ") {
        e.preventDefault();
        const id = this.getAttribute("data-story-id");
        if (id) openFullscreenReader(id);
      }
    });
  });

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

  // ==========================================================================
  // Interactive Modals Engine: Incident Report & Join Community Pathway
  // ==========================================================================
  const incidentModal = document.getElementById("acadIncidentModal");
  const joinModal = document.getElementById("acadJoinModal");

  window.__openIncidentModal = function () {
    if (incidentModal) {
      incidentModal.classList.add("open");
      document.body.style.overflow = "hidden";
    }
  };

  window.__closeIncidentModal = function () {
    if (incidentModal) {
      incidentModal.classList.remove("open");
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
      count: "40+ Kampus",
      univNum: "40+",
      univLabel: "Perguruan Tinggi Anggota",
      chaptersNum: "20+",
      chaptersLabel: "CSIRT Berstatus STR BSSN",
      regionsNum: "38",
      regionsLabel: "Provinsi Terjangkau",
      missionNum: "4",
      missionLabel: "Layanan: IR • SOC • Riset • Edu",
      lead: "Jejaring Kolaborasi Siber Kampus Nasional",
      status: "Jejaring Nasional Aktif"
    },
    sumatera: {
      name: "Sumatera",
      count: "8+ Kampus",
      univNum: "8+",
      univLabel: "Perguruan Tinggi Anggota",
      chaptersNum: "3+",
      chaptersLabel: "CSIRT Berstatus STR BSSN",
      regionsNum: "10",
      regionsLabel: "Provinsi di Sumatera",
      missionNum: "3",
      missionLabel: "Layanan: IR • SOC • Riset",
      lead: "Universitas Andalas (UNAND), USU, UNILA, UNSRI",
      status: "STR BSSN No. 129/2023"
    },
    jawa: {
      name: "Jawa",
      count: "24+ Kampus",
      univNum: "24+",
      univLabel: "Perguruan Tinggi Anggota",
      chaptersNum: "15+",
      chaptersLabel: "CSIRT Berstatus STR BSSN",
      regionsNum: "6",
      regionsLabel: "Provinsi di Jawa & DIY",
      missionNum: "4",
      missionLabel: "Layanan: IR • SOC • Riset • Edu",
      lead: "UGM, UK Maranatha, UMY, UI, ITS, ITB, Atma Jaya",
      status: "STR BSSN Terbit & Aktif"
    },
    kalimantan: {
      name: "Kalimantan",
      count: "5+ Kampus",
      univNum: "5+",
      univLabel: "Perguruan Tinggi Anggota",
      chaptersNum: "2+",
      chaptersLabel: "CSIRT Berstatus STR BSSN",
      regionsNum: "5",
      regionsLabel: "Provinsi di Kalimantan",
      missionNum: "2",
      missionLabel: "Layanan: IR • Riset & Sensor",
      lead: "Institut Teknologi Kalimantan (ITK), UNTAN, ULM",
      status: "Hub CSIRT IKN & Kaltim"
    },
    sulawesi: {
      name: "Sulawesi",
      count: "4+ Kampus",
      univNum: "4+",
      univLabel: "Perguruan Tinggi Anggota",
      chaptersNum: "2+",
      chaptersLabel: "CSIRT Berstatus STR BSSN",
      regionsNum: "6",
      regionsLabel: "Provinsi di Sulawesi",
      missionNum: "3",
      missionLabel: "Layanan: IR • SOC • Riset",
      lead: "Universitas Hasanuddin (UNHAS), UNSRAT, UHO",
      status: "Sentra Indonesia Timur"
    },
    "bali-nusra": {
      name: "Bali & Nusa Tenggara",
      count: "4+ Kampus",
      univNum: "4+",
      univLabel: "Perguruan Tinggi Anggota",
      chaptersNum: "1+",
      chaptersLabel: "CSIRT Berstatus STR BSSN",
      regionsNum: "3",
      regionsLabel: "Provinsi Bali & Nusra",
      missionNum: "3",
      missionLabel: "Layanan: IR • SOC • Edukasi",
      lead: "Universitas Udayana (UNUD), Universitas Mataram (Unram)",
      status: "Pusat Koordinasi Wilayah NTB-Bali"
    },
    nasional: {
      name: "Maluku & Papua",
      count: "3+ Kampus",
      univNum: "3+",
      univLabel: "Perguruan Tinggi Anggota",
      chaptersNum: "1+",
      chaptersLabel: "CSIRT Berstatus STR BSSN",
      regionsNum: "4",
      regionsLabel: "Provinsi Maluku & Papua",
      missionNum: "4",
      missionLabel: "Layanan: IR • SOC • Riset • Adv",
      lead: "UNPATTI (Ambon), UNCEN (Jayapura), UNIPA",
      status: "Koordinasi Triage 24/7"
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
    const elMission = document.getElementById("vStatMissionNum");
    const elMissionLabel = document.getElementById("vStatMissionLabel");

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

    if (elMission && info.missionNum) elMission.textContent = info.missionNum;
    if (elMissionLabel && info.missionLabel) elMissionLabel.textContent = info.missionLabel;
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
    ugm: {
      univName: "Universitas Gadjah Mada (UGM)",
      csirtName: "UGM-CSIRT",
      type: "PTN",
      regionBadge: "D.I. Yogyakarta",
      statusText: "Aktif (STR BSSN)",
      statusClass: "status-active",
      leadDept: "Direktorat Teknologi Informasi (DTI) UGM",
      strNumber: "044/CSIRT.01.01/BSSN/09/2021",
      date: "23 September 2021",
      rfcCompliance: "RFC 2350 Terdaftar & Terverifikasi BSSN",
      province: "D.I. Yogyakarta (Jawa & DIY)",
      email: "csirt@ugm.ac.id",
      web: "https://csirt.ugm.ac.id",
      fullDesc: "UGM-CSIRT merupakan Computer Security Incident Response Team resmi di lingkungan Universitas Gadjah Mada yang bertugas melakukan pencegahan, mitigasi, deteksi, tanggap insiden darurat, serta investigasi forensik digital terhadap ancaman keamanan siber pada seluruh aset informasi dan sistem layanan akademik UGM.",
      scope: "Seluruh sivitas akademika UGM, infrastruktur jaringan terpadu backbone, sistem Simaster, cloud datacenter, dan portal riset.",
      services: [
        "Penanganan & Respons Insiden Siber (24/7)",
        "Peringatan Keamanan & Security Advisory",
        "Vulnerability Assessment & Pen-Testing",
        "Forensik Digital & Analisis Log",
        "Simulasi Phishing & Edukasi Kesadaran Keamanan"
      ]
    },
    maranatha: {
      univName: "Universitas Kristen Maranatha",
      csirtName: "Maranatha-CSIRT",
      type: "PTS",
      regionBadge: "Jawa Barat",
      statusText: "Aktif (STR BSSN)",
      statusClass: "status-active",
      leadDept: "Direktorat Sistem & Sumber Daya Informasi (DSSDI)",
      strNumber: "078/CSIRT.01.01/BSSN/11/2022",
      date: "10 November 2022",
      rfcCompliance: "RFC 2350 Terdaftar & Terpublikasi",
      province: "Jawa Barat (Jawa & DIY)",
      email: "csirt@maranatha.edu",
      web: "https://csirt.maranatha.edu",
      fullDesc: "Maranatha-CSIRT merupakan salah satu pelopor CSIRT Perguruan Tinggi Swasta di Jawa Barat yang meraih Surat Tanda Registrasi resmi BSSN. Bertindak sebagai garda pertahanan digital sivitas akademika UK Maranatha serta mitra aktif pertukaran ancaman siber ACAD-CSIRT.",
      scope: "Seluruh domain maranatha.edu, sistem informasi akademik Morning, datacenter kampus Bandung, dan jaringan nirkabel sivitas.",
      services: [
        "Incident Triage & Containment Serangan Siber",
        "Web Application Vulnerability Assessment",
        "Security Advisory & Patch Management Alert",
        "Audit Tata Kelola Keamanan Informasi",
        "Cybersecurity Awareness Civitas Akademika"
      ]
    },
    unand: {
      univName: "Universitas Andalas (UNAND)",
      csirtName: "UNAND-CSIRT",
      type: "PTN",
      regionBadge: "Sumatera Barat",
      statusText: "Aktif (STR BSSN)",
      statusClass: "status-active",
      monogram: "UA",
      leadDept: "Lembaga Pengembangan TIK (LPTIK) UNAND",
      strNumber: "062/CSIRT.01.01/BSSN/05/2022",
      date: "18 Mei 2022",
      rfcCompliance: "RFC 2350 Terdaftar BSSN",
      province: "Sumatera Barat (Sumatera)",
      email: "csirt@unand.ac.id",
      web: "https://csirt.unand.ac.id",
      fullDesc: "UNAND-CSIRT mengoordinasikan penanganan kerentanan dan insiden siber pada seluruh fakultas, lembaga riset, dan unit kerja Universitas Andalas. Menjadi simpul koordinasi pertahanan siber strategis untuk perguruan tinggi di wilayah Sumatera Barat.",
      scope: "Jaringan Intranet & Backbone Kampus Limau Manis, portal akademik, repositori riset, dan kluster server institusi.",
      services: [
        "Mitigasi Serangan DDoS & Web Defacement",
        "Incident Handling & Rekomendasi Pemulihan",
        "Monitoring Lalu Lintas Jaringan & IDS/IPS",
        "Security Bulletin & Peringatan Dini Kerentanan",
        "Workshop Kesiapsiagaan Insiden Siber"
      ]
    },
    umy: {
      univName: "Universitas Muhammadiyah Yogyakarta (UMY)",
      csirtName: "UMY-CSIRT",
      type: "PTS",
      regionBadge: "D.I. Yogyakarta",
      statusText: "Aktif (STR BSSN)",
      statusClass: "status-active",
      leadDept: "Lembaga Sistem Informasi (LSI) UMY",
      strNumber: "091/CSIRT.01.01/BSSN/03/2023",
      date: "21 Maret 2023",
      rfcCompliance: "RFC 2350 Terdaftar & Terverifikasi",
      province: "D.I. Yogyakarta (Jawa & DIY)",
      email: "csirt@umy.ac.id",
      web: "https://csirt.umy.ac.id",
      fullDesc: "UMY-CSIRT dibentuk guna menjamin kedaulatan data dan ketahanan siber ekosistem kampus UMY. Menyediakan layanan monitoring terpadu, penanganan insiden darurat, dan edukasi pencegahan kebocoran data terakreditasi BSSN.",
      scope: "Platform pembelajaran MyKlass, sistem informasi akademik, datacenter terpusat LSI, dan jaringan wireless kampus terpadu.",
      services: [
        "Response & Recovery Insiden Serangan Siber",
        "Monitoring Keamanan Server & Datacenter",
        "Scanning Kerentanan Sistem Informasi Berkala",
        "Sosialisasi Perlindungan Data Pribadi (PDP)",
        "Security Awareness Program Mahasiswa & Dosen"
      ]
    },
    unram: {
      univName: "Universitas Mataram (UNRAM)",
      csirtName: "UNRAM-CSIRT",
      type: "PTN",
      regionBadge: "Nusa Tenggara Barat",
      statusText: "Aktif (STR BSSN)",
      statusClass: "status-active",
      leadDept: "UPT Teknologi Informasi dan Komunikasi (TIK)",
      strNumber: "095/CSIRT.01.01/BSSN/08/2023",
      date: "15 Agustus 2023",
      rfcCompliance: "RFC 2350 Terdaftar BSSN",
      province: "Nusa Tenggara Barat (Bali-Nusra)",
      email: "csirt@unram.ac.id",
      web: "https://csirt.unram.ac.id",
      fullDesc: "UNRAM-CSIRT mengampu pengamanan digital di zona kepulauan Nusa Tenggara Barat, aktif berkolaborasi dengan BSSN dan ACAD-CSIRT guna memperkuat postur keamanan siber perguruan tinggi negeri maupun swasta se-NTB.",
      scope: "Sistem Informasi Akademik SIAKAD, Jaringan Kampus Majapahit, portal PMB, dan gerbang riset digital NTB.",
      services: [
        "Koordinasi Tanggap Insiden Wilayah NTB",
        "Penanggulangan Web Phishing & Malware",
        "Audit & Asesmen Kerentanan Aplikasi Kampus",
        "Bimbingan Teknis Keamanan TIK Perguruan Tinggi",
        "Sharing Intelijen Ancaman Siber (Threat Intel)"
      ]
    },
    itk: {
      univName: "Institut Teknologi Kalimantan (ITK)",
      csirtName: "ITK-CSIRT",
      type: "PTN",
      regionBadge: "Kalimantan Timur",
      statusText: "Tahap Pembentukan",
      statusClass: "status-forming",
      monogram: "ITK",
      leadDept: "Pusat Teknologi Informasi dan Komunikasi (PUSTIK) ITK",
      strNumber: "Dalam Proses Asesmen STR BSSN",
      date: "Target Penyelesaian 2025",
      rfcCompliance: "Draf Dokumen RFC 2350 dalam Asesmen",
      province: "Kalimantan Timur (Kalimantan)",
      email: "csirt@itk.ac.id",
      web: "https://itk.ac.id",
      fullDesc: "ITK-CSIRT beroperasi di kawasan strategis penyangga Ibu Kota Nusantara (IKN). Berada dalam pendampingan intensif ACAD-CSIRT dan BSSN untuk standarisasi SOP tanggap insiden, pembentukan SOC kampus, dan sertifikasi personel analis.",
      scope: "Infrastruktur digital kampus ITK Balikpapan, kluster komputasi riset, laboratorium rekayasa, dan sistem penjaminan mutu.",
      services: [
        "Rintisan Penanganan Insiden Keamanan Informasi",
        "Penyuluhan Keamanan Data & Etika Siber",
        "Scanning Kerentanan Server Kampus",
        "Penyusunan Kebijakan Keamanan Siber Institusi",
        "Kolaborasi Riset Keamanan Siber Kawasan IKN"
      ]
    },
    atmajaya: {
      univName: "Universitas Atma Jaya Yogyakarta (UAJY)",
      csirtName: "UAJY-CSIRT",
      type: "PTS",
      regionBadge: "D.I. Yogyakarta",
      statusText: "Aktif (STR BSSN)",
      statusClass: "status-active",
      leadDept: "Kantor Sistem Informasi (KSI) UAJY",
      strNumber: "102/CSIRT.01.01/BSSN/12/2023",
      date: "20 Desember 2023",
      rfcCompliance: "RFC 2350 Terdaftar & Terverifikasi BSSN",
      province: "D.I. Yogyakarta (Jawa & DIY)",
      email: "csirt@uajy.ac.id",
      web: "https://csirt.uajy.ac.id",
      fullDesc: "UAJY-CSIRT berkomitmen mewujudkan ruang siber kampus yang tangguh, aman, dan berintegritas. Terdaftar resmi di BSSN dan menyediakan kapabilitas deteksi serta penanggulangan insiden siber secara berkesinambungan bagi sivitas akademika.",
      scope: "Jaringan multi-kampus Babarsari & Mrican, sistem perkuliahan Situs, datacenter KSI, dan email civitas akademika.",
      services: [
        "Security Incident Coordination & Mitigation",
        "Network Hardening & Vulnerability Scanning",
        "Analisis Forensik Serangan Digital Kampus",
        "Pelatihan Cyber Hygiene Dosen & Karyawan",
        "Advisory Penanganan Kebocoran Kredensial"
      ]
    },
    unhas: {
      univName: "Universitas Hasanuddin (UNHAS)",
      csirtName: "UNHAS-CSIRT",
      type: "PTN",
      regionBadge: "Sulawesi Selatan",
      statusText: "Tahap Pembentukan",
      statusClass: "status-forming",
      monogram: "UH",
      leadDept: "Direktorat Transformasi Digital & SI (DTI)",
      strNumber: "Dalam Proses Asesmen STR BSSN",
      date: "Target Penyelesaian 2025",
      rfcCompliance: "Draf Dokumen RFC 2350 dalam Asesmen",
      province: "Sulawesi Selatan (Sulawesi)",
      email: "csirt@unhas.ac.id",
      web: "https://unhas.ac.id",
      fullDesc: "UNHAS-CSIRT bertindak sebagai pusat rujukan ketahanan siber perguruan tinggi untuk kawasan Indonesia Timur. Aktif mengembangkan kapabilitas SOC internal, protokol tanggap darurat, dan pembinaan talent keamanan informasi bersama ACAD-CSIRT.",
      scope: "Jaringan terintegrasi Kampus Tamalanrea & Gowa, portal Neosia, repositori riset Wallacea, dan server institusi.",
      services: [
        "Monitoring Anomali Lalu Lintas Jaringan",
        "Penanganan Insiden Gangguan Siber Kampus",
        "Sosialisasi Kesadaran Keamanan Informasi Sivitas",
        "Kemitraan ACAD-CSIRT Zona Indonesia Timur",
        "Simulasi Tabletop Exercise Penanggulangan Insiden"
      ]
    },
    acadcsirt: {
      univName: "Academic CSIRT Indonesia",
      csirtName: "ACAD-CSIRT Sektoral",
      type: "Nasional",
      regionBadge: "Nasional",
      statusText: "CSIRT Sektoral Nasional (BSSN)",
      statusClass: "status-active",
      leadDept: "Sekretariat ACAD-CSIRT Indonesia & Konsorsium PT",
      strNumber: "SK-BSSN/SEK-PEND/2021",
      date: "05 Oktober 2021",
      rfcCompliance: "RFC 2350 Sektoral Nasional BSSN",
      province: "Seluruh Indonesia (Nasional)",
      email: "info@acad-csirt.or.id",
      web: "https://acad-csirt.or.id",
      fullDesc: "ACAD-CSIRT (Academic Computer Security Incident Response Team) adalah CSIRT sektoral pendidikan tinggi di Indonesia yang diakui resmi oleh Badan Siber dan Sandi Negara (BSSN). Mengoordinasikan pertukaran intelijen ancaman siber, eskalasi insiden lintas kampus, dan pendampingan registrasi STR bagi ribuan perguruan tinggi di tanah air.",
      scope: "38 Provinsi, 4.000+ perguruan tinggi negeri & swasta se-Indonesia, serta protokol komunikasi darurat TTIS nasional.",
      services: [
        "National Threat Intelligence & IoC Exchange",
        "Cross-Campus Incident Escalation 24/7",
        "Pendampingan Registrasi STR BSSN Kampus",
        "Cyber Drill & National Tabletop Exercise",
        "Akademi & Pelatihan Analis CSIRT Bersertifikat"
      ]
    }
  };

  // ==========================================================================
  // CAMPUS CSIRT DETAIL MODAL HANDLER
  // ==========================================================================
  window.openCampusModal = function (campusId) {
    if (!campusId) return;
    const data = campusDataRegistry[campusId];
    if (!data) return;

    const modal = document.getElementById("acadCampusModal");
    if (!modal) return;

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
      elTypeBadge.innerHTML = '<i class="fa-solid fa-building-columns"></i> ' + data.type;
    }
    if (elStatusBadge) {
      const isAct = data.statusClass === "status-active";
      elStatusBadge.className = "cm-badge-status " + (isAct ? "status-active" : "status-forming");
      elStatusBadge.innerHTML = (isAct ? '<i class="fa-solid fa-circle-check"></i> ' : '<i class="fa-solid fa-hourglass-half"></i> ') + data.statusText;
    }
    if (elRegionBadge) {
      elRegionBadge.innerHTML = '<i class="fa-solid fa-location-dot"></i> ' + data.regionBadge;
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

    if (elLeadDept) elLeadDept.textContent = data.leadDept;
    if (elStrNumber) elStrNumber.textContent = data.strNumber;
    if (elDate) elDate.textContent = data.date;
    if (elRfcCompliance) elRfcCompliance.textContent = data.rfcCompliance;
    if (elProvince) elProvince.textContent = data.province;

    // 5. Contacts
    const elEmailLink = document.getElementById("cmEmailLink");
    const elWebLink = document.getElementById("cmWebLink");
    const elVisitBtn = document.getElementById("cmVisitBtn");

    if (elEmailLink) {
      elEmailLink.href = "mailto:" + data.email;
      elEmailLink.textContent = data.email;
    }
    if (elWebLink) {
      elWebLink.href = data.web;
      elWebLink.innerHTML = data.web.replace(/^https?:\/\//, "") + ' <i class="fa-solid fa-arrow-up-right-from-square"></i>';
    }
    if (elVisitBtn) {
      elVisitBtn.href = data.web;
    }

    // 6. Descriptions & Scope
    const elFullDesc = document.getElementById("cmFullDesc");
    const elScope = document.getElementById("cmScope");

    if (elFullDesc) elFullDesc.textContent = data.fullDesc;
    if (elScope) elScope.textContent = data.scope;

    // 7. Services Chips
    const elServicesGrid = document.getElementById("cmServicesGrid");
    if (elServicesGrid) {
      elServicesGrid.innerHTML = "";
      (data.services || []).forEach(function (svc) {
        const tag = document.createElement("span");
        tag.className = "cm-service-tag";
        tag.innerHTML = '<i class="fa-solid fa-shield-check"></i> ' + svc;
        elServicesGrid.appendChild(tag);
      });
    }

    // 8. Open modal with animation
    modal.classList.add("open");
    modal.classList.add("active");
    modal.style.display = "flex";
    document.body.classList.add("modal-open");
    document.body.style.overflow = "hidden";
  };

  window.__closeCampusModal = function () {
    const modal = document.getElementById("acadCampusModal");
    if (!modal) return;
    modal.classList.remove("open");
    modal.classList.remove("active");
    modal.style.display = "none";
    document.body.classList.remove("modal-open");
    document.body.style.overflow = "";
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
        card.style.display = "";
        card.style.opacity = "1";
        matchCards++;
      } else {
        card.style.display = "none";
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
        row.style.display = "";
        matchRows++;
      } else {
        row.style.display = "none";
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
      if (cardsWrap) cardsWrap.style.display = "none";
      if (tableWrap) tableWrap.style.display = "none";
    } else {
      if (emptyState) emptyState.style.display = "none";
      if (isTableView) {
        if (cardsWrap) cardsWrap.style.display = "none";
        if (tableWrap) tableWrap.style.display = "block";
      } else {
        if (cardsWrap) cardsWrap.style.display = "";
        if (tableWrap) tableWrap.style.display = "none";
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

  // ==========================================================================
  // Animated Sequential Leaping Arcs & Spot Ripples (Garis Lompat Satu Persatu)
  // ==========================================================================
  const pathsContainer = document.getElementById("jumpingActivePaths");

  if (pathsContainer) {
    const svgNS = "http://www.w3.org/2000/svg";

    // Subtle flash on node spot when reached
    function flashNodeSpot(nodeId) {
      const nodeEl = document.getElementById(nodeId);
      if (!nodeEl) return;
      nodeEl.classList.add("node-active-ping");
      setTimeout(function () {
        nodeEl.classList.remove("node-active-ping");
      }, 250);
    }

    // Execute a single line leap from hop.from to hop.to (Pure leaping line)
    function executeSingleHop(hop, onComplete) {
      const path = document.createElementNS(svgNS, "path");
      path.setAttribute("d", hop.d);
      path.setAttribute("fill", "none");
      path.setAttribute("stroke", hop.color || "#EB5E28");
      path.setAttribute("stroke-width", "2.8");
      path.setAttribute("stroke-linecap", "round");
      if (hop.glow) path.setAttribute("filter", hop.glow);
      path.classList.add("dynamic-jumping-beam");
      pathsContainer.appendChild(path);

      const totalLen = path.getTotalLength();
      path.style.strokeDasharray = totalLen + " " + totalLen;
      path.style.strokeDashoffset = totalLen;

      flashNodeSpot(hop.from);

      // Duration tailored to path distance for natural leaping arc timing
      const duration = Math.max(380, Math.min(650, totalLen * 1.35));
      const startTime = performance.now();

      function step(now) {
        const elapsed = now - startTime;
        const progress = Math.min(1, elapsed / duration);

        // Smooth cubic ease: starts gracefully, leaps swiftly over the arc, lands softly
        const ease = progress < 0.5 ? 4 * progress * progress * progress : 1 - Math.pow(-2 * progress + 2, 3) / 2;

        path.style.strokeDashoffset = totalLen * (1 - ease);

        if (progress < 1) {
          requestAnimationFrame(step);
        } else {
          // Line has completely leaped and arrived at destination spot!
          path.style.strokeDashoffset = "0";
          flashNodeSpot(hop.to);

          // Launch next hop immediately from this spot
          onComplete();

          // Smoothly dissolve the completed jump line after a brief hold
          setTimeout(function () {
            path.style.opacity = "0";
            setTimeout(function () {
              if (path.parentNode) path.parentNode.removeChild(path);
            }, 360);
          }, 160);
        }
      }

      requestAnimationFrame(step);
    }

    // Play hops strictly one by one ("satu persatu")
    function runHopSequence(chain, index, onFinished) {
      if (index >= chain.length) {
        if (onFinished) onFinished();
        return;
      }
      executeSingleHop(chain[index], function () {
        runHopSequence(chain, index + 1, onFinished);
      });
    }

    // Curated hop chains connecting university CSIRTs across Indonesia
    const hopChains = [
      // 1. Trans-Nusantara Core Spine (Jakarta -> Java -> Kalimantan -> Sulawesi -> Maluku -> Papua)
      [
        { from: "node-jakarta", to: "node-bandung", d: "M 315.0 323.5 Q 329.7 303.5 344.4 345.4", color: "#EB5E28", glow: "url(#jumpBeamGlow)" },
        { from: "node-bandung", to: "node-semarang", d: "M 344.4 345.4 Q 376.2 325.4 408.0 351.1", color: "#EB5E28", glow: "url(#jumpBeamGlow)" },
        { from: "node-semarang", to: "node-yogyakarta", d: "M 408.0 351.1 Q 408.9 331.1 409.7 372.0", color: "#EB5E28", glow: "url(#jumpBeamGlow)" },
        { from: "node-yogyakarta", to: "node-surabaya", d: "M 409.7 372.0 Q 449.6 341.9 489.5 361.9", color: "#EB5E28", glow: "url(#jumpBeamGlow)" },
        { from: "node-surabaya", to: "node-balikpapan", d: "M 489.5 361.9 Q 531.1 84.1 572.8 128.7", color: "#EB5E28", glow: "url(#jumpBeamGlow)" },
        { from: "node-balikpapan", to: "node-makassar", d: "M 572.8 128.7 Q 561.6 188.9 550.4 249.2", color: "#EB5E28", glow: "url(#jumpBeamGlow)" },
        { from: "node-makassar", to: "node-kendari", d: "M 550.4 249.2 Q 606.2 228.5 662.0 275.8", color: "#EB5E28", glow: "url(#jumpBeamGlow)" },
        { from: "node-kendari", to: "node-ambon", d: "M 662.0 275.8 Q 752.1 131.1 842.3 168.8", color: "#EB5E28", glow: "url(#jumpBeamGlow)" },
        { from: "node-ambon", to: "node-manokwari", d: "M 842.3 168.8 Q 918.8 139.5 995.3 223.9", color: "#EB5E28", glow: "url(#jumpBeamGlow)" },
        { from: "node-manokwari", to: "node-jayapura", d: "M 995.3 223.9 Q 1063.7 196.7 1132.0 288.4", color: "#EB5E28", glow: "url(#jumpBeamGlow)" }
      ],
      // 2. Sumatra Network Spine (Jakarta -> Lampung -> Palembang -> Padang -> Pekanbaru -> Medan -> Aceh)
      [
        { from: "node-jakarta", to: "node-lampung", d: "M 315.0 323.5 Q 292.1 277.3 269.1 297.3", color: "#06B6D4", glow: "url(#jumpBeamGlowCyan)" },
        { from: "node-lampung", to: "node-palembang", d: "M 269.1 297.3 Q 258.9 222.9 248.6 242.9", color: "#06B6D4", glow: "url(#jumpBeamGlowCyan)" },
        { from: "node-palembang", to: "node-padang", d: "M 248.6 242.9 Q 198.9 226.0 149.3 209.2", color: "#06B6D4", glow: "url(#jumpBeamGlowCyan)" },
        { from: "node-padang", to: "node-pekanbaru", d: "M 149.3 209.2 Q 178.5 132.7 207.7 152.7", color: "#06B6D4", glow: "url(#jumpBeamGlowCyan)" },
        { from: "node-pekanbaru", to: "node-medan", d: "M 207.7 152.7 Q 161.9 146.0 116.2 139.3", color: "#06B6D4", glow: "url(#jumpBeamGlowCyan)" },
        { from: "node-medan", to: "node-aceh", d: "M 116.2 139.3 Q 89.1 53.6 62.0 73.6", color: "#06B6D4", glow: "url(#jumpBeamGlowCyan)" }
      ],
      // 3. Bali & Nusa Tenggara Corridor (Surabaya -> Denpasar -> Mataram -> Kupang)
      [
        { from: "node-surabaya", to: "node-denpasar", d: "M 489.5 361.9 Q 511.4 341.9 533.4 383.2", color: "#F59E0B", glow: "url(#jumpBeamGlow)" },
        { from: "node-denpasar", to: "node-mataram", d: "M 533.4 383.2 Q 564.5 363.2 595.5 386.6", color: "#F59E0B", glow: "url(#jumpBeamGlow)" },
        { from: "node-mataram", to: "node-kupang", d: "M 595.5 386.6 Q 656.5 364.5 717.6 397.7", color: "#F59E0B", glow: "url(#jumpBeamGlow)" }
      ],
      // 4. Northern Kalimantan-Sulawesi Arc (Pontianak -> Balikpapan -> Palu -> Manado -> Ternate)
      [
        { from: "node-jakarta", to: "node-pontianak", d: "M 315.0 323.5 Q 370.7 160.9 426.4 191.9", color: "#0D9488", glow: "url(#jumpBeamGlowCyan)" },
        { from: "node-pontianak", to: "node-balikpapan", d: "M 426.4 191.9 Q 499.6 100.0 572.8 128.7", color: "#0D9488", glow: "url(#jumpBeamGlowCyan)" },
        { from: "node-balikpapan", to: "node-palu", d: "M 572.8 128.7 Q 604.9 107.1 637.0 230.3", color: "#0D9488", glow: "url(#jumpBeamGlowCyan)" },
        { from: "node-palu", to: "node-manado", d: "M 637.0 230.3 Q 667.1 177.9 697.3 197.9", color: "#0D9488", glow: "url(#jumpBeamGlowCyan)" },
        { from: "node-manado", to: "node-ternate", d: "M 697.3 197.9 Q 739.2 95.0 781.2 116.1", color: "#0D9488", glow: "url(#jumpBeamGlowCyan)" }
      ]
    ];

    let isRunning = true;

    function startLoopStream(chainIndex, initialDelay) {
      setTimeout(function () {
        if (!isRunning) return;
        runHopSequence(hopChains[chainIndex], 0, function () {
          if (isRunning) {
            startLoopStream(chainIndex, 800);
          }
        });
      }, initialDelay);
    }

    // Launch the 4 regional leaping streams with harmonious staggered offsets
    startLoopStream(0, 400);   // Trans-Nusantara Core (Orange)
    startLoopStream(1, 1400);  // Sumatra Arc (Cyan)
    startLoopStream(2, 2400);  // Bali & Nusa Tenggara (Amber)
    startLoopStream(3, 3600);  // Northern Arc (Teal)
  }
});


