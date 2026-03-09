<?php get_header(); ?>

<div class="newsDetail-wrapper">
    <?php if (have_posts()) : while (have_posts()) : the_post(); ?>
            <?php get_template_part('templates/collection/post'); ?>
    <?php endwhile;
    endif; ?>
</div>

<?php get_footer(); ?>