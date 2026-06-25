<!DOCTYPE html>
<html lang="pt-BR">

<head>
<meta charset="UTF-8">
<title>Cadastrar Despesa</title>
</head>


<div class="container-fluid">

<div class="row">


<!-- FORMULÁRIO -->
<div class="col-lg-6">


<div class="card shadow mb-4">


<div class="card-header py-3">

<h5 class="m-0 font-weight-bold text-danger">
💸 Nova Despesa
</h5>

</div>



<div class="card-body">


<?php if (isset($_GET['sucesso'])): ?>

<div class="alert alert-success">
Despesa registrada com sucesso!
</div>

<?php endif; ?>



<form action="actions/salvardespesa.php" method="POST">



<div class="mb-3">

<label class="form-label">
Descrição / O que você pagou:
</label>

<input 
type="text"
name="descricao"
class="form-control"
placeholder="Ex: Aluguel, Supermercado, Luz"
required>

</div>




<div class="mb-3">

<label class="form-label">
Valor pago (R$):
</label>

<input 
type="number"
step="0.01"
name="valor"
class="form-control"
placeholder="0,00"
required>

</div>





<div class="mb-3">
    <label class="form-label">Categoria:</label>

<select name="categoria" class="form-control" required>

<option value="">Selecione uma categoria</option>

<option value="Moradia">🏠 Moradia</option>
<option value="Alimentação">🍔 Alimentação</option>
<option value="Transporte">🚗 Transporte</option>
<option value="Lazer">🎮 Lazer</option>
<option value="Compras">🛒 Compras</option>
<option value="Educação">📚 Educação</option>
<option value="Saúde">🏥 Saúde</option>
<option value="Assinaturas">📱 Assinaturas</option>
<option value="Outros">💰 Outros</option>

</select>

</div>





<div class="mb-3">

<label class="form-label">
Data do Gasto:
</label>

<input 
type="date"
name="data_despesa"
class="form-control"
required>

</div>




<button class="btn btn-danger w-100">

Salvar Despesa

</button>


<a href="dashboard.php"
class="btn btn-secondary w-100 mt-2">

Voltar

</a>



</form>


</div>

</div>


</div>






<!-- LISTA AO LADO -->
<div class="col-lg-6">


<div class="card shadow mb-4">


<div class="card-header py-3 d-flex justify-content-between">


<h5 class="m-0 font-weight-bold text-danger">

📋 Últimas Despesas

</h5>


<a href="?pg=listardespesas" 
class="btn btn-sm btn-danger">

Ver todas

</a>


</div>



<div class="card-body">



<div class="table-responsive">


<table class="table table-hover">


<thead>

<tr>

<th>Descrição</th>

<th>Valor</th>

<th>Data</th>

</tr>

</thead>


<tbody>


<?php

include_once(__DIR__ . "/../config/conexao.php");


$idusuario = 1;


$sql = "
SELECT *
FROM despesa
WHERE idusuario = $idusuario
ORDER BY data_despesa DESC
LIMIT 5
";


$result = mysqli_query($conexao,$sql);



while($despesa = mysqli_fetch_assoc($result)):

?>


<tr>


<td>

<?= $despesa['descricao'] ?>

</td>



<td class="text-danger font-weight-bold">

- R$ <?= number_format($despesa['valor'],2,',','.') ?>

</td>



<td>

<?= date('d/m/Y',strtotime($despesa['data_despesa'])) ?>

</td>


</tr>



<?php endwhile; ?>


</tbody>


</table>


</div>



</div>


</div>


</div>



</div>


</div>



</html>