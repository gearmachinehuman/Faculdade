<?php include('layouts/header.php'); ?>

<?php
// Carrega o XML
$signos = simplexml_load_file("signos.xml");

if (!$signos) {
    echo "<div class='container mt-4'><div class='alert alert-danger'>Erro ao carregar XML.</div></div>";
    exit;
}

$data = $_POST['data_nascimento']; // formato YYYY-MM-DD

// Converte para dia e mês
list($ano, $mes, $dia) = explode("-", $data);
$dataUsuario = $dia . "/" . $mes;

function converterData($data) {
    list($dia, $mes) = explode("/", $data);
    return mktime(0, 0, 0, (int)$mes, (int)$dia);
}

$dataUserTime = converterData($dataUsuario);
$signoEncontrado = "Não encontrado";

foreach ($signos->signo as $s) {
    $inicio = converterData((string)$s->dataInicio);
    $fim    = converterData((string)$s->dataFim);

    if ($inicio <= $fim) {
        if ($dataUserTime >= $inicio && $dataUserTime <= $fim) {
            $signoEncontrado = $s->signoNome;
            break;
        }
    } else {
        if ($dataUserTime >= $inicio || $dataUserTime <= $fim) {
            $signoEncontrado = $s->signoNome;
            break;
        }
    }
}
?>

<div class="container mt-5">
    <div class="result-box">
        <h2>Seu signo é:</h2>
        <h1><?php echo $signoEncontrado; ?></h1>

        <a href="index.php" class="btn btn-back text-white">Voltar</a>
    </div>
</div>

</body>
</html>