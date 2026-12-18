<?php
$eyebrow = $args['eyebrow'] ?? '';
$title = $args['title'] ?? '';
$items = $args['items'] ?? [];
if (empty($items)) return;
?>

<section class="approach" data-theme="dark">
  <div class="container">
    <?php if ($eyebrow || $title): ?>
      <div class="section-heading" data-fade="up">
        <?php if ($eyebrow): ?>
          <div class="eyebrow">
            <div class="divider"></div>
            <p><?php echo esc_html($eyebrow); ?></p>
          </div>
        <?php endif; ?>
        <?php if ($title): ?>
          <h2 class="title font-48"><?php echo wp_kses($title, ['br' => []]); ?></h2>
        <?php endif; ?>
      </div>
    <?php endif; ?>

    <div class="grid mt-lg" data-stagger="fadeup">
      <?php foreach ($items as $index => $item): ?>
        <div class="item" data-item>
          <span class="number" aria-hidden="true"><?php printf('%02d', $index + 1); ?></span>
          <div>
            <h3 class="title font-22"><?php echo esc_html($item['title']); ?></h3>
            <p class="text"><?php echo nl2br(esc_html($item['text'])); ?></p>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
