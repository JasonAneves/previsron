<!-- 02-sqlCadastrar.php -->
<?php
try {
	$tela = secure($tela);
	$id_cliente = $idCliente;

	// Busca logo atual
	$stArquivo = Conexao::chamar()->prepare("SELECT logo
                                           FROM cliente
                                          WHERE id = :id
                                            AND status_registro = :status_registro");
	$stArquivo->bindValue("id", $idCliente, PDO::PARAM_INT);
	$stArquivo->bindValue("status_registro", 'A', PDO::PARAM_STR);
	$stArquivo->execute();
	$buscaArquivo = $stArquivo->fetch(PDO::FETCH_ASSOC);

	// Upload da logo
	$up = new Uploader('logo');
	$up->setDirectory("$caminhoUploadImagem/$idCliente/");
	$logo = $up->uploadFile();
	if ($logo == '') {
		$logo = $buscaArquivo['logo'];
	}

	// PRIMEIRO UPDATE - tabela cliente
	$stCadastro = Conexao::chamar()->prepare("UPDATE cliente 
                                            SET id_municipio = :id_municipio,
                                                razao_social = :razao_social,
                                                nome_fantasia = :nome_fantasia,
                                                cnpj = :cnpj,
                                                logo = :logo
                                            WHERE id = :id");
	$stCadastro->bindValue("id_municipio", $id_municipio, PDO::PARAM_STR);
	$stCadastro->bindValue("razao_social", $razao_social, PDO::PARAM_STR);
	$stCadastro->bindValue("nome_fantasia", $nome_fantasia, PDO::PARAM_STR);
	$stCadastro->bindValue("cnpj", $cnpj, PDO::PARAM_STR);
	$stCadastro->bindValue("logo", $logo, PDO::PARAM_STR);
	$stCadastro->bindValue("id", $idCliente, PDO::PARAM_INT);
	$cadastro1 = $stCadastro->execute(); // Mudei para $cadastro1

	// SEGUNDO UPDATE - tabela cliente_configuracao  
	$stCadastroConfiguracao = Conexao::chamar()->prepare("UPDATE cliente_configuracao 
                                                         SET endereco = :endereco,
                                                             complemento = :complemento,
                                                             bairro = :bairro,
                                                             cep = :cep,
                                                             horario_atendimento = :horario_atendimento,
                                                             email = :email,
                                                             telefone = :telefone,
                                                             facebook = :facebook,
                                                             instagram = :instagram
                                                       WHERE id_cliente = :id_cliente"); // Mudei WHERE clause
	$stCadastroConfiguracao->bindValue("endereco", $endereco, PDO::PARAM_STR);
	$stCadastroConfiguracao->bindValue("complemento", $complemento, PDO::PARAM_STR);
	$stCadastroConfiguracao->bindValue("bairro", $bairro, PDO::PARAM_STR);
	$stCadastroConfiguracao->bindValue("cep", $cep, PDO::PARAM_STR);
	$stCadastroConfiguracao->bindValue("horario_atendimento", $horario_atendimento, PDO::PARAM_STR);
	$stCadastroConfiguracao->bindValue("email", $email, PDO::PARAM_STR);
	$stCadastroConfiguracao->bindValue("telefone", $telefone, PDO::PARAM_STR);
	$stCadastroConfiguracao->bindValue("facebook", $facebook, PDO::PARAM_STR);
	$stCadastroConfiguracao->bindValue("instagram", $instagram, PDO::PARAM_STR);
	$stCadastroConfiguracao->bindValue("id_cliente", $idCliente, PDO::PARAM_INT); // Mudei para id_cliente
	$cadastro2 = $stCadastroConfiguracao->execute(); // Mudei para $cadastro2

	// Verifica se AMBOS os updates foram bem sucedidos
	if ($cadastro1 && $cadastro2) {
		logAcesso("A", $tela, $idCliente);
		echo "<script>alerta('$caminhoTela', 'Registro alterado com sucesso', 'success');</script>";
	} else {
		echo alerta("danger", "<i class=\"fa fa-ban\"></i> Não foi possível alterar o registro.");
	}
} catch (PDOException $e) {
	echo "<script>console.log('Erro: " . addslashes($e->getMessage()) . "')</script>";
}
