<?php

// ---------------------------------------------------------------------
// 1. CONFIGURAÇÃO DO BANCO DE DADOS - *** ATUALIZE ESTES VALORES ***
// ---------------------------------------------------------------------
$servername = "localhost"; 
$username = "root"; // EX: seu_usuario_bd
$password = "";    // EX: sua_senha_bd
$dbname = "nexus_db"; 

header('Content-Type: application/json');

// ---------------------------------------------------------------------
// 2. CONEXÃO COM O BANCO DE DADOS
// ---------------------------------------------------------------------
$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    echo json_encode(["error" => "Conexão falhou: " . $conn->connect_error]);
    exit();
}

// ---------------------------------------------------------------------
// 3. CONSTRUÇÃO DA QUERY COM FILTROS
// ---------------------------------------------------------------------

$search = $_GET['search'] ?? '';
$filter = $_GET['filter'] ?? '';

$sql = "SELECT 
            id_chamado, 
            titulo, 
            status, 
            prioridade, 
            DATE_FORMAT(data_abertura, '%d/%m/%Y') AS openDate
        FROM CHAMADOS 
        WHERE 1=1"; 

$params = [];
$types = '';

// Adiciona filtro de Busca (Search)
if (!empty($search)) {
    $sql .= " AND (titulo LIKE ? OR id_chamado LIKE ? OR equipamento_afetado LIKE ?)";
    $search_term = "%" . $search . "%";
    $params[] = $search_term;
    $params[] = $search_term;
    $params[] = $search_term;
    $types .= 'sss';
}

// Adiciona filtro por Status ou Prioridade
if (!empty($filter)) {
    if ($filter == 'OPEN') {
        $sql .= " AND status = 'OPEN'";
    } elseif ($filter == 'High') {
        $sql .= " AND prioridade = 'High'";
    }
}

$sql .= " ORDER BY data_abertura DESC";


// ---------------------------------------------------------------------
// 4. EXECUÇÃO DA QUERY E RETORNO
// ---------------------------------------------------------------------

$stmt = $conn->prepare($sql);

if (!empty($types) && !empty($params)) {
    $stmt->bind_param($types, ...$params);
}

$stmt->execute();
$result = $stmt->get_result();

$tickets_list = [];
if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        // CORREÇÃO: Passa o ID numérico original e o ID formatado (NEX-)
        $row['id'] = "NEX-" . $row['id_chamado']; 
        $tickets_list[] = $row;
    }
}

echo json_encode($tickets_list);

$stmt->close();
$conn->close();

?>