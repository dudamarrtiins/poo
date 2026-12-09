<?php
require_once '../repositories/ClienteRepository.php';

if ($_POST) {
	$cliente = new Livros(
    	$_POST['Título'],
    	$_POST['Editora'],
    	$_POST['ISBN']
	);

	(new ClienteRepository())->criar($cliente);
	header("Location: index.php");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title> Adicionar Livro</title>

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

	<h1>Novo Livro:</h1>
	<form method="post">
	<input name="Título" placeholder="Título" required><br>
	<br>
	<input name="Editora" placeholder="Editora" required><br>
	<br>
	<input name="ISBN" placeholder="ISBN" required><br>
	<br>
	
	<button>Salvar</button>
	<button>
		<a href="index.php">Voltar</a>
	</button>
</form>
</body>
</html>


