<!DOCTYPE html>
<html lang="pt-BR">

<head>

<meta charset="UTF-8">

<title>Obras - Biblioteca</title>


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

    max-width:950px;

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

    margin-top:15px;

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

    border-radius:15px;

    overflow:hidden;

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

    text-decoration:none;

    color:#000;

    font-weight:bold;

}



td a:hover{

    color:#ff4f9a;

}




.info{

    text-align:center;

    margin-top:25px;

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

Obras

</h2>


<p class="sub">

Biblioteca • Cadastro de obras

</p>

<?=anchor(

'HomeController/index',

'⌂ Voltar ao Menu',

['class'=>'home']

) ?>

<hr>
<div class="card">



<h3>✨ Nova Obra</h3>

<?=form_open('ObraController/salvar')?>

<label>Título</label>
<input type="text" name="titulo" placeholder="Digite o título da obra" required>

<label>Gênero</label>

<select name="id_genero" required>



<option value="" selected disabled>

Selecione...

</option>




<?php foreach($generos as $g): ?>



<option value="<?= $g['id'] ?>">


<?= $g['nome'] ?>


</option>


<?php endforeach ?>

</select>

<button type="submit">

Cadastrar Obra

</button>

<?=form_close()?>


</div>

<div class="card">



<h3>

📖 Lista de Obras

</h3>




<table>



<tr>


<th>ID</th>

<th>TÍTULO</th>

<th>GÊNERO</th>


</tr>

<?php foreach($obras as $obra): ?>



<tr>



<td>

<?= $obra['id'] ?>

</td>

<td>


<?=anchor(

'ObraController/editar/'.$obra['id'],

$obra['titulo']

)?>


</td>
<td>




<?php foreach($generos as $genero): ?>



<?php if($obra['id_genero']==$genero['id']): ?>


<?= $genero['nome'] ?>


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