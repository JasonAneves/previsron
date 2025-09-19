<?php
$queryInst = Conexao::chamar()->prepare("SELECT id_cliente.*
    FROM (
    SELECT popup.*,
    IF (data_inicial < CURRENT_DATE() 
    OR (data_inicial = CURRENT_DATE()
    AND (hora_inicial IS NULL 
    OR CAST(hora_inicial AS time) <= CURRENT_TIME())), 'S', 'N') AS inicio,
    IF (data_limite IS NULL 
    OR (data_limite > CURRENT_DATE() 
    OR (data_limite = CURRENT_DATE() 
    AND (hora_limite IS NULL 
    OR CAST(hora_limite AS time) >= CURRENT_TIME()))), 'S', 'N') AS fim 
    FROM popup
    WHERE status_registro = :status_registro
    AND id_cliente = :id_cliente) AS id_cliente
    ORDER BY id ASC
    LIMIT 3");
$queryInst->bindValue(":status_registro", "A", PDO::PARAM_STR);
$queryInst->bindValue("id_cliente", $idCliente, PDO::PARAM_STR);
$queryInst->execute();
$sql = $queryInst->fetchAll(PDO::FETCH_ASSOC);
?>

<div aria-live="polite" aria-atomic="true" style="position: relative;">
  <!-- Posição do toast -->
  <div class="msgs-popup">

    <!-- Bloco da mensagem -->
    <?php
    $iToast = count($sql);
    $primeira = true;
    foreach ($sql as $toast):
      if ($toast['inicio'] == 'S' && $toast['fim'] == 'S') { ?>

        <div class="toast" id="toast<?= $iToast ?>" role="alert" aria-live="assertive" aria-atomic="true" style="display:none;">
          <div class="toast-header" style="display: flex;">
            <!-- Alterado: removido o data-toggle="modal" e data-target do toast e adicionado classe 'popup-image' para a imagem -->
            <div class="popup-image-container">
              <img class="img-thumbnail popup-image" data-id="<?= $toast['id'] ?>" data-title="<?= htmlspecialchars($toast['titulo']) ?>" style="width: 50px; object-fit: contain; cursor: pointer;" src="<?= $CAMINHOIMG ?>/<?= $toast['foto']; ?>" />
            </div>
            <div style="display: flex;flex-direction: column;">
              <strong class="mr-auto">Novo aviso</strong>
              <small class="text-muted"><?= formata_data($toast['data_inicial']) ?></small>
            </div>
          </div>
          <div class="toast-body">
            <a href="<?= $toast['url'] ?>" target="_blank">
              <?= $toast['titulo'] ?>
            </a>
          </div>
        </div>
      <?php } ?>

    <?php
      $iToast--;
      $primeira = false;
    endforeach; ?>
  </div>
</div>

<div style="position: relative;">
  <div class="popup-box">
    <div class="popup-count popupToggle" style="display: none;"><?= count($sql) ?></div>
    <div class="popup-circle popupToggle" onclick="popupOnOff()" style="display: none;">
      <h1>!</h1>
    </div>
  </div>
</div>

<!-- Modelo de modal para mostrar a imagem ampliada -->
<?php foreach ($sql as $toast):
  if ($toast['inicio'] == 'S' && $toast['fim'] == 'S') { ?>
    <div class="modal fade" id="popup-modal-<?= $toast['id'] ?>" tabindex="-1" role="dialog" aria-labelledby="popupModalLabel-<?= $toast['id'] ?>" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="popupModalLabel-<?= $toast['id'] ?>"><?= htmlspecialchars($toast['titulo']) ?></h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
          <div class="modal-body text-center">
            <a href="<?= $toast['url'] ?>" target="_blank">
              <img src="<?= $CAMINHOIMG ?>/<?= $toast['foto']; ?>" class="img-fluid" alt="<?= htmlspecialchars($toast['titulo']) ?>">
            </a>
          </div>
          <div class="modal-footer">
            <a href="<?= $CAMINHOIMG ?>/<?= $toast['foto']; ?>" class="btn btn-primary" download>Baixar Imagem</a>
            <button type="button" class="btn btn-secondary" data-dismiss="modal">Fechar</button>
          </div>
        </div>
      </div>
    </div>
<?php }
endforeach; ?>

<script>
  $(document).ready(function() {
    // Remover qualquer evento lightbox existente para evitar duplicação
    $(document).off('click', '*[data-toggle="lightbox"]');
    $(document).off('click', '.popup-image');

    // Adicionar um manipulador de evento único para imagens popup
    $(document).on('click', '.popup-image', function() {
      var id = $(this).data('id');
      $('#popup-modal-' + id).modal('show');
    });
  });

  // exibir notificações
  function popupOnOff() {
    $(".popupToggle").fadeOut('fast');

    function mostarPopups() {
      setTimeout(function() {
        $(document).ready(function() {
          $("#toast1").fadeIn(1000);
        });
      }, 500);

      setTimeout(function() {
        $(document).ready(function() {
          $("#toast2").fadeIn(1000);
        });
      }, 1000);

      setTimeout(function() {
        $(document).ready(function() {
          $("#toast3").fadeIn(1000);
        });
      }, 1500);
    }
    mostarPopups();

    // ocultar notificações
    function ocultarPopups() {
      setTimeout(function() {
        $(document).ready(function() {
          $('#toast1').fadeOut('slow');
        });
      }, 10000);
      setTimeout(function() {
        $(document).ready(function() {
          $('#toast2').fadeOut('slow');
        });
      }, 10500);

      setTimeout(function() {
        $(document).ready(function() {
          $('#toast3').fadeOut('slow');
        });
      }, 11000);
    }
    ocultarPopups();

    setTimeout(function() {
      $(".popupToggle").fadeIn('fast');
    }, 12000);
  }
  popupOnOff();
</script>