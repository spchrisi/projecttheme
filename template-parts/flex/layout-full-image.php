<?php
/**
 * Vollbild (Figma: "Picture cow" / "Man") – Bild über die ganze Breite
 * Felder: image (ID), caption (text, optional)
 */
$img     = get_sub_field('image');
$caption = get_sub_field('caption');
if (!$img) return;
?>
<figure class="full-image">
  <?php echo wp_get_attachment_image($img, 'extra-large', false, [
    'class'    => 'full-image__img',
    'loading'  => 'lazy',
    'decoding' => 'async',
  ]); ?>
  <?php if ($caption): ?>
    <figcaption class="full-image__caption ab-wrap t-body-small"><?php echo esc_html($caption); ?></figcaption>
  <?php endif; ?>
</figure>
