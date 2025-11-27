<?php
/*
    Template Name: Home 
    */

get_header();
$pageID = get_the_ID();
//wp_enqueue_script('magnificPopup');
wp_enqueue_script('Swiper');

// wp_enqueue_script('magnificPopup');
add_action('wp_footer', 'home_scripts', 25);

function home_scripts()
{ ?>


<?php } ?>


<?php get_footer(); ?>