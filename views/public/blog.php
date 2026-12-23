<?php
$categoryNames = array_column($categories ?? [], 'name', 'slug');
$isLibrary = !empty($__practice);
$isTopic = $activeCategory !== null;
if ($isLibrary) {
    $topicDescriptions = array_column($categories ?? [], 'description', 'slug');
    // Preserve editorial topic order. A post without a matching category stays discoverable.
    $groups = array_fill_keys(array_keys($categoryNames), []);
    foreach ($posts as $post) {
        $group = (string)($post['category'] ?? '');
        $groups[isset($categoryNames[$group]) ? $group : ''][] = $post;
    }
    $groups = array_filter($groups);
    // Lead with the surgical instruments when available. Keep the directory in editorial order.
    $featuredGroups = isset($groups['laparoscopy']) ? ['laparoscopy' => $groups['laparoscopy']] + $groups : $groups;
    $features = [];
    foreach ($featuredGroups as $key => $guides) {
        if (empty($topicArt[$key])) continue;
        $bySlug = array_column($guides, null, 'slug');
        $menu = array_intersect_key($__practiceConfig['guide_menus'][$key] ?? [], $bySlug);
        $ordered = array_replace($menu, $bySlug);
        foreach (array_slice($ordered, 0, $isTopic ? 3 : 1) as $guide) {
            $features[] = $guide;
        }
    }
}
?>
<section class="<?= $isLibrary ? 'guide-library' . ($isTopic ? ' guide-library--topic' : '') : 'blog-page blog-editorial' ?>">
  <div class="<?= $isLibrary ? 'guide-wrap' : 'container' ?>">
    <?php if ($isLibrary): ?>
    <header class="guide-mast">
      <div>
        <?php if ($isTopic): ?>
          <a class="guide-back" href="/blog"><span aria-hidden="true">←</span> All patient guides</a>
          <h1><?= e($categoryName) ?></h1>
          <?php if (!empty($topicDescriptions[$activeCategory])): ?>
          <p><?= e($topicDescriptions[$activeCategory]) ?></p>
          <?php endif; ?>
        <?php else: ?>
          <span class="guide-label">Health library<?= $posts ? ' &nbsp; / &nbsp; ' . count($posts) . (count($posts) === 1 ? ' guide' : ' guides') : '' ?></span>
          <h1>Patient <em>guides</em></h1>
          <p>Explore symptoms, treatment options and questions to bring to your consultation.</p>
        <?php endif; ?>
        <?php if ($posts): ?>
        <div class="guide-search" role="search" hidden>
          <label for="guide-search-input" class="guide-label"><?= $isTopic ? 'Search this topic' : 'Search all guides' ?></label>
          <div class="guide-search__control">
            <svg aria-hidden="true" viewBox="0 0 24 24" width="22" height="22" stroke="currentColor" stroke-width="1.7" fill="none"><circle cx="10" cy="10" r="7"/><path d="m15 15 6 6"/></svg>
            <input id="guide-search-input" type="search" placeholder="<?= $isTopic ? 'Enter a keyword' : 'Try hernia, gallstones or reflux' ?>" autocomplete="off" maxlength="100" aria-controls="guide-results">
            <button type="button" hidden>Clear</button>
          </div>
          <p role="status" aria-atomic="true"></p>
        </div>
        <?php endif; ?>
      </div>
      <?php if ($features): ?>
      <section class="guide-feature" aria-label="Featured reading">
        <div aria-live="polite" aria-atomic="true">
          <?php foreach ($features as $index => $feature):
              $key = $feature['category'];
              $art = ($feature['image'] ?? '') ?: ($feature['og_image'] ?? '') ?: $topicArt[$key];
          ?>
          <a class="guide-slide" href="/blog/<?= e(rawurlencode($feature['slug'])) ?>"<?= $index ? ' hidden' : '' ?>>
            <span class="guide-plate"><img class="guide-illustration" src="<?= e($art) ?>" alt="" width="640" height="480" <?= $index ? 'loading="lazy"' : 'fetchpriority="high"' ?>></span>
            <span class="guide-caption">
              <span class="guide-label"><?= $key === 'cases' ? 'Illustrative example' : 'Featured guide' ?></span>
              <span><?= e($feature['title']) ?></span>
              <svg width="24" height="24" aria-hidden="true" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7" fill="none"><path d="M4 20 20 4M5 4h15v15"/></svg>
            </span>
          </a>
          <?php endforeach; ?>
        </div>
        <?php if (count($features) > 1): ?>
        <div class="guide-paging" hidden>
          <button type="button" aria-label="Previous featured guide" data-turn="-1">←</button>
          <span><b>01</b> / <?= sprintf('%02d', count($features)) ?></span>
          <button type="button" aria-label="Next featured guide" data-turn="1">→</button>
        </div>
        <?php endif; ?>
      </section>
      <?php endif; ?>
    </header>
    <?php else: ?>
    <header class="blog-editorial__header">
      <h1 class="page-title"><?= e($categoryName ?? ($__referenceSite ? 'Nebo Wellness Journal' : 'Journal')) ?></h1>
      <p><?php if (!empty($posts)): ?><?= count($posts) ?> <?= count($posts) === 1 ? 'article' : 'articles' ?> from <?= e($__profile['name']) ?>.<?php else: ?>Articles and updates from <?= e($__profile['name']) ?>.<?php endif; ?></p>
    </header>
    <?php endif; ?>

    <?php if (!empty($categories)): ?>
    <?php if ($isLibrary): ?>
    <div class="guide-browse">
      <button class="guide-topics" type="button" hidden aria-expanded="false" aria-controls="guide-topics">
        Browse topics
        <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 20 20" aria-hidden="true"><path d="m4 7 6 6 6-6"/></svg>
      </button>
    <?php endif; ?>
    <nav class="blog-categories" <?= $isLibrary ? 'id="guide-topics"' : '' ?> aria-label="<?= $isLibrary ? 'Guide topics' : 'Journal topics' ?>">
      <a href="/blog" class="pill <?= $activeCategory === null ? 'pill--active' : '' ?>"<?= $activeCategory === null ? ' aria-current="page"' : '' ?>>All</a>
      <?php foreach ($categories as $cat): ?>
        <?php $isCurrent = $activeCategory === ($cat['slug'] ?? ''); ?>
        <a href="/blog/category/<?= e($cat['slug'] ?? '') ?>"
           class="pill <?= $isCurrent ? 'pill--active' : '' ?>"<?= $isCurrent ? ' aria-current="page"' : '' ?>>
          <?= e($cat['name'] ?? $cat['slug'] ?? '') ?>
        </a>
      <?php endforeach; ?>
    </nav>
    <?php if ($isLibrary): ?>
      <?php if (!$isTopic && $posts): ?>
      <button class="guide-mode" type="button" aria-controls="guide-results" aria-pressed="false" hidden>
        <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 20 20" aria-hidden="true"><path d="M1 4h3m3 0h12M1 10h3m3 0h12M1 16h3m3 0h12"/></svg>
        List view
      </button>
      <?php endif; ?>
    </div>
    <?php endif; ?>
    <?php endif; ?>

    <?php if (empty($posts)): ?>
      <div class="empty-state">
        <p>No articles have been published here yet.</p>
        <?php if ($activeCategory !== null): ?><a class="btn btn-outline" href="/blog">Browse all articles</a><?php endif; ?>
      </div>
    <?php elseif ($isLibrary): ?>
      <div class="guide-groups" id="guide-results">
        <?php foreach ($groups as $key => $guides):
            $groupName = $categoryNames[$key] ?? 'More guides';
            $art = $topicArt[$key] ?? '';
        ?>
        <section class="guide-group" aria-label="<?= e($groupName) ?>">
          <?php if (!$isTopic): ?>
            <h2>
              <?php if ($key !== ''): ?>
              <a href="/blog/category/<?= e(rawurlencode((string)$key)) ?>">
                <?php if ($art !== ''): ?>
                <span class="guide-cover" aria-hidden="true">
                  <img class="guide-illustration" src="<?= e($art) ?>" alt="" width="640" height="480" loading="lazy">
                  <span><?= count($guides) ?> <?= count($guides) === 1 ? 'guide' : 'guides' ?></span>
                </span>
                <?php endif; ?>
                <span class="guide-topic-name"><?= e($groupName) ?> <span class="action-arrow" aria-hidden="true"></span></span>
              </a>
              <?php else: ?><?= e($groupName) ?><?php endif; ?>
            </h2>
          <?php endif; ?>
          <div class="guide-list">
            <?php foreach ($guides as $guide):
                $summary = trim((string)($guide['excerpt'] ?? $guide['summary'] ?? ''));
                $tag = $isTopic ? 'h2' : 'h3';
            ?>
              <article data-guide="<?= e(($guide['slug'] ?? '') . ' ' . $summary) ?>">
                <a class="blog-card__link" href="/blog/<?= e(rawurlencode($guide['slug'])) ?>" aria-labelledby="guide-<?= e($guide['slug']) ?>">
                  <<?= $tag ?> id="guide-<?= e($guide['slug']) ?>"><?= e($guide['title'] ?? '') ?></<?= $tag ?>>
                  <?php if ($isTopic && $summary !== ''): ?><p><?= e($summary) ?></p><?php endif; ?>
                  <span aria-hidden="true" class="guide-arrow">→</span>
                </a>
              </article>
            <?php endforeach; ?>
          </div>
          <?php if (!$isTopic && count($guides) > 4): ?>
            <button type="button" class="guide-more" hidden aria-expanded="false">Show all <?= count($guides) ?> guides</button>
          <?php endif; ?>
        </section>
        <?php endforeach; ?>
      </div>
      <p class="guide-no-match" hidden>Try another term<?= $isTopic ? ' or <a href="/blog">search all guides</a>' : '' ?>. You can also <a href="/contact">contact the practice</a>.</p>
      <script src="/assets/practice-library.js?v=<?= filemtime(app_path('assets/practice-library.js')) ?>" defer></script>
    <?php else: ?>
      <div class="blog-grid">
        <?php foreach ($posts as $index => $post): ?>
          <?php
          $postImage = $post['image'] ?? $post['og_image'] ?? ($__referenceSite ? '/assets/images/nebo-programs.webp' : '');
          $postCategory = $post['category'] ?? '';
          $publishedAt = strtotime($post['published_at'] ?? '');
          $titleId = 'journal-article-' . $index;
          ?>
          <article class="blog-card <?= $index === 0 ? 'blog-card--featured' : '' ?>">
            <a class="blog-card__link" href="/blog/<?= e($post['slug'] ?? '') ?>" aria-labelledby="<?= e($titleId) ?>">
              <?php if ($postImage !== ''): ?>
              <div class="blog-card__media">
                <img class="blog-card__image" src="<?= e($postImage) ?>" alt="<?= e($post['image_alt'] ?? '') ?>" loading="<?= $index === 0 ? 'eager' : 'lazy' ?>" decoding="async">
              </div>
              <?php endif; ?>
              <div class="blog-card__body">
                <div class="blog-card__kicker">
                  <?php if ($postCategory !== ''): ?><span class="blog-card__category"><?= e($categoryNames[$postCategory] ?? $postCategory) ?></span><?php endif; ?>
                  <?php if ($publishedAt !== false): ?><time class="blog-card__date" datetime="<?= e(date('Y-m-d', $publishedAt)) ?>"><?= e(date('M j, Y', $publishedAt)) ?></time><?php endif; ?>
                </div>
                <h2 id="<?= e($titleId) ?>" class="blog-card__title"><?= e($post['title'] ?? '') ?></h2>
                <?php if (!empty($post['excerpt'])): ?>
                  <p class="blog-card__excerpt"><?= e($post['excerpt']) ?></p>
                <?php endif; ?>
                <span class="blog-card__read" aria-hidden="true">Read article <span>→</span></span>
              </div>
            </a>
          </article>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</section>
