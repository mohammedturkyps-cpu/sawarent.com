<?php
require_once __DIR__ . '/../includes/helpers.php';
$prices = pricing_plan();
$p1=(int)$prices['day_1']; $p2=(int)$prices['day_2']; $p3=(int)$prices['day_3']; $p7=(int)$prices['day_7']; $monthly=(int)$prices['monthly'];
$phone1 = setting('company_phone_1', '0599930120');
$wa = preg_replace('/\D+/', '', $phone1); if ($wa !== '' && $wa[0] === '0') { $wa = '970' . substr($wa, 1); }

$page_title = 'Car Rental Ramallah from 79 ILS/day | Sawa Rent Car';
$page_description = 'Looking for car rental in Ramallah? Sawa Rent Car offers clean, air-conditioned cars from 79 ILS/day for daily, weekly, and monthly rent in Ramallah and Al-Bireh with easy WhatsApp booking.';
$page_keywords = 'Car Rental Ramallah, Rent a Car Ramallah, Car Hire Ramallah Palestine, Cheap Car Rental Ramallah, Monthly Car Rental Ramallah, Car Rental Al-Bireh, Sawa Rent Car';
$canonical = abs_url('en/car-rental-ramallah.php');
$breadcrumbLd = json_encode(['@context'=>'https://schema.org','@type'=>'BreadcrumbList','itemListElement'=>[
  ['@type'=>'ListItem','position'=>1,'name'=>'Home','item'=>abs_url('')],
  ['@type'=>'ListItem','position'=>2,'name'=>'Car Rental Ramallah','item'=>$canonical],
]], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
$serviceLd = json_encode(['@context'=>'https://schema.org','@type'=>'Service','name'=>'Car Rental in Ramallah','serviceType'=>'Car Rental','provider'=>['@type'=>'LocalBusiness','name'=>'Sawa Rent Car','url'=>abs_url('')],'areaServed'=>[['@type'=>'City','name'=>'Ramallah'],['@type'=>'City','name'=>'Al-Bireh']],'url'=>$canonical,'description'=>$page_description], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
$schema_markup = $breadcrumbLd . "\n</script>\n<script type=\"application/ld+json\">\n" . $serviceLd;
include __DIR__ . '/../partials/header.php';
?>
<section class="section section-light">
  <div class="section-container seo-wrap">
    <nav aria-label="breadcrumb" class="seo-crumb"><a href="<?= e(abs_url('')) ?>" class="seo-link">Home</a> <span> / </span> <span>Car Rental Ramallah</span></nav>
    <h1 class="seo-h1">Car Rental in Ramallah & Al-Bireh</h1>
    <p class="seo-lead">Looking for a reliable <strong>car rental in Ramallah</strong>? Sawa Rent Car provides clean, air-conditioned cars for <strong>daily, weekly, and monthly rental</strong> in Ramallah and Al-Bireh, Palestine. We make booking simple with fast WhatsApp support and clear prices.</p>
    <p class="seo-lead">Whether you need a car for a short visit, business, or long-term use, we help you choose the right rental period at a competitive rate. Our office is located in <strong>Al-Bireh (Beit Al-Muhasri, beside Jawwal)</strong>, serving Ramallah and nearby areas.</p>

    <div class="seo-actions">
      <a href="https://wa.me/<?= e($wa) ?>" target="_blank" rel="noopener" class="seo-btn seo-btn-wa">Book on WhatsApp</a>
      <a href="<?= e(abs_url('contact.php')) ?>" class="seo-btn seo-btn-primary">Contact Us</a>
      <a href="<?= e(abs_url('')) ?>#booking" class="seo-btn seo-btn-dark">Book Now</a>
    </div>

    <h2 class="seo-h2">Car Rental Prices in Ramallah</h2>
    <div class="seo-table-wrap">
      <table class="seo-table">
        <thead><tr class="seo-th-row"><th class="seo-th">Rental Period</th><th class="seo-th">Price</th><th class="seo-th">Best for</th></tr></thead>
        <tbody>
          <tr><td class="seo-td">1 Day</td><td class="seo-td"><strong><?= $p1 ?> ILS</strong></td><td class="seo-td">Short trips &amp; quick visits</td></tr>
          <tr><td class="seo-td">2 Days</td><td class="seo-td"><strong><?= $p2 ?> ILS</strong></td><td class="seo-td">Weekend use</td></tr>
          <tr><td class="seo-td">3 Days</td><td class="seo-td"><strong><?= $p3 ?> ILS</strong></td><td class="seo-td">Short stays</td></tr>
          <tr><td class="seo-td">1 Week</td><td class="seo-td"><strong><?= $p7 ?> ILS</strong></td><td class="seo-td">Work or weekly use</td></tr>
          <tr><td class="seo-td">1 Month</td><td class="seo-td"><strong><?= $monthly ?> ILS</strong></td><td class="seo-td">Best value for long-term use</td></tr>
        </tbody>
      </table>
    </div>

    <h2 class="seo-h2">Why Choose Sawa Rent Car?</h2>
    <ul class="seo-list">
      <li><strong>Local & convenient:</strong> Serving Ramallah and Al-Bireh from our Al-Bireh location (beside Jawwal).</li>
      <li><strong>Clean, air-conditioned cars:</strong> Ready for comfortable daily driving.</li>
      <li><strong>Transparent pricing:</strong> Daily, weekly, and monthly packages.</li>
      <li><strong>Easy booking:</strong> Reserve quickly by WhatsApp or phone.</li>
      <li><strong>Flexible rental periods:</strong> From 1 day to a full month.</li>
    </ul>

    <h2 class="seo-h2">Car Hire in Ramallah, Palestine</h2>
    <p class="seo-p">If you are searching for <strong>Rent a Car Ramallah</strong>, <strong>Car Hire Ramallah Palestine</strong>, or a <strong>car rental near Al-Bireh</strong>, Sawa Rent Car is ready to help. Contact us to check availability and book your car today.</p>

    <h2 class="seo-h2">FAQ</h2>
    <div class="seo-faq">
      <div class="seo-faq-item"><h3 class="seo-faq-q">How much is car rental in Ramallah?</h3><p class="seo-faq-a">Daily rental starts from <?= $p1 ?> ILS, with better rates for weekly and monthly rentals (monthly: <?= $monthly ?> ILS).</p></div>
      <div class="seo-faq-item"><h3 class="seo-faq-q">Do you offer daily and monthly rentals?</h3><p class="seo-faq-a">Yes. We offer daily, weekly, and monthly car rental options.</p></div>
      <div class="seo-faq-item"><h3 class="seo-faq-q">How can I book?</h3><p class="seo-faq-a">Book via WhatsApp, phone call, or the booking form on our website. We confirm quickly.</p></div>
    </div>

    
    <h2 class="seo-h2">Areas We Serve Around Ramallah</h2>
    <p class="seo-p">Our office is in Al-Bireh beside Jawwal, a few minutes from downtown Ramallah. Customers typically pick up in Al-Bireh or arrange pickup/delivery within Ramallah and Al-Bireh — including downtown Ramallah (al-Tahta and al-Manara), al-Masyoun, Ein Musbah, al-Irsal, Beitunia, Satih Marhaba and Umm al-Sharayet. For rentals longer than two days, free delivery within the two cities can be arranged at booking.</p>

    <h2 class="seo-h2">How Pickup Works, Step by Step</h2>
    <ul class="seo-list">
      <li>Message us on WhatsApp or use the booking form with your car choice and dates.</li>
      <li>We confirm availability and the final price for your daily, weekly or monthly package.</li>
      <li>Send photos of your ID/passport and driving license (driver must be 21+).</li>
      <li>Pick up from our Al-Bireh office beside Jawwal, or agree a delivery point in Ramallah/Al-Bireh.</li>
      <li>Return the car with a full tank, as received.</li>
    </ul>

    <h2 class="seo-h2">What Is Included in the Price?</h2>
    <p class="seo-p">Bookings include comprehensive insurance and fast WhatsApp support during working hours; free delivery and pickup within Ramallah and Al-Bireh apply to rentals of more than two days. Fuel is not included (full-to-full policy). Prices start from 79 ILS/day on monthly packages — see the full table on our prices page or message us for an exact quote for your dates.</p>

    <div class="seo-related">
      <h2 class="seo-related-title">Related pages</h2>
      <div class="seo-related-links">
        <a href="<?= e(abs_url('ar/car-rental-ramallah.php')) ?>" class="seo-link">تأجير سيارات رام الله (Arabic)</a><span class="seo-sep">|</span>
        <a href="<?= e(abs_url('ar/car-rental-al-bireh.php')) ?>" class="seo-link">تأجير سيارات البيرة</a><span class="seo-sep">|</span>
        <a href="<?= e(abs_url('ar/car-rental-prices.php')) ?>" class="seo-link">Rental Prices</a><span class="seo-sep">|</span>
        <a href="<?= e(abs_url('')) ?>" class="seo-link">Home</a>
      </div>
    </div>
  </div>
</section>
<?php include __DIR__ . '/../partials/footer.php'; ?>
