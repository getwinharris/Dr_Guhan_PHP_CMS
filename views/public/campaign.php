<?php
use App\Services\CampaignPageService;
$ctaUrl = trim((string)($campaign['cta_url'] ?? ''));
if ($ctaUrl === '' || !str_starts_with($ctaUrl, '/') || str_starts_with($ctaUrl, '//')) $ctaUrl = '/contact';
$ctaLabel = trim((string)($campaign['cta_label'] ?? '')) ?: 'Talk to our team';
$quote = CampaignPageService::paymentSnapshot($campaign);
$price = $quote['payment_enabled'] ? \App\Services\ConsultationFeeService::price(['amount_minor' => $quote['payment_fee_paise'], 'currency' => 'INR'], currencyCode: true) : '';
$summary = trim((string)($campaign['summary'] ?? ''));
ob_start();
require __DIR__ . '/../partials/campaign-overview.php';
$overview = trim(ob_get_clean());
$campaignImage = CampaignPageService::editorialImage($campaign);
if ($campaignImage === '') $campaignImage = $__practiceConfig['consultation_images'][$campaign['slug']] ?? '';
$outlineLabel = !empty($__practice) ? 'About this consultation' : 'Explore this program';
?>
<article class="campaign-page">
  <header class="campaign-hero" id="campaign-introduction" tabindex="-1">
    <div class="campaign-hero__inner">
      <a class="campaign-hero__back" href="/campaigns"><span aria-hidden="true">←</span> <?= !empty($__practice) ? 'All consultations' : 'All services' ?></a>
      <?php if (!empty($__practice)): ?><p class="practice-caption">Consultation with <?= e($__profile['short_name']) ?></p><?php endif; ?>
      <h1><?php if (!empty($__practice) && str_ends_with($campaign['title'], ' consultation')): ?><?= e(substr($campaign['title'], 0, -13)) ?> <em>consultation</em><?php else: ?><?= e($campaign['title']) ?><?php endif; ?></h1>
      <?php if ($summary !== ''): ?><p class="campaign-hero__summary"><?= e($summary) ?></p><?php endif; ?>
      <?php if (!empty($campaign['homepage_program']) && trim((string)($campaign['program_duration'] ?? '')) !== ''): ?>
        <p class="campaign-hero__duration"><span><?= !empty($__practice) ? 'Duration' : 'Program duration' ?></span><strong><?= e((string)$campaign['program_duration']) ?></strong></p>
      <?php endif; ?>
      <?php if ($price !== ''): ?>
        <p class="campaign-hero__duration"><span><?= !empty($__practice) ? 'Fee' : 'Programme fee' ?></span><strong><?= e($price) ?></strong></p>
      <?php endif; ?>
      <div class="campaign-hero__actions">
        <a class="btn btn-primary" href="#campaign-enquiry"><?= !empty($__practice) ? 'Request a consultation' : 'Enquire about this program' ?></a>
        <?php if ($overview !== ''): ?><a class="campaign-text-link" href="#campaign-overview"><?= !empty($__practice) ? 'Consultation details' : 'Program details' ?> <span aria-hidden="true">↓</span></a><?php endif; ?>
      </div>
    </div>
    <?php if ($campaignImage !== ''): ?>
    <div class="campaign-hero__media">
      <img class="campaign-hero__image" src="<?= e($campaignImage) ?>" alt="" loading="eager" fetchpriority="high" data-therapy-image>
    </div>
    <?php endif; ?>
  </header>
  <?php if (!empty($__practice)): ?>
  <nav class="visit-route" aria-label="Plan a visit">
    <?php if ($overview !== ''): ?><a href="#campaign-overview"><?php $careIcon='program'; require __DIR__.'/../partials/care-icon.php'; ?>Before your visit</a><?php endif; ?>
    <a href="#campaign-steps-title"><?php $careIcon='calendar'; require __DIR__.'/../partials/care-icon.php'; ?>What happens next</a>
    <a href="#campaign-enquiry"><?php $careIcon='mail'; require __DIR__.'/../partials/care-icon.php'; ?>Send an enquiry</a>
  </nav>
  <?php endif; ?>
  <nav class="container campaign-outline" data-program-outline aria-label="<?= e($outlineLabel) ?>" hidden>
    <p class="campaign-outline__label"><?= e($outlineLabel) ?></p>
    <ul class="campaign-outline__links"></ul>
  </nav>
  <div class="container campaign-page__layout<?= $overview === '' ? ' campaign-page__layout--steps-only' : '' ?>" id="campaign-overview">
    <?php if ($overview !== ''): ?><div class="campaign-page__body">
      <?php if (!empty($__practice)): ?><p class="practice-caption">Before your visit</p><?php endif; ?>
      <?= $overview ?>
    </div><?php endif; ?>
    <aside class="campaign-page__aside" aria-labelledby="campaign-steps-title">
      <h2 id="campaign-steps-title">What happens next</h2>
      <ol class="campaign-steps">
        <li><strong>Send your enquiry</strong><span>Share your contact details with our team.</span></li>
        <li><strong>Talk with the team</strong><span><?= !empty($__practice) ? 'Check availability, ask about fees and agree on a time for your visit.' : 'Ask about availability, fees and whether the program fits your needs.' ?></span></li>
      </ol>
      <?php if (!empty($__practice)) require __DIR__.'/../partials/visit-checklist.php'; ?>
      <div class="campaign-page__actions">
        <a class="btn btn-primary" href="#campaign-enquiry"><?= !empty($__practice) ? 'Request a consultation' : 'Enquire about this program' ?></a>
        <a class="campaign-text-link" href="<?= e($ctaUrl) ?>"><?= e($ctaLabel) ?> <span class="action-arrow" aria-hidden="true"></span></a>
      </div>
    </aside>
  </div>
  <?php $formPrefix = 'campaign'; require __DIR__.'/../partials/campaign-enquiry.php'; ?>
</article>
<?php if (!empty($campaign['form_require_otp'])): ?><script src="/assets/email-otp.js?v=<?= filemtime(app_path('assets/email-otp.js')) ?>" defer></script><?php endif; ?>
