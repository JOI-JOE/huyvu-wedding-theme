<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <?php wp_head(); ?>
</head>

<body <?php body_class() ?>>
    <div class="td-wrapper bg-main">
        <!-- header -->
        <?php get_template_part('templates/header/site-header'); ?>