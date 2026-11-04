<?php
$premio = "PlayStation 5";
$rifa = "";

if (isset($_POST['sortear'])) {
    $rifa = rand(1, 100);
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Sorteio de Rifa</title>

    <style>
        body {
            font-family: Arial;
            background-color: #dce6f5;
            text-align: center;
            padding: 40px;
        }

        .container {
            background-color: white;
            width: 350px;
            margin: auto;
            padding: 25px;
            border-radius: 10px;
        }

        h1 {
            color: #1e3c72;
        }

        button {
            background-color: #1e3c72;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        button:hover {
            background-color: #2a5298;
        }

        h2 {
            color: #e67e22;
        }
    </style>
</head>

<body>

<div class="container">

    <h1>Sorteio de Rifa</h1>

    <h2>Prêmio: <?php echo $premio; ?></h2>

    <form method="POST">
        <button type="submit" name="sortear">
            Sortear
        </button>
    </form>

    <?php
    if ($rifa != "") {
        echo "<h2>Resultado!</h2>";
        echo "<p>Prêmio: $premio</p>";
        echo "<h2>Rifa premiada: $rifa</h2>";
    }
    ?>

</div>

</body>
</html> 