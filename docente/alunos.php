<?php
require __DIR__ . '/../includes/bootstrap.php';
require_once ROOT . '/includes/data_teacher.php';
require_once ROOT . '/includes/data_director.php';

$user       = require_staff();
$isDirector = is_director($user);
$ctx        = teacher_ctx($user);          // a direção também tem linha de docente
$did        = (int) $ctx['docente_id'];

$errors     = [];
$newStudent = ['nome' => '', 'email' => '', 'numero' => '', 'turma' => ''];

// Aviso de faltas e criação de contas de aluno (só a direção)
if (is_post()) {
    if (!csrf_ok()) {
        flash('error', t('err_session_expired'));
        redirect('docente/alunos.php');
    }
    $action = input('action', 'decision');

    if ($action === 'notify') {
        $alunoId = (int) input('id');
        $nome    = (string) db_val('SELECT u.nome FROM alunos a JOIN utilizadores u ON u.id = a.utilizador_id WHERE a.id = ?', [$alunoId], '');
        if (!$isDirector) {
            flash('error', t('err_not_found'));
        } else {
            $err = notify_student_absences($alunoId);
            $err ? flash('error', t($err)) : flash('success', t('notify_sent', $nome));
        }
        $back = 'docente/alunos.php';
        $keep = [];
        if ((int) input('turma', '', 'post')) $keep['turma'] = (int) input('turma', '', 'post');
        if (in_array(input('sort', '', 'post'), ['recommended', 'best', 'name', 'class'], true)) {
            $keep['sort'] = input('sort', '', 'post');
        }
        redirect($back . ($keep ? '?' . http_build_query($keep) : ''));
    }

    if ($action === 'create_student') {
        if (!$isDirector) {
            flash('error', t('err_not_found'));
            redirect('docente/alunos.php');
        }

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
        if ($turmaId !== null && !director_class($turmaId)) {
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
                redirect('docente/alunos.php');
            }
        }
    }
}

$sort = input('sort', 'recommended', 'get');
if (!in_array($sort, ['recommended', 'best', 'name', 'class'], true)) $sort = 'recommended';
$turma    = (int) input('turma', '0', 'get') ?: null;
$students = $isDirector ? director_students($turma, $sort) : teacher_students($did, $sort, $turma);
$classes  = $isDirector ? director_classes() : teacher_classes($did);

// Pesquisa por nome, número ou turma
$q = trim((string) input('q', '', 'get'));
if ($q !== '') {
    $needle = mb_strtolower($q);
    $students = array_values(array_filter($students, function ($s) use ($needle) {
        $name = mb_strtolower((string) ($s['nome'] ?? ''));
        $turmaN = mb_strtolower((string) ($s['turma'] ?? ''));
        $numero = mb_strtolower((string) ($s['numero_aluno'] ?? ''));
        return str_contains($name, $needle)
            || str_contains($turmaN, $needle)
            || str_contains($numero, $needle);
    }));
}

app_head($user, t('nav_students'), 'students', 'page-students');
?>
<h1><?= th($isDirector ? 'all_students_title' : 'my_students') ?></h1>

<?php if ($isDirector): ?>
<section class="card block-gap" aria-labelledby="new-student-title">
    <h2 class="card-title" id="new-student-title"><?= th('new_student') ?></h2>
    <p class="muted"><?= th('new_student_hint') ?></p>

    <?php if (isset($errors['form'])): ?><p class="form-error" role="alert"><?= h($errors['form']) ?></p><?php endif; ?>

    <form method="post" action="<?= h(url('docente/alunos.php')) ?>" class="form-grid block-gap-sm" novalidate>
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
<?php endif; ?>

<nav class="chips" aria-label="<?= th('class') ?>">
    <a class="chip<?= $turma === null ? ' is-on' : '' ?>" href="<?= h(url('docente/alunos.php')) ?>"><?= th('filter_all') ?></a>
    <?php foreach ($classes as $c): ?>
        <a class="chip<?= $c['id'] === $turma ? ' is-on' : '' ?>" href="<?= h(url('docente/alunos.php?turma=' . $c['id'])) ?>"><?= h($c['nome']) ?></a>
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

<form class="search-bar block-gap-sm" method="get" action="<?= h(url('docente/alunos.php')) ?>">
    <?php if ($turma): ?><input type="hidden" name="turma" value="<?= (int) $turma ?>"><?php endif; ?>
    <input type="hidden" name="sort" value="<?= h($sort) ?>">
    <div class="field"><input type="search" name="q" value="<?= h($q) ?>" placeholder="<?= h(t('search_placeholder_students')) ?>"></div>
    <button class="btn btn-small" type="submit"><?= th('search') ?></button>
    <?php if ($q !== ''): ?><a class="btn btn-small btn-ghost" href="<?= h(url('docente/alunos.php' . ($turma ? '?turma=' . (int) $turma : ''))) ?>"><?= th('filter_all') ?></a><?php endif; ?>
</form>

<?php if (!$students): ?><p class="muted"><?= th('no_students') ?></p><?php endif; ?>
<ul class="student-list">
    <?php foreach ($students as $s): ?>
        <li<?= $isDirector ? ' class="student-row"' : '' ?>>
            <a href="<?= h(url('docente/aluno.php?id=' . (int) $s['id'])) ?>">
                <?= avatar($s['foto'], 'avatar avatar-md', '') ?>
                <span class="st-name"><?= h($s['nome']) ?></span>
                <span class="st-class"><?= h($s['turma'] ?? '-') ?></span>
                <span class="st-bar" role="img" aria-label="<?= $s['rate'] === null ? th('no_data') : th('attendance_n', pct($s['rate'], 0)) ?>">
                    <span style="width: <?= h($s['rate'] ?? 0) ?>%"></span></span>
                <span class="st-pct"><?= $s['rate'] === null ? '-' : h(pct($s['rate'], 0)) ?></span>
                <?= icon('chevron', 26) ?>
            </a>
            <?php if ($isDirector): $notice = absence_notice_key((int) $s['faltas']); ?>
                <form method="post" class="notify-form">
                    <?= csrf_field() ?>
                    <input type="hidden" name="action" value="notify">
                    <input type="hidden" name="id" value="<?= (int) $s['id'] ?>">
                    <?php if ($turma): ?><input type="hidden" name="turma" value="<?= (int) $turma ?>"><?php endif; ?>
                    <input type="hidden" name="sort" value="<?= h($sort) ?>">
                    <button class="btn btn-small" type="submit"<?= $notice ? '' : ' disabled' ?>
                            title="<?= h($notice ? t($notice) : t('notify_min')) ?>"
                            aria-label="<?= h(t('notify_absences') . ' · ' . $s['nome']) ?>">
                        <?= icon('bell', 16) ?> <?= th('notify_absences') ?>
                    </button>
                </form>
            <?php endif; ?>
        </li>
    <?php endforeach; ?>
</ul>
<?php app_foot();
