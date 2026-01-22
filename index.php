<?php

   include("function.php");

    
   $objCrudAdmin = new crudApp();

   if(isset($_POST['add-info'])){
    $return_msg = $objCrudAdmin->add_data($_POST);
   }

   $students = $objCrudAdmin->display_data();

   if(isset($_GET['status'])){
    if($_GET['status'] = 'delete'){
      $delete_id = $_GET['id'];
       $delmsg =  $objCrudAdmin->delete_data($delete_id);
    }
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

    <?php
    if(isset($delmsg)){
      echo $delmsg;

    }
    
    ?>

    <form action="" method="POST" enctype="multipart/form-data">

    <?php if(isset($return_msg )){
      echo $return_msg;
      } 
      ?>
      
        <!-- Name -->
        <div class="mb-3">
            <input type="text" name="std_name"
                class="w-full border px-3 py-2 rounded focus:outline-none focus:ring-2 focus:ring-blue-400"
                placeholder="Your Name" required>
        </div>

        <!-- Roll -->
        <div class="mb-3">
            <input type="number" name="std_roll"
            class="w-full border px-3 py-2 rounded focus:outline-none focus:ring-2 focus:ring-blue-400"
            placeholder="Roll Number" required>
        </div>

        <!-- Image -->
        <div class="mb-4">
        <input type="file" name="std_img"
            class="w-full border p-2 rounded bg-white" required>
        </div>

        <!-- Button -->
        <button name="add-info" class=" add-info w-full bg-neutral-500 text-white py-2 rounded hover:bg-blue-600">
        Add Information
        </button>

    </form>

</div>

<!-- second div for table show -->

<div class="max-w-4xl mx-auto mt-10 bg-white-300 p-4 rounded shadow-xl">

<h2 class="text-xl font-bold mb-4 text-center">Student List</h2>

<table class="w-full border border-gray-200">
  <thead class="bg-gray-100">
    <tr>
      <th class="border px-3 py-2">ID</th>
      <th class="border px-3 py-2">Name</th>
      <th class="border px-3 py-2">Roll</th>
      <th class="border px-3 py-2">Image</th>
      <th class="border px-3 py-2">Action</th>
    </tr>
  </thead>

  <?php
  while($student=mysqli_fetch_assoc($students)){

 
  ?>

  <tbody>
    <tr class="text-center">
      <td class="border p-2"><?php echo $student['id']; ?></td>
      <td class="border p-2"><?php echo $student['std_name']; ?></td>
      <td class="border p-2"><?php echo $student['std_roll']; ?></td>
       <td class="border p-2">
        <img src="upload/<?php echo $student['std_img']; ?>" class="w-12 h-12 rounded-full mx-auto">
      </td>
      <td class="border p-2 ">
        <a class="btn bg-green-500 px-3 py-1 rounded mr-2" href="edit.php?
        status=edit&&id=<?php echo $student['id']; ?>">Edit</a>
        <a class="btn bg-red-500 px-3 py-1 rounded" href="?status=delete&&id=<?php echo $student['id']; ?>">Delete</a>
        <!-- <button class="bg-red-500 text-white px-3 py-1 rounded">Delete</button> -->
      </td>
    </tr>

    <?php } ?>
  </tbody>
</table>

</div>

</body>
</html>
