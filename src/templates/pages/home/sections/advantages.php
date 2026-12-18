<?php
$eyebrow = $args['eyebrow'] ?? '';
$title = $args['title'] ?? '';
$items = $args['items'] ?? [];
$button = $args['button'] ?? null;
if (empty($items)) return;
?>

<section class="advantages">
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
          <span class="number flex-c"><?php echo $index + 1; ?></span>
          <h3 class="title font-22"><?php echo esc_html($item['g']['title'] ?? ''); ?></h3>
          <p class="text"><?php echo nl2br(esc_html($item['g']['text'] ?? '')); ?></p>
        </div>
      <?php endforeach; ?>
    </div>

    <?php if (!empty($button['url']) && !empty($button['title'])): ?>
      <div class="actions mt-lg" data-fade="up">
        <a class="cta gold" href="<?php echo esc_url($button['url']); ?>" target="<?php echo !empty($button['target']) ? esc_attr($button['target']) : '_self'; ?>"><?php echo esc_html($button['title']); ?></a>
      </div>
    <?php endif; ?>
  </div>
</section>
