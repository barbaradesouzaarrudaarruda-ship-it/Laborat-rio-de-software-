<!DOCTYPE html>
<html lang="pt-BR">

<head>

<meta charset="UTF-8">

<title>Gêneros - Biblioteca</title>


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

    max-width:900px;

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

    background:#ffb6d5;

    color:#000;

    padding:12px 25px;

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

    font-weight:bold;

}





input{

    width:100%;

    padding:14px;

    margin:15px 0;

    border-radius:12px;

    border:2px solid #000;

    font-size:16px;

}



input:focus{

    outline:none;

    border-color:#ff4f9a;

}





button{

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

    border-collapse:collapse;

    margin-top:20px;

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
Gêneros
</h2>



<p class="sub">
Biblioteca • Cadastro de gêneros literários
</p>




<?=anchor(

'HomeController/index',

'⌂ Voltar ao Menu',

['class'=>'home']

) ?>




<hr>





<div class="card">



<h3>
✨ Novo Gênero
</h3>



<?=form_open('GeneroController/salvar')?>


<label>
Nome do gênero
</label>



<input

type="text"

name="nome"

placeholder="Ex: Romance, Fantasia..."

required

>



<button type="submit">

Cadastrar

</button>



<?=form_close()?> 



</div>






<div class="card">



<h3>
📖 Lista de Gêneros
</h3>




<table>



<tr>

<th>ID</th>

<th>NOME</th>

</tr>




<?php foreach($generos as $g): ?>



<tr>



<td>

<?= $g['id'] ?>

</td>




<td>


<?=anchor(

'GeneroController/editar/'.$g['id'],

$g['nome']

)?>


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