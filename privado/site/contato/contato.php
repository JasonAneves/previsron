<?php
if (isset($_POST['enviar'])) {
  if (!empty($_POST['g-recaptcha-response'])) {
    $url = "https://www.google.com/recaptcha/api/siteverify";
    $secret = "6Lf2mBwqAAAAAGwuGviD1DXgJ1fF7Gl6d7USL2Uj";
    $response = $_POST['g-recaptcha-response'];
    $variaveis = "secret=" . $secret . "&response=" . $response;

    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_POST, 1);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $variaveis);
    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, 1);
    curl_setopt($ch, CURLOPT_HEADER, 0);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
    $resposta = curl_exec($ch);
    $resultado = json_decode($resposta);
  }

  if (!empty($_POST)) {
    if ($_SESSION['validacao']) {
      $mens = "Selecione a imagem correta...";
    } else if (empty($_POST['nome'])) {
      $mens = "Informe seu nome!";
    } else if (empty($_POST['email']) || filter_var($_POST['email'], FILTER_VALIDATE_EMAIL) === false) {
      $mens = "Forneça um e-mail válido!";
    } else if (empty($_POST['telefone'])) {
      $mens = "Informe seu telefone!";
    } else {
      // Verificar e processar o anexo
      $fileError = $_FILES['arquivo']['error'];
      $fileType = $_FILES['arquivo']['type'];
      $fileTmpName = $_FILES['arquivo']['tmp_name'];
      $fileName = $_FILES['arquivo']['name'];

      if ($fileError === UPLOAD_ERR_OK) {
        if ($fileType === 'application/pdf') {
          $uploadDir = 'uploads/'; // Diretório onde o arquivo será salvo
          if (!file_exists($uploadDir)) {
            mkdir($uploadDir, 0777, true);
          }
          $uploadFile = $uploadDir . basename($fileName);
          if (move_uploaded_file($fileTmpName, $uploadFile)) {
            $fileAttachment = $uploadFile;
          } else {
            $mens = "Erro ao salvar o arquivo. Tente novamente.";
          }
        } else {
          $mens = "Apenas arquivos PDF são permitidos.";
        }
      } else {
        $mens = "Erro no upload do arquivo.";
      }

      $to = $configuracao['email'];
      $subject = "Contato Site Previdencia";

      $html  = "<html><body>";
      $html .= "<p>" . date("d/m/Y H:i") . "</p>";
      $html .= "<p><strong>Nome: </strong>";
      $html .= "$_POST[nome]</p>";
      $html .= "<p><strong>Email: </strong>";
      $html .= "$_POST[email]</p>";
      $html .= "<p><strong>Telefone: </strong>";
      $html .= "$_POST[telefone]</p>";
      $html .= "<p><strong>Mensagem: </strong>";
      $html .= nl2br($_POST['mensagem']) . "</p>";
      $html .= "<p><strong>IP do remetente: </strong>";
      $html .= $_SERVER['REMOTE_ADDR'] . "</p>";
      $html .= "</body></html>";

      $headers = "From: {$configuracao['email']}\r\n";
      $headers .= "Return-Path: {$_POST['nome']} <{$_POST['email']}>\r\n";
      $headers .= "MIME-Version: 1.1\r\n";
      $headers .= "Content-Type: multipart/mixed; boundary=\"boundary1\"\r\n\r\n";

      $message = "--boundary1\r\n";
      $message .= "Content-Type: text/html; charset=UTF-8\r\n";
      $message .= "Content-Transfer-Encoding: 7bit\r\n\r\n";
      $message .= $html . "\r\n\r\n";

      if (isset($fileAttachment)) {
        $message .= "--boundary1\r\n";
        $message .= "Content-Type: application/pdf; name=\"" . basename($fileAttachment) . "\"\r\n";
        $message .= "Content-Transfer-Encoding: base64\r\n";
        $message .= "Content-Disposition: attachment; filename=\"" . basename($fileAttachment) . "\"\r\n\r\n";
        $message .= chunk_split(base64_encode(file_get_contents($fileAttachment))) . "\r\n\r\n";
        $message .= "--boundary1--";
      }

      $mailSent = mail($to, html_entity_decode($subject), $message, $headers);
      $mailSent = mail($_POST['email'], html_entity_decode($subject), html_entity_decode("Obrigado, recebemos sua mensagem em breve entraremos em contato"), $headers);

      if ($mailSent) {
        $mens = "Sua mensagem foi enviada com sucesso. Em breve entraremos em contato.";
        $redirect = true;
        $_POST['email'] = "";
        $_POST['nome'] = "";
        $_POST['telefone'] = "";
        $_POST['mensagem'] = "";
        if (isset($fileAttachment)) {
          unlink($fileAttachment); // Exclui o arquivo temporário após o envio
        }
      } else {
        $mens = "Erro ao enviar a mensagem! Tente novamente mais tarde!";
      }
    }
  }
}
?>




<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <script src="https://js.hcaptcha.com/1/api.js" async defer></script>
  <title>Document</title>
  <!-- <script src="https://www.google.com/recaptcha/api.js" async defer></script> -->
  <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
</head>

<body>
  <div class="row">
    <div class="container">
      <h2>Fale Conosco</h2>
      <div class="col-md-8 col-xs-12">
        <br>
        <?php
        if (!empty($_POST) && isset($mens)) {
          if (isset($redirect) && $redirect) {
            echo "<script>
                            swal('$mens').then(() => {
                                setTimeout(() => {
                                    window.location.href = 'http://previsron.com.br/';
                                }, 2000,); // Tempo de atraso em milissegundos (2000ms = 2s)
                            });
                        </script>";
          } else {
            echo "<div class='alert alert-danger' onclick='$(this).hide();'>{$mens}</div>";
          }
        }
        ?>
        <form class="form-horizontal" name="contato" action="" enctype="multipart/form-data" method="POST">
          <div class="form-group">
            <label for="nome" class="col-md-12">Nome:</label>
            <div class="col-md-12">
              <input type="text" class="form-control" id="nome" name="nome" value="" placeholder="Informe seu nome" required>
            </div>
          </div>
          <div class="form-group">
            <label for="telefone" class="col-md-2">Telefone:</label>
            <div class="col-md-12">
              <input type="tel" class="form-control telefone" id="telefone" name="telefone" placeholder="Informe seu telefone somente números" required>
            </div>
          </div>
          <div class="form-group">
            <label for="email" class="col-md-2">Email:</label>
            <div class="col-md-12">
              <input type="email" class="form-control email" id="email" name="email" value="" placeholder="Informe seu email" required>
            </div>
          </div>
          <div class="form-group">
            <label for="mensagem" class="col-md-12">Mensagem:</label>
            <div class="col-md-12">
              <textarea class="form-control" rows="4" name="mensagem" id="mensagem" placeholder="Informe sua mensagem"></textarea>
            </div>
          </div>
          <div class="form-group">
            <label for="arquivo" class="col-md-12">Anexo (PDF apenas):</label>
            <div class="col-md-12">
              <input type="file" class="form-control" id="arquivo" name="arquivo" accept=".pdf">
            </div>
          </div>
          <div class="h-captcha" data-sitekey="1db08e12-09ee-4d48-9f26-1bc4efaea932"></div>

          <!-- <div class="g-recaptcha" data-sitekey="6Lf2mBwqAAAAADcMDJ48J4V9-xhDfjQ3BkE21Gz9"></div> -->

          <div class="form-group">
            <div class="col-md-12 col-sm-12 col-xs-12" style="display: flex; align-items: center;justify-content:center;flex-wrap: wrap;">
              <button type="reset" class="btn btn-warning" style="margin: 10px;">
                <i class="fa fa-refresh"></i> Limpar
              </button>
              <button type="submit" class="btn btn-primary valida_enviar" name="enviar" onclick="return valida()" style="margin: 10px;">
                <i class="fa fa-send"></i> Enviar
              </button>
            </div>
          </div>
        </form>
      </div>

    </div>
  </div>
 <script>
  document.addEventListener("DOMContentLoaded", function() {
  const telefoneInput = document.getElementById("telefone");
  telefoneInput.addEventListener("input", function(e) {
    let value = e.target.value.replace(/\D/g, ""); // Remove caracteres não numéricos
    if (value.length > 11) value = value.slice(0, 11); // Limita a 11 dígitos
    
    // Formatação base
    if (value.length > 2) {
      value = `(${value.slice(0, 2)}) ${value.slice(2)}`;
    }
    
    // Aplica o traço de acordo com o comprimento
    if (value.length > 9 && value.length <= 13) {
      // Telefone fixo (8 dígitos): (44) 3305-1660
      value = value.replace(/(\(\d{2}\)) (\d{4})(\d{4})/, "$1 $2-$3");
    } else if (value.length > 13) {
      // Celular (9 dígitos): (44) 98888-8888
      value = value.replace(/(\(\d{2}\)) (\d{5})(\d{4})/, "$1 $2-$3");
    }
    
    e.target.value = value;
  });
});
</script>



</body>

</html>