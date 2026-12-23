<?php
use App\Services\BlogService;

$rowId = $questions ? 'questions' : 'guides';
$cardName = $questions ? 'question' : 'topic';
?>
<section class="practice-reading practice-reading--<?= $rowId ?>" id="<?= $rowId ?>" aria-labelledby="<?= $rowId ?>-heading">
    <div>
        <header>
            <h2 id="<?= $rowId ?>-heading"><?= $questions ? 'Questions <em>patients ask</em>' : 'Patient <em>guides</em>' ?></h2>
            <div class="practice-reading__actions">
                <?php if ($questions && $practiceTopics): ?>
                    <a class="practice-text-link" href="#guides">Browse topics <span aria-hidden="true">↓</span></a>
                <?php else: ?>
                    <a class="practice-text-link" href="/blog">All guides <span class="action-arrow" aria-hidden="true"></span></a>
                <?php endif; ?>
                <div class="practice-reading__controls" role="group" aria-label="<?= $questions ? 'Question controls' : 'Guide topic controls' ?>" hidden>
                    <button type="button" data-guide-prev aria-label="Previous <?= $cardName ?>" aria-controls="home-<?= $rowId ?>">←</button>
                    <button type="button" data-guide-next aria-label="Next <?= $cardName ?>" aria-controls="home-<?= $rowId ?>">→</button>
                </div>
            </div>
        </header>
        <div class="practice-reading__viewport" id="home-<?= $rowId ?>" data-motion="<?= $questions ? 'right' : 'left' ?>">
            <div class="practice-reading__grid">
                <?php foreach ($readingCards as $slug => $card): ?>
                    <?php if ($questions):
                        $topic = $card['category'] ?? '';
                        $careIcon = match ($topic) {
                            'colorectal' => 'gut-restoration', 'laparoscopy' => 'focus', 'hernia' => 'metabolic',
                            'digestive-health' => 'digestive', 'surgery' => 'clinician', 'cases' => 'program',
                            default => 'message',
                        };
                    ?>
                        <a href="/blog/<?= e(rawurlencode((string)$slug)) ?>" class="practice-question">
                            <span class="practice-question__label">
                                <?php require __DIR__.'/care-icon.php'; ?>
                                <?= $topic === 'cases' ? 'Illustrative case' : e($practiceTopics[$topic]['name'] ?? 'Guide') ?>
                            </span>
                            <h3><?= e($card['title']) ?></h3>
                            <span class="practice-question__link">Read guide <span class="action-arrow" aria-hidden="true"></span></span>
                        </a>
                    <?php else:
                        $cover = BlogService::topicArt((string)$slug);
                        $count = $practiceCounts[$slug];
                    ?>
                        <a href="/blog/category/<?= e(rawurlencode((string)$slug)) ?>" class="practice-topic">
                            <span class="practice-topic__cover">
                                <?php if ($cover !== ''): ?><img src="<?= e($cover) ?>" width="712" height="534" loading="lazy" alt=""><?php endif; ?>
                                <span><?= $count ?> <?= $count === 1 ? 'guide' : 'guides' ?></span>
                            </span>
                            <h3><?= e($card['name']) ?> <span class="action-arrow" aria-hidden="true"></span></h3>
                            <?php if (!empty($card['description'])): ?><p><?= e($card['description']) ?></p><?php endif; ?>
                        </a>
                    <?php endif; ?>
                <?php endforeach; ?>
            </div>
        </div>
        <span class="sr-only" data-guide-status role="status"></span>
    </div>
</section>
