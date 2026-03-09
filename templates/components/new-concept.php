<?php
// 1. Cấu hình truy vấn bài viết Concept
$args = [
    'post_type'      => 'post',
    'posts_per_page' => 6,
    'tax_query'      => [
        [
            'taxonomy' => 'category',
            'field'    => 'slug',
            'terms'    => ['new-concept'],
            'operator' => 'AND',
        ],
    ],
    'orderby'        => 'date',
    'order'          => 'DESC',
];

$the_query = new WP_Query($args);

// 2. Kiểm tra nếu có bài viết
if ($the_query->have_posts()) : ?>
    <div class="swiper swiper-newconcept">
        <div class="swiper-wrapper list-concept-menu combo-menu">

            <?php while ($the_query->have_posts()) : $the_query->the_post();
                // Lấy ảnh đại diện
                $thumbnail_url = has_post_thumbnail() ? get_the_post_thumbnail_url(get_the_ID(), 'full') : 'https://via.placeholder.com/600x400';
            ?>

                <div class="swiper-slide" data-name="<?php echo esc_attr(get_the_title()); ?>">
                    <div class="card boder-card hover-room-image">
                        <a href="<?php the_permalink(); ?>" class="room-link">
                            <div class="room-image">
                                <img src="<?php echo esc_url($thumbnail_url); ?>"
                                    class="card-img-top text-truncate"
                                    alt="<?php echo esc_attr(get_the_title()); ?>" />
                            </div>

                            <div class="card-body">
                                <h5 class="card-title titl-700"><?php the_title(); ?></h5>
                                <div class="card-text tagline pb-1">
                                    <?php
                                    // Lấy mảng các Tag của bài viết hiện tại
                                    $post_tags = get_the_tags();

                                    if (!empty($post_tags)) {
                                        $first_tag = $post_tags[0];
                                        echo '<span class="sub-title titl-500">' . esc_html($first_tag->name) . '</span>';
                                    }
                                    ?>
                                </div>
                            </div>
                        </a>
                    </div>
                </div>

            <?php endwhile; ?>

        </div>
        <div class="swiper-pagination"></div>
    </div>

    <div class="swiper-button-next">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M6.99997 23C7.26516 23 7.51948 22.8946 7.70697 22.707L17.707 12.707C17.8944 12.5195 17.9998 12.2652 17.9998 12C17.9998 11.7349 17.8944 11.4806 17.707 11.293L7.70697 1.29304C7.51837 1.11088 7.26577 1.01009 7.00357 1.01237C6.74137 1.01465 6.49056 1.11981 6.30515 1.30522C6.11974 1.49063 6.01457 1.74144 6.01229 2.00364C6.01002 2.26584 6.11081 2.51844 6.29297 2.70704L15.586 12L6.29297 21.293C6.15316 21.4329 6.05795 21.6111 6.01939 21.805C5.98082 21.999 6.00062 22.2 6.07629 22.3827C6.15196 22.5654 6.2801 22.7216 6.44451 22.8314C6.60892 22.9413 6.80222 23 6.99997 23Z" fill="white" />
        </svg>
    </div>
    <div class="swiper-button-prev">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M17 23C16.7348 23 16.4805 22.8946 16.293 22.707L6.293 12.707C6.10553 12.5195 6.00021 12.2652 6.00021 12C6.00021 11.7349 6.10553 11.4806 6.293 11.293L16.293 1.29304C16.4816 1.11088 16.7342 1.01009 16.9964 1.01237C17.2586 1.01465 17.5094 1.11981 17.6948 1.30522C17.8802 1.49063 17.9854 1.74144 17.9877 2.00364C17.99 2.26584 17.8892 2.51844 17.707 2.70704L8.414 12L17.707 21.293C17.8468 21.4329 17.942 21.6111 17.9806 21.805C18.0192 21.999 17.9993 22.2 17.9237 22.3827C17.848 22.5654 17.7199 22.7216 17.5555 22.8314C17.391 22.9413 17.1978 23 17 23Z" fill="white" />
        </svg>
    </div>

<?php
    // LUÔN LUÔN gọi hàm này sau khi kết thúc vòng lặp Custom Query
    wp_reset_postdata();
endif;
?>


<script>
    document.addEventListener("DOMContentLoaded", function() {

        if (typeof Swiper === "undefined") {
            console.warn("Swiper not loaded");
            return;
        }

        const swiperElement = document.querySelector(".swiper-newconcept");

        if (swiperElement) {

            const newConceptSwiper = new Swiper(".swiper-newconcept", {

                slidesPerView: 4,
                slidesPerGroup: 4,
                spaceBetween: 25,

                speed: 600, // thay Config.swiper.defaultSpeed nếu không có Config

                navigation: {
                    nextEl: ".new-concept .swiper-button-next",
                    prevEl: ".new-concept .swiper-button-prev",
                },

                pagination: {
                    el: ".swiper-newconcept .swiper-pagination",
                    clickable: true,
                },

                observer: true,
                observeParents: true,
                resizeObserver: true,

                breakpoints: {
                    // Tablet
                    0: {
                        slidesPerView: 2,
                        slidesPerGroup: 2,
                    },
                    // Laptop / Desktop
                    1024: {
                        slidesPerView: 4,
                        slidesPerGroup: 4,
                    }

                }
            });
        }
    });
</script>