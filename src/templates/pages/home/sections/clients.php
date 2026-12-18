<?php
$eyebrow = $args['eyebrow'] ?? '';
$title = $args['title'] ?? '';
$description = $args['description'] ?? '';
$items = $args['items'] ?? [];
if (empty($items)) return;
?>

<section class="clients">
  <div class="container">
    <?php if ($eyebrow || $title || $description): ?>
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
        <?php if ($description): ?>
          <p class="description font-18"><?php echo nl2br(esc_html($description)); ?></p>
        <?php endif; ?>
      </div>
    <?php endif; ?>

    <div class="grid mt-lg" data-stagger="fadeup">
      <?php foreach ($items as $item): ?>
        <div class="item" data-item>
          <h3 class="title font-22"><?php echo esc_html($item['title']); ?></h3>
          <p class="text"><?php echo nl2br(esc_html($item['text'])); ?></p>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
