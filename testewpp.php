<?php

function chamarAPIComboFacil() {

    $url = "https://gestorv3.com.br/api_combofacil.php";
    $token = "pYfguMPb3Bw5gKQqGU0ZPqPrk5xkAoaoRDW60Mwbzez1lVWcmsoAIyIZbrAvshHs";

    $data = [
        "tipo_painel" => "koffice",
        "comando" => "testeiptv"
    ];

    $ch = curl_init($url);

    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST => true,
        CURLOPT_HTTPHEADER => [
            "Authorization: Bearer $token",
            "Content-Type: application/json"
        ],
        CURLOPT_POSTFIELDS => json_encode($data)
    ]);

    $response = curl_exec($ch);
    curl_close($ch);

    return json_decode($response, true);
}

function enviarWhaticket($mensagem){

    $url = "https://api.whaticket.com/api/v1/messages";
    $token = "SEU_TOKEN_WHATICKET";

    $data = [
        "whatsappId" => "2af91fd5-b777-45d8-ad30-e6e41b908e96",
        "messages" => [
            [
                "number" => "5519988812214",
                "body" => $mensagem
            ]
        ]
    ];

    $ch = curl_init($url);

    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST => true,
        CURLOPT_HTTPHEADER => [
            "Authorization: Bearer $token",
            "Content-Type: application/json"
        ],
        CURLOPT_POSTFIELDS => json_encode($data)
    ]);

    $response = curl_exec($ch);
    curl_close($ch);

    return json_decode($response, true);
}

if(isset($_POST['acao'])){

    $api = chamarAPIComboFacil();

    $mensagem = "📺 TESTE IPTV\n\n";
    $mensagem .= "ID: ".$api['id_teste']."\n";
    $mensagem .= "Usuário: ".$api['user_teste']."\n";
    $mensagem .= "Senha: ".$api['senha_teste'];

    $envio = enviarWhaticket($mensagem);

    if(isset($envio['error'])){
        echo json_encode([
            "status"=>"sem_credito",
            "mensagem"=>$mensagem
        ]);
    }else{
        echo json_encode([
            "status"=>"enviado",
            "mensagem"=>$mensagem
        ]);
    }

    exit;
}

?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Chat IPTV</title>

<style>

body{
font-family:Arial;
background:#f4f4f4;
display:flex;
justify-content:center;
padding:40px;
}

.chat{
width:400px;
background:white;
padding:20px;
border-radius:10px;
box-shadow:0 0 10px rgba(0,0,0,0.1);
}

.msg{
background:#e9e9e9;
padding:10px;
margin:10px 0;
border-radius:8px;
}

button{
padding:10px;
width:100%;
cursor:pointer;
}

</style>

</head>

<body>

<div class="chat">

<h3>Chat IPTV</h3>

<div id="mensagens"></div>

<button onclick="enviar()">Gerar Teste IPTV</button>

</div>

<script>

function enviar(){

fetch("",{
method:"POST",
body:new URLSearchParams({
acao:"1"
})
})

.then(r=>r.json())
.then(d=>{

let div = document.getElementById("mensagens")

if(d.status=="sem_credito"){
div.innerHTML += "<div class='msg'>⚠ Sem créditos no WhatsApp<br><pre>"+d.mensagem+"</pre></div>"
}else{
div.innerHTML += "<div class='msg'>✅ Enviado no WhatsApp<br><pre>"+d.mensagem+"</pre></div>"
}

})

}

</script>

</body>
</html>
