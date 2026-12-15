# EADOX

Gestão de faltas escolares (PHP + MySQL/MariaDB). Aluno, docente, login, página inicial e planos, em **PT | ENG**.
A área de administração ainda é uma página provisória (`admin/index.php`).

## Instalar (XAMPP)
1. Copiar a pasta `eadox` para `htdocs` e abrir `http://localhost/eadox/`.
2. No phpMyAdmin criar a base de dados **eadox** (utf8mb4_unicode_ci) e importar
   `BASE DE DADOS/antigos/eadox_v2.sql`.  ⚠ Apaga e recria todas as tabelas.
3. Ligação em `config/db.php` (root, sem palavra-passe por omissão).
4. Opcional: em `config/site.php` mudar `CONTACT_TO` e `TERM_START` (1.º dia de aulas).

## Contas de demonstração (palavra-passe: `eadox1234`)
| Perfil | Email |
|---|---|
| Aluno | joao.santos@aluno.pt (e beatriz.lopes, tiago.pereira, ines.rodrigues, miguel.alves, sofia.martins, lara.pinto, duarte.matos, eva.carvalho, nuno.barbosa, alice.teixeira, bruno.azevedo, clara.moreira, daniel.rocha, ema.farias) |
| Docente | rui.costa@escola.pt · marta.silva@escola.pt · carlos.mendes@escola.pt · helena.duarte@escola.pt · pedro.nunes@escola.pt |
| Direção | jane.patterson@escola.pt (também é docente: TIC no 10.º B) |
| Admin | admin@escola.pt |
| Secretaria | (perfil `funcionario`; não há conta de demonstração) |

Turmas de demonstração: 10.º A e 11.º B (Informática), 10.º B (Ciências e Tecnologias),
11.º A (Gestão e Economia) e 12.º A (Artes Visuais) — cada disciplina tem um docente.

## Estrutura
```
index.php  planos.php  login.php  logout.php  dashboard.php  documento.php
aluno/     index, disciplinas, horario, justificacoes, presencas, perfil
docente/   index, turmas, turma (detalhe), presencas, pedidos, alunos, aluno (detalhe), equipa, relatorios, perfil
secretaria/ index, alunos (lista e novo aluno) — só perfil funcionario
admin/     index (provisório)          api/notificacoes.php
includes/  bootstrap, auth, layout, lang (+ lang/pt.php, lang/en.php), data_*.php, uploads, timetable
assets/    css (base, public, app) · js/main.js · img
uploads/   documentos das justificações (protegidos) e fotografias de perfil
```

## Como funciona (resumo)
- **Idioma**: botão PT | ENG (cookie). Textos em `includes/lang/pt.php` e `en.php`; para mudar um texto basta editar a chave nos dois.
- **Presenças**: o docente regista cada aula (Presente / Atraso / Ausente). Só as aulas registadas contam para a taxa de presença (daí o "58/68").
- **Área comum**: a direção entra na **área dos docentes** (`docente/index.php`) — uma diretora também dá aulas. O menu mostra a visão da escola (todas as turmas, todos os alunos, justificações, equipa) quando a conta tem perfil de direção.
- **Justificações**: aluno justifica (texto + **PDF obrigatório**) → docente aceita/rejeita, indicando o **motivo da rejeição** → o aluno é notificado e vê a razão. Docentes e direção podem **editar** o texto e substituir o PDF; uma rejeitada pode ser justificada de novo.
- **Avisos de faltas**: na ficha/lista de alunos, a direção envia com um botão uma mensagem pré-definida — 3 faltas: «Não se esqueça de justificar as faltas.», mais de 5: «Atenção, as faltas!», mais de 10: «Entre em contacto com seu diretor turma.».
- **Atividade recente**: cada item do painel é clicável e abre os detalhes (aula registada, pedido de justificação, turma).
- **Contas de alunos**: não há registo público (a área de login só tem o formulário de entrada). A **direção** cria as contas de aluno na área Alunos (`docente/alunos.php`). A **secretaria** (perfil `funcionario`) tem uma área própria (`secretaria/`), só com a lista de alunos e o formulário «Novo aluno», sem acesso a docentes nem à direção.
- **Equipa**: só a **direção** cria contas de docente e gere as contas de direção (`docente/equipa.php`), e cria, edita ou apaga contas de alunos (`docente/alunos.php`, `docente/aluno.php`). Não pode apagar a própria conta nem a última conta de direção.
- **Contactos**: o formulário da página inicial guarda em `contactos` (o `mail()` do XAMPP raramente envia).

## Novidades na base de dados
Tabelas novas: `horarios`, `aulas_registadas`, `contactos`, `diretores`, `pedidos_registo`
(perfis de direção e aprovação de registos; para bases já criadas há as migrações
`BASE DE DADOS/diretor.sql` e `BASE DE DADOS/registo_pedidos.sql`). Colunas novas: `faltas.horario_id`, `turmas.curso`, `utilizadores.foto`, `justificacoes.motivo_rejeicao`;
`alunos.turma_id` passou a aceitar NULL. Os dados de demonstração foram regenerados (horário, aulas e faltas coerentes).

Migrações desta versão (executar por esta ordem numa base existente):
1. `BASE DE DADOS/justificacoes_edicao.sql` — coluna `motivo_rejeicao`.
2. `BASE DE DADOS/mais_turmas.sql` — 3 turmas, 9 alunos, 2 docentes, 9 disciplinas e aulas/faltas de exemplo.
Em alternativa, reimportar `BASE DE DADOS/antigos/eadox_v2.sql` (apaga e recria tudo).

## Segurança
Prepared statements, tokens CSRF em todos os formulários, palavras-passe com `password_hash`, sessão regenerada no login,
limite de tentativas (5 falhas → 60 s), uploads validados pelo tipo real do ficheiro (as justificações exigem PDF) e abertos só por `documento.php` (com permissões).
As contas são criadas pela direção (alunos, docentes e direção) e pela secretaria (alunos).
`uploads/.htaccess` precisa de `AllowOverride All` (por omissão no XAMPP).
