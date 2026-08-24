<?php
error_reporting(0); 
require_once('lib/config.php'); 
require_once('lib/path.php');

if(isset($_SESSION['sadmin_id'])=='')
 {
  header("Location:login.php");
  
 }include('includes/header.php');?>
<?php 

if($_SERVER['REQUEST_METHOD'] == 'POST')
{   
$amount = $_POST['amount'];
$created_at = date('d-m-y');

$sql = "UPDATE subscription SET `amount` ='$amount',`created_at` ='$created_at' WHERE id='1'";
$statement = $conn->prepare($sql);
if ($statement->execute() === TRUE)
    {   
        $_SESSION['message']= "updated magazinefully";
        header("Location:index.php");
        die();
    }
    else
    {
    echo "message";
    }
} 
?>
       

        <div class="content mt-3">
            <div class="col-lg-3">
            <div class="card">
                <div class="card-header" style="background-color: #117A65;color:white;text-align: center;">
                    <strong>Projects </strong>
                </div>
                  <?php 
                  $employee_no= $_SESSION['employee_no'];
                  $state = "SELECT COUNT(*) AS st_count FROM projects WHERE employee_no='$employee_no' AND project_status='assigned'";
                $s_st = $conn->query($state)->fetch(PDO::FETCH_ASSOC);?>
                <div class="card-body">
                   <ul class="list-group list-group-flush">
                                    <li class="list-group-item">
                                        <a href="mprojects.php"> <i class="fa fa-users"></i>  Projects list <span class="badge badge-primary pull-right"><?php echo $s_st['st_count'];?></span></a>
                                    </li>
                                  
                                    
                                </ul>
                </div>
            </div><!-- /# card -->
         </div>
          
        </div> <!-- .content -->
    </div><!-- /#right-panel -->
<?php include('includes/footer.php');?>