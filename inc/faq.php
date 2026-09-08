<?php
declare(strict_types=1);
/** @var array $faq */
$faqTitle = $faqTitle ?? 'Частые вопросы';
if (empty($faq)) {
    return;
}
?>
<section class="section" id="faq">
    <div class="wrap wrap--text">
        <h2><?= e($faqTitle) ?></h2>
        <div class="faq">
            <?php foreach ($faq as $i => $item): ?>
                <details class="faq__item"<?= $i === 0 ? ' open' : '' ?>>
                    <summary><?= e($item['q']) ?></summary>
                    <p><?= e($item['a']) ?></p>
                </details>
            <?php endforeach; ?>
        </div>
    </div>
</section>
