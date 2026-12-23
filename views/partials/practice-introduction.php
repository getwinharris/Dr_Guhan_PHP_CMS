<?php
$practiceTopics = array_column($__blogCats, null, 'slug');
$practiceReading = array_column($__practiceArticles, null, 'slug');
$practiceHasVideos = !empty($__practiceMenus['about']['links']['/about#videos']);
$practiceAreas = array_intersect_key([
    'colorectal'=>['Colorectal care','Bowel and rectal health'],
    'laparoscopy'=>['Laparoscopy','Keyhole procedures'],
    'hernia'=>['Hernia surgery','Types and repair options'],
    'digestive-health'=>['Digestive health','Symptoms and tests'],
], $practiceTopics, array_flip(array_column($__practiceArticles, 'category')));
?>
<section class="practice-hero" aria-labelledby="practice-name">
    <div class="practice-hero__inner">
        <div class="practice-hero__copy">
            <p class="practice-kicker">General &amp; laparoscopic surgeon</p>
            <h1 id="practice-name"><?php if ($__profile['name']==='Dr. Guhan Ramasamy'): ?>Dr. Guhan <em>Ramasamy<svg aria-hidden="true" viewBox="0 0 400 18" fill="none"><path d="M3 16Q145 -5 259 5T397 11" stroke="currentColor" stroke-width="3" pathLength="1" stroke-linecap="round"/></svg></em><?php else: ?><?= e($__profile['name']) ?><?php endif; ?></h1>
            <p class="practice-qualifications"><?= e($__practiceConfig['surgeon']['qualifications']) ?></p>
            <p class="practice-intro">I help patients in Coimbatore understand their symptoms, weigh treatment options and make decisions about surgery.</p>
            <div class="practice-hero__actions">
                <a class="practice-button" href="/about">Visit profile <span class="action-arrow" aria-hidden="true"></span></a>
                <?php if ($practiceHasVideos): ?>
                <a class="practice-play" href="/about#videos"><span aria-hidden="true"><svg viewBox="0 0 24 24" width="18" height="18" fill="currentColor"><path d="M7 4.5v15l12-7.5z"/></svg></span>Health videos</a>
                <?php endif; ?>
            </div>
        </div>
        <div class="practice-hero__visual">
            <svg class="practice-orbits" viewBox="0 0 660 660" fill="none" aria-hidden="true">
                <g stroke="currentColor">
                    <circle cx="330" cy="330" r="295"/>
                    <circle cx="330" cy="330" r="314" stroke-dasharray="1 6" stroke-width="2"/>
                    <circle cx="330" cy="330" r="328" stroke-opacity=".45"/>
                    <ellipse cx="330" cy="330" rx="285" ry="366" transform="rotate(46 330 330)"/>
                </g>
                <g fill="#bb6538">
                    <circle cx="162" cy="65" r="5"/><circle cx="609" cy="474" r="6"/>
                    <path d="M568 72q0 23 22 23-22 0-22 23 0-23-22-23 22 0 22-23Z"/>
                </g>
            </svg>
            <div class="practice-hero__portrait">
                <img src="/assets/images/practice/guhan-portrait-clinic.webp" alt="Dr. Guhan Ramasamy" width="1536" height="1024" fetchpriority="high">
            </div>
            <svg class="practice-pulse" viewBox="0 0 215 78" fill="none" aria-hidden="true">
                <path d="M1 43h42l8-9 8 9h15l9-15 10 42 12-66 12 51 8-12h18l8-7 7 7h53" pathLength="1" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"/>
                <circle cx="211" cy="43" r="4" fill="currentColor"/>
            </svg>
            <details class="practice-visit-note">
                <summary>
                    <svg aria-hidden="true" width="25" height="25" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M5 5h14a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V7a2 2 0 0 1 2-2Zm-2 5h18M8 2v6m8-6v6M8 15l3 3 5-5"/></svg>
                    <span>Plan your visit<small>Saaga Surgical Centre</small></span>
                </summary>
                <div>
                    <p>Consultations in English or Tamil, in Coimbatore. The team will confirm your visit after you send a request.</p>
                    <a href="/contact#contact-form">Request a visit <span class="action-arrow" aria-hidden="true"></span></a>
                    <?php if (isset($__practiceMenus['about'])): ?><a href="/about#consultation">What to expect <span class="action-arrow" aria-hidden="true"></span></a><?php endif; ?>
                </div>
            </details>
        </div>
    </div>
</section>
<?php if ($practiceAreas): ?>
<nav class="care-paths" aria-label="Explore surgical care">
    <header><h2>Explore <em>surgical care</em></h2><a href="/blog">All patient guides <span class="action-arrow" aria-hidden="true"></span></a></header>
    <div>
        <?php foreach ($practiceAreas as $area=>[$name,$hint]): ?>
        <div class="care-path">
        <a href="/blog/category/<?= e($area) ?>">
            <img src="/assets/images/practice/<?= e($area) ?>.webp" alt="" width="712" height="534" loading="lazy">
            <span><strong><?= e($name) ?></strong><small><?= e($hint) ?></small></span>
        </a>
        <button type="button" hidden aria-controls="care-<?= e($area) ?>" aria-expanded="false" aria-label="Preview <?= e($name) ?> guides"></button>
        </div>
        <?php endforeach; ?>
    </div>
    <?php foreach ($practiceAreas as $area=>[$name,$hint]):
        $previews = array_filter($__practiceArticles, static fn($article) => $article['category'] === $area);
    ?>
    <section class="care-preview" id="care-<?= e($area) ?>" hidden aria-label="<?= e($name) ?>">
        <img src="/assets/images/practice/<?= e($area) ?>.webp" width="712" height="534" alt="" loading="lazy">
        <div>
            <h2><?= e($name) ?></h2>
            <?php foreach (array_slice($previews,0,3) as $article): ?>
            <a href="/blog/<?= e($article['slug']) ?>"><?= e($article['title']) ?><span class="action-arrow" aria-hidden="true"></span></a>
            <?php endforeach; ?>
            <a href="/blog/category/<?= e($area) ?>">Browse all <?= e(mb_strtolower($name)) ?> guides <span class="action-arrow" aria-hidden="true"></span></a>
        </div>
    </section>
    <?php endforeach; ?>
</nav>
<?php endif; ?>
<?php if (isset($__practiceMenus['about'])): ?>
<section class="practice-feature">
    <figure><img src="/assets/images/editorial/operating-light.webp" width="1536" height="1024" alt="Surgical light in an operating theatre" loading="lazy"></figure>
    <div>
        <p class="practice-kicker">Meet your surgeon</p>
        <h2>Care starts with <em>a conversation.</em></h2>
        <p>I trained in general surgery at PSG in Coimbatore and went on to specialise in keyhole surgery and proctology. In English or Tamil, we can talk through your symptoms, your options and what recovery could mean for your daily routine.</p>
        <a class="practice-text-link" href="/about">About Dr. Guhan <span class="action-arrow" aria-hidden="true"></span></a>
        <?php if (in_array('services', array_column($__navItems, 'key'), true)): ?><a class="practice-text-link" href="/campaigns">Consultation options <span class="action-arrow" aria-hidden="true"></span></a><?php endif; ?>
    </div>
</section>
<?php endif; ?>
<?php if ($practiceReading):
    $leading = array_intersect_key(array_flip($__practiceConfig['home_guides'] ?? []), $practiceReading);
    $practiceGuides = array_replace($leading, $practiceReading);
?>
<section class="practice-reading" id="guides" aria-labelledby="guide-heading">
    <div>
        <p class="practice-kicker">Patient guides</p>
        <header>
            <h2 id="guide-heading">Questions <em>patients ask</em></h2>
            <div class="practice-reading__actions">
                <a class="practice-text-link" href="/blog">All guides <span class="action-arrow" aria-hidden="true"></span></a>
                <div class="practice-reading__controls" role="group" aria-label="Patient guide controls" hidden>
                    <button type="button" data-guide-prev aria-label="Previous guide" aria-controls="home-guides">←</button>
                    <button type="button" data-guide-pause aria-label="Pause automatic scrolling" aria-controls="home-guides"><span aria-hidden="true"></span></button>
                    <button type="button" data-guide-next aria-label="Next guide" aria-controls="home-guides">→</button>
                </div>
            </div>
        </header>
        <div class="practice-reading__viewport" id="home-guides">
            <div class="practice-reading__grid">
            <?php foreach ($practiceGuides as $guide):
                $topic=$guide['category']??'';
                $art=in_array($topic,['colorectal','laparoscopy','digestive-health','hernia','surgery','cases','help'],true) ? $topic : 'help';
                $cover=($guide['image'] ?? '') ?: ($guide['og_image'] ?? '') ?: '/assets/images/practice/'.$art.'.webp'; ?>
                <a href="/blog/<?= e(rawurlencode($guide['slug'])) ?>">
                    <img src="<?= e($cover) ?>" width="712" height="534" loading="lazy" alt="">
                    <span><?= $topic === 'cases' ? 'Illustrative case' : e($practiceTopics[$topic]['name'] ?? 'Guide') ?></span>
                    <h3><?= e($guide['title']) ?> <span class="action-arrow" aria-hidden="true"></span></h3>
                    <?php if (!empty($guide['summary'])): ?><p><?= e($guide['summary']) ?></p><?php endif; ?>
                </a>
            <?php endforeach; ?>
            </div>
        </div>
        <span class="sr-only" data-guide-status role="status"></span>
    </div>
</section>
<?php endif; ?>
<section class="practice-resources" aria-labelledby="practice-visit-title">
    <div>
        <p class="practice-kicker">Patient corner</p>
        <h2 id="practice-visit-title">Before <em>your visit</em></h2>
        <p>Bring your reports, scans and a list of medicines. Note when your symptoms began and what you would like to ask.</p>
        <a class="practice-button" href="/contact#contact-form">Request a consultation <span class="action-arrow" aria-hidden="true"></span></a>
    </div>
    <div class="practice-resources__links">
        <?php foreach (['patient-questions'=>'Frequently asked questions','surgical-atlas'=>'Illustration gallery','your-surgical-consultation'=>'Consultation checklist'] as $slug=>$label): if (!isset($practiceReading[$slug])) continue; ?>
        <a href="/blog/<?= e($slug) ?>"><?= e($label) ?> <span class="action-arrow" aria-hidden="true"></span></a>
        <?php endforeach; ?>
        <?php if (isset($__practiceMenus['cases'])): ?><a href="/blog/category/cases">Case discussions <span class="action-arrow" aria-hidden="true"></span></a><?php endif; ?>
        <?php if ($practiceHasVideos): ?><a href="/about#videos">Videos from Saaga Surgical Centre <span class="action-arrow" aria-hidden="true"></span></a><?php endif; ?>
        <a href="/contact">Contact the practice <span class="action-arrow" aria-hidden="true"></span></a>
    </div>
</section>
