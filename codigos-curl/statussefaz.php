<?php
$curl = curl_init();
$access_token   = '321';

curl_setopt_array($curl, array(
  CURLOPT_URL => 'https://seusite.com/api/v1/statusSefaz',
  CURLOPT_RETURNTRANSFER => true,
  CURLOPT_ENCODING => '',
  CURLOPT_MAXREDIRS => 10,
  CURLOPT_TIMEOUT => 0,
  CURLOPT_FOLLOWLOCATION => true,
  CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
  CURLOPT_CUSTOMREQUEST => 'GET',
  CURLOPT_HTTPHEADER => array(
    'Content-Type: application/json',
    'Authorization: Bearer '.$access_token
  ),
));

$response = curl_exec($curl);
$resultado = json_decode($response);
var_dump($resultado); //descomente para ver o retorno da api
curl_close($curl);
?>