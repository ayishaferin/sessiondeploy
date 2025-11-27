<?php

$blockID = $block['id'];
$anchor = 'count-block' . $blockID;
$class_name = '';

if (!empty($block['className'])) {
    $class_name = $block['className'];
}

if (!empty($block['anchor'])) {
    $anchor = $block['anchor'];
}

$section2 = get_field('section2', $blockID);

// ✅ Only one check added
if (isset($section2) && !empty($section2)) :

$image2 = !empty($section2['image2']) ? $section2['image2'] : '';

?>

<section class="abt">
  <div class="container">
    <div class="main-section">
    
    <!-- Left Section -->
    <div class="left-box">

      <?php if (!empty($image2['url'])): ?>
        <img src="<?php echo $image2['url']; ?>" alt="Building Image">
      <?php endif; ?>
      
      <div class="text-content">

        <?php if (!empty($section2['heading2'])): ?>
          <h2><?php echo $section2['heading2']; ?></h2>
        <?php endif; ?>
        
        <?php if (!empty($section2['left-text2'])): ?>
          <p><?php echo $section2['left-text2']; ?></p>
        <?php endif; ?>
        
        <?php 
        $button2 = $section2['button2'] ?? '';
        
        if ($button2 && !empty($button2['url'])):
          $button_url = $button2['url'];
          $button_title = !empty($button2['title']) ? $button2['title'] : '';
          $button_target = !empty($button2['target']) ? $button2['target'] : '_self';
        ?>
          <a href="<?php echo $button_url; ?>" target="<?php echo $button_target; ?>" class="btn1">
            <?php echo $button_title; ?> →
          </a>
        <?php endif; ?>

      </div>
    </div>
 
    <!-- Right Section -->
    <div class="right-box">

      <?php if (!empty($section2['sec2-right1']) || !empty($section2['sec2-right1-small'])): ?>
        <div class="stat">
          <?php if (!empty($section2['sec2-right1'])): ?>
            <h3><?php echo $section2['sec2-right1']; ?></h3>
          <?php endif; ?>

          <?php if (!empty($section2['sec2-right1-small'])): ?>
            <p><?php echo $section2['sec2-right1-small']; ?></p>
          <?php endif; ?>
        </div>
      <?php endif; ?>

      <?php if (!empty($section2['sec2-right2']) || !empty($section2['sec2-right2-small'])): ?>
        <div class="stat">
          <?php if (!empty($section2['sec2-right2'])): ?>
            <h3><?php echo $section2['sec2-right2']; ?></h3>
          <?php endif; ?>

          <?php if (!empty($section2['sec2-right2-small'])): ?>
            <p><?php echo $section2['sec2-right2-small']; ?></p>
          <?php endif; ?>
        </div>
      <?php endif; ?>

      <?php if (!empty($section2['sec2-right3']) || !empty($section2['sec2-right3-small'])): ?>
        <div class="stat large">
          <?php if (!empty($section2['sec2-right3'])): ?>
            <h3><?php echo $section2['sec2-right3']; ?></h3>
          <?php endif; ?>

          <?php if (!empty($section2['sec2-right3-small'])): ?>
            <p><?php echo $section2['sec2-right3-small']; ?></p>
          <?php endif; ?>
        </div>
      <?php endif; ?>

    </div>
    
    </div>
  </div>
</section>

<?php endif; // end isset section check ?>
