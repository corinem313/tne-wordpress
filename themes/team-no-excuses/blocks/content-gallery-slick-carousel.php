<?php
/**
 * Block Name: Gallery Slick Carousel
 *
 * Gallery carousel using the Slick Carousel library
 */

 $gallery = get_field('gallery');
 $lightbox = get_field('lightbox') == 1 ? 'true' : 'false';
 $infinite = get_field('infinite') == 1 ? 'true' : 'false';
 $centerMode = get_field('center_mode') == 1 ? 'true' : 'false';
 $arrows = get_field('arrows') == 1 ? 'true' : 'false';
 $dots = get_field('dots') == 1 ? 'true' : 'false';
 $slidesToShow = get_field('slides_per_row') ?: 3;
 $autoPlay = get_field('autoplay') == 1 ? 'true' : 'false';
 $additionalSettings = get_field('additional_settings');

 ?>
<?php if( $gallery ): ?>
<div class="crnm-gallery-carousel">
  <?php foreach( $gallery as $image ): ?>
      <div>
        <?php if($lightbox == 'true'): ?>
          <a class="venobox-links" data-gall="veno-carousel" href="<?php echo esc_url($image['url']); ?>">
          <?php endif ?>
            <img src="<?php echo esc_url($image['url']); ?>" alt="<?php echo esc_attr($image['alt']); ?>" />
          <?php if($lightbox == 'true'): ?>
          </a>
        <?php endif ?>
      </div>
  <?php endforeach; ?>
</div>
<?php endif; ?>

<script>
  jQuery(document).ready(function(){
    jQuery('.crnm-gallery-carousel').slick({
      autoplay: <?php echo $autoPlay ?>,
      arrows: <?php echo $arrows ?>,
      dots: <?php echo $dots ?>,
      centerMode: <?php echo $centerMode ?>,
      infinite: <?php echo $infinite ?>,
      speed: 300,
      slidesToShow: <?php echo $slidesToShow ?>,
      adaptiveHeight: false,
      <?php if( !empty($additionalSettings) ): ?>
        <?php echo $additionalSettings ?>
      <?php endif; ?>});
  });
</script>