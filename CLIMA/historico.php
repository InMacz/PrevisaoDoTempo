<?php
$nomeArquivo = "consultas.json";
$consultas = [];

if (file_exists($nomeArquivo)) {
    $consultas = json_decode(file_get_contents($nomeArquivo), true);
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Histórico de Consultas</title>
<style>
body {
  background: linear-gradient(#03045E, #0077B6, #00B4D8);
  color: white;
  font-family: Arial, sans-serif;
  text-align: center;
  background-attachment: fixed;
}
table {
  margin: 30px auto;
  border-collapse: collapse;
  width: 80%;
  background: rgba(0,0,0,0.6);
  border-radius: 10px;
}
th, td {
  border: 1px solid #fff;
  padding: 10px;
}
th {
  background-color: #0077B6;
}
tr:hover {
  background-color: rgba(255,255,255,0.1);
}
a {
  display: inline-block;
  margin-top: 20px;
  color: #fff;
  text-decoration: none;
  background-color: #0077B6;
  padding: 10px 20px;
  border-radius: 20px;
}
a:hover {
  background-color: #023E8A;
 
}
</style>
</head>
<body>
<h1>🌤 Histórico de Consultas</h1>

<table>
<tr>
<th>Cidade</th>
<th>Temperatura</th>
<th>Descrição</th>
<th>Data/Hora</th>
</tr>
<?php if (!empty($consultas)): ?>
  <?php foreach (array_reverse($consultas) as $item): ?>
  <tr>
    <td><?= htmlspecialchars($item['cidade']) ?></td>
    <td><?= htmlspecialchars($item['temperatura']) ?>°C</td>
    <td><?= htmlspecialchars($item['descricao']) ?></td>
    <td><?= htmlspecialchars($item['data']) ?></td>
  </tr>
  <?php endforeach; ?>
<?php else: ?>
  <tr><td colspan="4">Nenhuma consulta registrada ainda.</td></tr>
<?php endif; ?>
</table>

<a href="index.html">Voltar</a>
</body>
</html>
