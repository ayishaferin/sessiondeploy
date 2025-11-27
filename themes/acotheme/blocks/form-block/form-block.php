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


$section15 = get_field('section15', $blockID);

if (isset($section15) && !empty($section15)) :

$section15image = $section15['section15image'] ?? '';

?>

<section class="section110">
  <div class="text11">

    <?php if (!empty($section15['section15head1'])): ?>
      <h1><?php echo ($section15['section15head1']); ?></h1>
    <?php endif; ?>

    <?php if (!empty($section15['section15head2'])): ?>
      <h3><?php echo ($section15['section15head2']); ?></h3>
    <?php endif; ?>

  </div>
</section>


<section class="section11">
  <div class="container11">

    <!-- Left side – Image -->
    <div class="left11">
      <?php if (!empty($section15image['url'])): ?>
        <img src="<?php echo esc_url($section15image['url']); ?>" 
             alt="<?php echo esc_attr($section15image['alt'] ?? 'Modern house sketch'); ?>">
      <?php endif; ?>
    </div>

    <!-- Right side – Form -->
    <div class="right11">
      <div class="form-card11">

        <?php if (!empty($section15['section16text1'])): ?>
          <h3><?php echo esc_html($section15['section16text1']); ?></h3>
        <?php endif; ?>

        <?php if (!empty($section15['section16text2'])): ?>
          <p><?php echo esc_html($section15['section16text2']); ?></p>
        <?php endif; ?>

        <?php echo do_shortcode('[contact-form-7 id="f023d06" title="Contact form 1"]'); ?>

      </div>
    </div>

  </div>
</section>

<?php endif;  ?>
