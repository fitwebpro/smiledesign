<?php
// Configurações básicas
// ==========================
$destinatario = "teamhard.consultoria@gmail.com"; // E-mail que vai receber os leads
$assunto      = "Novo agendamento de avaliação - Smile Design";

// URL da página de agradecimento (ajuste o caminho se necessário)
$url_sucesso  = "obrigado.html";
// Caso queira voltar para o formulário em caso de erro:
$url_erro     = "index.php#contato";

// Verifica se é POST
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: $url_erro");
    exit;
}

// Sanitização básica
function limpar_dado($dado) {
    $dado = trim($dado);
    $dado = stripslashes($dado);
    $dado = htmlspecialchars($dado, ENT_QUOTES, 'UTF-8');
    return $dado;
}

// Coleta e limpa os dados
$nome       = isset($_POST["nome"]) ? limpar_dado($_POST["nome"]) : "";
$telefone   = isset($_POST["telefone"]) ? limpar_dado($_POST["telefone"]) : "";
$tratamento = isset($_POST["tratamento"]) ? limpar_dado($_POST["tratamento"]) : "";

// Validação simples
$erros = [];

if (empty($nome)) {
    $erros[] = "Nome é obrigatório.";
}

if (empty($telefone)) {
    $erros[] = "Telefone é obrigatório.";
}

if (empty($tratamento)) {
    $erros[] = "Tratamento de interesse é obrigatório.";
}

// Se houver erros, volta para o formulário
if (!empty($erros)) {
    // Você pode guardar numa sessão e mostrar no front, mas para começar:
    header("Location: $url_erro");
    exit;
}

// Monta o corpo do e-mail
$data_hora = date("d/m/Y H:i");

$mensagem  = "Novo pedido de agendamento de avaliação - Smile Design\n\n";
$mensagem .= "Data/Hora: $data_hora\n";
$mensagem .= "Nome: $nome\n";
$mensagem .= "Telefone (WhatsApp): $telefone\n";
$mensagem .= "Tratamento de interesse: $tratamento\n\n";
$mensagem .= "Origem: Landing Page Smile Design\n";

// Cabeçalhos
// ===========================================
// Recomendações HostGator: usar um e-mail do próprio domínio como remetente
$from_email = "naoresponder@seu-dominio.com.br"; // ajuste para um e-mail válido do domínio do site

$headers  = "From: Smile Design <{$from_email}>\r\n";
$headers .= "Reply-To: {$nome} <{$from_email}>\r\n";
$headers .= "MIME-Version: 1.0\r\n";
$headers .= "Content-Type: text/plain; charset=UTF-8\r\n";

// Envia o e-mail
$enviado = mail($destinatario, $assunto, $mensagem, $headers);

// Redireciona
if ($enviado) {
    header("Location: $url_sucesso");
    exit;
} else {
    // Se falhar o envio, você pode redirecionar para o formulário ou para uma página de erro
    header("Location: $url_erro");
    exit;
}