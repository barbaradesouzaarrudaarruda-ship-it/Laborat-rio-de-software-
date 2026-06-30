<!DOCTYPE html>
<html lang="pt-BR">

<head>

<meta charset="UTF-8">

<title>Editar Obra - Biblioteca</title>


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

    max-width:650px;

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

    font-size:40px;

    margin-bottom:15px;

}





.sub{

    text-align:center;

    color:#555;

    margin-bottom:25px;

}





.voltar{

    display:inline-block;

    padding:12px 25px;

    background:#ffb6d5;

    color:#000;

    text-decoration:none;

    border-radius:25px;

    border:2px solid #000;

    font-weight:bold;

}



.voltar:hover{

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

}




label{

    display:block;

    margin-top:15px;

    font-weight:bold;

}




input,select{

    width:100%;

    padding:13px;

    margin-top:8px;

    border-radius:12px;

    border:2px solid #000;

    background:white;

    font-size:15px;

}




input:focus,
select:focus{

    outline:none;

    border-color:#ff4f9a;

}




button{

    width:100%;

    margin-top:25px;

    padding:15px;

    background:#000;

    color:#ffb6d5;

    border:none;

    border-radius:25px;

    cursor:pointer;

    font-weight:bold;

    font-size:16px;

}



button:hover{

    background:#ffb6d5;

    color:#000;

    border:2px solid #000;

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

Editar Obra #<?= $obra['id'] ?>

</h2>

<p class="sub">
Biblioteca • Atualizar obra
</p>



<?=anchor(

'ObraController/index',

'← Cancelar',

['class'=>'voltar']

)?>




<hr>
<div class="card">

<?=form_open('ObraController/salvar')?>
<label>Título</label>
<input

type="text"

name="titulo"

value="<?= $obra['titulo'] ?>"

required

>

<label>Gênero</label>

<select name="id_genero">
<?php foreach($generos as $genero): ?>
<option>

value="<?= $genero['id'] ?>"

<?= ($obra['id_genero']==$genero['id'])?'selected':'' ?>

>


<?= $genero['nome'] ?>


</option>

<?php endforeach ?>


</select>

<input

type="hidden"

name="id"

value="<?= $obra['id'] ?>"
>

<button type="submit">

💾 Atualizar Obra

</button>

<?=form_close()?>

</div>

<p class="info">

📚 Sistema Biblioteca

</p>
</div>
</body>
</html>