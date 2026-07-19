<?php
// Conexão com o banco
$servername = "localhost";
$username = "root";   // ajuste se tiver senha
$password = "";
$dbname = "pwii";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Falha na conexão: " . $conn->connect_error);
}

// Filtro de busca
$busca = "";
if (isset($_GET['busca'])) {
    $busca = $conn->real_escape_string($_GET['busca']);
}

// Pega todos alunos já ordenados pela média
$sql = "SELECT *, (nota1+nota2+nota3+nota4)/4 AS media 
        FROM alunoconcluinte
        ORDER BY media DESC";
$result = $conn->query($sql);

$alunos = [];
$ranking = 1;

// Monta array com ranking global
while ($row = $result->fetch_assoc()) {
    $row["ranking"] = $ranking++;
    $alunos[] = $row;
}

// Se tiver busca, filtra no PHP
if (!empty($busca)) {
    $alunos = array_filter($alunos, function($a) use ($busca) {
        return stripos($a["nome"], $busca) !== false;
    });
}
?>


<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Alunos Concluintes</title>
  <link rel="stylesheet" href="https://www.w3schools.com/w3css/4/w3.css">
</head>
<body class="w3-blue">

<div class="w3-container w3-center">
  <h2 class="w3-teal w3-padding">Alunos Concluintes</h2>

  <!-- Formulário de busca -->
  <form method="GET" class="w3-margin">
    <input class="w3-input w3-border w3-round w3-center" 
           style="max-width:300px; display:inline-block;" 
           type="text" name="busca" placeholder="Buscar aluno..." value="<?= htmlspecialchars($busca) ?>">
    <button class="w3-button w3-green w3-round" type="submit">Pesquisar</button>
    <button type="button" class="w3-button w3-red w3-round" onclick="document.getElementsByName('busca')[0].value=''">
      Limpar
    </button>
  </form>

  <!-- Tabela -->
  <div class="w3-responsive">
    <table class="w3-table-all w3-card-4 w3-centered w3-text-black" style="max-width:1000px; margin:auto;">
      <tr class="w3-light-blue">
        <th>Ranking</th>
        <th>Código</th>
        <th>Nome</th>
        <th>Nota 1</th>
        <th>Nota 2</th>
        <th>Nota 3</th>
        <th>Nota 4</th>
        <th>Média</th>
      </tr>
      <?php
if (count($alunos) > 0) {
    foreach ($alunos as $row) {
        echo "<tr>";
        echo "<td><b>" . $row["ranking"] . "º</b></td>";
        echo "<td>" . $row["idalunoconcluinte"] . "</td>";
        echo "<td>" . $row["nome"] . "</td>";
        echo "<td>" . $row["nota1"] . "</td>";
        echo "<td>" . $row["nota2"] . "</td>";
        echo "<td>" . $row["nota3"] . "</td>";
        echo "<td>" . $row["nota4"] . "</td>";
        echo "<td><b>" . number_format($row["media"], 2, ',', '.') . "</b></td>";
        echo "</tr>";
    }
} else {
    echo "<tr><td colspan='8'>Nenhum aluno encontrado</td></tr>";
}
?>

    </table>
  </div>
</div>

</body>
</html>
