<!DOCTYPE html>
<html lang="pt-BR">

<head>

<meta charset="UTF-8">

<title>Editar Gênero - Biblioteca</title>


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

    font-size:38px;

    color:#000;

    margin-bottom:10px;

}




.sub{

    text-align:center;

    color:#555;

    margin-bottom:25px;

}




.voltar{

    display:inline-block;

    background:#ffb6d5;

    color:#000;

    padding:12px 25px;

    border-radius:25px;

    border:2px solid #000;

    text-decoration:none;

    font-weight:bold;

}



.voltar:hover{

    background:#000;

    color:#ffb6d5;

}




hr{

    margin:25px 0;

}




.form-box{

    background:#ffe7f1;

    padding:30px;

    border-radius:20px;

    border:3px solid #000;

}




label{

    font-weight:bold;

}



input{

    width:100%;

    padding:14px;

    margin:15px 0 25px;

    border-radius:12px;

    border:2px solid #000;

    font-size:16px;

}




input:focus{

    outline:none;

    border-color:#ff4f9a;

}





button{

    width:100%;

    padding:15px;

    border:none;

    border-radius:25px;

    background:#000;

    color:#ffb6d5;

    font-weight:bold;

    cursor:pointer;

    font-size:16px;

}




button:hover{

    background:#ffb6d5;

    color:#000;

    border:2px solid #000;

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
Editar Gênero #<?= $genero['id'] ?>
</h2>



<p class="sub">
Biblioteca • Atualização de gênero
</p>




<?= anchor(
    'GeneroController/index',
    '← Voltar',
    ['class'=>'voltar']
) ?>



<hr>




<div class="form-box">



<?= form_open('GeneroController/salvar') ?>



<label>
Nome do gênero
</label>




<input

type="hidden"

name="id"

value="<?= $genero['id'] ?>"

>




<input

type="text"

name="nome"

value="<?= $genero['nome'] ?>"

placeholder="Digite o gênero"

required

>




<button type="submit">

💾 Atualizar Gênero

</button>



<?= form_close() ?>



</div>




<p class="info">
📚 Sistema Biblioteca
</p>

</div>
</body>
</html>