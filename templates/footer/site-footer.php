<footer class="bg-white hv-footer ">
    <div class="widthCT d-flex justify-content-between py-3">
        <div class="left-tap d-flex gap-10 align-items-center">
            <div class="td-logo d-flex jc-ct align-items-center">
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

            <div class="col" id="phone_email">
                <div class="phone mb-3">
                    <h3 class="mb-1  titl-600">Hotline</h3>
                    <span class="dark-yellow titl-500">0339393993939</span>
                </div>
                <div class="email">
                    <h3 class="mb-1 titl-600">Email</h3>
                    <span class="dark-yellow titl-500">huyvustudio@gmail.com</span>
                </div>
            </div>
        </div>
        <div class="right-tap">
            <div class="logo"></div>
            <div class="titl-600">© 2026 HuyVu Studio </div>
        </div>
    </div>
</footer>

