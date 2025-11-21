<?php
session_start();
include 'conexao.php';

$erro = "";
$username_cookie = ""; // Variável para armazenar o valor do cookie

// 1. Lógica para LER o cookie (carregar o usuário preenchido)
if (isset($_COOKIE['admin_username'])) {
    $username_cookie = $_COOKIE['admin_username'];
}


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];
    $lembrar = isset($_POST['lembrar']) ? true : false; // Verifica o checkbox
    
    // Prepara e executa a busca do usuário no banco
    $sql = "SELECT password_hash FROM admin_users WHERE username = ?";
    
    if ($stmt = $conn->prepare($sql)) {
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows === 1) {
            $row = $result->fetch_assoc();
            $hashed_password = $row['password_hash'];
            
            // Verifica a senha
            if (password_verify($password, $hashed_password)) {
                
                // 2. Lógica para CRIAR/REMOVER o cookie após o login bem-sucedido
                if ($lembrar) {
                    // Cria o cookie que expira em 30 dias
                    setcookie('admin_username', $username, time() + (86400 * 30), "/"); 
                } else {
                    // Remove o cookie se o usuário desmarcar "Lembrar"
                    setcookie('admin_username', "", time() - 3600, "/");
                }

                $_SESSION['loggedin'] = true;
                $_SESSION['username'] = $username;
                header("Location: admin.php"); 
                exit;
            } else {
                $erro = "Usuário ou senha inválidos."; 
            }
        } else {
            $erro = "Usuário ou senha inválidos."; 
        }
    } else {
        $erro = "Erro interno ao preparar a consulta.";
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Login Admin</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="fundo-geral1">
    
    <div class="container" style="max-width: 400px; margin-top: 150px;">
        <h2>Acesso Administrativo</h2>
        
        <?php if ($erro): ?>
            <p class="erro"><?php echo $erro; ?></p>
        <?php endif; ?>
        
        <form method="POST" action="login.php">
            <div class="form-group">
                <label>Usuário:</label>
                <!-- O campo agora recebe o valor do cookie PHP -->
                <input type="text" name="username" required 
                       value="<?php echo htmlspecialchars($username_cookie); ?>"> 
            </div>
            
            <div class="form-group">
                <label>Senha:</label>
                <input type="password" name="password" required>
            </div>
            
            <!-- Checkbox de Lembrar -->
            <div class="checkbox-group">
                <label>
                    <!-- Se o cookie existir, o checkbox é marcado por padrão -->
                    <input type="checkbox" name="lembrar" <?php echo isset($_COOKIE['admin_username']) ? 'checked' : ''; ?>>
                    Lembrar Usuário
                </label>
            </div>
            
            <button type="submit" class="btn-submit" style="background-color: #0072ff;">Entrar</button>
        </form>
        
        <!-- Botão de Voltar para o Cadastro -->
        <br>
        <a href="cadastro.php">
            <button type="button" class="btn-submit" style="background-color: #6c757d;">Voltar para Cadastro</button>
        </a>
    </div>
    
</body>
</html>