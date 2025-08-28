<?php
// Fungsi untuk menghitung keliling lingkaran
function hitungKeliling($jariJari) {
    return 2 * pi() * $jariJari;
}

// Fungsi untuk menghitung luas lingkaran
function hitungLuas($jariJari) {
    return pi() * pow($jariJari, 2);
}

// Fungsi untuk menghitung diameter lingkaran
function hitungDiameter($jariJari) {
    return 2 * $jariJari;
}

// Mengecek jika parameter GET 'jariJari' ada
if (isset($_GET['jariJari']) && is_numeric($_GET['jariJari'])) {
    $jariJari = $_GET['jariJari'];

    // Validasi jika jari-jari lebih besar dari 0
    if ($jariJari > 0) {
        // Hitung nilai-nilai lainnya
        $keliling = hitungKeliling($jariJari);
        $luas = hitungLuas($jariJari);
        $diameter = hitungDiameter($jariJari);
    } else {
        $error = "Jari-jari harus lebih besar dari 0.";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perhitungan Lingkaran</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Roboto', sans-serif;
            background-color: #f7f9fb;
            color: #333;
            margin: 0;
            padding: 0;
        }
        h1 {
            text-align: center;
            color: #333;
            padding: 40px 0;
            font-size: 36px;
        }
        .container {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            background-color: #f7f9fb;
        }
        .card {
            background: #ffffff;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 6px 12px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 400px;
            text-align: center;
        }
        .card input {
            width: 100%;
            padding: 15px;
            margin: 10px 0;
            border: 2px solid #ccc;
            border-radius: 8px;
            font-size: 16px;
            box-sizing: border-box;
        }
        .card button {
            width: 100%;
            padding: 15px;
            background-color: #007bff;
            color: #fff;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            cursor: pointer;
        }
        .card button:hover {
            background-color: #0056b3;
        }
        .card .error {
            color: red;
            font-size: 14px;
            margin-top: 10px;
        }
        .result {
            background-color: #f4f4f9;
            padding: 20px;
            border-radius: 8px;
            margin-top: 20px;
            text-align: left;
            border: 1px solid #ddd;
        }
        .result p {
            font-size: 18px;
            margin: 5px 0;
        }
        .formula {
            font-style: italic;
            color: #555;
            margin-top: 30px;
        }
        .formula code {
            display: block;
            background-color: #f7f7f7;
            padding: 10px;
            border-radius: 8px;
            font-size: 14px;
            margin: 10px 0;
        }
    </style>
</head>
<body>

<h1>Perhitungan Lingkaran</h1>

<div class="container">
    <div class="card">
        <form method="GET">
            <label for="jariJari">Masukkan Jari-jari Lingkaran (cm):</label>
            <input type="number" id="jariJari" name="jariJari" step="0.01" min="0" required value="<?php echo isset($jariJari) ? $jariJari : ''; ?>">
            <button type="submit">Hitung</button>

            <?php if (isset($error)): ?>
                <p class="error"><?php echo $error; ?></p>
            <?php endif; ?>
        </form>

        <?php if (isset($keliling) && isset($luas) && isset($diameter)): ?>
            <div class="result">
                <h3>Hasil Perhitungan:</h3>
                <p><strong>Jari-jari:</strong> <?php echo $jariJari; ?> cm</p>
                <p><strong>Diameter:</strong> <?php echo $diameter; ?> cm</p>
                <p><strong>Keliling:</strong> <?php echo number_format($keliling, 2); ?> cm</p>
                <p><strong>Luas:</strong> <?php echo number_format($luas, 2); ?> cm²</p>
            </div>

            <div class="formula">
                <h4>Rumus Lingkaran:</h4>
                <code>
                    Diameter (D) = 2 × r <br>
                    Keliling (K) = 2 × π × r <br>
                    Luas (L) = π × r²
                </code>
            </div>
        <?php endif; ?>
    </div>
</div>

</body>
</html>
