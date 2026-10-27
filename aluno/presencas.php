<?php
require __DIR__ . '/../includes/bootstrap.php';
require ROOT . '/includes/data_student.php';

$user = require_role('aluno');
$ctx  = student_ctx($user);
$turma = $ctx['turma_id'] ? (int) $ctx['turma_id'] : null;

// mês pedido (?m=2026-10); por omissão o mês atual
$m = input('m', date('Y-m'), 'get');
if (!preg_match('/^(\d{4})-(0[1-9]|1[0-2])$/', $m, $mm)) $m = date('Y-m');
[$year, $month] = [(int) substr($m, 0, 4), (int) substr($m, 5, 2)];
$first = new DateTimeImmutable(sprintf('%04d-%02d-01', $year, $month));
$prev = $first->modify('-1 month')->format('Y-m');
$next = $first->modify('+1 month')->format('Y-m');
$days = student_month((int) $ctx['aluno_id'], $turma, $year, $month);

$count = ['present' => 0, 'justified' => 0, 'pending' => 0, 'unjustified' => 0, 'rejected' => 0, 'late' => 0];
foreach ($days as $list) foreach ($list as $l) $count[$l['status']]++;
$lessons = array_sum($count);
$absent = $count['justified'] + $count['pending'] + $count['unjustified'] + $count['rejected'];

$offset = (int) $first->format('w');            // 0 = domingo
$dim = (int) $first->format('t');
$todayKey = date('Y-m-d');
$selected = isset($days[$todayKey]) ? $todayKey : (array_key_first($days) ?? null);

// grupos visuais para as bolinhas do calendário
$dot = fn (string $s) => ['present' => 'present', 'justified' => 'justified', 'pending' => 'pending',
                          'unjustified' => 'unjustified', 'rejected' => 'unjustified', 'late' => 'late'][$s];

app_head($user, t('nav_attendance'), 'attendance', 'page-attendance');
?>
<h1><?= th('my_attendance_history') ?></h1>

<div class="cal-layout">
    <section class="calendar" aria-label="<?= h(month_name($month) . ' ' . $year) ?>">
        <div class="cal-head">
            <a href="?m=<?= h($prev) ?>" aria-label="<?= th('prev_month') ?>"><?= icon('left', 26) ?></a>
            <h2><?= h(mb_convert_case(month_name($month), MB_CASE_TITLE, 'UTF-8')) ?> <?= $year ?></h2>
            <a href="?m=<?= h($next) ?>" aria-label="<?= th('next_month') ?>"><?= icon('right', 26) ?></a>
        </div>
        <table>
            <thead><tr>
                <?php foreach ([7, 1, 2, 3, 4, 5, 6] as $wd): ?>
                    <th scope="col" abbr="<?= h(weekday_name($wd)) ?>"><?= h(mb_substr(weekday_name($wd), 0, 1)) ?></th>
                <?php endforeach; ?>
            </tr></thead>
            <tbody>
            <?php for ($cell = 0; $cell < ceil(($offset + $dim) / 7) * 7; $cell++):
                $d = $cell - $offset + 1;
                if ($cell % 7 === 0) echo '<tr>';
                if ($d < 1 || $d > $dim) { echo '<td class="cal-empty"></td>'; }
                else {
                    $key = sprintf('%04d-%02d-%02d', $year, $month, $d);
                    $list = $days[$key] ?? [];
                    $weekend = in_array($cell % 7, [0, 6], true);
                    echo '<td class="' . ($weekend ? 'is-weekend ' : '') . ($key === $todayKey ? 'is-today ' : '') . ($list ? 'has-lessons' : '') . '">';
                    if ($list) {
                        echo '<button type="button" class="cal-day" data-day="' . h($key) . '" aria-pressed="' . ($key === $selected ? 'true' : 'false') . '"><span class="cal-num">' . $d . '</span><span class="dots">';
                        foreach ($list as $l) echo '<i class="dot dot-' . $dot($l['status']) . '"></i>';
                        echo '</span></button>';
                    } else {
                        echo '<span class="cal-day"><span class="cal-num">' . $d . '</span></span>';
                    }
                    echo '</td>';
                }
                if ($cell % 7 === 6) echo '</tr>';
            endfor; ?>
            </tbody>
        </table>
    </section>

    <div class="cal-side">
        <section class="panel">
            <h2 class="panel-title"><?= th('month_summary') ?></h2>
            <dl class="stat-list">
                <div><dt><?= th('lessons_recorded') ?></dt><dd><?= $lessons ?></dd></div>
                <div><dt><?= th('attended') ?></dt><dd><?= $count['present'] + $count['late'] ?></dd></div>
                <div><dt><?= th('kpi_total_absences') ?></dt><dd><?= $absent ?></dd></div>
                <div><dt><?= th('status_late') ?></dt><dd><?= $count['late'] ?></dd></div>
            </dl>
        </section>

        <section class="panel" aria-live="polite">
            <h2 class="panel-title"><?= th('selected_day') ?></h2>
            <?php foreach ($days as $key => $list): ?>
                <div class="day-detail" data-detail="<?= h($key) ?>"<?= $key === $selected ? '' : ' hidden' ?>>
                    <p class="day-date"><?= h(date_long($key)) ?></p>
                    <ul class="history-list">
                        <?php foreach ($list as $l): ?>
                            <li><span><?= h(time_hm($l['hora_inicio'])) ?> <?= h($l['disciplina']) ?></span> <?= status_badge($l['status']) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endforeach; ?>
            <p class="muted" data-no-day<?= $selected ? ' hidden' : '' ?>><?= th('pick_a_day') ?></p>
        </section>

        <section class="panel">
            <h2 class="panel-title"><?= th('legend') ?></h2>
            <ul class="legend">
                <?php foreach (['present', 'justified', 'pending', 'unjustified', 'late'] as $k): ?>
                    <li><i class="dot dot-<?= $k ?>"></i> <?= th('status_' . $k) ?></li>
                <?php endforeach; ?>
            </ul>
        </section>
    </div>
</div>
<?php app_foot();
