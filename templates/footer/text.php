<div class="hv-footer">
    <div class="footer-content widthCT">
        <div class="footer-left">
            <div class="if-left">
                <a href="/" class="" title="Quán Nhậu Tự Do">
                    <div class="hv-box">
                        <div class="hv-heading oswald fs-3 ls-1">HuyVu</div>
                        <div class="sub-heading orbi-700 fs-5 ls-2">Studio</div>
                    </div>
                </a>
            </div>
            <div class="col" id='link'>
                <ul>
                    <?php
                    if (has_nav_menu('footer-nav')) {
                        wp_nav_menu([
                            'theme_location' => 'footer-nav',
                            'container'      => false,     // Loại bỏ thẻ div bao quanh menu
                            'items_wrap'     => '%3$s',    // Loại bỏ thẻ ul bao quanh (vì bạn đã có thẻ ul bên ngoài)
                            'fallback_cb'    => false,
                        ]);
                    }
                    ?>
                </ul>
            </div>
        </div>
        <div class="footer-right">
            <div class="infoBox">
                <div class="phone mb-3">
                    <h3 class="mb-1  titl-600">Hotline</h3>
                    <span class="dark-yellow titl-500">0339393993939</span>
                </div>
                <div class="email">
                    <h3 class="mb-1 titl-600">Email</h3>
                    <span class="dark-yellow titl-500">huyvustudio@gmail.com</span>
                </div>
            </div>
            <div class="creBox">
                <div class="list-social">

                    <a href="https://www.facebook.com/QuanNhauTuDo" data-typeint="1" target="_blank" rel="nofollow" class="social-link fb">
                        <span class="icn"></span>
                    </a>

                    <a href="https://www.tiktok.com/@quannhautudo" data-typeint="4" target="_blank" rel="nofollow" class="social-link tiktok">
                        <span class="icn"></span>
                    </a>

                    <a href="https://www.instagram.com/quannhautudo/" data-typeint="3" target="_blank" rel="nofollow" class="social-link ig">
                        <span class="icn"></span>
                    </a>

                    <a href="https://www.youtube.com/@quannhautudo" data-typeint="5" target="_blank" rel="nofollow" class="social-link yt">
                        <span class="icn"></span>
                    </a>

                </div>
                <div class="titl-600">© 2026 HuyVu Studio </div>
            </div>
        </div>
        <a href="javascript:;" class="scrollTop">
            <svg width="48" height="48" viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg">
                <circle cx="24" cy="24" r="24" fill="#143d25"></circle>
                <path d="M24 36V20" stroke="#ffffff" stroke-width="2" stroke-miterlimit="10"></path>
                <path d="M18 26L24 20L30 26" stroke="#ffffff" stroke-width="2" stroke-miterlimit="10" stroke-linecap="square"></path>
                <path d="M14 15H34" stroke="#ffffff" stroke-width="2" stroke-miterlimit="10" stroke-linecap="square"></path>
            </svg>
        </a>
    </div>
</div>
<script>
    jQuery(document).ready(function() {
        jQuery('.scrollTop').on('click', function(e) {
            e.preventDefault();

            jQuery('html, body').animate({
                scrollTop: 0
            }, 600);
        });
    });
</script>