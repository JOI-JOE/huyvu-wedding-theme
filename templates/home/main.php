<div class="td-content__wrapper td-home__wrapper">
  <?php
  $theme_setting_path = get_template_directory() . '/inc/theme-setting.php';
  if (file_exists($theme_setting_path)) {
    $content = include $theme_setting_path;
  }
  ?>
  <?php include get_template_directory() . '/templates/components/loading.php'; ?>

  <section class="td-home__banner bg-white">
    <?php include get_template_directory() . '/templates/components/pre-slide.php'; ?>
  </section>

  <!-- Text Animation -->
  <section class="td-home__bigText-middle">
    <?php include get_template_directory() . '/templates/components/text-animation_1.php'; ?>

    <!-- slide -->
    <div class="widthCT">
      <div class="new-concept">
        <h3 class="heading orbi-500 ls-3">
          <?php echo $content['title_1']; ?>
        </h3>
        <!-- New concept -->
        <?php include get_template_directory() . '/templates/components/new-concept.php'; ?>
      </div>
    </div>
  </section>

  <!-- Highlight -->
  <section class="widthCT">
    <div class="fav-menu">
      <h3 class="heading orbi-500 ls-3">
        <?php echo $content['title_2']; ?>
      </h3>
      <?php include get_template_directory() . '/templates/components/highlight.php'; ?>
    </div>
  </section>

  <!-- List concept in table -->
  <section class="widthCT">
    <?php include get_template_directory() . '/templates/components/concept-table.php'; ?>
  </section>

  <!-- Promotion -->
  <section class="marquee">
    <?php include get_template_directory() . '/templates/components/promotion.php'; ?>
  </section>

  <!-- Slide thông tin SEO -->
  <section class="widthCT">
    <?php include get_template_directory() . '/templates/components/discount.php'; ?>

  </section>

  <section class="mt-3 pt-5 pb-5 bg-white">
    <?php include get_template_directory() . '/templates/components/playlist.php'; ?>
  </section>

  <!-- Following -->
  <section class="hv_following widthCT">
    <div class="p-5">
      <div class="text-center">
        <!-- Follow -->
        <div
          class="d-flex justify-content-center align-items-center gap-3 mb-2">
          <span>Theo dõi <strong>HUYVU STUDIO</strong> trên:</span>

          <a
            href="https://www.facebook.com/Photogaphers?locale=vi_VN"
            target="_blank"
            class="fs-5 text-dark ">
            <i class="fa-brands fa-facebook text-primary"></i>
          </a>

          <a
            href="https://www.tiktok.com/@huyvuweddingstudio"
            target="_blank"
            class="fs-5 text-dark">
            <i class="fa-brands fa-tiktok"></i>
          </a>
        </div>
      </div>
    </div>
  </section>

  <!-- Gioi thieu -->
  <section class="section-usp widthCT">
    <div class="heading">
      <span class="highlight">chọn HuyVu</span>
      <span>Chọn sự an tâm</span>
    </div>

    <!--  -->
    <div class="col rounded bg-green join-group m-2 p-3">
      <div>
        ĐĂNG KÝ NHẬN TIN, <br />
        VOUCHER VỀ TAY
      </div>
      <div class="des">
        Đăng ký để nhận thông tin mới nhất về đĩa mới về sản phẩm, khuyến
        mãi...
      </div>
      <a href="">Zalo</a>
    </div>

    <!-- Cards -->
    <div class="row g-2 mt-3">
      <div class="col-12 col-md-3">
        <div class="bg-pill p-3 h-100 rounded">
          <div>
            <span><i class="fa-solid fa-image mb-2"></i></span> Ghi dấu cá
            nhân
          </div>
        </div>
      </div>

      <div class="col-12 col-md-3">
        <div class="bg-pill p-3 h-100 rounded">
          <div>
            <span><i class="fa-solid fa-image mb-2"></i></span> Ghi dấu cá
            nhân
          </div>
        </div>
      </div>

      <div class="col-12 col-md-3">
        <div class="bg-pill p-3 h-100 rounded">
          <div>
            <span><i class="fa-solid fa-image mb-2"></i></span> Ghi dấu cá
            nhân
          </div>
        </div>
      </div>

      <div class="col-12 col-md-3">
        <div class="bg-pill p-3 h-100 rounded">
          <div>
            <span><i class="fa-solid fa-image mb-2"></i></span> Ghi dấu cá
            nhân
          </div>
        </div>
      </div>
    </div>
  </section>

  <section style="background-color: white; color: black;">
    <div class="text-center">
      <h1>HUYVU WEDDING – LƯU GIỮ KHOẢNH KHẮC, PHONG CÁCH & CẢM XÚC</h1>
    </div>
    <div class="content widthCT p-5">
      <p>
        Tình yêu giúp chúng ta gắn kết. Những khoảnh khắc đẹp giúp ký ức trở nên trọn vẹn.
        Và ngày cưới chính là dấu mốc quan trọng mở ra hành trình mới của hai người.
        Tại HuyVu Wedding, chúng tôi tin rằng mỗi câu chuyện tình yêu đều xứng đáng
        được lưu giữ bằng những hình ảnh chân thật và cảm xúc nhất.
      </p>

      <br>

      <p>
        Khám phá những bộ ảnh cưới được đầu tư chỉn chu từ ý tưởng đến thực hiện,
        nơi ánh sáng, màu sắc và cảm xúc hòa quyện để tạo nên dấu ấn riêng cho từng
        cặp đôi. Dù bạn yêu thích phong cách tự nhiên, nhẹ nhàng, sang trọng hay hiện đại,
        HuyVu Wedding luôn đồng hành để giúp bạn ghi lại những khoảnh khắc đẹp nhất.
      </p>

      <br>

      <p>
        Tại HuyVu Wedding, mỗi bộ ảnh không chỉ là hình ảnh kỷ niệm mà còn là câu chuyện
        được kể bằng cảm xúc. Từ buổi chụp prewedding đến ngày cưới, chúng tôi luôn hướng
        đến sự tự nhiên và chân thật để mỗi bức ảnh đều có ý nghĩa theo năm tháng.
      </p>

      <br>

      <p>
        HuyVu Wedding không chỉ là nơi chụp ảnh cưới – mà còn là nơi giúp dâu rể lưu giữ
        hành trình yêu thương theo cách trọn vẹn nhất. Mỗi sản phẩm đều được thực hiện
        với sự tận tâm trong từng chi tiết để bạn luôn tự tin trong ngày đặc biệt.
      </p>
    </div>

    <div>
      <img src="" alt="">
    </div>
  </section>

  <!-- Location -->
  <?php include get_template_directory() . '/templates/components/location.php'; ?>

</div>