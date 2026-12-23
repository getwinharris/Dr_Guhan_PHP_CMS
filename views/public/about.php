<?php if (!empty($__practice)): ?>
<section class="practice-about"><div class="container">
    <p class="practice-label">About the surgeon</p>
    <h1><?= e($__profile['name']) ?></h1>
    <p class="practice-lead">Dr. Guhan Ramasamy (Dr. Guhan RJ) is a general and laparoscopic surgeon in Coimbatore with a focus on gastrointestinal surgery, laparoscopic procedures and hernia repair.</p>
    <dl><div><dt>Qualifications</dt><dd>MS, MRCS (Edin), FMAS, FIAGES, FALS (Proctology), PGDHCM</dd></div><div><dt>Languages</dt><dd>English and Tamil</dd></div></dl>
    <h2>Health education</h2>
    <?php if ($__profile['youtube_url']): ?><p>On the <a href="<?= e($__profile['youtube_url']) ?>">Saaga Surgical Centre channel</a>, I answer questions about thyroid health, tests and when surgery may be needed.</p><?php endif; ?>
    <p>Does a hernia always need repair? What happens if a scan shows gallstones? Dr. Guhan’s patient guides start with questions people bring to a consultation. They explain when to seek urgent care and how to weigh up treatment options.</p>
    <?php if ($__modules['blog']): ?><p><a href="/blog">Read the patient guides</a></p><?php endif; ?>
    <h2>Research</h2>
    <p>Dr. Guhan co-authored a <a href="https://rfppl.co.in/subscription/upload_pdf/S%20Karthikeyan%207_9899.pdf">2019 study on diabetic wound care</a> in the New Indian Journal of Surgery. The study compared negative pressure wound therapy with conventional dressings.</p>
    <h2>What happens at a surgical consultation?</h2>
    <p>Start with the problem that brought you in. Describe when it began, how it has changed and what you have already tried. A surgeon can review your reports, examine you and explain whether further tests would help.</p>
    <p>If an operation is an option, ask about alternatives, possible complications and the expected time away from work. Let the surgeon know about responsibilities such as lifting, driving or caring for someone at home.</p>
    <a class="btn btn-primary" href="/contact#contact-form">Request a consultation</a>
</div></section>
<?php elseif (!$__referenceSite): ?>
<section class="section site-introduction">
    <div class="container">
        <p class="eyebrow">About us</p>
        <h1><?= e($__profile['name']) ?></h1>
        <?php if ($__profile['description'] !== ''): ?><p class="lede"><?= e($__profile['description']) ?></p><?php endif; ?>
        <div class="hero-actions">
            <a class="btn btn-primary" href="/contact#contact-form">Contact us</a>
            <?php if ($__modules['campaigns']): ?><a class="btn btn-outline" href="/campaigns">Explore services</a><?php endif; ?>
        </div>
    </div>
</section>
<?php else:
require app_path('config/nebo-foundation-copy.php'); ?>
<section class="section nebo-about-page">
    <div class="container">
        <header class="nebo-about-intro">
            <div class="nebo-about-intro__copy">
                <span class="eyebrow">Our story</span>
                <h1>About Nebo Lifestyle Clinic</h1>
                <p>We bring naturopathy, functional medicine and lifestyle care together for individuals and families in Kanyakumari and across South India.</p>
                <div class="about-paths">
                    <a class="btn btn-primary" href="/contact#contact-form">Request a consultation</a>
                    <?php if ($__modules['campaigns']): ?><a class="therapy-product__link" href="/campaigns">Explore services <span class="action-arrow" aria-hidden="true"></span></a><?php endif; ?>
                </div>
            </div>
            <figure class="nebo-about-photo">
                <img src="/assets/images/nebo-garden.webp" width="1672" height="941" alt="Tropical garden and shaded terrace" fetchpriority="high">
                <figcaption>Illustrative scene</figcaption>
            </figure>
        </header>

        <div class="about-story-grid">
            <div class="about-story-card reveal">
                <h2>The Nebo Foundation</h2>
                <p><?= e($foundationIntro) ?></p>
            </div>
            <div class="about-story-card reveal">
                <h2>Our Vision</h2>
                <p><?= e($foundationVision) ?></p>
            </div>
        </div>

        <div class="section-header nebo-about-section-heading">
            <h2 class="section-title">Our Pillars</h2>
        </div>
        <div class="about-feature-grid">
            <?php foreach ($foundationPillars as [$title, $description, $careIcon]): ?>
                <article class="about-feature-card about-feature-card--pillar reveal">
                    <?php require __DIR__ . '/../partials/care-icon.php'; ?>
                    <h3><?= e($title) ?></h3>
                    <p><?= e($description) ?></p>
                </article>
            <?php endforeach; ?>
        </div>

        <div class="section-header nebo-about-section-heading">
            <h2 class="section-title">Why Choose Nebo?</h2>
        </div>
        <div class="value-strip">
            <?php foreach ($whyChooseNebo as [$title, $description, $careIcon]): ?>
                <article class="value-card reveal">
                    <?php require __DIR__.'/../partials/care-icon.php'; ?>
                    <h3><?= e($title) ?></h3>
                    <p><?= e($description) ?></p>
                </article>
            <?php endforeach; ?>
        </div>

        <div class="section-header nebo-about-section-heading">
            <span class="eyebrow serif-accent">Our Commitment</span>
            <h2 class="section-title">Your Wellness Partner</h2>
        </div>

        <div class="about-story-grid">
            <div class="about-story-card reveal">
                <h3>Patient-Centred Philosophy</h3>
                <p>We see you as a whole person—not a diagnosis. Every treatment plan is co-created with you, honouring your goals, preferences, and pace of transformation.</p>
            </div>
            <div class="about-story-card reveal">
                <h3>Continuous Innovation</h3>
                <p>We stay at the forefront of integrative medicine, continuously updating our knowledge and techniques with the latest research in functional medicine, naturopathy, and nutritional science.</p>
            </div>
        </div>

        <div class="page-cta-card reveal" style="margin-top:var(--space-2xl);">
            <div>
                <span class="page-cta-card__eyebrow">Ready to Begin?</span>
                <h3>Talk to our team</h3>
                <p>Send an enquiry and our team will follow up with you about availability.</p>
            </div>
            <a class="btn btn-primary page-cta-card__button" href="/contact#contact-form">Request a consultation <span class="action-arrow" aria-hidden="true"></span></a>
        </div>
    </div>
</section>
<?php endif; ?>

<?= \App\Services\SeoService::jsonLdScript(($__clinicSeo ?? new \App\Services\SeoService())->aboutPageSchema()) ?>
