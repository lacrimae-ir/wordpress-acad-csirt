/**
 * ACAD CSIRT - History Page Interactive GSAP Motion & Dynamic Island Engine
 * High-Performance, Lenis-Compatible, Zero-Bug Animation System
 */
document.addEventListener("DOMContentLoaded", function () {
  const hasGsap = typeof gsap !== "undefined";

  // ==========================================================================
  // 1. Dynamic Island Navbar Controller (ScrollSpy, Compact State, Smooth Clicks)
  // ==========================================================================
  const dynamicIsland = document.getElementById("dynamicIsland");
  const islandLinks = document.querySelectorAll(".island-link");
  const drawerLinks = document.querySelectorAll(".island-drawer-link");
  const dropdownToggle = document.getElementById("islandNavDropdownBtn");
  const dropdown = document.querySelector(".island-dropdown");
  const mobileToggle = document.getElementById("islandMobileToggle");
  const mobileDrawer = document.getElementById("islandMobileDrawer");

  // Dynamic Island Immediate Solid Visibility
  if (dynamicIsland) {
    dynamicIsland.style.opacity = "1";
    dynamicIsland.style.visibility = "visible";
  }

  // Compact state on scroll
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

  // Dropdown toggle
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

  // Mobile drawer toggle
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

  // Smooth Scroll & Immediate Active Feedback for Dynamic Island Links
  function handleLinkClick(e, link) {
    const href = link.getAttribute("href") || "";

    // Internal hash anchor navigation if present
    if (href.startsWith("#") && href.length > 1) {
      const targetId = link.getAttribute("data-target") || href.replace("#", "");
      const targetEl = document.getElementById(targetId);

      if (targetEl) {
        e.preventDefault();

        // Close mobile drawer if open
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

        // Smooth scroll with offset for floating Dynamic Island
        const headerOffset = 85;
        const elementPosition = targetEl.getBoundingClientRect().top;
        const offsetPosition = elementPosition + window.pageYOffset - headerOffset;

        window.scrollTo({
          top: offsetPosition,
          behavior: "smooth"
        });
      }
    } else if (link.classList.contains("active") && (href.includes("/history/") || href === "#")) {
      // Smooth scroll to top when clicking current active page link
      e.preventDefault();
      window.scrollTo({
        top: 0,
        behavior: "smooth"
      });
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

  // ==========================================================================
  // 2. Hero Entrance & Stat Counters Animation
  // ==========================================================================
  // ==========================================================================
  // 2. Hero Metric Counters Animation
  // ==========================================================================
  startCounters();

  // Metric Counter Numbers
  function startCounters() {
    const counters = document.querySelectorAll(".counter-target");
    counters.forEach(function (counter) {
      const target = parseFloat(counter.getAttribute("data-target")) || 0;
      if (hasGsap) {
        gsap.to(counter, {
          innerText: target,
          duration: 1.8,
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

  // ==========================================================================
  // 3. Central Timeline Fill Line (Scroll Progress Tracking)
  // ==========================================================================
  const timelineContainer = document.querySelector(".acad-timeline-container");
  const timelineFill = document.querySelector(".acad-timeline-fill");

  function updateTimelineProgress() {
    if (!timelineContainer || !timelineFill) return;
    const rect = timelineContainer.getBoundingClientRect();
    const windowHeight = window.innerHeight;
    const totalHeight = rect.height;

    const startOffset = windowHeight * 0.75;
    const currentProgress = (startOffset - rect.top) / totalHeight;
    const clampedProgress = Math.min(Math.max(currentProgress, 0), 1);

    timelineFill.style.height = (clampedProgress * 100) + "%";
  }

  window.addEventListener("scroll", updateTimelineProgress, { passive: true });
  updateTimelineProgress();

  // ==========================================================================
  // 4. Bulletproof Intersection Observer for Cards & Sections
  // ==========================================================================
  if ("IntersectionObserver" in window) {
    const revealObserver = new IntersectionObserver(
      function (entries, observer) {
        entries.forEach(function (entry) {
          if (entry.isIntersecting) {
            const el = entry.target;
            if (hasGsap) {
              const content = el.querySelector(".acad-timeline-content") || el;
              const node = el.querySelector(".acad-timeline-node");

              gsap.fromTo(content,
                { y: 25, opacity: 0 },
                { y: 0, opacity: 1, duration: 0.65, ease: "power2.out" }
              );

              if (node) {
                gsap.fromTo(node,
                  { scale: 0.4, opacity: 0 },
                  { scale: 1, opacity: 1, duration: 0.45, ease: "back.out(2)" }
                );
              }
            } else {
              el.style.opacity = "1";
              el.style.transform = "none";
            }
            observer.unobserve(el);
          }
        });
      },
      { rootMargin: "0px 0px -60px 0px", threshold: 0.1 }
    );

    document.querySelectorAll(".acad-timeline-item").forEach(function (item) {
      revealObserver.observe(item);
    });

    document.querySelectorAll(".acad-analysis-card").forEach(function (card) {
      revealObserver.observe(card);
    });

    const tableCard = document.querySelector(".acad-table-card");
    if (tableCard) {
      revealObserver.observe(tableCard);
    }
  } else {
    document.querySelectorAll(".acad-timeline-item, .acad-analysis-card, .acad-table-card").forEach(function (el) {
      el.style.opacity = "1";
      el.style.transform = "none";
    });
  }

  // ==========================================================================
  // 5. Interactive Filterable Table (All, PTN, PTS, Consortium) + Search
  // ==========================================================================
  const filterBtns = document.querySelectorAll(".acad-filter-btn");
  const searchInput = document.getElementById("acadTableSearch");
  const tableRows = document.querySelectorAll(".acad-custom-table tbody tr");

  function filterTable() {
    const activeBtn = document.querySelector(".acad-filter-btn.active");
    const activeFilter = activeBtn ? activeBtn.getAttribute("data-filter") : "all";
    const searchQuery = (searchInput ? searchInput.value : "").toLowerCase().trim();

    tableRows.forEach(function (row) {
      const type = row.getAttribute("data-type") || "";
      const text = row.innerText.toLowerCase();

      const matchesFilter = activeFilter === "all" || type === activeFilter;
      const matchesSearch = searchQuery === "" || text.includes(searchQuery);

      if (matchesFilter && matchesSearch) {
        row.style.display = "";
        row.style.opacity = "1";
      } else {
        row.style.display = "none";
        row.style.opacity = "0";
      }
    });
  }

  filterBtns.forEach(function (btn) {
    btn.addEventListener("click", function () {
      filterBtns.forEach(function (b) { b.classList.remove("active"); });
      btn.classList.add("active");
      filterTable();
    });
  });

  if (searchInput) {
    searchInput.addEventListener("input", filterTable);
  }

  // ==========================================================================
  // 6. Interactive Theme Mode Toggle Controller (Dark & Light Mode Engine)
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
});

