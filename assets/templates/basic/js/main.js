"use strict";
(function ($) {
  function isOverflown(element) {
    return element.scrollHeight > element.clientHeight;
  }
  const config = {
    init() {
      this.heightCalculation();
      this.navbarCollapse();
      this.scrollToTop();
      this.fixedHeader();
      this.backgroundImage();
      this.activeMenuClass($("ul.sidebar-menu-list"));
      this.togglePassword();
      this.activeSelect2();
      this.testimonialSlider();
      this.activeOdometer();
      this.sectionSubheadingBg();
      this.fancyBox();
      this.transformedSlider();
      this.teamSlider();
      this.featuredSlider();
      this.customCursor();
      this.dashboardSidebar();
      this.openCloseSidebar();

      //! Project Owner Preference
      this.hideNavbar();
      this.sidebarDropdown();
      this.userDropdown();
      this.sidebarOverlay();

      this.brandSlider();
      this.productFilter();

      this.productView();
      this.productViewSlider();
      this.productShowMore();
      this.numberShow();
      this.categorySlider();
      this.scrollReveal();
      this.chatWidgetColor();
      this.searchModal();
      this.chatSidebar();
      this.inboxSidebar();
    },

    navbarCollapse() {
      function hideNavbarCollapse() {
        new bootstrap.Collapse($(".navbar-collapse")[0]).hide();
        $(".navbar-collapse").trigger("hide.bs.collapse");
      }

      $(".navbar-collapse").on({
        "show.bs.collapse": function () {
          $("body").addClass("scroll-hide");
          $(".body-overlay").addClass("show").on("click", hideNavbarCollapse);
        },
        "hide.bs.collapse": function () {
          $("body").removeClass("scroll-hide");
          $(".body-overlay")
            .removeClass("show")
            .unbind("click", hideNavbarCollapse);
        },
      });
    },

    fixedHeader() {
      $(window).on("scroll", function () {
        if ($(window).scrollTop() >= 200) {
          $(".header").addClass("fixed-header");
        } else {
          $(".header").removeClass("fixed-header");
        }
      });
    },

    scrollToTop() {
      if ($(".progress-wrap").length > 0) {
        const progressPath = document.querySelector(".progress-wrap path");
        const pathLength = progressPath.getTotalLength();

        progressPath.style.transition = "none";
        progressPath.style.strokeDasharray = `${pathLength} ${pathLength}`;
        progressPath.style.strokeDashoffset = pathLength;
        progressPath.getBoundingClientRect();

        progressPath.style.transition = "stroke-dashoffset 10ms linear";

        const updateProgress = () => {
          const scroll = $(window).scrollTop();
          const height = $(document).height() - $(window).height();
          const progress = pathLength - (scroll * pathLength) / height;
          progressPath.style.strokeDashoffset = progress;
        };

        updateProgress();
        $(window).on("scroll", updateProgress);

        const offset = 50;
        const duration = 550;

        $(window).on("scroll", () => {
          $(".progress-wrap").toggleClass(
            "active-progress",
            $(window).scrollTop() > offset,
          );
        });

        $(".progress-wrap").on("click", (event) => {
          event.preventDefault();
          $("html, body").animate({ scrollTop: 0 }, duration);
        });
      }
    },

    backgroundImage() {
      $(".bg-img").css("background-image", function () {
        return `url(${$(this).data("background-image")})`;
      });
    },

    activeMenuClass(selector) {
      if (!$(selector).length) return;

      let fileName = window.location.pathname.split("/").reverse()[0];
      selector.find("li").each(function () {
        let anchor = $(this).find("a");
        if ($(anchor).attr("href") == fileName) {
          $(this).addClass("active");
        }
      });
      // if any li has active element add class
      selector.children("li").each(function () {
        if ($(this).find(".active").length) {
          $(this).addClass("active");
        }
      });
      // if no file name return
      if ("" == fileName) {
        selector.find("li").eq(0).addClass("active");
      }
    },

    togglePassword() {
      $(".toggle-password").on("click", function () {
        $(this).toggleClass("fa-eye");
        var input = $($(this).attr("id"));
        if (input.attr("type") == "password") {
          input.attr("type", "text");
        } else {
          input.attr("type", "password");
        }
      });
    },

    activeSelect2() {
      function formatState(state) {
        const icon = $(state.element).data("icon");
        if (!state.id || !icon) {
          return state.text;
        }
        let $state = $(
          `<span class="d-flex align-items-center">
                        <img src="${$(state.element).data("icon")}" 
                            class="img-icon me-2 flex-shrink-0" />
                        <span class="text-truncate fw-medium">${state.text}</span>
                    </span>`,
        );
        return $state;
      }

      $(".select2").each((index, select) => {
        $(select)
          .wrap('<div class="select2-wrapper"></div>')
          .select2({
            dropdownParent: $(select).closest(".select2-wrapper"),
            templateResult: formatState,
            templateSelection: formatState,
          });
      });
    },

    testimonialSlider() {
      const contentSwiper = new Swiper(".testimonial-content-slide", {
        slidesPerView: 1,
        spaceBetween: 16,
        autoplay: false,
        speed: 1000,
        navigation: {
          nextEl: ".testimonial-next",
          prevEl: ".testimonial-prev",
        },
        pagination: {
          el: ".testimonial-pagination",
          clickable: true,
        },
      });

      const imageSwiper = new Swiper(".testimonial-image-slide", {
        slidesPerView: 1,
        effect: "fade",
        fadeEffect: { crossFade: true },
        speed: 600,
        allowTouchMove: false,
      });

      contentSwiper.controller.control = imageSwiper;
      imageSwiper.controller.control = contentSwiper;
    },

    activeOdometer() {
      // Odometer counter start
      if ($(".odometer").length > 0) {
        $.fn.isInViewport = function () {
          let elementTop = $(this).offset().top;
          let elementBottom = elementTop + $(this).outerHeight();
          let viewportTop = $(window).scrollTop();
          let viewportBottom = viewportTop + $(window).height();
          return elementBottom > viewportTop && elementTop < viewportBottom;
        };

        function startOdometer() {
          $(".odometer").each(function () {
            if ($(this).isInViewport()) {
              if (!$(this).data("odometer-started")) {
                $(this).data("odometer-started", true);
                this.innerHTML = $(this).data("odometer-final");
              }
            }
          });
        }
        $(window).on("scroll", startOdometer);
        $(window).on("load", startOdometer);
        $(document).ready(startOdometer);
      }
    },

    hideNavbar() {
      $(".sidebar-menu__close, .sidebar-overlay").on("click", function () {
        $(".sidebar-menu").removeClass("show-sidebar");
        $(".sidebar-overlay").removeClass("show");
      });
    },

    sidebarDropdown() {
      $(".has-dropdown > a").click(function () {
        $(".sidebar-submenu").slideUp(200);
        if ($(this).parent().hasClass("active")) {
          $(".has-dropdown").removeClass("active");
          $(this).parent().removeClass("active");
        } else {
          $(".has-dropdown").removeClass("active");
          $(this).next(".sidebar-submenu").slideDown(200);
          $(this).parent().addClass("active");
        }
      });
    },

    userDropdown() {
      $(".user-info__button").on("click", function () {
        $(".user-info-dropdown").toggleClass("show");
      });
      $(".user-info__button").attr("tabindex", -1).focus();

      $(".user-info__button").on("focusout", function () {
        $(".user-info-dropdown").removeClass("show");
      });
    },

    sidebarOverlay() {
      $(".navigation-bar").on("click", function () {
        $(".sidebar-menu, .sidebar-overlay").addClass("show");
        $body.addClass("scroll-hide");
      });

      $(".sidebar-menu__close, .sidebar-overlay").on("click", function () {
        $(".sidebar-menu, .sidebar-overlay").removeClass("show");
        $body.removeClass("scroll-hide");
      });
    },

    sectionSubheadingBg() {
      $("[data-bg*='#']").each(function () {
        const bg = $(this).data("bg");
        if (bg) {
          $(this).css("--data-bg", bg);
        }
      });
    },

    fancyBox() {
      Fancybox.bind("[data-fancybox]");
    },

    transformedSlider() {
      const swiper = new Swiper(".transformed-slide", {
        slidesPerView: 1,
        spaceBetween: 30,
        speed: 800,
        effect: "transformed",
        transformed: {
          transform: {
            translateX: 100,
            translateY: 100,
            rotateX: 10,
            rotateY: 10,
            rotateZ: 10,
            scale: 1,
            skewX: 10,
            skewY: 10,
          },
        },
        autoplay: {
          delay: 3000,
          disableOnInteraction: false,
        },
        navigation: {
          nextEl: ".trans_next",
          prevEl: ".trans_prev",
        },
      });
    },

    teamSlider() {
      const swiper = new Swiper(".team-slide", {
        slidesPerView: 1,
        spaceBetween: 24,
        autoplay: {
          delay: 3000,
          disableOnInteraction: false,
        },
        autoplay: false,
        pagination: {
          el: ".swiper-pagination",
          clickable: true,
        },
        breakpoints: {
          640: {
            slidesPerView: 2,
          },
          768: {
            slidesPerView: 2,
          },
          1024: {
            slidesPerView: 3,
          },
        },
      });
    },

    customCursor() {
      function moveCursor(containerSel, itemSel, cursorSel = ".custom-cursor") {
        const $container = $(containerSel);

        let $active = null,
          $cursor = null;
        let parentEl = null;
        let x = 0,
          y = 0,
          dirty = false;

        // show on enter
        $container.on("mouseenter", itemSel, function () {
          $active = $(this);
          $cursor = $active.find(cursorSel);
          if (!$cursor.length) {
            $active = null;
            $cursor = null;
            parentEl = null;
            return;
          }
          parentEl = $cursor[0].offsetParent || this;
          $cursor.addClass("show");
        });

        // hide on leave
        $container.on("mouseleave", itemSel, function () {
          if (!$active || this !== $active[0]) return;
          if ($cursor) $cursor.removeClass("show");
          $active = $cursor = null;
          parentEl = null;
        });

        // track pointer
        $container.on("mousemove", itemSel, function (e) {
          if (!$active || this !== $active[0] || !$cursor || !$cursor[0])
            return;

          // if layout changed, keep the parent in sync
          const currentParent = $cursor[0].offsetParent || this;
          if (currentParent !== parentEl) parentEl = currentParent;

          const rect = parentEl.getBoundingClientRect();
          x = e.clientX - rect.left;
          y = e.clientY - rect.top;
          dirty = true;
        });

        // rAF writer: at most one DOM write per frame
        (function loop() {
          if (dirty && $cursor && $cursor[0]) {
            $cursor[0].style.transform = `translate(${x}px, ${y}px) translate(-50%, -50%)`;
            dirty = false;
          }
          requestAnimationFrame(loop);
        })();
      }

      // usage:
      moveCursor(".features-list", ".features-list__item");
      moveCursor(".story-wrapper", ".story-wrapper__item");
    },

    dashboardSidebar() {
      $(".sidebar-control-btn").on("click", function () {
        $(".sidebar-menu, .sidebar-overlay").addClass("show");
      });

      $(".sidebar-overlay, .sidebar-menu__close").on("click", function () {
        $(".sidebar-menu, .sidebar-overlay").removeClass("show");
      });
    },

    openCloseSidebar() {
      $(".filter-btn").on("click", function () {
        $(".categories-sidebar, .sidebar-overlay").addClass("show");
        $body.addClass("scroll-hide");
      });
      $(".categories-sidebar__close, .sidebar-overlay").on(
        "click",
        function () {
          $(".categories-sidebar, .sidebar-overlay").removeClass("show");
          $body.removeClass("scroll-hide");
        },
      );
    },

    heightCalculation() {
      const headerHeight = document.querySelector(".header")?.offsetHeight || 0;
      document.documentElement.style.setProperty(
        "--header-height",
        `${headerHeight}px`,
      );
    },

    brandSlider() {
      const brandSwiper = new Swiper(".brands-slider", {
        loop: true,
        spaceBetween: 16,
        slidesPerView: 5,
        slidesPerGroup: 1,
        centeredSlides: false,
        allowTouchMove: false,
        freeMode: true,
        freeModeMomentum: false,
        freeModeSticky: false,
        speed: 6000,
        autoplay: {
          delay: 0,
          disableOnInteraction: false,
          pauseOnMouseEnter: false,
          stopOnLastSlide: false,
        },
        loopAdditionalSlides: 5,
        breakpoints: {
          0: { slidesPerView: 2 },
          576: { slidesPerView: 3 },
          768: { slidesPerView: 4 },
          992: { slidesPerView: 5 },
        },
      });
    },

    featuredSlider() {
      const featuredSwiper = new Swiper(".featured-slide", {
        slidesPerView: 3,
        spaceBetween: 15,
        speed: 900,
        autoplay: {
          delay: 5500,
          disableOnInteraction: false,
        },
        autoplay: false,
        navigation: {
          nextEl: ".featured-next",
          prevEl: ".featured-prev",
        },
        breakpoints: {
          0: { slidesPerView: 1 },
          767: { slidesPerView: 2 },
          1024: { slidesPerView: 2.5 },
          1300: { slidesPerView: 3 },
          1400: { slidesPerView: 3 },
        },
      });
    },

    productFilter() {
      $(".product-filter-arrow-btn, .filter-closs").on("click", function () {
        $(".filters-sidebar").toggleClass("show");
      });
    },

    productView() {
      const gridBtn = document.querySelector(".grid-view");
      const listBtn = document.querySelector(".list-view");
      const products = document.querySelectorAll(".product-item");

      if (!gridBtn || !listBtn || !products.length) return;

      function setListView() {
        products.forEach((item) => {
          item.classList.remove("product-grid-view", "col-xl-6");
          item.classList.add("product-list-view", "col-xl-12");
        });

        listBtn.classList.add("active");
        gridBtn.classList.remove("active");
      }

      function setGridView() {
        products.forEach((item) => {
          item.classList.remove("product-list-view", "col-xl-12");
          item.classList.add("product-grid-view", "col-xl-6");
        });

        gridBtn.classList.add("active");
        listBtn.classList.remove("active");
      }

      listBtn.addEventListener("click", setListView);
      gridBtn.addEventListener("click", setGridView);
    },

    productViewSlider() {
      const thumbSwiper = new Swiper(".product-thumb-slider", {
        spaceBetween: 10,
        slidesPerView: 4,
        freeMode: true,
        watchSlidesProgress: true,
        navigation: {
          nextEl: ".product-thumb-slider-next",
          prevEl: ".product-thumb-slider-prev",
        },
        breakpoints: {
          0: {
            slidesPerView: 3,
          },
          768: {
            slidesPerView: 4,
          },
        },
      });

      const mainSwiper = new Swiper(".product-main-slider", {
        loop: true,
        spaceBetween: 10,
        slidesPerView: 1,
        navigation: {
          nextEl: ".product-thumb-slider-next",
          prevEl: ".product-thumb-slider-prev",
        },
        thumbs: {
          swiper: thumbSwiper,
        },
      });
    },

    productShowMore() {
      $(".toggle-el").each((index, el) => {
        let target = $(el).find(".toggle-el__target");
        let targetHeight = target.height();

        let btn = $(el).find(".toggle-el__btn");

        if (!isOverflown(target[0])) {
          btn.addClass("d-none");
        } else {
          btn.removeClass("d-none");
        }

        btn.on("click", function () {
          if (!$(el).hasClass("show")) {
            $(el).addClass("show");
            target.css("height", `${target[0].scrollHeight}px`);
            $(this).html("See Less");
          } else {
            $(el).removeClass("show");
            target.css("height", `${targetHeight}px`);
            $(this).html("See More");
          }
        });
      });
    },

    numberShow() {
      document.querySelectorAll(".show-phone-btn").forEach((button) => {
        button.addEventListener("click", function (e) {
          e.preventDefault();
          const content = this.closest(".member-details__content");
          const phoneElement = content.querySelector(".phone-number");
          const label = content.querySelector("p.mt-0");

          phoneElement.textContent = phoneElement.dataset.phone;

          label.classList.remove("d-none");
          this.style.display = "none";
        });
      });
    },

    categorySlider() {
      const swiper = new Swiper(".category-slider", {
        loop: false,
        slidesPerView: 1,
        spaceBetween: 20,
        scrollbar: {
          el: ".category-horizontal-bar",
          draggable: true,
        },
        navigation: {
          nextEl: ".category-button-next",
          prevEl: ".category-button-prev",
        },
        breakpoints: {
          0: {
            slidesPerView: 2,
          },
          768: {
            slidesPerView: 3,
          },
          1024: {
            slidesPerView: 4,
          },
          1200: {
            slidesPerView: 6,
          },
        },
      });
    },
    scrollReveal() {
      // don't run animations on very small screens (below 600px)
      if (window.innerWidth < 600) {
        return;
      }

      ScrollReveal({
        origin: "top",
        distance: "60px",
        duration: 1300,
        delay: 100,
        mobile: false,
        reset: true,
        easing: "ease",
      });

      const revealConfig = {
        base: { delay: 60, interval: 100, mobile: false },
        top: { distance: "60px", origin: "top" },
        left: { origin: "left" },
        right: { origin: "right" },
        bottom: { origin: "bottom" },
        scaleUp: { scale: 0.85 },
      };

      ScrollReveal().reveal(".top-reveal", {
        ...revealConfig.base,
        ...revealConfig.top,
      });
      ScrollReveal().reveal(".left-reveal", {
        ...revealConfig.base,
        ...revealConfig.left,
      });
      ScrollReveal().reveal(".right-reveal", {
        ...revealConfig.base,
        ...revealConfig.right,
      });
      ScrollReveal().reveal(".bottom-reveal, .card-col, .accordion-item", {
        ...revealConfig.base,
        ...revealConfig.bottom,
      });
      ScrollReveal().reveal(".scaleUp", {
        ...revealConfig.base,
        ...revealConfig.scaleUp,
      });
    },
    chatWidgetColor() {
      if (document.querySelector(".widget-preview, .chate-icon")) {
        const widgetPreviews = document.querySelectorAll(
          ".widget-preview, .chate-icon",
        );
        const colorInput =
          document.getElementById("chart-card-color") ||
          document.getElementById("step-bg-color") ||
          document.querySelector('input[name="background_color"]') ||
          document.querySelector('input[name="color"]');

        if (!colorInput) return;
        const backgroundPicker = colorInput.closest(".color-picker");
        const presetColors = backgroundPicker
          ? backgroundPicker.querySelectorAll(".color")
          : [];
        const colorCodeText = backgroundPicker
          ? backgroundPicker.querySelector(".color-code")
          : null;
        const getCurrentColor = () =>
          colorInput && typeof colorInput.value === "string" && colorInput.value
            ? colorInput.value
            : "#6ec1f2";

        setWidgetColor(getCurrentColor());

        presetColors.forEach((item) => {
          item.addEventListener("click", () => {
            const color = item.dataset.color;

            colorInput.value = color;
            setActive(item);
            setWidgetColor(color);
          });
        });

        colorInput.addEventListener("input", () => {
          removeActive();
          setWidgetColor(getCurrentColor());
        });

        function setWidgetColor(color) {
          widgetPreviews.forEach((el) => {
            el.style.setProperty("--widget-color", color);
          });

          if (colorCodeText) colorCodeText.textContent = color;
        }

        function setActive(activeItem) {
          removeActive();
          activeItem.classList.add("active");
        }

        function removeActive() {
          presetColors.forEach((item) => item.classList.remove("active"));
        }
      }
    },
    searchModal() {
      const modalEl = document.getElementById("searchModal");
      if (!modalEl) return;

      const modal = new bootstrap.Modal(modalEl);
      const modalInput = modalEl.querySelector(
        '.modal-header input[type="search"]',
      );
      const openBtn = document.querySelector(".search-button");

      let currentIndex = -1;
      let items = [];

      const refreshItems = () => {
        items = Array.from(modalEl.querySelectorAll(".search-card__item"));
      };

      const updateActiveItem = () => {
        items.forEach((item, index) => {
          const isActive = index === currentIndex;
          item.classList.toggle("active", isActive);

          if (isActive) {
            item.scrollIntoView({ block: "nearest", behavior: "smooth" });
          }
        });
      };

      const navigateToLink = (element) => {
        const link = element?.querySelector(".stretched-link");
        if (link?.href) {
          window.location.href = link.href;
          modal.hide();
        }
      };

      const handleKeydown = (e) => {
        if ((e.ctrlKey || e.metaKey) && e.key === "k") {
          e.preventDefault();
          modal.show();
        }
      };

      const handleModalKeys = (e) => {
        if (!items.length) return;

        switch (e.key) {
          case "ArrowDown":
            e.preventDefault();
            currentIndex = (currentIndex + 1) % items.length;
            updateActiveItem();
            break;
          case "ArrowUp":
            e.preventDefault();
            currentIndex = (currentIndex - 1 + items.length) % items.length;
            updateActiveItem();
            break;
          case "Enter":
            e.preventDefault();
            const targetIndex = currentIndex < 0 ? 0 : currentIndex;
            navigateToLink(items[targetIndex]);
            break;
        }
      };

      openBtn?.addEventListener("click", () => modal.show());
      document.addEventListener("keydown", handleKeydown);
      modalInput?.addEventListener("keydown", handleModalKeys);

      modalEl.addEventListener("shown.bs.modal", () => {
        refreshItems();
        modalInput?.focus();
        currentIndex = -1;
        updateActiveItem();
      });

      modalEl.addEventListener("click", (e) => {
        const item = e.target.closest(".search-card__item");
        if (item) navigateToLink(item);
      });
    },

    chatSidebar() {
      $(document).on("click", ".chat-sidebar-toggle", function (e) {
        e.stopPropagation();

        const parentChat = $(this).closest(".inbox-content");
        const sidebar = parentChat.find(".chat-sidebar");
        const icon = $(this).find("i");
        sidebar.toggleClass("show");
        icon.toggleClass("fa-angles-left fa-angles-right");
      });

      // Keep sidebar open when interacting inside it or profile details
      $(document).on("click", ".chat-sidebar", function (e) {
        e.stopPropagation();
      });

      $(document).on("click", function () {
        $(".chat-sidebar").removeClass("show");
        $(".chat-sidebar-toggle i")
          .removeClass("fa-angles-right")
          .addClass("fa-angles-left");
      });
    },

    inboxSidebar() {
      $(".inbox-sidebar-toggle").on("click", function (e) {
        e.stopPropagation();
        $(".inbox-sidebar-toggle i").toggleClass(
          "fa-angles-left fa-angles-right",
        );
        $(".dash-inbox-main").toggleClass("active");
      });

      $(".dash-inbox__left").on("click", function (e) {
        e.stopPropagation();
      });

      $(document).on("click", function () {
        $(".dash-inbox-main").removeClass("active");
        $(".inbox-sidebar-toggle i")
          .removeClass("fa-angles-right")
          .addClass("fa-angles-left");
      });
    },
  };

  document.addEventListener("DOMContentLoaded", function () {
    config.init();
  });

  $(window).on("load", function () {
    $("#preloader").delay(200).fadeOut(200);
  });

  var tooltipTriggerList = [].slice.call(
    document.querySelectorAll("[title], [data-title], [data-bs-title]"),
  );
  tooltipTriggerList.map(function (tooltipTriggerEl) {
    return new bootstrap.Tooltip(tooltipTriggerEl);
  });
})(jQuery);
