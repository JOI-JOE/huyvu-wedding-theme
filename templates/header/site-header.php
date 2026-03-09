<?php
$args = array(
  'posts_per_page' => 1,
  'category_name'    => 'uu-dai',
  'tag'            => 'promotion',
  'post_status'      => 'publish',
);

$custom_posts = get_posts($args);

if (!empty($custom_posts)) {
  $post_item = $custom_posts[0];
  $p_link    = get_permalink($post_item->ID);
  $p_title   = get_the_title($post_item->ID);
} else {
  // Giá trị mặc định nếu không tìm thấy bài nào
  $p_link    = '#';
  $p_title   = 'Thông tin đang cập nhật';
}
?>
<div class="td-header border-bottom bg-active">
  <div class="noti-page">
    <?php if (!empty($custom_posts)) :  ?>

    <?php endif; ?>
    <a
      href="<?php echo esc_url($p_link); ?>"
      target="_blank"
      class="text-link orbi-700 ls-2 text-truncate">
      <?php echo esc_html($p_title); ?>
    </a>
  </div>

  <div class="header-content">
    <a href="javascript:;" class="src-btn">
      <i></i>
      <i></i>
      <i></i>
    </a>

    <a
      href="/"
      class="td-logo d-flex align-items-center"
      title="HuyVu Studio">
      <div class="hv-box">
        <div class="hv-heading oswald fs-3 ls-3">HuyVu</div>
        <div class="sub-heading orbi-700 fs-5 ls-2">Studio</div>
      </div>
    </a>



    <div class="list-content-inside">
      <ul class="list-link">
        <?php
        if (has_nav_menu('top-nav')) {
          wp_nav_menu([
            'theme_location' => 'top-nav',
            'container'      => false,     // Loại bỏ thẻ div bao quanh menu
            'items_wrap'     => '%3$s',    // Loại bỏ thẻ ul bao quanh (vì bạn đã có thẻ ul bên ngoài)
            'fallback_cb'    => false,
          ]);
        }
        ?>
      </ul>
    </div>
    <a
      href="#popup-booking-atc" data-fancybox
      class="bookingPopup titl-700 ls-2"
      title="đặt bàn">
      <span><i class="fa-solid fa-calendar-days"></i></span>
    </a>
  </div>
</div>

<div class="fancybox-stage" id="popup-booking-atc">
  <div class="PopUp-detail">
    <div class="popup-detail-content">
      <div class="content-pop">
        <div class="galleryBox">
          <div class="swiper swiper-gallery swiper-preview">
            <div class="swiper-wrapper">
              <div class="swiper-slide">
                <div class="images-content">
                  <img class="img-background" src="https://i.pinimg.com/1200x/86/a5/d4/86a5d49c142e9e5704c9e86678e42d10.jpg" alt="" class="img-background">
                </div>
              </div>
              <div class="swiper-slide">
                <div class="images-content">
                  <img class="img-background" src="https://i.pinimg.com/1200x/71/ab/9e/71ab9ed067abcefe836c96302cc2881a.jpg" alt="" class="img-background">
                </div>
              </div>
            </div>
            <span class=" swiper-notification" aria-live="assertive" aria-atomic="true"></span>
          </div>
          <div class="paginationBox">
            <div class="icon">
              <svg width="10" height="10" viewBox="0 0 10 10" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M5 3.75H0.625C0.25 3.75 0 4 0 4.375V9.375C0 9.75 0.25 10 0.625 10H5C5.375 10 5.625 9.75 5.625 9.375V4.375C5.625 4 5.375 3.75 5 3.75Z" fill="white"></path>
                <path d="M6.875 1.875H1.875V3.125H6.25V8.125H7.5V2.5C7.5 2.125 7.25 1.875 6.875 1.875Z" fill="white"></path>
                <path d="M8.75 0H3.75V1.25H8.125V6.25H9.375V0.625C9.375 0.25 9.125 0 8.75 0Z" fill="white"></path>
              </svg>
            </div>
            <div class="swiper-pagination swiper-pagination-fraction"><span class="swiper-pagination-current">0</span> / <span class="swiper-pagination-total">0</span></div>
          </div>
        </div>
        <div class="popup-booking-content">
          <div class="content-pop">
            <div class="booking-detail">
              <div class="booking-detail__content">
                <div class="heading_detail">Đặt lịch</div>
                <div class="form-box">
                  <div class="label-form">Thông tin của bạn</div>
                  <div class="form-input" id="chk-name">
                    <input type="text" class="input-booking" id="txtFullname" placeholder="Tên của bạn">
                    <div class="warning"></div>
                  </div>
                  <div class="form-input" id="chk-phone">
                    <input type="number" onkeypress="return /[0-9]/i.test(event.key)" class="input-booking" id="txtPhone" placeholder="Số điện thoại">
                    <div class="warning"></div>
                  </div>
                </div>
                <div class="form-box">
                  <div class="label-form">Thông tin đặt lịch</div>
                  <!--                            add active de open select-->
                  <div id="chk-res" class="form-input">
                    <div class="select-booking select-branch" id="boxRes">

                      <a href="javascript:;" class="dropdown-btn">
                        <span class="value" id="txtResName">Lựa chọn cơ sở</span>
                        <input type="hidden" id="txtResId" value="">
                        <span class="icn">
                          <svg width="16" height="17" viewBox="0 0 16 17" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M7.99992 11.5C7.73472 11.4999 7.48041 11.3945 7.29292 11.207L3.29292 7.20696C3.11076 7.01836 3.00997 6.76575 3.01224 6.50356C3.01452 6.24136 3.11969 5.99055 3.3051 5.80514C3.49051 5.61973 3.74132 5.51456 4.00352 5.51228C4.26571 5.51001 4.51832 5.6108 4.70692 5.79296L7.99992 9.08596L11.2929 5.79296C11.3852 5.69745 11.4955 5.62127 11.6175 5.56886C11.7395 5.51645 11.8707 5.48886 12.0035 5.48771C12.1363 5.48655 12.268 5.51186 12.3909 5.56214C12.5138 5.61242 12.6254 5.68667 12.7193 5.78056C12.8132 5.87446 12.8875 5.98611 12.9377 6.10901C12.988 6.2319 13.0133 6.36358 13.0122 6.49636C13.011 6.62914 12.9834 6.76036 12.931 6.88236C12.8786 7.00437 12.8024 7.11471 12.7069 7.20696L8.70692 11.207C8.51943 11.3945 8.26511 11.4999 7.99992 11.5Z" fill="#666666"></path>
                          </svg>
                        </span>
                      </a>
                      <div class="droplist-ct" id="droplist-ct-res">
                        <div class="droplist-content">
                          <ul class="ct-pick" id="lstRes">

                            <li class="ddl-resid-17" data-resname="201 Nguyễn Tuân">
                              <a href="javascript:;" class="slt-btn res-change" data-resid="17">
                                201 Nguyễn Tuân &nbsp; -&nbsp; Thanh Xuân</a>
                            </li>

                            <li class="ddl-resid-18" data-resname="Vinhomes Smart City">
                              <a href="javascript:;" class="slt-btn res-change" data-resid="18">
                                Vinhomes Smart City &nbsp; -&nbsp; Vinsmart</a>
                            </li>

                            <li class="ddl-resid-18" data-resname="Vinhomes Smart City">
                              <a href="javascript:;" class="slt-btn res-change" data-resid="18">
                                Vinhomes Smart City &nbsp; -&nbsp; Vinsmart</a>
                            </li>

                            <li class="ddl-resid-18" data-resname="Vinhomes Smart City">
                              <a href="javascript:;" class="slt-btn res-change" data-resid="18">
                                Vinhomes Smart City &nbsp; -&nbsp; Vinsmart</a>
                            </li>

                            <li class="ddl-resid-18" data-resname="Vinhomes Smart City">
                              <a href="javascript:;" class="slt-btn res-change" data-resid="18">
                                Vinhomes Smart City &nbsp; -&nbsp; Vinsmart</a>
                            </li>

                          </ul>
                        </div>
                      </div>

                    </div>
                    <div class="warning"></div>
                  </div>
                  <textarea name="" id="txtNote" class="note-book" placeholder="Ghi chú"></textarea>
                </div>
                <div class="funcsBox popup">
                  <a href="javascript:;" class="open-popup-close open-fancy-warning" id="close-popup" style="">Đóng</a>
                  <a href="javascript:;" class="book-now jsSubmitBooking">ĐẶT LỊCH NGAY</a>
                  <a href="javascript:;" class="btn-book-now-loading btn-loading" style="display: none;">ĐẶT BÀN NGAY</a>
                </div>
              </div>
              <!-- <div class="booking-detail__footer">
                                <svg width="550" height="6" viewBox="0 0 550 6" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <g clip-path="url(#clip0_120_2710)">
                                        <path d="M0 0V6H4.23685C4.23685 4.20233 5.80885 2.74708 7.75074 2.74708C9.69263 2.74708 11.2646 4.20233 11.2646 6H15.8461C15.8461 4.20233 17.4182 2.74708 19.36 2.74708C21.3019 2.74708 22.8739 4.20233 22.8739 6H27.4554C27.4554 4.20233 29.0275 2.74708 30.9693 2.74708C32.9112 2.74708 34.4832 4.20233 34.4832 6H39.0647C39.0647 4.20233 40.6367 2.74708 42.5786 2.74708C44.5205 2.74708 46.0925 4.20233 46.0925 6H50.674C50.674 4.20233 52.246 2.74708 54.1879 2.74708C56.1298 2.74708 57.7018 4.20233 57.7018 6H62.2833C62.2833 4.20233 63.8553 2.74708 65.7972 2.74708C67.7391 2.74708 69.3111 4.20233 69.3111 6H73.8926C73.8926 4.20233 75.4646 2.74708 77.4065 2.74708C79.3484 2.74708 80.9204 4.20233 80.9204 6H85.5019C85.5019 4.20233 87.0739 2.74708 89.0158 2.74708C90.9577 2.74708 92.5297 4.20233 92.5297 6H97.1112C97.1112 4.20233 98.6832 2.74708 100.625 2.74708C102.567 2.74708 104.139 4.20233 104.139 6H108.721C108.721 4.20233 110.293 2.74708 112.234 2.74708C114.176 2.74708 115.748 4.20233 115.748 6H120.33C120.33 4.20233 121.902 2.74708 123.844 2.74708C125.786 2.74708 127.358 4.20233 127.358 6H131.939C131.939 4.20233 133.511 2.74708 135.453 2.74708C137.395 2.74708 138.967 4.20233 138.967 6H143.548C143.548 4.20233 145.12 2.74708 147.062 2.74708C149.004 2.74708 150.576 4.20233 150.576 6H155.158C155.158 4.20233 156.73 2.74708 158.672 2.74708C160.614 2.74708 162.186 4.20233 162.186 6H166.767C166.767 4.20233 168.339 2.74708 170.281 2.74708C172.223 2.74708 173.795 4.20233 173.795 6H178.376C178.376 4.20233 179.948 2.74708 181.89 2.74708C183.832 2.74708 185.404 4.20233 185.404 6H189.986C189.986 4.20233 191.558 2.74708 193.5 2.74708C195.441 2.74708 197.013 4.20233 197.013 6H201.595C201.595 4.20233 203.167 2.74708 205.109 2.74708C207.051 2.74708 208.623 4.20233 208.623 6H213.204C213.204 4.20233 214.776 2.74708 216.718 2.74708C218.66 2.74708 220.232 4.20233 220.232 6H224.814C224.814 4.20233 226.386 2.74708 228.327 2.74708C230.269 2.74708 231.841 4.20233 231.841 6H236.423C236.423 4.20233 237.995 2.74708 239.937 2.74708C241.879 2.74708 243.451 4.20233 243.451 6H248.032C248.032 4.20233 249.604 2.74708 251.546 2.74708C253.488 2.74708 255.06 4.20233 255.06 6H259.641C259.641 4.20233 261.213 2.74708 263.155 2.74708C265.097 2.74708 266.669 4.20233 266.669 6H271.251C271.251 4.20233 272.823 2.74708 274.765 2.74708C276.707 2.74708 278.279 4.20233 278.279 6H282.86C282.86 4.20233 284.432 2.74708 286.374 2.74708C288.316 2.74708 289.888 4.20233 289.888 6H294.469C294.469 4.20233 296.041 2.74708 297.983 2.74708C299.925 2.74708 301.497 4.20233 301.497 6H306.079C306.079 4.20233 307.651 2.74708 309.592 2.74708C311.534 2.74708 313.106 4.20233 313.106 6H317.688C317.688 4.20233 319.26 2.74708 321.202 2.74708C323.144 2.74708 324.716 4.20233 324.716 6H329.297C329.297 4.20233 330.869 2.74708 332.811 2.74708C334.753 2.74708 336.325 4.20233 336.325 6H340.906C340.906 4.20233 342.479 2.74708 344.42 2.74708C346.362 2.74708 347.934 4.20233 347.934 6H352.516C352.516 4.20233 354.088 2.74708 356.03 2.74708C357.972 2.74708 359.544 4.20233 359.544 6H364.125C364.125 4.20233 365.697 2.74708 367.639 2.74708C369.581 2.74708 371.153 4.20233 371.153 6H375.734C375.734 4.20233 377.306 2.74708 379.248 2.74708C381.19 2.74708 382.762 4.20233 382.762 6H387.344C387.344 4.20233 388.916 2.74708 390.858 2.74708C392.799 2.74708 394.371 4.20233 394.371 6H398.953C398.953 4.20233 400.525 2.74708 402.467 2.74708C404.409 2.74708 405.981 4.20233 405.981 6H410.562C410.562 4.20233 412.134 2.74708 414.076 2.74708C416.018 2.74708 417.59 4.20233 417.59 6H422.172C422.172 4.20233 423.744 2.74708 425.685 2.74708C427.627 2.74708 429.199 4.20233 429.199 6H433.781C433.781 4.20233 435.353 2.74708 437.295 2.74708C439.237 2.74708 440.809 4.20233 440.809 6H445.39C445.39 4.20233 446.962 2.74708 448.904 2.74708C450.846 2.74708 452.418 4.20233 452.418 6H457C457 4.20233 458.572 2.74708 460.513 2.74708C462.455 2.74708 464.027 4.20233 464.027 6H468.609C468.609 4.20233 470.181 2.74708 472.123 2.74708C474.065 2.74708 475.637 4.20233 475.637 6H480.218C480.218 4.20233 481.79 2.74708 483.732 2.74708C485.674 2.74708 487.246 4.20233 487.246 6H491.827C491.827 4.20233 493.399 2.74708 495.341 2.74708C497.283 2.74708 498.855 4.20233 498.855 6H503.437C503.437 4.20233 505.009 2.74708 506.951 2.74708C508.892 2.74708 510.464 4.20233 510.464 6H515.046C515.046 4.20233 516.618 2.74708 518.56 2.74708C520.502 2.74708 522.074 4.20233 522.074 6H526.655C526.655 4.20233 528.227 2.74708 530.169 2.74708C532.111 2.74708 533.683 4.20233 533.683 6H538.265C538.265 4.20233 539.837 2.74708 541.778 2.74708C543.72 2.74708 545.292 4.20233 545.292 6H550V0H0Z" fill="white"></path>
                                    </g>
                                    <defs>
                                        <clipPath id="clip0_120_2710">
                                            <rect width="550" height="6" fill="white"></rect>
                                        </clipPath>
                                    </defs>
                                </svg>
                            </div> -->
            </div>
          </div>
        </div>
        <!-- <button type="button" data-fancybox-close="" class="fancybox-button fancybox-close-small" title="Close"><svg xmlns="http://www.w3.org/2000/svg" version="1" viewBox="0 0 24 24">
                        <path d="M13 12l5-5-1-1-5 5-5-5-1 1 5 5-5 5 1 1 5-5 5 5 1-1z"></path>
                    </svg>
                </button> -->
      </div>

    </div>
  </div>
</div>

<script>
  document.addEventListener("DOMContentLoaded", function() {

    const highlightElement = document.querySelector(".swiper-preview");

    if (highlightElement) {
      const highlightSwiper = new Swiper(".swiper-preview", {
        autoplay: {
          delay: 4000,
          disableOnInteraction: true,
        },

        slidesPerView: 1,
        slidesPerGroup: 1,
        speed: 600,

        pagination: {
          el: ".paginationBox .swiper-pagination",
          type: "fraction",
          clickable: true,
        }
      });
    }

  });
</script>