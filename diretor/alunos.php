<?php
require __DIR__ . '/../includes/bootstrap.php';
require ROOT . '/includes/data_director.php';

$user = require_role('diretor');
director_ctx($user);

$sort = input('sort', 'recommended', 'get');
if (!in_array($sort, ['recommended', 'best', 'name', 'class'], true)) $sort = 'recommended';
$turma = (int) input('turma', '0', 'get') ?: null;

$students = director_students($turma, $sort);
$classes  = director_classes();

app_head($user, t('nav_students'), 'students', 'page-students');
?>
<h1><?= th('all_students_title') ?></h1>

<nav class="chips" aria-label="<?= th('class') ?>">
    <a class="chip<?= $turma === null ? ' is-on' : '' ?>" href="<?= h(url('diretor/alunos.php')) ?>"><?= th('filter_all') ?></a>
    <?php foreach ($classes as $c): ?>
        <a class="chip<?= $c['id'] === $turma ? ' is-on' : '' ?>" href="<?= h(url('diretor/alunos.php?turma=' . $c['id'])) ?>"><?= h($c['nome']) ?></a>
    <?php endforeach; ?>
</nav>

<form class="sort-bar" method="get">
    <?php if ($turma): ?><input type="hidden" name="turma" value="<?= (int) $turma ?>"><?php endif; ?>
    <label for="sort"><?= th('sort_by') ?>:</label>
    <select id="sort" name="sort" data-autosubmit>
        <?php foreach (['recommended', 'best', 'name', 'class'] as $o): ?>
            <option value="<?= $o ?>"<?= $sort === $o ? ' selected' : '' ?>><?= th('sort_' . $o) ?></option>
        <?php endforeach; ?>
    </select>
    <?= icon('filter', 20) ?>
    <noscript><button class="btn btn-small" type="submit"><?= th('apply') ?></button></noscript>
</form>

<?php if (!$students): ?><p class="muted"><?= th('no_students') ?></p><?php endif; ?>
<ul class="student-list">
    <?php foreach ($students as $s): ?>
        <li>
            <a href="<?= h(url('diretor/aluno.php?id=' . (int) $s['id'])) ?>">
                <?= avatar($s['foto'], 'avatar avatar-md', '') ?>
                <span class="st-name"><?= h($s['nome']) ?></span>
                <span class="st-class"><?= h($s['turma'] ?? '-') ?></span>
                <span class="st-bar" role="img" aria-label="<?= $s['rate'] === null ? th('no_data') : th('attendance_n', pct($s['rate'], 0)) ?>">
                    <span style="width: <?= h($s['rate'] ?? 0) ?>%"></span></span>
                <span class="st-pct"><?= $s['rate'] === null ? '-' : h(pct($s['rate'], 0)) ?></span>
                <?= icon('chevron', 26) ?>
            </a>
        </li>
    <?php endforeach; ?>
</ul>
<?php app_foot();
