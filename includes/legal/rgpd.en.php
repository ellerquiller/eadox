<?php
/**
 * Legal text (EN), simplified: Privacy (GDPR), Cookies and Terms.
 * Fictional / academic project. Returns a list of sections: [id, title, HTML].
 */
$e = fn(string $k): string => h(constant($k));

return [

['responsavel', '1. Who we are', '
<p><strong>' . h(SITE_NAME) . '</strong> is a <strong>fictional</strong> project created for learning purposes. It is not a real service and there is no company behind it.</p>
<p>Controller: <strong>' . $e('LEGAL_NAME') . '</strong>. Contact for privacy matters: <a href="mailto:' . $e('LEGAL_EMAIL') . '">' . $e('LEGAL_EMAIL') . '</a>.</p>
<p>We recommend that you <strong>do not use real personal data</strong> on this site. Please use made-up names and emails only.</p>
'],

['dados', '2. What data we collect and why', '
<p>We only collect what is needed for the site to work:</p>
<ul>
    <li><strong>Account:</strong> name, email and password (stored encrypted), to create your account and sign in.</li>
    <li><strong>Attendance:</strong> presences, delays, absences and justifications (text and optional file), to manage absences.</li>
    <li><strong>Contact:</strong> name, email and message sent through the form, to reply to your request.</li>
</ul>
<p>We do not sell data, we do not use it for advertising and we do not make automated decisions about users.</p>
'],

['partilha', '3. Who has access and for how long', '
<p>Each user only sees what their profile allows: students see their own data, teachers see their own students and subjects, and administration manages the system. We do not share data with third parties.</p>
<p>Data is kept only while the account exists, or until it is deleted at your request. As this is a fictional project, data may be deleted at any time.</p>
'],

['direitos', '4. Your rights', '
<p>Under the GDPR you may request <strong>access</strong>, <strong>correction</strong> or <strong>erasure</strong> of your data, as well as <strong>restriction</strong> of or <strong>objection</strong> to processing, and <strong>portability</strong>. To do so, write to <a href="mailto:' . $e('LEGAL_EMAIL') . '">' . $e('LEGAL_EMAIL') . '</a>.</p>
<p>You may also lodge a complaint with the Portuguese data protection authority (CNPD): <a href="https://www.cnpd.pt" target="_blank" rel="noopener noreferrer">www.cnpd.pt</a>.</p>
'],

['cookies', '5. Cookies', '
<p>We only use two cookies, both necessary for the site to work. We do not use advertising or tracking cookies.</p>
<div class="table-scroll" tabindex="0" role="region" aria-label="Cookies table">
<table>
    <thead>
        <tr><th scope="col">Cookie</th><th scope="col">Purpose</th><th scope="col">Duration</th></tr>
    </thead>
    <tbody>
        <tr><th scope="row"><code>eadox_sid</code></th><td>Keeps you signed in</td><td>Until the browser is closed</td></tr>
        <tr><th scope="row"><code>eadox_lang</code></th><td>Stores the chosen language (PT or ENG)</td><td>1 year</td></tr>
    </tbody>
</table>
</div>
'],

['termos', '6. Terms of use', '
<p>By creating an account or using ' . h(SITE_NAME) . ' you accept these terms:</p>
<ul>
    <li>The site is a <strong>fictional project</strong>, with no commercial purpose, and is provided as is, with no guarantee of continuous operation.</li>
    <li>You must provide made-up data and keep your password confidential.</li>
    <li>You must not try to access other users\' data, bypass the site\'s security or upload malicious files.</li>
    <li>We may suspend or delete accounts and change these texts at any time.</li>
    <li>These terms are governed by Portuguese law.</li>
</ul>
'],

];
