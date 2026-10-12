<?php
// Configurações do site público (landing page)
define('SITE_NAME', 'EADOX');

// Para onde chegam as mensagens do formulário de contacto
define('CONTACT_TO',   'contacto@eadox.local');   // <-- altera para o teu email
define('CONTACT_FROM', 'no-reply@eadox.local');

// Escapa texto para HTML
function h($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}
