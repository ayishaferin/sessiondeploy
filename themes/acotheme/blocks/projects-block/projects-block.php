<?php

$blockID = $block['id'];
$anchor = !empty($block['anchor']) ? $block['anchor'] : 'vision-block-' . $blockID;
$class_name = $block['className'] ?? '';

// Get section only once
$section7 = get_field('section7', $blockID);

// One main isset check
if (isset($section7) && !empty($section7)) :
?>

<section class="section7">
  <div class="container">

    <div class="recent-header-text">

      <?php if (!empty($section7['section7-head'])): ?>
        <h2 class="heading"><?php echo ($section7['section7-head']); ?></h2>
      <?php endif; ?>

      <?php if (!empty($section7['section7-head2'])): ?>
        <p class="subheading"><?php echo ($section7['section7-head2']); ?></p>
      <?php endif; ?>

      <!-- Dropdown Section -->
      <div class="dropdown-box-container">

        <?php if (!empty($section7['section17repeater'])): ?>
          <?php foreach ($section7['section17repeater'] as $item): ?>

            <div class="filter-wrapper">

              <div class="filter-button">

                <!-- SVG Left -->
                <?php if (!empty($item['section17svg1'])): ?>
                  <?php echo $item['section17svg1']; ?>
                <?php endif; ?>

                <!-- Text -->
                <span><?php echo esc_html($item['section17text']); ?></span>

                <!-- SVG Right -->
                <?php if (!empty($item['section17svg2'])): ?>
                  <?php echo $item['section17svg2']; ?>
                <?php endif; ?>

              </div>

              <div class="dropdown-menu"></div>

            </div>

          <?php endforeach; ?>
        <?php endif; ?>

      </div> <!-- dropdown-box-container -->

    </div> <!-- header-text -->


    <!-- Project Grid -->
    <?php if (!empty($section7['grid'])): ?>
      <div class="project-grid">

        <?php foreach ($section7['grid'] as $item): 
          $image1    = $item['gridimage1'] ?? '';
          $title1    = $item['gridtext1'] ?? '';
          $client1   = $item['gridtext2'] ?? '';
          $location1 = $item['gridtext3'] ?? '';
          $area1     = $item['gridtext4'] ?? '';
        ?>
          <div class="project-box">

            <div class="project-img">
              <?php if (!empty($image1['url'])): ?>
                <img src="<?php echo esc_url($image1['url']); ?>" 
                     alt="<?php echo esc_attr($image1['alt'] ?? 'Project Image'); ?>">
              <?php endif; ?>
            </div>

            <div class="project-text">
              <?php if (!empty($title1)): ?><h3><?php echo esc_html($title1); ?></h3><?php endif; ?>
              <?php if (!empty($client1)): ?><h4><?php echo esc_html($client1); ?></h4><?php endif; ?>
              <?php if (!empty($location1)): ?><h5><?php echo esc_html($location1); ?></h5><?php endif; ?>
              <hr>
              <?php if (!empty($area1)): ?><p><?php echo esc_html($area1); ?></p><?php endif; ?>
            </div>

          </div>
        <?php endforeach; ?>

      </div>
    <?php endif; ?>


    <!-- Button -->
    <?php 
    if (!empty($section7['section7button'])):
      $btn3 = $section7['section7button'];
      if (!empty($btn3['url']) && !empty($btn3['title'])):
    ?>
        <div class="read-more-btn">
          <a href="<?php echo esc_url($btn3['url']); ?>" target="<?php echo esc_attr($btn3['target'] ?: '_self'); ?>">
            <?php echo esc_html($btn3['title']); ?>
          </a>
        </div>
    <?php 
      endif;
    endif; 
    ?>

  </div>
</section>

<?php endif; ?>
