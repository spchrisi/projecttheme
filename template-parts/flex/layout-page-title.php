<?php
/**
 * Seitentitel (Figma: "Page Title" – ABOVE / BELOW / PEOPLE)
 * Felder: title (text), subtitle (text)
 */
$title    = get_sub_field('title') ?: get_the_title();
$subtitle = get_sub_field('subtitle');
?>
<div class="ab-wrap page-title">
  <h1 class="page-title__title"><?php echo esc_html($title); ?></h1>
  <?php if ($subtitle): ?>
    <p class="page-title__subtitle t-subheading"><?php echo esc_html($subtitle); ?></p>
  <?php endif; ?>
</div>
