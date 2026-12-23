<section class="campaign-index<?= !empty($__practice) ? ' practice-catalogue' : '' ?>">
  <div class="container">
    <header class="campaign-index__intro">
      <?php if (!empty($__practice)): ?>
        <p class="practice-caption">Appointments with <?= e($__profile['short_name']) ?></p>
        <h1>Surgical <em>consultations</em></h1>
        <p class="practice-summary">Choose a consultation to see what you can discuss, which reports to bring and how to request a visit.</p>
      <?php else: ?>
        <h1><?= $__referenceSite ? 'Therapy Services' : 'Services' ?></h1>
      <?php endif; ?>
      <?php if (!empty($pages)): ?>
        <div class="campaign-index__actions">
          <?php if (count($pages) > 1): ?>
            <details class="service-directory">
              <summary><?= !empty($__practice) ? 'All consultations' : 'All services' ?> (<?= count($pages) ?>)</summary>
              <nav aria-label="<?= !empty($__practice) ? 'All consultations' : 'All services' ?>">
                <?php foreach ($pages as $service): ?>
                  <a href="/campaigns/<?= e(rawurlencode($service['slug'])) ?>">
                    <?= e($service['title']) ?><span class="action-arrow" aria-hidden="true"></span>
                  </a>
                <?php endforeach; ?>
              </nav>
            </details>
            <?php if (!empty($__practice)): ?>
            <button class="visit-compact" type="button" aria-pressed="false" hidden>
              <svg aria-hidden="true" viewBox="0 0 20 20" width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M2 4h3m3 0h10M2 10h3m3 0h10M2 16h3m3 0h10"/></svg>
              Compact view
            </button>
            <?php endif; ?>
          <?php endif; ?>
          <a href="/contact#contact-form">Ask about availability <span class="action-arrow" aria-hidden="true"></span></a>
        </div>
      <?php endif; ?>
    </header>
    <?php if (empty($pages)): ?>
      <div class="campaign-empty">
        <h2>Ask us about services</h2>
        <p><?= !empty($__practice) ? 'Ask about a surgical consultation or a review of your existing reports.' : 'Contact our team to ask which programs are currently available.' ?></p>
        <a class="btn btn-primary" href="/contact#contact-form">Contact us</a>
      </div>
    <?php else: ?>
      <?php if (!empty($__practice) && count($pages) > 1): ?>
        <div class="visit-selector" role="group" aria-label="Preview a consultation" hidden>
          <?php foreach (array_values($pages) as $index => $service): ?>
            <button type="button" aria-pressed="<?= $index === 0 ? 'true' : 'false' ?>">
              <span aria-hidden="true"><?= sprintf('%02d', $index+1) ?></span><?= e($service['title']) ?>
            </button>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
      <?php $therapyProducts = $pages; $therapyCatalogPage = true; require __DIR__ . '/../partials/therapy-products.php'; ?>
    <?php endif; ?>
    <?php if (!empty($__practice)): ?>
      <?php require __DIR__.'/../partials/visit-checklist.php'; ?>
    <?php endif; ?>
    <?php if (!empty($__practice) && !empty($pages)): ?>
      <aside class="practice-assistance">
        <div>
          <h2>Unsure which visit to request?</h2>
          <p>Tell the team what you would like to discuss. Keep medical reports and personal health details for your appointment.</p>
        </div>
        <a class="btn btn-primary" href="/contact#contact-form">Ask the team <span class="action-arrow" aria-hidden="true"></span></a>
      </aside>
    <?php endif; ?>
  </div>
</section>
