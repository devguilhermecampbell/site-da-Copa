<?php
$host = 'localhost';
$user = 'root';
$password = 'alunolab';
$database = 'copa_schema';

$selecoes = [];

try {
    $pdo = new PDO ("mysql:host=$host;dbname=$database; charset=utf8", $user, $password);
    $pdo -> setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $stmt = $pdo->query("SHOW TABLES");
    $tabelas = $stmt->fetchAll(PDO::FETCH_COLUMN);
    echo "Tabelas encontradas: " . implode(", ", $tabelas);
   
} catch (PDOException $e) {
    die("Erro na conexão: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Copa of World 2026</title>
    <link rel="stylesheet" href="style.css">

</head>
<body>

    <h1>Seleções Cadastradas</h1>

    <table id="tabelacopa">
        <thead>
            <tr>
                <th>País</th>
                <th>Grupo</th>
            </tr>
        </thead>
        <tbody>
            
            <?php 
                require_once 'controllers/SelecaoController.php';
                
                $controller = new SelecaoController();
                $selecoes = $controller->listar();
                ?>           
        </tbody>

    <h2>Cadastrar Nova Seleção</h2>
    <form action="cadastrar.php" method="POST">
        <input type="text" name="nome" placeholder="Nome da Seleção" required>
        <input type="text" name="grupo" placeholder="Grupo (ex: A)" maxlenght="1" required>
        <button type="submit">Cadastrar</button> 
    </form>
    
</body>
</html>