<?php
// Conexão com o banco de dados
include('config/conecta.php');

// Carregar autoload do Composer
require 'vendor/autoload.php';
use NFePHP\NFe\Tools;
use NFePHP\Common\Certificate;
try {
    // Configuração do sistema
    // Configuração da SEFAZ
    $configJson = json_encode([
        'atualizacao' => date('Y-m-d H:i:s'),
        'tpAmb' => 2, // 1 = Produção, 2 = Homologação
        'razaosocial' => '',
        'siglaUF' => 'SP',
        'cnpj' => '',
        'schemes' => 'PL_008i2',
        'versao' => '4.00',
        'tokenIBPT' => 'AAAAAA',
        'CSC' => '',
        'CSCid' => '000001',
        'aProxyConf' => [
            'proxyIp' => '',
            'proxyPort' => '',
            'proxyUser' => '',
            'proxyPass' => ''
        ]
    ]);
    
    // Certificado Digital
    $certificado = file_get_contents('helpers/certificados/certificado.pfx');
    $password = '';
    $certificate = Certificate::readPfx($certificado, $password);

    // Instanciar a ferramenta NFePHP
    $tools = new Tools($configJson, $certificate);
    $tools->model('55'); // Modelo 55 para NF-e

    // Consultar o status do serviço
    $response = $tools->sefazStatus();

    $dom = new DOMDocument();
    $dom->preserveWhiteSpace = false;
    $dom->formatOutput = true;
    $dom->loadXML($response);

    //echo "XML Formatado:\n";
    //echo $dom->saveXML();
    // Remover o namespace do XML para facilitar o acesso aos dados
    $xml = simplexml_load_string($response, null, LIBXML_NOCDATA);
    $xml->registerXPathNamespace('ns', 'http://www.portalfiscal.inf.br/nfe');

    $status = (string)$xml->xpath('//ns:cStat')[0]; // Código do status
    $motivo = (string)$xml->xpath('//ns:xMotivo')[0]; // Motivo
    $dataRecebimento = (string)$xml->xpath('//ns:dhRecbto')[0]; // Data de recebimento
    
    header('Content-Type: application/json');
    $dadosRetorno['status'] = $status;
    $dadosRetorno['motivo'] = $motivo;
    echo json_encode($dadosRetorno);
    //echo "Data de Recebimento: $dataRecebimento\n";
} catch (Exception $e) {
    echo "Erro ao consultar o status do serviço: " . $e->getMessage();
}
