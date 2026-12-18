<?php
$isAbout = is_page_template('page-about.php');
$about = $isAbout ? get_queried_object_id() : (get_posts([
  'post_type' => 'page',
  'post_status' => 'publish',
  'meta_key' => '_wp_page_template',
  'meta_value' => 'page-about.php',
  'numberposts' => 1,
  'suppress_filters' => false,
  'fields' => 'ids',
])[0] ?? null);
if (!$about || post_password_required($about)) return;

$founder = get_field('page_content', $about)['founder-section'] ?? [];
$photo = $founder['photo'] ?? null;
$profile = $founder['g'] ?? [];
if (empty($profile['name'])) return;

$content = $profile['content'] ?? '';
$link =  get_permalink($about);
?>
<section class="founder">
  <div class="container">
    <?php if ($photo): ?>
      <div class="founder__photo fit-cover" data-fade="up">
        <?php echo wp_get_attachment_image($photo, 'full', false, [
          'loading' => 'lazy',
          'sizes' => '(max-width: 768px) 90vw, (max-width: 1280px) 34vw, 440px',
          'alt' => $profile['name'],
        ]); ?>
      </div>
    <?php endif; ?>
    <div class="founder__info" data-stagger="fadeup">
      <div class="section-heading" data-item>
        <div class="eyebrow">ХТО ВЕДЕ ВАШУ СПРАВУ</div>
        <h2 class="font-48"><?php echo esc_html($profile['name']); ?></h2>
      </div>
      <?php if (!empty($profile['position'])): ?>
        <p class="founder__role" data-item><?php echo esc_html($profile['position']); ?></p>
      <?php endif; ?>
      <?php if ($content): ?>
        <div class="founder__bio" data-item><?php echo wp_kses_post($content); ?></div>
      <?php endif; ?>

      <?php if (!$isAbout): ?>
        <div data-item>
          <a class="cta empty" href="<?php echo esc_url($link); ?>">
            Більше про бюро
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
              <path d="M5 12h14m-6-6 6 6-6 6" />
            </svg>
          </a>
        </div>
      <?php endif; ?>

    </div>
  </div>
</section>