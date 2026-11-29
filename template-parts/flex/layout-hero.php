<?php
/**
 * Partial: Hero
 * ACF-Felder: eyebrow (text), title (text), text (wysiwyg),
 *             image (image id), cta (link array)
 */

$eyebrow = get_sub_field('eyebrow');
$title   = get_sub_field('title');
$text    = get_sub_field('text');
$image   = get_sub_field('image');
$cta     = get_sub_field('cta');

$cta_url    = is_array($cta) && !empty($cta['url']) ? $cta['url'] : '';
$cta_title  = is_array($cta) && !empty($cta['title']) ? $cta['title'] : '';
$cta_target = is_array($cta) && !empty($cta['target']) ? $cta['target'] : '_self';
$cta_rel    = $cta_target === '_blank' ? 'noopener noreferrer' : '';
?>
<div class="hero<?php echo $image ? ' hero--has-image' : ''; ?>">
  <?php if ($image): ?>
    <?php
    echo wp_get_attachment_image($image, 'full', false, [
      'class'    => 'hero__image',
      'loading'  => 'eager',
      'decoding' => 'async',
    ]);
    ?>
  <?php endif; ?>

  <div class="hero__overlay"></div>
  <div class="hero__content">
    <?php if ($eyebrow): ?>
      <p class="hero__eyebrow"><?php echo esc_html($eyebrow); ?></p>
    <?php endif; ?>

    <?php if ($title): ?>
      <h1 class="hero__title"><?php echo esc_html($title); ?></h1>
    <?php endif; ?>

    <?php if ($text): ?>
      <div class="hero__text rte"><?php echo wp_kses_post($text); ?></div>
    <?php endif; ?>

    <?php if ($cta_url): ?>
      <a class="btn btn-primary hero__cta"
         href="<?php echo esc_url($cta_url); ?>"
         target="<?php echo esc_attr($cta_target); ?>"
         rel="<?php echo esc_attr($cta_rel); ?>">
        <?php echo esc_html($cta_title ?: __('Mehr erfahren', 'projecttheme')); ?>
      </a>
    <?php endif; ?>
  </div>
</div>
