<?php
/**
 * Mosaik (Figma: "4 Spalten") – 4er-Raster aus Bild-, Text- und roten Akzent-Kacheln
 * Felder: tiles (repeater: type [image|text|accent|empty], image, text)
 */
$tiles = get_sub_field('tiles') ?: [];
if (empty($tiles)) return;
?>
<div class="mosaic">
  <?php foreach ($tiles as $tile):
    $type = $tile['type'] ?? 'image';
    $img  = $tile['image'] ?? 0;
    $text = $tile['text'] ?? '';
  ?>
    <div class="mosaic__tile mosaic__tile--<?php echo esc_attr($type); ?>">
      <?php if ($type === 'image' && $img): ?>
        <?php echo wp_get_attachment_image($img, 'large', false, [
          'class'    => 'mosaic__image',
          'loading'  => 'lazy',
          'decoding' => 'async',
        ]); ?>
      <?php elseif (($type === 'text' || $type === 'accent') && $text): ?>
        <p class="mosaic__text"><?php echo nl2br(esc_html($text)); ?></p>
      <?php endif; ?>
    </div>
  <?php endforeach; ?>
</div>
