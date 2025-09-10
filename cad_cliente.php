<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CRUD - Cadastro De Cliente</title>
    <style>
        th,tr,td{
            border:1px solid;
        }
    </style>
</head>
<body>
    <h1>cadastro de cliente</h1>
    <form action="cadastrar.php" method="POST"> 
        <input type="text" name="nome" placeholder="Nome do Cliente:">
        <input type="text" name="cidade" placeholder="Cidade:">
        <input type="text" name="estado" placeholder="Estado:">
        <input type="submit" value="Cadastrar">
    </form>

    <h2>Lista De Clientes:</h2>
<TABLE>
<thead>
<tr>
    <th>Nome:</th>
    <th>Cidade:</th>
    <th>Estado:</th>
    <th>Ações:</th>
</tr>
</thead>
<tbody>

<?php 
include('conecta.php');
$query = "SELECT id, nome, cidade, estado FROM pessoa ORDER BY nome";
$resultado = $conexao->query($query);

    while($linha = $resultado->fetch_assoc()){
echo'<tr>';
echo'<td>'.$linha['nome'].'</td>';
echo'<td>'.$linha['cidade'].'</td>';
echo'<td>'.$linha['estado'].'</td>';
echo'<td> <a href=""edita.php?id='.$linha['id'].'">Editar<a/>|<a href="deleta.php?id='.$linha['id'].'">Excluir</a></td>';
echo'</tr>';
    }
    ?>
</tbody>
</TABLE>
</body>
</html>
