<?php get_header(); ?>

<div class="widthCT newsDetail-wrapper">
    <?php if (have_posts()) : while (have_posts()) : the_post(); ?>
            <?php get_template_part('templates/post/main'); ?>
    <?php endwhile;
    endif; ?>
</div>

<?php get_footer(); ?>