<?php //error_reporting(0);

require_once('lib/config.php');

//print_r($_POST);
$id = $_POST['id'];
$login_status = $_POST['status'];

if($_SERVER['REQUEST_METHOD'] == 'POST') 
{
   // echo"tgt";die;
  

   echo $sql = "UPDATE employees SET `status`='$login_status' WHERE id='$id'";
                  $statement = $conn->prepare($sql);
                  
               if ($statement->execute() === TRUE)
               {
                        echo "Status updated successfully";
                         //header("Location:subservices_table.php?service_id=$service_id");
                        die();
               } 
                     
               
          else
          {
               
            echo "Not updated";
            
          }

  
}
  
  
  ?>
    