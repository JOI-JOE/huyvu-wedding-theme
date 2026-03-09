<?php
$args = [
    'post_type'      => 'post',
    'posts_per_page' => 6,
    'tax_query' => [
        [
            'taxonomy' => 'category',
            'field'    => 'slug',
            'terms'    => ['highlight', 'new-concept'],
            'operator' => 'IN', // OR
        ],
    ],
];

$the_query = new WP_Query($args);

$bigPosts   = []; // gia-dinh
$smallPosts = []; // wedding

if ($the_query->have_posts()) {
    while ($the_query->have_posts()) {
        $the_query->the_post();

        $cats = wp_list_pluck(get_the_category(), 'slug');

        if (in_array('family', $cats) && count($bigPosts) < 2) {
            $bigPosts[] = get_post();
        }

        if (in_array('dress', $cats) && count($smallPosts) < 4) {
            $smallPosts[] = get_post();
        }
    }
}
$smallPostsTop    = array_slice($smallPosts, 0, 2); // 0,1
$smallPostsBottom = array_slice($smallPosts, 2, 2); // 2,3

wp_reset_postdata();
?>
<div class="highlight-concept">
    <!-- HÀNG 1 -->
    <div class="row g-2">
        <!-- Khối lớn -->
        <?php if (!empty($bigPosts[0])) :
            $post_id = $bigPosts[0]->ID;
        ?>
            <div class="col-12 col-md-6"
                data-name="Concept 1"
                data-fancybox
                data-src="#concept_1">
                <div class="card hover-room-image">
                    <a href="<?php echo esc_url(get_permalink($post_id)); ?>" class="room-link">
                        <div class="room-image">
                            <?php
                            if (has_post_thumbnail($post_id)) {
                                echo get_the_post_thumbnail(
                                    $post_id,
                                    'large',
                                    [
                                        'class' => 'card-img-top',
                                        'alt'   => esc_attr(get_the_title($post_id)),
                                    ]
                                );
                            }
                            ?>
                        </div>

                        <div class="card-body">
                            <h5 class="card-title titl-700">
                                <?php echo esc_html(get_the_title($post_id)); ?>
                            </h5>

                            <div class="card-text tagline pb-1">
                                <?php
                                $post_tags = get_the_tags($post_id);
                                if (!empty($post_tags)) {
                                    foreach ($post_tags as $tag) {
                                        echo '<span class="tag-item titl-400">' . esc_html($tag->name) . '</span>';
                                    }
                                }
                                ?>
                            </div>
                        </div>
                    </a>
                </div>
            </div>
        <?php endif; ?>



        <!-- Hai khối nhỏ -->
        <?php foreach ($smallPostsTop as $post) :
            $post_id = $post->ID;
        ?>
            <div class="col-6 col-md-3"
                data-name="Concept 1"
                data-fancybox
                data-src="#concept_1">
                <div class="card hover-room-image">
                    <a href="<?php echo esc_url(get_permalink($post_id)); ?>" class="room-link">
                        <div class="room-image">
                            <?php
                            if (has_post_thumbnail($post_id)) {
                                echo get_the_post_thumbnail(
                                    $post_id,
                                    'medium',
                                    [
                                        'class' => 'card-img-top',
                                        'alt'   => esc_attr(get_the_title($post_id)),
                                    ]
                                );
                            }
                            ?>
                        </div>

                        <div class="card-body">
                            <h5 class="card-title titl-700">
                                <?php echo esc_html(get_the_title($post_id)); ?>
                            </h5>
                            <div class="card-text tagline pb-1">
                                <?php
                                $post_tags = get_the_tags($post_id);
                                if (!empty($post_tags)) {
                                    foreach ($post_tags as $tag) {
                                        echo '<span class="tag-item titl-400">' . esc_html($tag->name) . '</span>';
                                    }
                                }
                                ?>
                            </div>
                        </div>
                    </a>
                </div>
            </div>
        <?php endforeach; ?>

    </div>

    <!-- HÀNG 2 -->
    <div class="row g-2 mt-1"
        data-name="Concept 1"
        data-fancybox
        data-src="#concept_1">
        <!-- Hai khối nhỏ -->
        <?php foreach ($smallPostsBottom as $post) :
            $post_id = $post->ID;
        ?>
            <div class="col-6 col-md-3">
                <div class="card hover-room-image">
                    <a href="<?php echo esc_url(get_permalink($post_id)); ?>" class="room-link">
                        <div class="room-image">
                            <?php
                            if (has_post_thumbnail($post_id)) {
                                echo get_the_post_thumbnail(
                                    $post_id,
                                    'medium',
                                    [
                                        'class' => 'card-img-top',
                                        'alt'   => esc_attr(get_the_title($post_id)),
                                    ]
                                );
                            }
                            ?>
                        </div>

                        <div class="card-body">
                            <h5 class="card-title titl-700">
                                <?php echo esc_html(get_the_title($post_id)); ?>
                            </h5>
                            <div class="card-text tagline pb-1">
                                <?php
                                $post_tags = get_the_tags($post_id);
                                if (!empty($post_tags)) {
                                    foreach ($post_tags as $tag) {
                                        echo '<span class="tag-item titl-400">' . esc_html($tag->name) . '</span>';
                                    }
                                }
                                ?>
                            </div>
                        </div>
                    </a>
                </div>
            </div>
        <?php endforeach; ?>


        <!-- Khối lớn -->
        <?php if (!empty($bigPosts[1])) :
            $post_id = $bigPosts[1]->ID;
        ?>
            <div class="col-12 col-md-6"
                data-name="Concept 1"
                data-fancybox
                data-src="#concept_1">
                <div class="card hover-room-image">
                    <a href="<?php echo esc_url(get_permalink($post_id)); ?>" class="room-link">
                        <div class="room-image">
                            <?php
                            if (has_post_thumbnail($post_id)) {
                                echo get_the_post_thumbnail(
                                    $post_id,
                                    'large',
                                    [
                                        'class' => 'card-img-top',
                                        'alt'   => esc_attr(get_the_title($post_id)),
                                    ]
                                );
                            }
                            ?>
                        </div>

                        <div class="card-body">
                            <h5 class="card-title titl-700">
                                <?php echo esc_html(get_the_title($post_id)); ?>
                            </h5>

                            <div class="card-text tagline pb-1">
                                <?php
                                $post_tags = get_the_tags($post_id);
                                if (!empty($post_tags)) {
                                    foreach ($post_tags as $tag) {
                                        echo '<span class="tag-item titl-400">' . esc_html($tag->name) . '</span>';
                                    }
                                }
                                ?>
                            </div>
                        </div>
                    </a>
                </div>
            </div>
        <?php endif; ?>

    </div>
</div>
<?php wp_reset_postdata(); ?>