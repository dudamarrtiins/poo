<?php
require_once '../repositories/ClienteRepository.php';

$repo = new ClienteRepository();
$clientes = $repo->listar();
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
	<meta charset="UTF-8">
	<title>Sistema de Livros</title>
	<style>
    	body { font-family: Georgia, 'Times New Roman', Times, serif; margin: 40px;
	    background-color: #fcf0cf;  }
    	nav a { margin-right: 15px; text-decoration: none; font-weight: bold; }
    	table { border-collapse: collapse; width: 100%; margin-top: 20px; }
    	th, td { border: 1px solid #f040e4; padding: 8px; }
    	th { background: #F6A7C1; }
		h1 {font-family: Georgia, 'Times New Roman', Times, serif;
		}
	</style>
</head>
<body>

<h1>Sistema de Cadastro de Livros</h1>

<nav>
	<a href="index.php">📋 Listar Livros</a>
	<a href="criar.php">➕ Novo Livro</a>
</nav>

<table>
	<tr>
    	<th>ID</th>
    	<th>Título</th>
    	<th>Editora</th>
    	<th>ISBN</th>
    	<th>Ações</th>
	</tr>

	<?php foreach ($clientes as $c): ?>
    	<tr>
        	<td><?= $c['id'] ?></td>
        	<td><?= $c['titulos'] ?></td>
        	<td><?= $c['editora'] ?></td>
        	<td><?= $c['isbn'] ?></td>
        	<td>
            	<a href="editar.php?id=<?= $c['id'] ?>">Editar Livro</a> |
            	<a href="excluir.php?id=<?= $c['id'] ?>"
               	onclick="return confirm('Deseja excluir?')">🗑️ Excluir</a>
        	</td>
    	</tr>
	<?php endforeach; ?>
</table>

</body>
</html>

