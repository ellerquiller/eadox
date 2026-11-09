<?php
/**
 * Texto legal (PT) simplificado: Privacidade (RGPD), Cookies e Termos.
 * Projeto fictício / académico. Devolve uma lista de secções: [id, título, HTML].
 */
$e = fn(string $k): string => h(constant($k));

return [

['responsavel', '1. Quem somos', '
<p><strong>' . h(SITE_NAME) . '</strong> é um projeto <strong>fictício</strong>, criado para fins de aprendizagem. Não é um serviço real e não existe nenhuma empresa por trás dele.</p>
<p>Responsável: <strong>' . $e('LEGAL_NAME') . '</strong>. Contacto para assuntos de privacidade: <a href="mailto:' . $e('LEGAL_EMAIL') . '">' . $e('LEGAL_EMAIL') . '</a>.</p>
<p>Recomendamos que <strong>não use dados pessoais reais</strong> neste site. Utilize apenas nomes e emails inventados.</p>
'],

['dados', '2. Que dados recolhemos e porquê', '
<p>Recolhemos apenas o necessário para o site funcionar:</p>
<ul>
    <li><strong>Conta:</strong> nome, email e palavra-passe (guardada cifrada), para criar a conta e iniciar sessão.</li>
    <li><strong>Assiduidade:</strong> presenças, atrasos, faltas e justificações (texto e ficheiro opcional), para a gestão de faltas.</li>
    <li><strong>Contacto:</strong> nome, email e mensagem enviados pelo formulário, para responder ao pedido.</li>
</ul>
<p>Não vendemos dados, não os usamos para publicidade e não tomamos decisões automáticas sobre os utilizadores.</p>
'],

['partilha', '3. Quem tem acesso e durante quanto tempo', '
<p>Cada utilizador só vê o que o seu perfil permite: o aluno vê os seus dados, o docente vê os seus alunos e disciplinas, e a administração gere o sistema. Não partilhamos dados com terceiros.</p>
<p>Os dados são guardados apenas enquanto a conta existir, ou até serem apagados a seu pedido. Como se trata de um projeto fictício, podem ser apagados a qualquer momento.</p>
'],

['direitos', '4. Os seus direitos', '
<p>Nos termos do RGPD, pode pedir o <strong>acesso</strong>, a <strong>correção</strong> ou o <strong>apagamento</strong> dos seus dados, bem como a <strong>limitação</strong> ou <strong>oposição</strong> ao tratamento e a <strong>portabilidade</strong>. Para isso, escreva para <a href="mailto:' . $e('LEGAL_EMAIL') . '">' . $e('LEGAL_EMAIL') . '</a>.</p>
<p>Também pode apresentar reclamação junto da Comissão Nacional de Proteção de Dados (CNPD): <a href="https://www.cnpd.pt" target="_blank" rel="noopener noreferrer">www.cnpd.pt</a>.</p>
'],

['cookies', '5. Cookies', '
<p>Usamos apenas dois cookies, necessários ao funcionamento do site. Não usamos cookies de publicidade nem de seguimento.</p>
<div class="table-scroll" tabindex="0" role="region" aria-label="Quadro de cookies">
<table>
    <thead>
        <tr><th scope="col">Cookie</th><th scope="col">Finalidade</th><th scope="col">Duração</th></tr>
    </thead>
    <tbody>
        <tr><th scope="row"><code>eadox_sid</code></th><td>Mantém a sessão iniciada</td><td>Até fechar o navegador</td></tr>
        <tr><th scope="row"><code>eadox_lang</code></th><td>Guarda o idioma escolhido (PT ou ENG)</td><td>1 ano</td></tr>
    </tbody>
</table>
</div>
'],

['termos', '6. Termos de utilização', '
<p>Ao criar uma conta ou usar o ' . h(SITE_NAME) . ' aceita estes termos:</p>
<ul>
    <li>O site é um <strong>projeto fictício</strong>, sem fins comerciais, e é fornecido tal como está, sem garantias de funcionamento contínuo.</li>
    <li>Deve fornecer dados inventados e manter a sua palavra-passe confidencial.</li>
    <li>Não pode tentar aceder a dados de outros utilizadores, contornar a segurança do site ou enviar ficheiros maliciosos.</li>
    <li>Podemos suspender ou apagar contas e alterar estes textos a qualquer momento.</li>
    <li>Estes termos regem-se pela lei portuguesa.</li>
</ul>
'],

];
