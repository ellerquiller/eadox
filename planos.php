<?php
require __DIR__ . '/includes/bootstrap.php';

$rows = ['target', 'classes', 'tracking', 'justifications', 'reports', 'notifications', 'benefit'];

public_head(t('plans_page_title'), 'plans', false, 'page-plans');
?>
<main id="main" tabindex="-1">
    <section class="plans-hero">
        <h1><?= th('plans_page_title') ?></h1>
    </section>

    <section class="plan-feature plan-feature-classroom" id="classroom" aria-labelledby="pf-classroom">
        <div class="plan-feature-inner">
            <div class="plan-feature-text">
                <h2 id="pf-classroom"><?= th('plan_classroom') ?></h2>
                <p><?= th('plan_classroom_long') ?></p>
            </div>
            <a class="btn btn-outline" href="<?= h(url('index.php')) ?>?plan=classroom#contact">
                <?= th('get_in_contact') ?> <?= icon('arrow-r', 22) ?>
            </a>
        </div>
    </section>

    <div class="plans-gap" aria-hidden="true"></div>

    <section class="plan-feature plan-feature-school" id="school" aria-labelledby="pf-school">
        <div class="plan-feature-inner">
            <div class="plan-feature-text">
                <h2 id="pf-school"><?= th('plan_school') ?></h2>
                <p><?= th('plan_school_long') ?></p>
            </div>
            <a class="btn btn-outline" href="<?= h(url('index.php')) ?>?plan=school#contact">
                <?= th('get_in_contact') ?> <?= icon('arrow-r', 22) ?>
            </a>
        </div>
    </section>

    <section class="compare" aria-labelledby="compare-title">
        <h2 id="compare-title"><?= th('compare_title') ?></h2>
        <div class="table-scroll" tabindex="0" role="region" aria-labelledby="compare-title">
            <table>
                <thead>
                    <tr>
                        <th scope="col"><?= th('cmp_feature') ?></th>
                        <th scope="col"><?= th('plan_classroom') ?></th>
                        <th scope="col"><?= th('plan_school') ?></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($rows as $r): ?>
                        <tr>
                            <th scope="row"><?= th('cmp_' . $r) ?></th>
                            <td><?= th('cmp_' . $r . '_c') ?></td>
                            <td><?= th('cmp_' . $r . '_s') ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>
</main>
<?php public_foot(); ?>
