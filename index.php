<?php
include_once"./layout/header.php";
include_once"./database/env.php";

$query = "SELECT * FROM `informations` WHERE 1";
$res=mysqli_query($conn,$query);
$informations=mysqli_fetch_all($res);

?>

<div class="container py-5">
    <div class="row">
<?php
    foreach($informations as $information){
?>
<div class="col-lg-4 my-2">
            <div class="card">
                <div class="card-header"><?= $information['TITLE']?? '' ?></div>
                <div class="card-body"><?= $information['DESCRIPTION']?? 'no description added' ?></div>
                <div class="card-footer">ACTIONS</div>
            </div>
        </div>

<?php 
    }
?>
   </div>
</div>      




<?php
include"./layout/footer.php";
?>
