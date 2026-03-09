const Config = {
  // Breakpoints cho responsive
  breakpoints: {
    mobile: 800,
    tablet: 1024,
    desktop: 1280,
  },

  // Offsets và khoảng cách
  offsets: {
    header: 54, // Chiều cao header sticky
    scroll: 100, // Offset khi scroll
    menuTop: 20, // Khoảng cách menu từ top
  },

  // Timing cho animations
  timings: {
    scrollSpeed: 300, // Tốc độ scroll mượt
    debounce: 250, // Delay cho debounce
    autoplayDelay: 2500, // Delay autoplay slider
    transitionDuration: 400,
  },

  // LocalStorage keys
  storage: {
    notiKey: "localNotiExpired",
    notiExpiry: 720 * 60 * 1000, // 12 giờ tính bằng milliseconds
    userPreferences: "userPrefs",
    cartData: "cartItems",
  },

  // Swiper default config
  swiper: {
    defaultSpeed: 600,
    spaceBetween: 20,
    pagination: {
      dynamicBullets: true,
      dynamicMainBullets: 2,
    },
  },
  debug: true,
};

/**
 * Main Application Module
 */
const App = {
  swipers: {},

  common() {
    initPage();
  },

  home() {
    try {
      if (Config.debug) {
        console.log("Initializing home page...");
      }

      Home.init();
      this.initFancybox();

      if (Config.debug) {
        console.log("Home page initialized");
      }
    } catch (error) {
      console.error("Error initializing home:", error);
    }
  },

  initFancybox() {
    if (typeof Fancybox === "undefined") {
      console.warn("Fancybox not loaded");
      return;
    }

    Fancybox.bind("[data-fancybox]", {
      closeButton: false,
      dragToClose: false, // QUAN TRỌNG
      placeFocusBack: false,
      autoFocus: false,
      animated: false, // tránh giật khi kéo
      Carousel: {
        friction: 0.85, // giảm độ trượt
      },
    });
    Fancybox.bind("[data-concept-info] a", {
      Thumbs: {
        autoStart: true,
      },
      Toolbar: {
        display: ["close"],
      },
    });
  },

  funcConcept: function () {
    // Toggle dropdown
    jQuery(document)
      .off("click", "#boxRes .dropdown-btn")
      .on("click", "#boxRes .dropdown-btn", function (e) {
        e.preventDefault();
        jQuery("#boxRes").toggleClass("active");
      });

    // Chọn cơ sở
    jQuery(document)
      .off("click", "#boxRes .res-change")
      .on("click", "#boxRes .res-change", function (e) {
        e.preventDefault();

        let resName = jQuery(this).html();
        let resId = jQuery(this).data("resid");

        jQuery("#txtResName").html(resName);
        jQuery("#txtResId").val(resId);

        jQuery("#boxRes").removeClass("active");

        // Gọi function load giờ
        if (typeof BookingManager !== "undefined") {
          BookingManager.bindListTime();
        }
      });

    // Click ngoài đóng dropdown
    jQuery(document)
      .off("click.boxResOutside")
      .on("click.boxResOutside", function (e) {
        if (!jQuery(e.target).closest("#boxRes").length) {
          jQuery("#boxRes").removeClass("active");
        }
      });
  },
};

/**
 * Utility Functions Module
 */
const Ultis = {
  setNotiExpired() {
    try {
      localStorage.setItem(Config.storage.notiKey, Date.now().toString());
    } catch (error) {
      console.error("Error setting notification expiry:", error);
    }
  },
  /**
   * Kiểm tra xem notification có hết hạn chưa
   */
  checkNotiExpired() {
    try {
      const now = Date.now();
      const timeStr = localStorage.getItem(Config.storage.notiKey); // ✅ Dùng Config

      if (!timeStr) {
        jQuery(".td-wrapper").addClass("active-noti");
        return false;
      }

      const time = Number(timeStr);

      if (isNaN(time)) {
        jQuery(".td-wrapper").addClass("active-noti");
        return false;
      }

      if (now - time >= Config.storage.notiExpiry) {
        jQuery(".td-wrapper").addClass("active-noti");
        return false;
      }

      return true;
    } catch (error) {
      console.error("Error checking notification expiry:", error);
      return true;
    }
  },
};
/**
 * Home Page Module
 */
const Home = {
  options: {},

  init(o) {
    if (o) {
      this.options = { ...this.options, ...o };
    }
    ConceptDetail.init();
    MenuListManager.init();
  },
};

/**
 * Concept Detail Module
 */
const ConceptDetail = {
  init() {
    this.initConcept();
    this.actionScrollbyClick();
  },

  initConcept() {
    jQuery(".item-con-detail").each(function () {
      const $item = jQuery(this);
      const conceptId = $item.data("conceptid");

      if (!conceptId) return;

      const $leftItem = jQuery(`#wraptLeftConcept-${conceptId}`);
      const $box = jQuery(`#ccBox-wraptConcept-${conceptId}`);

      if (!$leftItem.length || !$box.length) return;

      let count = Number($leftItem.attr("data-count")) || 0;
      count++;
      $leftItem.attr("data-count", count).find(".count").text(count);

      $item.appendTo($box);
    });
  },

  actionScrollbyClick() {
    function calHeightConcept() {
      const $left = jQuery(".concept-web .concept-left");
      const $right = jQuery(".concept-web .content-right");

      if (!$left.length || !$right.length) return;

      const hConcept = $left.innerHeight();
      $right.css("max-height", hConcept);
    }

    calHeightConcept();

    let resizeTimer;
    jQuery(window).on("resize.conceptHeight", function () {
      clearTimeout(resizeTimer);
      resizeTimer = setTimeout(calHeightConcept, Config.timings.debounce);
    });

    jQuery(".concept-filter")
      .off("click.conceptFilter")
      .on("click.conceptFilter", function (e) {
        e.preventDefault();

        const conceptId = jQuery(this).data("concept");
        const $container = jQuery("#content-tab-1");

        if (!$container.length) return;

        jQuery(".concept-filter").removeClass("active");
        jQuery(this).addClass("active");

        const $target = $container
          .find(
            `#wraptConcept-${conceptId}, .concept-info[data-conceptId="${conceptId}"]`,
          )
          .first();

        if (!$target.length) return;

        const scrollTop =
          $target.offset().top -
          $container.offset().top +
          $container.scrollTop() -
          Config.offsets.header;

        $container
          .stop()
          .animate({ scrollTop: scrollTop }, Config.timings.scrollSpeed);
      });
  },

  destroy() {
    jQuery(window).off("resize.conceptHeight");
    jQuery(".concept-filter").off("click.conceptFilter");
  },
};

/**
 * MenuListManager
 */
const MenuListManager = {
  init() {
    this.getMenu();
    this.BindMenuHtml();
  },

  getMenu: function () {},
  BindMenuHtml: function () {
    jQuery(".swiper-select-menu .tags-filter").on("click", function (e) {
      e.preventDefault();
      jQuery(".swiper-select-menu .tags-filter").removeClass("active");
      jQuery(this).addClass("active");
    });
  },
};

/**
 * Initialize common page functionality
 */
function initPage() {
  const isMobile = jQuery(window).width() <= Config.breakpoints.mobile;

  Ultis.checkNotiExpired();

  jQuery(".close-noti")
    .off("click.closeNoti")
    .on("click.closeNoti", function () {
      jQuery(".td-wrapper").removeClass("active-noti");
      Ultis.setNotiExpired();

      if (typeof window.updateHeaderOffset === "function") {
        requestAnimationFrame(window.updateHeaderOffset);
      }
    });

  if (isMobile) {
    jQuery(".td-header .src-btn")
      .off("click.searchToggle")
      .on("click.searchToggle", function () {
        jQuery(this).closest(".td-header").toggleClass("expanded");
      });
  }
}

/**
 * Create header offset synchronization function
 */
function createHeaderOffsetSync() {
  const $wrapper = jQuery(".td-wrapper");
  const $header = $wrapper.find(".td-header");
  const $noti = $wrapper.find(".noti-page");
  const $menuSticky = jQuery(".tagBox");

  function updateOffset() {
    if (!$wrapper.length || !$header.length) return;

    const wWidth = window.innerWidth;
    const headerHeight = $header.outerHeight(true) || 0;

    let notiHeight = 0;
    if ($wrapper.hasClass("active-noti") && $noti.length) {
      notiHeight = $noti.outerHeight(true) || 0;
    }

    const totalHeight = headerHeight + notiHeight;

    if (wWidth <= Config.breakpoints.mobile) {
      $wrapper.css("padding-top", `${totalHeight}px`);
    } else {
      $wrapper.css("padding-top", "");
    }

    if ($menuSticky.length) {
      $menuSticky.css("--headerHeight", `${totalHeight}px`);
    }
  }

  return updateOffset;
}
/**
 * Document Ready - Initialize Application
 */
(function ($) {
  "use strict";

  $(function () {
    // Log config nếu debug mode
    if (Config.debug) {
      console.log("📋 Config loaded:", Config);
    }

    App.common();
    App.home();
    App.funcConcept();

    // Make updateHeaderOffset global
    window.updateHeaderOffset = createHeaderOffsetSync();

    requestAnimationFrame(window.updateHeaderOffset);

    window.addEventListener("scroll", window.updateHeaderOffset, {
      passive: true,
    });

    let resizeRAF = null;
    window.addEventListener("resize", function () {
      if (resizeRAF) return;

      resizeRAF = requestAnimationFrame(function () {
        window.updateHeaderOffset = window.updateHeaderOffset || function () {};
        resizeRAF = null;
      });
    });

    window.addEventListener("beforeunload", function () {
      App.destroy();
      ConceptDetail.destroy();
      delete window.updateHeaderOffset;
    });
  });
})(jQuery);
