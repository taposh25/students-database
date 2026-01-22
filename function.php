<?php
class crudApp{
    private $conn;

    public function __construct()

    {
        # database host, database user, database pass, database name
       $dbhost = 'localhost';
       $dbuser = 'root';
       $dbpass = '';
       $dbname = 'crudapp';

       $this->conn = mysqli_connect( $dbhost, $dbuser, $dbpass, $dbname);

       if(! $this->conn){
        die("Database Connection Error !");
       }
    }

    public function add_data($data){

    $std_name = $data['std_name'];
    $std_roll = $data['std_roll'];
    $std_img = $_FILES['std_img']['name'];
    $tmp_name = $_FILES['std_img']['tmp_name'];

    $query = "INSERT INTO students(std_name, std_roll, std_img)
    VALUES('$std_name', $std_roll, '$std_img')";

    if(mysqli_query($this->conn, $query)){
        move_uploaded_file($tmp_name, "upload/".$std_img);
        return "Information Added Successfully";
    }
    }

    public function display_data(){
        $query =  "SELECT * FROM students";
        if(mysqli_query($this->conn, $query)){
            $return_data = mysqli_query($this->conn, $query);
            return $return_data;
        }
    }

    public function display_data_by_id($id){
        $query =  "SELECT * FROM students WHERE id=$id";
        if(mysqli_query($this->conn, $query)){
            $return_data = mysqli_query($this->conn, $query);
            $student_data = mysqli_fetch_assoc($return_data);
            return $student_data;

        }
    }
     public function update_data($data){
        $std_name = $data['u_std_name'];
        $std_roll = $data['u_std_roll'];
        $idno = $data['std_id'];
        $std_img = $_FILES['u_std_img']['name'];
        $tmp_name = $_FILES['u_std_img']['tmp_name'];

         move_uploaded_file($tmp_name, "upload/".$std_img);
        $query = "UPDATE students 
                  SET std_name='$std_name', std_roll='$std_roll', std_img='$std_img' 
                  WHERE id=$idno";

          if(mysqli_query($this->conn, $query)){
            return "Information Updated Successfully";
        }
     }

    //  public function delete_data($id){
    //     $catch_img = "SELECT * FROM students WHERE id=$id";
    //     $delete_std_info = mysqli_query($this->conn, $catch_img);
    //     $std_infoDle = mysqli_fetch_assoc( $delete_std_info);
    //     $deleteImg_data = $std_infoDle['std_img'];
    //     $query = "DELETE FROM students WHERE id=$id";
    //     if(mysqli_query($this->conn, $query)){
    //         unlink('upload/'.$deleteImg_data);
    //       return "Deleted Successfully";
    //     }
    //  }


    public function delete_data($id){

    // Fetch student info
    $catch_img = "SELECT * FROM students WHERE id=$id";
    $delete_std_info = mysqli_query($this->conn, $catch_img);

    if(mysqli_num_rows($delete_std_info) > 0){

        $std_infoDel = mysqli_fetch_assoc($delete_std_info);
        $deleteImg_data = $std_infoDel['std_img'];

        // Delete record
        $query = "DELETE FROM students WHERE id=$id";

        if(mysqli_query($this->conn, $query)){

            // Delete image safely
            if(!empty($deleteImg_data) && file_exists("upload/".$deleteImg_data)){
                unlink("upload/".$deleteImg_data);
            }

            return "Deleted Successfully";
        }

    } else {
        return "Record Not Found!";
    }
}

}

?>