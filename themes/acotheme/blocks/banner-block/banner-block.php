<?php

$blockID = $block['id'];
$anchor = 'three-card-block-' . $blockID;
$class_name = '';

if (!empty($block['className'])) {
    $class_name = $block['className'];
}

if (!empty($block['anchor'])) {
    $anchor = $block['anchor'];
}

$banner_section = get_field('banner_section', $blockID);

// ✅ Only one isset check
if (isset($banner_section) && !empty($banner_section)) :

$banner_image = !empty($banner_section['banner_image']) ? $banner_section['banner_image'] : null;
$banner_image_url = !empty($banner_image['url']) ? $banner_image['url'] : '';

?>

<section class="hero">
  <div class="container">
    <div class="main" style="background-image: url('<?php echo esc_url($banner_image_url); ?>');">
      
      <?php if(!empty($banner_section['banner_title'])): ?>
        <div class="banner">
          <h1><?php echo ($banner_section['banner_title']); ?></h1>
        </div>
      <?php endif; ?>
      
      <?php if(!empty($banner_section['corner_count']) || !empty($banner_section['experience'])): ?>
        <div class="experience-box">
          <?php if(!empty($banner_section['corner_count'])): ?>
            <h1><?php echo ($banner_section['corner_count']); ?></h1>
          <?php endif; ?>
          
          <?php if(!empty($banner_section['experience'])): ?>
            <p><?php echo ($banner_section['experience']); ?></p>
          <?php endif; ?>
        </div>
      <?php endif; ?>
      
    </div>
  </div>
</section>

<?php endif; ?>
