<?php
/**
 * Statement / Text 2-spaltig (Figma: "2 Spalten" – "Not everything is up there.")
 * Links große gelbe Überschrift, rechts unten Text.
 * Felder: headline (textarea, Zeilenumbruch erlaubt), text (wysiwyg)
 */
$headline = get_sub_field('headline');
$text     = get_sub_field('text');
?>
<div class="ab-wrap statement">
  <?php if ($headline): ?>
    <h2 class="statement__headline c-yellow"><?php echo nl2br(esc_html($headline)); ?></h2>
  <?php endif; ?>
  <?php if ($text): ?>
    <div class="statement__text rte"><?php echo wp_kses_post($text); ?></div>
  <?php endif; ?>
</div>
