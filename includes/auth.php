<?php
/**
 * Autenticação: quem está ligado, a que área pertence, proteção das páginas.
 */
declare(strict_types=1);

/** Área inicial de cada perfil (a direção usa a área dos docentes). */
function home_for(string $perfil): string
{
    return match ($perfil) {
        'aluno'              => 'aluno/index.php',
        'docente', 'diretor' => 'docente/index.php',
        'funcionario'        => 'secretaria/index.php',  // secretaria
        default              => 'admin/index.php',      // administrador
    };
}

/** A conta tem perfil de direção — uma diretora é também docente. */
function is_director(array $user): bool
{
    static $cache = [];
    $id = (int) $user['id'];
    if (array_key_exists($id, $cache)) {
        return $cache[$id];
    }
    if (($user['perfil'] ?? '') === 'diretor') {
        return $cache[$id] = true;
    }
    return $cache[$id] = (bool) db_val(
        'SELECT 1 FROM diretores WHERE utilizador_id = ? AND ativo = 1 LIMIT 1', [$id], false);
}

/** Exige uma conta da área comum (docente ou direção). */
function require_staff(): array
{
    return require_role('docente', 'diretor');
}

/** Utilizador ligado (ou null). Volta à BD em cada pedido: se for bloqueado, perde o acesso logo. */
function auth_user(): ?array
{
    static $user = false;
    if ($user !== false) {
        return $user;
    }
    $id = $_SESSION['user_id'] ?? null;
    if (!is_int($id)) {
        return $user = null;
    }
    $row = db_row(
        'SELECT id, nome, email, perfil, estado, foto FROM utilizadores WHERE id = ? LIMIT 1',
        [$id]
    );
    if (!$row || $row['estado'] !== 'ativo') {
        unset($_SESSION['user_id']);
        return $user = null;
    }
    return $user = $row;
}

/** Exige sessão iniciada com um dos perfis indicados; senão redireciona. */
function require_role(string ...$roles): array
{
    $u = auth_user();
    if (!$u) {
        redirect('login.php');
    }
    if (!in_array($u['perfil'], $roles, true)) {
        redirect(home_for($u['perfil']));
    }
    return $u;
}

function login_user(array $row): void
{
    session_regenerate_id(true);
    $_SESSION['user_id'] = (int) $row['id'];
    unset($_SESSION['login_fails'], $_SESSION['login_lock']);
}

function logout_user(): void
{
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $p = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
    }
    session_destroy();
}

/* ---------------------------------------------------------------
   Contexto do aluno / docente
   --------------------------------------------------------------- */

/** Dados de aluno + turma. Se ainda não existir linha em `alunos`, cria-a. */
function student_ctx(array $user): array
{
    $row = db_row(
        'SELECT a.id AS aluno_id, a.numero_aluno, a.turma_id,
                t.nome AS turma, t.curso, t.ano_letivo
           FROM alunos a LEFT JOIN turmas t ON t.id = a.turma_id
          WHERE a.utilizador_id = ? LIMIT 1',
        [$user['id']]
    );
    if (!$row) {
        $num = 'A' . date('Y') . str_pad((string) $user['id'], 4, '0', STR_PAD_LEFT);
        db_run('INSERT INTO alunos (utilizador_id, numero_aluno, turma_id) VALUES (?, ?, NULL)', [$user['id'], $num]);
        return student_ctx($user);
    }
    return $row;
}

function teacher_ctx(array $user): array
{
    $row = db_row(
        'SELECT id AS docente_id, numero_mecanografico, especialidade
           FROM docentes WHERE utilizador_id = ? AND ativo = 1 LIMIT 1',
        [$user['id']]
    );
    if (!$row && ($user['perfil'] ?? '') === 'diretor') {
        // A direção também dá aulas: garante a linha de docente uma única vez.
        $num = 'DIR' . (int) $user['id'];
        if (!db_val('SELECT 1 FROM docentes WHERE numero_mecanografico = ? LIMIT 1', [$num])) {
            db_run(
                "INSERT INTO docentes (utilizador_id, numero_mecanografico, especialidade, ativo)
                 VALUES (?, ?, 'Direção', 1)",
                [$user['id'], $num]
            );
        }
        $row = db_row(
            'SELECT id AS docente_id, numero_mecanografico, especialidade
               FROM docentes WHERE utilizador_id = ? AND ativo = 1 LIMIT 1',
            [$user['id']]
        );
    }
    if (!$row) {
        http_response_code(403);
        exit(t('err_no_teacher'));
    }
    return $row;
}
