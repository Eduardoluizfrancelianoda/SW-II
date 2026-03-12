<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>processamento</title>
</head>
<body>
    <?php
        $nome= $_POST['nome'];
        $email= $_POST['email'];
        $idade= $_POST['idade'];
        $anoatual= date("Y");
        $anonasc = $anoatual - $idade;
        


    ?>    

        <p>O nome é: <?php echo $nome?></p>
        <p>O email é: <?php echo $email?></p>
        <p>A idade é: <?php echo $idade?></p>
        <p>o seu ano de nascimento é: <?php echo $anonasc?></p>
        
        <?php

            echo "<hr>";

            if ($idade > 18) {
                echo "<p style=color:red>maior de idade</p>";
            } else {
                echo "<p style=color:blue>menor de idade</p>";
            }


            echo "<hr>";

            echo "lista de clientes";
            echo "<ul>";
            
            for ($i=1; $i <= $idade; $i++) { 
                echo "<li> cliente $i </li>";
            }

            echo "</ul>";
            ?>
    <!-- lista de clientes
        <ul>
            <li>item 1</li>
            <li>item 2</li>
            <li>item 3</li>
        </ul> -->

</body>
</html>