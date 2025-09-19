<?php
$sqlBanner = Conexao::chamar()->prepare("SELECT id_cliente.*
                                               FROM (
                                             SELECT banner.*,
                                                 IF (data_inicial < CURRENT_DATE() 
                                                 OR (data_inicial = CURRENT_DATE()
                                                AND (hora_inicial IS NULL 
                                                 OR CAST(hora_inicial AS time) <= CURRENT_TIME())), 'S', 'N') AS inicio,
                                                 IF (data_limite IS NULL 
                                                 OR (data_limite > CURRENT_DATE() 
                                                 OR (data_limite = CURRENT_DATE() 
                                                AND (hora_limite IS NULL 
                                                 OR CAST(hora_limite AS time) >= CURRENT_TIME()))), 'S', 'N') AS fim 
                                               FROM banner
                                              WHERE status_registro = 'A'
                                                AND id_cliente = '$idCliente') AS id_cliente
                                           ORDER BY id ASC
                                              LIMIT 4
                                              ");
$sqlBanner->bindValue(":status_registro", "A", PDO::PARAM_STR);
$sqlBanner->execute();
$banners = $sqlBanner->fetchAll(PDO::FETCH_ASSOC);
?>
<?php if (count($banners) > 0) { ?>
  <div id="banner" class="carousel slide" data-ride="carousel">
    <ol class="carousel-indicators">
      <?php
      $active = "active";
      $index = 0;
      foreach ($banners as $banner) {
        if ($banner['inicio'] == 'S' && $banner['fim'] == 'S') { ?>
          <li data-target="#banner" data-slide-to="<?= $index ?>" class="<?= $active ?>"></li>
      <?php
          $active = "";
          $index++;
        }
      } ?>
    </ol>
    <div class="carousel-inner">
      <?php
      $active = "active";
      foreach ($banners as $banner):
        if ($banner['inicio'] == 'S' && $banner['fim'] == 'S') { ?>
          <div class="carousel-item <?= $active ?>">
            <a href="<?= $banner['url'] ?>" target="_blank">
              <img src="<?= $CAMINHOIMG ?>/<?= $banner['foto'] ?>" alt="<?= $banner['titulo'] ?>" class="img_banner">
            </a>
          </div>
      <?php
          $active = "";
        }
      endforeach;
      ?>
    </div>
    <a class="carousel-control-prev" href="#banner" role="button" data-slide="prev">
      <span class="carousel-control-prev-icon" aria-hidden="true"></span>
      <span class="sr-only">Previous</span>
    </a>
    <a class="carousel-control-next" href="#banner" role="button" data-slide="next">
      <span class="carousel-control-next-icon" aria-hidden="true"></span>
      <span class="sr-only">Next</span>
    </a>
  </div>

<?php } ?>




<style>
  .carousel-control-prev {
    left: 23%;
    opacity: 1;
    width: 53px;
    height: 41px;
    top: 46%;
  }

  .carousel-control-next {
    right: 23%;
    opacity: 1;
    width: 53px;
    height: 41px;
    top: 46%;
  }

  .carousel-indicators .active {
    background-color: #fff0;
    border: solid #fff 3px;
    border-radius: 50%;
    width: 22px;
    height: 22px;
  }

  .carousel-indicators {
    position: absolute;
    right: 0;
    bottom: 10px;
    left: 0;
    z-index: 15;
    display: -webkit-box;
    display: -ms-flexbox;
    display: flex;
    -webkit-box-pack: center;
    -ms-flex-pack: center;
    justify-content: center;
    padding-left: 0;
    margin-right: 15%;
    margin-left: 15%;
    list-style: none;
    align-items: center;
    justify-content: center;
    gap: 2rem;
  }


  .carousel-indicators li {
    position: relative;
    -webkit-box-flex: 0;
    -ms-flex: 0 1 auto;
    flex: 0 1 auto;
    width: 8px;
    height: 8px;
    margin-right: 3px;
    margin-left: 3px;
    text-indent: -999px;
    background-color: rgb(255 255 255);
    border-radius: 50%;
  }
</style>