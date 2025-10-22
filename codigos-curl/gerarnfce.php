<?php
$curl = curl_init();
$access_token   = '321';
$dados['ide']['cUF'] = 35; // Código da UF do emitente da NFe (São Paulo - 35)
$dados['ide']['natOp'] = "VENDA CONSUMIDOR"; // Descrição da natureza da operação
$dados['ide']['mod'] = 65; // Modelo do documento fiscal (NFe - 55)
$dados['ide']['serie'] = 2; // Série da NFe
$dados['ide']['nNF'] = 112; // Número da NFe
$dados['ide']['idDest'] = 1; // Identificador do destino da operação (1 - Interna, 2 - Interestadual, 3 - Exterior)
$dados['ide']['cMunFG'] = 3550308; // Código IBGE do município do emitente
$dados['ide']['indFinal'] = 1; // Indicador de consumidor final (1 - Consumidor Final, 0 - Não)
$dados['ide']['indPres'] = 1; // Indicador de presença do comprador (1 - Operação presencial)
$dados['ide']['verProc'] = "4.13"; // Versão do processo de emissão

$dados['emit']['xNome'] = "Plataforma FLY Ltda"; // Razão social do emitente
$dados['emit']['xFant'] = "Plataforma FLY"; // Nome fantasia do emitente
$dados['emit']['IE'] = "9999999999999"; // Inscrição estadual do emitente
$dados['emit']['IEST'] = null; // Inscrição estadual do substituto tributário (se aplicável)
$dados['emit']['CNAE'] = "1234567"; // CNAE do emitente
$dados['emit']['CRT'] = 1; // Código do regime tributário (1 - Simples Nacional)
$dados['emit']['CNPJ'] = "9999999999999"; // CNPJ do emitente

$dados['enderEmit']['xLgr'] = "Avenida Bandeiras"; // Logradouro do emitente
$dados['enderEmit']['nro'] = "123"; // Número do endereço do emitente
$dados['enderEmit']['xCpl'] = "Loja no shopping 10"; // Complemento do endereço
$dados['enderEmit']['xBairro'] = "CENTRO"; // Bairro do emitente
$dados['enderEmit']['cMun'] = 3550308; // Código IBGE do município do emitente
$dados['enderEmit']['xMun'] = "São Paulo"; // Nome do município do emitente
$dados['enderEmit']['UF'] = "SP"; // Unidade Federativa do emitente
$dados['enderEmit']['CEP'] = "69999999"; // CEP do emitente
$dados['enderEmit']['cPais'] = 1058; // Código do país do emitente (Brasil - 1058)
$dados['enderEmit']['xPais'] = "Brasil"; // Nome do país do emitente
$dados['enderEmit']['fone'] = "55555555"; // Telefone do emitente

$dados['dest']['xNome'] = "Plataforma Fly"; // Nome do destinatário
$dados['dest']['CPF'] = "99999999999"; // CPF do destinatário (caso não tenha CNPJ)
$dados['dest']['indIEDest'] = 9; // Indicador de IE do destinatário (9 - Não contribuinte)
$dados['dest']['email'] = "teste@seila.com.br"; // E-mail do destinatário

$dados['enderDest']['xLgr'] = "Avenida centro"; // Logradouro do destinatário
$dados['enderDest']['nro'] = "123"; // Número do endereço do destinatário
$dados['enderDest']['xCpl'] = null; // Complemento do endereço
$dados['enderDest']['xBairro'] = "CENTRO"; // Bairro do destinatário
$dados['enderDest']['cMun'] = 3529005; // Código IBGE do município do destinatário
$dados['enderDest']['xMun'] = "Marília"; // Nome do município do destinatário
$dados['enderDest']['UF'] = "SP"; // Unidade Federativa do destinatário
$dados['enderDest']['CEP'] = "17500000"; // CEP do destinatário
$dados['enderDest']['cPais'] = 1058; // Código do país do destinatário
$dados['enderDest']['xPais'] = "Brasil"; // Nome do país do destinatário
$dados['enderDest']['fone'] = "1111111111"; // Telefone do destinatário

$dados['produtos'][0]['item'] = 1; // Número do item
$dados['produtos'][0]['cProd'] = "001"; // Código do produto
$dados['produtos'][0]['cEAN'] = "SEM GTIN"; // Código de barras do produto
$dados['produtos'][0]['xProd'] = "Produto A"; // Descrição do produto
$dados['produtos'][0]['NCM'] = "10019900"; // Código NCM do produto
$dados['produtos'][0]['CFOP'] = "5102"; // CFOP da operação
$dados['produtos'][0]['uCom'] = "UN"; // Unidade comercial
$dados['produtos'][0]['qCom'] = "1.00"; // Quantidade comercial
$dados['produtos'][0]['vUnCom'] = "50.00"; // Valor unitário comercial
$dados['produtos'][0]['vProd'] = "50.00"; // Valor total do produto
$dados['produtos'][0]['cEANTrib'] = "SEM GTIN"; // Código de barras tributável
$dados['produtos'][0]['uTrib'] = "UN"; // Unidade tributável
$dados['produtos'][0]['qTrib'] = "1.00"; // Quantidade tributável
$dados['produtos'][0]['vUnTrib'] = "50.00"; // Valor unitário tributável
$dados['produtos'][0]['indTot'] = "1"; // Indica se compõe o total da NF (1 - Sim, 0 - Não)
$dados['produtos'][0]['imposto']['vTotTrib'] = "0.00"; // Valor total dos tributos

$dados['produtos'][0]['PIS']['CST'] = "99"; // Código da situação tributária do PIS
$dados['produtos'][0]['PIS']['vPIS'] = "0.00"; // Valor do PIS
$dados['produtos'][0]['PIS']['qBCProd'] = "0.00"; // Quantidade base de cálculo do PIS
$dados['produtos'][0]['PIS']['vAliqProd'] = "0.00"; // Alíquota do PIS por unidade

$dados['produtos'][0]['COFINS']['CST'] = "99"; // Código da situação tributária do COFINS
$dados['produtos'][0]['COFINS']['vCOFINS'] = "0.00"; // Valor do COFINS
$dados['produtos'][0]['COFINS']['qBCProd'] = "0.00"; // Quantidade base de cálculo do COFINS
$dados['produtos'][0]['COFINS']['vAliqProd'] = "0.00"; // Alíquota do COFINS por unidade

$dados['produtos'][0]['ICMSSN']['orig'] = "0"; // Origem da mercadoria
$dados['produtos'][0]['ICMSSN']['CSOSN'] = "102"; // Código de situação tributária do ICMS
$dados['produtos'][0]['ICMSSN']['pCredSN'] = null; // Alíquota aplicável de crédito
$dados['produtos'][0]['ICMSSN']['vCredICMSSN'] = null; // Valor do crédito do ICMS

$dados['total']['ICMSTot']['vBC'] = "0.00"; // Base de cálculo do ICMS
$dados['total']['ICMSTot']['vICMS'] = "0.00"; // Valor do ICMS
$dados['total']['ICMSTot']['vICMSDeson'] = "0.00"; // Valor do ICMS desonerado
$dados['total']['ICMSTot']['vFCPUFDest'] = "0.00"; // Valor do FCP na UF de destino
$dados['total']['ICMSTot']['vBCFCPUFDest'] = "0.00"; // Base de cálculo do FCP na UF destino
$dados['total']['ICMSTot']['vFCP'] = "0.00"; // Valor do FCP
$dados['total']['ICMSTot']['vProd'] = "500.00"; // Valor total dos produtos
$dados['total']['ICMSTot']['vFrete'] = "0.00"; // Valor total do frete
$dados['total']['ICMSTot']['vSeg'] = "0.00"; // Valor total do seguro
$dados['total']['ICMSTot']['vDesc'] = "0.00"; // Valor total do desconto
$dados['total']['ICMSTot']['vII'] = "0.00"; // Valor total do imposto de importação
$dados['total']['ICMSTot']['vIPI'] = "0.00"; // Valor total do IPI
$dados['total']['ICMSTot']['vPIS'] = "0.00"; // Valor total do PIS
$dados['total']['ICMSTot']['vCOFINS'] = "0.00"; // Valor total do COFINS
$dados['total']['ICMSTot']['vOutro'] = "0.00"; // Outras despesas acessórias
$dados['total']['ICMSTot']['vNF'] = "50.00"; // Valor total da NFe
$dados['total']['ICMSTot']['vTotTrib'] = "0.00"; // Valor total dos tributos

$dados['transp']['modFrete'] = 9; // Modalidade do frete (9 - Sem frete)


$dados['detPag']['indPag'] = 1; // Indicador de pagamento (1 - A prazo)
$dados['detPag']['tPag']   = '01'; // Meio de pagamento (01 - Dinheiro)
$dados['detPag']['vPag']   = 50.00; // Valor do pagamento
$dados['detPag']['vTroco'] = ''; // Valor do troco

$dados['infAdic']['infAdFisco'] = 'teste '; // Informações adicionais para o Fisco
$dados['infAdic']['infCpl']     = 'ID do pedido: 123'; // Informações complementares

$dados['respTec']['CNPJ']    = '99999999999999'; // CNPJ do responsável técnico
$dados['respTec']['xContato'] = 'Fulano de Tal'; // Nome do contato do responsável técnico
$dados['respTec']['email']    = 'fulano@soft.com.br'; // E-mail do responsável técnico
$dados['respTec']['fone']     = '1155551122'; // Telefone do responsável técnico

curl_setopt_array($curl, array(
  CURLOPT_URL => 'https://seusite.com/api/v1/gerarNfce',
  CURLOPT_RETURNTRANSFER => true,
  CURLOPT_ENCODING => '',
  CURLOPT_MAXREDIRS => 10,
  CURLOPT_TIMEOUT => 0,
  CURLOPT_FOLLOWLOCATION => true,
  CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
  CURLOPT_CUSTOMREQUEST => 'POST',
  CURLOPT_POSTFIELDS => json_encode($dados),
  CURLOPT_HTTPHEADER => array(
    'Content-Type: application/json',
    'Authorization: Bearer '.$access_token
  ),
));

$response = curl_exec($curl);
$resultado = json_decode($response);
var_dump($response); //descomente para ver o retorno da api
curl_close($curl);
?>