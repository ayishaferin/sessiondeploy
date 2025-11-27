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

// ❗ Get once — no duplicate
$section4 = get_field('section4', $blockID);

// ❗ Check if section exists
if (isset($section4) && !empty($section4)) :
?>

<section class="construction">
  <div class="container">
    <div class="head">

      <?php if (!empty($section4['main_heading'])): ?>
        <h2><?php echo ($section4['main_heading']); ?></h2>
      <?php endif; ?>

      <?php if (!empty($section4['sub_heading1'])): ?>
        <p><?php echo ($section4['sub_heading1']); ?></p>
      <?php endif; ?>

      <?php if (!empty($section4['sub_heading2'])): ?>
        <p><?php echo ($section4['sub_heading2']); ?></p>
      <?php endif; ?>

    </div>
  </div>
</section>


<?php
// ❗Cards check
if (!empty($section4['section4-cards'])) :
?>

<section class="section4">
  <div class="container">

    <?php foreach ($section4['section4-cards'] as $card): 
      $image = $card['sec4image1'] ?? '';
      $text1 = $card['sec4text1'] ?? '';
      $text2 = $card['sec4text2'] ?? '';
    ?>

      <div class="image-box">
        <div class="image-wrapper">

          <?php if (!empty($image['url'])): ?>
            <img src="<?php echo esc_url($image['url']); ?>" alt="<?php echo esc_attr($text2); ?>">
          <?php endif; ?>

          <?php if (!empty($text1)): ?>
            <div class="overlay">
              <span><?php echo esc_html($text1); ?></span>
            </div>
          <?php endif; ?>

        </div>

        <?php if (!empty($text2)): ?>
          <p class="caption"><?php echo esc_html($text2); ?></p>
        <?php endif; ?>

      </div>

    <?php endforeach; ?>

  </div>
</section>

<?php endif;  ?>
<?php endif;  ?>
