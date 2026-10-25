<?php
require __DIR__ . '/config/site.php';

$plans     = plans();
$pageTitle = t('meta.title');

/* ---------- Formulário de contacto ---------- */

$errors = [];
$old    = ['name' => '', 'email' => '', 'plan' => '', 'message' => ''];

// "Find out more" / "Get in contact" trazem o plano escolhido no URL
$planFromUrl = is_string($_GET['plan'] ?? null) ? $_GET['plan'] : '';
if (isset($plans[$planFromUrl])) {
    $old['plan'] = $planFromUrl;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $old['name']    = trim(preg_replace('/[\r\n]+/', ' ', post_str('name')));
    $old['email']   = trim(post_str('email'));
    $old['plan']    = post_str('plan');
    $old['message'] = trim(post_str('message'));

    // Campo "armadilha" para bots: redireciona de forma neutra sem avançar
    if (!empty($_POST['website'])) {
        header('Location: index.php');
        exit;
    }

    if (!csrf_valid(post_str('csrf'))) {
        $errors['form'] = t('err.session');
    }
    if ($old['name'] === '' || mb_strlen($old['name']) > 150) {
        $errors['name'] = t('contact.err_name');
    }
    if (!filter_var($old['email'], FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = t('contact.err_email');
    }
    if ($old['plan'] !== '' && !isset($plans[$old['plan']])) {
        $old['plan'] = '';
    }
    if (mb_strlen($old['message']) < 10) {
        $errors['message'] = t('contact.err_message');
    }

    if (!$errors) {
        // O email vai para a equipa, por isso fica sempre em inglês
        $subject = 'EADOX contact: ' . $old['name'];
        if (function_exists('mb_encode_mimeheader')) {
            $subject = mb_encode_mimeheader($subject, 'UTF-8');
        }
        $body = "Name: {$old['name']}\n"
              . "Email: {$old['email']}\n"
              . 'Plan: ' . ($old['plan'] !== '' ? ucfirst($old['plan']) : '-') . "\n\n"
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
        $errors['form'] = t('contact.err_send');
    }
}

$wasSent = ($_GET['sent'] ?? '') === '1';

include __DIR__ . '/includes/header.php';
?>

<main>

    <!-- HOME -->
    <section class="hero photo" id="home" aria-labelledby="hero-title" style="background-image: url('assets/img/hero.jpg')">
        <div class="hero-inner">
            <h1 id="hero-title">EADOX</h1>
            <p class="hero-lead"><?= t_h('hero.lead') ?></p>
            <ul class="hero-list">
                <?php foreach (tl('hero.list') as $item): ?>
                    <li><?= h($item) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>

        <a class="scroll-cue" href="#about">
            <span><?= t_h('hero.scroll') ?></span>
            <svg viewBox="0 0 24 40" width="22" height="36" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M12 3v32M4 27l8 8 8-8"/>
            </svg>
        </a>
    </section>

    <!-- ABOUT -->
    <section class="about" id="about" aria-labelledby="about-title">
        <div class="about-inner">
            <h2 id="about-title"><?= t_h('about.title') ?></h2>
            <div class="about-text">
                <p><?= t_h('about.p1') ?></p>
                <p><?= t_h('about.p2') ?></p>
                <p><?= t_h('about.p3') ?></p>
            </div>
            <figure class="about-figure">
                <img src="assets/img/about.jpg" alt="<?= t_h('alt.about') ?>" width="1600" height="1068" loading="lazy">
            </figure>
        </div>
    </section>

    <!-- PLANS -->
    <section class="plans photo" id="plans" aria-labelledby="plans-title" style="background-image: url('assets/img/plans-bg.jpg')">
        <h2 id="plans-title"><?= t_h('plans.title') ?></h2>
        <div class="plan-cards">
            <?php foreach ($plans as $key => $plan): ?>
                <article class="plan">
                    <div class="plan-card">
                        <h3><?= h($plan['name']) ?></h3>
                        <img src="<?= h($plan['photo']) ?>" alt="<?= h($plan['photo_alt']) ?>" width="900" height="560" loading="lazy">
                        <div class="plan-body">
                            <p class="plan-for"><?= h($plan['for']) ?></p>
                            <ul>
                                <?php foreach ($plan['features'] as $feature): ?>
                                    <li><?= h($feature) ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    </div>
                    <a class="btn-more" href="plans.php#plan-<?= h($key) ?>"><?= t_h('plans.more') ?> <span aria-hidden="true">&#10142;</span></a>
                </article>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- CONTACT -->
    <section class="contact photo" id="contact" aria-labelledby="contact-title" style="background-image: url('assets/img/contact-bg.jpg')">
        <div class="contact-inner">
            <div class="contact-head">
                <h2 id="contact-title"><?= t_h('contact.title') ?></h2>
            </div>

            <?php if ($wasSent): ?>
                <p class="notice contact-card" role="status"><?= t_h('contact.sent') ?></p>
            <?php else: ?>
                <form class="form-card contact-card" method="post" action="index.php#contact" novalidate>
                    <?= csrf_field() ?>
                    <div class="hp" aria-hidden="true">
                        <label>Website <input type="text" name="website" tabindex="-1" autocomplete="off"></label>
                    </div>

                    <?php if (isset($errors['form'])): ?>
                        <p class="notice notice-error" role="alert"><?= h($errors['form']) ?></p>
                    <?php endif; ?>

                    <div class="field">
                        <label for="c-name"><?= t_h('contact.name') ?></label>
                        <input id="c-name" name="name" type="text" autocomplete="name" required maxlength="150"
                               placeholder="<?= t_h('contact.name_ph') ?>"
                               value="<?= h($old['name']) ?>"
                               <?= isset($errors['name']) ? 'aria-invalid="true" aria-describedby="c-name-err"' : '' ?>>
                        <?php if (isset($errors['name'])): ?><p class="field-error" id="c-name-err"><?= h($errors['name']) ?></p><?php endif; ?>
                    </div>

                    <div class="field">
                        <label for="c-email"><?= t_h('contact.email') ?></label>
                        <input id="c-email" name="email" type="email" autocomplete="email" required maxlength="255"
                               placeholder="<?= t_h('contact.email_ph') ?>"
                               value="<?= h($old['email']) ?>"
                               <?= isset($errors['email']) ? 'aria-invalid="true" aria-describedby="c-email-err"' : '' ?>>
                        <?php if (isset($errors['email'])): ?><p class="field-error" id="c-email-err"><?= h($errors['email']) ?></p><?php endif; ?>
                    </div>

                    <div class="field">
                        <label for="c-plan"><?= t_h('contact.plan') ?></label>
                        <select id="c-plan" name="plan">
                            <option value=""><?= t_h('contact.plan_none') ?></option>
                            <?php foreach ($plans as $key => $plan): ?>
                                <option value="<?= h($key) ?>" <?= $old['plan'] === $key ? 'selected' : '' ?>><?= h($plan['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="field">
                        <label for="c-message"><?= t_h('contact.message') ?></label>
                        <textarea id="c-message" name="message" rows="5" required
                                  <?= isset($errors['message']) ? 'aria-invalid="true" aria-describedby="c-message-err"' : '' ?>><?= h($old['message']) ?></textarea>
                        <?php if (isset($errors['message'])): ?><p class="field-error" id="c-message-err"><?= h($errors['message']) ?></p><?php endif; ?>
                    </div>

                    <button class="btn-primary" type="submit"><?= t_h('contact.send') ?></button>
                </form>
            <?php endif; ?>
        </div>
    </section>

</main>

<?php include __DIR__ . '/includes/footer.php'; ?>
