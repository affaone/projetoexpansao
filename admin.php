<?php
// Início do controle de sessão e segurança
session_start();
include 'conexao.php'; // Inclui a conexão com o banco de dados

// 1. Redirecionamento de segurança: Se o usuário não estiver logado, envia para o login.
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header("Location: login.php");
    exit;
}

// 2. Busca de Dados no Banco de Dados
$sql = "SELECT * FROM usuarios ORDER BY id DESC";
$result = $conn->query($sql);

// 3. Verifica e exibe mensagem de status após a remoção (se houver)
$status_msg = '';
if (isset($_GET['status'])) {
    if ($_GET['status'] == 'removido') {
        $status_msg = '<p class="sucesso">Cadastro removido com sucesso!</p>';
    } elseif ($_GET['status'] == 'erro_bd') {
        $status_msg = '<p class="erro">Erro ao tentar remover o cadastro.</p>';
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Painel Admin</title>
    <!-- bust cache se desejar -->
    <link rel="stylesheet" href="style.css?v=2">
</head>
<body class="fundo-geral wide">
    
    <!-- HEADER FIXO E ESTILIZADO (corrigido) -->
    <header class="main-header">
            <img id="site-logo" class="logo-img" src="vertical_português.png" alt="Logo do Sistema" style="height:65px !important; max-height:300px !important; width:auto !important;"/>

      <div class="header-inner">

        <!-- LOGO centralizada (use o arquivo teste12.png) -->
        <div class="logo-center">
          <a href="index.html" title="Voltar ao início">
            <img id="site-logo" class="logo-img" src="teste12.png" alt="Logo do Sistema" style="height:200px; width:auto;">
          </a>
        </div>

        <!-- NAV à direita (botões com o mesmo estilo do cadastro) -->
        <nav class="nav-buttons">
            <a href="index.html" class="btn-header btn-primary-action">Voltar ao Início</a>
            <a href="logout.php" class="btn-header btn-primary-action">Sair</a>
        </nav>

      </div>
    </header>
    <!-- FIM DO HEADER -->

    <div class="container wide">
        
        <?php echo $status_msg; // Exibe a mensagem de status ?>
        <?php echo $status_msg; // Exibe a mensagem de status ?>

<!-- BOTÃO DE EXPORTAR PARA EXCEL -->
<div style="display:flex; justify-content:flex-end; margin-bottom:10px;">
  <a href="export_excel.php" class="btn-header btn-primary-action" style="padding:8px 14px; font-weight:700;">
    Exportar para Excel
  </a>
</div>



        
        <h2>Cadastros Realizados</h2>
        
        <!-- Tabela de Exibição dos Dados -->
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nome</th>
                    <th>Contato</th>
                    <th>Endereço Completo</th>
                    <th>Preferências</th>
                    <th>Responsável</th>
                    <th>Ação</th> <!-- COLUNA DE REMOÇÃO -->
                </tr>
            </thead>
            <tbody>
                <?php
                if ($result && $result->num_rows > 0) {
                    while($row = $result->fetch_assoc()) {
                        echo "<tr>";
                        echo "<td>" . htmlspecialchars($row['id']) . "</td>";
                        echo "<td>" . htmlspecialchars($row['nome']) . "</td>";
                        
                        // Contato (Telefone e Email)
                        echo "<td>" . htmlspecialchars($row['telefone']) . "<br><small>" . htmlspecialchars($row['email']) . "</small></td>";
                        
                        // Montando o endereço completo
                        $enderecoCompleto = htmlspecialchars($row['rua']) . ", " . htmlspecialchars($row['numero']);
                        if(!empty($row['complemento'])) {
                            $enderecoCompleto .= " (" . htmlspecialchars($row['complemento']) . ")";
                        }
                        $enderecoCompleto .= " - " . htmlspecialchars($row['bairro']);
                        $enderecoCompleto .= "<br>" . htmlspecialchars($row['cidade']) . "/" . htmlspecialchars($row['estado']);

                        echo "<td>" . $enderecoCompleto . "</td>";
                        
                        // Preferências
                        $prefs = [];
                        if($row['whatsapp']) $prefs[] = "Whats";
                        if($row['sms']) $prefs[] = "SMS";
                        if($row['visita']) $prefs[] = "Visita";
                        
                        echo "<td>" . implode(", ", $prefs) . "</td>";
                        echo "<td>" . htmlspecialchars($row['responsavel_cadastro']) . "</td>";
                        
                        // --- CÉLULA DE REMOÇÃO ---
                        echo "<td>";
                        echo "<form action='remover_usuario.php' method='POST' onsubmit=\"return confirm('Tem certeza que deseja remover o cadastro de " . addslashes($row['nome']) . "?');\">";
                        echo "<input type='hidden' name='id' value='" . htmlspecialchars($row['id']) . "'>";
                        echo "<button type='submit' class='btn-remover'> Remover </button>";
                        echo "</form>";
                        echo "</td>";
                        // --- FIM CÉLULA DE REMOÇÃO ---
                        
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='7'>Nenhum cadastro encontrado.</td></tr>"; // Colspan 7
                }
                ?>
            </tbody>
        </table>


    </div>
</body>
</html>
