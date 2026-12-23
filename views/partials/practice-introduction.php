<section class="practice-hero">
    <div class="practice-hero__copy">
        <p class="practice-label">General &amp; laparoscopic surgeon <span class="practice-city">Coimbatore</span></p>
        <h1><?php if ($__profile['name']==='Dr. Guhan Ramasamy'): ?>Dr. Guhan <em>Ramasamy</em><?php else: ?><?= e($__profile['name']) ?><?php endif; ?></h1>
        <p class="practice-lead">I share practical guides and videos about digestive health, thyroid conditions and surgery to help you prepare for your next consultation.</p>
        <div class="practice-actions">
            <a class="btn btn-primary" href="<?= !empty($practiceGuides) ? '#guides' : '/contact#contact-form' ?>"><?= !empty($practiceGuides) ? 'Read my guides' : 'Request a consultation' ?> <span class="action-arrow" aria-hidden="true"></span></a>
            <a href="/about">About Dr. Guhan</a>
        </div>
    </div>
    <img src="/assets/images/practice/dr-guhan-ramasamy.webp" alt="Portrait of Dr. Guhan Ramasamy" width="1254" height="1254" fetchpriority="high">
</section>
<?php if (!empty($practiceGuides)): ?>
<section class="practice-guides container" aria-labelledby="guide-heading" id="guides">
    <header><div><p class="practice-label">Health writing</p><h2 id="guide-heading">Patient guides</h2></div><a href="/blog">All guides <span class="action-arrow" aria-hidden="true"></span></a></header>
    <div class="practice-guides__list">
    <?php foreach ($practiceGuides as $guide): ?>
        <a href="/blog/<?= e($guide['slug']) ?>">
            <h3><?= e($guide['title']) ?></h3>
            <p><?= e($guide['summary']) ?></p>
            <span class="action-arrow" aria-hidden="true"></span>
        </a>
    <?php endforeach; ?>
    </div>
</section>
<?php endif; ?>
<?php if ($__profile['youtube_url'] || $__profile['instagram_url'] || $__profile['facebook_url']): ?>
<section class="practice-social" aria-labelledby="practice-social-title">
    <div class="container">
        <div><p class="practice-label">Saaga Surgical Centre</p><h2 id="practice-social-title">Health in focus</h2>
            <p>Watch my short videos on thyroid lumps, surgical care and everyday health. I take one question at a time, from what a needle test can tell you to when a surgeon might recommend an operation.</p>
        </div>
        <div class="practice-social__links">
            <?php foreach (['youtube'=>'YouTube','instagram'=>'Instagram','facebook'=>'Facebook'] as $careIcon=>$network):
                $socialUrl=$__profile[$careIcon.'_url']; if (!$socialUrl) continue; ?>
                <a href="<?= e($socialUrl) ?>"><?php require __DIR__.'/care-icon.php'; ?><?= e($network) ?><span class="action-arrow" aria-hidden="true"></span></a>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>
<section class="practice-visit">
    <div class="container">
        <div><p class="practice-label">Your appointment</p><h2>Before your visit</h2></div>
        <div>
            <p>Bring your scans, previous surgical records and a list of medicines. Write down when your symptoms began and what you want to ask.</p>
            <p>For severe pain, heavy bleeding or a suspected emergency, seek immediate medical care. Please don’t wait for an online reply.</p>
            <a href="/contact#contact-form">Request a consultation <span class="action-arrow" aria-hidden="true"></span></a>
        </div>
    </div>
</section>
