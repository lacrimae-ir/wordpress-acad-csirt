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
    } else if (activeId === "about" || activeId === "leadership") {
      targetNav = "about";
    } else if (activeId === "services" || activeId === "capabilities" || activeId === "workflow" || activeId === "network") {
      targetNav = "services";
    } else if (activeId === "blog" || activeId === "news" || activeId === "acadBlogDirectSection" || activeId === "advisories" || activeId === "activities") {
      targetNav = "news";
    }

    islandLinks.forEach(function (item) {
      const href = item.getAttribute("href") || "";
      if (href.startsWith("#")) {
        const id = item.getAttribute("data-target") || href.replace("#", "");
        if (id === targetNav || (targetNav === "news" && (id === "news" || id === "blog"))) {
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
        if (id === targetNav || (targetNav === "news" && (id === "news" || id === "blog"))) {
          item.classList.add("active");
        } else {
          item.classList.remove("active");
        }
      }
    });
  }

  // Section ScrollSpy
  const sectionsToWatch = ["hero", "about", "workflow", "services", "network", "activities", "leadership", "blog"];
  const sectionElements = [];

  sectionsToWatch.forEach(function (id) {
    const el = document.getElementById(id);
    if (el) sectionElements.push(el);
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
    gsap.from(".hero-org-title, .hero-org-lead, .hero-actions-group, .hero-activity-showcase-card", {
      y: 15,
      duration: 0.6,
      stagger: 0.08,
      ease: "power2.out",
      clearProps: "all"
    });
  }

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
});


