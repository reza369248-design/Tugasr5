<?php
// Fungsi untuk menghitung keliling persegi
function hitungKeliling($sisi) {
    return 4 * $sisi;
}

// Fungsi untuk menghitung luas persegi
function hitungLuas($sisi) {
    return pow($sisi, 2);
}

// Mengecek jika parameter POST 'sisi' ada
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['sisi']) && is_numeric($_POST['sisi'])) {
    $sisi = $_POST['sisi'];

    // Validasi jika sisi lebih besar dari 0
    if ($sisi > 0) {
        $keliling = hitungKeliling($sisi);
        $luas = hitungLuas($sisi);
    } else {
        $error = "Sisi harus lebih besar dari 0.";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perhitungan Persegi (POST)</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Roboto', sans-serif;
            background-color: #f0f8ff;
            color: #333;
            margin: 0;
            padding: 0;
        }
        h1 {
            text-align: center;
            color: #222;
            padding: 40px 0;
            font-size: 34px;
        }
        .container {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }
        .card {
            background: #ffffff;
            padding: 30px;
            border-radius: 16px;
            box-shadow: 0 6px 14px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 420px;
            text-align: center;
        }
        .card input {
            width: 100%;
            padding: 14px;
            margin: 10px 0;
            border: 2px solid #ccc;
            border-radius: 10px;
            font-size: 16px;
            box-sizing: border-box;
        }
        .card button {
            width: 100%;
            padding: 15px;
            background-color: #ff5722;
            color: #fff;
            border: none;
            border-radius: 10px;
            font-size: 16px;
            cursor: pointer;
        }
        .card button:hover {
            background-color: #e64a19;
        }
        .card .error {
            color: red;
            font-size: 14px;
            margin-top: 10px;
        }
        .result {
            background-color: #fafafa;
            padding: 20px;
            border-radius: 10px;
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
            margin-top: 25px;
        }
        .formula code {
            display: block;
            background-color: #f4f4f4;
            padding: 10px;
            border-radius: 8px;
            font-size: 14px;
            margin: 10px 0;
        }
    </style>
</head>
<body>

<h1>Perhitungan Persegi (POST)</h1>

<div class="container">
    <div class="card">
        <form method="POST">
            <label for="sisi">Masukkan Panjang Sisi Persegi (cm):</label>
            <input type="number" id="sisi" name="sisi" step="0.01" min="0" required value="<?php echo isset($sisi) ? $sisi : ''; ?>">
            <button type="submit">Hitung</button>

            <?php if (isset($error)): ?>
                <p class="error"><?php echo $error; ?></p>
            <?php endif; ?>
        </form>

        <?php if (isset($keliling) && isset($luas)): ?>
            <div class="result">
                <h3>Hasil Perhitungan:</h3>
                <p><strong>Sisi:</strong> <?php echo $sisi; ?> cm</p>
                <p><strong>Keliling:</strong> <?php echo number_format($keliling, 2); ?> cm</p>
                <p><strong>Luas:</strong> <?php echo number_format($luas, 2); ?> cm²</p>
            </div>

            <div class="formula">
                <h4>Rumus Persegi:</h4>
                <code>
                    Keliling (K) = 4 × sisi <br>
                    Luas (L) = sisi × sisi
                </code>
            </div>
        <?php endif; ?>
    </div>
</div>

</body>
</html>
