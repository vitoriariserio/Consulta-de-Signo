<?php
// O CSS fica em assets/css/ e as páginas em assets/layouts/.
// A verificação mantém o site funcionando também se os arquivos forem
// publicados soltos no mesmo diretório.
$cssHref = file_exists(__DIR__ . '/../css/style.css') ? '../css/style.css' : 'style.css';
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#050507">
    <meta name="description" content="Descubra o seu signo a partir da data de nascimento. Consulta de signo com descrição, elemento, regente e mais.">
    <title>Consulta de Signo</title>

    <link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 64 64'%3E%3Crect width='64' height='64' rx='14' fill='%23050507'/%3E%3Cpath d='M32 8L38 26L56 32L38 38L32 56L26 38L8 32L26 26Z' fill='%23d4af37'/%3E%3C/svg%3E">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@500;600;700&family=Jost:wght@300;400;500;600&display=swap" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="<?= $cssHref ?>">
</head>
