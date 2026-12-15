<?php
require __DIR__ . '/../includes/bootstrap.php';

$user = require_role('funcionario');

$students = (int) db_val('SELECT COUNT(*) FROM alunos', [], 0);
$classes  = (int) db_val('SELECT COUNT(*) FROM turmas', [], 0);

app_head($user, t('nav_home'), 'home', 'page-office');
?>
<h1><?= th('welcome_back_name', $user['nome']) ?></h1>
<p class="subtitle"><?= th('office_home_text') ?></p>

<section class="card block-gap" aria-labelledby="office-students-title">
    <h2 class="card-title" id="office-students-title"><?= th('nav_students') ?></h2>
    <p class="muted"><?= th('n_students', $students) ?> · <?= th('n_classes', $classes) ?></p>
    <p class="block-gap-sm">
        <a class="btn" href="<?= h(url('secretaria/alunos.php')) ?>"><?= th('office_manage_students') ?></a>
    </p>
</section>
<?php app_foot();
