<?php
/** Componentes visuais partilhados pelos painéis (cartões, barras, atividade). */
declare(strict_types=1);

function ui_kpi(string $icon, string|int $value, string $label, string $sub = '', string $tone = 'blue', ?string $href = null): string
{
    $inner = '<span class="kpi-ico tone-' . h($tone) . '">' . icon($icon, 20) . '</span>'
           . '<strong class="kpi-val">' . h((string) $value) . '</strong>'
           . '<span class="kpi-label">' . h($label) . '</span>'
           . ($sub !== '' ? '<small class="kpi-sub">' . h($sub) . '</small>' : '');
    return $href
        ? '<a class="card kpi-card" href="' . h(url($href)) . '">' . $inner . '</a>'
        : '<div class="card kpi-card">' . $inner . '</div>';
}

/** Cor da barra conforme o estado de assiduidade. */
function ui_bar(?float $rate): string
{
    $w = $rate === null ? 0 : max(0, min(100, $rate));
    return '<span class="bar" role="img" aria-label="' . h($rate === null ? t('no_data') : pct($rate, 0)) . '">'
         . '<span class="bar-fill st-' . att_state($rate) . '" style="width:' . h((string) $w) . '%"></span></span>';
}

function ui_pill(?float $rate): string
{
    return '<span class="pill st-' . att_state($rate) . '">' . ($rate === null ? '-' : h(pct($rate, 0))) . '</span>';
}

function ui_state(?float $rate): string
{
    return '<span class="tag st-' . att_state($rate) . '">' . th('state_' . att_state($rate)) . '</span>';
}

function ui_activity(array $items): string
{
    if (!$items) return '<p class="muted">' . th('no_activity') . '</p>';
    $o = '<ul class="activity">';
    foreach ($items as $i) {
        $inner = '<span class="dot-st dot-' . h($i['dot']) . '"></span><div><p>' . h($i['text']) . '</p>'
               . '<small>' . icon('clock', 12) . ' ' . h(time_ago($i['ts'])) . '</small></div>';
        $o .= '<li>';
        if (!empty($i['href'])) {
            $o .= '<a class="activity-item" href="' . h(url($i['href'])) . '">' . $inner
                . '<span class="act-go">' . icon('chevron', 14) . '</span></a>';
        } else {
            $o .= '<div class="activity-item">' . $inner . '</div>';
        }
        $o .= '</li>';
    }
    return $o . '</ul>';
}

function ui_cta(int $n, string $kind, string $href): string
{
    if ($n <= 0) {
        return '<section class="card cta cta-ok"><h2>' . th('cta_done_title') . '</h2><p>' . th('cta_done_text') . '</p></section>';
    }
    return '<section class="card cta"><h2>' . th('cta_' . $kind . '_title', $n) . '</h2><p>' . th('cta_' . $kind . '_text') . '</p>'
         . '<a class="btn btn-round" href="' . h(url($href)) . '">' . th('cta_' . $kind . '_btn') . ' ' . icon('chevron', 16) . '</a></section>';
}
