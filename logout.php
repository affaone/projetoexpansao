<?php
session_start();

// 1. Limpa todas as variáveis de sessão
$_SESSION = array();

// 2. Se for usar cookies de sessão, destrói o cookie de sessão do navegador
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// 3. Finalmente, destrói a sessão no servidor
session_destroy();

// 4. Redireciona o usuário para a página de login
header("Location: login.php");
exit;
?>