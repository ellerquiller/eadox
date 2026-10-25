<?php
require __DIR__ . '/config/site.php';

$plans     = plans();
$rows      = tl('compare.rows');
$pageTitle = 'EADOX | ' . t('meta.plans');

include __DIR__ . '/includes/header.php';
?>

<main>
    <header class="page-title">
        <h1><?= t_h('plans_page.title') ?></h1>
    </header>

    <?php foreach ($plans as $key => $plan): ?>
        <section class="plan-detail photo" id="plan-<?= h($key) ?>" aria-labelledby="plan-<?= h($key) ?>-title"
                 style="background-image: url('<?= h($plan['bg']) ?>')">
            <div class="plan-detail-inner">
                <h2 id="plan-<?= h($key) ?>-title"><?= h($plan['name']) ?></h2>
                <p><?= h($plan['long']) ?></p>
                <a class="btn-outline" href="index.php?plan=<?= h($key) ?>#contact">
                    <?= t_h('plans_page.contact') ?> <span aria-hidden="true">&#10142;</span>
                </a>
            </div>
        </section>
    <?php endforeach; ?>

    <section class="compare" aria-labelledby="compare-title">
        <h2 id="compare-title"><?= t_h('compare.title') ?></h2>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th scope="col"><?= t_h('compare.feature') ?></th>
                        <?php foreach ($plans as $plan): ?>
                            <th scope="col"><?= h($plan['name']) ?></th>
                        <?php endforeach; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($rows as [$feature, $classroom, $school]): ?>
                        <tr>
                            <th scope="row"><?= h($feature) ?></th>
                            <td><?= h($classroom) ?></td>
                            <td><?= h($school) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>
</main>

<?php include __DIR__ . '/includes/footer.php'; ?>
