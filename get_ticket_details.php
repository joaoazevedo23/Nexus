<?php

// ---------------------------------------------------------------------
// 1. CONFIGURAÇÃO DO BANCO DE DADOS - *** ATUALIZE ESTES VALORES ***
// ---------------------------------------------------------------------
$servername = "localhost"; 
$username = "root"; 
$password = "";    
$dbname = "nexus_db"; 

header('Content-Type: application/json');

// ---------------------------------------------------------------------
// 2. CONEXÃO COM O BANCO DE DADOS
// ---------------------------------------------------------------------
$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    echo json_encode(["success" => false, "message" => "Conexão falhou: " . $conn->connect_error]);
    exit();
}

// ---------------------------------------------------------------------
// 3. PROCESSAMENTO DA REQUISIÇÃO (GET)
// ---------------------------------------------------------------------
if ($_SERVER["REQUEST_METHOD"] == "GET" && isset($_GET['id'])) {
    
    $id = intval($_GET['id']);

    if ($id <= 0) {
         echo json_encode(["success" => false, "message" => "ID do chamado inválido."]);
         $conn->close();
         exit();
    }

    // 4. BUSCA NO BANCO DE DADOS
    $sql = "SELECT 
                id_chamado, 
                titulo, 
                descricao_detalhada, 
                equipamento_afetado, 
                status, 
                prioridade, 
                DATE_FORMAT(data_abertura, '%Y-%m-%d %H:%i') AS data_abertura 
            FROM CHAMADOS 
            WHERE id_chamado = ?";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $ticket_data = $result->fetch_assoc();
        echo json_encode(["success" => true, "data" => $ticket_data]);
    } else {
        echo json_encode(["success" => false, "message" => "Chamado não encontrado."]);
    }

    $stmt->close();
} else {
    echo json_encode(["success" => false, "message" => "Método não permitido ou ID ausente."]);
}

$conn->close();
?>