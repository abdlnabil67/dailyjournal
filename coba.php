<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
<h1>Coba PHP</h1>

<?php echo "Hello world!";

$umur = 19;

$nama_depan =  "Abdul";

echo $umur;
echo $nama_depan;
?>

<hr>

<?= "<br>Teks ini dengan PHP tanpa echo"; ?>

<h1>Variable</h1>
    <?php
    $nama = "Nabil";
    $tinggi_badan = 163;

    echo "Nama saya " . $nama . " dan tinggi badan saya : " . $tinggi_badan . " cm<br>";

    $mahasiswa = array("Abdul", "Nabil", "Argyatama");

    echo "Array mahasiswa ketiga adalah " . $mahasiswa[2] . "<br>";

    $data12 = array('satu' => 3, 'dua' => 6);

    echo "datanya " . $data12['satu'];
    ?>

<h2>Form Login</h2>
    <form method="post">
        Username : <input type="text" name="user"><br>
        Password : <input type="password" name="pass"><br>
        <input type="submit" value="login">
    </form>

    <?php
    $username = "admin";
    $password = "123";

    if($_SERVER['REQUEST_METHOD'] == "POST"){
        if($_POST['user'] == $username AND $_POST['pass'] == $password){
            echo '<span style="color:green;">' . $_POST['user'] . ' Berhasil Login</span>';
        }else{
            echo '<span style="color:red;">User ' . $_POST['user'] . ' Gagal Login</span>';
        }
    }
    ?>


<p>Selesai</p>

</body>
</html>