<?php
require __DIR__ . '/../includes/bootstrap.php';
require_once ROOT . '/includes/data_director.php';

$user = require_role('funcionario');

$errors     = [];
$newStudent = ['nome' => '', 'email' => '', 'numero' => '', 'turma' => ''];

if (is_post()) {
    if (!csrf_ok()) {
        flash('error', t('err_session_expired'));
        redirect('secretaria/alunos.php');
    }

    if (input('action') === 'create_student') {
        $newStudent['nome']   = trim(preg_replace('/\s+/', ' ', input('nome')));
        $newStudent['email']  = strtolower(input('email'));
        $newStudent['numero'] = input('numero_aluno');
        $newStudent['turma']  = input('turma_id');
        $password = is_string($_POST['password'] ?? null) ? $_POST['password'] : '';
        $turmaId  = (int) $newStudent['turma'] ?: null;

        if ($newStudent['nome'] === '' || mb_strlen($newStudent['nome']) > 150) {
            $errors['nome'] = t('err_name');
        }
        if (!filter_var($newStudent['email'], FILTER_VALIDATE_EMAIL) || mb_strlen($newStudent['email']) > 255) {
            $errors['email'] = t('err_email');
        }
        if ($newStudent['numero'] === '' || mb_strlen($newStudent['numero']) > 50) {
            $errors['numero'] = t('err_student_number');
        }
        if ($turmaId !== null && !db_val('SELECT 1 FROM turmas WHERE id = ? LIMIT 1', [$turmaId])) {
            $errors['turma'] = t('err_class');
        }
        if (mb_strlen($password) < PASSWORD_MIN) {
            $errors['password'] = t('err_password_short', PASSWORD_MIN);
        } elseif (strlen($password) > 72) {
            $errors['password'] = t('err_password_long');
        }

        if (!$errors) {
            $err = director_create_student(
                $newStudent['nome'],
                $newStudent['email'],
                $password,
                $newStudent['numero'],
                $turmaId
            );
            if ($err) {
                $errors['form'] = t($err);
            } else {
                flash('success', t('flash_student_created'));
                redirect('secretaria/alunos.php');
            }
        }
    }
}

$classes = db_all('SELECT id, nome, curso, ano_letivo FROM turmas ORDER BY ano_letivo DESC, nome');
$students = db_all(
    'SELECT a.id, a.numero_aluno, u.nome, u.email, u.foto, t.nome AS turma, t.curso
       FROM alunos a
       JOIN utilizadores u ON u.id = a.utilizador_id
       LEFT JOIN turmas t ON t.id = a.turma_id
      ORDER BY u.nome'
);

app_head($user, t('nav_students'), 'students', 'page-students page-office');
?>
<h1><?= th('all_students_title') ?></h1>

<section class="card block-gap" aria-labelledby="new-student-title">
    <h2 class="card-title" id="new-student-title"><?= th('new_student') ?></h2>
    <p class="muted"><?= th('new_student_hint') ?></p>

    <?php if (isset($errors['form'])): ?><p class="form-error" role="alert"><?= h($errors['form']) ?></p><?php endif; ?>

    <form method="post" action="<?= h(url('secretaria/alunos.php')) ?>" class="form-grid block-gap-sm" novalidate>
        <?= csrf_field() ?>
        <input type="hidden" name="action" value="create_student">

        <div class="field">
            <label for="n-name"><?= th('f_name') ?></label>
            <input id="n-name" name="nome" type="text" required maxlength="150" value="<?= h($newStudent['nome']) ?>"
                   <?= isset($errors['nome']) ? 'aria-invalid="true" aria-describedby="n-name-err"' : '' ?>>
            <?php if (isset($errors['nome'])): ?><p class="field-error" id="n-name-err"><?= h($errors['nome']) ?></p><?php endif; ?>
        </div>

        <div class="field">
            <label for="n-email"><?= th('f_email') ?></label>
            <input id="n-email" name="email" type="email" required maxlength="255" value="<?= h($newStudent['email']) ?>"
                   <?= isset($errors['email']) ? 'aria-invalid="true" aria-describedby="n-email-err"' : '' ?>>
            <?php if (isset($errors['email'])): ?><p class="field-error" id="n-email-err"><?= h($errors['email']) ?></p><?php endif; ?>
        </div>

        <div class="field">
            <label for="n-number"><?= th('id_number') ?></label>
            <input id="n-number" name="numero_aluno" type="text" required maxlength="50" value="<?= h($newStudent['numero']) ?>"
                   <?= isset($errors['numero']) ? 'aria-invalid="true" aria-describedby="n-number-err"' : '' ?>>
            <?php if (isset($errors['numero'])): ?><p class="field-error" id="n-number-err"><?= h($errors['numero']) ?></p><?php endif; ?>
        </div>

        <div class="field">
            <label for="n-class"><?= th('class') ?></label>
            <select id="n-class" name="turma_id"
                    <?= isset($errors['turma']) ? 'aria-invalid="true" aria-describedby="n-class-err"' : '' ?>>
                <option value=""><?= th('no_class_option') ?></option>
                <?php foreach ($classes as $c): ?>
                    <option value="<?= (int) $c['id'] ?>"<?= (string) $c['id'] === $newStudent['turma'] ? ' selected' : '' ?>>
                        <?= h($c['nome'] . ($c['curso'] ? ' · ' . $c['curso'] : '')) ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <?php if (isset($errors['turma'])): ?><p class="field-error" id="n-class-err"><?= h($errors['turma']) ?></p><?php endif; ?>
        </div>

        <div class="field">
            <label for="n-pass"><?= th('f_create_password') ?></label>
            <input id="n-pass" name="password" type="password" autocomplete="new-password" required minlength="<?= PASSWORD_MIN ?>"
                   placeholder="<?= h(t('password_placeholder', PASSWORD_MIN)) ?>"
                   <?= isset($errors['password']) ? 'aria-invalid="true" aria-describedby="n-pass-err"' : '' ?>>
            <?php if (isset($errors['password'])): ?><p class="field-error" id="n-pass-err"><?= h($errors['password']) ?></p><?php endif; ?>
        </div>

        <div class="field field-full">
            <button class="btn" type="submit"><?= th('create_student') ?></button>
        </div>
    </form>
</section>

<section class="block-gap" aria-labelledby="students-title">
    <div class="sec-head"><h2 id="students-title"><?= th('all_students_title') ?></h2></div>
    <?php if (!$students): ?><p class="muted"><?= th('no_students') ?></p><?php endif; ?>
    <ul class="row-cards">
        <?php foreach ($students as $s): ?>
            <li>
                <div class="card row-card">
                    <?= avatar($s['foto'], 'avatar', $s['nome']) ?>
                    <span class="rc-main">
                        <strong><?= h($s['nome']) ?></strong>
                        <small><?= h(($s['turma'] ?? t('no_class_option')) . ' · ' . $s['numero_aluno'] . ' · ' . $s['email']) ?></small>
                    </span>
                </div>
            </li>
        <?php endforeach; ?>
    </ul>
</section>
<?php app_foot();
