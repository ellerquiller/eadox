<?php
require __DIR__ . '/../includes/bootstrap.php';
require ROOT . '/includes/data_director.php';

$user = require_role('diretor');
director_ctx($user);
$teachers = director_teachers();

app_head($user, t('nav_teachers'), 'teachers', 'page-teachers');
?>
<h1><?= th('all_teachers_title') ?></h1>
<p class="subtitle"><?= th('school_teachers_line', count($teachers)) ?></p>

<?php if (!$teachers): ?><p class="muted"><?= th('no_teachers') ?></p><?php endif; ?>
<ul class="row-cards">
    <?php foreach ($teachers as $t): ?>
        <?php $meta = ($t['especialidade'] ?: '-') . ' · ' . $t['numero_mecanografico'] . ' · ' . $t['email']; ?>
        <li>
            <div class="card row-card">
                <?= avatar($t['foto'], 'avatar', $t['nome']) ?>
                <span class="rc-main">
                    <strong><?= h($t['nome']) ?></strong>
                    <small><?= h($meta) ?></small>
                </span>
                <span class="rc-side">
                    <span class="tag st-none"><?= th('n_classes', $t['turmas']) ?></span>
                    <span class="tag st-none"><?= th('n_students', $t['alunos']) ?></span>
                    <?php if ($t['pendentes']): ?><span class="tag st-watch"><?= th('n_pending', $t['pendentes']) ?></span><?php endif; ?>
                </span>
            </div>
        </li>
    <?php endforeach; ?>
</ul>
<?php app_foot();
