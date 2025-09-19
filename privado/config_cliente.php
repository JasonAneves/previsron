<?php

 $dominioAbsoluto = "previsroncom";
  $dominioPublico = "previsron.com.br";
  $idCliente = 12201;
  $iii = 3;
  $ii = 2;
  $i = 1;
  $url = $_SERVER['REQUEST_URI'];
  $url = explode("/", $url);
  $CAMINHO = "https://previsron.com.br/";
  $URL_ARQUIVO_PRODUCAO = $CAMINHO."sistema/";
  $CAMINHOSIS = $CAMINHO."sistema/";
  $CAMINHOIMG = $URL_ARQUIVO_PRODUCAO . "imagens/" . $idCliente;
  $CAMINHOANEXO = $URL_ARQUIVO_PRODUCAO . "arquivos/" . $idCliente;
  $caminhoUploadArquivo = "/home/".$dominioAbsoluto."/public_html/www/site/sistema/arquivos/";
  $publicoSistema = $CAMINHOSIS;
  $caminhoSite = $CAMINHO;
  $root = '/home/'.$dominioAbsoluto.'/public_html/';
  ?>





