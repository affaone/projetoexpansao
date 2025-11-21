<?php
// export_excel.php - exporta os dados da tabela usuarios para XLS (HTML table)

// inclusão da conexão
include 'conexao.php';

// Protege (opcional): descomente se quiser exigir sessão/login
// session_start();
// if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) { header("HTTP/1.1 403 Forbidden"); exit; }

// Cabeçalhos para download como Excel (HTML table)
header("Content-Type: application/vnd.ms-excel; charset=UTF-8");
header("Content-Disposition: attachment; filename=usuarios_export_" . date('Ymd_His') . ".xls");
header("Pragma: no-cache");
header("Expires: 0");

// Query genérica: seleciona tudo (evita "unknown column")
$sql = "SELECT * FROM usuarios ORDER BY id DESC";
$result = $conn->query($sql);

if (!$result) {
    // Falha na query — mostra erro amigável
    echo "Erro na consulta: " . htmlspecialchars($conn->error);
    exit;
}

// Recupera nomes das colunas disponíveis (ordenados conforme o DB)
$fields = $result->fetch_fields();
$available = [];
foreach ($fields as $f) {
    $available[] = $f->name;
}

// Define a ordem "preferida" das colunas (aparecem nessa ordem se existirem)
$preferred_order = [
    'id','nome','telefone','email','rua','numero','bairro','cidade','estado','complemento',
    'whatsapp','sms','visita','responsavel_cadastro','tel_responsavel','data_registro','data_cadastro','created_at'
];

// Monta a lista final de colunas a exportar, preservando ordem preferida quando possível,
// e incluindo outras colunas que existam mas não estejam na lista.
$cols = [];
foreach ($preferred_order as $p) {
    if (in_array($p, $available)) $cols[] = $p;
}
// inclui quaisquer colunas restantes que não estavam na lista preferida
foreach ($available as $a) {
    if (!in_array($a, $cols)) $cols[] = $a;
}

// Map de rótulos legíveis (coluna => título de cabeçalho)
$labels = [
    'id' => 'ID',
    'nome' => 'Nome',
    'telefone' => 'Telefone',
    'email' => 'E-mail',
    'rua' => 'Rua',
    'numero' => 'Numero',
    'bairro' => 'Bairro',
    'cidade' => 'Cidade',
    'estado' => 'Estado',
    'complemento' => 'Complemento',
    'whatsapp' => 'WhatsApp',
    'sms' => 'SMS',
    'visita' => 'Visita',
    'responsavel_cadastro' => 'Responsavel',
    'tel_responsavel' => 'Telefone R',
    'data_registro' => 'Data Registro',
    'data_cadastro' => 'Data Cadastro',
    'created_at' => 'Created At'
];

// Começa saída: tabela HTML
echo "<table border='1'>";
echo "<tr>";
foreach ($cols as $c) {
    $label = isset($labels[$c]) ? $labels[$c] : $c;
    echo "<th>" . htmlspecialchars($label) . "</th>";
}
echo "</tr>";

// Escreve linhas
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        echo "<tr>";
        foreach ($cols as $c) {
            $val = isset($row[$c]) ? $row[$c] : '';

            // Normaliza booleans/flags comuns (0/1 para Sim/Não)
            if (in_array($c, ['whatsapp','sms','visita'])) {
                $val = ($val ? 'Sim' : 'Não');
            }

            // Evitar quebra de layout no Excel: converte \n para <br/>
            $val = nl2br(htmlspecialchars($val));
            echo "<td>" . $val . "</td>";
        }
        echo "</tr>";
    }
} else {
    // sem registros
    echo "<tr><td colspan='" . count($cols) . "'>Nenhum registro encontrado</td></tr>";
}

echo "</table>";
exit;
