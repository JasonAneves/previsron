<?php
session_start();
include_once("../conexao.php");

// Coleta informações do usuário
$ip = $_SERVER['REMOTE_ADDR'];
$user_agent = $_SERVER['HTTP_USER_AGENT'];
$id_alternativa = $url[$ii];

// Gera um identificador único para este navegador (se não existir)
if (!isset($_SESSION['browser_id'])) {
    $_SESSION['browser_id'] = md5($ip . $user_agent . rand(1000, 9999));
}
$browser_id = $_SESSION['browser_id'];

// Gerar uma "impressão digital" do usuário mais única
$user_fingerprint = md5($ip . substr($user_agent, 0, 50) . $browser_id);

// Obter o id da enquete baseado na alternativa selecionada
$qryEnquete = Conexao::chamar()->prepare("SELECT * 
FROM enquete_alternativa
WHERE id = :id_alternativa");
$qryEnquete->bindParam(':id_alternativa', $url[$ii]);
$qryEnquete->execute();
$buscaEnquete = $qryEnquete->fetch(PDO::FETCH_ASSOC);
$id_enquete = $buscaEnquete['id_enquete'];

// Verificar se este usuário específico já votou nesta enquete hoje
$qryVoto = Conexao::chamar()->prepare("SELECT DISTINCT enquete_voto.*
FROM enquete_voto
WHERE enquete_voto.id_enquete = :id_enquete
AND enquete_voto.fingerprint = :fingerprint
AND DATE(enquete_voto.data) = CURDATE()");
$qryVoto->bindParam(':id_enquete', $id_enquete);
$qryVoto->bindParam(':fingerprint', $user_fingerprint);
$qryVoto->execute();
$buscaVoto = $qryVoto->fetchAll(PDO::FETCH_ASSOC);

if (count($buscaVoto) == 0) {
    // O usuário não votou nesta enquete hoje, processar o voto
    $stUpdate = Conexao::chamar()->prepare("UPDATE enquete_alternativa
    SET votos = votos + 1
    WHERE id = :id_alternativa");
    $stUpdate->bindParam(':id_alternativa', $url[$ii]);
    $update = $stUpdate->execute();
    
    if($update) {
        if($id_alternativa != 0) {
            // Registrar o voto com timestamp e fingerprint
            $setVoto = Conexao::chamar()->prepare("INSERT INTO enquete_voto SET 
            id_enquete = :id_enquete, 
            id_alternativa = :id_alternativa, 
            ip = :ip,
            fingerprint = :fingerprint,
            user_agent = :user_agent,
            data = NOW()");
            $setVoto->bindParam(':id_enquete', $id_enquete);
            $setVoto->bindParam(':id_alternativa', $id_alternativa);
            $setVoto->bindParam(':ip', $ip);
            $setVoto->bindParam(':fingerprint', $user_fingerprint);
            $setVoto->bindParam(':user_agent', $user_agent);
            $setVoto->execute();
        }
        $_SESSION['sim'] = "<div class='alert alert-success sumir'>Voto recebido com sucesso!</div>";
        echo "<script>history.back();</script>";
    } else {
        $_SESSION['erro'] = "<div class='alert alert-danger sumir'>Erro ao votar!</div>";
        echo "<script>history.back();</script>";
    }
} else {
    // O usuário já votou nesta enquete hoje
    $_SESSION['nao'] = "<div class='alert alert-danger sumir'>Voc&ecirc; j&aacute; votou nesta enquete hoje!</div>";
    echo "<script>history.back();</script>";
}
?>
<div class="d-flex justify-content-center align-items-center" style="min-height:500px;">
  <h5>computando voto...</h5>
</div>