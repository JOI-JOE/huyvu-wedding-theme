<?php

/**
 * Wedding Concept Display
 * Hiển thị các concept cưới theo category con của 'wedding'
 */

// Lấy category wedding
$wedding = get_category_by_slug('wedding');

if (!$wedding) {
    echo '<p class="no-concepts">Không tìm thấy category wedding.</p>';
    return;
}

// Lấy tất cả sub-categories của wedding
$sub_categories = get_categories([
    'taxonomy'   => 'category',
    'parent'     => $wedding->term_id,
    'hide_empty' => false,
    'orderby'    => 'name',
    'order'      => 'ASC',
]);

// Kiểm tra nếu không có sub-categories
if (empty($sub_categories)) {
    echo '<p class="no-concepts">Hiện tại chưa có concept nào.</p>';
    return;
}

// Query tất cả posts có highlight + top-concept để đếm tổng
$total_args = [
    'post_type'      => 'post',
    'posts_per_page' => -1,
    'fields'         => 'ids',
    'tax_query'      => [
        'relation' => 'AND',
        [
            'taxonomy' => 'category',
            'field'    => 'slug',
            'terms'    => 'highlight',
        ],
        [
            'taxonomy' => 'category',
            'field'    => 'slug',
            'terms'    => 'top-concept',
        ],
        [
            'taxonomy'         => 'category',
            'field'            => 'slug',
            'terms'            => 'wedding',
            'include_children' => true,
        ],
    ],
];

$total_query = new WP_Query($total_args);
$total_concept_posts = $total_query->found_posts;
wp_reset_postdata();
?>

<div class="concept-web">
    <!-- Left Sidebar -->
    <div class="concept-left">
        <div class="concept-list">
            <h3 class="count-concept orbi-700">
                <?php echo esc_html($total_concept_posts); ?> Concept
            </h3>
        </div>

        <div class="des titl-400 ls-1">
            Huy Vũ Wedding tự hào mang đến sự sáng tạo đa dạng trong từng
            concept cưới, với đội ngũ ekip tận tâm, luôn chăm chút từng chi
            tiết để lưu giữ trọn vẹn những khoảnh khắc ý nghĩa của dâu rể.
        </div>

        <ul class="list-filter-concept">
            <?php
            $visible_index = 0;
            foreach ($sub_categories as $cat):
                // Đếm posts cho từng category
                $cat_count_args = [
                    'post_type'      => 'post',
                    'posts_per_page' => -1,
                    'fields'         => 'ids',
                    'tax_query'      => [
                        'relation' => 'AND',
                        [
                            'taxonomy' => 'category',
                            'field'    => 'term_id',
                            'terms'    => $cat->term_id,
                        ],
                        [
                            'taxonomy' => 'category',
                            'field'    => 'slug',
                            'terms'    => 'highlight',
                        ],
                        [
                            'taxonomy' => 'category',
                            'field'    => 'slug',
                            'terms'    => 'top-concept',
                        ],
                    ],
                ];

                $cat_count_query = new WP_Query($cat_count_args);
                $cat_post_count = $cat_count_query->found_posts;
                wp_reset_postdata();

                // Chỉ hiển thị category có posts
                if ($cat_post_count === 0) continue;
            ?>
                <li>
                    <a href="javascript:void(0);"
                        class="concept-filter <?php echo $visible_index === 0 ? 'active' : ''; ?>"
                        data-concept="<?php echo esc_attr($cat->term_id); ?>"
                        data-count="<?php echo esc_attr($cat_post_count); ?>">

                        <span class="name titl-700">
                            <?php echo esc_html($cat->name); ?>
                        </span>

                        <span class="count titl-700">
                            <?php echo esc_html($cat_post_count); ?>
                        </span>
                    </a>
                </li>
            <?php
                $visible_index++;
            endforeach;
            ?>
        </ul>
    </div>

    <!-- Right Content -->
    <div class="content-right">
        <?php
        $first_visible_tab = true;

        foreach ($sub_categories as $cat):
            // Query posts cho từng category
            $concept_args = [
                'post_type'      => 'post',
                'posts_per_page' => -1,
                'orderby'        => 'date',
                'order'          => 'DESC',
                'tax_query'      => [
                    'relation' => 'AND',
                    [
                        'taxonomy' => 'category',
                        'field'    => 'term_id',
                        'terms'    => $cat->term_id,
                    ],
                    [
                        'taxonomy' => 'category',
                        'field'    => 'slug',
                        'terms'    => 'highlight',
                    ],
                    [
                        'taxonomy' => 'category',
                        'field'    => 'slug',
                        'terms'    => 'top-concept',
                    ],
                ],
            ];

            $concept_query = new WP_Query($concept_args);

            // Skip nếu không có posts
            if (!$concept_query->have_posts()) {
                wp_reset_postdata();
                continue;
            }
        ?>

            <div class="content-tab <?php echo $first_visible_tab ? 'active' : ''; ?>"
                id="content-tab-<?php echo esc_attr($cat->term_id); ?>"
                style="<?php echo !$first_visible_tab ? 'display: none;' : ''; ?>">

                <!-- Concept Box / Label -->
                <div class="concept-box"
                    id="ccBox-wraptConcept-<?php echo esc_attr($cat->term_id); ?>"
                    data-concept="<?php echo esc_attr($cat->term_id); ?>">
                    <div class="label-concept titl-700 fs-4 ls-2">
                        <?php echo esc_html($cat->name); ?>
                    </div>
                </div>

                <!-- Posts Loop -->
                <?php while ($concept_query->have_posts()): $concept_query->the_post();
                    $post_id = get_the_ID();
                ?>

                    <div class="concept-info item-con-detail"
                        data-concept-id="<?php echo esc_attr($cat->term_id); ?>"
                        data-post-id="<?php echo esc_attr($post_id); ?>">

                        <!-- Gallery -->
                        <div class="expanded-gallery"
                            data-concept-info="concept-<?php echo esc_attr($cat->term_id); ?>">

                            <?php
                            // Lấy gallery từ WordPress native
                            $image_ids = [];

                            // Thử lấy từ [gallery] shortcode trước
                            $gallery_data = get_post_gallery($post_id, false);
                            if (!empty($gallery_data['ids'])) {
                                $image_ids = array_slice(explode(',', $gallery_data['ids']), 0, 5);
                            }

                            // Nếu không có, lấy tất cả attachments
                            if (empty($image_ids)) {
                                $attachments = get_posts([
                                    'post_type'      => 'attachment',
                                    'post_mime_type' => 'image',
                                    'posts_per_page' => -1,
                                    'post_parent'    => $post_id,
                                    'orderby'        => 'menu_order',
                                    'order'          => 'ASC'
                                ]);

                                if ($attachments) {
                                    $image_ids = wp_list_pluck($attachments, 'ID');
                                }
                            }

                            // Hiển thị gallery
                            if (!empty($image_ids)):
                                foreach ($image_ids as $image_id):
                                    $image_full = wp_get_attachment_image_url($image_id, 'full');
                                    $image_medium = wp_get_attachment_image_url($image_id, 'medium');
                                    $image_alt = get_post_meta($image_id, '_wp_attachment_image_alt', true);
                                    $image_title = get_the_title($image_id);

                                    if (!$image_full) continue;
                            ?>
                                    <a data-fancybox="concept-<?php echo esc_attr($cat->term_id); ?>"
                                        data-type="image"
                                        href="<?php echo esc_url($image_full); ?>"
                                        class="thumb"
                                        title="<?php echo esc_attr($image_title ?: get_the_title()); ?>">
                                        <img src="<?php echo esc_url($image_medium); ?>"
                                            alt="<?php echo esc_attr($image_alt ?: get_the_title()); ?>"
                                            loading="lazy" />
                                    </a>
                                <?php
                                endforeach;
                            else:
                                // Fallback: Featured image
                                if (has_post_thumbnail($post_id)):
                                    $featured_full = get_the_post_thumbnail_url($post_id, 'full');
                                    $featured_medium = get_the_post_thumbnail_url($post_id, 'medium');
                                ?>
                                    <a data-fancybox="concept-<?php echo esc_attr($cat->term_id); ?>"
                                        data-type="image"
                                        href="<?php echo esc_url($featured_full); ?>"
                                        class="thumb"
                                        title="<?php the_title_attribute(); ?>">
                                        <img src="<?php echo esc_url($featured_medium); ?>"
                                            alt="<?php the_title_attribute(); ?>"
                                            loading="lazy" />
                                    </a>
                            <?php
                                endif;
                            endif;
                            ?>
                        </div>

                        <!-- Post Content -->
                        <div class="concept-total">
                            <h2 class="titl-700 mb-2 fs-5 ls-1">
                                <?php the_title(); ?>
                            </h2>

                            <div class="m-2 hl-text">

                            </div>

                            <div class="type-gr">
                                <div class="note text-trancate titl-400">
                                    <?php
                                    // Custom field hoặc excerpt
                                    $description = get_post_meta($post_id, 'description', true);
                                    echo $description ? wp_kses_post($description) : get_the_excerpt();
                                    ?>
                                </div>
                            </div>

                            <div class="funcsBox mt-2">
                                <a href="<?php the_permalink(); ?>"
                                    class="view-detail orbi-700">
                                    Xem chi tiết
                                </a>
                            </div>
                        </div>
                    </div>

                <?php endwhile; ?>

                <?php wp_reset_postdata(); ?>
            </div>

        <?php
            $first_visible_tab = false;
        endforeach;
        ?>
    </div>
</div>