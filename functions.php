<?php
// ------------------------------------------------ 
// 1. Register Menu 
function huyvuy_studio_menus()
{
  $locations = [
    'top-nav' => 'Top Navigation Menu',
    'footer-nav' => 'Footer Navigation Menu',
    'primary' => 'Primary Menu',
    'footer'  => 'Footer Menu',
  ];
  register_nav_menus($locations);
}
add_action('init', 'huyvuy_studio_menus');
// 2. Add class cho thẻ <li> (underline-hover)
add_filter('nav_menu_css_class', function ($classes, $item, $args) {
  if (isset($args->theme_location) && $args->theme_location === 'top-nav') {
    $classes[] = 'underline-hover';
  }
  return $classes;
}, 10, 3);

// 3. Add class cho thẻ <a> (link-nav titl-700 ls-2)
add_filter('nav_menu_link_attributes', function ($atts, $item, $args) {
  if (isset($args->theme_location) && $args->theme_location === 'top-nav') {
    $atts['class'] = 'link-nav titl-700 ls-2';
  }
  return $atts;
}, 10, 3);

add_filter('nav_menu_link_attributes', function ($atts, $item, $args) {
  if (isset($args->theme_location) && $args->theme_location === 'footer-nav') {
    $atts['class'] = 'footer-nav titl-700 ls-2 text-dark py-1';
  }
  return $atts;
}, 10, 3);

add_filter('nav_menu_css_class', function ($classes, $item, $args) {
  if (isset($args->theme_location) && $args->theme_location === 'footer-nav') {
    $classes[] = 'm-2';
  }
  return $classes;
}, 10, 3);

// 
function create_news_post_type()
{
  register_post_type(
    "bai-viet", // post type key (dùng trong code, không hiển thị ra ngoài)
    array(
      'labels' => array(
        'name' => __('Bài viết'),          // tên hiển thị trong admin
        'singular_name' => __('Bài viết')  // tên số ít
      ),
      'public' => true,                    // cho phép hiển thị ra ngoài
      'has_archive' => true,               // có trang archive (danh sách)
      'rewrite' => array('slug' => 'bai-viet'), // slug URL ngoài
      'supports' => array('title', 'editor', 'thumbnail') // hỗ trợ các field
    )
  );
}
add_action('init', 'create_news_post_type');

function create_concept_type()
{
  register_post_type(
    "bo-suu-tap", // post type key (dùng trong code, không hiển thị ra ngoài)
    array(
      'labels' => array(
        'name' => __('Bộ sưu tập'),          // tên hiển thị trong admin
        'singular_name' => __('bộ sưu tập')  // tên số ít
      ),
      'public' => true,                    // cho phép hiển thị ra ngoài
      'has_archive' => true,               // có trang archive (danh sách)
      'rewrite' => array('slug' => 'bo_suu_tap'), // slug URL ngoài
      'supports' => array('title', 'editor', 'thumbnail') // hỗ trợ các field
    )
  );
}
add_action('init', 'create_concept_type');




// ------------------------------------------------ 
function huyvuy_studio_styles()
{
  /* ================= CSS ================= */
  wp_enqueue_style(
    'bootstrap-style',
    get_template_directory_uri() . '/assets/css/bootstrap.min.css'
  );
  wp_enqueue_style(
    'font-awesome',
    'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css'
  );
  wp_enqueue_style(
    'swiper-css',
    'https://cdn.jsdelivr.net/npm/swiper@12/swiper-bundle.min.css',
    [],
    '12.0.0'
  );
  wp_enqueue_style(
    'base-style',
    get_template_directory_uri() . '/assets/css/base.css'
  );
  wp_enqueue_style(
    'main-style',
    get_template_directory_uri() . '/assets/css/main.css'
  );
  wp_enqueue_style(
    'layout-style',
    get_template_directory_uri() . '/assets/css/layout.css'
  );
  wp_enqueue_style(
    'components-style',
    get_template_directory_uri() . '/assets/css/components.css'
  );
  wp_enqueue_style(
    'page-style',
    get_template_directory_uri() . '/assets/css/page.css'
  );
  wp_enqueue_style(
    'splitting-style',
    get_template_directory_uri() . '/assets/css/splitting.css'
  );

  wp_enqueue_style(
    'splitting-cells-style',
    get_template_directory_uri() . '/assets/css/splitting-cells.css'
  );

  wp_enqueue_style(
    'fonts-style',
    get_template_directory_uri() . '/assets/css/font.css'
  );

  wp_enqueue_style(
    'swiper-css',
    'https://cdn.jsdelivr.net/npm/swiper@12/swiper-bundle.min.css'
  );

  wp_enqueue_style(
    'fancybox-css',
    'https://cdn.jsdelivr.net/npm/@fancyapps/ui@6.1/dist/fancybox/fancybox.css'
  );
}
add_action('wp_enqueue_scripts', 'huyvuy_studio_styles');

function huyvuy_studio_scripts()
{
  /* ================= JS ================= */
  // jQuery (core WP)
  wp_enqueue_script('jquery');

  // Bootstrap
  wp_enqueue_script(
    'bootstrap-script',
    'https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js',
    ['jquery'],
    '5.3.8',
    true
  );

  // Swiper
  wp_enqueue_script(
    'swiper',
    'https://cdn.jsdelivr.net/npm/swiper@12/swiper-bundle.min.js',
  );

  // FancyBox
  wp_enqueue_script(
    'fancybox',
    'https://cdn.jsdelivr.net/npm/@fancyapps/ui@6.1/dist/fancybox/fancybox.umd.js',
    ['imagesloaded'],
    '6.1',
    true
  );

  // GSAP
  wp_enqueue_script(
    'gsap',
    get_template_directory_uri() . '/assets/js/gsap.js',
    [],
    null,
    true
  );

  // ScrollTrigger
  wp_enqueue_script(
    'scrolltrigger',
    get_template_directory_uri() . '/assets/js/ScrollTrigger.js',
    ['gsap'],
    null,
    true
  );

  // Splitting
  wp_enqueue_script(
    'splitting',
    get_template_directory_uri() . '/assets/js/splitting.js',
    [],
    null,
    true
  );

  // Main
  wp_enqueue_script(
    'main-script',
    get_template_directory_uri() . '/assets/js/main.js',
    ['jquery', 'gsap'],
    null,
    true
  );
}
add_action('wp_enqueue_scripts', 'huyvuy_studio_scripts');
