<?php 
include"./layout/header.php";

?>


<div class="col-lg-4 mx-auto mt-5">
  <div class="card">
  <div class="card header">add todos</div>
  <div class="card_body">
      <form action="./controller/AddToDoController.php" method="POST">
<br>
        <div class="form-group">
            <input value="<?= $_SESSION["unsend_data"] ["TITLE"]?? null ?>" name="TITLE" type="text" placeholder="title" class="form-control">
            <span class="text-danger"><?= $_SESSION["from_errors"] ['title_error'] ?? null ?></span>
        </div>
<br>
        <div class="form-group">
            <textarea  value="<?= $_SESSION["unsend_data"] ["DESCRIPTION"]?? null ?>" name="DESCRIPTION" class="form-control" placeholder="discription"></textarea>
            <span class="text-danger"><?= $_SESSION["from_errors"] ['description_error'] ?? null ?></span>
        </div>

        <div class="form-group">
          <label for="">deadline</label> <br>
            <input  value="<?= $_SESSION["unsend_data"] ["DATE"]?? null ?>" name="DATE" type="date" class="form-control">
            <span class="text-danger"><?= $_SESSION["from_errors"] ['date_error'] ?? null ?></span>
        </div>

        <div>
          <button class="btn btn-primary w-100 mt-4">submit</button>
        </div>
      </form>
  </div>
</div>
</div>


<?php
include"./layout/footer.php";

SESSION_UNSET();
?>
