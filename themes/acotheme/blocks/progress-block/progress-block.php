<?php
$blockID = $block['id'];
$anchor = !empty($block['anchor']) ? $block['anchor'] : 'construction-block-' . $blockID;
$class_name = $block['className'] ?? '';

// Get once
$section8 = get_field('section8', $blockID);

// Main check only once
if (isset($section8) && !empty($section8)) :

$slides = $section8['slide1image'] ?? [];
?>

<section class="panorama-slider-section">
  <div class="container">

    <div class="panorama-header">

      <?php if (!empty($section8['section8head1'])): ?>
        <h2><?php echo ($section8['section8head1']); ?></h2>
      <?php endif; ?>

      <?php if (!empty($section8['section8head2'])): ?>
        <p><?php echo ($section8['section8head2']); ?></p>
      <?php endif; ?>

    </div>

  </div>
</section>


<section class="panorama-slider-section">
  <div class="container">

    <div class="slider-wrapper">
      <div class="inner-slider">

        <?php if (!empty($slides) && is_array($slides)): ?>
          <?php foreach ($slides as $slide): 
            $slide_image = $slide['slide1images'] ?? [];
          ?>
            <?php if (!empty($slide_image['url'])): ?>
              <img src="<?php echo esc_url($slide_image['url']); ?>"
                   alt="<?php echo esc_attr($slide_image['alt'] ?? 'Slider Image'); ?>">
            <?php endif; ?>

          <?php endforeach; ?>
        <?php endif; ?>

      </div>

      <!-- Slider Navigation Buttons -->
      <div class="slider-btns">
        <button class="prev-btn btn" id="pano-prev">
          <svg width="24" height="24" viewBox="0 0 24 24" fill="none">
            <g opacity="0.5">
              <path d="M22 12H2M2 12L11 3M2 12L11 21" stroke="black" stroke-width="2"/>
            </g>
          </svg>
        </button>

        <button class="next-btn btn" id="pano-next">
          <svg width="24" height="24" viewBox="0 0 24 24" fill="none">
            <path d="M2 12H22M22 12L13 3M22 12L13 21" stroke="white" stroke-width="2"/>
          </svg>
        </button>
      </div>

    </div>

  </div>
</section>

<?php endif; // end section check ?>
