<!DOCTYPE html>
<html lang="pt-br">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Formulário de inscrição</title>
	<link rel="stylesheet" type="text/css" href="css/estilo.css">
</head>
<body>
	<header class="cabecalho">
		<nav class="menu">
			<ul>
				<li>Home</li>
				<li>Inscrição</li>
			</ul>
		</nav>
	</header>
	<main class="container">
		<h1>Formulário de inscrição</h1>
		<img src="imagem/logo.png" alt="Logotipo da empresa">
		<div class="titulo">Inscrição</div>
		<form method="post" action="inscricao.php">
		<label for="nome">Nome</label>
		<input type="text" name="nome" id="nome">
		<label for="email">E-mail</label>
		<input type="email" name="email" id="email">
		<label for="nome">Estado</label>
		<select>
			<option>São Paulo</option>
			<option>Rio de Janeiro</option>
			<option>Minas Gerais</option>
		</select>
		<label for="nome">Cidade</label>
		<select>
			<option>São Paulo</option>
			<option>Rio de Janeiro</option>
			<option>Belo Horizonte</option>
		</select>
		<label for="instrucao">Instrução</label>
		<input type="text" name="instrucao" id="instrucao">
		<input type="submit" name="continuar" value="Continuar">			
		</form>
	</main>
</body>
</html>