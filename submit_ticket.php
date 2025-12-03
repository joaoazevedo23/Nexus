<?php

// ---------------------------------------------------------------------
// 1. CONFIGURAÇÃO DO BANCO DE DADOS - *** ATUALIZE ESTES VALORES ***
// ---------------------------------------------------------------------
$servername = "localhost"; 
$username = "root"; // EX: seu_usuario_bd
$password = "";    // EX: sua_senha_bd
$dbname = "nexus_db"; 

// ---------------------------------------------------------------------
// 2. CONEXÃO COM O BANCO DE DADOS
// ---------------------------------------------------------------------
$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Erro na Conexão com o Banco de Dados: " . $conn->connect_error);
}

// ---------------------------------------------------------------------
// 3. PROCESSAMENTO DO FORMULÁRIO
// ---------------------------------------------------------------------
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Captura os campos
    $title = $_POST['title'];
    $department = $_POST['department'];
    $category_name = $_POST['category'];
    $priority = $_POST['priority'];
    $equipment = $_POST['affected_equipment'];
    $description = $_POST['detailed_description'];
    
    // Simulação: ID do usuário
    $id_cliente = 1; 

    // 4. BUSCAR CHAVE ESTRANGEIRA (id_categoria)
    $stmt_category = $conn->prepare("SELECT id_categoria FROM CATEGORIAS WHERE nome_categoria = ?");
    $stmt_category->bind_param("s", $category_name);
    $stmt_category->execute();
    $result_category = $stmt_category->get_result();

    if ($result_category->num_rows > 0) {
        $row = $result_category->fetch_assoc();
        $id_categoria = $row['id_categoria'];
    } else {
        header("Location: pages/new-ticket.html?error=category_not_found");
        exit();
    }
    $stmt_category->close();

    // 5. INSERÇÃO DO NOVO CHAMADO
    // Adiciona a informação de Departamento na descrição detalhada.
    $full_description = "DEPARTAMENTO: " . $department . " | EQUIPAMENTO: " . $equipment . " | DESCRIÇÃO: " . $description;


    $sql_insert = "INSERT INTO CHAMADOS 
                   (titulo, descricao_detalhada, equipamento_afetado, id_cliente, id_categoria, status, prioridade) 
                   VALUES 
                   (?, ?, ?, ?, ?, 'OPEN', ?)";
    
    $stmt_insert = $conn->prepare($sql_insert);
    
    $stmt_insert->bind_param("sssiss", $title, $full_description, $equipment, $id_cliente, $id_categoria, $priority);
    
    if ($stmt_insert->execute()) {
        $last_id = $conn->insert_id;
        $nexus_id = "NEX-" . $last_id; 
        
        header("Location: pages/view-tickets.html?status=success&id=$nexus_id");
        exit();
    } else {
        echo "Erro ao criar o chamado: " . $stmt_insert->error;
    }

    $stmt_insert->close();
} else {
    header("Location: pages/new-ticket.html");
    exit();
}

$conn->close();

?>