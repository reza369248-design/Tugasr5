<?php
// Fungsi untuk menghitung keliling persegi
function hitungKeliling($sisi) {
    return 4 * $sisi;
}

// Fungsi untuk menghitung luas persegi
function hitungLuas($sisi) {
    return pow($sisi, 2);
}

// Mengecek jika parameter GET 'sisi' ada
if (isset($_GET['sisi']) && is_numeric($_GET['sisi'])) {
    $sisi = $_GET['sisi'];

    // Validasi jika sisi lebih besar dari 0
    if ($sisi > 0) {
        // Hitung nilai-nilai lainnya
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
    <title>Perhitungan Persegi</title>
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
            background-color: #28a745;
            color: #fff;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            cursor: pointer;
        }
        .card button:hover {
            background-color: #218838;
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

<h1>Perhitungan Persegi</h1>

<div class="container">
    <div class="card">
        <form method="GET">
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
