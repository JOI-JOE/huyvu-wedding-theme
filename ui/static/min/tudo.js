let App = {
  get windowW() {
    return $(window).width();
  },

  common() {
    initPage();
  },

  home() {
    //SplitText
    Home.init();
    Splitting();
    Fancybox.bind("[data-fancybox]", {
      Carousel: {
        Video: {
          autoplay: false,
        },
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

    let swiperNewConcept = new Swiper(".swiper-newconcept", {
      slidesPerView: 4,
      slidesPerGroup: 4,
      spaceBetween: 25,
      pagination: {
        el: ".swiper-pagination",
        dynamicBullets: true,
        dynamicMainBullets: 2,
      },
      navigation: {
        nextEl: ".new-concept .swiper-button-next",
        prevEl: ".new-concept .swiper-button-prev",
      },
      pagination: {
        el: ".swiper-newconcept .swiper-pagination",
        clickable: true,
      },
    });

    let swiperDscHome = new Swiper(".swiper-dscHome", {
      slidesPerView: 3,
      slidesPerGroup: 3,
      spaceBetween: 24,
      autoplay: {
        delay: 2500,
        disableOnInteraction: false,
      },
      navigation: {
        nextEl: ".discount-box .swiper-button-next",
        prevEl: ".discount-box .swiper-button-prev",
      },
      pagination: {
        el: ".swiper-dscHome .swiper-pagination",
        clickable: true,
      },
    });

    let swiperVideo = new Swiper(".swiper-video", {
      slidesPerView: 4,
      slidesPerGroup: 3,
      spaceBetween: 12,
      Video: {
        autoplay: true,
      },
      navigation: {
        nextEl: ".swiper-video .swiper-pagination .swiper-button-next",
        prevEl: ".swiper-video .swiper-pagination .swiper-button-prev",
      },
      pagination: {
        el: ".swiper-video .swiper-pagination",
        clickable: true,
      },
    });

    //  let swiperTeam = new Swiper(".swiper-team", {
    //   slidesPerView: 1,
    //   slidesPerGroup: 1,
    //   spaceBetween: 0,
    //   allowTouchMove: true, // có thể vuốt
    //   loop: true,
    // });
  },
};

let Ultis = {
  maxMinuteNoti: 720, // 12h

  setNotiExpired() {
    localStorage.setItem("localNotiExpired", Date.now());
  },

  checkNotiExpired() {
    const now = Date.now();
    const time = Number(localStorage.getItem("localNotiExpired"));

    // 👉 Chưa từng đóng notification → hiển thị
    if (!time) {
      $(".td-wrapper").addClass("active-noti");
      return false;
    }

    // 👉 Hết hạn (12h) → hiển thị lại
    if (now - time >= this.maxMinuteNoti * 60000) {
      $(".td-wrapper").addClass("active-noti");
      return false;
    }

    return true;
  },
};
var Home = {
  options: {},
  init: function (o) {
    let me = this;
    if (o) me.options = $.extend(me.options, o);
    ConceptDetail.init();
  },
};

var ConceptDetail = {
  init: function () {
    let me = this;
    me.initConcept();
    me.actionScrollbyClick();
  },

  initConcept: function () {
    $(".item-con-detail").each(function () {
      var $item = $(this);

      // Lấy conceptId
      var conceptId = $item.data("conceptid");

      // ❗ Bỏ qua nếu không có conceptId
      if (!conceptId) return;
      var $leftItem = $("#wraptLeftConcept-" + conceptId);
      var $box = $("#ccBox-wraptConcept-" + conceptId);
      // ❗ Nếu không tìm thấy box thì bỏ qua
      if (!$leftItem.length || !$box.length) return;
      // ===== COUNT =====
      var count = Number($leftItem.attr("data-count")) || 0;
      count++;
      $leftItem.attr("data-count", count).find(".count").text(count);
      // ===== MOVE CONTENT =====
      $item.appendTo($box);
    });
  },

  actionScrollbyClick: function () {
    // set height cho content-right
    function calHeightConcept() {
      let hConcept = $(".concept-web .concept-left").innerHeight();
      $(".concept-web .content-right").css("max-height", hConcept);
    }

    calHeightConcept();
    $(window).on("resize", calHeightConcept);

    // click filter
    $(".concept-filter")
      .off("click")
      .on("click", function (e) {
        e.preventDefault();

        let conceptId = $(this).data("concept");
        let $container = $("#content-tab-1");

        // active
        $(".concept-filter").removeClass("active");
        $(this).addClass("active");

        // 🔥 TÌM PHẦN TỬ CHÍNH XÁC THEO CẤU TRÚC HTML CỦA BẠN
        // Thay đổi selector này nếu cần để tìm đúng phần tử
        let $target = $container
          .find(
            `#wraptConcept-${conceptId}, .concept-info[data-conceptId="${conceptId}"]`
          )
          .first();

        if (!$target.length) return;

        // 🔥 TÍNH TOÁN VỊ TRÍ CHÍNH XÁC
        let scrollTop =
          $target.offset().top -
          $container.offset().top +
          $container.scrollTop() -
          45;

        $container.stop().animate({ scrollTop: scrollTop }, 300);
      });
  },
};

function initPage() {
  const windowW = $(window).width();
  Ultis.checkNotiExpired();
  $(".close-noti")
    .off("click")
    .on("click", function () {
      $(".td-wrapper").removeClass("active-noti");
      Ultis.setNotiExpired();
      requestAnimationFrame(updateHeaderOffset);
    });

  // Mobile only
  if (windowW <= 800) {
    $(".td-header .src-btn")
      .off("click")
      .on("click", function () {
        $(this).closest(".td-header").toggleClass("expanded");
      });
  }
}

function createHeaderOffsetSync() {
  const $wrapper = $(".td-wrapper");
  const $header = $wrapper.find(".td-header");
  const $noti = $wrapper.find(".noti-page");
  const $menuSticky = $(".tagBox");

  function updateOffset() {
    const wWidth = window.innerWidth;

    const headerHeight = $header.outerHeight(true);
    let notiHeight = 0;

    if ($wrapper.hasClass("active-noti") && $noti.length) {
      notiHeight = $noti.outerHeight(true);
    }

    const totalHeight = headerHeight + notiHeight;

    if (wWidth <= 800) {
      $wrapper.css("padding-top", totalHeight + "px");
    } else {
      $wrapper.css("padding-top", "");
    }

    $menuSticky.css("--headerHeight", totalHeight + "px");
  }

  return updateOffset;
}

// 👉 Init
$(document).ready(function () {
  App.common();
  App.home();

  const updateHeaderOffset = createHeaderOffsetSync();
  // first paint
  requestAnimationFrame(updateHeaderOffset);
  // scroll
  window.addEventListener("scroll", updateHeaderOffset);
  // resize (throttle bằng RAF)
  let resizeRAF = null;
  window.addEventListener("resize", () => {
    if (resizeRAF) return;

    resizeRAF = requestAnimationFrame(() => {
      updateHeaderOffset();
      resizeRAF = null;
    });
  });
});
