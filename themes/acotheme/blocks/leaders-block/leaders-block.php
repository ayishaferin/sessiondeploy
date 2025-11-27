<?php

$blockID = $block['id'];
$anchor = 'construction-block' . $blockID;
$class_name = '';

if (!empty($block['className'])) {
    $class_name = $block['className'];
}

if (!empty($block['anchor'])) {
    $anchor = $block['anchor'];
}


$section11 = get_field('section11', $blockID);


if (isset($section11) && !empty($section11)) :


$members = $section11['section11images'] ?? [];

?>

<section class="section8">
  <div class="container">
    <div class="text8">

      <?php if (!empty($section11['section11head1'])): ?>
        <h3><?php echo ($section11['section11head1']); ?></h3>
      <?php endif; ?>

      <?php if (!empty($section11['section11head2'])): ?>
        <p><?php echo ($section11['section11head2']); ?></p>
      <?php endif; ?>

    </div>
  </div>
</section>


<?php if (!empty($members)): ?>
<section class="team-section">
  <div class="container">
    <div class="carousel-container">
      <div class="carousel-wrapper">
        <div class="carousel-track" id="carouselTrack">

          <?php foreach ($members as $item): 
            $image = $item['slide2image1'] ?? '';
            $name  = $item['slide2text1'] ?? '';
            $role  = $item['slide2text2'] ?? '';
          ?>
            <div class="team-card">

              <?php if (!empty($image['url'])): ?>
                <img src="<?php echo esc_url($image['url']); ?>" 
                     alt="<?php echo esc_attr($image['alt'] ?? 'Team Member'); ?>">
              <?php endif; ?>

              <div class="info">
                <?php if (!empty($name)): ?>
                  <h3><?php echo esc_html($name); ?></h3>
                <?php endif; ?>

                <?php if (!empty($role)): ?>
                  <p><?php echo esc_html($role); ?></p>
                <?php endif; ?>
              </div>

            </div>
          <?php endforeach; ?>

        </div>
      </div>
    </div>
  </div>

  <div class="carousel-controls">
    <button class="carousel-btn prev" id="prevBtn" aria-label="Previous">
      <svg viewBox="0 0 24 24" fill="none">
        <path d="M19 12H5M5 12L12 5M5 12L12 19" stroke-linecap="round" stroke-linejoin="round"/>
      </svg>
    </button>

    <button class="carousel-btn next" id="nextBtn" aria-label="Next">
      <svg viewBox="0 0 24 24" fill="none">
        <path d="M5 12H19M19 12L12 5M19 12L12 19" stroke-linecap="round" stroke-linejoin="round"/>
      </svg>
    </button>
  </div>

</section>
<?php endif; ?>

<?php endif;?>
