<!DOCTYPE html>
<html lang="pt-BR">

<head>

<meta charset="UTF-8">

<title>Editar Autor | Biblioteca</title>


<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Segoe UI', Arial, sans-serif;
}


body{

    min-height:100vh;
    background:#ffd6e7;
    padding:40px;

}


.container{

    width:90%;
    max-width:700px;

    margin:auto;

    background:white;

    padding:40px;

    border-radius:30px;

    border:4px solid #000;

    box-shadow:15px 15px 0 #000;

}



.logo{

    text-align:center;
    font-size:75px;
    margin-bottom:10px;

}



h2{

    text-align:center;

    color:#000;

    font-size:35px;

    margin-bottom:10px;

}



.subtitle{

    text-align:center;

    color:#555;

    margin-bottom:25px;

}




.form-box{

    background:#ffe7f1;

    padding:30px;

    border-radius:20px;

    border:3px solid #000;

}



label{

    font-weight:bold;

    color:#000;

}



input{

    width:100%;

    padding:14px;

    margin:15px 0 25px;

    border-radius:12px;

    border:2px solid #000;

    outline:none;

    font-size:16px;

}



input:focus{

    background:#fff;

    border-color:#ff4f9a;

}



.buttons{

    display:flex;

    gap:15px;

    align-items:center;

}



button{

    padding:14px 30px;

    background:#000;

    color:#ffb6d5;

    border:none;

    border-radius:25px;

    font-weight:bold;

    cursor:pointer;

}



button:hover{

    background:#ffb6d5;

    color:#000;

    border:2px solid #000;

}




.voltar{

    padding:14px 30px;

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



.info{

    margin-top:25px;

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
Editar Autor
</h2>


<p class="subtitle">
Alterando cadastro #<?= $autor['id'] ?>
</p>




<div class="form-box">



<?= form_open('AutorController/salvar') ?>



<label>
Nome do Autor
</label>



<input

type="hidden"

name="id"

value="<?= $autor['id'] ?>"

>



<input

type="text"

name="nome"

value="<?= $autor['nome'] ?>"

placeholder="Digite o nome do autor"



>




<div class="buttons">


<button type="submit">
💾 Atualizar
</button>



<?= anchor(
    'AutorController/index',
    '↩ Voltar',
    ['class'=>'voltar']
) ?>



</div>



<?= form_close() ?>



</div>



<p class="info">
Sistema Biblioteca • Cadastro de autores
</p>



</div>

</body>

</html>