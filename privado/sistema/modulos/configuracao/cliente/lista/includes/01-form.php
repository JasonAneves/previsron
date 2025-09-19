<!-- form.php -->
<div class="conteudo">
	<form id="form-cadastro" action="" enctype="multipart/form-data" method="post">
		<div class="card-form">
			<div class="card-form-topico"><span><i class="fa fa-chevron-right" aria-hidden="true"></i> Identificação</span></div>
			<div class="card-form-body">
				<div class="row">
					<div class="col-sm-6 form-group">
						<label for="municipio_nome" class="control-label">Município</label>
						<input
							type="text"
							name="municipio_nome"
							id="municipio_nome"
							value="<?= $object['municipio'] ?>"
							class="form-control input"
							placeholder="Digite o nome do município..." />
						<input type="hidden" name="id_municipio" id="id_municipio" value="<?= $object['id_municipio'] ?>">
					</div>
					<div class="col-sm-4 form-group">
						<label for="razao_social" class="control-label">Razão Social</label>
						<input
							type="text"
							name="razao_social"
							id="razao_social"
							value="<?= $object['razao_social'] ?>"
							class="form-control input required"
							placeholder="Informe a descrição..."
							required />
					</div>
					<div class="col-sm-4 form-group">
						<label for="nome_fantasia" class="control-label">Nome Fantasia</label>
						<input
							type="text"
							name="nome_fantasia"
							id="nome_fantasia"
							value="<?= $object['nome_fantasia'] ?>"
							class="form-control input required"
							placeholder="Informe a descrição..."
							required />
					</div>
					<div class="col-sm-4 form-group">
						<label for="cnpj" class="control-label">CNPJ</label>
						<input
							type="text"
							name="cnpj"
							id="cnpj"
							value="<?= $object['cnpj'] ?>"
							class="form-control input cnpj required"
							placeholder="Informe o número..."
							required />
					</div>
					<!-- <div class="col-sm-12 form-group">
						<div class="row">
							<div class="col-xs-12 col-md-3">
								<div class="input-group">
									<span class="input-group-btn">
										<span class="btn btn-primary btn-file input">
											<i class="fa fa-folder-open"></i> Selecionar&hellip;
											<input type="file" name="logo" id="logo">
										</span>
									</span>
									<input type="text" class="form-control input" readonly placeholder="Selecione uma logo...">
								</div>
							</div>
							<div class="col-xs-12 col-md-3 div-despesa-file form-group">
								<?php if (!empty($object['logo'])) { ?>
									<a href="<?= $CAMINHOIMG ?>/<?= $object['logo'] ?>"
										class="btn btn-info btn-upload-file-info"
										target="_blank"
										data-toggle="tooltip"
										data-placement="left"
										title="Baixar Anexo">
										<i class="fa fa-cloud-download"></i>
									</a>
									<a href="#" onclick="excluir('<?= $caminhoTela ?>&id_excluir_logo=<?= $object['id'] ?>');"
										type="button"
										class="btn btn-danger btn-upload-file-trash"
										data-toggle="tooltip"
										data-placement="left"
										title="Excluir Anexo">
										<i class="fa fa-trash"></i>
									</a>
								<?php } ?>
							</div>
						</div>
					</div> -->
				</div>
			</div>
		</div>

		<div class="card-form">
			<div class="card-form-topico"><span><i class="fa fa-chevron-right" aria-hidden="true"></i> Endereço</span></div>
			<div class="card-form-body">
				<div class="row">
					<div class="col-sm-6 form-group">
						<label for="endereco" class="control-label">Endereço</label>
						<input
							type="text"
							name="endereco"
							id="endereco"
							value="<?= $object['endereco'] ?>"
							class="form-control input required"
							placeholder="Informe a descrição..."
							required />
					</div>
					<div class="col-sm-6 form-group">
						<label for="complemento" class="control-label">Complemento</label>
						<input
							type="text"
							name="complemento"
							id="complemento"
							value="<?= $object['complemento'] ?>"
							class="form-control input required"
							placeholder="Informe a descrição..."
							required />
					</div>
					<div class="col-sm-6 form-group">
						<label for="bairro" class="control-label">Bairro</label>
						<input
							type="text"
							name="bairro"
							id="bairro"
							value="<?= $object['bairro'] ?>"
							class="form-control input required"
							placeholder="Informe a descrição..."
							required />
					</div>
					<div class="col-sm-6 form-group">
						<label for="cep" class="control-label">CEP</label>
						<input
							type="text"
							name="cep"
							id="cep"
							value="<?= $object['cep'] ?>"
							class="form-control input cep required"
							placeholder="Informe o número..."
							required />
					</div>
					<div class="col-sm-6 form-group">
						<label for="horario_atendimento" class="control-label">Atendimento</label>
						<input
							type="text"
							name="horario_atendimento"
							id="horario_atendimento"
							value="<?= $object['horario_atendimento'] ?>"
							class="form-control input horario_atendimento required"
							placeholder="Informe o número..."
							required />
					</div>
				</div>
			</div>
		</div>

		<div class="card-form">
			<div class="card-form-topico"><span><i class="fa fa-chevron-right" aria-hidden="true"></i> Formas de Contato</span></div>
			<div class="card-form-body">
				<div class="row">
					<div class="col-sm-12 form-group">
						<label for="email" class="control-label">E-mail</label>
						<input
							type="email"
							name="email"
							id="email"
							value="<?= $object['email'] ?>"
							class="form-control input email required"
							placeholder="Informe um e-mail válido..."
							required />
					</div>
					<div class="col-sm-6 form-group">
						<label for="telefone" class="control-label">Telefone</label>
						<input
							type="text"
							name="telefone"
							id="telefone"
							value="<?= $object['telefone'] ?>"
							class="form-control input telefone required"
							placeholder="Informe o número..."
							required />
					</div>
					<!-- <div class="col-sm-6 form-group">
						<label for="facebook" class="control-label">Facebook</label>
						<input
							type="text"
							name="facebook"
							id="facebook"
							value="<?= $object['facebook'] ?>"
							class="form-control input url required"
							placeholder="Informe uma URL válida..." />
					</div>
					<div class="col-sm-6 form-group">
						<label for="instagram" class="control-label">Instagram</label>
						<input
							type="text"
							name="instagram"
							id="instagram"
							value="<?= $object['instagram'] ?>"
							class="form-control input url required"
							placeholder="Informe uma URL válida..." />
					</div> -->
				</div>
			</div>
		</div>

		<?php include "03-button.php"; ?>
		<?php include "04-javaScript.php"; ?>
	</form>
</div>