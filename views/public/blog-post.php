<?php
    // Use only topics already published by this site's navigation.
    $practiceGuide = !empty($__practice);
    $atlas = $practiceGuide && ($slug ?? '') === 'surgical-atlas';
    $topic = (string)($meta['category'] ?? '');
    $topicNames = array_column($__blogCats ?? [], 'name', 'slug');
    $topicName = trim((string)($topicNames[$topic] ?? ''));
    $articleImage = $meta['image'] ?? $meta['og_image'] ?? ($__referenceSite ? '/assets/images/nebo-programs.webp' : '');
    $related = [];
    if ($practiceGuide && $topicName !== '') {
        foreach ($__practiceArticles ?? [] as $candidate) {
            if (($candidate['category'] ?? '') !== $topic || $candidate['slug'] === $slug) continue;
            $related[] = $candidate;
            if (count($related) === 3) break;
        }
    }
    $schemaBase = rtrim(\App\Services\SeoService::publicUrl('/'), '/');
    $schemaUrl = $schemaBase . '/blog/' . rawurlencode($slug ?? '');
    $schemaImage = $seo['og_image'] ?? '';
    $schema = [
        '@context' => 'https://schema.org',
        '@graph' => [
            [
                '@type' => 'BreadcrumbList',
                'itemListElement' => [
                    ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => $schemaBase],
                    ['@type' => 'ListItem', 'position' => 2, 'name' => $practiceGuide ? 'Patient guides' : 'Blog', 'item' => $schemaBase . '/blog'],
                    ['@type' => 'ListItem', 'position' => 3, 'name' => $meta['title'] ?? 'Post', 'item' => $schemaUrl],
                ],
            ],
            [
                '@type' => 'Article',
                'headline' => $meta['title'] ?? '',
                'description' => $meta['seo_description'] ?? $meta['excerpt'] ?? '',
                'image' => $schemaImage,
                'datePublished' => $meta['published_at'] ?? '',
                'dateModified' => $meta['updated_at'] ?? $meta['published_at'] ?? '',
                'author' => !empty($meta['author'])
                    ? ['@type' => 'Person', 'name' => $meta['author']]
                    : ['@type' => 'Organization', 'name' => $__profile['name']],
                'publisher' => [
                    '@type' => 'Organization',
                    'name' => $__profile['name'],
                ],
                'mainEntityOfPage' => $schemaUrl,
            ],
        ],
    ];
    $schema['@graph'][1] = array_filter($schema['@graph'][1], static fn($value) => $value !== '');
?>
<?= \App\Services\SeoService::jsonLdScript($schema) ?>
<section class="<?= $practiceGuide ? 'guide-page' : 'blog-post-page blog-article' ?>">
  <div class="<?= $practiceGuide ? 'guide-wrap' : 'container' ?>">
    <nav class="breadcrumbs blog-article__breadcrumbs" aria-label="Breadcrumb">
      <a href="/blog"><?= !empty($__practice) ? 'Patient guides' : 'Journal' ?></a><span aria-hidden="true">/</span>
      <?php if ($topicName !== ''): ?>
        <a href="/blog/category/<?= e(rawurlencode($topic)) ?>"><?= e($topicName) ?></a>
      <?php else: ?><span><?= e($topic ?: 'Article') ?></span><?php endif; ?>
    </nav>

    <article class="<?= $practiceGuide ? 'guide-article' : 'blog-post' ?>">
      <?php if ($practiceGuide): ?><div class="guide-lead"><?php endif; ?>
      <header class="blog-post__header">
        <?php if ($practiceGuide && $topic === 'cases'): ?><span class="guide-label">Illustrative example</span>
        <?php elseif (!$practiceGuide && !empty($meta['category'])): ?><span class="eyebrow serif-accent"><?= e($topicName ?: $topic) ?></span><?php endif; ?>
        <h1><?= e($meta['title'] ?? '') ?></h1>
        <?php if (!empty($meta['excerpt'])): ?><p class="blog-post__dek"><?= e($meta['excerpt']) ?></p><?php endif; ?>
        <div class="blog-post__meta">
          <?php if (!empty($meta['published_at'])): ?>
            <time datetime="<?= e($meta['published_at']) ?>"><?= e(date('F j, Y', strtotime($meta['published_at']))) ?></time>
          <?php endif; ?>
          <?php if (!empty($meta['author'])): ?>
            <span class="blog-post__author">By <?= e($meta['author']) ?></span>
          <?php endif; ?>
        </div>
      </header>

      <?php if ($articleImage !== ''): ?>
      <figure class="blog-post__featured"><img src="<?= e($articleImage) ?>" alt="<?= e($meta['image_alt'] ?? '') ?>" loading="eager"></figure>
      <?php elseif ($practiceGuide && !empty($topicImage)): ?>
        <img class="guide-illustration" src="<?= e($topicImage) ?>" width="640" height="480" alt="" fetchpriority="high">
      <?php endif; ?>

      <?php if ($practiceGuide): ?>
      </div>
      <div class="guide-reading">
        <details class="reading-outline" data-guide-outline open hidden>
          <summary>In this guide</summary>
          <ul></ul>
        </details>
      <?php endif; ?>
      <div class="blog-post__content<?= $atlas ? ' guide-atlas' : '' ?>">
        <?= $content ?>
      </div>
      <?php if ($atlas): ?>
        <dialog class="guide-viewer" aria-labelledby="guide-plate-title">
          <div class="guide-viewer__bar">
            <h2 id="guide-plate-title"></h2>
            <button type="button" data-close autofocus>Close <span aria-hidden="true">×</span></button>
          </div>
          <img alt="">
          <div class="guide-viewer__bar">
            <button type="button" data-step="-1"><span aria-hidden="true">←</span> Previous</button>
            <span role="status" aria-atomic="true"></span>
            <button type="button" data-step="1">Next <span aria-hidden="true">→</span></button>
          </div>
        </dialog>
        <script src="/assets/practice-library.js?v=<?= filemtime(app_path('assets/practice-library.js')) ?>" defer></script>
      <?php endif; ?>
      <?php $sourceUrl = trim((string)($meta['source_url'] ?? '')); $sourceScheme = parse_url($sourceUrl, PHP_URL_SCHEME); ?>
      <?php if ($sourceUrl !== '' && ($sourceUrl[0] === '/' || in_array($sourceScheme, ['http', 'https'], true))): ?>
      <p class="blog-post__source"><span>Related page</span><a href="<?= e($sourceUrl) ?>">Open the page shown in this guide</a></p>
      <?php endif; ?>
      <?php if ($practiceGuide): ?></div><?php endif; ?>
    </article>

    <?php if ($practiceGuide): ?>
    <?php if ($related): ?>
    <section class="guide-related" aria-labelledby="guide-related-title">
      <h2 id="guide-related-title">Related guides</h2>
      <ul>
        <?php foreach ($related as $item): ?>
          <li><a href="/blog/<?= e(rawurlencode($item['slug'])) ?>"><?= e($item['title']) ?><span class="guide-arrow" aria-hidden="true">→</span></a></li>
        <?php endforeach; ?>
      </ul>
    </section>
    <?php endif; ?>
    <aside class="blog-post__cta">
      <div><h2>Planning a consultation?</h2><p>Bring your reports and a list of current medicines. Seek urgent care directly for severe symptoms.</p></div>
      <a class="btn btn-primary" href="/contact#contact-form">Request a consultation</a>
    </aside>
    <?php elseif ($__modules['campaigns']): ?>
    <aside class="blog-post__cta">
      <div><span class="eyebrow"><?= e($__profile['short_name']) ?> programs</span><h2>Explore your next step</h2><p>Explore our services and ask the team which option fits your goals.</p></div>
      <a href="/#programs" class="btn btn-primary">Explore programs</a>
    </aside>
    <?php endif; ?>
  </div>
</section>
