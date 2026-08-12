<?php

require '../config.php';
require '../funcoes.php';


$tipo = $_POST['tipo'] ?? '';

$placa = strtoupper(
    trim($_POST['placa'] ?? '')
);

$modelo = trim(
    $_POST['modelo'] ?? ''
);


// =========================================================
// VALIDAÇÃO
// =========================================================

if (!$tipo || !$placa || !$modelo) {

    redirecionar(
        'Preencha todos os campos.',
        'danger'
    );
}


if (!in_array(
    $tipo,
    ['carro', 'moto'],
    true
)) {

    redirecionar(
        'Tipo de veículo inválido.',
        'danger'
    );
}


// =========================================================
// CADASTRO
// =========================================================

try {

    cadastrarVeiculo(
        $pdo,
        $tipo,
        $placa,
        $modelo
    );

    redirecionar(
        'Veículo cadastrado com sucesso!',
        'success',
        '../index.php'
    );

} catch (PDOException $e) {

    if (
        isset($e->errorInfo[1]) &&
        $e->errorInfo[1] == 1062
    ) {

        redirecionar(
            'A placa informada já está cadastrada.',
            'danger'
        );
    }


    redirecionar(
        'Erro ao cadastrar o veículo.',
        'danger'
    );
}