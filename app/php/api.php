<?php
//retorno das REQUEST para autenticacao
$requestMethod  = $_SERVER['REQUEST_METHOD'];
$tokenHeader    = $_SERVER['HTTP_AUTHORIZATION'];
$token          = str_replace('Bearer ', '', $tokenHeader);
//$headers = getallheaders(); //auternativa para caso seu servidor nao aceite Authorization Bearer
//$token = isset($headers['X-Authorization']) ? $headers['X-Authorization'] : null;

include('config/conecta.php');
if($token == $dadosConfig['access_token'] && $token <> ''){
    if($url[1] == 'v1' && $url[0] == 'api'){
        if($url[2] == 'statusSefaz'){
            if($requestMethod == 'GET'){
                include('helpers/v1/statusSefaz.php');
            } else {
                echo 'Essa solicitação só funciona via POST';
            }
        }
        if($url[2] == 'gerarNfe'){
            if($requestMethod == 'POST'){
                include('helpers/v1/gerarnfe.php');
            } else {
                echo 'Essa solicitação só funciona via POST';
            }
        }
        if($url[2] == 'gerarNfce'){
            if($requestMethod == 'POST'){
                include('helpers/v1/gerarnfce.php');
            } else {
                echo 'Essa solicitação só funciona via POST';
            }
        }
    }
} else {
    $erro['erro']  = 'token inválido.';
    echo json_encode($erro);
}
//endpoint para consultas, sem solicitar token
if($url[2] == 'consultarNfe'){
    if($requestMethod == 'GET'){
        include('helpers/v1/pdf/render_nfe.php');
    } else {
        echo 'Essa solicitação só funciona via POST';
    }
}

if($url[2] == 'consultarNfce'){
    if($requestMethod == 'GET'){
        include('helpers/v1/pdf/render_nfce.php');
    } else {
        echo 'Essa solicitação só funciona via POST';
    }
}