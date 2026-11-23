# EADOX

Gestão de faltas escolares (PHP + MySQL/MariaDB). Aluno, docente, login/registo, página inicial e planos, em **PT | ENG**.
A área de administração ainda é uma página provisória (`admin/index.php`).

## Instalar (XAMPP)
1. Copiar a pasta `eadox` para `htdocs` e abrir `http://localhost/eadox/`.
2. No phpMyAdmin criar a base de dados **eadox** (utf8mb4_unicode_ci) e importar
   `BASE DE DADOS/eadox_v2.sql`.  ⚠ Apaga e recria todas as tabelas.
3. Ligação em `config/db.php` (root, sem palavra-passe por omissão).
4. Opcional: em `config/site.php` mudar `CONTACT_TO` e `TERM_START` (1.º dia de aulas).

## Contas de demonstração (palavra-passe: `eadox1234`)
| Perfil | Email |
|---|---|
| Aluno | joao.santos@aluno.pt (e beatriz.lopes, tiago.pereira, ines.rodrigues, miguel.alves, sofia.martins) |
| Docente | rui.costa@escola.pt · marta.silva@escola.pt · carlos.mendes@escola.pt |
| Diretor | jane.patterson@escola.pt |
| Admin | admin@escola.pt |

## Estrutura
```
index.php  planos.php  login.php  register.php  logout.php  dashboard.php  documento.php
aluno/     index, disciplinas, horario, justificacoes, presencas, perfil
docente/   index, turmas, presencas, pedidos, alunos, aluno (detalhe), perfil
diretor/   index, turmas, turma (detalhe), alunos, aluno (detalhe), docentes, diretores, justificacoes, perfil
admin/     index (provisório)          api/notificacoes.php
includes/  bootstrap, auth, layout, lang (+ lang/pt.php, lang/en.php), data_*.php, uploads, timetable
assets/    css (base, public, app) · js/main.js · img
uploads/   documentos das justificações (protegidos) e fotografias de perfil
```

## Como funciona (resumo)
- **Idioma**: botão PT | ENG (cookie). Textos em `includes/lang/pt.php` e `en.php`; para mudar um texto basta editar a chave nos dois.
- **Presenças**: o docente regista cada aula (Presente / Atraso / Ausente). Só as aulas registadas contam para a taxa de presença (daí o "58/68").
- **Justificações**: aluno justifica (texto + **PDF obrigatório**) → docente aceita/rejeita → o aluno é notificado. Uma rejeitada pode ser justificada de novo.
- **Registo de alunos**: o aluno escolhe a turma e o pedido fica pendente em `pedidos_registo`. A conta só é criada quando um **docente dessa turma** aceita o pedido; até lá não consegue entrar (o login explica que aguarda aprovação).
- **Docentes**: só a **direção** cria contas de docente (`diretor/docentes.php`). A direção pode ainda editar/apagar contas de alunos e de diretores (nunca a própria, nem a última conta de direção).
- **Contactos**: o formulário da página inicial guarda em `contactos` (o `mail()` do XAMPP raramente envia).

## Novidades na base de dados
Tabelas novas: `horarios`, `aulas_registadas`, `contactos`, `diretores`, `pedidos_registo`
(perfis `diretor` e aprovação de registos; para bases já criadas há as migrações
`BASE DE DADOS/diretor.sql` e `BASE DE DADOS/registo_pedidos.sql`). Colunas novas: `faltas.horario_id`, `turmas.curso`, `utilizadores.foto`;
`alunos.turma_id` passou a aceitar NULL. Os dados de demonstração foram regenerados (horário, aulas e faltas coerentes).

## Segurança
Prepared statements, tokens CSRF em todos os formulários, palavras-passe com `password_hash`, sessão regenerada no login,
limite de tentativas (5 falhas → 60 s), uploads validados pelo tipo real do ficheiro (as justificações exigem PDF) e abertos só por `documento.php` (com permissões).
Contas só são criadas por um docente (alunos) ou pela direção (docentes).
`uploads/.htaccess` precisa de `AllowOverride All` (por omissão no XAMPP).
