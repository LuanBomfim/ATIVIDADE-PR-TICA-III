<?php
$paisBuscado = isset($_GET['pais']) ? trim($_GET['pais']) : '';

if ($paisBuscado !== '') {
    $url = "https://restcountries.com/v3.1/name/" . urlencode($paisBuscado);
} else {
    $url = "https://restcountries.com/v3.1/all";
}

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
$response = curl_exec($ch);

if (curl_errno($ch)) {
    die("Erro ao acessar a API: " . curl_error($ch));
}
curl_close($ch);

$paises = json_decode($response, true);

if (!$paises || isset($paises['status'])) {
    $erro = "Nenhum país encontrado. Tente novamente.";
    $paises = [];
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Busca de Países - RestCountries API</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f8f8f8;
            margin: 30px;
        }
        h1 {
            text-align: center;
            color: #333;
        }
        form {
            text-align: center;
            margin-bottom: 25px;
        }
        input[type="text"] {
            padding: 8px;
            width: 250px;
            border: 1px solid #aaa;
            border-radius: 5px;
        }
        button {
            padding: 8px 12px;
            background-color: #0078D7;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        .pais {
            background: white;
            border: 1px solid #ddd;
            border-radius: 10px;
            margin: 10px auto;
            padding: 15px;
            max-width: 600px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.1);
        }
        .pais img {
            width: 100px;
            border-radius: 6px;
            margin-top: 10px;
        }
        .label {
            font-weight: bold;
            color: #444;
        }
    </style>
</head>
<body>

    <h1>Informações de Países 🌎</h1>

    <form method="GET" action="">
        <input type="text" name="pais" placeholder="Digite o nome do país" value="<?= htmlspecialchars($paisBuscado) ?>">
        <button type="submit">Buscar</button>
    </form>

    <?php if (isset($erro)): ?>
        <p style="text-align:center; color:red;"><?= $erro ?></p>
    <?php endif; ?>

    <?php foreach ($paises as $pais): ?>
        <div class="pais">
            <span class="label">Nome:</span> <?= $pais['name']['common'] ?? 'N/A' ?><br>
            <span class="label">Capital:</span> <?= $pais['capital'][0] ?? 'Sem capital' ?><br>
            <span class="label">Região:</span> <?= $pais['region'] ?? 'N/A' ?><br>
            <span class="label">População:</span> <?= number_format($pais['population'] ?? 0, 0, ',', '.') ?><br>
            <span class="label">Idioma(s):</span>
            <?= isset($pais['languages']) ? implode(', ', $pais['languages']) : 'N/A' ?><br>
            <img src="<?= $pais['flags']['png'] ?? '' ?>" alt="Bandeira de <?= $pais['name']['common'] ?? '' ?>">
        </div>
    <?php endforeach; ?>

</body>
</html>
