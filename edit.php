<?php

   include("function.php");

    
   $objCrudAdmin = new crudApp();

//    if(isset($_POST['add-info'])){
//     $return_msg = $objCrudAdmin->add_data($_POST);
//    }

   $students = $objCrudAdmin->display_data();

   if(isset($_GET['status'])){
    if($_GET['status']=='edit'){
        $id = $_GET['id'];
        $return_data = $objCrudAdmin->display_data_by_id($id);
       
    }
   }
   if(isset($_POST['edit_btn'])){
   $msg = $objCrudAdmin->update_data($_POST);
}



?>


<!DOCTYPE html>
<html>
<head>
<title>CRUD APP</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>

<body>

<div class="container my-4 p-4 shadow-md bg-sky-400 w-11/12 mx-auto text-center text-3xl">
    <h2 class="mb-5 font-bold "><a href="index.php">Nabagram School Students Database</a></h2>

    <form action="" method="POST" enctype="multipart/form-data">


    <?php if(isset($msg )){
      echo $msg;
      } 
      ?>
      
        <!-- Name -->
        <div class="mb-3">
            <input type="text" name="u_std_name"
                class="w-full border px-3 py-2 rounded focus:outline-none focus:ring-2 focus:ring-blue-400"
               value="<?= isset($return_data['std_name']) ? $return_data['std_name'] : '' ?>"
              required>
        </div>

        <!-- Roll -->
        <div class="mb-3">
            <input type="number" name="u_std_roll"
            class="w-full border px-3 py-2 rounded focus:outline-none focus:ring-2 focus:ring-blue-400"
           value="<?= isset($return_data['std_roll']) ? $return_data['std_roll'] : '' ?>"
            required>
        </div>

        <!-- Image -->
        <div class="mb-4">
        <input type="file" name="u_std_img"
            class="w-full border p-2 rounded bg-white" required>
        </div>

        <!--  -->

        <input type="hidden" name="std_id" value="<?= isset($return_data['id']) ? $return_data['id'] : '' ?>"
           >

        <!-- Button -->
        <button name="edit_btn" class=" add-info w-full bg-neutral-500 text-white py-2 rounded hover:bg-blue-600">
        Update Information
        </button>

    </form>

</div>

<!-- second div for table show -->


</body>
</html>
