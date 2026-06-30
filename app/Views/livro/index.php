<!DOCTYPE html>
<html lang="pt-BR">

<head>

<meta charset="UTF-8">

<title>Livros - Biblioteca</title>


<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Segoe UI',Arial,sans-serif;
}


body{

    min-height:100vh;

    background:#ffd6e7;

    padding:40px;

}



.container{

    width:90%;

    max-width:1100px;

    margin:auto;

    background:white;

    padding:40px;

    border-radius:30px;

    border:4px solid #000;

    box-shadow:15px 15px 0 #000;

}



.logo{

    text-align:center;

    font-size:80px;

}



h2{

    text-align:center;

    font-size:42px;

    margin-bottom:10px;

}



.sub{

    text-align:center;

    color:#555;

    margin-bottom:25px;

}



.home{

    display:inline-block;

    padding:12px 25px;

    background:#ffb6d5;

    color:#000;

    text-decoration:none;

    border-radius:25px;

    border:2px solid #000;

    font-weight:bold;

}


.home:hover{

    background:#000;

    color:#ffb6d5;

}




hr{

    margin:25px 0;

}





.card{

    background:#ffe7f1;

    padding:25px;

    border-radius:20px;

    border:3px solid #000;

    margin-bottom:25px;

}




label{

    display:block;

    font-weight:bold;

    margin-top:12px;

}




input,select{

    width:100%;

    padding:13px;

    margin-top:8px;

    border-radius:12px;

    border:2px solid #000;

    background:white;

}



input:focus,
select:focus{

    outline:none;

    border-color:#ff4f9a;

}





button{

    margin-top:20px;

    padding:14px 30px;

    background:#000;

    color:#ffb6d5;

    border:none;

    border-radius:25px;

    cursor:pointer;

    font-weight:bold;

}



button:hover{

    background:#ffb6d5;

    color:#000;

    border:2px solid #000;

}





table{

    width:100%;

    margin-top:20px;

    border-collapse:collapse;

    overflow:hidden;

    border-radius:15px;

}



th{

    background:#000;

    color:#ffb6d5;

    padding:15px;

}



td{

    padding:15px;

    text-align:center;

    border-bottom:1px solid #ddd;

}



tr:hover{

    background:#ffe1ee;

}



td a{

    color:#000;

    text-decoration:none;

    font-weight:bold;

}



td a:hover{

    color:#ff4f9a;

}




.info{

    margin-top:25px;

    text-align:center;

    color:#555;

}



</style>

</head>



<body>



<div class="container">



<div class="logo">
📚🩷
</div>



<h2>
Livros
</h2>



<p class="sub">
Biblioteca • Cadastro de livros
</p>




<?=anchor(
    'HomeController/index',
    '⌂ Voltar ao Menu',
    ['class'=>'home']
)?>




<hr>





<div class="card">



<h3>
✨ Novo Livro
</h3>




<?=form_open('LivroController/salvar')?>


<label>
ISBN
</label>


<input 
type="number"
name="isbn"
placeholder="ISBN do livro"
required
>




<label>
Quantidade de páginas
</label>


<input 
type="number"
name="paginas"
placeholder="Quantidade de páginas"
>




<label>
Ano
</label>


<input 
type="number"
name="ano"
placeholder="Ano de publicação"
>




<label>
Obra
</label>


<select name="id_obra" required>


<option value="" disabled selected>
Selecione...
</option>



<?php foreach($Obra as $o): ?>


<option value="<?= $o['id'] ?>">

<?= $o['titulo'] ?>

</option>


<?php endforeach ?>



</select>





<label>
Editora
</label>


<select name="id_editora" required>


<option value="" disabled selected>
Selecione...
</option>



<?php foreach($Editora as $e): ?>


<option value="<?= $e['id'] ?>">

<?= $e['nome'] ?>

</option>


<?php endforeach ?>



</select>





<button type="submit">

Cadastrar Livro

</button>




<?=form_close()?>



</div>






<div class="card">



<h3>
📖 Lista de Livros
</h3>




<table>


<tr>

<th>ID</th>

<th>ISBN</th>

<th>PÁGINAS</th>

<th>ANO</th>

<th>OBRA</th>

<th>EDITORA</th>

</tr>





<?php foreach($Livro as $l): ?>



<tr>


<td>
<?= $l['id'] ?>
</td>




<td>


<?=anchor(
'LivroController/editar/'.$l['id'],
$l['isbn']
)?>



</td>



<td>

<?= $l['paginas'] ?>

</td>




<td>

<?= $l['ano'] ?>

</td>





<td>


<?php foreach($Obra as $o): ?>

<?php if($l['id_obra']==$o['id']): ?>

<?= $o['titulo'] ?>

<?php endif ?>


<?php endforeach ?>


</td>






<td>


<?php foreach($Editora as $e): ?>


<?php if($l['id_editora']==$e['id']): ?>


<?= $e['nome'] ?>


<?php endif ?>


<?php endforeach ?>



</td>



</tr>




<?php endforeach ?>




</table>



</div>




<p class="info">
📚 Sistema Biblioteca
</p>

</div>

</body>

</html>