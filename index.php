
<?php
   if(isset($_POST['submit'])){
      
      
   include_once('config.php');
      
      $nome= $_POST['nome'];
      $data_nasc = $_POST['data_nasc'];
      $data_conv = $_POST['data_conv'];
      $funcao = $_POST['funcao'];

      $result = mysqli_query($conexao, "INSERT INTO disicpulos (nome,data_nasc,data_conv,funcao) VALUES ('$nome','$data_nasc','$data_conv','$funcao')");


   }

?>


<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>teste db 3</title>
    <link rel="stylesheet" href="style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
</head>
<body>
    <style>
     *{
       margin: 0;
       padding: 0;
       box-sizing: border-box;
       font-family: "Poppins", sans-serif;
     }
     html{
      background-image:url('background.jpg');
     }
     h2{
      margin: 30px 120px;
      background-color:white;
      color: rgba(255, 194, 26, 1);
     }
     .box{
      width: 500px;
      height: 520px;
      padding: auto;
      border: solid black;
      margin: 50px auto;
      border-radius: 30px;
      box-shadow: 5px 0px 5px 1px;
      background-color: white;
     }
     form .box input{
        display: flex;
        flex-direction: column;
        justify-content: center;
        padding: 10px 20px;
        border: none;
        border-radius: 15px;
        background-color: rgb(224, 224, 224);
        width: 300px;
        margin: 5px auto;
     }
     
     .box #submit{
        color:white;
        background-color: rgba(255, 77, 77, 1);
     }


    </style>
    <form action="teste3.php" method="POST">
        
       
       <div class="box">
        <h2>Cadastro Discípulo</h2>
         <input type="text" name="nome" placeholder="Nome Completo:"> <br>
       <input type="date" name="data_nasc" id="" placeholder="Data de Nascimento:"><br>
       <input type="date" name="data_conv" id="" placeholder="Data de Conversão:"><br>
       <input type="text" name="funcao" placeholder="Função:"><br>
    

       <input type="submit" value="cadastrar" name="submit" id="submit">


       </div>
       


    </form>
    
</body>
</html>