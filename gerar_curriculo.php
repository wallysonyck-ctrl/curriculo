<?php
error_reporting(E_ALL & ~E_NOTICE);

// Recebe os dados
$nome = $_POST['nome'] ?? 'Sem nome';
$idade = $_POST['idade'] ?? '';
$email = $_POST['email'] ?? '';
$telefone = $_POST['telefone'] ?? '';
$endereco = $_POST['endereco'] ?? '';
$formacoes = $_POST['formacao'] ?? [];
$experiencias = $_POST['experiencia'] ?? [];
$habilidades = $_POST['habilidades'] ?? '';

// Monta o currículo
$conteudo = "
<!DOCTYPE html>
<html lang='pt-br'>
<head>
<meta charset='UTF-8'>
<title>Currículo de " . htmlspecialchars($nome) . "</title>
<style>
body {
  font-family: Arial, sans-serif;
  background: #000;
  color: #fff;
  padding: 40px;
  line-height: 1.6;
}
h1, h2 {
  border-bottom: 2px solid #fff;
  padding-bottom: 5px;
}
ul { list-style: none; padding-left: 0; }
li::before { content: '• '; color: #ccc; }
.section { margin-top: 20px; }
</style>
</head>
<body>
<h1>" . htmlspecialchars($nome) . "</h1>
<p><strong>Idade:</strong> " . htmlspecialchars($idade) . "</p>
<p><strong>Email:</strong> " . htmlspecialchars($email) . "</p>
<p><strong>Telefone:</strong> " . htmlspecialchars($telefone) . "</p>
<p><strong>Endereço:</strong> " . htmlspecialchars($endereco) . "</p>

<div class='section'>
<h2>Formação</h2>
<ul>";
foreach ($formacoes as $f) {
    if (trim($f) !== '') $conteudo .= "<li>" . htmlspecialchars($f) . "</li>";
}
$conteudo .= "</ul></div>

<div class='section'>
<h2>Experiência Profissional</h2>
<ul>";
foreach ($experiencias as $e) {
    if (trim($e) !== '') $conteudo .= "<li>" . htmlspecialchars($e) . "</li>";
}
$conteudo .= "</ul></div>

<div class='section'>
<h2>Habilidades</h2>
<p>" . nl2br(htmlspecialchars($habilidades)) . "</p>
</div>
</body>
</html>
";

// Cria o arquivo para download
$arquivo = "curriculo_" . preg_replace('/\s+/', '_', strtolower($nome)) . ".html";
header("Content-Type: text/html; charset=UTF-8");
header("Content-Disposition: attachment; filename=\"$arquivo\"");
echo $conteudo;
exit;
