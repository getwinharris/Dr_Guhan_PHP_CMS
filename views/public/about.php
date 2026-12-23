<?php if (!empty($__practice)): $surgeon = $__practiceConfig['surgeon']; ?>
<article class="practice-bio">
    <header class="practice-bio__intro">
        <div class="bio-profile">
            <p class="practice-caption">About the surgeon</p>
            <h1><?php if ($__profile['name'] === 'Dr. Guhan Ramasamy'): ?>Dr. Guhan <em>Ramasamy</em><?php else: ?><?= e($__profile['name']) ?><?php endif; ?></h1>
            <p class="practice-bio__lead"><?= e($surgeon['full_name']) ?> is a general and laparoscopic surgeon in Coimbatore. His work focuses on hernias, digestive surgery and minimally invasive treatment of anal and rectal conditions.</p>
            <div class="bio-actions">
                <a class="btn btn-primary" href="/contact#contact-form">Request a consultation <span class="action-arrow" aria-hidden="true"></span></a>
                <a href="#training">View training <span aria-hidden="true">↓</span></a>
            </div>
            <dl>
                <div><dt><?php $careIcon='clinician'; require __DIR__.'/../partials/care-icon.php'; ?>Qualifications</dt><dd><?= e($surgeon['qualifications']) ?></dd></div>
                <div><dt><?php $careIcon='message'; require __DIR__.'/../partials/care-icon.php'; ?>Languages</dt><dd>English and Tamil</dd></div>
            </dl>
        </div>
        <div class="bio-orbit">
            <svg class="bio-orbit__lines" viewBox="0 0 560 560" fill="none" aria-hidden="true">
                <g stroke="currentColor">
                    <circle cx="280" cy="280" r="277" stroke-dasharray="1 6" stroke-width="2"/>
                    <circle cx="280" cy="280" r="256"/>
                    <ellipse cx="280" cy="280" rx="257" ry="312" transform="rotate(-40 280 280)"/>
                </g>
                <g fill="#f6c098">
                    <circle cx="45" cy="132" r="5"/><circle cx="478" cy="474" r="5"/>
                    <path d="M480 42q0 25 25 25-25 0-25 25 0-25-25-25 25 0 25-25Z"/>
                </g>
            </svg>
            <img class="practice-bio__portrait" src="/assets/images/practice/dr-guhan-ramasamy.webp" alt="Dr. Guhan Ramasamy" width="1254" height="1254" fetchpriority="high">
            <a href="#saaga" class="bio-location">
                <?php $careIcon='pin'; require __DIR__.'/../partials/care-icon.php'; ?>
                <span>Saaga Surgical Centre<small>Coimbatore, Tamil Nadu</small></span>
                <span aria-hidden="true">↓</span>
            </a>
        </div>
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
            <h2 id="experience-title">Surgical <em>experience</em></h2>
            <p>Dr. Guhan has experience in both open and keyhole surgery. During a consultation, you can discuss which approaches may suit you and where a procedure can be arranged.</p>
            <?php if ($__modules['campaigns']): ?><a class="practice-inline" href="/campaigns">View consultations <span class="action-arrow" aria-hidden="true"></span></a><?php endif; ?>
        </div>
        <div class="bio-topics" id="bio-specialties">
            <button type="button" hidden class="bio-expand">Expand all</button>
            <?php foreach ($surgeon['experience'] as $area=>$description):
                $careIcon = match ($area) {
                    'Hernia repair' => 'focus',
                    'Digestive surgery' => 'digestive',
                    'Proctology' => 'gut-restoration',
                    'Thyroid and breast surgery' => 'clinician',
                    'Veins and diabetic foot care' => 'metabolic',
                    default => 'maternal',
                };
            ?>
            <details>
                <summary><?php require __DIR__.'/../partials/care-icon.php'; ?><?= e($area) ?></summary>
                <p><?= e($description) ?></p>
            </details>
            <?php endforeach; ?>
        </div>
    </section>

    <section class="practice-centre" id="saaga" aria-labelledby="saaga-title">
        <div class="centre-copy">
            <p class="practice-caption">The practice</p>
            <h2 id="saaga-title">Saaga <em>Surgical Centre</em></h2>
            <p>Contact the centre to arrange a consultation with Dr. Guhan, check where to attend or ask which reports to bring. The team will confirm your appointment time with you.</p>
            <?php if ($__profile['address'] !== ''): ?>
            <address>
                <a href="https://www.google.com/maps/search/?api=1&amp;query=<?= e(rawurlencode($__profile['address'])) ?>">
                    <?php $careIcon='pin'; require __DIR__.'/../partials/care-icon.php'; ?>
                    <span><?= e($__profile['address']) ?><small>Find us on Google Maps</small></span>
                </a>
            </address>
            <?php endif; ?>
            <a class="practice-inline" href="/contact">Contact the centre <span class="action-arrow" aria-hidden="true"></span></a>
        </div>
        <div class="centre-light" aria-hidden="true">
            <img src="/assets/images/editorial/operating-light.webp" alt="" width="1536" height="1024" loading="lazy">
        </div>
    </section>

    <section class="practice-bio__row" id="consultation" aria-labelledby="consultation-title">
        <div>
            <p class="practice-caption">Your visit</p>
            <h2 id="consultation-title">What happens at a <em>surgical consultation?</em></h2>
            <?php require __DIR__.'/../partials/visit-checklist.php'; ?>
        </div>
        <div class="visit-stages">
            <details open>
                <summary>What brought you in?</summary>
                <p>Describe when your symptoms began, how they have changed and what you have already tried.</p>
            </details>
            <details>
                <summary>Reviewing your reports</summary>
                <p>Dr. Guhan can review your reports, examine you and explain whether another test would help.</p>
            </details>
            <details>
                <summary>If surgery is an option</summary>
                <p>Ask about alternatives, possible complications and time away from work. Mention everyday tasks like driving, lifting or caring for someone at home so you can plan your recovery.</p>
            </details>
            <?php if ($__modules['campaigns']): ?><a class="practice-inline" href="/campaigns">Explore consultations <span class="action-arrow" aria-hidden="true"></span></a><?php endif; ?>
        </div>
    </section>

    <section class="practice-bio__row practice-media" id="videos" aria-labelledby="education-title">
        <div>
            <p class="practice-caption">Patient education</p>
            <h2 id="education-title">Health videos <em>&amp; guides</em></h2>
            <p>Does a thyroid lump mean surgery? What happens if a scan shows gallstones? Dr. Guhan answers questions that come up at consultations.</p>
            <div class="media-social">
                <?php foreach (['instagram'=>'Follow on Instagram', 'facebook'=>'Follow on Facebook'] as $careIcon=>$label):
                    $url=$__profile[$careIcon.'_url'] ?? '';
                    if ($url==='') continue; ?>
                    <a href="<?= e($url) ?>"><?php require __DIR__.'/../partials/care-icon.php'; ?><?= e($label) ?></a>
                <?php endforeach; ?>
            </div>
        </div>
        <div class="practice-media__links">
            <?php if (!empty($__profile['youtube_url'])): ?>
            <a href="<?= e($__profile['youtube_url']) ?>">
                <img src="/assets/images/practice/theatre.webp" width="712" height="534" loading="lazy" alt="">
                <span><?php $careIcon='youtube'; require __DIR__.'/../partials/care-icon.php'; ?>Watch on YouTube<span class="action-arrow" aria-hidden="true"></span></span>
            </a>
            <?php endif; ?>
            <?php if ($__modules['blog']): ?>
            <a href="/blog">
                <img src="/assets/images/practice/help.webp" width="712" height="534" loading="lazy" alt="">
                <span><?php $careIcon='program'; require __DIR__.'/../partials/care-icon.php'; ?>Read the patient guides<span class="action-arrow" aria-hidden="true"></span></span>
            </a>
            <?php endif; ?>
        </div>
    </section>

    <section class="practice-bio__row" id="training" aria-labelledby="training-title">
        <header class="bio-heading">
            <div>
                <p class="practice-caption">Professional background</p>
                <h2 id="training-title">Training &amp; <em>teaching</em></h2>
            </div>
            <div class="bio-options" hidden>
                <button class="bio-chronology" type="button" aria-controls="bio-training bio-years">Oldest first</button>
                <button class="bio-mode" type="button" aria-controls="bio-training">View all</button>
            </div>
        </header>
        <div id="bio-years" role="group" aria-label="Training year" hidden>
            <?php foreach ($surgeon['training'] as $index => [$year]): ?>
            <button type="button" aria-controls="milestone-<?= (int)$index ?>"><?= e($year) ?></button>
            <?php endforeach; ?>
        </div>
        <div class="bio-stage">
            <div class="bio-engraving" hidden>
                <svg viewBox="0 0 320 160" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.45" stroke-linecap="round" stroke-linejoin="round">
                    <g opacity=".45">
                        <circle cx="160" cy="85" r="63" stroke-dasharray="1 5"/>
                        <path d="M160 8v34m-33-28 14 31m52-31-14 31m-26-19 2 15m12-15-2 15m-26-13 6 14m36-14-6 14M24 106h22m228 0h22M14 115h21m250 0h21"/>
                    </g>
                    <path d="M160 84Q125 49 75 53l-23 60q53-6 108 22 55-28 108-22l-23-60q-50-4-85 31v51" fill="#174c46"/>
                    <path d="M71 61h-5l-23 58q63-5 117 19 54-24 117-19l-23-58h-5M62 69l-6 1-22 55q81-5 118 16 8 9 16 0 37-21 118-16l-22-55-6-1"/>
                    <path d="M160 84c-19-27-45-39-74-43L68 99q56 4 92 36 36-32 92-36l-18-58c-29 4-55 16-74 43Z" fill="#174c46"/>
                    <g opacity=".7" stroke-width="1">
                        <path id="bio-leaf" d="M88 53q40 8 63 32m-65-25q38 7 65 31M84 67q40 8 67 31M82 74q42 7 69 31M80 81q41 7 71 31M78 88q43 7 73 31M67 105q47 4 84 26"/>
                        <use href="#bio-leaf" transform="translate(320) scale(-1 1)"/>
                    </g>
                    <path d="M194 112v37l9-9 8 3v-38z" fill="#df9165" stroke="#ffd3a2"/>
                    <path d="M160 48q1 11 10 12-9 1-10 12-1-11-10-12 9-1 10-12Z" fill="#ffdb9d" stroke="none"/>
                </svg>
            </div>
            <ol class="bio-timeline" id="bio-training">
                <?php foreach ($surgeon['training'] as $index => [$year, $title, $description]): ?>
                <li id="milestone-<?= (int)$index ?>">
                    <time datetime="<?= e($year) ?>"><?= e($year) ?></time>
                    <div><h3><?= e($title) ?></h3><p><?= e($description) ?></p></div>
                </li>
                <?php endforeach; ?>
            </ol>
            <div class="bio-step" hidden>
                <span aria-hidden="true"></span>
                <span class="sr-only" role="status"></span>
                <button type="button" aria-label="Previous milestone" aria-controls="bio-training">←</button>
                <button type="button" aria-label="Next milestone" aria-controls="bio-training">→</button>
            </div>
        </div>
        <div class="bio-topics">
            <details>
                <summary>Teaching in Coimbatore</summary>
                <p>After completing his surgical training at PSG Institute of Medical Sciences and Research in Coimbatore, Dr. Guhan worked in its Department of General and GI Surgery. He was a senior resident from 2016 to 2018, an assistant professor from 2018 to 2024 and an associate professor from January to May 2025.</p>
                <p>From June to November 2025 he was an associate professor of general surgery at KMCH Institute of Health Sciences and Research in Coimbatore.</p>
                <p>He started PSG Surgiquest in 2017 and organised six annual programmes to help postgraduate surgery students prepare for their examinations.</p>
            </details>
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
    </section>

    <section class="practice-bio__row" id="research" aria-labelledby="research-title">
        <div>
            <p class="practice-caption">Academic work</p>
            <h2 id="research-title">Research &amp; <em>publications</em></h2>
            <p>Dr. Guhan has studied how wounds heal after abdominal surgery and how different operations compare for people with a groin hernia.</p>
            <aside class="bio-award" aria-labelledby="presentation-award">
                <svg class="bio-medal" viewBox="0 0 112 126" fill="none" aria-hidden="true">
                    <defs>
                        <linearGradient id="medal-bronze" x1="0" y1="0" x2="1" y2="1">
                            <stop stop-color="#ffe2af"/><stop offset=".4" stop-color="#e39960"/>
                            <stop offset=".65" stop-color="#ffcf98"/><stop offset="1" stop-color="#bf673d"/>
                        </linearGradient>
                    </defs>
                    <path d="M32 68 12 118l21-8 11 15 14-47m22-10 20 50-21-8-11 15-14-47" fill="#ae522f" stroke="#f2ad79" stroke-width="1.5"/>
                    <path d="M38 78 25 108m20-24-8 23m37-29 13 30M67 84l8 23" stroke="#f6bc8d" stroke-width="2"/>
                    <circle cx="56" cy="50" r="46" fill="url(#medal-bronze)"/>
                    <circle cx="56" cy="50" r="42" stroke="#9c4c2d" stroke-width="2" stroke-dasharray="1 3"/>
                    <circle cx="56" cy="50" r="37" fill="#123e39" stroke="#9c4c2d" stroke-width="1.5"/>
                    <g fill="#ffd7a1">
                        <path d="m56 19 2 4.5 5 .5-3.7 3.4 1 4.8-4.3-2.5-4.3 2.5 1-4.8L49 24l5-.5Z"/>
                        <path id="award-laurel" d="M49 78Q25 69 29 41q0 7 3 10-2-8 5-12 1 9-6 14l2 8q0-7 5-10 1 7-4 12l5 6q-2-7 2-10 4 6 0 12l8 5q-4-6-1-10 5 4 4 12Zm-19-24q-6-3-6-10 6 3 6 10Zm4 10q-8-3-9-10 7 3 9 10Zm7 9q-9 0-12-9 8 3 12 9Z"/>
                        <use href="#award-laurel" transform="translate(112) scale(-1 1)"/>
                    </g>
                    <path d="M46 42c4-10 20-8 19 1 0 4-5 7-11 7 15-1 15 14 1 14-6 0-9-3-10-6" stroke="#ffdbab" stroke-width="4.5" stroke-linecap="round"/>
                </svg>
                <div>
                    <h3 id="presentation-award">Third place at <em>ASICON 2020</em></h3>
                    <p>Dr. Guhan’s presentation on valproate-induced pancreatitis</p>
                </div>
            </aside>
        </div>
        <div>
            <div class="bio-filter" role="group" aria-label="Filter publications by year" hidden>
                <button type="button" data-year="" aria-pressed="true">All (<?= count($surgeon['publications']) ?>)</button>
                <?php foreach (array_unique(array_column($surgeon['publications'], 0)) as $year): ?>
                <button type="button" data-year="<?= e($year) ?>" aria-pressed="false"><?= e($year) ?></button>
                <?php endforeach; ?>
            </div>
            <ul class="bio-papers" aria-live="polite">
                <?php foreach ($surgeon['publications'] as [$year, $topic, $journal, $url]):
                    $host = strtolower((string)parse_url($url, PHP_URL_HOST));
                    // Load the publisher's icon locally, without a third-party request on page view.
                    $favicon = match ($host) {
                        'www.theinternationalmedicine.org' => '/assets/images/practice/journals/international-medicine.png',
                        'academicmed.org' => '/assets/images/practice/journals/academicmed.png',
                        'jcdronline.org' => '/assets/images/practice/journals/jcdr.png',
                        'rfppl.co.in' => '/assets/images/practice/journals/rfppl.svg',
                        default => null,
                    };
                    $isPdf = str_ends_with(strtolower((string)parse_url($url, PHP_URL_PATH)), '.pdf');
                ?>
                <li data-year="<?= e($year) ?>">
                    <a href="<?= e($url) ?>" rel="external noreferrer">
                        <span class="bio-citation">
                            <?= e($topic) ?>
                            <small>
                                <?= e($journal) ?> · <?= e($year) ?>
                                <span class="bio-source">
                                    <span class="sr-only">External article on </span><span class="bio-host"><?= e($host) ?></span>
                                    <?php if ($isPdf): ?><span class="bio-pdf">PDF</span><?php endif; ?>
                                </span>
                            </small>
                        </span>
                        <span class="bio-destination" aria-hidden="true">
                            <span class="bio-favicon" data-initial="<?= e(strtoupper(substr($journal, 0, 1))) ?>">
                                <?php if ($favicon): ?>
                                <img src="<?= e($favicon) ?>" alt="" width="28" height="28" loading="lazy">
                                <?php endif; ?>
                            </span>
                            <span class="action-arrow"></span>
                        </span>
                    </a>
                </li>
                <?php endforeach; ?>
            </ul>
        </div>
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
