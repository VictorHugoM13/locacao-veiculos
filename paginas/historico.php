<?php

require '../config.php';
require '../funcoes.php';


$alocacoes = listarHistorico($pdo);


require '../includes/header.php';

?>


<div class="d-flex justify-content-between align-items-center mb-4">

    <h2>

        <i class="bi bi-clock-history"></i>

        Histórico de Alocações

    </h2>


    <a
        href="../index.php"
        class="btn btn-secondary"
    >

        <i class="bi bi-arrow-left"></i>

        Voltar

    </a>

</div>


<div class="table-responsive">

    <table
        class="table table-striped table-hover bg-white shadow-sm align-middle"
    >

        <thead class="table-dark">

            <tr>

                <th>#</th>
                <th>Veículo</th>
                <th>Placa</th>
                <th>Responsável</th>
                <th>Saída</th>
                <th>Devolução</th>
                <th>Status</th>
                <th>Observação</th>

            </tr>

        </thead>


        <tbody>

        <?php foreach ($alocacoes as $a): ?>

            <tr>

                <td>
                    <?= $a['id'] ?>
                </td>


                <td>

                    <?= htmlspecialchars(
                        $a['modelo']
                    ) ?>

                    (<?= ucfirst(
                        htmlspecialchars(
                            $a['tipo']
                        )
                    ) ?>)

                </td>


                <td>

                    <?= htmlspecialchars(
                        $a['placa']
                    ) ?>

                </td>


                <td>

                    <?= htmlspecialchars(
                        $a['responsavel']
                    ) ?>

                </td>


                <td>

                    <?= date(
                        'd/m/Y H:i',
                        strtotime(
                            $a['data_saida']
                        )
                    ) ?>

                </td>


                <td>

                    <?php if (
                        $a['data_devolucao']
                    ): ?>

                        <?= date(
                            'd/m/Y H:i',
                            strtotime(
                                $a['data_devolucao']
                            )
                        ) ?>

                    <?php else: ?>

                        -

                    <?php endif; ?>

                </td>


                <td>

                    <?php if (
                        $a['data_devolucao']
                    ): ?>

                        <span class="badge bg-success">
                            Concluída
                        </span>

                    <?php else: ?>

                        <span class="badge bg-warning text-dark">
                            Em andamento
                        </span>

                    <?php endif; ?>

                </td>


                <td>

                    <?= $a['observacao']
                        ? htmlspecialchars(
                            $a['observacao']
                        )
                        : '-'
                    ?>

                </td>

            </tr>

        <?php endforeach; ?>


        <?php if (
            empty($alocacoes)
        ): ?>

            <tr>

                <td
                    colspan="8"
                    class="text-center text-muted py-4"
                >

                    Nenhuma alocação registrada.

                </td>

            </tr>

        <?php endif; ?>

        </tbody>

    </table>

</div>


<?php require '../includes/footer.php'; ?>