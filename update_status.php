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
// 3. PROCESSAMENTO DA REQUISIÇÃO (POST)
// ---------------------------------------------------------------------
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    $id = intval($_POST['id']); 
    $newStatus = $_POST['status']; 

    if ($id <= 0 || $newStatus != 'CLOSED') {
         echo json_encode(["success" => false, "message" => "Dados inválidos: ID do chamado ou status de atualização não são válidos."]);
         $conn->close();
         exit();
    }

    // 4. ATUALIZAÇÃO NO BANCO DE DADOS
    $sql_update = "UPDATE CHAMADOS SET status = ?, data_fechamento = NOW() WHERE id_chamado = ?";
    
    $stmt_update = $conn->prepare($sql_update);
    
    $stmt_update->bind_param("si", $newStatus, $id);
    
    if ($stmt_update->execute()) {
        if ($stmt_update->affected_rows > 0) {
            echo json_encode(["success" => true, "message" => "Chamado atualizado para FECHADO."]);
        } else {
            echo json_encode(["success" => false, "message" => "Chamado não encontrado ou já está fechado."]);
        }
    } else {
        echo json_encode(["success" => false, "message" => "Erro ao executar a atualização: " . $stmt_update->error]);
    }

    $stmt_update->close();
} else {
    echo json_encode(["success" => false, "message" => "Método não permitido. Use POST."]);
}

$conn->close();
?>