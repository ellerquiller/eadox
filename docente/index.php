<?php
require __DIR__ . '/../includes/bootstrap.php';
require_once ROOT . '/includes/data_teacher.php';
require_once ROOT . '/includes/data_director.php';
require_once ROOT . '/includes/panel_ui.php';

$user       = require_staff();
$isDirector = is_director($user);
$now        = new DateTimeImmutable('now');

if ($isDirector) {
    $dctx     = director_ctx($user);
    $counts   = director_counts();
    $classes  = director_classes();
    $overall  = director_overall();
    $activity = director_activity(5);
    $rateTone = match (att_state($overall['rate'])) {
        'excellent', 'good' => 'green',
        'watch'             => 'amber',
        'risk'              => 'red',
        default             => 'blue',
    };
    $line = date_long($now) . ' · ' . t('role_diretor') . ($dctx['escola'] ? ' · ' . $dctx['escola'] : '');
} else {
    $ctx      = teacher_ctx($user);
    $did      = (int) $ctx['docente_id'];
    $counts   = teacher_counts($did, $now);
    $classes  = teacher_class_cards($did, $now);
    $activity = teacher_activity($did, 5);
    $line     = date_long($now) . ($ctx['especialidade'] ? ' · ' . $ctx['especialidade'] : '');
}

app_head($user, t('nav_home'), 'home', $isDirector ? 'page-director-home' : 'page-teacher-home');
?>
<h1><?= th('greet', explode(' ', $user['nome'])[0]) ?></h1>
<p class="subtitle"><?= h($line) ?></p>

<?php if ($isDirector): ?>

<section class="kpi-row" aria-label="<?= th('summary') ?>">
    <?= ui_kpi('nav-students', $counts['students'], t('kpi_students'), t('sub_school_total'), 'blue', 'docente/alunos.php') ?>
    <?= ui_kpi('nav-teachers', $counts['teachers'], t('kpi_teachers'), t('sub_school_active'), 'navy', 'docente/equipa.php') ?>
    <?= ui_kpi('nav-attendance', $overall['rate'] === null ? '-' : pct($overall['rate'], 0), t('kpi_attendance_rate'), t('sub_school_lessons', $overall['lessons']), $rateTone, 'docente/turmas.php') ?>
    <?= ui_kpi('warn', $counts['pending'], t('kpi_requests'), $counts['pending'] ? t('sub_see_requests') : t('sub_all_good'), $counts['pending'] ? 'amber' : 'green', 'docente/pedidos.php') ?>
</section>

<div class="two-col">
    <section>
        <div class="sec-head"><h2><?= th('nav_all_classes') ?></h2><a href="<?= h(url('docente/turmas.php')) ?>"><?= th('see_all') ?> ›</a></div>
        <?php if (!$classes): ?><p class="muted"><?= th('no_classes_school') ?></p><?php endif; ?>
        <ul class="row-cards">
            <?php foreach ($classes as $c): ?>
                <?php
                $meta = ($c['curso'] ?: '-') . ' · ' . t('n_students', $c['alunos']) . ' · '
                      . ($c['diretor'] ? t('class_director_of', $c['diretor']) : t('no_class_director'));
                ?>
                <li><a class="card row-card" href="<?= h(url('docente/turma.php?id=' . $c['id'])) ?>">
                    <span class="avatar-sq"><?= h($c['nome']) ?></span>
                    <span class="rc-main">
                        <strong><?= h($c['nome']) ?></strong>
                        <small><?= h($meta) ?></small>
                        <?= ui_bar($c['rate']) ?>
                    </span>
                    <span class="rc-side">
                        <?php if ($c['risk']): ?><span class="tag st-risk"><?= th('at_risk_n', $c['risk']) ?></span><?php endif; ?>
                        <?= ui_pill($c['rate']) ?>
                    </span>
                </a></li>
            <?php endforeach; ?>
        </ul>
    </section>

    <aside>
        <section class="card">
            <h2 class="card-title"><?= th('overall_attendance') ?></h2>
            <div class="stat-pair">
                <div><small><?= th('attended') ?></small><strong><?= (int) $overall['attended'] ?></strong></div>
                <div><small><?= th('missed') ?></small><strong><?= (int) $overall['absences'] ?></strong></div>
            </div>
            <div class="mini-progress block-gap-sm"><span><?= th('kpi_attendance_rate') ?></span><b><?= $overall['rate'] === null ? '-' : h(pct($overall['rate'], 0)) ?></b></div>
            <?= ui_bar($overall['rate']) ?>
        </section>

        <section class="card">
            <h2 class="card-title"><?= th('recent_activity') ?></h2>
            <?= ui_activity($activity) ?>
        </section>

        <?= ui_cta($counts['pending'], 'director', 'docente/pedidos.php') ?>
    </aside>
</div>

<?php else: ?>

<section class="kpi-row" aria-label="<?= th('summary') ?>">
    <?= ui_kpi('nav-classes', $counts['classes'], t('kpi_classes'), '', 'blue', 'docente/turmas.php') ?>
    <?= ui_kpi('nav-students', $counts['students'], t('kpi_students'), t('sub_in_class'), 'navy', 'docente/alunos.php') ?>
    <?= ui_kpi('warn', $counts['to_record'], t('kpi_to_record'), $counts['to_record'] ? t('sub_see_attendance') : t('sub_all_good'), $counts['to_record'] ? 'amber' : 'green', 'docente/presencas.php') ?>
    <?= ui_kpi('nav-requests', $counts['pending'], t('kpi_requests'), $counts['pending'] ? t('sub_see_requests') : t('sub_all_good'), $counts['pending'] ? 'amber' : 'green', 'docente/pedidos.php') ?>
</section>

<div class="two-col">
    <section>
        <div class="sec-head"><h2><?= th('my_classes_h') ?></h2><a href="<?= h(url('docente/turmas.php')) ?>"><?= th('see_all') ?> ›</a></div>
        <?php if (!$classes): ?><p class="muted"><?= th('no_classes_teacher') ?></p><?php endif; ?>
        <ul class="row-cards">
            <?php foreach ($classes as $c): ?>
                <li><a class="card row-card" href="<?= h(url('docente/relatorios.php?turma=' . $c['id'])) ?>">
                    <span class="avatar-sq"><?= h($c['nome']) ?></span>
                    <span class="rc-main">
                        <strong><?= h($c['nome']) ?></strong>
                        <small><?= h(implode(', ', $c['disciplinas'])) ?> · <?= th('n_students', $c['alunos']) ?></small>
                        <?= ui_bar($c['rate']) ?>
                    </span>
                    <span class="rc-side">
                        <?php if ($c['risk']): ?><span class="tag st-risk"><?= th('at_risk_n', $c['risk']) ?></span><?php endif; ?>
                        <?= ui_pill($c['rate']) ?>
                    </span>
                </a></li>
            <?php endforeach; ?>
        </ul>
    </section>

    <aside>
        <section class="card">
            <h2 class="card-title"><?= th('recent_activity') ?></h2>
            <?= ui_activity($activity) ?>
        </section>
        <?= ui_cta($counts['to_record'], 'teacher', 'docente/presencas.php') ?>
    </aside>
</div>

<?php endif; ?>
<?php app_foot();
