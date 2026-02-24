<?php
// ================= DATA DIRI =================
$nama_lengkap   = "Shafanira Risma Mulya";
$nama_panggilan = "Shafa";
$agama          = "Islam";
$tempat_lahir  = "Kota Semarang";
$tgl_lahir      = 12;
$bln_lahir      = 01;
$thn_lahir      = 2010;
$alamat         = "Jl. Tugurejo Timur lX/76";
$gender         = "Perempuan";
$kewarganegaraan= "Indonesia";
$no_wa          = "089669470996";
$email          = "shafanira1@gmail.com";
$foto           = "foto shafa.jpg";
$motto          = "Jadi versi diriku yang lebih baik, bukan salinan orang lain";

// ================= HOBI, SKILL, FAVORIT =================
$hobi     = ["Membaca komik", "Main handball", "Tidur"];
$skills   = ["HTML", "CSS", "PHP"];
$makanan  = ["Nasi Goreng", "Bakso", "Sate"];
$minuman  = ["Air Putih", "Teh", "Jus"];

// ================= UMUR =================
$tahun_sekarang = date("2026");
$umur = $tahun_sekarang - $thn_lahir;

// ================= 10 TAHUN LAGI =================
$tahun_10 = $tahun_sekarang + 10;
$umur_10  = $umur + 10;
$cita     = "menjadi Atlet";
$rencana  = "Membanggakan orang tua dengan menjadi atlet yang membawa nama negara";

// ================= RIWAYAT PENDIDIKAN =================
$pendidikan = [
    ["tingkat"=>"SD","sekolah"=>"SDN Tambak Aji 05","mulai"=>2016,"lulus"=>2022],
    ["tingkat"=>"SMP","sekolah"=>"SMPN 31 Semarang","mulai"=>2022,"lulus"=>2025],
    ["tingkat"=>"SMK","sekolah"=>"SMKN 8 Semarang","mulai"=>2025,"lulus"=>2028],
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Biodata Siswa</title>
<style>
body{
    font-family: Arial, sans-serif;
    background: linear-gradient(120deg, #74ebd5, #9face6);
    padding: 20px;
    margin: 0;
}

.card{
    background: white;
    padding: 25px;
    border-radius: 15px;
    max-width: 900px;
    margin: auto;
    box-shadow: 0 10px 25px rgba(0,0,0,0.2);
}

h2{
    text-align: center;
    color: #2196F3;
}

h3{
    color: #4CAF50;
    border-bottom: 2px solid #e0e0e0;
    padding-bottom: 5px;
}

img{
    width: 160px;
    border-radius: 50%;
    display: block;
    margin: 15px auto;
    border: 4px solid #2196F3;
}

table{
    width: 100%;
    border-collapse: collapse;
    margin-bottom: 15px;
}

table td, table th{
    padding: 10px;
}

table tr:nth-child(even){
    background: #f5f5f5;
}

.badge{
    background: #4CAF50;
    color: white;
    padding: 6px 12px;
    border-radius: 20px;
    margin: 4px;
    display: inline-block;
    font-size: 14px;
}

ul, ol{
    margin-left: 20px;
}

.motto{
    margin-top: 15px;
    font-weight: bold;
    color: #2196F3;
    animation: jalan 12s linear infinite;
    white-space: nowrap;
}

@keyframes jalan{
    from{ transform: translateX(100%); }
    to{ transform: translateX(-100%); }
}

a{
    text-decoration: none;
    background: #2196F3;
    color: white;
    padding: 10px 15px;
    border-radius: 8px;
    margin: 5px;
    display: inline-block;
}

a:hover{
    background: #0b7dda;
}
</style>
</head>
<body>

<div class="card">
<h2 align="center">📘 BIODATA KU</h2>

<img src="foto shafa.jpeg"alt="foto shafa" class="foto'>">

<table>
<tr><td>Nama Lengkap</td><td>: <?= $nama_lengkap ?></td></tr>
<tr><td>Nama Panggilan</td><td>: <?= $nama_panggilan ?></td></tr>
<tr><td>Jenis Kelamin</td><td>: <?= $gender ?></td></tr>
<tr><td>Agama</td><td>: <?= $agama ?></td></tr>
<tr><td>TTL</td><td>: <?= "$tempat_lahir, $tgl_lahir-$bln_lahir-$thn_lahir" ?></td></tr>
<tr><td>Umur</td><td>: <?= $umur ?> Tahun</td></tr>
<tr><td>Alamat</td><td>: <?= $alamat ?></td></tr>
<tr><td>No WA</td><td>: <?= $no_wa ?></td></tr>
<tr><td>Email</td><td>: <?= $email ?></td></tr>
<tr><td>Kewarganegaraan</td><td>: <?= $kewarganegaraan ?></td></tr>
</table>

<h3>🎯 Hobi</h3>
<ol>
<?php foreach($hobi as $h): ?>
<li><?= $h ?></li>
<?php endforeach ?>
</ol>

<h3>🛠️ Skills</h3>
<?php foreach($skills as $s): ?>
<span class="badge"><?= $s ?></span>
<?php endforeach ?>

<h3>🍽️ Makanan Favorit</h3>
<ul style="list-style:square">
<?php foreach($makanan as $m): ?>
<li><?= $m ?></li>
<?php endforeach ?>
</ul>

<h3>🥤 Minuman Favorit</h3>
<ol type="A">
<?php foreach($minuman as $d): ?>
<li><?= $d ?></li>
<?php endforeach ?>
</ol>

<h3>🎓 Riwayat Pendidikan</h3>
<table border="1" width="100%">
<tr><th>Tingkat</th><th>Sekolah</th><th>Tahun Mulai</th><th>Tahun Lulus</th></tr>
<?php foreach($pendidikan as $p): ?>
<tr>
<td><?= $p['tingkat'] ?></td>
<td><?= $p['sekolah'] ?></td>
<td><?= $p['mulai'] ?></td>
<td><?= $p['lulus'] ?></td>
</tr>
<?php endforeach ?>
</table>

<h3>🚀 10 Tahun Lagi</h3>
<p>
Hai namaku <?= $nama_panggilan ?>, saat ini tahun <?= $tahun_sekarang ?> aku berumur <?= $umur ?> tahun.  
10 tahun lagi di tahun <?= $tahun_10 ?> aku berumur <?= $umur_10 ?> tahun.  
Aku ingin menjadi <?= $cita ?> dan aku akan <?= $rencana ?>.
</p>

<div class="motto"><?= $motto ?></div>
</p>
</div>


</body>
</html>

<?php
$nama_saya = "Shafanira";
?>
<body>

<div class="container">

<h2><i class="fa-solid fa-book"></i> Jadwal Pelajaran X PPLG 2</h2>

<table>
<tr>
<th>Jam</th>
<th>Waktu</th>
<th>Senin</th>
<th>Selasa</th>
<th>Rabu</th>
<th>Kamis</th>
<th>Jumat</th>
</tr>

<?php
$jam = [
["1","7:00 - 7:45"],
["2","7:45 - 8:30"],
["3","8:30 - 9:15"],
["4","9:30 - 10:15"],
["5","10:15 - 11:00"],
["6","11:00 - 11:45"],
["7","12:30 - 13:15"],
["8","13:15 - 14:00"],
["9","14:00 - 14:45"],
["10","14:45 - 15:30"]
];

$mapel = [
["MTK","SJR","PABP","BNG","BIN"],
["IPAS","PPS","BJW","SNM","PGD"],
["GIM","PGD","POR","SJR","BNG"],
["MTK","BIN","IPAS","PGD","KKA"],
["INF","MTK","SJR","BNG","BIN"],
["IPAS","PGD","KKA","INF","POR"],
["MTK","SJR","PABP","BNG","BIN"],
["IPAS","PPS","BJW","SNM","PGD"],
["GIM","PGD","POR","SJR","BNG"],
["MTK","BIN","IPAS","PGD","KKA"]
];

for($i=0;$i<10;$i++){
echo "<tr>
<td>".$jam[$i][0]."</td>
<td>".$jam[$i][1]."</td>
<td>".$mapel[$i][0]."</td>
<td>".$mapel[$i][1]."</td>
<td>".$mapel[$i][2]."</td>
<td>".$mapel[$i][3]."</td>
<td>".$mapel[$i][4]."</td>
</tr>";
}
?>

</table>


<h2><i class="fa-solid fa-broom"></i> Jadwal Piket</h2>

<table>
<tr>
<th>Hari</th>
<th>Nama Petugas</th>
</tr>

<tr>
<td>Senin</td>
<td>Cindy, Rasya, Yusuf, Habibi, Tsabita, Naila, Kartika</td>
</tr>

<tr>
<td>Selasa</td>
<td>Keisha, Nail, Wahyu, 
<span class="higlight">Shafanira</span>,
 Aurora, Sila, Syauqi
</td>
</tr>

<tr>
<td>Rabu</td>
<td>
Anin, Shifa, Tania,Dzaky, Vino, Fasya, Eka</td>
</tr>

<tr>
<td>Kamis</td>
<td>Aida, Ibnu, Maharani, Tegar, Alya, Denia, Ravid</td>
</tr>

<tr>
<td>Jumat</td>
<td>Aqila, Raka, Rahyan, Alais, Gendhis, Cloudya, Aziz</td>
</tr>

</table>

</div>

</body>
</html>
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Jadwal Pelajaran & Piket</title>
<style>
body{
    font-family:Arial;
    background:linear-gradient(120deg,#74ebd5,#9face6);
    padding:20px;
}
.menu{
    text-align:center;
    margin-bottom:20px;
}
.menu a{
    text-decoration:none;
    background:#2196F3;
    color:white;
    padding:10px 15px;
    border-radius:8px;
    margin:5px;
    display:inline-block;
}
.card{
    background:white;
    padding:20px;
    border-radius:15px;
    margin:20px auto;
    max-width:1000px;
    box-shadow:0 10px 25px rgba(0,0,0,.2);
}
table{
    width:100%;
    border-collapse:collapse;
}
th,td{
    border:1px solid #ccc;
    padding:10px;
    text-align:center;
}
th{
    background:#2196F3;
    color:white;
}
tr:nth-child(even){
    background:#f2f2f2;
}
.highlight{
    background:#4CAF50;
    color:white;
    font-weight:bold;
    padding:5px 10px;
    border-radius:10px;
}
.back{
    display:inline-block;
    margin-top:15px;
    background:#ff5722;
    color:white;
    padding:10px 15px;
    border-radius:8px;
    text-decoration:none;
}
</style>
</head>
</html>