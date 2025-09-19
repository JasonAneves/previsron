<?php
include_once "../../../../privado/config_cliente.php";
include_once "../../../../privado/sistema/conexao.php";

// Diretório específico para imagens de enquete
$diretorio = "$caminhoUploadArquivo/../imagens/$idCliente/enquete/";

// Criar diretório se não existir
if (!file_exists($diretorio)) {
    mkdir($diretorio, 0755, true);
}

if (isset($_FILES['mFoto']) && $_FILES['mFoto']['error'] === 0) {
    // Gerar nome único para o arquivo
    $nome_arquivo = time() . '_' . basename($_FILES['mFoto']['name']);
    $caminho_completo = $diretorio . $nome_arquivo;
    
    // Mover o arquivo para o diretório correto
    if (move_uploaded_file($_FILES['mFoto']['tmp_name'], $caminho_completo)) {
        // Retornar o caminho relativo para o banco de dados
        echo "enquete/" . $nome_arquivo;
    } else {
        echo "erro_upload";
    }
} else {
    echo "erro_arquivo";
}