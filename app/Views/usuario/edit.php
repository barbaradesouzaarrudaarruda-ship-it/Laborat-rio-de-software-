<!DOCTYPE html>
<html lang="pt-BR">

<head>

<meta charset="UTF-8">

<title>Editar Usuário - Biblioteca</title>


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

    max-width:750px;

    margin:auto;

    background:white;

    padding:40px;

    border-radius:30px;

    border:4px solid #000;

    box-shadow:15px+15px+0 #000;

}



.logo{

    text-align:center;

    font-size:80px;

}




h2{

    text-align:center;

    font-size:38px;

    margin-bottom:10px;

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

    padding:30px;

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

Editar Usuário

#<?= $Usuario['cpf'] ?>

</h2>



<p class="sub">

Biblioteca • Atualização de usuário

</p>





<?=anchor(

'UsuarioController/index',

'← Voltar',

['class'=>'voltar']

)?>





<hr>





<div class="card">





<?=form_open('UsuarioController/salvar')?>





<label>CPF</label>

<input

type="text"

name="cpf"

value="<?= $Usuario['cpf'] ?>"

readonly

>




<label>Nome</label>

<input

type="text"

name="nome"

value="<?= $Usuario['nome'] ?>"

>




<label>Email</label>

<input

type="email"

name="email"

value="<?= $Usuario['email'] ?>"

>




<label>Telefone</label>

<input

type="text"

name="telefone"

value="<?= $Usuario['telefone'] ?>"

>




<label>Endereço</label>

<input

type="text"

name="endereco"

value="<?= $Usuario['endereco'] ?>"

>




<label>Número</label>

<input

type="text"

name="numero"

value="<?= $Usuario['numero'] ?>"

>




<label>Bairro</label>

<input

type="text"

name="bairro"

value="<?= $Usuario['bairro'] ?>"

>




<label>Cidade</label>

<input

type="text"

name="cidade"

value="<?= $Usuario['cidade'] ?>"

>




<label>UF</label>


<select name="uf">



<option value="<?= $Usuario['uf'] ?>">

<?= $Usuario['uf'] ?>

</option>


<option value="SP">São Paulo</option>
<option value="RJ">Rio de Janeiro</option>
<option value="MG">Minas Gerais</option>
<option value="PR">Paraná</option>
<option value="SC">Santa Catarina</option>
<option value="RS">Rio Grande do Sul</option>
<option value="BA">Bahia</option>
<option value="CE">Ceará</option>
<option value="PE">Pernambuco</option>

</select>






<label>

Data de Nascimento

</label>


<input

type="date"

name="data_nascimento"

value="<?= $Usuario['data_nascimento'] ?>"

>






<label>

Tipo de Usuário

</label>




<select name="id_tipo_usuario">



<?php foreach($TipoUsuario as $t): ?>


<option

value="<?= $t['id'] ?>"

<?= ($t['id']==$Usuario['id_tipo_usuario'])?'selected':'' ?>

>


<?= $t['nome'] ?>


</option>



<?php endforeach ?>



</select>







<button type="submit">

💾 Atualizar Usuário

</button>






<?=form_close()?>





</div>






<p class="info">

📚 Sistema Biblioteca

</p>


</div>


</body>

</html>