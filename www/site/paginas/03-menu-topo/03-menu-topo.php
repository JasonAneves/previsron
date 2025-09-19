<div class="container-fluid menu-topo no-padding">
  <div class="container no-padding menu-center">
    <meta http-equiv="content-type" content="text/html; charset=utf-8" />

    <nav class="navbar navbar-expand-lg navbar-light bg-light sidebarNavigation" data-sidebarClass="navbar-light bg-light">
      <div class="container-fluid no-padding">
        <a class="navbar-brand" href="<?= $CAMINHO ?>"><img src="<?= $CAMINHO ?>assets/images/homepage.svg" alt=""></a>
        <button class="navbar-toggler rightNavbarToggler" type="button" data-toggle="collapse" data-target="#navbarMenu" aria-controls="navbarMenu" aria-expanded="false" aria-label="Toggle navigation">
          <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarMenu">
          <ul class="nav navbar-nav nav-flex-icons ml-auto">
            <?php
            $qryInstitucional = Conexao::chamar()->prepare("SELECT id, titulo FROM institucional WHERE id_cliente = :id_cliente AND status_registro = :status_registro");
            $qryInstitucional->bindValue(":status_registro", "A", PDO::PARAM_STR);
            $qryInstitucional->bindValue("id_cliente", $idCliente, PDO::PARAM_STR);
            $qryInstitucional->execute();
            $qryInstitucional = $qryInstitucional->fetchAll(PDO::FETCH_ASSOC);

            $qryEventos = Conexao::chamar()->prepare("SELECT id, titulo FROM evento WHERE id_cliente = :id_cliente AND status_registro = :status_registro");
            $qryEventos->bindValue(":status_registro", "A", PDO::PARAM_STR);
            $qryEventos->bindValue("id_cliente", $idCliente, PDO::PARAM_STR);
            $qryEventos->execute();
            $qryEventos = $qryEventos->fetchAll(PDO::FETCH_ASSOC);

            $qryVideo = Conexao::chamar()->prepare("SELECT id, titulo FROM galeria_video WHERE id_cliente = :id_cliente AND status_registro = :status_registro");
            $qryVideo->bindValue(":status_registro", "A", PDO::PARAM_STR);
            $qryVideo->bindValue("id_cliente", $idCliente, PDO::PARAM_STR);
            $qryVideo->execute();
            $qryVideo = $qryVideo->fetchAll(PDO::FETCH_ASSOC);

            $qryFoto = Conexao::chamar()->prepare("SELECT id, titulo FROM galeria_foto WHERE id_cliente = :id_cliente AND status_registro = :status_registro");
            $qryFoto->bindValue(":status_registro", "A", PDO::PARAM_STR);
            $qryFoto->bindValue("id_cliente", $idCliente, PDO::PARAM_STR);
            $qryFoto->execute();
            $qryFoto = $qryFoto->fetchAll(PDO::FETCH_ASSOC);
            ?>
            <?php if (!empty($qryInstitucional) || !empty($qryEventos) || !empty($qryVideo) || !empty($qryFoto)) { ?>
              <li class="nav-item dropdown">

                <a class="nav-link acessibilidade" href="#" id="institucional" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                  INSTITUCIONAL
                </a>

                <div class="dropdown-menu" aria-labelledby="institucional">
                  <?php if (!empty($qryInstitucional)) { ?>
                    <div class="dropdown-hover">
                      <a class="dropdown-item acessibilidade hover-trigger">
                        Institucional<i class="fa fa-arrow-down" aria-hidden="true"></i>
                      </a>
                      <div class="hover-content">
                        <?php foreach ($qryInstitucional as $institucional): ?>
                          <a class="dropdown-item acessibilidade" href="<?= $CAMINHO ?>institucional/<?= $institucional['id'] ?>"><?= $institucional['titulo'] ?></a>
                        <?php endforeach; ?>
                      </div>
                    </div>
                  <?php  } ?>
                  <?php if (!empty($qryVideo)) { ?>
                    <a class="dropdown-item acessibilidade" href="<?= $CAMINHO ?>videos/">
                      Galeria de V&iacute;deos
                    </a>
                  <?php } ?>
                  <?php if (!empty($qryFoto)) { ?>
                    <a class="dropdown-item acessibilidade" href="<?= $CAMINHO ?>galeria_fotos/">
                      Galeria de Fotos
                    </a>
                  <?php } ?>
                  <?php if (!empty($qryEventos)) { ?>
                    <a class="dropdown-item acessibilidade" href="<?= $CAMINHO ?>eventos/">
                      Eventos
                    </a>
                  <?php } ?>
                </div>
              </li>
            <?php } else { ?>
              <li class="nav-item dropdown" style="display: none;"></li>
            <?php } ?>
          </ul>
          <ul class="nav navbar-nav nav-flex-icons ml-auto">

            <?php
            $qryEstrutura = Conexao::chamar()->prepare("SELECT id, titulo FROM estrutura WHERE id_cliente = :id_cliente AND status_registro = :status_registro ORDER BY titulo");
            $qryEstrutura->bindValue(":status_registro", "A", PDO::PARAM_STR);
            $qryEstrutura->bindValue("id_cliente", $idCliente, PDO::PARAM_STR);
            $qryEstrutura->execute();
            $sqlEstrutura = $qryEstrutura->fetchAll(PDO::FETCH_ASSOC);

            $qryOrganograma = Conexao::chamar()->prepare("SELECT id, descricao FROM organograma WHERE id_cliente = :id_cliente AND status_registro = :status_registro");
            $qryOrganograma->bindValue(":status_registro", "A", PDO::PARAM_STR);
            $qryOrganograma->bindValue("id_cliente", $idCliente, PDO::PARAM_STR);
            $qryOrganograma->execute();
            $sqlOrganograma = $qryOrganograma->fetchAll(PDO::FETCH_ASSOC);
            ?>

            <?php if (!empty($sqlEstrutura) || !empty($sqlOrganograma)) { ?>


              <li class="nav-item dropdown">
                <a class="nav-link acessibilidade estrutura" href="#" id="estrutura" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                  ESTRUTURA.
                </a>
                <div class="dropdown-menu" aria-labelledby="estrutura">
                  <?php if (!empty($sqlEstrutura)) { ?>
                    <a class="dropdown-item acessibilidade" data-toggle="collapse" href="#collapseEstrutura" role="button" aria-expanded="false" aria-controls="collapseEstrutura">
                      Estrutura <i class="fa fa-arrow-down" aria-hidden="true"></i>
                    </a>
                    <div class="collapse" id="collapseEstrutura">
                      <div class="card card-body">
                        <?php foreach ($sqlEstrutura as $estrutura): ?>
                          <a class="dropdown-item acessibilidade" href="<?= $CAMINHO ?>estrutura/<?= $estrutura['id'] ?>"><?= $estrutura['titulo'] ?></a>
                        <?php endforeach; ?>
                      </div>
                    </div>
                  <?php  } ?>
                  <?php if (!empty($sqlOrganograma)) { ?>
                    <a class="dropdown-item acessibilidade" href="<?= $CAMINHO ?>organograma/">
                      Organograma
                    </a>
                  <?php } ?>
                </div>
              </li>
            <?php } else { ?>
              <li class="nav-item dropdown" style="display: none;"></li>
            <?php } ?>
          </ul>


          <ul class="nav navbar-nav nav-flex-icons ml-auto">
            <?php
            $qryConvenios = Conexao::chamar()->prepare("SELECT id, descricao FROM convenio_categoria WHERE id_cliente = :id_cliente AND status_registro = :status_registro ORDER BY descricao");
            $qryConvenios->bindValue(":status_registro", "A", PDO::PARAM_STR);
            $qryConvenios->bindValue("id_cliente", $idCliente, PDO::PARAM_STR);
            $qryConvenios->execute();
            $sqlConvenios = $qryConvenios->fetchAll(PDO::FETCH_ASSOC);
            ?>
            <?php if (!empty($sqlConvenios)) { ?>
              <li class="nav-item dropdown">
                <a class="nav-link acessibilidade" href="#" id="convenios" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                  CONV&Ecirc;NIOS
                </a>
                <div class="dropdown-menu" aria-labelledby="convenios">
                  <?php foreach ($sqlConvenios as $convenios) { ?>
                    <a class="dropdown-item acessibilidade" href="<?= $CAMINHO ?>convenios/<?= $convenios['id'] ?>"><?= $convenios['descricao'] ?></a>
                  <?php } ?>
                </div>
              </li>
            <?php } else { ?>
              <li class="nav-item dropdown" style="display: none;"></li>
            <?php } ?>
          </ul>

          <ul class="nav navbar-nav nav-flex-icons ml-auto">
            <?php
            $qryInvestimentos = Conexao::chamar()->prepare("SELECT id, descricao FROM investimento_categoria WHERE id_cliente = :id_cliente AND status_registro = :status_registro ORDER BY descricao");
            $qryInvestimentos->bindValue(":status_registro", "A", PDO::PARAM_STR);
            $qryInvestimentos->bindValue("id_cliente", $idCliente, PDO::PARAM_STR);
            $qryInvestimentos->execute();
            $sqlInvestimentos = $qryInvestimentos->fetchAll(PDO::FETCH_ASSOC);
            ?>
            <?php if (!empty($sqlInvestimentos)) { ?>
              <li class="nav-item dropdown">
                <a class="nav-link acessibilidade" href="#" id="investimento" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                  INVESTIMENTOS
                </a>
                <div class="dropdown-menu" aria-labelledby="investimento">
                  <?php foreach ($sqlInvestimentos as $investimentos) { ?>
                    <a class="dropdown-item acessibilidade" href="<?= $CAMINHO ?>investimento/<?= $investimentos['id'] ?>"><?= $investimentos['descricao'] ?></a>
                  <?php } ?>
                </div>
              </li>
            <?php } else { ?>
              <li class="nav-item dropdown" style="display: none;"></li>
            <?php } ?>
          </ul>

          <ul class="nav navbar-nav nav-flex-icons ml-auto">
            <?php
            $qryPrevidencia = Conexao::chamar()->prepare("SELECT id, descricao FROM previdencia_categoria WHERE id_cliente = :id_cliente AND status_registro = :status_registro ORDER BY descricao");
            $qryPrevidencia->bindValue(":status_registro", "A", PDO::PARAM_STR);
            $qryPrevidencia->bindValue("id_cliente", $idCliente, PDO::PARAM_STR);
            $qryPrevidencia->execute();
            $sqlPrevidencia = $qryPrevidencia->fetchAll(PDO::FETCH_ASSOC);
            ?>
            <?php if (!empty($sqlPrevidencia)) { ?>
              <li class="nav-item dropdown">
                <a class="nav-link acessibilidade" href="#" id="previdencia" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                  PREVID&Ecirc;NCIA
                </a>
                <div class="dropdown-menu" aria-labelledby="previdencia">
                  <?php foreach ($sqlPrevidencia as $previdencia) { ?>
                    <a class="dropdown-item acessibilidade" href="<?= $CAMINHO ?>previdencia/<?= $previdencia['id'] ?>"><?= $previdencia['descricao'] ?></a>
                  <?php } ?>
                </div>
              </li>
            <?php } else { ?>
              <li class="nav-item dropdown" style="display: none;"></li>
            <?php } ?>
          </ul>

          <ul class="nav navbar-nav nav-flex-icons ml-auto">
            <?php
            $qryCenso = Conexao::chamar()->prepare("SELECT id, descricao FROM censo_categoria WHERE id_cliente = :id_cliente AND status_registro = :status_registro ");
            $qryCenso->bindValue(":status_registro", "A", PDO::PARAM_STR);
            $qryCenso->bindValue("id_cliente", $idCliente, PDO::PARAM_STR);
            $qryCenso->execute();
            $sqlCenso = $qryCenso->fetchAll(PDO::FETCH_ASSOC);

            $qryControleSocial = Conexao::chamar()->prepare("SELECT * FROM controle_social_categoria WHERE id_cliente = :id_cliente AND status_registro = :status_registro ");
            $qryControleSocial->bindValue(":status_registro", "A", PDO::PARAM_STR);
            $qryControleSocial->bindValue("id_cliente", $idCliente, PDO::PARAM_STR);
            $qryControleSocial->execute();
            $sqlControleSocial = $qryControleSocial->fetchAll(PDO::FETCH_ASSOC);

            $qryDownload = Conexao::chamar()->prepare("SELECT * FROM download_categoria WHERE id_cliente = :id_cliente AND status_registro = :status_registro ");
            $qryDownload->bindValue(":status_registro", "A", PDO::PARAM_STR);
            $qryDownload->bindValue("id_cliente", $idCliente, PDO::PARAM_STR);
            $qryDownload->execute();
            $sqlDownload = $qryDownload->fetchAll(PDO::FETCH_ASSOC);

            $qryInformativo = Conexao::chamar()->prepare("SELECT * FROM informativo WHERE id_cliente = :id_cliente AND status_registro = :status_registro ");
            $qryInformativo->bindValue(":status_registro", "A", PDO::PARAM_STR);
            $qryInformativo->bindValue("id_cliente", $idCliente, PDO::PARAM_STR);
            $qryInformativo->execute();
            $sqlInformativo = $qryInformativo->fetchAll(PDO::FETCH_ASSOC);

            $qryPerguntas = Conexao::chamar()->prepare("SELECT * FROM pergunta_frequente WHERE id_cliente = :id_cliente AND status_registro = :status_registro ");
            $qryPerguntas->bindValue(":status_registro", "A", PDO::PARAM_STR);
            $qryPerguntas->bindValue("id_cliente", $idCliente, PDO::PARAM_STR);
            $qryPerguntas->execute();
            $sqlPerguntas = $qryPerguntas->fetchAll(PDO::FETCH_ASSOC);

            $qryPesquisa = Conexao::chamar()->prepare("SELECT * FROM pesquisa_categoria WHERE id_cliente = :id_cliente AND status_registro = :status_registro ");
            $qryPesquisa->bindValue(":status_registro", "A", PDO::PARAM_STR);
            $qryPesquisa->bindValue("id_cliente", $idCliente, PDO::PARAM_STR);
            $qryPesquisa->execute();
            $sqlPesquisa = $qryPesquisa->fetchAll(PDO::FETCH_ASSOC);

            $qryPesquisa = Conexao::chamar()->prepare("SELECT * FROM pesquisa_categoria WHERE id_cliente = :id_cliente AND status_registro = :status_registro ");
            $qryPesquisa->bindValue(":status_registro", "A", PDO::PARAM_STR);
            $qryPesquisa->bindValue("id_cliente", $idCliente, PDO::PARAM_STR);
            $qryPesquisa->execute();
            $sqlPesquisa = $qryPesquisa->fetchAll(PDO::FETCH_ASSOC);

            $qryPesquisa = Conexao::chamar()->prepare("SELECT * FROM pesquisa_categoria WHERE id_cliente = :id_cliente AND status_registro = :status_registro ");
            $qryPesquisa->bindValue(":status_registro", "A", PDO::PARAM_STR);
            $qryPesquisa->bindValue("id_cliente", $idCliente, PDO::PARAM_STR);
            $qryPesquisa->execute();
            $sqlPesquisa = $qryPesquisa->fetchAll(PDO::FETCH_ASSOC);

            $qryPlanejamento = Conexao::chamar()->prepare("SELECT * FROM planejamento_categoria WHERE id_cliente = :id_cliente AND status_registro = :status_registro ");
            $qryPlanejamento->bindValue(":status_registro", "A", PDO::PARAM_STR);
            $qryPlanejamento->bindValue("id_cliente", $idCliente, PDO::PARAM_STR);
            $qryPlanejamento->execute();
            $sqlPlanejamento = $qryPlanejamento->fetchAll(PDO::FETCH_ASSOC);

            $qryPrograma = Conexao::chamar()->prepare("SELECT * FROM programa WHERE id_cliente = :id_cliente AND status_registro = :status_registro ");
            $qryPrograma->bindValue(":status_registro", "A", PDO::PARAM_STR);
            $qryPrograma->bindValue("id_cliente", $idCliente, PDO::PARAM_STR);
            $qryPrograma->execute();
            $sqlPrograma = $qryPrograma->fetchAll(PDO::FETCH_ASSOC);

            $qryTelefones = Conexao::chamar()->prepare("SELECT * FROM telefone_util WHERE id_cliente = :id_cliente AND status_registro = :status_registro ");
            $qryTelefones->bindValue(":status_registro", "A", PDO::PARAM_STR);
            $qryTelefones->bindValue("id_cliente", $idCliente, PDO::PARAM_STR);
            $qryTelefones->execute();
            $sqlTelefones = $qryTelefones->fetchAll(PDO::FETCH_ASSOC);

            $qryLinks = Conexao::chamar()->prepare("SELECT * FROM link_categoria WHERE id_cliente = :id_cliente AND status_registro = :status_registro ");
            $qryLinks->bindValue(":status_registro", "A", PDO::PARAM_STR);
            $qryLinks->bindValue("id_cliente", $idCliente, PDO::PARAM_STR);
            $qryLinks->execute();
            $sqlLinks = $qryLinks->fetchAll(PDO::FETCH_ASSOC);

            $qryRecadastramento = Conexao::chamar()->prepare("SELECT * FROM recadastramento_categoria WHERE id_cliente = :id_cliente AND status_registro = :status_registro ");
            $qryRecadastramento->bindValue(":status_registro", "A", PDO::PARAM_STR);
            $qryRecadastramento->bindValue("id_cliente", $idCliente, PDO::PARAM_STR);
            $qryRecadastramento->execute();
            $sqlRecadastramento = $qryRecadastramento->fetchAll(PDO::FETCH_ASSOC);


            ?>
            <?php if (!empty($sqlCenso) || !empty($sqlControleSocial) || !empty($sqlDownload) || !empty($sqlInformativo) || !empty($sqlPerguntas) || !empty($sqlPesquisa) || !empty($sqlPlanejamento) || !empty($sqlPrograma) || !empty($sqlTelefones) || !empty($sqlLinks) || !empty($sqlRecadastramento)) { ?>

              <li class="nav-item dropdown">
                <a class="nav-link acessibilidade" href="#" id="servicos" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                  SERVI&Ccedil;OS
                </a>
                <div class="dropdown-menu" aria-labelledby="servicos">

                  <?php if (!empty($sqlCenso)) { ?>
                    <a class="dropdown-item acessibilidade" href="<?= $CAMINHO ?>servico/censo">Censo</a>
                  <?php } ?>

                  <?php if (!empty($sqlControleSocial)) { ?>
                    <a class="dropdown-item acessibilidade" href="<?= $CAMINHO ?>servico/controle_social">Controle Social</a>
                  <?php } ?>

                  <?php if (!empty($sqlDownload)) { ?>
                    <a class="dropdown-item acessibilidade" href="<?= $CAMINHO ?>downloads">Download</a>
                  <?php } ?>

                  <?php if (!empty($sqlInformativo)) { ?>
                    <a class="dropdown-item acessibilidade" href="<?= $CAMINHO ?>informativo">Informativos</a>
                  <?php } ?>

                  <?php if (!empty($sqlPerguntas)) { ?>
                    <a class="dropdown-item acessibilidade" href="<?= $CAMINHO ?>perguntas">Perguntas Frequentes</a>
                  <?php } ?>

                  <?php if (!empty($sqlPesquisa)) { ?>
                    <a class="dropdown-item acessibilidade" href="<?= $CAMINHO ?>pesquisa_satisfacao">Pesquisa</a>
                  <?php } ?>

                  <?php if (!empty($sqlPlanejamento)) { ?>
                    <a class="dropdown-item acessibilidade" href="<?= $CAMINHO ?>planejamento">Planejamento</a>
                  <?php } ?>

                  <?php if (!empty($sqlPrograma)) { ?>
                    <a class="dropdown-item acessibilidade" href="<?= $CAMINHO ?>programas">Programas</a>
                  <?php } ?>

                  <?php if (!empty($sqlTelefones)) { ?>
                    <a class="dropdown-item acessibilidade" href="<?= $CAMINHO ?>telefones">Telefones &Uacute;teis</a>
                  <?php } ?>

                  <?php if (!empty($sqlLinks)) { ?>
                    <a class="dropdown-item acessibilidade" href="<?= $CAMINHO ?>links">Links &Uacute;teis</a>
                  <?php } ?>

                  <?php if (!empty($sqlRecadastramento)) { ?>
                    <a class="dropdown-item acessibilidade" href="<?= $CAMINHO ?>recadastramento">Recadastramento</a>
                  <?php } ?>
                </div>
              </li>
            <?php } else { ?>
              <li class="nav-item dropdown" style="display: none;"></li>
            <?php } ?>
          </ul>
          <ul class="nav navbar-nav nav-flex-icons ml-auto">

            <li class="nav-item">
              <a class="nav-link acessibilidade" href="<?= $CAMINHO ?>contato/">
                CONTATO
              </a>
            </li>
          </ul>

        </div>
      </div>
    </nav>
  </div>
</div>
<style>
  .navbar-expand-lg .navbar-collapse {
    display: flex;
    -ms-flex-preferred-size: auto;
    justify-content: space-around;
    gap: 4.7rem;
  }
</style>

<script>
  window.onload = function() {
    if (window.jQuery) {
      $(document).ready(function() {
        $(".sidebarNavigation .navbar-collapse")
          .hide().clone().appendTo("body").removeAttr("class").addClass("sideMenu").show();
        $("body").append("<div class='overlay'></div>");
        $(".navbar-toggle, .navbar-toggler").on("click", function() {
          $(".sideMenu").addClass($(".sidebarNavigation").attr("data-sidebarClass"));
          $(".sideMenu, .overlay").toggleClass("open");
          $(".overlay").on("click", function() {
            $(this).removeClass("open");
            $(".sideMenu").removeClass("open")
          })
        });
        $("body").on("click", ".sideMenu.open .nav-item", function() {
          if (!$(this).hasClass("dropdown")) {
            $(".sideMenu, .overlay").toggleClass("open")
          }
        });
        $(window).resize(function() {
          if ($(".navbar-toggler").is(":hidden")) {
            $(".sideMenu, .overlay").hide()
          } else {
            $(".sideMenu, .overlay").show()
          }
        })
      })
    } else {
      console.log("sidebarNavigation Requires jQuery")
    }
  }

  $(document).ready(function() {
    $('.dropdown-hover').hover(
      function() {
        $(this).find('.hover-content').stop(true, true).slideDown(200);
        $(this).find('.fa').css('transform', 'rotate(180deg)');
      },
      function() {
        $(this).find('.hover-content').stop(true, true).slideUp(200);
        $(this).find('.fa').css('transform', 'rotate(0deg)');
      }
    );
  });
</script>
<style>
  .dropdown-hover {
    position: relative;
    display: inline-block;
    width: 100%;
  }

  .hover-content {
    display: none;
    position: relative;
    width: 100%;
    background-color: #f9f9f9;
    box-shadow: none;
    padding-left: 15px;
  }

  .dropdown-hover:hover .hover-content {
    display: block;
  }

  .hover-trigger .fa {
    margin-left: 5px;
    transition: transform 0.3s;
  }

  .dropdown-hover:hover .hover-trigger .fa {
    transform: rotate(180deg);
  }
</style>