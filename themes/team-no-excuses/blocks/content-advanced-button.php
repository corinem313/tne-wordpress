<?php
/**
 * Block Name: Advanced Button
 *
 * Advanced button block with custom settings
 */
$text = get_field('text');
$css_classes = get_field('css_classes');
$wrapper_css_classes = get_field('wrapper_css_classes');

 ?>
<div class="wp-block-buttons is-layout-flex wp-block-buttons-is-layout-flex">
  <div class="advanced-button <?php echo $wrapper_css_classes; ?>">
    <a 
      class="wp-block-button__link has-base-color has-text-color has-link-color wp-element-button <?php echo $css_classes; ?>" 
      <?php
      if( have_rows('custom_attributes') ):
        while( have_rows('custom_attributes') ) : the_row();
            $key = get_sub_field('key');
            $value = get_sub_field('value');
            echo $key . '="' . $value . '" ';
        endwhile;
      endif;
      ?>
      ><?php echo $text ?></a>
  </div>
</div>