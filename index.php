<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <!--link bootstrap --> 
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">    <!--link js bootstrap --> 


<?php
$mahasiswa = [
["Sukisno", "2004030006", "Teknik Informatika", "islam", "sukisno@unis.ac.id"],
["Taufik Hudaya", "2004030005", "Teknik Informatika", "islam", "th@unis.ac.id"],
["Irsan Novianto", "2004030002", "Teknik Informatika", "islam", "irsan@unis.ac.id"]
];
?>
</head>
<body>
    <div class="table-responsive"> 
 <table class="table table-striped table-hover table-sm">  <thead> 
 <tr> 
 <th scope="col">No</th> 
 <th scope="col">Nim</th> 
 <th scope="col">Nama</th> 
 <th scope="col">Opsi</th> 
 </tr> 
 </thead> 
 <tbody> 
 <!-- sisipkan no berurut --> 
  <?php for ($i = 1; $i <= count($mahasiswa); $i++) : ?>  
    <?php foreach ($mahasiswa as $mhs) : ?>
<tr>
 <th scope="row"> <?= $i++; ?> </th> 
 <td> <?= $mhs[1]; ?> </td> 
 <td> <?= $mhs[0]; ?> </td> 
  <td>
 <a href="detail.php?nama=<?= $mhs[0]; ?>&nim=<?= $mhs[1]; ?>&jurusan=<?= $mhs[2]; ?>&agama=<?= $mhs[3]; ?>&email=<?=  $mhs[4]; ?>"><<i class="bi bi-person-lines-fill"></i></a> 
</td>
 </tr>
<?php endforeach; ?>
<?php endfor; ?>

 <!-- sisipkan perulangan -->
 


 <!-- endforeach --> 
 <!—endfor --> 
 </tbody> 
 </table> 
 </div> 

    <!-- copy array mahasiswa --> 
<div class="container"> 
<h1>Latihan 1</h1> 
<!-- copy tabel --> 
<div>

    <?php
// $_GET["nama"] = "Sukisno";
// $_GET["nim"] = 2104030006; //menambahkan data nim
// var_dump($_GET);
?>

<?php 
// var_dump($_GET); 
// ?>


</body>
</html>