<?php
/**
 * Bildreihe mit Überschriften (Figma: "Hero A/B" – 3 Bilder mit Titel darüber)
 * Desktop: 3 Spalten · Mobile: wischbarer Slider
 * Felder: items (repeater: title, image, link)
 */
$items = get_sub_field('items') ?: [];
if (empty($items)) return;
?>
<div class="ab-wrap image-row">
  <ul class="image-row__list" role="list">
    <?php foreach ($items as $item):
      $title = $item['title'] ?? '';
      $img   = $item['image'] ?? 0;
      $link  = $item['link'] ?? null;
      $url   = is_array($link) && !empty($link['url']) ? $link['url'] : '';
      $tag   = $url ? 'a' : 'div';
    ?>
      <li class="image-row__item">
        <<?php echo $tag; ?> class="image-row__card"<?php if ($url): ?> href="<?php echo esc_url($url); ?>"<?php if (!empty($link['target'])): ?> target="<?php echo esc_attr($link['target']); ?>"<?php endif; ?><?php endif; ?>>
          <?php if ($title): ?>
            <h2 class="image-row__title t-heading"><?php echo esc_html($title); ?></h2>
          <?php endif; ?>
          <?php if ($img): ?>
            <?php echo wp_get_attachment_image($img, 'large', false, [
              'class'    => 'image-row__image',
              'loading'  => 'lazy',
              'decoding' => 'async',
            ]); ?>
          <?php endif; ?>
        </<?php echo $tag; ?>>
      </li>
    <?php endforeach; ?>
  </ul>
</div>
