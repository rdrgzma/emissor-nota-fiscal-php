<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require 'pdf/vendor/autoload.php';

use NFePHP\DA\NFe\Danfce; //Danfce é para NFCE

try {
    // Caminho do arquivo XML da NFC-e
    $xmlPath = 'xml_assinados/nfce/'.$url[3].'.xml';
    
    $docxml = file_get_contents($xmlPath);

    $danfce = new Danfce($docxml);
    $danfce->debugMode(true);//seta modo debug, deve ser false em produção
    $danfce->setPaperWidth(80); //seta a largura do papel em mm max=80 e min=58
    $danfce->setMargins(2);//seta as margens
    $danfce->setDefaultFont('arial');//altera o font pode ser 'times' ou 'arial'
    $danfce->setOffLineDoublePrint(true); //ativa ou desativa a impressão conjunta das via do consumidor e da via do estabelecimento qnado a nfce for emitida em contingência OFFLINE
    //$danfce->setPrintResume(true); //ativa ou desativa a impressao apenas do resumo
    //$danfce->setViaEstabelecimento(); //altera a via do consumidor para a via do estabelecimento, quando a NFCe for emitida em contingência OFFLINE
    //$danfce->setAsCanceled(); //força marcar nfce como cancelada
    $danfce->creditsIntegratorFooter('WEBNFe Sistemas - http://www.webnfe.com.br');
    $pdf = $danfce->render();
    header('Content-Type: application/pdf');
    echo $pdf;
    
} catch (Exception $e) {
    echo 'Erro ao gerar o DANFCE: ' . $e->getMessage() . PHP_EOL;
}
?>
