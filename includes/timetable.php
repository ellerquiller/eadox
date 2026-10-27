<?php
/** Horário semanal em tabela (usado pelo aluno e pelo docente). */
declare(strict_types=1);

const TT_SLOTS = [['09:00', '10:20'], ['10:30', '11:50'], ['12:00', '13:20'],
                  ['13:30', '14:50'], ['15:00', '16:20'], ['16:30', '17:50']];

/**
 * @param array    $blocks  linhas com dia_semana, hora_inicio, hora_fim
 * @param callable $cell    fn(array $block): string  → HTML (já escapado) do conteúdo da célula
 */
function render_timetable(array $blocks, callable $cell, ?int $todayDow = null, string $class = ''): string
{
    $grid = []; $covered = [];
    foreach ($blocks as $b) {
        $start = substr($b['hora_inicio'], 0, 5);
        $end   = substr($b['hora_fim'], 0, 5);
        $first = null; $span = 0;
        foreach (TT_SLOTS as $i => [$s, $e]) {
            if ($first === null && $s <= $start && $start < $e) $first = $i;
            if ($first !== null && $s < $end && $e > $start) $span++;
        }
        if ($first === null) continue;
        $d = (int) $b['dia_semana'];
        $grid[$d][$first] = [$b, max(1, $span)];
        for ($k = 1; $k < max(1, $span); $k++) $covered[$d][$first + $k] = true;
    }

    $o = '<div class="table-scroll tt-wrap ' . h($class) . '" tabindex="0" role="region" aria-label="' . th('timetable') . '">';
    $o .= '<table class="timetable"><thead><tr><th scope="col" class="tt-title">' . th('timetable_caps') . '</th>';
    for ($d = 1; $d <= 5; $d++) {
        $o .= '<th scope="col"' . ($todayDow === $d ? ' class="is-today"' : '') . '>' . h(weekday_name($d)) . '</th>';
    }
    $o .= '</tr></thead><tbody>';
    foreach (TT_SLOTS as $i => [$s, $e]) {
        $o .= '<tr><th scope="row" class="tt-time">' . h(ltrim($s, '0') . '-' . $e) . '</th>';
        for ($d = 1; $d <= 5; $d++) {
            if (!empty($covered[$d][$i])) continue;
            $today = $todayDow === $d ? ' is-today' : '';
            if (isset($grid[$d][$i])) {
                [$b, $span] = $grid[$d][$i];
                $o .= '<td class="tt-lesson' . $today . '"' . ($span > 1 ? ' rowspan="' . $span . '"' : '') . '>' . $cell($b) . '</td>';
            } else {
                $o .= '<td class="' . trim($today) . '"></td>';
            }
        }
        $o .= '</tr>';
    }
    return $o . '</tbody></table></div>';
}
