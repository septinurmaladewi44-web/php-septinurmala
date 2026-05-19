<!DOCTYPE html>
<html>
<head>
    <title>Konversi Suhu PHP</title>

    <style>
        body{
            font-family: Arial;
            background-color: #e3f2fd;
        }

        .box{
            width: 400px;
            margin: 50px auto;
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 10px gray;
            text-align: center;
        }

        input, select{
            width: 90%;
            padding: 10px;
            margin-top: 10px;
        }

        button{
            padding: 10px 20px;
            margin-top: 15px;
            background-color: #2196f3;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        h2{
            color: #0d47a1;
        }
    </style>
</head>

<body>

<div class="box">
    <h2>Program Konversi Suhu</h2>

    <form method="POST">

        <input type="number" name="suhu" placeholder="Masukkan Suhu" required>

        <select name="konversi">
            <option value="c-f">Celcius ke Fahrenheit</option>
            <option value="f-c">Fahrenheit ke Celcius</option>
            <option value="c-k">Celcius ke Kelvin</option>
            <option value="k-c">Kelvin ke Celcius</option>
        </select>

        <br>

        <button type="submit">Hitung</button>

    </form>

    <?php

    if(isset($_POST['suhu'])){

        $suhu = $_POST['suhu'];
        $konversi = $_POST['konversi'];

        if($konversi == "c-f"){
            $hasil = ($suhu * 9/5) + 32;
            echo "<h3>Hasil : $hasil °F</h3>";
        }

        elseif($konversi == "f-c"){
            $hasil = ($suhu - 32) * 5/9;
            echo "<h3>Hasil : $hasil °C</h3>";
        }

        elseif($konversi == "c-k"){
            $hasil = $suhu + 273.15;
            echo "<h3>Hasil : $hasil K</h3>";
        }

        elseif($konversi == "k-c"){
            $hasil = $suhu - 273.15;
            echo "<h3>Hasil : $hasil °C</h3>";
        }

    }

    ?>

</div>

</body>
</html>