<?php

require '../config.php';
require '../funcoes.php';


$id = (int) (
    $_POST['id'] ?? 0
);


// =========================================================
// VERIFICA VEÍCULO
// =========================================================

$veiculo = buscarVeiculo(
    $pdo,
    $id
);


if (!$veiculo) {

    redirecionar(
        'Veículo não encontrado.',
        'danger'
    );
}


// =========================================================
// NÃO PERMITE EXCLUIR VEÍCULO ALOCADO
// =========================================================

if ($veiculo['status'] === 'alocado') {

    redirecionar(
        'Não é possível excluir um veículo que está alocado.',
        'danger'
    );
}


// =========================================================
// EXCLUSÃO
// =========================================================

try {

    excluirVeiculo(
        $pdo,
        $id
    );


    redirecionar(
        'Veículo excluído com sucesso!',
        'success',
        '../index.php'
    );

} catch (PDOException $e) {

    redirecionar(
        'Erro ao excluir o veículo.',
        'danger'
    );
}