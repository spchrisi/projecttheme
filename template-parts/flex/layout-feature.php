<?php
/**
 * Bild + Text (Figma: "Wanderer 2 Spalten")
 * Großes Bild auf einer Seite, gelbe Überschrift + Text unten auf der anderen.
 * Felder: image (ID), headline (text), text (wysiwyg), image_position (left|right)
 */
$img      = get_sub_field('image');
$headline = get_sub_field('headline');
$text     = get_sub_field('text');
$pos      = get_sub_field('image_position') ?: 'left';
?>
<div class="feature feature--image-<?php echo esc_attr($pos); ?>">
  <div class="feature__media">
    <?php if ($img) echo wp_get_attachment_image($img, 'extra-large', false, [
      'class'    => 'feature__image',
      'loading'  => 'lazy',
      'decoding' => 'async',
    ]); ?>
  </div>
  <div class="feature__content">
    <?php if ($headline): ?>
      <h2 class="feature__headline c-yellow"><?php echo esc_html($headline); ?></h2>
    <?php endif; ?>
    <?php if ($text): ?>
      <div class="feature__text t-subheading rte"><?php echo wp_kses_post($text); ?></div>
    <?php endif; ?>
  </div>
</div>
