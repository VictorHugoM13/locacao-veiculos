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


if ($veiculo['status'] !== 'alocado') {

    redirecionar(
        'Este veículo não está alocado.',
        'danger'
    );
}


// =========================================================
// DEVOLUÇÃO
// =========================================================

try {

    $pdo->beginTransaction();


    devolverVeiculo(
        $pdo,
        $id
    );


    alterarStatusVeiculo(
        $pdo,
        $id,
        'disponivel'
    );


    $pdo->commit();


    redirecionar(
        'Veículo devolvido com sucesso!',
        'success',
        '../index.php'
    );

} catch (Throwable $e) {

    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }


    redirecionar(
        'Erro ao registrar a devolução.',
        'danger'
    );
}