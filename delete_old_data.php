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
// 3. EXCLUSÃO DE CHAMADOS CONCLUÍDOS (status = 'CLOSED')
// ---------------------------------------------------------------------

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Apenas chamados fechados podem ser excluídos
    $statusToDelete = 'CLOSED';

    $sql_delete = "DELETE FROM CHAMADOS WHERE status = ?";
    
    $stmt_delete = $conn->prepare($sql_delete);
    $stmt_delete->bind_param("s", $statusToDelete);
    
    if ($stmt_delete->execute()) {
        $rows_deleted = $stmt_delete->affected_rows;
        echo json_encode(["success" => true, "message" => "$rows_deleted chamados concluídos foram excluídos com sucesso!"]);
    } else {
        echo json_encode(["success" => false, "message" => "Erro ao tentar excluir os chamados: " . $stmt_delete->error]);
    }

    $stmt_delete->close();
} else {
    echo json_encode(["success" => false, "message" => "Método não permitido. Use POST."]);
}

$conn->close();

?>