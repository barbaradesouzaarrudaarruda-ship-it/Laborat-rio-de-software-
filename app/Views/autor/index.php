<!DOCTYPE html>
<html lang="pt-BR">

<head>

<meta charset="UTF-8">
<title>Autores - Biblioteca</title>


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

    background:#ffb6d5;

    color:#000;

    text-decoration:none;

    padding:12px 25px;

    border-radius:25px;

    border:2px solid #000;

    font-weight:bold;

}



.home:hover{

    background:#000;

    color:#ffb6d5;

}




.card{

    background:#ffe7f1;

    padding:25px;

    margin-top:25px;

    border-radius:20px;

    border:3px solid #000;

}




label{

    font-weight:bold;

}



input{

    width:70%;

    padding:14px;

    margin:15px 0;

    border-radius:12px;

    border:2px solid #000;

}



button{

    padding:14px 30px;

    border-radius:25px;

    border:none;

    background:#000;

    color:#ffb6d5;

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

    margin-top:25px;

    border-collapse:collapse;

    overflow:hidden;

    border-radius:15px;

}



th{

    background:#000;

    color:#ffb6d5;

    padding:16px;

}



td{

    padding:15px;

    text-align:center;

    border-bottom:1px solid #ddd;

}



tr:hover{

    background:#ffe0ee;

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

    margin-top:20px;

    text-align:center;

    font-size:14px;

    color:#555;

}



</style>

</head>



<body>



<div class="container">



<div class="logo">
📚
</div>



<h2>
Cadastro de Autores
</h2>



<p class="sub">
Biblioteca • Gerenciamento de autores
</p>




<?=anchor(
    'HomeController/index',
    '⌂ Voltar ao Menu',
    ['class'=>'home']
) ?>





<div class="card">


<h3>
✨ Novo Autor
</h3>



<?=form_open('AutorController/salvar/')?>



<label>
Nome do autor:
</label>


<br>


<input

type="text"

name="nome"

placeholder="Digite o nome do autor"

required

>



<button type="submit">
Cadastrar
</button>



<?=form_close()?>


</div>





<div class="card">


<h3>
📖 Lista de Autores
</h3>



<table>


<tr>

<th>ID</th>

<th>NOME</th>

</tr>



<?php if(empty($autores)): ?>


<tr>

<td colspan="2">
Nenhum autor cadastrado
</td>

</tr>



<?php else: ?>



<?php foreach($autores as $a): ?>


<tr>


<td>
<?= $a['id'] ?>
</td>



<td>

<?=anchor(
    'AutorController/editar/'.$a['id'],
    $a['nome']
)?>

</td>


</tr>



<?php endforeach ?>


<?php endif; ?>



</table>


</div>



<p class="info">

📚 Sistema Biblioteca

</p>



</div>

</body>

</html>