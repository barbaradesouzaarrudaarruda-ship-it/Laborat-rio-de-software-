<!DOCTYPE html>
<html lang="pt-BR">

<head>

<meta charset="UTF-8">

<title>Biblioteca - Menu</title>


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

    display:flex;

    justify-content:center;

    align-items:center;

    padding:40px;

}



.container{

    width:90%;

    max-width:600px;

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



h1{

    text-align:center;

    color:#000;

    margin-bottom:30px;

}



.menu{

    list-style:none;

}



.menu li{

    margin:18px 0;

}



.menu a{

    display:block;

    text-align:center;

    padding:18px;

    background:#ffb6d5;

    color:#000;

    text-decoration:none;

    border-radius:20px;

    border:3px solid #000;

    font-weight:bold;

    font-size:20px;

    transition:.3s;

}



.menu a:hover{

    background:#000;

    color:#ffb6d5;

    transform:scale(1.05);

}



</style>


</head>


<body>


<div class="container">



<div class="logo">
📚
</div>


<h1>
Sistema Biblioteca
</h1>



<ul class="menu">


<?php foreach($lista as $item) : ?>


<li>

<?=anchor(

$item . 'Controller/index',

$item,

['class'=>'']

)?>


</li>


<?php endforeach ?>



</ul>

</div>

</body>
</html>