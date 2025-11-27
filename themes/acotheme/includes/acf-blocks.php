<?php

/**
 * ACF Blocks
 *
 */

add_filter('block_categories_all', function ($categories) {
    // Adding a new category and prepending it to the top.
    array_unshift($categories, array(
        'slug'  => 'yrk-infra',
        'title' => 'Digital Coworker',
    ));

    return $categories;
});

add_action('acf_block_render_template', 'aco_render_acf_preview', 10, 3);

function aco_render_acf_preview($block, $content, $is_preview)
{
    if ($is_preview) {
        if (isset($block['data']['aco_has_preview_image']) && $block['data']['aco_has_preview_image']) :    /* rendering in inserter preview  */
            echo '<img src="' . get_stylesheet_directory_uri() . '/' . dirname($block['render_template']) . '/preview.png" style="width:100%; height:auto;">';
        // get_stylesheet_directory_uri()
        endif;
    }
}

add_action('acf/init', 'my_acf_init');
function my_acf_init()
{

    // 1.Home Banner Block
    acf_register_block_type(array(
        'name' => 'banner-block',
        'title' => __('banner block'),
        'description' => __('Home Page Banner Section with motion effect'),
        'render_template' => 'blocks/banner-block/banner-block.php',
        'category' => 'yrk-infra',
        'icon' => 'cover-image',
        'keywords' => array('Banner', 'home', 'motion'),
        'mode' => 'auto',
        'supports' => [
            'align' => true,
            'mode' => true,
            'anchor' => true,
        ],
        'align' => array('left', 'right', 'full'),
        'enqueue_assets' => function () {
            wp_enqueue_style('home-banner', get_stylesheet_directory_uri() . '/blocks/banner-block/banner-block.css');
            // wp_enqueue_script('home-banner', get_stylesheet_directory_uri() . '/blocks/home-banner/home-banner.js', array('jquery'), '', true);
        },
        'example'           => array(
            'attributes' => array(
                'mode' => 'preview',
                'data' => array(
                    'is_preview' => true,
                    'aco_has_preview_image' => true
                ),
            ),
        ),
    ));
}

//2.count section



    
    acf_register_block_type(array(
        'name' => 'count-block',
        'title' => __('count block'),
        'description' => __('success project details '),
        'render_template' => 'blocks/count-block/count-block.php',
        'category' => 'yrk-infra',
        'icon' => 'chart-line',
        'keywords' => array('count', 'details', 'motion'),
        'mode' => 'auto',
        'supports' => [
            'align' => true,
            'mode' => true,
            'anchor' => true,
        ],
        'align' => array('left', 'right', 'full'),
        'enqueue_assets' => function () {
            wp_enqueue_style('home-banner', get_stylesheet_directory_uri() . '/blocks/banner-block/banner-block.css');
            // wp_enqueue_script('home-banner', get_stylesheet_directory_uri() . '/blocks/home-banner/home-banner.js', array('jquery'), '', true);
        },
        'example'           => array(
            'attributes' => array(
                'mode' => 'preview',
                'data' => array(
                    'is_preview' => true,
                    'aco_has_preview_image' => true
                ),
            ),
        ),
    ));


// 3.construction-block
    
    acf_register_block_type(array(
        'name' => 'construction-block',
        'title' => __('construction-block'),
        'description' => __('details about successfull construction'),
        'render_template' => 'blocks/construction-block/construction-block.php',
        'category' => 'yrk-infra',
        'icon' => 'hammer',
        'keywords' => array('construction', 'details'),
        'mode' => 'auto',
        'supports' => [
            'align' => true,
            'mode' => true,
            'anchor' => true,
        ],
        'align' => array('left', 'right', 'full'),
        'enqueue_assets' => function () {
            wp_enqueue_style('home-banner', get_stylesheet_directory_uri() . '/blocks/construction-block/construction-block.css');
            // wp_enqueue_script('home-banner', get_stylesheet_directory_uri() . '/blocks/home-banner/home-banner.js', array('jquery'), '', true);
        },
        'example'           => array(
            'attributes' => array(
                'mode' => 'preview',
                'data' => array(
                    'is_preview' => true,
                    'aco_has_preview_image' => true
                ),
            ),
        ),
    ));



    // 4.vision-block
    
    acf_register_block_type(array(
        'name' => 'vision-block',
        'title' => __('vision block'),
        'description' => __('About the person who started the company'),
        'render_template' => 'blocks/vision-block/vision-block.php',
        'category' => 'yrk-infra',
        'icon' => 'businessperson',
        'keywords' => array('vision', 'details', 'motion'),
        'mode' => 'auto',
        'supports' => [
            'align' => true,
            'mode' => true,
            'anchor' => true,
        ],
        'align' => array('left', 'right', 'full'),
        'enqueue_assets' => function () {
            wp_enqueue_style('home-banner', get_stylesheet_directory_uri() . '/blocks/vision-block/vision-block.css');
            // wp_enqueue_script('home-banner', get_stylesheet_directory_uri() . '/blocks/home-banner/home-banner.js', array('jquery'), '', true);
        },
        'example'           => array(
            'attributes' => array(
                'mode' => 'preview',
                'data' => array(
                    'is_preview' => true,
                    'aco_has_preview_image' => true
                ),
            ),
        ),
    ));







    // 5.projects-block
    
    acf_register_block_type(array(
        'name' => 'projects-block',
        'title' => __('projects block'),
        'description' => __('Project Details '),
        'render_template' => 'blocks/projects-block/projects-block.php',
        'category' => 'yrk-infra',
        'icon' => 'grid-view',
        'keywords' => array('vision', 'details', 'project'),
        'mode' => 'auto',
        'supports' => [
            'align' => true,
            'mode' => true,
            'anchor' => true,
        ],
        'align' => array('left', 'right', 'full'),
        'enqueue_assets' => function () {
            wp_enqueue_style('home-banner', get_stylesheet_directory_uri() . '/blocks/projects-block/projects-block.css');
            // wp_enqueue_script('home-banner', get_stylesheet_directory_uri() . '/blocks/home-banner/home-banner.js', array('jquery'), '', true);
        },
        'example'           => array(
            'attributes' => array(
                'mode' => 'preview',
                'data' => array(
                    'is_preview' => true,
                    'aco_has_preview_image' => true
                ),
            ),
        ),
    ));



    // 5.progress-block
    
    acf_register_block_type(array(
        'name' => 'progress-block',
        'title' => __('progress block'),
        'description' => __('Progress Through Images'),
        'render_template' => 'blocks/progress-block/progress-block.php',
        'category' => 'yrk-infra',
        'icon' => 'slides',
        'keywords' => array('vision', 'details', 'progress'),
        'mode' => 'auto',
        'supports' => [
            'align' => true,
            'mode' => true,
            'anchor' => true,
        ],
        'align' => array('left', 'right', 'full'),
        'enqueue_assets' => function () {
            wp_enqueue_style('home-banner', get_stylesheet_directory_uri() . '/blocks/progress-block/progress-block.css');
            // wp_enqueue_script('home-banner', get_stylesheet_directory_uri() . '/blocks/home-banner/home-banner.js', array('jquery'), '', true);
        },
        'example'           => array(
            'attributes' => array(
                'mode' => 'preview',
                'data' => array(
                    'is_preview' => true,
                    'aco_has_preview_image' => true
                ),
            ),
        ),
    ));



    // 6.leaders-block
    
    acf_register_block_type(array(
        'name' => 'leaders-block',
        'title' => __('leaders block'),
        'description' => __('Meet the leaders who guide our vision and inspire our work'),
        'render_template' => 'blocks/leaders-block/leaders-block.php',
        'category' => 'yrk-infra',
        'icon' => 'groups',
        'keywords' => array('vision', 'details', 'leaders'),
        'mode' => 'auto',
        'supports' => [
            'align' => true,
            'mode' => true,
            'anchor' => true,
        ],
        'align' => array('left', 'right', 'full'),
        'enqueue_assets' => function () {
            wp_enqueue_style('home-banner', get_stylesheet_directory_uri() . '/blocks/leaders-block/leaders-block.css');
            // wp_enqueue_script('home-banner', get_stylesheet_directory_uri() . '/blocks/home-banner/home-banner.js', array('jquery'), '', true);
        },
        'example'           => array(
            'attributes' => array(
                'mode' => 'preview',
                'data' => array(
                    'is_preview' => true,
                    'aco_has_preview_image' => true
                ),
            ),
        ),
    ));





    // 7.testimonial-block
    
    acf_register_block_type(array(
        'name' => 'testimonial-block',
        'title' => __('testimonial block'),
        'description' => __('Hear what our clients say about working with us'),
        'render_template' => 'blocks/testimonial-block/testimonial-block.php',
        'category' => 'yrk-infra',
        'icon' => 'format-quote',
        'keywords' => array( 'details', 'testimony'),
        'mode' => 'auto',
        'supports' => [
            'align' => true,
            'mode' => true,
            'anchor' => true,
        ],
        'align' => array('left', 'right', 'full'),
        'enqueue_assets' => function () {
            wp_enqueue_style('home-banner', get_stylesheet_directory_uri() . '/blocks/testimonial-block/testimonial-block.css');
            // wp_enqueue_script('home-banner', get_stylesheet_directory_uri() . '/blocks/home-banner/home-banner.js', array('jquery'), '', true);
        },
        'example'           => array(
            'attributes' => array(
                'mode' => 'preview',
                'data' => array(
                    'is_preview' => true,
                    'aco_has_preview_image' => true
                ),
            ),
        ),
    ));



    // 8.form-block
    
    acf_register_block_type(array(
        'name' => 'form-block',
        'title' => __('form block'),
        'description' => __('Get in touch with us through our quick and easy contact form'),
        'render_template' => 'blocks/form-block/form-block.php',
        'category' => 'yrk-infra',
        'icon' => 'feedback',
        'keywords' => array('vision', 'details', 'motion'),
        'mode' => 'auto',
        'supports' => [
            'align' => true,
            'mode' => true,
            'anchor' => true,
        ],
        'align' => array('left', 'right', 'full'),
        'enqueue_assets' => function () {
            wp_enqueue_style('home-banner', get_stylesheet_directory_uri() . '/blocks/form-block/form-block.css');
            // wp_enqueue_script('home-banner', get_stylesheet_directory_uri() . '/blocks/home-banner/home-banner.js', array('jquery'), '', true);
        },
        'example'           => array(
            'attributes' => array(
                'mode' => 'preview',
                'data' => array(
                    'is_preview' => true,
                    'aco_has_preview_image' => true
                ),
            ),
        ),
    ));
