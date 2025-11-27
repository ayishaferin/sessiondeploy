<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<!-- Google Fonts -->
<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700&display=swap" rel="stylesheet">

<!-- Font Awesome -->

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<?php wp_head(); ?>


</head>

<body <?php body_class(); ?>>
  

<?php
$header = (get_field('header','option'));
$headerimage = $header['headerimage'];  
?>

<section class="section1">
<header>
  <div class="container">

    <?php if( !empty($headerimage) && !empty($headerimage['url']) ): ?>
  <div class="logo">
    <img src="<?php echo esc_url($headerimage['url']); ?>" alt="<?php echo esc_attr($headerimage['alt'] ?? 'YRK Infra Logo'); ?>">
  </div>
<?php endif; ?>


    <div class="menu-icon" id="menu-icon">☰</div>

    <nav>
      <?php echo wp_nav_menu(array('theme_location' => 'header_menu'));?>
      <!-- <ul>
        <li><a href="">Home</a></li>
        <li><a href="#">About Us</a></li>
        <li><a href="#">Our Works</a></li>
        <li><a href="#">Real Estate</a></li>
        <li><a href="#">Careers</a></li>
      </ul> -->
    </nav>

    

<?php $btn21 = get_field('headerbutton', 'option'); ?>

<?php $btn21 = $header['headerbutton']; ?>

<?php if( !empty($btn21) && !empty($btn21['url']) ): ?>
  <a href="<?php echo esc_url($btn21['url']); ?>"
     target="<?php echo esc_attr($btn21['target'] ?: '_self'); ?>"
     class="cnt-button">
     <?php echo esc_html($btn21['title']); ?>
  </a>
<?php endif; ?>



  </div>
</header>
</section>
