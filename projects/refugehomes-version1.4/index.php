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
  <div class="container">
    <div class="hero-grid">
      <div class="hero-copy reveal">
        <p class="eyebrow">Refugehomes Ltd &middot; Built on trust</p>
        <h1 class="display">Homes built<br>on <em>trust.</em></h1>
        <div class="btn-row hero-actions">
          <a class="btn btn-primary" href="contact.php?enquiry=Partnering%20with%20Refuge%20Homes">Partner with us <?= icon('arrow-right', 16) ?></a>
          <a class="btn btn-outline" href="rentals.php">Find your next home</a>
        </div>
      </div>
      <p class="hero-aside reveal">We work with landlords and investors to create and manage quality homes that meet residents' needs while supporting their property and investment goals.</p>
    </div>
  </div>
  <figure class="hero-media reveal">
    <img <?= img_attrs('assets/img/photos/hero.jpg', '100vw') ?> alt="A row of white stucco terraced houses on a tree-lined street" width="1500" height="844" fetchpriority="high">
  </figure>
  <div class="container">
    <?php if ($heroStats): ?>
      <ul class="stats" aria-label="Refuge Homes in numbers">
        <?php foreach ($heroStats as $i => [$value, $label]): ?>
          <li class="stat reveal">
            <span class="stat-label"><?= h($label) ?></span>
            <strong class="stat-value"><?= h($value) ?></strong>
          </li>
        <?php endforeach; ?>
      </ul>
    <?php endif; ?>
  </div>
</section>

<!-- Why we exist -->
<section class="section why">
  <div class="container split">
    <div class="reveal">
      <p class="eyebrow">Why we exist</p>
      <h2 class="h2">More Than Properties.<br><em>It's About People.</em></h2>
    </div>
    <div class="reveal">
      <p class="why-lead">Everyone deserves a comfortable, decent place to call home.</p>
      <div class="prose">
        <p>As homeownership becomes less accessible, renting should still offer quality, comfort and a sense of belonging.</p>
        <p>That's why we partner with landlords and investors to bring more homes into our care, improve residential accommodation and support the people who live in it.</p>
      </div>
      <a class="link-arrow" href="about.php">Discover our story <?= icon('arrow-up-right', 16) ?></a>
    </div>
  </div>
</section>

<!-- Who we serve -->
<section class="section">
  <div class="container">
    <div class="section-head">
      <div>
        <p class="eyebrow">Who we serve</p>
        <h2 class="h2 h2-wide">Different priorities.<br><span class="accent">One thoughtful approach.</span></h2>
      </div>
      <div class="section-aside">
        <p>Every property has people behind it. We listen, understand and tailor our approach.</p>
        <a class="link-arrow" href="services.php">Our approach <?= icon('arrow-right', 16) ?></a>
      </div>
    </div>
    <?php
    $serve = [
        ['rentals.php', 'Residents', 'Quality homes, respectful management and a rental experience built around comfort and care.', 'Find your next home', 'photos/lettings', 'A bright open-plan living room and kitchen'],
        ['services.php#guaranteed-rent', 'Landlords', 'Predictable guaranteed income and responsible management shaped around your property goals.', 'Guaranteed rent', 'photos/guaranteed-rent', 'A landlord relaxing at home, checking his phone'],
        ['services.php#investment', 'Investors', 'Thoughtful opportunities to acquire, improve and create lasting value through residential property.', 'Investment &amp; refurbishment', 'photos/investment', 'Tradespeople fitting a new floor during a refurbishment'],
    ];
    ?>
    <div class="offer reveal" data-tabs>
      <div class="offer-card">
        <div class="offer-panels">
          <?php foreach ($serve as $i => [$href, $name, $line, $cta]): ?>
            <div class="offer-item<?= $i === 0 ? ' is-active' : '' ?>" id="serve-<?= $i ?>" role="tabpanel" aria-labelledby="serve-tab-<?= $i ?>" data-tab-panel>
              <span class="offer-num">0<?= $i + 1 ?></span>
              <h3 class="offer-title"><?= $name ?></h3>
              <p><?= $line ?></p>
              <a class="btn btn-primary btn-sm" href="<?= $href ?>"><?= $cta ?> <?= icon('arrow-right', 15) ?></a>
            </div>
          <?php endforeach; ?>
        </div>
        <div class="offer-tabs" role="tablist" aria-label="Who we serve">
          <?php foreach ($serve as $i => [, $name]): ?>
            <button type="button" role="tab" id="serve-tab-<?= $i ?>" aria-controls="serve-<?= $i ?>" aria-selected="<?= $i === 0 ? 'true' : 'false' ?>" data-tab><span>0<?= $i + 1 ?></span> <?= $name ?></button>
          <?php endforeach; ?>
        </div>
      </div>
      <div class="offer-media">
        <?php foreach ($serve as $i => [, , , , $img, $alt]): ?>
          <img class="<?= $i === 0 ? 'is-active' : '' ?>" data-tab-img <?= img_attrs('assets/img/' . $img . '.jpg', '(max-width: 900px) 100vw, 760px') ?> alt="<?= h($alt) ?>" width="1800" height="1013" loading="lazy">
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</section>

<?php if ($featured): ?>
<!-- What we've achieved -->
<section class="section">
  <div class="container">
    <div class="section-head">
      <div>
        <p class="eyebrow">What we've achieved</p>
        <h2 class="h2 h2-wide">Real homes. Real people.<br>Lasting impact.</h2>
      </div>
      <div class="section-aside">
        <p>Selected properties, partnerships and improvements that reflect the homes we create and the value we build.</p>
        <a class="link-arrow" href="properties.php">View full portfolio <?= icon('arrow-right', 16) ?></a>
      </div>
    </div>
    <div class="grid grid-3">
      <?php foreach ($featured as $p) property_card($p, true); ?>
    </div>
  </div>
</section>
<?php endif; ?>

<!-- Client stories -->
<section class="section">
  <div class="container">
    <div class="section-head">
      <div>
        <p class="eyebrow">Client stories</p>
        <h2 class="h2 h2-wide">What people say about<br>working with Refuge Homes.</h2>
      </div>
    </div>
    <div class="quotes">
      <figure class="quote reveal">
        <blockquote>“The home was clean, comfortable and well managed. It genuinely felt like somewhere I could settle.”</blockquote>
        <figcaption><strong>Resident</strong></figcaption>
      </figure>
      <figure class="quote reveal">
        <blockquote>“Refuge Homes made the process straightforward and gave me confidence that my property was being looked after properly.”</blockquote>
        <figcaption><strong>Landlord</strong></figcaption>
      </figure>
      <figure class="quote reveal">
        <blockquote>“What stood out was the balance between commercial discipline and a genuine commitment to creating better homes.”</blockquote>
        <figcaption><strong>Investor</strong></figcaption>
      </figure>
    </div>
  </div>
</section>

<?php require __DIR__ . '/includes/cta.php'; ?>

<?php listing_modals(); ?>
<?php require __DIR__ . '/includes/footer.php'; ?>
