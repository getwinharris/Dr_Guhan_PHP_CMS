<?php if (!empty($__practice)): $surgeon = $__practiceConfig['surgeon']; ?>
<article class="practice-bio">
    <header class="practice-bio__intro">
        <div>
            <p class="practice-caption">About the surgeon</p>
            <h1><?php if ($__profile['name'] === 'Dr. Guhan Ramasamy'): ?>Dr. Guhan <em>Ramasamy</em><?php else: ?><?= e($__profile['name']) ?><?php endif; ?></h1>
            <p class="practice-bio__lead"><?= e($surgeon['full_name']) ?> is a general and laparoscopic surgeon in Coimbatore. His work focuses on hernias, digestive surgery and minimally invasive treatment of anal and rectal conditions.</p>
            <dl>
                <div><dt>Qualifications</dt><dd><?= e($surgeon['qualifications']) ?></dd></div>
                <div><dt>Languages</dt><dd>English and Tamil</dd></div>
            </dl>
            <div class="bio-actions">
                <a class="btn btn-primary" href="/contact#contact-form">Request a consultation <span class="action-arrow" aria-hidden="true"></span></a>
                <a href="#training">View training <span aria-hidden="true">↓</span></a>
            </div>
        </div>
        <div class="bio-orbit"><img class="practice-bio__portrait" src="/assets/images/practice/dr-guhan-ramasamy.webp" alt="Dr. Guhan Ramasamy" width="1254" height="1254" fetchpriority="high"></div>
    </header>

    <nav class="bio-index" aria-label="On this page">
        <a href="#experience">Surgical experience</a>
        <a href="#saaga">Saaga Surgical Centre</a>
        <a href="#consultation">Your visit</a>
        <a href="#videos">Health videos</a>
        <a href="#training">Training &amp; teaching</a>
        <a href="#research">Publications</a>
    </nav>

    <section class="practice-bio__row" id="experience" aria-labelledby="experience-title">
        <div>
            <p class="practice-caption">Clinical practice</p>
            <h2 id="experience-title">Surgical experience</h2>
            <p>Dr. Guhan has experience in both open and keyhole surgery. During a consultation, you can discuss which approaches may suit you and where a procedure can be arranged.</p>
            <?php if ($__modules['campaigns']): ?><a class="practice-inline" href="/campaigns">View consultations <span class="action-arrow" aria-hidden="true"></span></a><?php endif; ?>
        </div>
        <div class="bio-topics">
            <?php foreach ($surgeon['experience'] as $area=>$description): ?>
            <details>
                <summary><?= e($area) ?></summary>
                <p><?= e($description) ?></p>
            </details>
            <?php endforeach; ?>
        </div>
    </section>

    <section class="practice-centre" id="saaga" aria-labelledby="saaga-title">
        <img src="/assets/images/editorial/operating-light.webp" alt="" width="1536" height="1024" loading="lazy">
        <div>
            <p class="practice-caption">The practice</p>
            <h2 id="saaga-title">Saaga Surgical Centre</h2>
            <p>Contact the centre to arrange a consultation with Dr. Guhan, check where to attend or ask which reports to bring. The team will confirm your appointment time with you.</p>
            <?php if ($__profile['address'] !== ''): ?><address><?= e($__profile['address']) ?></address><?php endif; ?>
            <a class="practice-inline" href="/contact">Contact the centre <span class="action-arrow" aria-hidden="true"></span></a>
        </div>
    </section>

    <section class="practice-bio__row" id="consultation" aria-labelledby="consultation-title">
        <div>
            <p class="practice-caption">Your visit</p>
            <h2 id="consultation-title">What happens at a surgical consultation?</h2>
        </div>
        <div>
            <p>Start with what brought you in. Describe when your symptoms began, how they have changed and what you have already tried. Dr. Guhan can review your reports, examine you and explain whether another test would help.</p>
            <p>If surgery is an option, ask about alternatives, possible complications and time away from work. Mention everyday tasks like driving, lifting or caring for someone at home so you can plan your recovery.</p>
            <?php require __DIR__.'/../partials/visit-checklist.php'; ?>
            <?php if ($__modules['campaigns']): ?><a class="practice-inline" href="/campaigns">Explore consultations <span class="action-arrow" aria-hidden="true"></span></a><?php endif; ?>
        </div>
    </section>

    <section class="practice-bio__row practice-media" id="videos" aria-labelledby="education-title">
        <div>
            <p class="practice-caption">Patient education</p>
            <h2 id="education-title">Health videos &amp; guides</h2>
            <p>Does a thyroid lump mean surgery? What happens if a scan shows gallstones? Dr. Guhan answers questions that come up at consultations.</p>
        </div>
        <div class="practice-media__links">
            <?php foreach (['youtube'=>'Watch on YouTube', 'instagram'=>'Follow on Instagram', 'facebook'=>'Follow on Facebook'] as $careIcon=>$label):
                $url=$__profile[$careIcon.'_url'] ?? '';
                if ($url==='') continue; ?>
                <a href="<?= e($url) ?>"><?php require __DIR__.'/../partials/care-icon.php'; ?><?= e($label) ?><span class="action-arrow" aria-hidden="true"></span></a>
            <?php endforeach; ?>
            <?php if ($__modules['blog']): ?><a href="/blog"><?php $careIcon='program'; require __DIR__.'/../partials/care-icon.php'; ?>Read the patient guides<span class="action-arrow" aria-hidden="true"></span></a><?php endif; ?>
        </div>
    </section>

    <section class="practice-bio__row" id="training" aria-labelledby="training-title">
        <div>
            <p class="practice-caption">Professional background</p>
            <h2 id="training-title">Training &amp; teaching</h2>
            <p>After completing his surgical training at PSG Institute of Medical Sciences and Research in Coimbatore, Dr. Guhan worked in its Department of General and GI Surgery. He was a senior resident from 2016 to 2018, an assistant professor from 2018 to 2024 and an associate professor from January to May 2025.</p>
            <p>From June to November 2025 he was an associate professor of general surgery at KMCH Institute of Health Sciences and Research in Coimbatore.</p>
            <p>He started PSG Surgiquest in 2017 and organised six annual programmes to help postgraduate surgery students prepare for their examinations.</p>
        </div>
        <div>
            <button class="bio-chronology" type="button" aria-controls="bio-training" hidden>Show oldest first</button>
            <ol class="bio-timeline" id="bio-training">
                <?php foreach ($surgeon['training'] as [$year, $title, $description]): ?>
                <li>
                    <time datetime="<?= e($year) ?>"><?= e($year) ?></time>
                    <div><h3><?= e($title) ?></h3><p><?= e($description) ?></p></div>
                </li>
                <?php endforeach; ?>
            </ol>
            <div class="bio-topics">
                <details>
                    <summary>Professional memberships</summary>
                    <p>Dr. Guhan is a life member of the Association of Surgeons of India, the Association of Minimal Access Surgeons of India and the Indian Association of Gastrointestinal and Endoscopic Surgeons.</p>
                </details>
                <details>
                    <summary>Workshops and conferences</summary>
                    <p>He attended colorectal surgery and laparoscopic hernia workshops at PSG, a bariatric surgery workshop, and an oncology conference and surgical stapling course at Tata Memorial Hospital in Mumbai.</p>
                    <p>He attended Laparosurg in Coimbatore in 2023, the Hernia Carnival in Chennai in 2024 and the AWR DI SURGE conference on abdominal wall reconstruction in Chennai in 2025.</p>
                </details>
            </div>
        </div>
    </section>

    <section class="practice-bio__row" id="research" aria-labelledby="research-title">
        <div>
            <p class="practice-caption">Academic work</p>
            <h2 id="research-title">Research &amp; publications</h2>
            <p>Dr. Guhan has studied how wounds heal after abdominal surgery and how different operations compare for people with a groin hernia.</p>
            <p>His presentation on valproate-induced pancreatitis won third place at ASICON 2020.</p>
        </div>
        <ul class="bio-papers">
            <?php foreach ($surgeon['publications'] as [$year, $topic, $journal, $url]): ?>
            <li>
                <a href="<?= e($url) ?>">
                    <span><?= e($topic) ?><small><?= e($journal) ?> · <?= e($year) ?><?= str_ends_with($url,'.pdf') ? ' · PDF' : '' ?></small></span>
                    <span class="action-arrow" aria-hidden="true"></span>
                </a>
            </li>
            <?php endforeach; ?>
        </ul>
    </section>
</article>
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
