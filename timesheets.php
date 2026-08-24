<?php
error_reporting(0);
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
if(isset($_POST['submit']) && $_POST['submit'] == 'ADD')
{


date_default_timezone_set('Asia/Kolkata');
$created_at = date('d-m-Y');
     $employee_name = $_POST['employee_name'];
    $supervisor_name = $_POST['supervisor_name'];
    $week_from = $_POST['week_from'];
    $week_to = $_POST['week_to'];
    $date = $_POST['date'];
    $task_name = $_POST['task_name'];
    $project_name = $_POST['project_name'];
    $hrs = $_POST['hrs'];
    $overtime_hrs = $_POST['overtime_hrs'];


$sql = "INSERT INTO timesheets(date,employee_name,supervisor_name,week_from,week_to,task_name,project_name,hrs,overtime_hrs,created_at)
VALUES('$date','$employee_name','$supervisor_name','$week_from','$week_to','$task_name','$project_name','$hrs','$overtime_hrs','$created_at')";
$statement = $conn->prepare($sql);
if ($statement->execute() === TRUE)
{
$_SESSION['message']= "Inserted successfully";
header("Location: timesheets.php");
die();
}
else
{
echo"Not inserted";
}

}
elseif(isset($_POST) && $_POST['submit']=='EDIT')
{

$id = $_GET['id'];
$employee_name = $_POST['employee_name'];
$supervisor_name = $_POST['supervisor_name'];
$week_from = $_POST['week_from'];
$week_to = $_POST['week_to'];
$date = $_POST['date'];
$task_name = $_POST['task_name'];
$project_name = $_POST['project_name'];
$hrs = $_POST['hrs'];
$overtime_hrs = $_POST['overtime_hrs'];
$created_at = date('d-m-Y');


$sql = "UPDATE timesheets SET `employee_name`='$employee_name',`supervisor_name`='$supervisor_name',`week_from`='$week_from',`week_to`='$week_to',`date`='$date',`task_name`='$task_name',`project_name`='$project_name',`hrs` ='$hrs',`overtime_hrs` ='$overtime_hrs' WHERE id='$id'";
$statement = $conn->prepare($sql);
if ($statement->execute() === TRUE)
{
$_SESSION['message']= "updated successfully";
header("Location: timesheets.php");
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
header("Location: " . $_SERVER['HTTP_REFERER']);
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
    $sql = "INSERT INTO timesheets 
    (date,employee_name,supervisor_name,week_from,week_to,project_name,task_name,hrs,overtime_hrs,created_at)
    VALUES (?,?,?,?,?,?,?,?,?,?)";

    $statement = $conn->prepare($sql);

    foreach ($rows as $key => $row)
    {
        if ($key == 0) continue; // skip header

        if (empty(array_filter($row))) continue; // skip empty row

        $time_sheet_date = date('Y-m-d', strtotime($row[0]));
        $employee_name = trim($row[1]);
        $supervisor_name = trim($row[2]);
        $time_sheet_week_from = date('Y-m-d', strtotime($row[3]));
        $time_sheet_week_to = date('Y-m-d', strtotime($row[4]));
        $project_name = trim($row[5]);
        $task_name = trim($row[6]);
        $hrs = trim($row[7]);
        $overtime_hrs = trim($row[8]);
        $created_at = date('Y-m-d');

        // ✅ Execute with values (THIS IS IMPORTANT)
        if (!$statement->execute([
            $time_sheet_date,
            $employee_name,
            $supervisor_name,
            $time_sheet_week_from,
            $time_sheet_week_to,
            $project_name,
            $task_name,
            $hrs,
            $overtime_hrs,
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

<?php if(isset($action) && $action=='add') { ?>
<div class="content mt-3">
  <div class="animated fadeIn">
    <div class="row">
      <div class="col-lg-12">
        <div class="card">
          <div class="card-header d-flex justify-content-between align-items-center">
            <strong class="mx-auto">Add Timesheet</strong>
            <a href="timesheets.php" class="btn btn-info btn-sm">
                <i class="fa fa-arrow-left"></i> Back
            </a>
        </div>
          <div class="card shadow-sm">
  <div class="card-header text-white" style="background: linear-gradient(90deg,#1e73be,#17a2b8);">
    <h5 class="mb-0 text-center">Add Timesheet</h5>
  </div>

  <div class="card-body">
    <form method="post" enctype="multipart/form-data">

      <!-- Row 1 -->
      <div class="form-row mb-3">
        <div class="col-md-3">
          <label>Week From</label>
          <input type="date" name="week_from" class="form-control" required>
        </div>

        <div class="col-md-3">
          <label>Week To</label>
          <input type="date" name="week_to" class="form-control" required>
        </div>

        <div class="col-md-3">
          <label>Employee</label>
          <select name="employee_name" class="form-control" required>
            <option value="">Select</option>
            <?php $emp = $conn->query("SELECT name FROM employees WHERE role='employee'");
            while($row = $emp->fetch(PDO::FETCH_ASSOC)){ ?>
              <option value="<?= $row['name']; ?>"><?= $row['name']; ?></option>
            <?php } ?>
          </select>
        </div>

        <div class="col-md-3">
          <label>Supervisor</label>
          <input type="text" name="supervisor_name" class="form-control" required>
        </div>
      </div>

      <!-- Row 2 -->
      <div class="form-row mb-3">
        <div class="col-md-3">
          <label>Date</label>
          <input type="date" name="date" class="form-control" required>
        </div>

        <div class="col-md-3">
          <label>Project</label>
          <select name="project_name" id="project_name" class="form-control" required>
            <option value="">Select</option>
            <?php $proj = $conn->query("SELECT project_name FROM projects");
            while($row = $proj->fetch(PDO::FETCH_ASSOC)){ ?>
              <option value="<?= $row['project_name']; ?>">
                <?= $row['project_name']; ?>
              </option>
            <?php } ?>
          </select>
        </div>

        <div class="col-md-3">
          <label>Task</label>
          <select name="task_name" id="task_id" class="form-control" required>
          </select>
        </div>

        <div class="col-md-3">
          <label>Hours</label>
          <input type="text" name="hrs" class="form-control" required>
        </div>
      </div>

      <!-- Row 3 -->
      <div class="form-row mb-3">
        <div class="col-md-3">
          <label>Overtime</label>
          <input type="text" name="overtime_hrs" class="form-control" required>
        </div>
      </div>

      <!-- Buttons -->
      <div class="text-right">
        <button type="reset" class="btn btn-secondary">Reset</button>
        <button type="submit" name="submit" value="ADD" class="btn btn-primary px-4">
          Submit Timesheet
        </button>
      </div>

    </form>
  </div>
</div>
<?php }else if(isset($action) && $action=='edit')
{
$id = $_GET['id'];
$sql = "SELECT * FROM timesheets WHERE id='$id'";
$result_set =$conn->query($sql)->fetch(PDO::FETCH_ASSOC);?>
<div class="content mt-3">
	<div class="animated fadeIn">
		<div class="row">
			<div class="col-lg-12">
				<div class="card">
          <div class="card-header d-flex justify-content-between align-items-center">
            <strong class="mx-auto"></strong>
            <a href="timesheets.php" class="btn btn-info btn-sm">
                <i class="fa fa-arrow-left"></i> Back
            </a>
            </div>
					<div class="card shadow-sm">
            <div class="card-header text-white text-center"
                style="background: linear-gradient(90deg,#1e73be,#17a2b8);">
              <b>Add Timesheet</b>
            </div>

                <div class="card-body">
                  <form method="post">

                    <!-- Row 1 -->
                    <div class="form-row mb-3">

                      <div class="col-md-3">
                        <label>Week From</label>
                        <input type="date" name="week_from" class="form-control"
                              value="<?php echo $result_set['week_from'];?>" required>
                      </div>

                      <div class="col-md-3">
                        <label>Week To</label>
                        <input type="date" name="week_to" class="form-control"
                              value="<?php echo $result_set['week_to'];?>" required>
                      </div>

                      <div class="col-md-3">
                        <label>Employee</label>
                        <select name="employee_name" class="form-control" required>
                          <option value="">Select</option>
                          <?php $emp1 = $conn->query("SELECT name FROM employees WHERE role='employee'");
                          while($row1 = $emp1->fetch(PDO::FETCH_ASSOC)){ ?>
                            <option value="<?= $row1['name']?>"
                              <?= ($result_set['employee_name']==$row1['name'])?'selected':'' ?>>
                              <?= $row1['name']?>
                            </option>
                          <?php } ?>
                        </select>
                      </div>

                      <div class="col-md-3">
                        <label>Supervisor</label>
                        <input type="text" name="supervisor_name" class="form-control"
                              value="<?php echo $result_set['supervisor_name'];?>" required>
                      </div>

                    </div>

                    <!-- Row 2 -->
                    <div class="form-row mb-3">

                      <div class="col-md-3">
                        <label>Date</label>
                        <input type="date" name="date" class="form-control"
                              value="<?php echo $result_set['date'];?>">
                      </div>

                      <div class="col-md-3">
                        <label>Project</label>
                        <select name="project_name" id="project_name" class="form-control" required>
                          <option value="">Select</option>
                          <?php $emp = $conn->query("SELECT project_name FROM projects");
                          while($row = $emp->fetch(PDO::FETCH_ASSOC)){ ?>
                            <option value="<?= $row['project_name']?>"
                              <?= ($result_set['project_name']==$row['project_name'])?'selected':'' ?>>
                              <?= $row['project_name']?>
                            </option>
                          <?php } ?>
                        </select>
                      </div>

                      <div class="col-md-3">
                        <label>Task</label>
                        <select name="task_name" id="task_id" class="form-control" required>
                          <?php 
                          $selected_project = $result_set['project_name'];
                          $tasks = $conn->query("SELECT task_name FROM tasks WHERE project_name='$selected_project'");
                          while($row1 = $tasks->fetch(PDO::FETCH_ASSOC)){ ?>
                            <option value="<?= $row1['task_name']?>"
                              <?= ($result_set['task_name']==$row1['task_name'])?'selected':'' ?>>
                              <?= $row1['task_name']?>
                            </option>
                          <?php } ?>
                        </select>
                      </div>

                      <div class="col-md-3">
                        <label>Hours</label>
                        <input type="text" name="hrs" class="form-control"
                              value="<?php echo $result_set['hrs'];?>" required>
                      </div>

                    </div>

                    <!-- Row 3 -->
                    <div class="form-row mb-3">
                      <div class="col-md-3">
                        <label>Overtime</label>
                        <input type="text" name="overtime_hrs" class="form-control"
                              value="<?php echo $result_set['overtime_hrs'];?>" required>
                      </div>
                    </div>

                    <!-- Submit -->
                    <div class="text-right">
                      <button type="reset" class="btn btn-secondary">Reset</button>
                      <button type="submit" name="submit" value="EDIT"
                              class="btn btn-primary px-4">
                        Submit Timesheet
                      </button>
                    </div>

                  </form>
                </div>
              </div>
											
									<?php }else{?>
                                <?php
                                
                               
                                $sql = "SELECT * from timesheets ";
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
                                    <script>
                                    $('#project_name').on('change', function() {
                                      var project_name = $(this).val();
                                       $.ajax({
                                            url: 'get_tasks.php',
                                            type: 'POST',
                                            data: {project_name: project_name},
                                            success: function(response) {
                                                $('#task_id').html(response);
                                            }
                                        });
                                    });
                                    </script>
                                 