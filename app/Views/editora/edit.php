<!DOCTYPE html>
<html lang="pt-BR">

<head>

<meta charset="UTF-8">

<title>Editar Editora - Biblioteca</title>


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

    text-decoration:none;

    padding:12px 25px;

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




.form-box{

    background:#ffe7f1;

    padding:30px;

    border-radius:20px;

    border:3px solid #000;

}




label{

    font-weight:bold;

    display:block;

    margin-bottom:8px;

}




input{

    width:100%;

    padding:14px;

    margin-bottom:20px;

    border-radius:12px;

    border:2px solid #000;

    font-size:16px;

}



input:focus{

    outline:none;

    border-color:#ff4f9a;

    background:#fff;

}




button{

    width:100%;

    padding:15px;

    border-radius:25px;

    border:none;

    background:#000;

    color:#ffb6d5;

    font-weight:bold;

    font-size:17px;

    cursor:pointer;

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
Editar Editora
</h2>


<p class="sub">
Biblioteca • Atualização de cadastro
</p>



<?= anchor(
    'EditoraController/index',
    '← Voltar',
    ['class'=>'voltar']
) ?>



<hr>




<div class="form-box">



<?= form_open('EditoraController/atualizar/'.$editora['id']) ?>




<label>
Nome da Editora
</label>


<input

type="text"

name="nome"

value="<?= $editora['nome'] ?>"

>




<label>
E-mail
</label>


<input

type="email"

name="email"

value="<?= $editora['email'] ?>"

>




<label>
Telefone
</label>


<input

type="text"

name="telefone"

value="<?= $editora['telefone'] ?>"

>




<button type="submit">

💾 Atualizar Editora

</button>




<?= form_close() ?>



</div>




<p class="info">
📚 Sistema Biblioteca
</p>

</div>

</body>

</html>