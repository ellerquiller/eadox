<?php
// Configurações gerais do EADOX
define('SITE_NAME', 'EADOX');

// Para onde chegam as mensagens do formulário de contacto (além de ficarem
// guardadas na tabela `contactos`). Em XAMPP o mail() normalmente não envia,
// por isso a base de dados é sempre a "caixa de entrada" garantida.
define('CONTACT_TO',   'contacto@eadox.local');   // <-- altera para o teu email
define('CONTACT_FROM', 'no-reply@eadox.local');

// Primeiro dia de aulas do ano letivo. Aulas anteriores a esta data nunca
// aparecem como "por registar".
define('TERM_START', '2026-09-14');

// Até quantos dias para trás o docente ainda vê aulas "por registar".
define('LESSON_LOOKBACK_DAYS', 14);

// Tamanho máximo dos ficheiros enviados (bytes)
define('MAX_DOC_BYTES',    5 * 1024 * 1024);   // justificações (PDF/JPG/PNG)
define('MAX_AVATAR_BYTES', 3 * 1024 * 1024);   // fotografia de perfil

// Palavra-passe: mínimo de caracteres
define('PASSWORD_MIN', 8);

// ---------------------------------------------------------------------------
// Dados legais (página RGPD / Termos: rgpd.php). Projeto fictício.
// ---------------------------------------------------------------------------
define('LEGAL_NAME',    'EADOX (projeto fictício)');
define('LEGAL_EMAIL',   'privacidade@eadox.local');
define('LEGAL_UPDATED', '2026-11-09');                           // data da última revisão dos textos
