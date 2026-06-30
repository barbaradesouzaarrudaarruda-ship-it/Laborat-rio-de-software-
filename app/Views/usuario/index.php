<!DOCTYPE html>
<html lang="pt-BR">

<head>

<meta charset="UTF-8">
<title>Usuários - Biblioteca</title>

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
    width:95%;
    max-width:1200px;
    margin:auto;
    background:white;
    padding:35px;
    border-radius:25px;
    border:4px solid #000;
    box-shadow:12px 12px 0 #000;
}


.logo{
    text-align:center;
    font-size:70px;
}


h2{
    text-align:center;
    font-size:40px;
    margin-bottom:20px;
}


h3{
    margin:25px 0;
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


form{

    background:#ffe7f1;
    padding:25px;
    border-radius:20px;
    border:2px solid #000;

}



label{

    display:block;
    margin-top:12px;
    font-weight:bold;

}



input,select{

    width:100%;
    padding:12px;
    margin-top:5px;
    border-radius:12px;
    border:2px solid #000;
    background:white;

}



button{

    margin-top:20px;
    padding:14px 30px;
    border-radius:25px;
    background:#000;
    color:#ffb6d5;
    border:none;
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
    display:block;
    overflow-x:auto;

}



th{

    background:#000;
    color:#ffb6d5;
    padding:15px;

}


td{

    padding:12px;
    text-align:center;
    border-bottom:1px solid #ddd;

}


tr:hover{

    background:#ffe1ee;

}


td a{

    color:#000;
    font-weight:bold;
    text-decoration:none;

}


td a:hover{

    color:#ff4f9a;

}



hr{

    margin:25px 0;

}

</style>

</head>


<body>


<div class="container">


<div class="logo">
📚🩷
</div>


<h2>Usuários</h2>


<?=anchor(
    'HomeController/index',
    '⌂ Home',
    ['class'=>'home']
)?>


<hr>



<h3>✨ Novo Usuário</h3>



<?=form_open('UsuarioController/salvar')?>


<label>CPF:</label>
<input type="text" name="cpf">


<label>Nome:</label>
<input type="text" name="nome">



<label>Email:</label>
<input type="email" name="email">



<label>Telefone:</label>
<input type="text" name="telefone">



<label>Endereço:</label>
<input type="text" name="endereco">



<label>Número:</label>
<input type="text" name="numero">



<label>Bairro:</label>
<input type="text" name="bairro">



<label>Cidade:</label>
<input type="text" name="cidade">



<label>UF:</label>

<select name="uf">

<option disabled selected>
Selecione...
</option>

<option>Acre</option>
<option>Alagoas</option>
<option>Amapá</option>
<option>Amazonas</option>
<option>Bahia</option>
<option>Ceará</option>
<option>Goiás</option>
<option>Minas Gerais</option>
<option>Paraná</option>
<option>Rio de Janeiro</option>
<option>São Paulo</option>

</select>



<label>Data de Nascimento:</label>

<input 
type="date"
name="data_nascimento"
>



<label>Tipo de Usuário:</label>


<select name="id_tipo_usuario">


<option disabled selected>
Selecione...
</option>


<?php foreach($TipoUsuario as $t): ?>

<option value="<?=$t['id']?>">

<?=$t['nome']?>

</option>


<?php endforeach ?>


</select>



<button>
Cadastrar
</button>



<?=form_close()?>





<h3>📖 Lista de Usuários</h3>


<table>


<tr>

<th>CPF</th>
<th>Nome</th>
<th>Email</th>
<th>Telefone</th>
<th>Endereço</th>
<th>Nº</th>
<th>Bairro</th>
<th>Cidade</th>
<th>UF</th>
<th>Nascimento</th>
<th>Tipo</th>

</tr>



<?php foreach($Usuario as $u): ?>


<tr>


<td>

<?=anchor(
'UsuarioController/editar/'.$u['cpf'],
$u['cpf']
)?>

</td>


<td><?=$u['nome']?></td>

<td><?=$u['email']?></td>

<td><?=$u['telefone']?></td>

<td><?=$u['endereco']?></td>

<td><?=$u['numero']?></td>

<td><?=$u['bairro']?></td>

<td><?=$u['cidade']?></td>

<td><?=$u['uf']?></td>


<td>

<?=date(
'd/m/Y',
strtotime($u['data_nascimento'])
)?>

</td>


<td>

<?php foreach($TipoUsuario as $tipo): ?>

<?php if($tipo['id']==$u['id_tipo_usuario']): ?>

<?=$tipo['nome']?>

<?php endif ?>

<?php endforeach ?>


</td>


</tr>


<?php endforeach ?>


</table>


</div>

</body>
</html>