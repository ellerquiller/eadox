<?php
session_start();
require __DIR__ . '/config/site.php';

/* ---------- Dados da página ---------- */

// Formas geométricas do hero: [x%, y%, tamanho px, rotação deg]
$shapes = [
    [8,  6, 150, -12], [52,  4,  80,   0], [30, 36,  70,  14],
    [70, 32, 100,  28], [4, 58, 110,   0], [48, 66,  90,  18],
    [78, 70,  70, -10],
];

$plans = [
    'classroom' => [
        'name'     => 'Classroom',
        'for'      => 'One teacher, one or more classes.',
        'features' => ['Record absences per subject', 'Students send justifications', 'Summary per class'],
    ],
    'school' => [
        'name'     => 'School',
        'for'      => 'A whole school, from students to staff.',
        'features' => ['Everything in Classroom', 'All classes, teachers and students', 'Notifications for every change', 'Reports per term'],
    ],
    'network' => [
        'name'     => 'Network',
        'for'      => 'Groups of schools managed together.',
        'features' => ['Everything in School', 'Several schools, one administration', 'Setup and support from our team'],
    ],
];

// Se o utilizador estiver logado, redireciona para o perfil/dashboard; senão, vai para o login
$accountUrl = isset($_SESSION['user_id']) ? 'perfil.php' : 'login.php';
$pageTitle  = 'EADOX | All your absences in one place';

/* ---------- Formulário de contacto ---------- */

if (empty($_SESSION['csrf'])) {
    $_SESSION['csrf'] = bin2hex(random_bytes(32));
}

$errors = [];
$old    = ['name' => '', 'email' => '', 'plan' => '', 'message' => ''];

$planFromUrl = is_string($_GET['plan'] ?? null) ? $_GET['plan'] : '';
if (isset($plans[$planFromUrl])) {
    $old['plan'] = $planFromUrl;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $field = fn(string $k): string => is_string($_POST[$k] ?? null) ? $_POST[$k] : '';

    $old['name']    = trim(preg_replace('/[\r\n]+/', ' ', $field('name')));
    $old['email']   = trim($field('email'));
    $old['plan']    = $field('plan');
    $old['message'] = trim($field('message'));

    // Campo "armadilha" para bots: redireciona de forma neutra sem avançar
    if (!empty($_POST['website'])) {
        header('Location: index.php');
        exit;
    }

    if (!hash_equals($_SESSION['csrf'], $field('csrf'))) {
        $errors['form'] = 'Your session expired. Reload the page and send the message again.';
    }
    if ($old['name'] === '') {
        $errors['name'] = 'Enter your name.';
    }
    if (!filter_var($old['email'], FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Enter a valid email address, like name@school.pt.';
    }
    if ($old['plan'] !== '' && !isset($plans[$old['plan']])) {
        $old['plan'] = '';
    }
    if (mb_strlen($old['message']) < 10) {
        $errors['message'] = 'Write at least 10 characters.';
    }

    if (!$errors) {
        $subject = 'EADOX contact: ' . $old['name'];
        if (function_exists('mb_encode_mimeheader')) {
            $subject = mb_encode_mimeheader($subject, 'UTF-8');
        }
        $body = "Name: {$old['name']}\n"
              . "Email: {$old['email']}\n"
              . 'Plan: ' . ($old['plan'] ? $plans[$old['plan']]['name'] : '-') . "\n\n"
              . $old['message'];

        $sent = @mail(CONTACT_TO, $subject, $body, [
            'From'         => CONTACT_FROM,
            'Reply-To'     => $old['email'],
            'Content-Type' => 'text/plain; charset=UTF-8',
        ]);

        if ($sent) {
            header('Location: index.php?sent=1#contact');
            exit;
        }
        $errors['form'] = 'We could not send your message. Try again later or write to us directly.';
    }
}

$wasSent = ($_GET['sent'] ?? '') === '1';

include __DIR__ . '/includes/header.php';
?>

<main>

    <!-- HOME -->
    <section class="hero" id="home" aria-labelledby="hero-title">
        <div class="hero-inner">
            <div class="hero-text">
                <h1 id="hero-title">EADOX</h1>
                <p class="hero-lead">All your absences organized in one place</p>
                <ul class="hero-list">
                    <li>Easy access</li>
                    <li>Easy control</li>
                    <li>Easy find</li>
                </ul>
            </div>

            <div class="shapes" aria-hidden="true">
                <?php foreach ($shapes as $i => [$x, $y, $size, $rot]): ?>
                    <span class="shape" style="--x:<?= $x ?>%; --y:<?= $y ?>%; --s:<?= $size ?>px; --r:<?= $rot ?>deg; --i:<?= $i ?>"></span>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <a class="scroll-cue" href="#about">
        <span>Scroll for more</span>
        <svg viewBox="0 0 24 24" width="30" height="30" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M5 9l7 7 7-7"/>
        </svg>
    </a>

    <!-- ABOUT -->
    <section class="section about" id="about" aria-labelledby="about-title">
        <div class="about-inner">
            <div class="about-text">
                <h2 id="about-title">About us</h2>
                <p>EADOX keeps school absences in one place. Teachers record an absence in a few clicks, students see it right away and send a justification, and staff approve or reject it without chasing paper forms.</p>
                <p>Every absence has a clear status: pending, justified or rejected. Nobody has to ask where things stand.</p>
            </div>
            <figure class="about-figure">
                <img src="assets/img/about.svg" alt="A calendar with some days marked as absences" width="600" height="440">
            </figure>
        </div>
    </section>

    <!-- PLANS -->
    <section class="section plans" id="plans" aria-labelledby="plans-title">
        <div class="plans-inner">
            <h2 id="plans-title">Plans</h2>
            <div class="plan-list">
                <?php foreach ($plans as $key => $plan): ?>
                    <article class="plan">
                        <h3><?= h($plan['name']) ?></h3>
                        <p class="plan-for"><?= h($plan['for']) ?></p>
                        <ul>
                            <?php foreach ($plan['features'] as $feature): ?>
                                <li><?= h($feature) ?></li>
                            <?php endforeach; ?>
                        </ul>
                        <a class="btn btn-outline" href="index.php?plan=<?= h($key) ?>#contact">Ask about <?= h($plan['name']) ?></a>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- CONTACT -->
    <section class="section contact" id="contact" aria-labelledby="contact-title">
        <div class="contact-inner">
            <div class="contact-text">
                <h2 id="contact-title">Contact</h2>
                <p>Tell us about your school and we will reply by email.</p>
            </div>

            <?php if ($wasSent): ?>
                <p class="notice" role="status">Message sent. We will reply to your email soon.</p>
            <?php else: ?>
                <form class="contact-form" method="post" action="index.php#contact" novalidate>
                    <input type="hidden" name="csrf" value="<?= h($_SESSION['csrf']) ?>">
                    <div class="hp" aria-hidden="true">
                        <label>Website <input type="text" name="website" tabindex="-1" autocomplete="off"></label>
                    </div>

                    <?php if (isset($errors['form'])): ?>
                        <p class="notice notice-error" role="alert"><?= h($errors['form']) ?></p>
                    <?php endif; ?>

                    <div class="field">
                        <label for="c-name">Name</label>
                        <input id="c-name" name="name" type="text" autocomplete="name" required
                               value="<?= h($old['name']) ?>"
                               <?= isset($errors['name']) ? 'aria-invalid="true" aria-describedby="c-name-err"' : '' ?>>
                        <?php if (isset($errors['name'])): ?><p class="field-error" id="c-name-err"><?= h($errors['name']) ?></p><?php endif; ?>
                    </div>

                    <div class="field">
                        <label for="c-email">Email</label>
                        <input id="c-email" name="email" type="email" autocomplete="email" required
                               value="<?= h($old['email']) ?>"
                               <?= isset($errors['email']) ? 'aria-invalid="true" aria-describedby="c-email-err"' : '' ?>>
                        <?php if (isset($errors['email'])): ?><p class="field-error" id="c-email-err"><?= h($errors['email']) ?></p><?php endif; ?>
                    </div>

                    <div class="field">
                        <label for="c-plan">Plan you are interested in</label>
                        <select id="c-plan" name="plan">
                            <option value="">Not sure yet</option>
                            <?php foreach ($plans as $key => $plan): ?>
                                <option value="<?= h($key) ?>" <?= $old['plan'] === $key ? 'selected' : '' ?>><?= h($plan['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="field">
                        <label for="c-message">Message</label>
                        <textarea id="c-message" name="message" rows="5" required
                                  <?= isset($errors['message']) ? 'aria-invalid="true" aria-describedby="c-message-err"' : '' ?>><?= h($old['message']) ?></textarea>
                        <?php if (isset($errors['message'])): ?><p class="field-error" id="c-message-err"><?= h($errors['message']) ?></p><?php endif; ?>
                    </div>

                    <button class="btn btn-solid" type="submit">Send message</button>
                </form>
            <?php endif; ?>
        </div>
    </section>

</main>

<?php include __DIR__ . '/includes/footer.php'; ?>