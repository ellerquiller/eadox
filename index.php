<?php
require __DIR__ . '/includes/bootstrap.php';

/* ---------- Planos ---------- */
$plans = [
    'classroom' => [
        'name'     => t('plan_classroom'),
        'for'      => t('plan_classroom_for'),
        'features' => [t('plan_classroom_f1'), t('plan_classroom_f2'), t('plan_classroom_f3')],
        'image'    => 'plan-classroom.jpg',
        'alt'      => t('plan_classroom_alt'),
    ],
    'school' => [
        'name'     => t('plan_school'),
        'for'      => t('plan_school_for'),
        'features' => [t('plan_school_f1'), t('plan_school_f2'), t('plan_school_f3'), t('plan_school_f4')],
        'image'    => 'plan-school.jpg',
        'alt'      => t('plan_school_alt'),
    ],
];

/* ---------- Formulário de contacto ---------- */
$errors = [];
$old = ['name' => '', 'email' => '', 'plan' => '', 'message' => ''];

$planFromUrl = input('plan', '', 'get');
if (isset($plans[$planFromUrl])) {
    $old['plan'] = $planFromUrl;
}

if (is_post()) {
    $old['name']    = trim(preg_replace('/[\r\n]+/', ' ', input('name')));
    $old['email']   = input('email');
    $old['plan']    = input('plan');
    $old['message'] = input('message');

    if (input('website') !== '') {                       // campo-armadilha para robôs
        redirect('index.php');
    }
    if (!csrf_ok()) {
        $errors['form'] = t('err_session_expired');
    }
    if ($old['name'] === '' || mb_strlen($old['name']) > 150) {
        $errors['name'] = t('err_name');
    }
    if (!filter_var($old['email'], FILTER_VALIDATE_EMAIL) || mb_strlen($old['email']) > 255) {
        $errors['email'] = t('err_email');
    }
    if (!isset($plans[$old['plan']])) {
        $old['plan'] = '';
    }
    if (mb_strlen($old['message']) < 10) {
        $errors['message'] = t('err_message_short');
    } elseif (mb_strlen($old['message']) > 4000) {
        $errors['message'] = t('err_message_long');
    }

    if (input('privacy') !== '1') {
        $errors['privacy'] = t('err_terms');
    }

    if (!$errors) {
        db_run('INSERT INTO contactos (nome, email, plano, mensagem) VALUES (?, ?, ?, ?)',
               [$old['name'], $old['email'], $old['plan'] ?: null, $old['message']]);

        // Em XAMPP o mail() quase nunca está configurado: tentamos, mas a mensagem já ficou guardada.
        $subject = 'EADOX contact: ' . $old['name'];
        $body = "Name: {$old['name']}\nEmail: {$old['email']}\nPlan: " . ($old['plan'] ? $plans[$old['plan']]['name'] : '-')
              . "\n\n" . $old['message'];
        @mail(CONTACT_TO, $subject, $body, [
            'From'         => CONTACT_FROM,
            'Reply-To'     => $old['email'],
            'Content-Type' => 'text/plain; charset=UTF-8',
        ]);

        redirect('index.php?sent=1#contact');
    }
}

$wasSent = input('sent', '', 'get') === '1';

public_head(t('home_title'), 'home', false, 'page-home');
?>
<main id="main" tabindex="-1">

    <!-- INÍCIO -->
    <section class="hero" id="home" aria-labelledby="hero-title">
        <div class="hero-inner">
            <h1 id="hero-title"><?= h(SITE_NAME) ?></h1>
            <p class="hero-lead"><?= th('hero_lead') ?></p>
            <ul class="hero-list">
                <li><?= th('hero_b1') ?></li>
                <li><?= th('hero_b2') ?></li>
                <li><?= th('hero_b3') ?></li>
            </ul>
        </div>
        <a class="scroll-cue" href="#about">
            <span><?= th('scroll_more') ?></span>
            <?= icon('arrow-d', 34) ?>
        </a>
    </section>

    <!-- SOBRE -->
    <section class="about" id="about" aria-labelledby="about-title">
        <div class="about-inner">
            <div class="about-text">
                <p><?= th('about_p1') ?></p>
                <p><?= th('about_p2') ?></p>
            </div>
            <div class="about-media">
                <h2 id="about-title"><?= th('about_title') ?></h2>
                <img src="<?= h(asset('img/about.jpg')) ?>" alt="<?= th('about_img_alt') ?>" width="1400" height="934" loading="lazy">
            </div>
        </div>
    </section>

    <!-- PLANOS -->
    <section class="plans" id="plans" aria-labelledby="plans-title">
        <h2 id="plans-title"><?= th('plans_title') ?></h2>
        <div class="plan-grid">
            <?php foreach ($plans as $key => $plan): ?>
                <article class="plan-col">
                    <div class="plan-card">
                        <h3><?= h($plan['name']) ?></h3>
                        <img src="<?= h(asset('img/' . $plan['image'])) ?>" alt="<?= h($plan['alt']) ?>" width="900" height="600" loading="lazy">
                        <div class="plan-body">
                            <p class="plan-for"><?= h($plan['for']) ?></p>
                            <ul>
                                <?php foreach ($plan['features'] as $f): ?>
                                    <li><?= h($f) ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    </div>
                    <a class="plan-link" href="<?= h(url('planos.php')) ?>#<?= h($key) ?>">
                        <?= th('find_out_more') ?> <?= icon('arrow-r', 22) ?>
                    </a>
                </article>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- CONTACTOS -->
    <section class="contact" id="contact" aria-labelledby="contact-title">
        <div class="contact-band"><h2 id="contact-title"><?= th('contact_title') ?></h2></div>
        <div class="contact-stage">
            <?php if ($wasSent): ?>
                <div class="form-card form-done" role="status" tabindex="-1">
                    <h3><?= th('contact_sent_title') ?></h3>
                    <p><?= th('contact_sent') ?></p>
                    <a class="btn btn-light" href="<?= h(url('index.php')) ?>#contact"><?= th('contact_again') ?></a>
                </div>
            <?php else: ?>
                <form class="form-card" method="post" action="<?= h(url('index.php')) ?>#contact" novalidate>
                    <?= csrf_field() ?>
                    <div class="hp" aria-hidden="true">
                        <label>Website <input type="text" name="website" tabindex="-1" autocomplete="off"></label>
                    </div>

                    <?php if (isset($errors['form'])): ?>
                        <p class="form-error" role="alert"><?= h($errors['form']) ?></p>
                    <?php endif; ?>

                    <div class="field">
                        <label for="c-name"><?= th('f_name') ?></label>
                        <input id="c-name" name="name" type="text" autocomplete="name" required maxlength="150"
                               placeholder="John Smith" value="<?= h($old['name']) ?>"
                               <?= isset($errors['name']) ? 'aria-invalid="true" aria-describedby="c-name-err"' : '' ?>>
                        <?php if (isset($errors['name'])): ?><p class="field-error" id="c-name-err"><?= h($errors['name']) ?></p><?php endif; ?>
                    </div>

                    <div class="field">
                        <label for="c-email"><?= th('f_email') ?></label>
                        <input id="c-email" name="email" type="email" autocomplete="email" required maxlength="255"
                               placeholder="example@edu.co" value="<?= h($old['email']) ?>"
                               <?= isset($errors['email']) ? 'aria-invalid="true" aria-describedby="c-email-err"' : '' ?>>
                        <?php if (isset($errors['email'])): ?><p class="field-error" id="c-email-err"><?= h($errors['email']) ?></p><?php endif; ?>
                    </div>

                    <div class="field">
                        <label for="c-plan"><?= th('f_plan') ?></label>
                        <select id="c-plan" name="plan">
                            <option value=""><?= th('plan_not_sure') ?></option>
                            <?php foreach ($plans as $key => $plan): ?>
                                <option value="<?= h($key) ?>"<?= $old['plan'] === $key ? ' selected' : '' ?>><?= h($plan['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="field">
                        <label for="c-message"><?= th('f_message') ?></label>
                        <textarea id="c-message" name="message" rows="5" required maxlength="4000"
                                  <?= isset($errors['message']) ? 'aria-invalid="true" aria-describedby="c-message-err"' : '' ?>><?= h($old['message']) ?></textarea>
                        <?php if (isset($errors['message'])): ?><p class="field-error" id="c-message-err"><?= h($errors['message']) ?></p><?php endif; ?>
                    </div>

                    <div class="field check">
                        <input id="c-privacy" name="privacy" type="checkbox" value="1" required
                               <?= isset($errors['privacy']) ? 'aria-invalid="true" aria-describedby="c-privacy-err"' : '' ?>>
                        <div>
                            <label for="c-privacy"><?= t('consent_contact', h(url('rgpd.php'))) ?></label>
                            <?php if (isset($errors['privacy'])): ?><p class="field-error" id="c-privacy-err"><?= h($errors['privacy']) ?></p><?php endif; ?>
                        </div>
                    </div>

                    <button class="btn btn-light" type="submit"><?= th('send_message') ?></button>
                </form>
            <?php endif; ?>
        </div>
    </section>
</main>
<?php public_foot(); ?>
