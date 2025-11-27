<?php


$blockID = $block['id'];
$anchor = 'vision-block' . $blockID;
$class_name = '';
if (!empty($block['className'])) {
    $class_name = $block['className'];
}
if (! empty($block['anchor'])) {
    $anchor = $block['anchor'];
} ?>


<?php 
$section5 = get_field('section5',$blockID); 
if( !empty($section5) ): ?>
<section class="section-5">
  <div class="container">
    <?php if( !empty($section5['section5-heading']) ): ?>
      <h1><?php echo ($section5['section5-heading']); ?></h1><br>
    <?php endif; ?>

    <?php if( !empty($section5['section5-para']) ): ?>
      <p><?php echo ($section5['section5-para']); ?></p>
    <?php endif; ?>
  </div>
</section>
<?php endif; ?>


<?php 
$section5 = get_field('section5',$blockID); 
if( !empty($section5) ): ?>
<?php 
  $section6image  = $section5['section6image'] ?? '';
  $section6image2 = $section5['section6image2'] ?? '';
?>
<section class="section-6-wrapper">
  <div class="section-6-container">

    <div class="left-side">
      <?php if( !empty($section6image['url']) ): ?>
        <img src="<?php echo esc_url($section6image['url']); ?>" alt="Mr. Yebu Perli">
      <?php endif; ?>
    </div>

    <div class="right-side">
      <?php if( !empty($section5['section6-para']) ): ?>
        <p class="quote">
          <?php echo ($section5['section6-para']); ?>
        </p>
      <?php endif; ?>

      <?php if( !empty($section5['section6name']) ): ?>
        <h2 class="name"><?php echo esc_html($section5['section6name']); ?></h2>
      <?php endif; ?>

      <?php if( !empty($section5['section6name2']) ): ?>
        <p class="title"><?php echo esc_html($section5['section6name2']); ?></p>
      <?php endif; ?>

      <?php if( !empty($section6image2['url']) ): ?>
        <img src="<?php echo esc_url($section6image2['url']); ?>" alt="quote icon" class="quote-icon">
      <?php endif; ?>
    </div>

  </div>
</section>
<?php endif; ?>
