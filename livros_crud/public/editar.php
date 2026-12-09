<?php
require_once '../repositories/ClienteRepository.php';

$repo = new ClienteRepository();

if ($_POST) {
	$livro = new Livros(
    	$_POST['titulos'],
    	$_POST['editora'],
    	$_POST['isbn']
	);

	$repo->atualizar($_POST['id'], $livro);
	header("Location: index.php");
}

$livro = $repo->buscarPorId($_GET['id']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Document</title>

	<style>
    	body { font-family: Georgia, 'Times New Roman', Times, serif; margin: 20px;
	    background-color: #fcf0cf;  }
    	nav a { margin-right: 15px; text-decoration: none; font-weight: bold; }
    	table { border-collapse: collapse; width: 100%; margin-top: 20px; }
    	th { background: #F6A7C1; }
		h1 {font-family: Georgia, 'Times New Roman', Times, serif;
		}
		button {background: #F6A7C1;}
	</style>
</head>
<body>

	<h1>Editar Informações:</h1>
	<form method="post">
	<input type="hidden" name="id" value="<?= $livro['id'] ?>">
	<br>
	<input name="titulos" value="<?= $livro['titulos'] ?>"><br>
	<br>
	<input name="editora" value="<?= $livro['editora'] ?>"><br>
	<br>
	<input name="isbn" value="<?= $livro['isbn'] ?>"><br>
	<br>
	<button>Atualizar</button>
	<button>
		<a href="index.php">Voltar</a>
	</button>
</form>
</body>
</html>


