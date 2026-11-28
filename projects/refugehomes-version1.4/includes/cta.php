<?php
$s = settings();
// A page can choose a different photo, e.g. the About page, whose banner already uses about.jpg
[$ctaImg, $ctaAlt] = $ctaPhoto ?? ['photos/about', 'A bright meeting room with a wooden table and sash windows'];
?>
<section class="cta-section">
  <div class="container">
    <div class="cta-card reveal">
      <div class="cta-copy">
        <p class="eyebrow">Let's talk</p>
        <h2 class="h2">Thinking about letting, selling or investing?</h2>
        <p class="lead">Tell us about your property and your goals. We'll give you straight, practical advice — no pressure and no obligation.</p>
        <div class="btn-row">
          <a class="btn btn-primary" href="contact.php">Book a consultation <?= icon('arrow-right', 16) ?></a>
          <a class="btn btn-outline" href="<?= h(tel($s['phone'])) ?>"><?= icon('phone', 16) ?> <?= h($s['phone']) ?></a>
        </div>
      </div>
      <div class="cta-media">
        <img <?= img_attrs('assets/img/' . $ctaImg . '.jpg', '(max-width: 860px) 100vw, 560px') ?> alt="<?= h($ctaAlt) ?>" width="2000" height="1125" loading="lazy">
      </div>
    </div>
  </div>
</section>
