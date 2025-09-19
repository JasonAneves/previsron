<?php
$qryNoticia = Conexao::chamar()->prepare("SELECT * FROM noticia
                                                     WHERE id_cliente = '$idCliente' 
                                                     AND (data_inicial IS NULL OR data_inicial <= CURRENT_TIMESTAMP())
                                                     AND (data_limite 
                                                     IS NULL OR data_limite >= CURRENT_TIMESTAMP())
                                                       AND id_cliente = :cliente
                                                       AND status_registro = :status_registro
                                                       AND tipo = :tipo
                                                     ORDER BY id DESC
                                                     LIMIT 3");
$qryNoticia->execute(array(":cliente" => $idCliente, ":status_registro" => "A", ":tipo" => "F"));
$StNoticias = $qryNoticia->fetchAll(PDO::FETCH_ASSOC);

$qryNoticiaUltimas = Conexao::chamar()->prepare("SELECT * FROM noticia
                                                     WHERE id_cliente = '$idCliente' 
                                                     AND (data_inicial IS NULL OR data_inicial <= CURRENT_TIMESTAMP())
                                                     AND (data_limite 
                                                     IS NULL OR data_limite >= CURRENT_TIMESTAMP())
                                                       AND id_cliente = :cliente
                                                       AND status_registro = :status_registro
                                                       AND tipo = :tipo
                                                     ORDER BY id DESC
                                                     LIMIT 2");
$qryNoticiaUltimas->execute(array(":cliente" => $idCliente, ":status_registro" => "A", ":tipo" => "U"));
$StNoticiasUltimas = $qryNoticiaUltimas->fetchAll(PDO::FETCH_ASSOC);
?>
<?php if (!empty($StNoticiasUltimas) || !empty($StNoticias)) { ?>
    <div class="fundo_noticias">
        <div class="container container_noticas">
            <?php if (!empty($StNoticias)) { ?>
                <div class="div_titulo_noticias">
                    <h1 class="titulo_noticias acessibilidade">
                        Not&iacute;cias 
                    </h1>
                    <div class="barra"></div>
                </div>
            <?php } ?>
            <div class="controle_noticias">
                <div class="destaque">
                    <div id="carouselExampleControls" class="carousel slide" data-ride="carousel">
                        <div class="carousel-inner">
                            <?php $index = 0;
                            foreach ($StNoticias as $key => $noticia) {
                                $qryNoticiaFoto = Conexao::chamar()->prepare("SELECT * FROM noticia_foto WHERE id_noticia = :id_noticia LIMIT 1");
                                $qryNoticiaFoto->execute(array(":id_noticia" => $noticia['id']));
                                $noticiaFoto = $qryNoticiaFoto->fetch(PDO::FETCH_ASSOC);
                                $fotoDestaque = $CAMINHO . "assets/images/semfoto.png";
                                if ($noticiaFoto) {
                                    $fotoDestaque = $CAMINHOIMG . "/" . $noticiaFoto['foto'];
                                }
                            ?>
                                <div class="carousel-item <?php if ($index == 0) {
                                                                echo "active";
                                                            } ?>">
                                    <a href="<?= $CAMINHO ?>noticias/<?= $noticia['id'] ?>">
                                        <img class="d-block w-100 img_noticia_destaque" src="<?= $fotoDestaque ?>" alt="First slide">
                                        <div class="carousel-caption d-md-block titulo_img">
                                            <p class="acessibilidade"><?= $noticia['titulo'] ?></p>
                                        </div>
                                    </a>
                                </div>
                            <?php $index++;
                            } ?>
                        </div>
                    </div>
                </div>

                <div class="controle_ultimas">
                    <?php if (!empty($StNoticiasUltimas) && empty($StNoticias)) { ?>
                        <div class="div_titulo_noticias">
                            <h1 class="titulo_noticias acessibilidade">
                                &Uacute;ltimas Not&iacute;cias
                            </h1>
                            <div class="barra"></div>
                        </div>
                    <?php  } ?>
                    <?php
                    foreach ($StNoticiasUltimas as $key => $ultimas_noticias) {
                        $qryNoticiaFoto = Conexao::chamar()->prepare("SELECT * FROM noticia_foto WHERE id_noticia = :id_noticia LIMIT 1");
                        $qryNoticiaFoto->execute(array(":id_noticia" => $ultimas_noticias['id']));
                        $noticiaFoto = $qryNoticiaFoto->fetch(PDO::FETCH_ASSOC);
                        $foto = $CAMINHO . "assets/images/semfoto.png";
                        if ($noticiaFoto) {
                            $foto = $CAMINHOIMG . "/" . $noticiaFoto['foto'];
                        }
                    ?>

                        <div class="item-ultimas ultima_noticias">
                            <a href="<?= $CAMINHO ?>noticias/<?= $ultimas_noticias['id'] ?>">
                                <img class="img_ultima" src="<?= $foto ?>" alt="<?= $noticiaFoto['legenda'] ?>">
                                <div class="ultimas-noticias carousel-caption2">
                                    <p class="acessibilidade titulo_ultimas"><?= $ultimas_noticias['titulo'] ?></p>
                                </div>
                            </a>
                        </div>
                    <?php  } ?>
                </div>

            </div>

            <div class="btn-ver-todas">
                <a class="btn_noticias" href="<?= $CAMINHO ?>noticias">
                    <span class="t-btn acessibilidade">VER TODAS AS NOT&Iacute;CIAS</span>
                </a>
            </div>


        </div>
    </div>
<?php } ?>