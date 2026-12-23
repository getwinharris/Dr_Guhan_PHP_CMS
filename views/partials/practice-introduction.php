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
    <div class="practice-hero__visual">
        <img src="/assets/images/practice/guhan-portrait-clinic.webp" alt="Dr. Guhan Ramasamy" width="1536" height="1024" fetchpriority="high">
    </div>
    <div class="practice-hero__inner">
        <div class="practice-hero__copy">
            <p class="practice-kicker">General &amp; laparoscopic surgeon</p>
            <h1 id="practice-name"><?php if ($__profile['name']==='Dr. Guhan Ramasamy'): ?>Dr. Guhan <em>Ramasamy<svg aria-hidden="true" viewBox="0 0 400 18" fill="none"><path d="M3 16Q145 -5 259 5T397 11" stroke="currentColor" stroke-width="3" pathLength="1" stroke-linecap="round"/></svg></em><?php else: ?><?= e($__profile['name']) ?><?php endif; ?></h1>
            <p class="practice-qualifications"><?= e($__practiceConfig['surgeon']['qualifications']) ?></p>
            <p class="practice-intro">I help patients in Coimbatore understand their symptoms, weigh treatment options and make decisions about surgery.</p>
            <div class="practice-hero__actions">
                <a class="practice-button" href="/contact#contact-form">Request a visit <span class="action-arrow" aria-hidden="true"></span></a>
                <?php if ($practiceHasVideos): ?>
                <a class="practice-play" href="/about#videos"><span aria-hidden="true"><svg viewBox="0 0 24 24" width="18" height="18" fill="currentColor"><path d="M7 4.5v15l12-7.5z"/></svg></span>Health videos</a>
                <?php elseif (isset($__practiceMenus['about'])): ?><a class="practice-play" href="/about">Meet Dr. Guhan</a><?php endif; ?>
            </div>
        </div>
    </div>
</section>
<?php if ($practiceAreas): ?>
<nav class="care-paths" aria-label="Explore surgical care">
    <div>
        <?php foreach ($practiceAreas as $area=>[$name,$hint]): ?>
        <div class="care-path">
        <a href="/blog/category/<?= e($area) ?>">
            <svg width="52" height="52" aria-hidden="true" viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="1.65" stroke-linecap="round" stroke-linejoin="round">
            <?php if ($area==='colorectal'): ?>
                <path d="M11 38c-3 1-6-1-6-5 0-2 0-3 1-4-2-2-2-6 0-8-1-2-1-4 0-6-1-6 4-10 9-8 3-2 7-2 9 0 3-2 6-2 9 0 6-2 11 3 9 8 1 2 1 4 0 6 2 3 1 6-1 8 1 5-2 9-7 9h-5c-2 0-2 2-2 4h-7v-3c0-5 3-9 9-9h5V15c-3 1-6 1-9 0-3 2-7 1-10 0v16c0 3-1 6-4 7Zm-2 0-1 4m7-35 1 3m8-3v3m9-3-1 3m-26 5 3 1m-3 5 3 1m-3 7 3-1m33-13-3 1m3 5-3 1m2 7-3-1m-6 10v-3"/>
            <?php elseif ($area==='laparoscopy'): ?>
                <path d="m14 35 19-19m-16 22 19-19M8 41l4-4 3 3-4 4M32 15l5 5 4-4-5-5zM37 12l4-4m-2-2 4 4M28 21l-5-5m0 0-5-5-4 4 5 5zM15 13l-4-4m11 21 6 6m-3-9 6 6m-3 3 3-3 6 6-3 3z"/><circle cx="8" cy="6" r="4"/>
            <?php elseif ($area==='hernia'): ?>
                <path d="M12 4c4 9 2 13 0 20-3 8-3 13-2 19M36 4c-4 9-2 13 0 20 3 8 3 13 2 19M16 11c6 3 10 3 16 0M10 32c6 1 11 5 14 11 3-6 8-10 14-11M24 21v2"/><circle cx="30" cy="29" r="4"/><circle cx="30" cy="29" r="7" stroke-dasharray="2 4"/>
            <?php else: ?>
                <path d="M19 4v10c0 4 3 7 3 10 0 4-3 5-7 4-7-2-11 2-11 8v6h6v-5c0-3 1-4 4-4 5 0 7 6 15 6 9 0 15-8 15-18 0-8-4-13-11-13-5 0-7 4-7 7-1-1-1-2-1-4V4M38 22c0 6-3 10-8 11"/>
            <?php endif; ?>
            </svg>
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
<?php if (!empty($practiceGuides) && $__practiceArticles): ?>
<section class="practice-reading" id="guides" aria-labelledby="guide-heading">
    <div>
        <p class="practice-kicker">Patient guides</p>
        <header><h2 id="guide-heading">Questions patients ask</h2><a class="practice-text-link" href="/blog">All guides <span class="action-arrow" aria-hidden="true"></span></a></header>
        <div class="practice-reading__grid">
        <?php foreach (array_slice(array_filter($practiceGuides, static fn($guide)=>isset($practiceReading[$guide['slug']])), 0, 3) as $guide):
            $topic=$guide['category']??'';
            $art=in_array($topic,['colorectal','laparoscopy','digestive-health','hernia','surgery','cases','help'],true) ? $topic : 'help'; ?>
            <a href="/blog/<?= e($guide['slug']) ?>">
                <img src="/assets/images/practice/<?= e($art) ?>.webp" width="712" height="534" loading="lazy" alt="">
                <span><?= e($practiceTopics[$topic]['name'] ?? 'Guide') ?></span>
                <h3><?= e($guide['title']) ?> <span class="action-arrow" aria-hidden="true"></span></h3>
                <p><?= e($guide['summary']) ?></p>
            </a>
        <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>
<section class="practice-resources" aria-labelledby="practice-visit-title">
    <div>
        <p class="practice-kicker">Patient corner</p>
        <h2 id="practice-visit-title">Before your visit</h2>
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
