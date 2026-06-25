<div class="container-fluid">

<div class="row align-items-stretch">


<!-- CADASTRO (ESQUERDA) -->
<div class="col-lg-8">


<div class="card shadow mb-4 h-100">


<div class="card-header py-3">

<h4 class="m-0 font-weight-bold text-success">
💰 Nova Receita
</h4>

</div>


<div class="card-body" style="min-height:520px;">


<form action="../actions/salvarreceita.php" method="POST">


<div class="form-row">


<div class="form-group col-md-8">

<label>Descrição / Nome</label>

<input 
type="text"
name="descricao"
class="form-control form-control-lg"
placeholder="Ex: Compra do mês, Netflix"
required>

</div>


<div class="form-group col-md-4">

<label>Valor</label>

<input
type="number"
step="0.01"
name="valor"
class="form-control form-control-lg"
placeholder="0.00"
required>

</div>


</div>




<div class="form-row">


<div class="form-group col-md-6">

<label class="form-label">Categoria:</label>

<select name="categoria" class="form-control" required>

<option value="">Selecione uma categoria</option>

<option value="Salário">💼 Salário</option>
<option value="Freelance">💻 Freelance</option>
<option value="Investimentos">📈 Investimentos</option>
<option value="Presente">🎁 Presente</option>
<option value="Outros">💰 Outros</option>

</select>

</div>


<div class="form-group col-md-6">

<label>Data</label>

<input
type="date"
name="data_receita"
class="form-control form-control-lg"
required>

</div>


</div>




<div class="form-group">

<label>Observação</label>

<textarea
class="form-control"
rows="5"
placeholder="Alguma informação extra..."></textarea>

</div>




<button class="btn btn-success btn-lg btn-block">

Salvar Receita

</button>


</form>


</div>


</div>


</div>





<!-- LISTA (DIREITA) -->
<div class="col-lg-4">


<div class="card shadow mb-4 h-100">


<div class="card-header py-3">

<h5 class="m-0 font-weight-bold text-success">
📋 Últimas Receitas
</h5>

</div>



<div class="card-body">


<div class="list-group">


<a href="#" class="list-group-item list-group-item-action">

<strong>Salário</strong>

<span class="float-right text-success">
+ R$ 2.500,00
</span>

<br>

<small>
25/06/2026 - Trabalho
</small>

</a>




<a href="#" class="list-group-item list-group-item-action">

<strong>Freelance</strong>

<span class="float-right text-success">
+ R$ 500,00
</span>

<br>

<small>
20/06/2026 - Extra
</small>

</a>




<a href="#" class="list-group-item list-group-item-action">

<strong>Investimento</strong>

<span class="float-right text-success">
+ R$ 200,00
</span>

<br>

<small>
15/06/2026 - Rendimento
</small>

</a>



</div>



<a href="?pg=pglistareceitas" class="btn btn-outline-success btn-block mt-4">

Ver todas as receitas

</a>


</div>


</div>


</div>


</div>

</div>