<?php

require '../config.php';
require '../funcoes.php';


$id = (int) (
    $_GET['id'] ?? 0
);


$veiculo = buscarVeiculo(
    $pdo,
    $id
);


if (
    !$veiculo ||
    $veiculo['status'] !== 'disponivel'
) {

    redirecionar(
        'Veículo não encontrado ou já está alocado.',
        'danger'
    );
}


$erro = null;


// =========================================================
// PROCESSA ALOCAÇÃO
// =========================================================

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $responsavel = trim(
        $_POST['responsavel'] ?? ''
    );

    $observacao = trim(
        $_POST['observacao'] ?? ''
    );


    if (!$responsavel) {

        $erro = 'Informe o responsável pela alocação.';

    } else {

        try {

            $pdo->beginTransaction();


            criarAlocacao(
                $pdo,
                $id,
                $responsavel,
                $observacao
            );


            alterarStatusVeiculo(
                $pdo,
                $id,
                'alocado'
            );


            $pdo->commit();


            redirecionar(
                'Veículo alocado com sucesso!',
                'success',
                '../index.php'
            );

        } catch (Throwable $e) {

            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }


            $erro = 'Erro ao realizar a alocação.';
        }
    }
}


require '../includes/header.php';

?>


<h2 class="mb-4">

    <i class="bi bi-key"></i>

    Alocar Veículo

</h2>


<?php if ($erro): ?>

    <div class="alert alert-danger">

        <?= htmlspecialchars($erro) ?>

    </div>

<?php endif; ?>


<div class="card card-body shadow-sm col-md-7">


    <p>

        <strong>Veículo:</strong>

        <?= htmlspecialchars(
            $veiculo['modelo']
        ) ?>

    </p>


    <p>

        <strong>Placa:</strong>

        <?= htmlspecialchars(
            $veiculo['placa']
        ) ?>

    </p>


    <p>

        <strong>Tipo:</strong>

        <?= ucfirst(
            htmlspecialchars(
                $veiculo['tipo']
            )
        ) ?>

    </p>


    <hr>


    <form
        method="POST"
        action="alocar.php?id=<?= $id ?>"
    >

        <div class="mb-3">

            <label class="form-label">
                Responsável pela alocação
            </label>

            <input
                type="text"
                name="responsavel"
                class="form-control"
                maxlength="100"
                required
                autofocus
            >

        </div>


        <div class="mb-3">

            <label class="form-label">
                Observação
            </label>

            <textarea
                name="observacao"
                class="form-control"
                rows="3"
                maxlength="1000"
            ></textarea>

        </div>


        <button
            type="submit"
            class="btn btn-primary"
        >

            <i class="bi bi-check-circle"></i>

            Confirmar Alocação

        </button>


        <a
            href="../index.php"
            class="btn btn-secondary"
        >
            Cancelar
        </a>

    </form>

</div>


<?php require '../includes/footer.php'; ?>