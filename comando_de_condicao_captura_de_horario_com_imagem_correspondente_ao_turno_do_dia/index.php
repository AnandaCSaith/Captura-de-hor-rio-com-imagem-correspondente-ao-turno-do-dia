<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Comandos de Condição - Ananda Ciríaco Saith</title>
</head>
<body>
    <?php 
    $imagem_bom_dia = '<img src="dia.jpg"/>';
    $imagem_boa_tarde = '<img src="tarde.jpg"/>';
    $imagem_boa_noite = '<img src="noite.jpeg"/>';
    
    $datetime = new DateTime("now", new DateTimeZone("America/Sao_Paulo"));

    $hora = $datetime->format('H');

    switch($datetime):
        case $hora>=0 && $hora<=12;
        echo $imagem_bom_dia , '<br>' , '<h1>Bom dia!<h1>';

        case $hora>12 && $hora<18;
        echo $imagem_boa_tarde , '<br>' , '<h1>Boa tarde!<h1>';

        case $hora>=18 && $hora<=24;
        echo $imagem_boa_noite , '<br>' , '<h1>Boa noite!<h1>';
    endswitch;
    ?>
</body>
</html>