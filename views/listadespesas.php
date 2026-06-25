<?php

include_once(__DIR__ . "/../config/conexao.php");


$idusuario = 1;


// BUSCAR DESPESAS
$sql = "
SELECT *
FROM despesa
WHERE idusuario = $idusuario
ORDER BY data_despesa DESC
";


$result = mysqli_query($conexao, $sql);

?>


<div class="container-fluid">


<div class="card shadow mb-4">



<!-- CABEÇALHO -->
<div class="card-header py-3 d-flex justify-content-between align-items-center">


<h5 class="m-0 font-weight-bold text-danger">

📋 Lista de Despesas

</h5>



<a href="?pg=pgcadastrodspesa" class="btn btn-danger">

+ Nova Despesa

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



<?php while($despesa = mysqli_fetch_assoc($result)): ?>



<tr>



<td>

<?= $despesa['descricao'] ?>

</td>




<td>


<span class="badge badge-danger">

<?= $despesa['categoria'] ?>

</span>


</td>





<td class="text-danger font-weight-bold">


- R$ <?= number_format($despesa['valor'],2,',','.') ?>


</td>





<td>


<?= date('d/m/Y', strtotime($despesa['data_despesa'])) ?>


</td>






<td>



<a href="?pg=editardespesa&id=<?= $despesa['iddespesa'] ?>"
class="btn btn-sm btn-primary">


<i class="bi bi-pencil"></i>


</a>





<a href="actions/excluirdespesa.php?id=<?= $despesa['iddespesa'] ?>"
class="btn btn-sm btn-danger"
onclick="return confirm('Deseja excluir esta despesa?')">


<i class="bi bi-trash"></i>


</a>



</td>




</tr>



<?php endwhile; ?>



<?php else: ?>



<tr>


<td colspan="5" class="text-center">


Nenhuma despesa cadastrada ainda 😢


</td>


</tr>



<?php endif; ?>




</tbody>


</table>



</div>



</div>



</div>



</div>