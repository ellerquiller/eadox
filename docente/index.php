<?php
require __DIR__ . '/../includes/bootstrap.php';
require ROOT . '/includes/data_teacher.php';
require ROOT . '/includes/panel_ui.php';

$user = require_role('docente');
$ctx  = teacher_ctx($user);
$did  = (int) $ctx['docente_id'];
$now  = new DateTimeImmutable('now');
$counts  = teacher_counts($did, $now);
$classes = teacher_class_cards($did, $now);
$activity = teacher_activity($did, 5);

app_head($user, t('nav_home'), 'home', 'page-teacher-home');
?>
<h1><?= th('greet', explode(' ', $user['nome'])[0]) ?></h1>
<p class="subtitle"><?= h(date_long($now)) ?><?= $ctx['especialidade'] ? ' · ' . h($ctx['especialidade']) : '' ?></p>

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
<?php app_foot();
