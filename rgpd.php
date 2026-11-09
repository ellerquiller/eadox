<?php
require __DIR__ . '/includes/bootstrap.php';

$sections = require ROOT . '/includes/legal/rgpd.' . (lang() === 'en' ? 'en' : 'pt') . '.php';

public_head(t('legal_title'), 'legal', false, 'page-legal');
?>
<main id="main" class="legal" tabindex="-1">
    <header class="legal-head">
        <h1><?= th('legal_title') ?></h1>
        <p class="legal-meta"><?= th('legal_updated', LEGAL_UPDATED) ?></p>
        <p class="legal-lead"><?= th('legal_lead') ?></p>
    </header>

    <nav class="legal-toc" aria-label="<?= th('legal_toc') ?>">
        <h2><?= th('legal_toc') ?></h2>
        <ol>
            <?php foreach ($sections as [$id, $title]): ?>
                <li><a href="#<?= h($id) ?>"><?= h(preg_replace('/^\d+\.\s*/', '', $title)) ?></a></li>
            <?php endforeach; ?>
        </ol>
    </nav>

    <?php foreach ($sections as [$id, $title, $body]): ?>
        <section class="legal-section" id="<?= h($id) ?>" aria-labelledby="<?= h($id) ?>-h">
            <h2 id="<?= h($id) ?>-h"><?= h($title) ?></h2>
            <?= $body ?>
        </section>
    <?php endforeach; ?>
</main>
<?php public_foot(); ?>
