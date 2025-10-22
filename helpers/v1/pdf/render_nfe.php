<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require 'pdf/vendor/autoload.php';

use NFePHP\DA\NFe\Danfe;

try {
    // Caminho do arquivo XML
    $xmlPath = 'xml_assinados/nfe/'.$url[3].'.xml';

    if (!file_exists($xmlPath)) {
        throw new Exception('Arquivo XML não encontrado.');
    }

    // Carrega o XML da NF-e
    $xmlContent = file_get_contents($xmlPath);

    // Gera o DANFE
    $danfe = new Danfe($xmlContent);

    // Configura o PDF (opcional)
    $danfe->debugMode(true); 

    // Renderiza o DANFE diretamente no navegador (sem salvar)
    header('Content-Type: application/pdf');
    echo $danfe->render();
    $pdfContent = $danfe->render(); // Obtém o conteúdo do PDF
    
    /*$pdfPath = __DIR__ . '/danfe.pdf'; // Caminho para salvar o arquivo
    
    if (file_put_contents($pdfPath, $pdfContent)) {
        echo "DANFE salvo com sucesso em: $pdfPath" . PHP_EOL;
    } else {
        echo "Erro ao salvar o DANFE no caminho especificado: $pdfPath" . PHP_EOL;
    }*/
} catch (Exception $e) {
    echo 'Erro ao gerar DANFE: ' . $e->getMessage() . PHP_EOL;
}
