<?php
// Conecta com o banco de dados puxando o seu arquivo conexao.php
include_once(__DIR__ . "/../../config/conexao.php");

// ID do usuário de teste
$idusuario = 1;

// 1. BUSCAR E SOMAR TODAS AS RECEITAS DO USUÁRIO
$sqlReceitas = "SELECT SUM(valor) AS total FROM receita WHERE idusuario = $idusuario";
$resultReceitas = mysqli_query($conexao, $sqlReceitas);
$dadosReceitas = mysqli_fetch_assoc($resultReceitas);
$receitas = $dadosReceitas['total'] ?? 0;

// 2. BUSCAR E SOMAR TODAS AS DESPESAS DO USUÁRIO
$sqlDespesas = "SELECT SUM(valor) AS total FROM despesa WHERE idusuario = $idusuario";
$resultDespesas = mysqli_query($conexao, $sqlDespesas);
$dadosDespesas = mysqli_fetch_assoc($resultDespesas);
$despesas = $dadosDespesas['total'] ?? 0;

// 3. METAS
$sqlMetas = "SELECT * FROM meta WHERE idusuario = $idusuario LIMIT 3";
$resultMetas = mysqli_query($conexao, $sqlMetas);

// 4. CALCULAR O SALDO
$saldo = $receitas - $despesas;
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Financeiro</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>

    <div class="container bg-white p-4 rounded shadow-sm">
        <h2>Olá! Bem-vindo ao seu Assistente Financeiro</h2>
        <hr>

        <div class="row g-3">
            <div class="col-md-4">
                <div class="p-3 bg-success text-white rounded">
                    <h5>Receitas</h5>
                    <h3>R$ <?= number_format($receitas, 2, ',', '.') ?></h3>
                </div>
            </div>

            <div class="col-md-4">
                <div class="p-3 bg-danger text-white rounded">
                    <h5>Despesas</h5>
                    <h3>R$ <?= number_format($despesas, 2, ',', '.') ?></h3>
                </div>
            </div>

            <div class="col-md-4">
                <div class="p-3 bg-primary text-white rounded">
                    <h5>Saldo</h5>
                    <h3>R$ <?= number_format($saldo, 2, ',', '.') ?></h3>
                </div>
            </div>
        </div>

        <div class="row mt-4">
            <div class="col-md-8 mx-auto">
                <div class="card p-3 shadow-sm">
                    <canvas id="graficoFinanceiro"></canvas>
                </div>
            </div>
        </div>

        <div class="row mt-4">
            <div class="col-md-8 mx-auto">
                <div class="card p-3 shadow-sm">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <h6 class="mb-0">🎯 Progresso das Metas</h6>
                        <a href="cadmetas.php" class="btn btn-sm btn-link text-decoration-none p-0">+ Nova Meta</a>
                    </div>

                    <?php while($meta = mysqli_fetch_assoc($resultMetas)): 
                        $porcentagem = $meta['valor_objetivo'] > 0 ? ($meta['valor_atual'] / $meta['valor_objetivo']) * 100 : 0;
                        if ($porcentagem > 100) $porcentagem = 100; 
                    ?>
                        <div class="mb-2">
                            <div class="d-flex justify-content-between" style="font-size: 0.85rem;">
                                <span class="fw-bold"><?= $meta['descricao'] ?></span>
                                <span class="text-muted">R$ <?= number_format($meta['valor_atual'], 0, ',', '.') ?> / R$ <?= number_format($meta['valor_objetivo'], 0, ',', '.') ?></span>
                            </div>
                            <div class="progress" style="height: 8px;">
                                <div class="progress-bar bg-primary" role="progressbar" style="width: <?= $porcentagem ?>%;"></div>
                            </div>
                        </div>
                    <?php endwhile; ?>
                    
                </div>
            </div>
        </div>

        <div class="mt-4 text-center">
            <a href="cadreceitas.php" class="btn btn-outline-success">+ Adicionar Receita</a>
            <a href="caddespesas.php" class="btn btn-outline-danger">+ Adicionar Despesa</a>
            <a href="cadmetas.php" class="btn btn-outline-primary">🎯 Cadastrar Nova Meta</a>
        </div>
    </div>

<script>
const ctx = document.getElementById('graficoFinanceiro');

new Chart(ctx, {
    type: 'bar',
    data: {
        labels: ['Receitas', 'Despesas', 'Saldo'],
        datasets: [{
            label: 'Valores Reais (R$)',
            data: [
                <?= (float)$receitas ?>,
                <?= (float)$despesas ?>,
                <?= (float)$saldo ?>
            ],
            backgroundColor: [
                'rgba(40, 167, 69, 0.5)',
                'rgba(220, 53, 69, 0.5)',
                'rgba(13, 110, 253, 0.5)'
            ],
            borderColor: [
                'rgb(40, 167, 69)',
                'rgb(220, 53, 69)',
                'rgb(13, 110, 253)'
            ],
            borderWidth: 1
        }]
    },
    options: {
        responsive: true,
        scales: {
            y: {
                beginAtZero: true
            }
        }
    }
});
</script>

</html>