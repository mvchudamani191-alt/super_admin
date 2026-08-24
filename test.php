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

$sql = "INSERT INTO timesheets(date,employee_name,supervisor_name,week_from,week_to,task_name,project_name,hrs,overtime_hrs,created_at)
VALUES('$date','$employee_name','$supervisor_name','$week_from','$week_to','$task_name','$project_name','$hrs','$overtime_hrs','$created_at')";
$statement = $conn->prepare($sql);
if ($statement->execute() === TRUE)
{
$_SESSION['message']= "Inserted successfully";
header("Location:timesheets.php");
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


$sql = "UPDATE timesheets SET `employee_name`='$employee_name',`supervisor_name`='$supervisor_name',`week_from`='$week_from',`week_to`='$week_to',`date`='$date',`task_name`='$task_name',`project_name`='$project_name',`hrs` ='$hrs',`overtime_hrs` ='$overtime_hrs' WHERE id='$id'";
$statement = $conn->prepare($sql);
if ($statement->execute() === TRUE)
{
$_SESSION['message']= "updated successfully";
header("Location:timesheets.php");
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
$sql = "DELETE FROM timesheets WHERE id='$id'";
$statement = $conn->prepare($sql);
if($statement->execute() == TRUE)
{
$_SESSION['message']= "Deleted sucessfully";
header("Location: timesheets.php");
die();
}else
{
echo "no record deleted" . $sql ."<br>";;
}
}
elseif(isset($_POST) && $_POST['submit']=='Tsheet')
{
    $file = $_FILES['excel']['tmp_name'];

    $spreadsheet = IOFactory::load($file);
    $sheet = $spreadsheet->getActiveSheet();
    $rows = $sheet->toArray();
    // print_r($_FILES);
    if(!file_exists($file)){
        echo "File not uploaded";
        exit;
    }

    foreach($rows as $key => $row)
    {
        if($key == 0) continue;

        $date  = trim($row[0]);
        $employee_name = trim($row[1]);
        $supervisor_name = trim($row[2]);
        $week_from = trim($row[3]);
        $week_to = trim($row[4]);
        $project_name = trim($row[5]);
        $task_name =trim($row[6]);
        $hrs =trim($row[7]);
        $overtime_hrs =trim($row[8]);
        $created_at = date('Y-m-d');
        $time_sheet_date = date('Y-m-d', strtotime(str_replace('-', '/', $date)));
        $time_sheet_week_from = date('Y-m-d', strtotime(str_replace('-', '/', $week_from)));
        $time_sheet_week_to = date('Y-m-d', strtotime(str_replace('-', '/', $week_to)));

    $sql = "INSERT INTO timesheets(date,employee_name,supervisor_name,week_from,week_to,project_name,task_name,hrs,overtime_hrs,created_at)
    VALUES('$time_sheet_date','$employee_name','$supervisor_name','$time_sheet_week_from','$time_sheet_week_to','$project_name','$task_name','$hrs','$overtime_hrs','$created_at')";
        $statement = $conn->prepare($sql);
      if ($statement->execute() === TRUE)
        {
          header("Location: ".$_SERVER['PHP_SELF']."?success=1");
          die();
        }
        else
        {
          echo"Not inserted";
        }
     
    }
    
}


?>

<?php
extract($_GET);
if(isset($_GET['action']))
{
$action=$_GET['action'];
}

?>
<style>
  #excel {
    border: 1px solid #8fd19e;
    padding: 4px;
    border-radius: 8px;
}

#excel::file-selector-button {
    background-color: #8fd19e;
    color: #000;
    border: none;
    padding: 6px 12px;
    border-radius: 6px;
    margin-right: 10px;
    cursor: pointer;
}

#excel::file-selector-button:hover {
    background-color: #7bcf8a;
}

/* Chrome support */
#excel::-webkit-file-upload-button {
    background-color: #8fd19e;
    color: #000;
    border: none;
    padding: 6px 12px;
    border-radius: 6px;
    margin-right: 10px;
    cursor: pointer;
}
</style>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<?php if(isset($action) && $action=='add') { ?>
<div class="content mt-3">
  <div class="animated fadeIn">
    <div class="row">
      <div class="col-lg-8">
        <div class="card">
          <div class="card-header">
            
            <a href="timesheets.php"  style="margin-left: 90%"class="btn btn-info"><i class="fa fa-arrow-left"></i>Back</a><br><br>
            <strong>Add Timesheet </strong>
          </div>
          <div class="card-body card-block">
            <form  method="post" enctype="multipart/form-data" class="form-horizontal">
              <div class="row form-group">
                  <div class="col col-md-3">
                    <label for="text-input" class=" form-control-label">Week From </label>
                  </div>
                  <div class="col-7 col-md-3">
                    <input type="date" id="text-input" name="week_from" placeholder="Enter Date" class="form-control" required="">
                    
                  </div>
                   <label for="text-input" class=" form-control-label" style="margin-top: 7px;">Week To</label>
                  <div class="col col-md-3">
                   
                  <input type="date" id="text-input" name="week_to" placeholder="Enter Date" class="form-control" required="">
                  </div>
                  </div>
                  <div class="row form-group">
                <div class="col col-md-3">
                  <label for="text-input" class=" form-control-label">Employee Name</label>
                </div>
                <div class="col-12 col-md-9">
                 <?php $emp = $conn->query("SELECT name,id FROM employees");?>
                           <select type="text" id="" name="employee_name" class="form-control" required>
                            <option value="">Select Employee Name</option>
                            <?php while($row = $emp->fetch(PDO::FETCH_ASSOC)){?>
                              <option value="<?php echo $row['name']?>" <?=(isset($result_set['employee_name']) && $result_set['employee_name'] == $row['name'])? 'selected' : '' ?>><?php echo $row['name']?></option>
                            <?php }?>
                           </select>
                </div>
              </div>
               <div class="row form-group">
                    <div class="col col-md-3">
                      <label for="text-input" class=" form-control-label">Supervisor Name</label>
                    </div>
                    <div class="col-12 col-md-9">
                      <input type="text" id="text-input" name="supervisor_name" placeholder="Enter Supervisor Name" class="form-control" required="">
                      </div>
                      </div>
                  
                <div class="row form-group">
                  <div class="col col-md-3">
                    <label for="text-input" class=" form-control-label">Date</label>
                  </div>
                  <div class="col-12 col-md-9">
                    <input type="date" id="text-input" name="date" placeholder="Enter Date" class="form-control" required=""></div>
                  </div>
                <div class="row form-group">
                <div class="col col-md-3">
                  <label for="text-input" class=" form-control-label">Select Project</label>
                </div>
                <div class="col-12 col-md-9">
                 <?php $emp = $conn->query("SELECT project_name,id FROM projects");?>
                           <select type="text" id="" name="project_name" class="form-control" required>
                            <option value="">Select Project Name</option>
                            <?php while($row = $emp->fetch(PDO::FETCH_ASSOC)){?>
                              <option value="<?php echo $row['project_name']?>" <?=(isset($result_set['project_name']) && $result_set['project_name'] == $row['project_name'])? 'selected' : '' ?>><?php echo $row['project_name']?></option>
                            <?php }?>
                           </select>
                </div>
              </div>
              <div class="row form-group">
                <div class="col col-md-3">
                  <label for="text-input" class=" form-control-label">Select Task</label>
                </div>
                <div class="col-12 col-md-9">
                 <?php $emp1 = $conn->query("SELECT task_name,id FROM tasks");?>
                           <select type="text" id="" name="task_name" class="form-control" required>
                            <option value="">Select Task Name</option>
                            <?php while($row1 = $emp1->fetch(PDO::FETCH_ASSOC)){?>
                              <option value="<?php echo $row1['task_name']?>" <?=(isset($result_set['task_name']) && $result_set['project_name'] == $row1['task_name'])? 'selected' : '' ?>><?php echo $row1['task_name']?></option>
                            <?php }?>
                           </select>
                </div>
              </div>
              
                    <div class="row form-group">
                    <div class="col col-md-3">
                      <label for="text-input" class=" form-control-label">Hours</label>
                    </div>
                    <div class="col-12 col-md-9">
                      <input type="text" id="text-input" name="hrs" placeholder="Enter Hours" class="form-control" required="">
                      </div>
                      </div>

                    <div class="row form-group">
                    <div class="col col-md-3">
                      <label for="text-input" class=" form-control-label">Overtime Hours</label>
                    </div>
                    <div class="col-12 col-md-9">
                      <input type="text" id="text-input" name="overtime_hrs" placeholder="Enter Overtime Hours" class="form-control" required="">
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
$sql = "SELECT * FROM timesheets WHERE id='$id'";
$result_set =$conn->query($sql)->fetch(PDO::FETCH_ASSOC);?>
<div class="content mt-3">
	<div class="animated fadeIn">
		<div class="row">
			<div class="col-lg-8">
				<div class="card">
					<div class="card-header">
						
						<a href="timesheets.php"  style="margin-left: 90%;border-radius: 10px;"class="btn btn-info"><i class="fa fa-arrow-left"></i>Back</a><br><br>
						<strong>Employee details</strong>
					</div>
					<div class="card-body card-block">
						<form  method="post" enctype="multipart/form-data" class="form-horizontal">

            <div class="row form-group">
                  <div class="col col-md-3">
                    <label for="text-input" class=" form-control-label">Week From </label>
                  </div>
                  <div class="col-7 col-md-3">
                    <input type="date" id="text-input" name="week_from" placeholder="Enter Date" class="form-control" required="" value="<?php echo $result_set['week_from'];?>">
                    
                  </div>
                   <label for="text-input" class=" form-control-label" style="margin-top: 7px;">Week To</label>
                  <div class="col col-md-3">
                   
                  <input type="date" id="text-input" name="week_to" placeholder="Enter Date" class="form-control" required="" value="<?php echo $result_set['week_to'];?>">
                  </div>
                  </div>


              
                  <div class="row form-group">
                                    <div class="col col-md-3">
                                    <label for="text-input" class=" form-control-label">Select Employee</label>
                                    </div>
                                    <div class="col-12 col-md-9">
                                    <?php $emp1 = $conn->query("SELECT id,name FROM employees");?>
                                            <select type="text" id="" name="employee_name" class="form-control" required>
                                                <option value="">Select Employee Name</option>
                                                <?php while($row1 = $emp1->fetch(PDO::FETCH_ASSOC)){?>
                                                <option value="<?php echo $row1['name']?>" <?=(isset($result_set['employee_name']) && $result_set['employee_name'] == $row1['name'])? 'selected' : '' ?>><?php echo $row1['name']?></option>
                                                <?php }?>
                                            </select>
                                    </div>
                                </div>
                                <div class="row form-group">
                    <div class="col col-md-3">
                      <label for="text-input" class=" form-control-label">Supervisor Name</label>
                    </div>
                    <div class="col-12 col-md-9">
                      <input type="text" id="text-input" name="supervisor_name" placeholder="Enter Supervisor Name" class="form-control" value="<?php echo $result_set['supervisor_name'];?>" required="">
                      </div>
                      </div>
                      <div class="row form-group">
									<div class="col col-md-3">
										<label for="text-input" class=" form-control-label"> Date</label>
									</div>
									<div class="col-12 col-md-9">
										<input type="date" id="text-input" name="date"  value="<?php echo $result_set['date'];?>" placeholder="Enter Date" class="form-control" ></div>
									</div>
							<div class="row form-group">
                                    <div class="col col-md-3">
                                    <label for="text-input" class=" form-control-label">Select Project</label>
                                    </div>
                                    <div class="col-12 col-md-9">
                                    <?php $emp = $conn->query("SELECT project_name,id FROM projects");?>
                                            <select type="text" id="" name="project_name" class="form-control" required>
                                                <option value="">Select Project Name</option>
                                                <?php while($row = $emp->fetch(PDO::FETCH_ASSOC)){?>
                                                <option value="<?php echo $row['project_name']?>" <?=(isset($result_set['project_name']) && $result_set['project_name'] == $row['project_name'])? 'selected' : '' ?>><?php echo $row['project_name']?></option>
                                                <?php }?>
                                            </select>
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <div class="col col-md-3">
                                    <label for="text-input" class=" form-control-label">Select Tasks</label>
                                    </div>
                                    <div class="col-12 col-md-9">
                                    <?php $emp1 = $conn->query("SELECT task_name,id FROM tasks");?>
                                            <select type="text" id="" name="task_name" class="form-control" required>
                                                <option value="">Select Task Name</option>
                                                <?php while($row1 = $emp1->fetch(PDO::FETCH_ASSOC)){?>
                                                <option value="<?php echo $row1['task_name']?>" <?=(isset($result_set['task_name']) && $result_set['task_name'] == $row1['task_name'])? 'selected' : '' ?>><?php echo $row1['task_name']?></option>
                                                <?php }?>
                                            </select>
                                    </div>
                                </div>
							          <div class="row form-group">
                                    <div class="col col-md-3">
                                    <label for="text-input" class=" form-control-label">Total hrs</label>
                                    </div>
                                    <div class="col-12 col-md-9">
                                    <input type="text" id="text-input" name="hrs" placeholder="Enter Hrs" value="<?php echo $result_set['hrs'];?>" class="form-control" required="">
                                    </div>
                                    
                                    </div>
                                    <div class="row form-group">
                                    <div class="col col-md-3">
                                    <label for="text-input" class=" form-control-label">Overtime Hours</label>
                                    </div>
                                    <div class="col-12 col-md-9">
                                    <input type="text" id="text-input" name="overtime_hrs" placeholder="Enter Hrs" value="<?php echo $result_set['overtime_hrs'];?>" class="form-control" required="">
                                    </div>
                                    
                                    </div>
									<div class="row form-group">
											<button type="reset" class="btn btn-secondary">Reset</button>
											<button type="submit" class="btn btn-primary" name="submit" value="EDIT">Submit</button>
										</div>
									</div>
											
									<?php }else{?>
                                <?php
                                
                               
                                $sql = "SELECT * from timesheets $srr";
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

                                                <form id="" method="post" enctype="multipart/form-data" style="display:flex; gap:5px; margin:0;">
                                                    <input type="file" name="excel" id="excel" class="form-control">

                                                    <button type="submit" class="btn btn-primary" name="submit" value="Tsheet">
                                                        <i class="fa fa-upload"></i> Upload Excel
                                                    </button>
                                                </form>

                                                <a href="sheets/timesheets_sheet.xlsx" download 
                                                  class="btn btn-success" style="border-radius:12px;">
                                                    <i class="fa fa-download"></i> Download Excel
                                                </a>

                                                <a href="timesheets.php?action=add" 
                                                  class="btn btn-info" style="border-radius:12px;">
                                                    <i class="fa fa-plus"></i> Add New
                                                </a>

                                            </div>
                                            <br>
                                            <strong class="card-title"><?php echo $state['name'];?>  Timesheets Details</strong>
                                          </div>
                                           <div class="card-body">
                                          <div class="row ">
                                             <div class="col-md-12">
                                           
                                        </div>
                                            </div>
                                            <table id="bootstrap-data-table-export" class="table table-striped table-bordered">
                                            <thead >
                                                <tr>
                                                  <th>S.no</th>
                                                  <th>Employee Name</th>
                                                  <th>Supervisor Name</th>
                                                  <th>Week From</th>
                                                  <th>Week To</th>
                                                  <th>Date</th>
                                                  <th>Project Name</th>
                                                  <th>Task Name</th>
                                                  <th>Hours</th>
                                                  <th>Overtime Hours</th>
                                                  <th>Total Worked Hours</th>
                                                  <th>Action</th>
                                                </tr>
                                              </thead>
                                              <tbody id="display">
                                                <?php $i=1; while($row = $result->fetch(PDO::FETCH_ASSOC)) { ?>
                                                <tr>
                                                  <td><?php echo $i++ ;?></td>
                                                  <td><?php echo $row["employee_name"];?></td>
                                                  <td><?php echo $row["supervisor_name"];?></td>
                                                  <td><?php echo $row["week_from"];?></td>
                                                  <td><?php echo $row["week_to"];?></td>
                                                  <td><?php echo $row["date"];?></td>
                                                  <td><?php echo $row["project_name"];?></td>
                                                  <td><?php echo $row["task_name"];?></td>
                                                  <td><?php echo $row["hrs"];?> Hrs</td>
                                                  <td><?php echo $row["overtime_hrs"];?> Hrs</td>
                                                  <td><?php echo $row["hrs"] + $row["overtime_hrs"];?> Hrs</td>
                                                <td> <a class="btn btn-info btn-sm" href="timesheets.php?action=edit&id=<?= $row['id'];?>"><i class="fa fa-edit "></i></a>
                                              <a class="btn btn-danger btn-sm" href="timesheets.php?action=delete&id=<?= $row['id'];?>"onclick="return checkdelete();"><i class="fa fa-remove"></i></a></td>
                                                </tr>
                                                <?php }?>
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
                                  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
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
                                                url:"timesheetstatus.php",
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
                                 