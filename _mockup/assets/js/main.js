/* ============================================================
   Karang Taruna Tunas Muda — main.js
   Semua interaktivitas bersama antar halaman:
   1. Dark mode toggle (localStorage)
   2. Navbar sticky + menu mobile
   3. Scroll reveal animation
   4. Counter statistik
   5. Filter galeri
   6. Validasi form kontak
   ============================================================ */

(function () {
  "use strict";

  var prefersReducedMotion = window.matchMedia("(prefers-reduced-motion: reduce)").matches;

  /* ---------- 1. Dark mode ---------- */
  var THEME_KEY = "kt-theme";
  var themeToggle = document.getElementById("theme-toggle");

  if (themeToggle) {
    themeToggle.addEventListener("click", function () {
      var isDark = document.documentElement.classList.toggle("dark");
      try {
        localStorage.setItem(THEME_KEY, isDark ? "dark" : "light");
      } catch (e) {
        /* abaikan bila storage diblokir */
      }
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
  }

  if (menuToggle) {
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

    if (prefersReducedMotion || !("IntersectionObserver" in window)) {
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

  /* ---------- 5. Filter galeri ---------- */
  var filterBtns = document.querySelectorAll("[data-filter]");
  var galleryItems = document.querySelectorAll("[data-category]");

  if (filterBtns.length && galleryItems.length) {
    filterBtns.forEach(function (btn) {
      btn.addEventListener("click", function () {
        var filter = btn.getAttribute("data-filter");

        filterBtns.forEach(function (b) {
          b.classList.toggle("is-active", b === btn);
          b.setAttribute("aria-pressed", String(b === btn));
        });

        galleryItems.forEach(function (item) {
          var show = filter === "all" || item.getAttribute("data-category") === filter;
          if (show) {
            item.classList.remove("hidden");
            requestAnimationFrame(function () {
              requestAnimationFrame(function () {
                item.classList.remove("opacity-0", "scale-95");
              });
            });
          } else {
            item.classList.add("opacity-0", "scale-95");
            setTimeout(function () {
              if (item.classList.contains("opacity-0")) item.classList.add("hidden");
            }, 300);
          }
        });

        var countEl = document.getElementById("gallery-count");
        if (countEl) {
          var shown = Array.prototype.filter.call(galleryItems, function (item) {
            return filter === "all" || item.getAttribute("data-category") === filter;
          }).length;
          countEl.textContent = String(shown);
        }
      });
    });
  }

  /* ---------- 6. Validasi form kontak ---------- */
  var form = document.getElementById("contact-form");
  if (form) {
    var successPanel = document.getElementById("form-success");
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
      e.preventDefault();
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
        var firstInvalid = form.querySelector(".border-red-500");
        if (firstInvalid) firstInvalid.focus();
        return;
      }

      /* Mockup: tidak ada backend — tampilkan panel sukses */
      form.hidden = true;
      if (successPanel) {
        successPanel.hidden = false;
        successPanel.scrollIntoView({ behavior: prefersReducedMotion ? "auto" : "smooth", block: "center" });
      }
    });

    /* Hapus error saat pengguna mengetik ulang */
    form.querySelectorAll("input, textarea").forEach(function (field) {
      field.addEventListener("input", function () {
        setError(field, false);
      });
    });
  }

  /* ---------- Tahun otomatis di footer ---------- */
  var yearEl = document.getElementById("year");
  if (yearEl) yearEl.textContent = String(new Date().getFullYear());
})();
