<?php // inicia o PHP
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $n1 = $_POST["n1"]; // recebe o valor do campo n1
    $n2 = $_POST["n2"]; // recebe o valor do campo n2
    $n3 = $_POST["n3"]; // recebe o valor do campo n3
    //Linha 3 declaro a função, recebendo 3 parâmetros
    function media($n1, $n2, $n3)
    {
        //Aqui dentro é executado os camndos da função{}
        $media = ($n1 + $n2 + $n3) / 3;
        echo"<h3> Calculo da media </h3>";
        echo"<n>  A média das notas :</n> <br>";
        echo"-------------------------<br>";
        echo"Nota 1: $n1 <br>";
        echo"Nota 2: $n2 <br>"; 
        echo "Nota 3: $n3 <br>";
        echo"-------------------------<br>";
        echo "Média é $media <br>";
    } 

    // Na linha 8, chamamos a função, passando os
    // valores dos parâmetros
    media($n1, $n2, $n3);
} else {
    echo "Nenhuma nota foi  digitada"; 
}