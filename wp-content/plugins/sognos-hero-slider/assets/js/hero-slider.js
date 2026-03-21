/* ========================
   HERO SLIDER MODULE
======================== */

(function () {
  if (typeof window === "undefined" || typeof document === "undefined") {
    return;
  }

  /* ========================
     UTILITIES
  ======================== */

  function parseJson(value, fallback) {
    try {
      return JSON.parse(value);
    } catch (error) {
      return fallback;
    }
  }

  function clamp(value, min, max) {
    return Math.max(min, Math.min(max, value));
  }

  function hexToRgb(hex) {
    var normalized = String(hex || "")
      .replace("#", "")
      .trim();

    if (normalized.length === 3) {
      normalized = normalized
        .split("")
        .map(function (char) {
          return char + char;
        })
        .join("");
    }

    if (!/^[0-9a-fA-F]{6}$/.test(normalized)) {
      return { r: 255, g: 255, b: 255 };
    }

    var intValue = parseInt(normalized, 16);

    return {
      r: (intValue >> 16) & 255,
      g: (intValue >> 8) & 255,
      b: intValue & 255,
    };
  }

  function rgbToHex(rgb) {
    var toHex = function (channel) {
      var safe = clamp(Math.round(channel), 0, 255);
      return safe.toString(16).padStart(2, "0");
    };

    return "#" + toHex(rgb.r) + toHex(rgb.g) + toHex(rgb.b);
  }

  function mixHex(colorA, colorB, amount) {
    var rgbA = hexToRgb(colorA);
    var rgbB = hexToRgb(colorB);
    var ratio = clamp(amount, 0, 1);

    return rgbToHex({
      r: rgbA.r + (rgbB.r - rgbA.r) * ratio,
      g: rgbA.g + (rgbB.g - rgbA.g) * ratio,
      b: rgbA.b + (rgbB.b - rgbA.b) * ratio,
    });
  }

  function applyMediaState(root, breakpoint) {
    root.classList.toggle("is-stacked", window.innerWidth <= breakpoint);
  }

  function isElementorEditor() {
    return !!(
      window.elementorFrontend &&
      typeof window.elementorFrontend.isEditMode === "function" &&
      window.elementorFrontend.isEditMode()
    );
  }

  function buildWavePath(baseY, amplitude, phase, drift, curveBias) {
    var width = 1440;
    var segments = 6;
    var step = width / segments;
    var d = "M 0 " + (baseY + Math.sin(phase) * amplitude).toFixed(2);

    for (var i = 0; i < segments; i += 1) {
      var x0 = i * step;
      var x1 = x0 + step * 0.33;
      var x2 = x0 + step * 0.66;
      var x3 = x0 + step;

      var y1 =
        baseY +
        Math.sin(phase + i * 0.58 + drift) * amplitude * (1 + curveBias * 0.12);
      var y2 =
        baseY +
        Math.cos(phase + i * 0.67 + drift * 0.8) *
          amplitude *
          (0.88 + curveBias * 0.1);
      var y3 =
        baseY + Math.sin(phase + (i + 1) * 0.62 + drift * 1.1) * amplitude;

      d +=
        " C " +
        x1.toFixed(2) +
        " " +
        y1.toFixed(2) +
        " " +
        x2.toFixed(2) +
        " " +
        y2.toFixed(2) +
        " " +
        x3.toFixed(2) +
        " " +
        y3.toFixed(2);
    }

    return d;
  }

  function createWavePresets(index, total, speedMultiplier) {
    var baseY = 70 + index * (92 / Math.max(total - 1, 1));
    var amplitude = Math.max(5, 14 - index * 0.9);
    var drift = index * 0.28;
    var curveBias = 0.8 + index * 0.08;

    return {
      duration: (5.8 + index * 0.55) / Math.max(speedMultiplier, 0.1),
      strokeWidth: Math.max(1.1, 2.4 - index * 0.12),
      paths: [
        buildWavePath(baseY, amplitude, 0.15 + index * 0.18, drift, curveBias),
        buildWavePath(
          baseY + 2.4,
          amplitude * 1.06,
          0.84 + index * 0.16,
          drift + 0.18,
          curveBias + 0.08,
        ),
        buildWavePath(
          baseY - 1.8,
          amplitude * 0.93,
          1.56 + index * 0.14,
          drift - 0.12,
          curveBias - 0.05,
        ),
        buildWavePath(
          baseY + 1.2,
          amplitude * 1.02,
          2.18 + index * 0.12,
          drift + 0.24,
          curveBias + 0.04,
        ),
      ],
    };
  }

  /* ========================
     HERO SLIDER CLASS
  ======================== */

  function SognosHeroSlider(root) {
    this.root = root;
    this.config = parseJson(root.getAttribute("data-config") || "{}", {});
    this.track = root.querySelector(".sognos-hero-slider__track");
    this.slides = Array.prototype.slice.call(
      root.querySelectorAll(".sognos-hero__slide"),
    );
    this.wavesWrap = root.querySelector(".sognos-hero__waves");
    this.wavePaths = Array.prototype.slice.call(
      root.querySelectorAll(".sognos-hero__wave-path"),
    );
    this.dotsWraps = Array.prototype.slice.call(
      root.querySelectorAll(".sognos-hero__dots"),
    );
    this.prevButtons = Array.prototype.slice.call(
      root.querySelectorAll(".sognos-hero__arrow--prev"),
    );
    this.nextButtons = Array.prototype.slice.call(
      root.querySelectorAll(".sognos-hero__arrow--next"),
    );
    this.activeIndex = Math.max(
      0,
      this.slides.findIndex(function (slide) {
        return slide.classList.contains("is-active");
      }),
    );

    if (this.activeIndex < 0) {
      this.activeIndex = 0;
    }

    this.autoplayTimer = null;
    this.waveTimelines = [];
    this.transitionTimeline = null;
    this.boundResize = this.handleResize.bind(this);
    this.boundMouseEnter = this.handleMouseEnter.bind(this);
    this.boundMouseLeave = this.handleMouseLeave.bind(this);
    this.boundFocusIn = this.handleFocusIn.bind(this);
    this.boundFocusOut = this.handleFocusOut.bind(this);
    this.boundPrevClick = this.handlePrevClick.bind(this);
    this.boundNextClick = this.handleNextClick.bind(this);
    this.boundEditorInteraction = this.handleEditorInteraction.bind(this);
    this.isPaused = false;
    this.isTransitioning = false;
    this.isEditor = isElementorEditor();
    this.editorSyncObserver = null;
    this._editorSyncTimer = null;

    this.init();
  }

  /* ========================
     INSTANCE SETUP
  ======================== */

  SognosHeroSlider.prototype.init = function () {
    if (!window.gsap || !this.slides.length) {
      return;
    }

    this.normalizeLegacyMarkup();
    this.root.classList.add("is-enhanced");

    if (this.isEditor) {
      var editorStartIndex = this.getEditorActiveSlideIndex();
      if (editorStartIndex >= 0 && editorStartIndex < this.slides.length) {
        this.activeIndex = editorStartIndex;
      }
    }

    this.buildDots();
    this.bindEvents();
    this.prepareSlides();

    this.slides.forEach(
      function (slide) {
        if (!slide.style.getPropertyValue("--sognos-slide-bg-start")) {
          this.ensureSlideVars(slide);
        }
      }.bind(this),
    );

    this.applySlideTheme(this.slides[this.activeIndex], true);
    this.startWaveAnimation();
    this.handleResize();
    this.playSlideIn(this.slides[this.activeIndex], true);

    if (this.isEditor) {
      this.initEditorSync();
    }

    this.startAutoplay();
  };

  SognosHeroSlider.prototype.prepareSlides = function () {
    var self = this;

    this.slides.forEach(function (slide, index) {
      var isActive = index === self.activeIndex;
      slide.setAttribute("aria-hidden", isActive ? "false" : "true");
      slide.classList.toggle("is-active", isActive);
      slide.classList.remove("is-leaving");

      window.gsap.set(slide, {
        autoAlpha: isActive ? 1 : 0,
        zIndex: isActive ? 2 : 1,
        pointerEvents: isActive ? "auto" : "none",
      });

      Object.values(this.getAnimatedParts(slide)).forEach(function (part) {
        if (part) {
          window.gsap.set(part, { clearProps: "all" });
        }
      });

      self.ensureSlideVars(slide);
    }, this);
  };

  SognosHeroSlider.prototype.normalizeLegacyMarkup = function () {
    this.root.classList.remove("is-theme-light", "is-theme-dark");
    this.root.removeAttribute("data-theme");

    this.slides.forEach(function (slide) {
      slide.classList.remove("is-theme-light", "is-theme-dark");
      slide.removeAttribute("data-theme");
    });
  };

  SognosHeroSlider.prototype.ensureSlideVars = function (slide) {
    if (!slide) {
      return;
    }

    var bg1 = slide.style.getPropertyValue("--sognos-slide-bg-start").trim();
    var bg2 = slide.style.getPropertyValue("--sognos-slide-bg-end").trim();
    var buttonBg = slide.style
      .getPropertyValue("--sognos-slide-button-bg")
      .trim();
    var buttonText = slide.style
      .getPropertyValue("--sognos-slide-button-text")
      .trim();

    if (!bg1) {
      slide.style.setProperty(
        "--sognos-slide-bg-start",
        slide.getAttribute("data-bg-color-1") || "#f3f5f8",
      );
    }

    if (!bg2) {
      var bgType = slide.getAttribute("data-bg-type") || "gradient";
      var fallbackBg2 = slide.getAttribute("data-bg-color-2") || "#e7ebf2";
      slide.style.setProperty(
        "--sognos-slide-bg-end",
        bgType === "solid"
          ? slide.style.getPropertyValue("--sognos-slide-bg-start").trim()
          : fallbackBg2,
      );
    }

    if (!buttonBg) {
      slide.style.setProperty(
        "--sognos-slide-button-bg",
        slide.getAttribute("data-button-bg") || "#122348",
      );
    }

    if (!buttonText) {
      slide.style.setProperty(
        "--sognos-slide-button-text",
        slide.getAttribute("data-button-text") || "#ffffff",
      );
    }
  };

  SognosHeroSlider.prototype.forceGoTo = function (index) {
    var nextIndex = (index + this.slides.length) % this.slides.length;
    var currentSlide = this.slides[this.activeIndex];
    var nextSlide = this.slides[nextIndex];

    if (!nextSlide) {
      return;
    }

    if (this.transitionTimeline) {
      this.transitionTimeline.kill();
      this.transitionTimeline = null;
    }

    this.isTransitioning = false;

    this.slides.forEach(function (slide, slideIndex) {
      var isActive = slideIndex === nextIndex;
      slide.classList.toggle("is-active", isActive);
      slide.classList.remove("is-leaving");
      slide.setAttribute("aria-hidden", isActive ? "false" : "true");
      window.gsap.set(slide, {
        autoAlpha: isActive ? 1 : 0,
        zIndex: isActive ? 2 : 1,
        pointerEvents: isActive ? "auto" : "none",
      });
    });

    if (currentSlide && currentSlide !== nextSlide) {
      currentSlide.classList.remove("is-active", "is-leaving");
      currentSlide.setAttribute("aria-hidden", "true");
    }

    this.activeIndex = nextIndex;
    this.updateDots();
    this.ensureSlideVars(nextSlide);
    this.applySlideTheme(nextSlide, true);
    this.stopAutoplay();
  };

  SognosHeroSlider.prototype.getPanelDocument = function () {
    try {
      return window.parent !== window ? window.parent.document : document;
    } catch (e) {
      return document;
    }
  };

  SognosHeroSlider.prototype.getEditorActiveSlideIndex = function () {
    var panelDoc = this.getPanelDocument();
    var container = panelDoc.querySelector(".elementor-control-slides");

    if (!container) {
      return -1;
    }

    var rows = Array.prototype.slice.call(
      container.querySelectorAll(".elementor-repeater-row"),
    );

    if (!rows.length) {
      return -1;
    }

    for (var i = 0; i < rows.length; i++) {
      var row = rows[i];
      var toggle = row.querySelector(".elementor-repeater-row-controls-toggle");

      if (toggle) {
        if (
          toggle.getAttribute("aria-expanded") === "true" ||
          toggle.classList.contains("elementor-active")
        ) {
          return i;
        }
      }

      if (
        row.classList.contains("elementor-open") ||
        row.classList.contains("elementor-active")
      ) {
        return i;
      }
    }

    return -1;
  };

  SognosHeroSlider.prototype.handleEditorInteraction = function () {
    var self = this;

    if (this._editorSyncTimer) {
      window.clearTimeout(this._editorSyncTimer);
    }

    this._editorSyncTimer = window.setTimeout(function () {
      self._editorSyncTimer = null;
      var editorIndex = self.getEditorActiveSlideIndex();

      if (
        editorIndex >= 0 &&
        editorIndex < self.slides.length &&
        editorIndex !== self.activeIndex
      ) {
        self.forceGoTo(editorIndex);
      }
    }, 60);
  };

  SognosHeroSlider.prototype.initEditorSync = function () {
    if (!this.isEditor) {
      return;
    }

    this.stopAutoplay();

    var panelDoc = this.getPanelDocument();

    panelDoc.addEventListener("click", this.boundEditorInteraction, true);

    var panel = panelDoc.querySelector("#elementor-panel");
    if (panel && typeof MutationObserver !== "undefined") {
      this.editorSyncObserver = new MutationObserver(
        this.boundEditorInteraction,
      );
      this.editorSyncObserver.observe(panel, {
        subtree: true,
        childList: true,
        attributes: true,
        attributeFilter: ["class", "aria-expanded"],
      });
    }

    this.handleEditorInteraction();
  };

  SognosHeroSlider.prototype.getAnimatedParts = function (slide) {
    return {
      logo: slide.querySelector(".sognos-hero__logo"),
      title: slide.querySelector(".sognos-hero__title"),
      subtitle: slide.querySelector(".sognos-hero__subtitle"),
      body: slide.querySelector(".sognos-hero__body"),
      button: slide.querySelector(".sognos-hero__button"),
      image: slide.querySelector(".sognos-hero__image-wrap"),
    };
  };

  SognosHeroSlider.prototype.handlePrevClick = function () {
    this.goTo(
      this.activeIndex - 1 < 0 ? this.slides.length - 1 : this.activeIndex - 1,
      true,
    );
  };

  SognosHeroSlider.prototype.handleNextClick = function () {
    this.goTo((this.activeIndex + 1) % this.slides.length, true);
  };

  /* ========================
     NAVIGATION
  ======================== */

  SognosHeroSlider.prototype.buildDots = function () {
    var self = this;

    if (!this.dotsWraps.length) {
      return;
    }

    this.dotsWraps.forEach(function (dotsWrap) {
      dotsWrap.innerHTML = "";

      self.slides.forEach(function (_, index) {
        var dot = document.createElement("button");
        dot.type = "button";
        dot.className = "sognos-hero__dot";
        dot.setAttribute("role", "tab");
        dot.setAttribute("aria-label", "Go to slide " + (index + 1));
        dot.setAttribute(
          "aria-selected",
          index === self.activeIndex ? "true" : "false",
        );
        dot.addEventListener("click", function () {
          self.goTo(index, true);
        });
        dotsWrap.appendChild(dot);
      });
    });
  };

  SognosHeroSlider.prototype.updateDots = function () {
    if (!this.dotsWraps.length) {
      return;
    }

    this.dotsWraps.forEach(
      function (dotsWrap) {
        Array.prototype.slice.call(dotsWrap.children).forEach(
          function (dot, index) {
            dot.setAttribute(
              "aria-selected",
              index === this.activeIndex ? "true" : "false",
            );
          }.bind(this),
        );
      }.bind(this),
    );
  };

  /* ========================
     EVENT BINDING
  ======================== */

  SognosHeroSlider.prototype.bindEvents = function () {
    window.addEventListener("resize", this.boundResize);

    if (this.config.pauseOnHover) {
      this.root.addEventListener("mouseenter", this.boundMouseEnter);
      this.root.addEventListener("mouseleave", this.boundMouseLeave);
    }

    this.root.addEventListener("focusin", this.boundFocusIn);
    this.root.addEventListener("focusout", this.boundFocusOut);

    this.prevButtons.forEach(
      function (button) {
        button.addEventListener("click", this.boundPrevClick);
      }.bind(this),
    );

    this.nextButtons.forEach(
      function (button) {
        button.addEventListener("click", this.boundNextClick);
      }.bind(this),
    );
  };

  SognosHeroSlider.prototype.handleResize = function () {
    applyMediaState(this.root, Number(this.config.breakpoint || 980));
  };

  SognosHeroSlider.prototype.handleMouseEnter = function () {
    this.isPaused = true;
    this.stopAutoplay();
  };

  SognosHeroSlider.prototype.handleMouseLeave = function () {
    this.isPaused = false;
    this.startAutoplay();
  };

  SognosHeroSlider.prototype.handleFocusIn = function () {
    this.stopAutoplay();
  };

  SognosHeroSlider.prototype.handleFocusOut = function () {
    if (!this.isPaused) {
      this.startAutoplay();
    }
  };

  /* ========================
     THEME MANAGEMENT
  ======================== */

  SognosHeroSlider.prototype.applySlideTheme = function (slide, immediate) {
    this.normalizeLegacyMarkup();

    var wavePrimary = slide.getAttribute("data-wave-color") || "#ffffff";
    var waveSecondary =
      slide.getAttribute("data-wave-secondary-color") || wavePrimary;
    var showWaves = slide.getAttribute("data-show-waves") !== "no";

    var vars = {
      "--sognos-wave-primary": wavePrimary,
      "--sognos-wave-secondary": waveSecondary,
    };

    if (
      immediate ||
      window.matchMedia("(prefers-reduced-motion: reduce)").matches
    ) {
      Object.keys(vars).forEach(
        function (key) {
          this.root.style.setProperty(key, vars[key]);
        }.bind(this),
      );
    } else {
      window.gsap.to(this.root, {
        duration: Number(this.config.transitionSpeed || 850) / 1000,
        ease: "power2.out",
        ...vars,
      });
    }

    this.animateWaveColors(wavePrimary, waveSecondary, immediate);

    if (this.wavesWrap) {
      if (
        immediate ||
        window.matchMedia("(prefers-reduced-motion: reduce)").matches
      ) {
        this.root.style.setProperty(
          "--sognos-waves-visibility",
          showWaves ? "1" : "0",
        );
      } else {
        window.gsap.to(this.root, {
          duration: Number(this.config.transitionSpeed || 850) / 1000,
          ease: "power2.out",
          "--sognos-waves-visibility": showWaves ? 1 : 0,
        });
      }
    }
  };

  SognosHeroSlider.prototype.animateWaveColors = function (
    primary,
    secondary,
    immediate,
  ) {
    var baseOpacity = Number(this.config.waveOpacity || 0.55);

    this.wavePaths.forEach(function (path, index, paths) {
      var color = mixHex(
        primary,
        secondary,
        paths.length > 1 ? index / (paths.length - 1) : 0,
      );
      var opacity = clamp(baseOpacity - index * 0.08, 0.12, 1);

      if (
        immediate ||
        window.matchMedia("(prefers-reduced-motion: reduce)").matches
      ) {
        path.style.stroke = color;
        path.style.opacity = opacity;
      } else {
        window.gsap.to(path, {
          duration: Number(this.config.transitionSpeed || 850) / 1000,
          ease: "power2.out",
          stroke: color,
          opacity: opacity,
        });
      }
    }, this);
  };

  /* ========================
     SLIDE ANIMATIONS
  ======================== */

  SognosHeroSlider.prototype.playSlideIn = function (slide, immediate) {
    var parts = this.getAnimatedParts(slide);
    var duration = Number(this.config.transitionSpeed || 850) / 1000;

    if (
      !this.config.entranceAnimations ||
      window.matchMedia("(prefers-reduced-motion: reduce)").matches
    ) {
      window.gsap.set(slide, {
        autoAlpha: 1,
        zIndex: 2,
        pointerEvents: "auto",
      });
      [
        parts.logo,
        parts.title,
        parts.subtitle,
        parts.body,
        parts.button,
        parts.image,
      ].forEach(function (node) {
        if (node) {
          window.gsap.set(node, { autoAlpha: 1, x: 0, y: 0, scale: 1 });
        }
      });
      return null;
    }

    var tl = window.gsap.timeline({ defaults: { ease: "power3.out" } });

    window.gsap.set(slide, { autoAlpha: 1, zIndex: 2, pointerEvents: "auto" });

    if (parts.logo) {
      tl.fromTo(
        parts.logo,
        { autoAlpha: 0, y: 14 },
        { autoAlpha: 1, y: 0, duration: duration * 0.58 },
        0,
      );
    }

    if (parts.title) {
      tl.fromTo(
        parts.title,
        { autoAlpha: 0, y: 28 },
        { autoAlpha: 1, y: 0, duration: 0.7 },
        0.02,
      );
    }

    if (parts.subtitle) {
      tl.fromTo(
        parts.subtitle,
        { autoAlpha: 0, y: 22 },
        { autoAlpha: 1, y: 0, duration: 0.62 },
        0.12,
      );
    }

    if (parts.body) {
      tl.fromTo(
        parts.body,
        { autoAlpha: 0, y: 20 },
        { autoAlpha: 1, y: 0, duration: 0.6 },
        0.22,
      );
    }

    if (parts.button) {
      tl.fromTo(
        parts.button,
        { autoAlpha: 0, y: 16, scale: 0.96 },
        { autoAlpha: 1, y: 0, scale: 1, duration: 0.56 },
        0.32,
      );
    }

    if (parts.image) {
      tl.fromTo(
        parts.image,
        { autoAlpha: 0, x: 34 },
        { autoAlpha: 1, x: 0, duration: 0.76 },
        0.08,
      );
    }

    return tl;
  };

  SognosHeroSlider.prototype.playSlideOut = function (slide) {
    var parts = this.getAnimatedParts(slide);

    if (
      !this.config.entranceAnimations ||
      window.matchMedia("(prefers-reduced-motion: reduce)").matches
    ) {
      window.gsap.set(slide, {
        autoAlpha: 0,
        zIndex: 1,
        pointerEvents: "none",
      });
      return null;
    }

    var tl = window.gsap.timeline({ defaults: { ease: "power2.inOut" } });
    var nodes = [
      parts.logo,
      parts.title,
      parts.subtitle,
      parts.body,
      parts.button,
    ].filter(Boolean);

    if (nodes.length) {
      tl.to(nodes, { autoAlpha: 0, y: 12, duration: 0.28, stagger: 0.04 }, 0);
    }

    if (parts.image) {
      tl.to(parts.image, { autoAlpha: 0, x: 24, duration: 0.34 }, 0);
    }

    tl.to(
      slide,
      {
        autoAlpha: 0,
        zIndex: 1,
        pointerEvents: "none",
        duration: 0.22,
      },
      0.12,
    );

    return tl;
  };

  /* ========================
     SLIDE SWITCHING
  ======================== */

  SognosHeroSlider.prototype.goTo = function (index, manual) {
    var nextIndex = (index + this.slides.length) % this.slides.length;

    if (this.isTransitioning || nextIndex === this.activeIndex) {
      return;
    }

    var currentSlide = this.slides[this.activeIndex];
    var nextSlide = this.slides[nextIndex];
    var self = this;

    this.isTransitioning = true;
    this.stopAutoplay();

    currentSlide.classList.add("is-leaving");
    nextSlide.classList.add("is-active");

    this.ensureSlideVars(nextSlide);
    this.applySlideTheme(nextSlide, false);

    if (this.transitionTimeline) {
      this.transitionTimeline.kill();
    }

    this.transitionTimeline = window.gsap.timeline({
      onComplete: function () {
        currentSlide.classList.remove("is-active", "is-leaving");
        currentSlide.setAttribute("aria-hidden", "true");
        nextSlide.setAttribute("aria-hidden", "false");
        self.activeIndex = nextIndex;
        self.updateDots();
        self.isTransitioning = false;
        if (!self.isPaused || manual) {
          self.startAutoplay();
        }
      },
    });

    var outTl = this.playSlideOut(currentSlide);
    var inTl = this.playSlideIn(nextSlide, false);

    if (outTl) {
      this.transitionTimeline.add(outTl, 0);
    }

    if (inTl) {
      this.transitionTimeline.add(inTl, 0.08);
    }

    if (!outTl && !inTl) {
      currentSlide.classList.remove("is-active", "is-leaving");
      currentSlide.setAttribute("aria-hidden", "true");
      nextSlide.setAttribute("aria-hidden", "false");
      this.activeIndex = nextIndex;
      this.updateDots();
      this.isTransitioning = false;
      this.startAutoplay();
    }
  };

  /* ========================
     AUTOPLAY
  ======================== */

  SognosHeroSlider.prototype.startAutoplay = function () {
    var self = this;

    this.stopAutoplay();

    if (!this.config.autoplay || this.slides.length < 2 || this.isPaused) {
      return;
    }

    if (window.matchMedia("(prefers-reduced-motion: reduce)").matches) {
      return;
    }

    this.autoplayTimer = window.setInterval(
      function () {
        self.goTo(self.activeIndex + 1, false);
      },
      Number(this.config.autoplayDuration || 5600),
    );
  };

  SognosHeroSlider.prototype.stopAutoplay = function () {
    if (this.autoplayTimer) {
      window.clearInterval(this.autoplayTimer);
      this.autoplayTimer = null;
    }
  };

  /* ========================
     WAVE ANIMATION
  ======================== */

  SognosHeroSlider.prototype.startWaveAnimation = function () {
    var self = this;
    var waveCount = Math.max(
      4,
      Math.min(8, Number(this.config.waveLines || 5)),
    );
    var speedMultiplier = Number(this.config.waveAnimationSpeed || 1);

    this.wavePaths.forEach(function (path, index) {
      var config = createWavePresets(index, waveCount, speedMultiplier);
      var opacity = clamp(
        Number(self.config.waveOpacity || 0.55) - index * 0.08,
        0.12,
        1,
      );
      var presets = config.paths;
      var timeline = window.gsap.timeline({
        repeat: -1,
        defaults: { ease: "sine.inOut" },
      });

      window.gsap.set(path, {
        attr: { d: presets[0] },
        strokeWidth: config.strokeWidth,
        opacity: opacity,
      });

      presets.slice(1).forEach(function (pathPreset) {
        timeline.to(path, {
          duration: config.duration,
          attr: { d: pathPreset },
        });
      });

      timeline.to(path, {
        duration: config.duration,
        attr: { d: presets[0] },
      });

      self.waveTimelines.push(timeline);
    });
  };

  /* ========================
     CLEANUP
  ======================== */

  SognosHeroSlider.prototype.destroy = function () {
    this.stopAutoplay();

    if (this.transitionTimeline) {
      this.transitionTimeline.kill();
      this.transitionTimeline = null;
    }

    this.waveTimelines.forEach(function (timeline) {
      timeline.kill();
    });
    this.waveTimelines = [];

    window.removeEventListener("resize", this.boundResize);
    this.root.removeEventListener("mouseenter", this.boundMouseEnter);
    this.root.removeEventListener("mouseleave", this.boundMouseLeave);
    this.root.removeEventListener("focusin", this.boundFocusIn);
    this.root.removeEventListener("focusout", this.boundFocusOut);

    this.prevButtons.forEach(
      function (button) {
        button.removeEventListener("click", this.boundPrevClick);
      }.bind(this),
    );

    this.nextButtons.forEach(
      function (button) {
        button.removeEventListener("click", this.boundNextClick);
      }.bind(this),
    );

    if (this._editorSyncTimer) {
      window.clearTimeout(this._editorSyncTimer);
      this._editorSyncTimer = null;
    }

    try {
      var panelDoc = this.getPanelDocument();
      panelDoc.removeEventListener("click", this.boundEditorInteraction, true);
    } catch (e) {
      // cross-origin guard
    }

    if (this.editorSyncObserver) {
      this.editorSyncObserver.disconnect();
      this.editorSyncObserver = null;
    }

    this.root.__sognosHeroSlider = null;
  };

  /* ========================
     BOOTSTRAP
  ======================== */

  function initSlider(root) {
    if (!root) {
      return;
    }

    if (
      root.__sognosHeroSlider &&
      typeof root.__sognosHeroSlider.destroy === "function"
    ) {
      root.__sognosHeroSlider.destroy();
    }

    root.__sognosHeroSlider = new SognosHeroSlider(root);
    return root.__sognosHeroSlider;
  }

  function initAll(context) {
    var scope = context || document;
    var sliders = scope.querySelectorAll("[data-sognos-hero-slider='true']");

    sliders.forEach(function (slider) {
      initSlider(slider);
    });
  }

  if (document.readyState === "loading") {
    document.addEventListener("DOMContentLoaded", function () {
      initAll(document);
    });
  } else {
    initAll(document);
  }

  if (window.elementorFrontend && window.elementorFrontend.hooks) {
    window.elementorFrontend.hooks.addAction(
      "frontend/element_ready/sognos_hero_slider.default",
      function ($scope) {
        var element =
          $scope && $scope[0]
            ? $scope[0].querySelector("[data-sognos-hero-slider='true']")
            : null;
        if (element) {
          initSlider(element);
        }
      },
    );
  }
})();
