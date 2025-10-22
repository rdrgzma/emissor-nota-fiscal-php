<?php
//codigo desenvolvido por Maycon Braga - mayconbraga.com.br
//duvidas: mayconbraga@plataformafly.com.br

//Instagram: https://www.instagram.com/maycon_bragaa/

//Se esse codigo te ajudou, se inscreva em meu canal para me ajudar.
//https://www.youtube.com/channel/UCA-KyYzFNGEthbpQ1kBWHxQ



//Caso queira ajudar financeiramente, segue a chave do meu pix: 31.061.051/0001-57
?>
<?php
ini_set('display_errors', 0); // Desabilita a exibição de erros
error_reporting(0);

$json       = file_get_contents('php://input');
$result_request  = json_decode($json, true);

$baseUrl    = ''; //seusite.com sem HTTPS:// SEM WWW SOMENTE O DOMINIO

//variavel $token vem do arquivo app/php/api.php ela é recebida do Bearer do Curl
$pdo = new PDO('mysql:host=localhost;dbname=BANCO', 'USER', 'SENHA');
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$sql = "SELECT * FROM config_sped WHERE access_token = :access_token";
$stmt = $pdo->prepare($sql);
$stmt->execute([':access_token' => $token]);

$dadosConfig = $stmt->fetch(PDO::FETCH_ASSOC);
//var_dump($dadosConfig);