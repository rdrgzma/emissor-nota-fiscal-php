<?php
// Conexão com o banco de dados
include('config/conecta.php');

require 'vendor/autoload.php';

use NFePHP\NFe\Tools;
use NFePHP\NFe\Make;
use NFePHP\Common\Certificate;
use NFePHP\Common\Soap\SoapFake;

// Configuração do sistema
$configJson = json_encode([
    'atualizacao' => date('Y-m-d H:i:s'),
    'tpAmb' => intval($dadosConfig['ambiente']), // 1 = Produção, 2 = Homologação
    'razaosocial' => $dadosConfig['razaosocial'],
    'siglaUF' => $dadosConfig['siglaUF'],
    'cnpj' => $dadosConfig['cnpj'],
    'schemes' => $dadosConfig['schemes'],
    'versao' => '4.00',
    'tokenIBPT' => 'AAAAAA',
    'CSC' => $dadosConfig['CSC'],
    'CSCid' => $dadosConfig['CSCid'],
    'aProxyConf' => [
        'proxyIp' => '',
        'proxyPort' => '',
        'proxyUser' => '',
        'proxyPass' => ''
    ]
]);

// Carregar o certificado digital
$certificado = file_get_contents('helpers/certificados/'.$dadosConfig['certificado']);
$password = $dadosConfig['senha'];
$certificate = Certificate::readPfx($certificado, $password);

// Criar instância da ferramenta
$tools = new Tools($configJson, $certificate);
$tools->model('55'); // Define o modelo para NFC-e

try {

    $make = new Make();


    //infNFe OBRIGATÓRIA
    $std = new \stdClass();
    $std->Id = '';
    $std->versao = '4.00';
    $infNFe = $make->taginfNFe($std);

    //ide OBRIGATÓRIA
    $std = new \stdClass(); // Criação de um objeto padrão para armazenar os dados da seção "ide"
    $std->cUF       = $result_request['ide']['cUF']; // Código da UF do emitente da NFe
    $std->cNF       = '03701267'; // Código numérico da NFe
    $std->natOp     = $result_request['ide']['natOp']; // Natureza da operação
    $std->mod       = $result_request['ide']['mod']; // Modelo do documento fiscal (55 - NFe & 65 NFCe)
    $std->serie     = $result_request['ide']['serie']; // Série da NFe
    $std->nNF       = $result_request['ide']['nNF']; // Número da NFe
    $std->dhEmi     = date('Y-m-d\TH:i:sP'); // Data e hora de emissão da NFe
    $std->dhSaiEnt  = null; // Data e hora de saída ou entrada da mercadoria
    $std->tpNF      = '1'; // Tipo da NFe (1 - Saída, 0 - Entrada)
    $std->idDest    = $result_request['ide']['idDest']; // Identificador do destino da operação (1 - Interna, 2 - Interestadual, 3 - Exterior)
    $std->cMunFG    = $result_request['ide']['cMunFG']; // Código IBGE do município do emitente
    $std->tpImp     = '1'; // (0 - Sem geração de DANFE) (1 - Retrato (padrão A4)) (2 - Paisagem) (3 - DANFE NFC-e normal (térmico)) (4 - DANFE NFC-e em contingência (térmico))
    $std->tpEmis    = '1'; // Tipo de emissão da NFe (1 - Normal)
    $std->cDV       = '2'; // Dígito verificador da chave de acesso
    $std->tpAmb     = intval($dadosConfig['ambiente']); // Tipo de ambiente (1 - Produção, 2 - Homologação)
    $std->finNFe    = '1'; // Finalidade da emissão (1 - Normal, 2 - Complementar, etc.)
    $std->indFinal  = $result_request['ide']['indFinal']; // Indicador de consumidor final (1 - Consumidor Final, 0 - Não)
    $std->indPres   = $result_request['ide']['indPres']; // Indicador de presença do comprador (1 - Presencial)
    $std->procEmi   = '3'; // 0 - Emissão de NF-e com aplicativo do contribuinte 1 - Emissão de NF-e avulsa pelo Fisco 2 - Emissão de NF-e avulsa por aplicativo disponibilizado pelo Fisco 3 - Emissão de NF-e pelo contribuinte com aplicativo fornecido pelo Fisco 4 - (Uso exclusivo da SEFAZ)
    $std->verProc   = '4.13'; // Versão do processo de emissão
    $std->dhCont    = null; // Data/hora da entrada em contingência (se aplicável)
    $std->xJust     = null; // Justificativa para entrada em contingência (se aplicável)
    $ide = $make->tagIde($std); // Chamada para o método que cria a tag <ide> no XML

    //emit OBRIGATÓRIA
    $stdEmit = new \stdClass(); // Criação de um objeto padrão para armazenar os dados da seção "emit" (emitente)
    $stdEmit->xNome = $result_request['emit']['xNome']; // Razão social ou nome do emitente
    $stdEmit->xFant = $result_request['emit']['xFant']; // Nome fantasia do emitente
    $stdEmit->IE    = $result_request['emit']['IE']; // Inscrição estadual do emitente
    $stdEmit->IEST  = $result_request['emit']['IEST']; // Inscrição estadual do substituto tributário (se aplicável)
    $stdEmit->CNAE  = $result_request['emit']['CNAE']; // Código CNAE (Classificação Nacional de Atividades Econômicas) do emitente
    $stdEmit->CRT   = $result_request['emit']['CRT']; // Código do regime tributário (1 - Simples Nacional, 2 - Simples Nacional Excesso, 3 - Regime Normal)
    $stdEmit->CNPJ  = $result_request['emit']['CNPJ']; // CNPJ do emitente
    //$std->IM      = '95095870'; // IM (Inscrição Municipal), usado em caso de prestadores de serviços, não incluído aqui
    //$std->CPF     = '12345678901'; // CPF do emitente, não utilizado em casos onde o emitente é uma pessoa jurídica
    $emit = $make->tagEmit($stdEmit); // Chamada para o método que cria a tag <emit> no XML


    //enderEmit OBRIGATÓRIA
    $stdEnderEmit = new \stdClass();
    $stdEnderEmit->xLgr     = $result_request['enderEmit']['xLgr'];
    $stdEnderEmit->nro      = $result_request['enderEmit']['nro'];
    $stdEnderEmit->xCpl     = $result_request['enderEmit']['xCpl'];
    $stdEnderEmit->xBairro  = $result_request['enderEmit']['xBairro'];
    $stdEnderEmit->cMun     = $result_request['enderEmit']['cMun'];
    $stdEnderEmit->xMun     = $result_request['enderEmit']['xMun'];
    $stdEnderEmit->UF       = $result_request['enderEmit']['UF'];
    $stdEnderEmit->CEP      = $result_request['enderEmit']['CEP'];
    $stdEnderEmit->cPais    = $result_request['enderEmit']['cPais'];
    $stdEnderEmit->xPais    = $result_request['enderEmit']['xPais'];
    $stdEnderEmit->fone     = $result_request['enderEmit']['fone'];
    $enderEmit = $make->tagEnderEmit($stdEnderEmit);

    //dest OPCIONAL
    $stdDest = new \stdClass();
    $stdDest->xNome         = $result_request['dest']['xNome'];
    //$std->CNPJ            = '31061051000157';
    $stdDest->CPF           = $result_request['dest']['CPF'];
    //$std->idEstrangeiro   = 'AB1234';
    $stdDest->indIEDest     = $result_request['dest']['indIEDest'];
    //$std->IE              = 'ISENTO';
    //$std->ISUF            = '12345679';
    //$std->IM              = 'XYZ6543212';
    $stdDest->email         = $result_request['dest']['email'];
    $dest = $make->tagDest($stdDest);

    //enderDest OPCIONAL
    $stdEnderDest = new \stdClass();
    $stdEnderDest->xLgr     = $result_request['enderDest']['xLgr'];
    $stdEnderDest->nro      = $result_request['enderDest']['nro'];
    $stdEnderDest->xCpl     = $result_request['enderDest']['xCpl'];
    $stdEnderDest->xBairro  = $result_request['enderDest']['xBairro'];
    $stdEnderDest->cMun     = $result_request['enderDest']['cMun'];
    $stdEnderDest->xMun     = $result_request['enderDest']['xMun'];
    $stdEnderDest->UF       = $result_request['enderDest']['UF'];
    $stdEnderDest->CEP      = $result_request['enderDest']['CEP'];
    $stdEnderDest->cPais    = $result_request['enderDest']['cPais'];
    $stdEnderDest->xPais    = $result_request['enderDest']['xPais'];
    $stdEnderDest->fone     = $result_request['enderDest']['fone'];
    $enderDest = $make->tagEnderDest($stdEnderDest);

    //enviando lista de produtos 
    foreach ($result_request['produtos'] as $produto) {
        //prod OBRIGATÓRIA
        $stdProd = new \stdClass();
        $stdProd->item      = $produto['item'];
        $stdProd->cProd     = $produto['cProd'];
        $stdProd->cEAN      = $produto['cEAN'];
        $stdProd->xProd     = $produto['xProd'];
        $stdProd->NCM       = $produto['NCM'];
        //$std->cBenef      = 'ab222222';
        $stdProd->CFOP      = $produto['CFOP'];
        $stdProd->uCom      = $produto['uCom'];
        $stdProd->qCom      = $produto['qCom'];
        $stdProd->vUnCom    = $produto['vUnCom'];
        $stdProd->vProd     = $produto['vProd'];
        $stdProd->cEANTrib  = $produto['cEANTrib'];
        $stdProd->uTrib     = $produto['uTrib'];
        $stdProd->qTrib     = $produto['qTrib'];
        $stdProd->vUnTrib   = $produto['vUnTrib'];
        //$std->vFrete      = 0.00;
        //$std->vSeg        = 0;
        //$std->vDesc       = 0;
        //$std->vOutro      = 0;
        $stdProd->indTot    = $produto['indTot'];
        //$std->xPed        = '12345';
        //$std->nItemPed    = 1;
        //$std->nFCI        = '12345678-1234-1234-1234-123456789012';
        $prod = $make->tagProd($stdProd);
        
        //Imposto 
        $stdImposto = new \stdClass();
        $stdImposto->item       = $produto['item'];
        $stdImposto->vTotTrib   = $produto['imposto']['vTotTrib'];
        $imposto = $make->tagImposto($stdImposto);
        
        //PIS
        $stdPIS = new \stdClass();
        $stdPIS->item       = $produto['item'];
        $stdPIS->CST        = $produto['PIS']['CST'];
        //$std->vBC         = 1200;
        //$std->pPIS        = 0;
        $stdPIS->vPIS       = $produto['PIS']['vPIS'];
        $stdPIS->qBCProd    = $produto['PIS']['qBCProd'];
        $stdPIS->vAliqProd  = $produto['PIS']['vAliqProd'];
        $PIS = $make->tagPIS($stdPIS);
    
        //COFINS
        $stdCOFINS = new \stdClass();
        $stdCOFINS->item        = $produto['item'];
        $stdCOFINS->CST         = $produto['COFINS']['CST'];
        $stdCOFINS->vCOFINS     = $produto['COFINS']['vCOFINS'];
        $stdCOFINS->qBCProd     = $produto['COFINS']['qBCProd'];
        $stdCOFINS->vAliqProd   = $produto['COFINS']['vAliqProd'];
        $COFINS = $make->tagCOFINS($stdCOFINS);
    
        $stdICMSSN = new \stdClass();
        $stdICMSSN->item            = $produto['item']; // item da NFe
        $stdICMSSN->orig            = $produto['ICMSSN']['orig'];
        $stdICMSSN->CSOSN           = $produto['ICMSSN']['CSOSN'];
        $stdICMSSN->pCredSN         = $produto['ICMSSN']['pCredSN'];
        $stdICMSSN->vCredICMSSN     = $produto['ICMSSN']['vCredICMSSN'];
        $stdICMSSN->modBCST         = $produto['ICMSSN']['modBCST'];
        $stdICMSSN->pMVAST          = $produto['ICMSSN']['pMVAST'];
        $stdICMSSN->pRedBCST        = $produto['ICMSSN']['pRedBCST'];
        $stdICMSSN->vBCST           = $produto['ICMSSN']['vBCST'];
        $stdICMSSN->pICMSST         = $produto['ICMSSN']['pICMSST'];
        $stdICMSSN->vICMSST         = $produto['ICMSSN']['vICMSST'];
        $stdICMSSN->vBCFCPST        = $produto['ICMSSN']['vBCFCPST']; // incluso no layout 4.00
        $stdICMSSN->pFCPST          = $produto['ICMSSN']['pFCPST'];     // incluso no layout 4.00
        $stdICMSSN->vFCPST          = $produto['ICMSSN']['vFCPST'];     // incluso no layout 4.00
        $stdICMSSN->vBCSTRet        = $produto['ICMSSN']['vBCSTRet'];
        $stdICMSSN->pST             = $produto['ICMSSN']['pST'];
        $stdICMSSN->vICMSSTRet      = $produto['ICMSSN']['vICMSSTRet'];
        $stdICMSSN->vBCFCPSTRet     = $produto['ICMSSN']['vBCFCPSTRet']; // incluso no layout 4.00
        $stdICMSSN->pFCPSTRet       = $produto['ICMSSN']['pFCPSTRet'];     // incluso no layout 4.00
        $stdICMSSN->vFCPSTRet       = $produto['ICMSSN']['vFCPSTRet'];     // incluso no layout 4.00
        $stdICMSSN->modBC           = $produto['ICMSSN']['modBC'];
        $stdICMSSN->vBC             = $produto['ICMSSN']['vBC'];
        $stdICMSSN->pRedBC          = $produto['ICMSSN']['pRedBC'];
        $stdICMSSN->pICMS           = $produto['ICMSSN']['pICMS'];
        $stdICMSSN->vICMS           = $produto['ICMSSN']['vICMS'];
        $stdICMSSN->pRedBCEfet      = $produto['ICMSSN']['pRedBCEfet'];
        $stdICMSSN->vBCEfet         = $produto['ICMSSN']['vBCEfet'];
        $stdICMSSN->pICMSEfet       = $produto['ICMSSN']['pICMSEfet'];
        $stdICMSSN->vICMSEfet       = $produto['ICMSSN']['vICMSEfet'];
        $stdICMSSN->vICMSSubstituto = $produto['ICMSSN']['vICMSSubstituto'];
        $ICMSSN = $make->tagICMSSN($stdICMSSN);
    }
    

    //icmstot OBRIGATÓRIA
    $std = new \stdClass();
    //$std->vBC = 100;
    //$std->vICMS = 0;
    //$std->vICMSDeson = 0;
    //$std->vFCPUFDest = 0;
    //$std->vICMSUFDest = 0;
    //$std->vICMSUFRemet = 0;
    //$std->vFCP = 0;
    //$std->vBCST = 0;
    //$std->vST = 0;
    //$std->vFCPST = 0;
    //$std->vFCPSTRet = 0.23;
    //$std->vProd = 2000;
    //$std->vFrete = 100;
    //$std->vSeg = null;
    //$std->vDesc = null;
    //$std->vII = 12;
    //$std->vIPI = 23;
    //$std->vIPIDevol = 9;
    //$std->vPIS = 6;
    //$std->vCOFINS = 25;
    //$std->vOutro = null;
    //$std->vNF = 2345.83;
    //$std->vTotTrib = 798.12;
    $icmstot = $make->tagicmstot($std);

    //transp OBRIGATÓRIA
    $stdTransp = new \stdClass();
    $stdTransp->modFrete = $result_request['transp']['modFrete'];
    $transp = $make->tagTransp($stdTransp);

echo $result_request['detPag']['vTroco'];
    //pag OBRIGATÓRIA
    $stdPag = new \stdClass();
    $stdPag->vTroco     = $result_request['detPag']['vTroco'];
    $pag = $make->tagPag($stdPag);

    //detPag OBRIGATÓRIA
    $stdDetPag = new \stdClass();
    $stdDetPag->indPag  = $result_request['detPag']['indPag'];
    $stdDetPag->tPag    = $result_request['detPag']['tPag'];
    $stdDetPag->vPag    = $result_request['detPag']['vPag'];
    $detPag = $make->tagDetPag($stdDetPag);

    //infadic
    $std = new \stdClass();
    $std->infAdFisco    = '';
    $std->infCpl        = '';
    $info = $make->taginfadic($std);

    $std = new stdClass();
    $std->CNPJ = '99999999999999'; //CNPJ da pessoa jurídica responsável pelo sistema utilizado na emissão do documento fiscal eletrônico
    $std->xContato = 'Fulano de Tal'; //Nome da pessoa a ser contatada
    $std->email = 'fulano@soft.com.br'; //E-mail da pessoa jurídica a ser contatada
    $std->fone = '1155551122'; //Telefone da pessoa jurídica/física a ser contatada
    //$std->CSRT = 'G8063VRTNDMO886SFNK5LDUDEI24XJ22YIPO'; //Código de Segurança do Responsável Técnico
    //$std->idCSRT = '01'; //Identificador do CSRT
    $make->taginfRespTec($std);

    $make->monta();
    $xml = $make->getXML();
    
    
    $xmlAssinado = $tools->signNFe($xml);
    
    $idLote = str_pad(1, 15, '0', STR_PAD_LEFT); // ID do lote (único, com 15 dígitos)
    $indSinc = 1; // Envio síncrono (1 = síncrono, 0 = assíncrono)
    $aXml = [$xmlAssinado]; // Coloque o XML assinado no lote
    $compactar = false; // Não compactar o XML
    $nomeArquivo = $make->getChave() . '.xml';

    // Caminho completo do arquivo
    $caminhoArquivo = 'xml_assinados/nfe/'.$nomeArquivo;

    // Salva o XML assinado no servidor
    file_put_contents($caminhoArquivo, $xmlAssinado);
    
// Transmissão para SEFAZ
try {
    // Enviar o XML para SEFAZ. O XML precisa ser passado dentro de um array
    $response = $tools->sefazEnviaLote($aXml, $idLote, $indSinc, $compactar);
    
    // Carregar o XML recebido da SEFAZ
    $dom = new DOMDocument();
    $dom->preserveWhiteSpace = false;
    $dom->formatOutput = true;
    $dom->loadXML($response);
    // Remover o namespace do XML para facilitar o acesso aos dados
    $xml = simplexml_load_string($response, null, LIBXML_NOCDATA);
    $xml->registerXPathNamespace('ns', 'http://www.portalfiscal.inf.br/nfe');
    // Extrair os dados usando XPath
    $status = isset($xml->xpath('//ns:cStat')[0]) ? (string)$xml->xpath('//ns:cStat')[0] : ''; // Código do status
    $motivo = isset($xml->xpath('//ns:xMotivo')[1]) ? (string)$xml->xpath('//ns:xMotivo')[1] : ''; // Motivo
    $chaveAcesso = isset($xml->xpath('//ns:chNFe')[0]) ? (string)$xml->xpath('//ns:chNFe')[0] : ''; // Chave de Acesso
    
    // Exibir os dados extraídos
    $dadosRetorno['status'] = $status;
    $dadosRetorno['motivo'] = $motivo;
    $dadosRetorno['chave'] = $chaveAcesso;
    $dadosRetorno['urlPdf'] = 'https://'.$baseUrl.'/api/v1/consultarNfe/'.$chaveAcesso;
    header('Content-Type: application/json');
    echo json_encode($dadosRetorno);
    
} catch (\Exception $e) {
    echo "Erro ao tentar enviar a NFe para SEFAZ: " . $e->getMessage();
}
    
} catch (\Exception $e) {
    echo $e->getMessage();
}