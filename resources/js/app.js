(function () {
  "use strict";

  var prefersReducedMotion = window.matchMedia("(prefers-reduced-motion: reduce)").matches;

  /* ---------- 0. Loading screen & progress navigasi ---------- */
  var preloader = document.getElementById("preloader");
  if (preloader) {
    var preloaderShownAt = Date.now();
    var PRELOADER_MIN_MS = 600; // pasti sempat terlihat walau halaman termuat kilat

    var hidePreloader = function () {
      if (!preloader.parentNode) return;
      var wait = Math.max(0, PRELOADER_MIN_MS - (Date.now() - preloaderShownAt));
      setTimeout(function () {
        if (!preloader.parentNode) return;
        preloader.classList.add("is-done");
        setTimeout(function () {
          if (preloader.parentNode) preloader.remove();
        }, 600);
      }, wait);
    };

    if (document.readyState === "complete") {
      hidePreloader();
    } else {
      window.addEventListener("load", hidePreloader);
      setTimeout(hidePreloader, 3000); /* gagal aman bila load lambat */
    }
  }

  var navProgress = document.getElementById("nav-progress");
  if (navProgress) {
    document.addEventListener("click", function (e) {
      var link = e.target.closest("a[href]");
      if (!link || link.target === "_blank" || link.hasAttribute("download")) return;

      var href = link.getAttribute("href") || "";
      if (href.charAt(0) === "#" || href.indexOf("mailto:") === 0 || href.indexOf("tel:") === 0 || href.indexOf("javascript:") === 0) return;
      try {
        if (new URL(href, window.location.href).origin !== window.location.origin) return;
      } catch (err) {
        return;
      }

      navProgress.classList.add("is-active");
    });

    window.addEventListener("pageshow", function () {
      navProgress.classList.remove("is-active");
    });
  }

  /* ---------- 1. Dark mode ---------- */
  var THEME_KEY = "kt-theme";
  var themeToggle = document.getElementById("theme-toggle");

  if (themeToggle) {
    themeToggle.addEventListener("click", function () {
      var isDark = document.documentElement.classList.toggle("dark");
      try {
        localStorage.setItem(THEME_KEY, isDark ? "dark" : "light");
      } catch (e) {}
    });
  }

  /* ---------- 2. Navbar & menu mobile ---------- */
  var header = document.getElementById("site-header");
  var onScroll = function () {
    if (!header) return;
    header.classList.toggle("scrolled", window.scrollY > 8);
  };
  window.addEventListener("scroll", onScroll, { passive: true });
  onScroll();

  var menuToggle = document.getElementById("menu-toggle");
  var mobileMenu = document.getElementById("mobile-menu");
  var iconOpen = document.getElementById("icon-menu-open");
  var iconClose = document.getElementById("icon-menu-close");

  function setMenu(open) {
    if (!mobileMenu) return;
    mobileMenu.classList.toggle("open", open);
    if (iconOpen && iconClose) {
      iconOpen.classList.toggle("hidden", open);
      iconClose.classList.toggle("hidden", !open);
    }
    if (menuToggle) menuToggle.setAttribute("aria-expanded", String(open));
    // Kunci gulir halaman saat menu mobile terbuka
    document.body.style.overflow = open ? "hidden" : "";
  }

  if (menuToggle && mobileMenu) {
    menuToggle.addEventListener("click", function () {
      setMenu(!mobileMenu.classList.contains("open"));
    });
    mobileMenu.querySelectorAll("a").forEach(function (link) {
      link.addEventListener("click", function () {
        setMenu(false);
      });
    });
    window.addEventListener("resize", function () {
      if (window.innerWidth >= 768) setMenu(false);
    });
  }

  /* ---------- 3. Scroll reveal ---------- */
  var revealEls = document.querySelectorAll(".reveal");
  if (revealEls.length) {
    revealEls.forEach(function (el) {
      var delay = el.getAttribute("data-delay");
      if (delay) el.style.setProperty("--rd", delay + "ms");
    });

    // Saat reload / back-forward, konten langsung tampil tanpa animasi ulang
    // agar refresh tidak terkesan "halaman belum terrender".
    var navEntry =
      performance.getEntriesByType && performance.getEntriesByType("navigation")[0];
    var isRepeatVisit =
      navEntry && (navEntry.type === "reload" || navEntry.type === "back_forward");

    if (prefersReducedMotion || !("IntersectionObserver" in window) || isRepeatVisit) {
      revealEls.forEach(function (el) {
        el.classList.add("is-visible");
      });
    } else {
      var revealObserver = new IntersectionObserver(
        function (entries) {
          entries.forEach(function (entry) {
            if (entry.isIntersecting) {
              entry.target.classList.add("is-visible");
              revealObserver.unobserve(entry.target);
            }
          });
        },
        { threshold: 0.12, rootMargin: "0px 0px -40px 0px" }
      );
      revealEls.forEach(function (el) {
        revealObserver.observe(el);
      });
    }
  }

  /* ---------- 4. Counter statistik ---------- */
  function animateCounter(el) {
    var target = parseInt(el.getAttribute("data-target"), 10) || 0;
    if (prefersReducedMotion) {
      el.textContent = String(target);
      return;
    }
    var duration = 1600;
    var start = performance.now();
    function step(now) {
      var progress = Math.min((now - start) / duration, 1);
      var eased = 1 - Math.pow(1 - progress, 3);
      el.textContent = String(Math.round(target * eased));
      if (progress < 1) requestAnimationFrame(step);
    }
    requestAnimationFrame(step);
  }

  var counters = document.querySelectorAll("[data-counter]");
  if (counters.length) {
    if ("IntersectionObserver" in window) {
      var counterObserver = new IntersectionObserver(
        function (entries) {
          entries.forEach(function (entry) {
            if (entry.isIntersecting) {
              animateCounter(entry.target);
              counterObserver.unobserve(entry.target);
            }
          });
        },
        { threshold: 0.5 }
      );
      counters.forEach(function (el) {
        counterObserver.observe(el);
      });
    } else {
      counters.forEach(animateCounter);
    }
  }

  /* ---------- 5. Filter kategori + pencarian instan (galeri & blog) ---------- */
  document.querySelectorAll("[data-filterable]").forEach(function (grid) {
    var btns = grid.querySelectorAll("[data-filter]");
    var items = grid.querySelectorAll("[data-search-item]");
    var input = grid.querySelector("[data-live-search]");
    var emptyEl = grid.querySelector("[data-empty-state]");
    var emptyQuery = grid.querySelector("[data-empty-query]");
    var countEl = grid.querySelector("[data-count]");
    var state = { cat: "all", q: "" };

    function apply() {
      var shown = 0;

      items.forEach(function (item) {
        var okCat = state.cat === "all" || item.getAttribute("data-category") === state.cat;
        var hay = (item.getAttribute("data-search-text") || "").toLowerCase();
        var show = okCat && (!state.q || hay.indexOf(state.q) !== -1);

        if (show) {
          item.classList.remove("hidden");
          requestAnimationFrame(function () {
            requestAnimationFrame(function () {
              item.classList.remove("opacity-0", "scale-95");
            });
          });
          shown++;
        } else {
          item.classList.add("opacity-0", "scale-95");
          setTimeout(function () {
            if (item.classList.contains("opacity-0")) item.classList.add("hidden");
          }, 300);
        }
      });

      if (countEl) countEl.textContent = String(shown);
      if (emptyEl) {
        emptyEl.classList.toggle("hidden", shown > 0);
        if (emptyQuery) emptyQuery.textContent = state.q;
      }
    }

    btns.forEach(function (btn) {
      btn.addEventListener("click", function () {
        state.cat = btn.getAttribute("data-filter");
        btns.forEach(function (b) {
          b.classList.toggle("is-active", b === btn);
          b.setAttribute("aria-pressed", String(b === btn));
        });
        apply();
      });
    });

    if (input) {
      input.addEventListener("input", function () {
        state.q = input.value.trim().toLowerCase();
        apply();
      });
    }

    var resetBtn = grid.querySelector("[data-reset-search]");
    if (resetBtn) {
      resetBtn.addEventListener("click", function () {
        state.q = "";
        if (input) {
          input.value = "";
          input.focus();
        }
        apply();
      });
    }
  });

  /* ---------- 5b. Skeleton gambar: sembunyikan saat gambar siap ---------- */
  document.querySelectorAll("img[data-reveal]").forEach(function (img) {
    var frame = img.closest(".media-frame");
    if (!frame) return;

    function done() {
      frame.classList.add("is-loaded");
    }

    if (img.complete && img.naturalWidth > 0) {
      done();
    } else {
      img.addEventListener("load", done, { once: true });
    }

    img.addEventListener("error", function () {
      frame.classList.add("is-error");
    }, { once: true });
  });

  /* ---------- 6. Validasi form kontak ---------- */
  var form = document.getElementById("contact-form");
  if (form) {
    var emailRe = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

    function setError(field, hasError) {
      var wrapper = field.closest("[data-field]");
      if (!wrapper) return;
      var msg = wrapper.querySelector("[data-error]");
      field.classList.toggle("border-red-500", hasError);
      field.classList.toggle("dark:border-red-500", hasError);
      if (msg) msg.classList.toggle("hidden", !hasError);
    }

    form.addEventListener("submit", function (e) {
      var valid = true;

      var name = form.elements["nama"];
      var email = form.elements["email"];
      var message = form.elements["pesan"];

      [
        [name, name.value.trim().length >= 3],
        [email, emailRe.test(email.value.trim())],
        [message, message.value.trim().length >= 10],
      ].forEach(function (pair) {
        setError(pair[0], !pair[1]);
        if (!pair[1]) valid = false;
      });

      if (!valid) {
        e.preventDefault();
        var firstInvalid = form.querySelector(".border-red-500");
        if (firstInvalid) firstInvalid.focus();
        return;
      }

      form.submit();
    });

    form.querySelectorAll("input, textarea").forEach(function (field) {
      field.addEventListener("input", function () {
        setError(field, false);
      });
    });
  }

  /* ---------- 7. Lightbox galeri ---------- */
  var lightbox = document.getElementById("lightbox");
  if (lightbox) {
    var lbImg = document.getElementById("lightbox-img");
    var lbTitle = document.getElementById("lightbox-title");
    var lbCategory = document.getElementById("lightbox-category");
    var triggers = Array.prototype.slice.call(document.querySelectorAll("[data-lightbox]"));
    var currentIndex = -1;
    var closeTimer = null;

    function activeTriggers() {
      return triggers.filter(function (t) {
        var figure = t.closest(".gallery-item");
        return !figure || !figure.classList.contains("hidden");
      });
    }

    function showLightbox(index) {
      var list = activeTriggers();
      if (!list.length) return;
      index = ((index % list.length) + list.length) % list.length;
      currentIndex = index;

      var trigger = list[index];
      lbImg.src = trigger.getAttribute("data-lightbox");
      lbImg.alt = trigger.getAttribute("data-title") || "";
      lbTitle.textContent = trigger.getAttribute("data-title") || "";
      lbCategory.textContent = trigger.getAttribute("data-category") || "";

      clearTimeout(closeTimer);
      lightbox.classList.remove("hidden");
      requestAnimationFrame(function () {
        requestAnimationFrame(function () {
          lightbox.classList.add("open");
        });
      });
      document.body.style.overflow = "hidden";
    }

    function closeLightbox() {
      currentIndex = -1;
      lightbox.classList.remove("open");
      document.body.style.overflow = "";
      closeTimer = setTimeout(function () {
        lightbox.classList.add("hidden");
        lbImg.src = "";
      }, 200);
    }

    triggers.forEach(function (trigger) {
      trigger.addEventListener("click", function () {
        showLightbox(activeTriggers().indexOf(trigger));
      });
    });

    document.getElementById("lightbox-close").addEventListener("click", closeLightbox);
    document.getElementById("lightbox-prev").addEventListener("click", function () {
      showLightbox(currentIndex - 1);
    });
    document.getElementById("lightbox-next").addEventListener("click", function () {
      showLightbox(currentIndex + 1);
    });
    lightbox.addEventListener("click", function (e) {
      if (e.target === lightbox) closeLightbox();
    });

    document.addEventListener("keydown", function (e) {
      if (lightbox.classList.contains("hidden")) return;
      if (e.key === "Escape") {
        e.preventDefault();
        closeLightbox();
      } else if (e.key === "ArrowLeft") {
        showLightbox(currentIndex - 1);
      } else if (e.key === "ArrowRight") {
        showLightbox(currentIndex + 1);
      }
    });
  }

  /* ---------- 8. Sidebar admin ---------- */
  var sidebar = document.getElementById("admin-sidebar");
  var sidebarOverlay = document.getElementById("sidebar-overlay");
  var sidebarToggle = document.getElementById("sidebar-toggle");

  function setSidebar(open) {
    if (!sidebar) return;
    sidebar.classList.toggle("translate-x-0", open);
    if (sidebarOverlay) sidebarOverlay.classList.toggle("hidden", !open);
  }

  if (sidebarToggle && sidebar) {
    sidebarToggle.addEventListener("click", function () {
      setSidebar(!sidebar.classList.contains("translate-x-0"));
    });
    if (sidebarOverlay) {
      sidebarOverlay.addEventListener("click", function () {
        setSidebar(false);
      });
    }
  }

  /* ---------- 9. TinyMCE (editor artikel, dimuat hanya bila perlu) ---------- */
  if (document.querySelector("textarea.richtext")) {
    import("./editor");
  }

  /* ---------- 10. Mega menu (desktop) ---------- */
  var megaItems = Array.prototype.slice.call(document.querySelectorAll("[data-mega-item]"));
  var megaCloseTimer = null;

  function isDesktop() {
    return window.innerWidth >= 768;
  }

  function setMegaBackdrop(open) {
    document.body.classList.toggle("has-mega-open", open && isDesktop());
  }

  function closeAllMega() {
    clearTimeout(megaCloseTimer);
    megaItems.forEach(function (item) {
      item.classList.remove("open");
      var btn = item.querySelector("[data-mega-toggle]");
      if (btn) btn.setAttribute("aria-expanded", "false");
    });
    setMegaBackdrop(false);
  }

  function openMega(item) {
    clearTimeout(megaCloseTimer);
    megaItems.forEach(function (other) {
      if (other !== item) {
        other.classList.remove("open");
        var otherBtn = other.querySelector("[data-mega-toggle]");
        if (otherBtn) otherBtn.setAttribute("aria-expanded", "false");
      }
    });
    item.classList.add("open");
    var btn = item.querySelector("[data-mega-toggle]");
    if (btn) btn.setAttribute("aria-expanded", "true");
    setMegaBackdrop(true);
  }

  if (megaItems.length) {
    megaItems.forEach(function (item) {
      var toggleBtn = item.querySelector("[data-mega-toggle]");

      if (toggleBtn) {
        toggleBtn.addEventListener("click", function (e) {
          e.stopPropagation();
          if (item.classList.contains("open")) {
            closeAllMega();
          } else {
            openMega(item);
          }
        });
      }

      item.addEventListener("mouseenter", function () {
        if (!isDesktop()) return;
        openMega(item);
      });
      item.addEventListener("mouseleave", function () {
        if (!isDesktop()) return;
        clearTimeout(megaCloseTimer);
        megaCloseTimer = setTimeout(closeAllMega, 160);
      });

      item.querySelectorAll(".mega-panel a").forEach(function (link) {
        link.addEventListener("click", closeAllMega);
      });
    });

    document.addEventListener("click", function (e) {
      if (!e.target.closest("[data-mega-item]")) closeAllMega();
    });
    document.addEventListener("keydown", function (e) {
      if (e.key === "Escape") closeAllMega();
    });
    window.addEventListener("resize", function () {
      if (!isDesktop()) closeAllMega();
    });
  }

  /* ---------- 11. Tombol kembali ke atas ---------- */
  var toTop = document.getElementById("to-top");
  if (toTop) {
    var toTopTick = false;
    var updateToTop = function () {
      toTopTick = false;
      toTop.classList.toggle("is-visible", window.scrollY > 480);
    };

    window.addEventListener(
      "scroll",
      function () {
        if (!toTopTick) {
          toTopTick = true;
          requestAnimationFrame(updateToTop);
        }
      },
      { passive: true }
    );
    updateToTop();

    toTop.addEventListener("click", function () {
      window.scrollTo({ top: 0, behavior: prefersReducedMotion ? "auto" : "smooth" });
    });
  }

  /* ---------- Copy link (share artikel) ---------- */
  document.querySelectorAll("[data-copy-link]").forEach(function (btn) {
    btn.addEventListener("click", function () {
      var url = btn.getAttribute("data-copy-link");
      var toast = btn.querySelector("[data-copy-toast]");
      var done = function () {
        if (!toast) return;
        var original = toast.textContent;
        toast.textContent = "Link disalin!";
        toast.style.opacity = "1";
        setTimeout(function () {
          toast.textContent = original;
          toast.style.opacity = "";
        }, 1500);
      };
      if (navigator.clipboard && navigator.clipboard.writeText) {
        navigator.clipboard.writeText(url).then(done).catch(function () {});
      } else {
        var ta = document.createElement("textarea");
        ta.value = url;
        document.body.appendChild(ta);
        ta.select();
        try { document.execCommand("copy"); done(); } catch (e) {}
        document.body.removeChild(ta);
      }
    });
  });

  /* ---------- Tahun otomatis di footer ---------- */
  var yearEl = document.getElementById("year");
  if (yearEl) yearEl.textContent = String(new Date().getFullYear());
})();
