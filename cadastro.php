<?php
include 'conexao.php';

$mensagem = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  // Campos do formulário
  $nome = $_POST['nome'] ?? '';
  $telefone = $_POST['telefone'] ?? '';
  $email = $_POST['email'] ?? '';
  $rua = $_POST['rua'] ?? '';
  $numero = $_POST['numero'] ?? '';
  $bairro = $_POST['bairro'] ?? '';
  $cidade = $_POST['cidade'] ?? '';
  $estado = isset($_POST['estado']) ? strtoupper($_POST['estado']) : '';
  $complemento = $_POST['complemento'] ?? '';
  $responsavel = $_POST['responsavel'] ?? '';

  // Booleans (checkboxes)
  $whatsapp = isset($_POST['whatsapp']) ? 1 : 0;
  $sms = isset($_POST['sms']) ? 1 : 0;
  $visita = isset($_POST['visita']) ? 1 : 0;

  // Prepared INSERT ajustado para as colunas existentes:
  $stmt = $conn->prepare("
    INSERT INTO usuarios
      (nome, telefone, email, rua, numero, bairro, cidade, estado, complemento, whatsapp, sms, visita, responsavel_cadastro)
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
  ");

  if ($stmt === false) {
    $mensagem = "<p class='erro'>Erro na preparação da consulta: " . htmlspecialchars($conn->error) . "</p>";
  } else {
    // Tipos: 9 strings, 3 ints, 1 string = 13 parâmetros
    $types = 'sssssssssiiis';
    $stmt->bind_param(
      $types,
      $nome,
      $telefone,
      $email,
      $rua,
      $numero,
      $bairro,
      $cidade,
      $estado,
      $complemento,
      $whatsapp,
      $sms,
      $visita,
      $responsavel
    );

    if ($stmt->execute()) {
      $mensagem = "<p class='sucesso'>Cadastro realizado com sucesso! Aguarde o contato da nossa equipe.</p>";
    } else {
      $mensagem = "<p class='erro'>Erro ao inserir: " . htmlspecialchars($stmt->error) . "</p>";
    }

    $stmt->close();
  }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Cadastro</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="style.css">
</head>
<body class="fundo-geral">
  
  <!-- HEADER FIXO E ESTILIZADO (NÃO ALTERE) -->
  <header class="main-header">
    <img id="site-logo" class="logo-img" src="vertical_português.png" alt="Logo do Sistema" style="height:65px !important; max-height:300px !important; width:auto !important;"/> 
    <img id="site-logo" class="logo-img" src="teste12.png" alt="Logo do Sistema" style="height:200px !important; max-height:300px !important; width:auto !important;"/> 
    <div class="header-inner">

      <div class="logo-center">
        <!-- Caminho local: /mnt/data/teste12.png (copiado para o ambiente). 
             Em produção, coloque 'teste12.png' na mesma pasta do cadastro.php e troque o src para 'teste12.png' -->
        <a href="index.html" title="Voltar ao início">
      
        </a>
      </div>

      <nav class="nav-buttons">
        <a href="index.html" class="btn-header btn-primary-action">Voltar ao Início</a>
        <a href="login.php" class="btn-header btn-primary-action">Acessar Admin</a>
      </nav>

    </div>
  </header>
  <!-- FIM DO HEADER -->

  <div class="container">
    <h2>Ficha de Cadastro</h2>
    <?php echo $mensagem; ?>
    
    <form method="POST" action="cadastro.php">
      
      <div class="form-group">
        <label>Nome Completo:</label>
        <input type="text" name="nome" required>
      </div>

      <div class="form-group">
        <label>Telefone:</label>
        <input type="tel" name="telefone" required>
      </div>

      <div class="form-group">
        <label>E-mail:</label>
        <input type="email" name="email" required>
      </div>

      <hr>
      <h3>Endereço</h3>
      
      <div class="form-group">
        <label>Rua / Logradouro:</label>
        <input type="text" name="rua" required>
      </div>

      <div class="form-group">
        <label>Número:</label>
        <input type="text" name="numero" required>
      </div>

      <div class="form-group">
        <label>Bairro:</label>
        <input type="text" name="bairro" required>
      </div>
      
      <div class="form-group">
        <label>Complemento (Apto, Bloco, etc):</label>
        <input type="text" name="complemento">
      </div>

      <div class="form-group">
        <label>Cidade:</label>
        <input type="text" name="cidade" required>
      </div>

      <div class="form-group">
        <label>Estado (UF):</label>
        <input type="text" name="estado" maxlength="2" placeholder="EX: SP" required style="text-transform: uppercase;">
      </div>
      <hr>

      <div class="checkbox-group">
        <label><input type="checkbox" name="whatsapp"> Receber mensagem por WhatsApp</label>
        <label><input type="checkbox" name="sms"> Receber SMS</label>
        <label><input type="checkbox" name="visita"> Deseja receber visita</label>
      </div>

      <hr>

      <h3>Responsável pelo Cadastro</h3>
      <div class="form-group">
        <label>Nome do cadastrador:</label>
        <input type="text" name="responsavel" placeholder="Quem está preenchendo?" required>
      </div>

      <!-- removi o campo tel_resp pois a tabela não tem coluna correspondente -->
      <button type="submit" class="btn-submit">Enviar</button>
    </form>
  </div>
</body>
</html>
