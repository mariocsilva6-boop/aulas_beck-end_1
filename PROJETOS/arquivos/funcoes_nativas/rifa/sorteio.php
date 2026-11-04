<?php
session_start();

if (!isset($_SESSION['ganhadores'])) {
    $_SESSION['ganhadores'] = [];
}

$premio = "PlayStation 5";
$rifa = "";
$inicio = $_POST['inicio'] ?? 1;
$fim = $_POST['fim'] ?? 100;

if (isset($_POST['sortear'])) {

    $inicio = (int)$inicio;
    $fim = (int)$fim;

    if ($inicio < 1 || $fim < $inicio) {
        $rifa = "Intervalo inválido!";
    } else {

        $disponiveis = [];

        for ($i = $inicio; $i <= $fim; $i++) {

            $jaGanhou = false;

            foreach ($_SESSION['ganhadores'] as $ganhador) {
                if ($ganhador['rifa'] == $i) {
                    $jaGanhou = true;
                    break;
                }
            }

            if (!$jaGanhou) {
                $disponiveis[] = $i;
            }
        }

        if (count($disponiveis) > 0) {

            $numero = $disponiveis[array_rand($disponiveis)];

            $_SESSION['ganhadores'][] = [
                'rifa' => $numero,
                'premio' => $premio
            ];

            $rifa = $numero;
        } else {
            $rifa = "Todas as rifas desse intervalo já foram sorteadas!";
        }
    }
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
            padding: 30px;
        }

        .container {
            background-color: white;
            width: 400px;
            margin: auto;
            padding: 25px;
            border-radius: 10px;
        }

        h1 {
            color: #1e3c72;
        }

        h2 {
            color: #e67e22;
        }

        input {
            padding: 8px;
            width: 80px;
            margin: 5px;
        }

        button {
            background-color: #1e3c72;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            margin-top: 10px;
        }

        button:hover {
            background-color: #2a5298;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        th,
        td {
            border: 1px solid #ccc;
            padding: 10px;
        }

        th {
            background-color: #1e3c72;
            color: white;
        }
    </style>
</head>

<body>

    <div class="container">

        <h1>Sorteio de Rifa</h1>

        <h2>Prêmio: <?php echo htmlspecialchars($premio); ?></h2>

        <form method="POST">

            <p>Escolha o intervalo das rifas:</p>

            <label>De:</label>
            <input type="number" name="inicio" min="1" value="<?php echo htmlspecialchars((string)$inicio); ?>" required>

            <label>Até:</label>
            <input type="number" name="fim" min="1" value="<?php echo htmlspecialchars((string)$fim); ?>" required>

            <br>

            <button type="submit" name="sortear">
                Sortear
            </button>

        </form>

        <?php if ($rifa !== "") { ?>
            <h2>Resultado!</h2>
            <h2>Rifa premiada: <?php echo htmlspecialchars((string)$rifa); ?></h2>
        <?php } ?>

        <hr>

        <h2>Lista de Ganhadores</h2>

        <table>
            <tr>
                <th>Rifa</th>
                <th>Prêmio</th>
            </tr>

            <?php foreach ($_SESSION['ganhadores'] as $ganhador) { ?>
                <tr>
                    <td><?php echo $ganhador['rifa']; ?></td>
                    <td><?php echo htmlspecialchars($ganhador['premio']); ?></td>
                </tr>
            <?php } ?>

        </table>

    </div>

</body>

</html>
