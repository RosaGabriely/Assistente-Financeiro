<?php

include_once(__DIR__ . "/../config/conexao.php");

$idusuario = 1;


// BUSCAR RECEITAS
$sql = "
SELECT *
FROM receita
WHERE idusuario = $idusuario
ORDER BY data_receita DESC
";


$result = mysqli_query($conexao, $sql);

?>


<div class="container-fluid">


<div class="card shadow mb-4">


<!-- CABEÇALHO -->
<div class="card-header py-3 d-flex justify-content-between align-items-center">

<h5 class="m-0 font-weight-bold text-success">

📋 Lista de Receitas

</h5>


<a href="?pg=pgcadreceitas" class="btn btn-success">

+ Nova Receita

</a>


</div>





<div class="card-body">



<div class="table-responsive">


<table class="table table-bordered table-hover">


<thead class="thead-light">

<tr>

<th>Descrição</th>

<th>Categoria</th>

<th>Valor</th>

<th>Data</th>

<th width="180">Ações</th>

</tr>

</thead>



<tbody>


<?php if(mysqli_num_rows($result) > 0): ?>


<?php while($receita = mysqli_fetch_assoc($result)): ?>


<tr>


<td>

<?= $receita['descricao'] ?>

</td>



<td>

<span class="badge badge-success">

<?= $receita['categoria'] ?>

</span>

</td>



<td class="text-success font-weight-bold">

+ R$ <?= number_format($receita['valor'],2,',','.') ?>

</td>



<td>

<?= date('d/m/Y', strtotime($receita['data_receita'])) ?>

</td>



<td>


<a href="?pg=editarreceita&id=<?= $receita['idreceita'] ?>"
class="btn btn-sm btn-primary">

<i class="bi bi-pencil"></i>

</a>



<a href="../actions/excluirreceita.php?id=<?= $receita['idreceita'] ?>"
class="btn btn-sm btn-danger"
onclick="return confirm('Deseja excluir esta receita?')">

<i class="bi bi-trash"></i>

</a>


</td>


</tr>


<?php endwhile; ?>


<?php else: ?>


<tr>

<td colspan="5" class="text-center">

Nenhuma receita cadastrada ainda 😢

</td>

</tr>


<?php endif; ?>


</tbody>


</table>


</div>



</div>


</div>


</div>