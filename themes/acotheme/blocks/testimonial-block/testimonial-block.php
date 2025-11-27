
<?php
$blockID = $block['id'];
$anchor = !empty($block['anchor']) ? $block['anchor'] : 'construction-block-' . $blockID;
$class_name = $block['className'] ?? '';
?>










<?php $section13=get_field('section13',$blockID)?>
<section class="section101">
 
        <div class="center1">
     <h1><?php echo $section13['section12head1']?> </h1>
     <p><?php echo $section13['section12head2']?></p>
        </div>
</section>

<?php $section13=get_field('section13',$blockID)?>

      <section class="section10">
  <div class="container">
    <div class="left1">
      <h2><?php echo $section13['section13head1']?></h2>
      <p><?php echo $section13['section13head2']?></p>

      <?php if ($section13 && !empty($section13['section13image'])): ?>
        <div class="stats1">
          <div class="avatars">
            <?php foreach ($section13['section13image'] as $item1): 
              $image1 = $item1['section13images']; 
              if ($image1): ?>
                <img src="<?php echo esc_url($image1['url']); ?>" alt="avatar">
              <?php endif; 
            endforeach; ?>
          </div>

      <?php endif; ?>
 


        <!-- Text repeater -->
      <?php if (!empty($section13['section13text'])) : ?>
        <div class="stat-row1">
          <?php foreach ($section13['section13text'] as $text_item) : ?>
            <div class="stat1">
              <h3><?php echo esc_html($text_item['section13text1']); ?></h3>
              <p><?php echo esc_html($text_item['section13text2']); ?></p>
            </div>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>

    </div>
  </div>

    <!-- Right content -->
     <?php if( !empty($section13['testimony']) ) : ?>
  <?php foreach( $section13['testimony'] as $item2 ) : 
    $image5 = $item2['testimonyimage'];
     $image6 = $item2['testimonyimage2'];
    $name5 = $item2['testimonytext1'];
    $location5 = $item2['testimonytext2'];
    $text5 = $item2['testimonytext3'];
  ?>
    <div class="testimonial">
      <div class="user">
        <?php if($image5): ?>
          <img id="user-img" src="<?php echo($image5['url']); ?>" alt="<?php echo ($name5); ?>">
        <?php endif; ?>
        <div>
          <h4 id="user-name"><?php echo ($name5); ?></h4>
          <span id="user-location"><?php  echo ($location5); ?></span>
        </div>
      </div>

      <?php if($image6): ?>
        <img src="<?php echo ($image6['url']); ?>" alt="quote icon" class="quote-icon1">
      <?php endif; ?>


      <p id="user-text">
        <?php echo ($text5); ?>
      </p>
    
  <?php endforeach; ?>
<?php endif; ?> 


      <div class="arrows1">
        <div class="arrow1" id="prev">&#8592;</div>
        <div class="arrow1" id="next">&#8594;</div>
      </div>
    </div>
  </div>
</section>