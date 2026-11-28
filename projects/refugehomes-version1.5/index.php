<?php
require __DIR__ . '/includes/lib.php';
require __DIR__ . '/includes/cards.php';

$active = 'home';
$title = '';
$withListings = true;
$s = settings();
$featured = array_slice(published('properties'), 0, 3);

// Numbers are edited in Admin → Site details → Homepage numbers
$heroStats = [];
for ($i = 1; $i <= 4; $i++) {
    if (($s["hero_stat{$i}_value"] ?? '') !== '') $heroStats[] = [$s["hero_stat{$i}_value"], $s["hero_stat{$i}_label"] ?? ''];
}

require __DIR__ . '/includes/header.php';
?>

<section class="hero">
  <div class="container hero-grid">
    <div class="hero-copy reveal">
      <p class="eyebrow">Refugehomes Ltd &middot; Built on trust</p>
      <h1 class="display">Homes built<br>on <em>trust.</em></h1>
      <p class="lead">We work with landlords and investors to create and manage quality homes that meet residents' needs while supporting their property and investment goals.</p>
      <div class="btn-row hero-actions">
        <a class="btn btn-primary btn-lg" href="contact.php?enquiry=Partnering%20with%20Refuge%20Homes">Partner with us <?= icon('arrow-right', 18) ?></a>
        <a class="btn btn-soft btn-lg" href="rentals.php">Find your next home</a>
      </div>
    </div>
    <figure class="hero-media reveal">
      <img <?= img_attrs('assets/img/photos/hero.jpg', '(max-width: 900px) 100vw, 720px') ?> alt="A row of white stucco terraced houses on a tree-lined street" width="1500" height="844" fetchpriority="high">
    </figure>
  </div>
</section>

<?php if ($heroStats): ?>
<!-- Numbers: a panel that overlaps the bottom of the hero -->
<div class="container hero-bar-wrap">
  <ul class="hero-bar reveal" aria-label="Refuge Homes in numbers">
    <?php foreach ($heroStats as [$value, $label]): ?>
      <li class="stat">
        <strong class="stat-value"><?= h($value) ?></strong>
        <span class="stat-label"><?= h($label) ?></span>
      </li>
    <?php endforeach; ?>
  </ul>
</div>
<?php endif; ?>

<!-- Why we exist -->
<section class="section why">
  <div class="container why-grid">
    <figure class="why-media reveal">
      <img <?= img_attrs('assets/img/photos/sales.jpg', '(max-width: 900px) 100vw, 600px') ?> alt="A detached family home with a lawn and gravel drive" width="1800" height="1013" loading="lazy">
    </figure>
    <div class="reveal">
      <p class="eyebrow">Why we exist</p>
      <h2 class="h2">More Than Properties.<br><em>It's About People.</em></h2>
      <p class="why-lead">Everyone deserves a comfortable, decent place to call home.</p>
      <div class="prose">
        <p>As homeownership becomes less accessible, renting should still offer quality, comfort and a sense of belonging.</p>
        <p>That's why we partner with landlords and investors to bring more homes into our care, improve residential accommodation and support the people who live in it.</p>
      </div>
      <a class="btn btn-primary" href="about.php">Discover our story <?= icon('arrow-up-right', 18) ?></a>
    </div>
  </div>
</section>

<!-- Who we serve -->
<section class="section">
  <div class="container">
    <div class="section-head section-head-center">
      <p class="eyebrow">Who we serve</p>
      <h2 class="h2">Different priorities.<br><span class="accent">One thoughtful approach.</span></h2>
      <p class="lead">Every property has people behind it. We listen, understand and tailor our approach.</p>
    </div>
    <div class="feature-cards">
      <?php
      $serve = [
          ['rentals.php', 'home', 'Residents', 'Quality homes, respectful management and a rental experience built around comfort and care.', 'Find your next home'],
          ['services.php#guaranteed-rent', 'key', 'Landlords', 'Predictable guaranteed income and responsible management shaped around your property goals.', 'Guaranteed rent'],
          ['services.php#investment', 'trending-up', 'Investors', 'Thoughtful opportunities to acquire, improve and create lasting value through residential property.', 'Investment &amp; refurbishment'],
      ];
      foreach ($serve as [$href, $ic, $name, $line, $cta]): ?>
        <a class="feature-card reveal" href="<?= $href ?>">
          <span class="tile-icon"><?= icon($ic, 26) ?></span>
          <h3><?= $name ?></h3>
          <p><?= $line ?></p>
          <span class="feature-go"><?= $cta ?> <?= icon('arrow-right', 16) ?></span>
        </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php if ($featured): ?>
<!-- What we've achieved -->
<section class="section" style="padding-top:0">
  <div class="container">
    <div class="section-head section-head-center">
      <p class="eyebrow">What we've achieved</p>
      <h2 class="h2">Real homes. Real people.<br>Lasting impact.</h2>
      <p class="lead">Selected properties, partnerships and improvements that reflect the homes we create and the value we build.</p>
    </div>
    <div class="grid grid-3">
      <?php foreach ($featured as $p) property_card($p, true); ?>
    </div>
    <div class="center-cta">
      <a class="btn btn-soft" href="properties.php">View full portfolio <?= icon('arrow-right', 18) ?></a>
    </div>
  </div>
</section>
<?php endif; ?>

<!-- Client stories -->
<section class="section section-cream">
  <div class="container">
    <div class="section-head section-head-center">
      <p class="eyebrow">Client stories</p>
      <h2 class="h2">What people say about<br>working with Refuge Homes.</h2>
    </div>
    <div class="quotes">
      <?php
      $quotes = [
          ['Resident', 'photos/lettings', 'The home was clean, comfortable and well managed. It genuinely felt like somewhere I could settle.', 'home'],
          ['Landlord', 'photos/guaranteed-rent', 'Refuge Homes made the process straightforward and gave me confidence that my property was being looked after properly.', 'key'],
          ['Investor', 'photos/investment', 'What stood out was the balance between commercial discipline and a genuine commitment to creating better homes.', 'trending-up'],
      ];
      foreach ($quotes as [$who, $img, $q, $ic]): ?>
        <figure class="quote reveal">
          <img <?= img_attrs('assets/img/' . $img . '.jpg', '(max-width: 900px) 100vw, 400px') ?> alt="" width="1800" height="1013" loading="lazy">
          <figcaption>
            <span class="quote-avatar"><?= icon($ic, 20) ?></span>
            <strong><?= $who ?></strong>
          </figcaption>
          <blockquote>“<?= $q ?>”</blockquote>
        </figure>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php require __DIR__ . '/includes/cta.php'; ?>

<?php listing_modals(); ?>
<?php require __DIR__ . '/includes/footer.php'; ?>
