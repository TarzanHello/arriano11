<?php
require_once __DIR__ . '/lib/lib.php';

// Booking page (Patch 14, Dec 2026): the public calendar has been removed by the owner.
// The page now shows only the "best price" promise: the guest sends a Booking screenshot
// on WhatsApp/email and gets 10% off that price. The iCal sync and the admin calendar stay as they are.
$store = load_store();

include __DIR__ . '/partials/header.php';

$pageHero = [
  'title' => t('booking.hero.title'),
  'image' => '/assets/images/gallery/camera_da_letto_wide.jpg',
  'actions' => [
    ['href' => i18n_url('apartment'), 'label' => t('booking.hero.cta_apartment'), 'class' => 'btn ghost'],
    ['href' => i18n_url('contact'),  'label' => t('booking.hero.cta_contact'),  'class' => 'btn secondary'],
  ],
];
include __DIR__ . '/partials/page-hero.php';
?>

<main class="site-main">
  <section class="section-pad section-muted">
    <div class="container">
      <?php include __DIR__ . '/partials/price-match.php'; ?>
    </div>
  </section>
</main>

<?php include __DIR__ . '/partials/footer.php'; ?>
