<!-- listar.php -->
<?php
if($_POST) {
	include_once "includes/02-sqlCadastrar.php";
}

$idExcluir = filter_input(INPUT_GET, 'id_excluir');
if($idExcluir) {
	include_once "$root/privado/sistema/classes/includes/excluir.php";
	excluir($_REQUEST['id_excluir'], "cliente_link_externo");
}

$idExcluirLogo = filter_input(INPUT_GET, 'id_excluir_logo');
if($idExcluirLogo) {
	$updateLogo = Conexao::chamar()->prepare("UPDATE cliente
												   SET logo = :logo
											WHERE id = :id");
		$updateLogo->bindValue("id", $idCliente, PDO::PARAM_STR);
		$updateLogo->bindValue("logo", NULL, PDO::PARAM_STR);
		$updateLogo->execute();

		if($updateLogo) {
			logAcesso("A", $tela, $idCliente);
			echo "<script>alerta('$caminhoTela', 'Logo removida com sucesso', 'success');</script>";
		} else {
			echo alerta("danger", "<i class=\"fa fa-ban\"></i> Não foi possível remover a logo.");
		}
}

try {
	$stObject = Conexao::chamar()->prepare("SELECT  cliente.*,
													cliente_configuracao.endereco,
													cliente_configuracao.complemento,
													cliente_configuracao.bairro,
													cliente_configuracao.cep,
													cliente_configuracao.telefone,
													cliente_configuracao.email,
													cliente_configuracao.facebook,
													cliente_configuracao.instagram,
													cliente_configuracao.horario_atendimento,
													municipio.nome AS municipio
												FROM cliente
										   LEFT JOIN cliente_configuracao ON cliente.id = cliente_configuracao.id_cliente
										   LEFT JOIN municipio ON cliente.id_municipio = municipio.id
											   WHERE cliente.id = :id
												 AND cliente.status_registro = :status_registro");
	$stObject->bindValue("id", $idCliente, PDO::PARAM_INT);
	$stObject->bindValue("status_registro", 'A', PDO::PARAM_STR);
	$stObject->execute();
	$object = $stObject->fetch(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
	echo alerta("danger", "<i class=\"fa fa-ban\"></i> N&atilde;o foi poss&iacute;vel carregar o registro#");
	echo "<script>console.log('Erro: ".addslashes($e->getMessage())."')</script>";
}

include "includes/01-form.php";
?>
