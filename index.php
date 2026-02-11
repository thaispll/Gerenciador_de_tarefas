<?php 
//Configurar conexão do BD
$host = 'localhost';
$db = 'gerenciador_tarefas';
$user = 'root';
$pass = '';
$port = '3307';

try {
    $pdo = new PDO("mysql:host=$host;port=$port;dbname=$db; charset=utf8", $user, $pass);
} catch (PDOException $e){
    die("Erro ao conectar ". $e->getMessage());
}

//Implementar LÓGICA DO CREATE (Inserir dados no banco
if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['name'])){
    $tarefa = trim($_POST['name']);
    if (!empty($tarefa)){
        $sql = $pdo->prepare("INSERT INTO tarefas (nome) VALUES (:nome)");//: marcador de posição
        //-> Operador de Objeto no PHP - acesso os métodos ou informações(propriedades) que estão guardadas
        //dentro do objeto
        $sql ->bindParam(':nome', $tarefa); //bindParam: usuário digitou texto inofensivo

        if($sql-> execute()){
            echo "<p style ='color:green;'>Tarefa cadastrada com sucesso!</p>";
        } else {
            echo "<p style='color: red'> Erro ao cadastrar a tarefa.</p>";
        }
    }
}

$tarefas = $pdo->query("SELECT * FROM tarefas ORDER BY id DESC") -> fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gerenciador de Tarefas</title>
</head>
<body>
    <h1>Gerenciador de Tarefas</h1>
    <form method="POST">
        <fieldset>
            <legend>Nova Tarefa</legend>
            <label>
                Tarefa:
                <input type="text" name="name" required>
            </label>
            <input type="submit" value="Cadastrar">
        </fieldset>
    </form>

    <table>
        <tr> 
            <th>ID</th>
            <th>Tarefa</th>
            <th>Ações</th>
        </tr>
    </table>
</body>
</html>