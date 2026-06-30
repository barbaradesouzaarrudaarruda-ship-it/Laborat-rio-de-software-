<!DOCTYPE html>
<html lang="pt-BR">

<head>

<meta charset="UTF-8">

<title>Editora - Biblioteca</title>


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

    color:#000;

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

    font-weight:bold;

}



input{

    width:100%;

    padding:14px;

    margin:12px 0 18px;

    border-radius:12px;

    border:2px solid #000;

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

    text-align:center;

    margin-top:20px;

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
Editoras
</h2>


<p class="sub">
Biblioteca • Cadastro de editoras
</p>




<?=anchor(
    'HomeController/index',
    '⌂ Voltar ao Menu',
    ['class'=>'home']
)?>





<hr>




<div class="card">


<h3>
✨ Nova Editora
</h3>



<?=form_open('EditoraController/salvar')?>


<label>
Nome
</label>

<input
type="text"
name="nome"
placeholder="Nome da editora"
required
>




<label>
E-mail
</label>


<input

type="email"

name="email"

placeholder="email@exemplo.com"

>



<label>
Telefone
</label>


<input

type="text"

name="telefone"

placeholder="(00) 00000-0000"

>




<button type="submit">
Cadastrar Editora
</button>



<?=form_close()?>


</div>





<div class="card">



<h3>
📖 Lista de Editoras
</h3>




<table>



<tr>

<th>ID</th>

<th>NOME</th>

<th>E-MAIL</th>

<th>TELEFONE</th>

</tr>





<?php foreach($editoras as $e): ?>



<tr>


<td>
<?= $e['id'] ?>
</td>



<td>

<?=anchor(
'EditoraController/editar/'.$e['id'],
$e['nome']
)?>

</td>



<td>
<?= $e['email'] ?>
</td>


<td>
<?= $e['telefone'] ?>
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