	
  
  
  <?php if (!is_front_page() || is_page_template('/templates/home.php')) { ?>
		<div class="contact-section">
			<div class="container">
				<div class="wrap-section">
					<?php if (!empty(get_field('top_call', 'option') || get_field('ext_no', 'option'))) { ?>
						<p><?php _e('Call :', 'acodez'); ?> <a href="tel:<?php echo get_field('top_call', 'option'); ?>"><?php echo get_field('top_call', 'option'); ?></a>, <?php echo get_field('ext_no', 'option'); ?></p>
					<?php } ?>
					<?php if (!empty(get_field('top_mail', 'option'))) { ?>
						<p><?php _e('Email :', 'acodez'); ?><a href="mailto:<?php echo get_field('top_mail', 'option'); ?>"> <?php echo get_field('top_mail', 'option'); ?></a></p>
					<?php } ?>
					<div class="polygon"><img src="<?php echo get_template_directory_uri(); ?>/images/contact-section/Polygon.svg" alt=""></div>
				</div>
			</div>
		</div>
	<?php } ?>
  <?php $footer = get_field('footer', 'option'); ?>
  <?php $footerimage=$footer['footerimage']?>
  <footer class="footer">
    <div class="footer-container">

      <!-- Left Logo and Text -->
       
      <div class="footer-col company-info">
        <img src="<?php echo $footerimage['url']?>" alt="YRK Infra Logo" class="logo">
        <p class="tagline"><?php echo $footer['footerimagetext'] ?></p>
        
<?php 
$socialicons = get_field('socialicons', 'option'); 
if( !empty($socialicons['social']) ): ?>
  <div class="social-icons">
    <?php foreach( $socialicons['social'] as $item ): 
      $icon = $item['socialtext'];   // Font Awesome class, e.g., "fab fa-facebook-f"
      $url  = $item['socialurl'];     // Social media URL
    ?>
      <a href="<?php echo esc_url($url); ?>" target="_blank" rel="noopener">
        <i class="<?php echo esc_attr($icon); ?>"></i>
      </a>
    <?php endforeach; ?>
  </div>
<?php endif; ?>

      </div>

      <!-- Company Links -->
      <div class="footer-col">
        <h4><?php echo $footer['footertext1'] ?></h4>
        <?php echo wp_nav_menu(array('theme_location' => 'footer_menu_1'));?>
        <!-- <ul>
          <li><a href="#">About Us</a></li>
          <li><a href="#">Services</a></li>
          <li><a href="#">Projects</a></li>
          <li><a href="#">Careers</a></li>
        </ul> -->
      </div>

      <!-- Quick Links -->
      <div class="footer-col">
        <h4><?php echo $footer['footertext2'] ?></h4>
         <?php echo wp_nav_menu(array('theme_location' => 'footer_menu_2'));?>
        <!-- <ul>
          <li><a href="#">Testimonials</a></li>
          <li><a href="#">Leadership</a></li>
          <li><a href="#">Contact</a></li>
          <li><a href="#">Terms & Conditions</a></li>
        </ul> -->
      </div>

      <!-- Support -->
      <div class="footer-col">
        <h4><?php echo $footer['footertext3'] ?></h4>
         <?php echo wp_nav_menu(array('theme_location' => 'footer_menu_3'));?>
        <!-- <ul>
          <li><a href="#">Getting started</a></li>
          <li><a href="#">Help center</a></li>
          <li><a href="#">Report a bug</a></li>
          <li><a href="#">Chat support</a></li>
        </ul> -->
      </div>

      <!-- Contact -->
      <div class="footer-col contact">
        <h4><?php echo $footer['footertext4'] ?></h4>
        <ul>
          <li><i class="fa-solid fa-envelope"></i><?php echo $footer['footertext7'] ?></li>
          <li><i class="fa-solid fa-phone"></i><?php echo $footer['footertext8'] ?></li>
          <li><i class="fa-solid fa-location-dot"></i> <?php echo $footer['footertext9'] ?></li>
        </ul>
      </div>
    </div>

    <div class="footer-bottom">
      <p><?php echo $footer['footertext5'] ?></p>
    </div>
  </footer>

  


	<?php wp_footer(); ?>
	<?php if (get_field('custom_javascripts', 'option') != '') {

		echo get_field('custom_javascripts', 'option');
	} ?>
	</div>
	</body>

</html>