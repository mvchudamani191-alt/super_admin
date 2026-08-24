<?php
error_reporting(1);
require_once('lib/config.php');
require 'vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\IOFactory;
if(isset($_SESSION['sadmin_id']) =='')
 {
    header("Location:login.php");
  
 }
 else{
include('includes/header.php');
extract($_POST);
extract($_GET);
if(isset($_POST) && $_POST['submit']=='ADD')
{

extract($_GET);
extract($_POST);
date_default_timezone_set('Asia/Kolkata');
$created_at = date('d-m-Y');

$id_proof = $_FILES['id_proof']['name'];
$image  = basename($_FILES['id_proof']['name']);
$file_size = $_FILES['id_proof']['size'];
$file_tmp  = $_FILES['id_proof']['tmp_name'];
$file_ext= pathinfo($id_proof, PATHINFO_EXTENSION);
$extension  = array("jpeg","jpg","png");
$id_proof= time()."_".$id_proof;
move_uploaded_file($file_tmp,"../uploads/".$id_proof);


$sql = "INSERT INTO projects(project_name,employee_no,start_date,end_date,total_manhours,created_at)
VALUES('$project_name','$employee_no','$start_date','$end_date','$total_manhours','$created_at')";
$statement = $conn->prepare($sql);
if ($statement->execute() === TRUE)
{
  $project_id = $conn->lastInsertId();
  $sql = "SELECT project_name FROM projects WHERE id = ?";
  $stmt = $conn->prepare($sql);
  $stmt->execute([$project_id]);
  $row = $stmt->fetch(PDO::FETCH_ASSOC);
  $project_name = $row['project_name'];
  // $total_manhours = $row['total_manhours'];
  // $start_date = $row['start_date'];
  // $end_date = $row['end_date'];
  $created_at = date('d-m-Y');
  $taskArray = preg_split("/[\r\n,]+/", $tasks);

        foreach($taskArray as $task)
        {
            $cleanTask = trim($task);

            if(!empty($cleanTask))
            {
                $task_sql = "INSERT INTO tasks(project_name, task_name,total_hrs,start_date,end_date,created_at) 
                             VALUES('$project_name', '$cleanTask','$total_manhours','$start_date','$end_date','$created_at')";
                $conn->query($task_sql);
            }
        }

    $_SESSION['message']= "Inserted successfully";
    header("Location:projects.php");
    die();
}
else
{
echo"Not inserted";
}

}
elseif(isset($_POST) && $_POST['submit']=='EDIT')
{
extract($_POST);
extract($_GET);
$name = $_POST['name'];
$password = $_POST['password'];
$phone = $_POST['phone'];
$email = $_POST['email'];
$role = $_POST['role'];
$created_at = date('d-m-Y');
//image1
$image = $_FILES['image']['name'];
$image  = basename($_FILES['image']['name']);
$file_size = $_FILES['image']['size'];
$file_tmp  = $_FILES['image']['tmp_name'];
$file_ext= pathinfo($image, PATHINFO_EXTENSION);
$extension  = array("jpeg","jpg","png");
$image= time()."_".$image;
move_uploaded_file($file_tmp,"../uploads/".$image);
$im1='';
$image_upload1='';
if(isset($image) && $image!=='')
{
$im1 =$image;
}
if($_FILES['image']['name']=='')
{
// print_r($old_image);
$image_upload1 = $old_image1;
// echo "image_upload:$image_upload";
}else{
$image_upload1 = $im1;
// echo "im:$image_upload";
}

$sql = "UPDATE projects SET `project_name`='$project_name',`employee_no`='$employee_no',`start_date` ='$start_date',`end_date` ='$end_date',`total_manhours` ='$total_manhours' WHERE id='$id'";
$statement = $conn->prepare($sql);
if ($statement->execute() === TRUE)
{
$_SESSION['message']= "updated successfully";
header("Location:projects.php");
die();
}
else
{
echo "message";
}
}
else if($action == 'delete')
{
extract($_POST);
extract($_GET);
$id = $_GET['id'];
$sql = "DELETE FROM projects WHERE id='$id'";
$statement = $conn->prepare($sql);
if($statement->execute() == TRUE)
{
$_SESSION['message']= "Deleted sucessfully";
header("Location: projects.php");
die();
}else
{
echo "no record deleted" . $sql ."<br>";;
}
}
elseif (isset($_POST['submit']) && $_POST['submit'] == 'Tsheet')
{
    if (!isset($_FILES['excel']) || $_FILES['excel']['error'] != 0) {
        echo "File not uploaded";
        exit;
    }

    $file = $_FILES['excel']['tmp_name'];

    if (!file_exists($file)) {
        echo "File not found";
        exit;
    }

    $spreadsheet = IOFactory::load($file);
    $sheet = $spreadsheet->getActiveSheet();
    $rows = $sheet->toArray();

    // ✅ Prepare ONCE
    $sql = "INSERT INTO projects(project_name,employee_no,start_date,end_date,total_manhours,created_at)
    VALUES (?,?,?,?,?,?)";

    $statement = $conn->prepare($sql);
 
    foreach ($rows as $key => $row)
    {
      print_r($row);
        if ($key == 0) continue; // skip header

        if (empty(array_filter($row))) continue; // skip empty row

        $project_name = trim($row[0]);
        $employee_name = trim($row[1]);
        $start_date = date('Y-m-d', strtotime($row[2]));
        $end_date = date('Y-m-d', strtotime($row[3]));
        $total_manhours = trim($row[4]);
        $created_at = date('Y-m-d');

        // ✅ Execute with values (THIS IS IMPORTANT)
        if (!$statement->execute([
            $project_name,
            $employee_name,
            $start_date,
            $end_date,
            $total_manhours,
            $created_at
        ])) {
            echo "Error in row " . ($key + 1) . "<br>";
        }
    }

    // ✅ Redirect after all rows inserted
    header("Location: " . $_SERVER['PHP_SELF'] . "?success=1");
    exit;
}

?>
<style>
.password-wrapper {
    position: relative;
}

.password-wrapper input {
    padding-right: 45px;
}

.eye-icon {
    position: absolute;
    right: 15px;
    top: 50%;
    transform: translateY(-50%);
    cursor: pointer;
    font-size: 18px;
    color: #666;
}
table th {
        text-align: center;
        vertical-align: middle;
        background-color: #343a40;
        color: #fff;
        font-weight: 600;
    }

    table td {
        vertical-align: middle;
    }

    .text-center {
        text-align: center;
    }

    .action-btns a {
        margin: 2px;
    }

    select {
        padding: 4px 6px;
        border-radius: 4px;
        border: 1px solid #ccc;
    }
    #bootstrap-data-table-export {
        font-size: 13px; /* decrease overall text */
    }

    #bootstrap-data-table-export th {
        font-size: 13px;
        padding: 8px;
    }

    #bootstrap-data-table-export td {
        font-size: 12px;
        padding: 6px;
    }

    #bootstrap-data-table-export select {
        font-size: 12px;
        padding: 2px 4px;
    }

    #bootstrap-data-table-export .btn {
        font-size: 11px;
        padding: 3px 6px;
    }  
</style>
<?php
extract($_GET);
if(isset($_GET['action']))
{
$action=$_GET['action'];
}

?>

<?php if(isset($action) && $action=='add') { ?>
<div class="content mt-3">
  <div class="animated fadeIn">
    <div class="row">
      <div class="col-lg-8">
        <div class="card">
          <div class="card-header">
            
            <a href="projects.php"  style="margin-left: 90%"class="btn btn-info"><i class="fa fa-arrow-left"></i>Back</a><br><br>
            <strong>Add New Project Details </strong>
          </div>
          <div class="card-body card-block">
            <form  method="post" enctype="multipart/form-data" class="form-horizontal">
              <div class="row form-group">
                <div class="col col-md-3">
                  <label for="text-input" class=" form-control-label">Project_name</label>
                </div>
                <div class="col-12 col-md-9">
                  <input type="text" id="text-input" name="project_name" placeholder="Enter New Project" class="form-control" required=""></div>
                </div>
                <div class="row form-group">
                <div class="col col-md-3">
                  <label for="text-input" class=" form-control-label">Select Manager</label>
                </div>
                <div class="col-12 col-md-9">
                 <?php $emp = $conn->query("SELECT * FROM employees");?>
                           <select type="text" id="emp" name="employee_no" class="form-control" required>
                            <option value="">Select </option>
                            <?php while($row = $emp->fetch(PDO::FETCH_ASSOC)){?>
                              <option value="<?php echo $row['employee_no']?>" <?=(isset($result_set['employee_no']) && $result_set['employee_no'] == $row['employee_no'])? 'selected' : '' ?>><?php echo $row['name']?></option>
                            <?php }?>
                           </select>
                </div>
              </div>
              <div class="row form-group">
                  <div class="col col-md-3">
                    <label for="text-input" class=" form-control-label">Start Date</label>
                  </div>
                  <div class="col-12 col-md-9">
                    <input type="date" id="text-input" name="start_date" placeholder="Enter Email" class="form-control" required=""></div>
                  </div>
                  <div class="row form-group">
                    <div class="col col-md-3">
                      <label for="text-input" class=" form-control-label">End Date</label>
                    </div>
                    <div class="col-12 col-md-9">
                      <input type="date" id="text-input" name="end_date" placeholder="Enter Password" class="form-control" required=""></div>
                    </div>
                     <div class="row form-group">
                    <div class="col col-md-3">
                      <label for="text-input" class=" form-control-label">Task</label>
                    </div>
                    <div class="col-12 col-md-9">
                      <textarea type="text" id="text-input" name="tasks" placeholder="Enter Task1,Task2,Task3" class="form-control" ></textarea>
                      </div>
                      
                    </div>
                    <div class="row form-group">
                    <div class="col col-md-3">
                      <label for="text-input" class=" form-control-label">Total hrs</label>
                    </div>
                    <div class="col-12 col-md-9">
                      <input type="text" id="text-input" name="total_manhours" placeholder="Enter Hrs" class="form-control" required="">
                      </div>
                      
                    </div>
                    <div class="row form-group">
                        <button type="reset" class="btn btn-secondary">Reset</button>
                        <button type="submit" class="btn btn-primary" name="submit" value="ADD">Submit</button>
                      </div>
                    </form>
                  </div>
<?php }else if(isset($action) && $action=='edit')
{
$id = $_GET['id'];
$sql = "SELECT * FROM projects WHERE id='$id'";
$result_set =$conn->query($sql)->fetch(PDO::FETCH_ASSOC);?>
<div class="content mt-3">
	<div class="animated fadeIn">
		<div class="row">
			<div class="col-lg-8">
				<div class="card">
					<div class="card-header">
						
						<a href="projects.php"  style="margin-left: 90%;border-radius: 10px;"class="btn btn-info"><i class="fa fa-arrow-left"></i>Back</a><br><br>
						<strong>Employee details</strong>
					</div>
					<div class="card-body card-block">
						<form  method="post" enctype="multipart/form-data" class="form-horizontal">
							<div class="row form-group">
								<div class="col col-md-3">
									<label for="text-input" class=" form-control-label"> Project Name</label>
								</div>
								<div class="col-12 col-md-9">
									<input type="text" id="text-input" name="project_name" placeholder="Enter  Project Name" class="form-control" value="<?php echo $result_set['project_name'];?>" ></div>
								</div>
                <div class="row form-group">
                <div class="col col-md-3">
                  <label for="text-input" class=" form-control-label">Select Manager</label>
                </div>
                <div class="col-12 col-md-9">
                 <?php $emp = $conn->query("SELECT * FROM employees");?>
                           <select type="text" id="emp" name="employee_no" class="form-control" required>
                            <option value="">Select </option>
                            <?php while($row = $emp->fetch(PDO::FETCH_ASSOC)){?>
                              <option value="<?php echo $row['name']?>" <?=(isset($result_set['employee_no']) && $result_set['employee_no'] == $row['name'])? 'selected' : '' ?>><?php echo $row['name']?></option>
                            <?php }?>
                           </select>
                </div>
              </div>
							
								 <div class="row form-group">
									<div class="col col-md-3">
										<label for="text-input" class=" form-control-label">Start Date</label>
									</div>
									<div class="col-12 col-md-9">
										<input type="date" id="text-input" name="start_date"  value="<?php echo $result_set['start_date'];?>" placeholder="Enter Start date" class="form-control" ></div>
									</div>	
                   <div class="row form-group">
									<div class="col col-md-3">
										<label for="text-input" class=" form-control-label">End Date</label>
									</div>
									<div class="col-12 col-md-9">
										<input type="date" id="text-input" name="end_date"  value="<?php echo $result_set['end_date'];?>" placeholder="Enter Start date" class="form-control" ></div>
									</div>	
                  <div class="row form-group">
                    <div class="col col-md-3">
                      <label for="text-input" class=" form-control-label">Total hrs</label>
                    </div>
                    <div class="col-12 col-md-9">
                      <input type="text" id="text-input" name="total_manhours" placeholder="Enter Hrs" value="<?php echo $result_set['total_manhours'];?>" class="form-control" required="">
                      </div>
                      
                    </div>
									<div class="row form-group">
											<button type="reset" class="btn btn-secondary">Reset</button>
											<button type="submit" class="btn btn-primary" name="submit" value="EDIT">Submit</button>
										</div>
									</div>
											
											<?php }else{?>
                                <?php
                                
                               
                                $sql = "SELECT * from projects $srr";
                                $result = $conn->query($sql);
                                
                                ?>
                                <div class="content mt-3">
                                  <div class="animated fadeIn">
                                    <div class="row">
                                      <div class="col-md-12">
                                        <div class="card">
                                         
                                         <div class="card-header">
                                           <?php if(isset($_GET['success']) && $_GET['success'] == 1): ?>
                                          <div class="alert alert-success alert-dismissible fade show" role="alert">
                                            <strong>Success!</strong> Your action was completed successfully.
                                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                          </div>
                                          <?php endif; ?>
                                            <div style="display:flex; justify-content:flex-end; gap:10px; align-items:center;">

                                                <!-- <form id="" method="post" enctype="multipart/form-data" style="display:flex; gap:5px; margin:0;">
                                                    <input type="file" name="excel" id="excel" class="form-control">

                                                    <button type="submit" class="btn btn-primary" name="submit" value="Tsheet">
                                                        <i class="fa fa-upload"></i> Upload Excel
                                                    </button>
                                                </form>

                                                <a href="sheets/projects_sheet.xlsx" download 
                                                  class="btn btn-success" style="border-radius:12px;">
                                                    <i class="fa fa-download"></i> Download Excel
                                                </a> -->

                                                <!-- <a href="projects.php?action=add" 
                                                  class="btn btn-info" style="border-radius:12px;">
                                                    <i class="fa fa-plus"></i> Add New
                                                </a> -->

                                            </div>
                                           
                              </div>
                                </div>
                                <table id="bootstrap-data-table-export" class="table table-striped table-bordered">
                                  <thead >
                                                <tr>
                                                  <th>S.no</th>
                                                  <th>Project Name</th>
                                                  <th>Manager Name</th>
                                                  <th>Planned Start Date</th>
                                                  <th>Planned Finish Date</th>
                                                  <th>Total hrs</th>
                                                  <!-- <th>Project Status</th> -->
                                                  <th>Action</th>
                                                </tr>
                                              </thead>
                                              <tbody id="display">
                                              <?php $i=1; while($row = $result->fetch(PDO::FETCH_ASSOC)) { 
                                                  $get_emp ="SELECT employee_no,name,id FROM employees 
                                                            WHERE employee_no='".$row["employee_no"]."' 
                                                            OR name = '".$row["employee_no"]."'";
                                                  $get_emp_result =$conn->query($get_emp)->fetch(PDO::FETCH_ASSOC);
                                              ?>
                                              <tr>
                                                <td><?php echo $i++ ;?></td>
                                                <td><?php echo $row["project_name"];?></td>
                                                <td><?php echo $get_emp_result["name"];?></td>
                                                <td><?php echo $row["start_date"];?></td>
                                                <td><?php echo $row["end_date"];?></td>
                                                <td><?php echo $row["total_manhours"];?> Hrs</td>

                                                <!-- <td>
                                                  <select name="login_status" class="statusChange" data-id="<?php //echo $row['id'];?>">
                                                    <option value="pending" <?//= $row['project_status']=='pending'?'selected':''; ?>>Pending</option>
                                                    <option value="assigned" <?//= $row['project_status']=='assigned'?'selected':''; ?>>Assigned</option>
                                                    <option value="in_progress" <?//= $row['project_status']=='in_progress'?'selected':''; ?>>In progress</option>
                                                    <option value="completed" <?//= $row['project_status']=='completed'?'selected':''; ?>>Completed</option>
                                                    <option value="on_hold" <?//= $row['project_status']=='on_hold'?'selected':''; ?>>On hold</option>
                                                  </select>
                                                </td> -->

                                                <td>
                                                  <a class="btn btn-info btn-sm" href="projects.php?action=edit&id=<?= $row['id'];?>">
                                                    <i class="fa fa-edit"></i>
                                                  </a>
                                                  <a class="btn btn-danger btn-sm" href="projects.php?action=delete&id=<?= $row['id'];?>" onclick="return checkdelete();">
                                                    <i class="fa fa-remove"></i>
                                                  </a>
                                                </td>
                                              </tr>
                                              <?php } ?>
                                              </tbody>
                                              <tbody>
                                            </table>
                                          </div>
                                        </div>
                                      </div>
                                    </div>
                                    </div><!-- .animated -->
                                    </div><!-- content -->
                                    <?php }?>
                                    <?php }?>
                                    <script type="text/javascript">
                                    $(document).ready(function() {
                                    $('#bootstrap-data-table-export').DataTable( {
                                    dom: 'Bfrtip',
                                    buttons: [
                                    'excel'
                                    ]
                                    
                                    } );
                                    } );
                                    </script>
                                      <script>
                             
                              
                            </script>
                             <script>
                                        $("body").on("change",".statusChange",function(){
                                      
                                      var id = $(this).data('id'); //alert(id);
                                      var ld = ".update-st-"+id;     //alert(ld);
                                      var value = $(this).val(); //alert(value);
                                    // alert(value);
                                       // var r = confirm('Do you want to change the status to  '+value);
                                       //  if (r == true) {

                                       //  }
                                       swal({
                                              title: "Are you sure ?",
                                              text: "You want to change the status to "+ value,
                                              type: "warning",
                                              showCancelButton: true,
                                              confirmButtonColor: "red",
                                              confirmButtonText: "Yes",
                                             // cancelButtonText : "No",
                                              closeOnConfirm: false
                                          },
                                          function () {

                                                  
                                                $.ajax({
                                                type:"post",
                                                url:"projectstatus.php",
                                                beforeSend: function(){
                                                  $(ld).html('<div id="image" align="center"><img src="images/ajax_loader.gif" alt="" height="32" width="32"></div>');
                                                }, 
                                                 data:"id="+id+"&status="+value+"&Submit=Updatestatus",
                                                success:function(data){
                                                   swal("Nice!", "You status updated to : " + value, "success");
                                                           location.reload();

                                                          }
                                                    });
                                                    
                                          });
                                  });
                                  </script>
                                    <?php include('includes/footer.php'); ?>
                                    
                                    <script type="text/javascript">
                                    function checkdelete()
                                    {
                                    return confirm('Are you sure want to delete employee Details');
                                    }
                                    </script>
                                    <script>
                                      setTimeout(function() {
                                        let alert = document.querySelector('.alert');
                                        if (alert) {
                                          alert.style.transition = "opacity 0.5s";
                                          alert.style.opacity = "0";
                                          setTimeout(() => alert.remove(), 500);
                                        }
                                      }, 5000);
                                    </script>