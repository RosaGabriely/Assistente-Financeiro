<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Cadastrar Meta</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light p-4">

    <div class="container bg-white p-4 rounded shadow-sm" style="max-width: 500px;">
        <h2>Nova Meta 🎯</h2>
        <p class="text-muted">Defina seus objetivos financeiros</p>
        <hr>
        
        <?php if (isset($_GET['sucesso'])): ?>
            <div class="alert alert-success">Meta cadastrada com sucesso!</div>
        <?php endif; ?>
        
        <form action="../actions/salvarmeta.php" method="POST">
            
            <div class="mb-3">
                <label class="form-label">Objetivo / Nome da Meta:</label>
                <input type="text" name="descricao" class="form-control" placeholder="Ex: Comprar uma moto, Viagem" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Valor Objetivo (Total que precisa R$):</label>
                <input type="number" step="0.01" name="valor_objetivo" class="form-control" placeholder="0.00" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Valor Inicial (Quanto já tem guardado agora R$):</label>
                <input type="number" step="0.01" name="valor_atual" class="form-control" placeholder="0.00" value="0.00">
            </div>

            <div class="mb-3">
                <label class="form-label">Data Limite (Prazo final):</label>
                <input type="date" name="data_limite" class="form-control">
            </div>

            <button type="submit" class="btn btn-primary w-100">Salvar Meta</button>
            <a href="dashboard.php" class="btn btn-secondary w-100 mt-2">Voltar ao Dashboard</a>

        </form>
    </div>

</body>
</html>