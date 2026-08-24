<?php
 
require_once('lib/config.php'); 
require_once('lib/path.php');
if (!isset($_SESSION['user_type']) || $_SESSION['user_type'] !== 'employee') {
    header("Location:login.php");
  
 }
 else{ include('includes/header.php');
if(isset($_POST['submit']) && $_POST['submit'] == 'ADD')
{
     // make sure session has name
    $supervisor_name = $_POST['supervisor_name'];
    $week_from = $_POST['week_from'];
    $week_to = $_POST['week_to'];
    $date = $_POST['date'];
    $task_name = $_POST['task_name'];
    $project_name = $_POST['project_name'];
    $hrs = $_POST['hrs'];
    $overtime_hrs = $_POST['overtime_hrs'];

    $sql = "INSERT INTO timesheets 
    (supervisor_name, week_from, week_to, date, task_name, project_name, hrs, overtime_hrs) 
    VALUES 
    (:supervisor_name, :week_from, :week_to, :date, :task_name, :project_name, :hrs, :overtime_hrs)";

    $stmt = $conn->prepare($sql);

    $stmt->execute([
        ':supervisor_name' => $supervisor_name,
        ':week_from' => $week_from,
        ':week_to' => $week_to,
        ':date' => $date,
        ':task_name' => $task_name,
        ':project_name' => $project_name,
        ':hrs' => $hrs,
        ':overtime_hrs' => $overtime_hrs
    ]);

    $_SESSION['message'] = "Added successfully";
    header("Location: edashboard.php"); // reload same page
    exit;

}
else if(isset($_POST['submit']) && $_POST['submit'] == 'EDIT')
{
   
$id = $_POST['id'];
$supervisor_name = $_POST['supervisor_name'];
$week_from = $_POST['week_from'];
$week_to = $_POST['week_to'];
$date = $_POST['date'];
$task_name = $_POST['task_name'];
$project_name = $_POST['project_name'];
$hrs = $_POST['hrs'];
$overtime_hrs = $_POST['overtime_hrs'];

$created_at = date('d-m-Y');


$sql = "UPDATE timesheets SET `supervisor_name`='$supervisor_name',`week_from`='$week_from',`week_to`='$week_to',`date`='$date',`task_name`='$task_name',`project_name`='$project_name',`hrs` ='$hrs',`overtime_hrs` ='$overtime_hrs' WHERE id='$id'";
$statement = $conn->prepare($sql);
if ($statement->execute() === TRUE)
{
$_SESSION['message']= "updated successfully";
header("Location: " . $_SERVER['HTTP_REFERER']);
die();
}
else
{
echo "message";
}
}
$action = isset($_GET['action']) ? $_GET['action'] : '';


?>
 <style>
.myTable td input{
    width: 100% !important;
    min-width: 70px;
}

.myTable td{
    vertical-align: middle;
}
</style>
<div class="content mt-3">
<div class="row">
    <div class="col-md-12">

        <div class="card shadow-sm" style="border-radius:12px; overflow:hidden;">

            <!-- Header -->
            <div class="card-header text-white text-center"
                 style="background: linear-gradient(45deg,#007bff,#17a2b8);">
                <strong style="font-size:18px;">Weekly Timesheet Sheet</strong>
            </div>

            <!-- Info Section -->
            <div style="background:#f8f9fa; padding:15px 20px;">

                <div class="row">

                    <!-- Employee -->
                    <div class="col-md-6 mb-2">
                        <i class="fa fa-user text-primary"></i>
                        <strong> Employee:</strong>
                        <span class="text-dark"><?php echo $result_set['name'];?></span>
                    </div>

                    <!-- Supervisor -->
                    <div class="col-md-6 text-md-right mb-2">
                        <i class="fa fa-user-circle text-primary"></i>
                        <strong> Supervisor:</strong>
                        <span class="text-dark">Kumar</span>
                    </div>

                    <!-- Week From -->
                    <div class="col-md-6">
                        <i class="fa fa-calendar text-primary"></i>
                        <strong> Week From:</strong>
                        <span class="text-muted"><?php echo getWeekFrom(); ?></span>
                    </div>

                    <!-- Week To -->
                    <div class="col-md-6 text-md-right">
                        <i class="fa fa-calendar-check-o text-primary"></i>
                        <strong> Week To:</strong>
                        <span class="text-muted"><?php echo getWeekTo(); ?></span>
                    </div>

                </div>

            </div>
            
          <div class="card-body card-block " id="addDiv" style="background:#f4f6f9; border-radius:0 0 12px 12px;<?php if(isset($action) && $action=='edit'){ echo 'display:none;'; } ?>">

           

        </div>
        <?php if(isset($action) && $action=='edit'){ 
            $id = $_GET['id'];
            $sql = "SELECT * FROM timesheets WHERE id='$id'";
            $result_set =$conn->query($sql)->fetch(PDO::FETCH_ASSOC);?>

        <div class="card-body card-block" id="editDiv"
     style="background:#f4f6f9; border-radius:0 0 12px 12px;
     <?php if(isset($action) && $action=='edit'){ echo 'display:block;'; } else { echo 'display:none;'; } ?>">

            <form action="edashboard.php" method="post" enctype="multipart/form-data">

                <!-- Row 1 -->
                <div class="row">

                    <div class="col-md-3 mb-3">
                        <label class="fw-bold">Week From</label>
                        <input type="date" name="week_from" class="form-control shadow-sm" value="<?php echo $result_set['week_from'];?>" required>
                   <input type="hidden" name="id" value="<?= $result_set['id']; ?>">
                    </div>

                    <div class="col-md-3 mb-3">
                        <label class="fw-bold">Week To</label>
                        <input type="date" name="week_to" class="form-control shadow-sm" value="<?php echo $result_set['week_to'];?>" required>
                    </div>

                    <div class="col-md-3 mb-3">
                        <label class="fw-bold">Supervisor</label>
                        <input type="text" name="supervisor_name" class="form-control shadow-sm" value="<?php echo $result_set['supervisor_name'];?>" required>
                    </div>

                    <div class="col-md-3 mb-3">
                        <label class="fw-bold">Date</label>
                        <input type="date" name="date" class="form-control shadow-sm" value="<?php echo $result_set['date'];?>"required>
                    </div>

                </div>

                <!-- Row 2 -->
                <div class="row mt-2">

                    <div class="col-md-3 mb-3">
                        <label class="fw-bold">Project</label>
                        <?php 
                        $emp_no = $employee_no;
                        $emp = $conn->query("SELECT project_name,id,employee_no FROM projects where employee_no='$emp_no'"); 
                        ?>
                        <select name="project_name" id="project_name_edit"  class="form-control shadow-sm" required>
                            <option value="">Select Project Name</option>
                                                <?php while($row = $emp->fetch(PDO::FETCH_ASSOC)){?>
                                                <option value="<?php echo $row['project_name']?>" <?=(isset($result_set['project_name']) && $result_set['project_name'] == $row['project_name'])? 'selected' : '' ?>><?php echo $row['project_name']?></option>
                                                <?php }?>
                        </select>
                    </div>

                    <div class="col-md-3 mb-3">
                        <label class="fw-bold">Task</label>
                        <select name="task_name" id="task_id_edit" class="form-control shadow-sm" required>
                            <option value="">Select</option>
                        </select>
                    </div>

                    <div class="col-md-3 mb-3">
                        <label class="fw-bold">Hours</label>
                        <input type="text" name="hrs" class="form-control shadow-sm" value="<?php echo $result_set['hrs'];?>" required>
                    </div>

                    <div class="col-md-3 mb-3">
                        <label class="fw-bold">Overtime</label>
                        <input type="text" name="overtime_hrs" class="form-control shadow-sm" value="<?php echo $result_set['overtime_hrs'];?>" class="form-control" required>
                    </div>

                </div>

                <!-- Submit -->
                <div class="text-center mt-4">
                    <button type="submit" name="submit" value="EDIT"
                            class="btn btn-primary px-5"
                            style="border-radius:25px; font-weight:500;">
                        <i class="fa fa-save"></i> Update Timesheet
                    </button>
                </div>

            </form>

        </div>
          	<?php }?>
            

 <?php
 $emp_id1 = $_SESSION['sadmin_id'];

$stmt = $conn->prepare("SELECT * FROM employees WHERE id = :id");
$stmt->execute([':id' => $emp_id1]);

$row4 = $stmt->fetch(PDO::FETCH_ASSOC);
$employee_name =$row4['name'];
$sql = "SELECT * from timesheets where employee_name='$employee_name'";
$result = $conn->query($sql);
?>

<div class="animated fadeIn">
    <div class="row">
        <div class="col-md-12">

            <div class="card shadow-lg" style="border-radius:12px;">

                <!-- Header -->
                <div class="card-header text-white text-center"
                     style="background: linear-gradient(45deg,#28a745,#20c997); border-radius:12px 12px 0 0;">
                    <strong style="font-size:18px;">Weekly Timesheets Details</strong>
                </div>

                <div class="card-body">
                <form method="POST">
                      <!-- BUTTONS (SAVE + ADD ROW) -->
                    <button type="button" class="btn btn-success mb-2" onclick="addRow()">
                        + Add Row
                    </button>

                    <button type="button" onclick="saveAll()" class="btn btn-primary mb-2">
                        Save All
                    </button>
                    <table id="bootstrap-data-table-export" class="table table-hover table-bordered text-center myTable">

                        <!-- Table Head -->
                        <thead style="background:#343a40; color:#fff;">
                            <tr>
                                <th>#</th>
                                <th>Supervisor</th>
                                <!-- <th>Week from</th>
                                <th>Week to</th> -->
                                <th>Date</th>
                                <th>Project</th>
                                <th>Task</th>
                                <th>Hours</th>
                                <th>OT</th>
                                <th>Total</th>
                                <th>Action</th>
                            </tr>
                        </thead>

                        <!-- Table Body -->
                        <tbody id="tableBody">

                        <!-- existing DB rows -->
                        <?php $i=1; while($row = $result->fetch(PDO::FETCH_ASSOC)) { ?>
                        <tr data-id="<?= $row['id'] ?>">

                            <td><?= $i++ ?></td>

                            <td><?= $row["supervisor_name"] ?></td>
                            <!-- <td><?//= $row["week_from"] ?> </td>
                            <td><?//= $row["week_to"] ?></td> -->
                            <td><?= $row["date"] ?></td>
                            <td><?= $row["project_name"] ?></td>
                            <td><?= $row["task_name"] ?></td>

                            <td><?= $row["hrs"] ?></td>
                            <td><?= $row["overtime_hrs"] ?></td>
                            <td><?= $row["hrs"] + $row["overtime_hrs"] ?></td>
                            <td><button type="button" class="btn btn-sm btn-danger"
                                onclick="deleteRow(<?= $row['id'] ?>, this)">
                                Delete
                            </button></td>
                            </tr>
                        <?php } ?>

                        </tbody>
                    </table>
                    <br>

               
                </form>
                </div>
            </div>

        </div>
    </div>
</div>
    

            <?php } ?> 
            <?php
$emp_id = $_SESSION['sadmin_id'];

$stmt = $conn->prepare("SELECT * FROM employees WHERE id = :id");
$stmt->execute([':id' => $emp_id]);

$row = $stmt->fetch(PDO::FETCH_ASSOC);
$emp_name =$row['name'];
// $emp = $conn->query("SELECT project_name FROM projects where employee_no='$emp_name'");
$emp = $conn->query("SELECT project_name FROM projects");

$projectOptions = '<option value="">Select Project Name</option>';

while($row = $emp->fetch(PDO::FETCH_ASSOC)){
    $projectOptions .= '<option value="'.$row['project_name'].'">'.$row['project_name'].'</option>';
}
?>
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
                            
                                $(document).ready(function(){

                                    // ADD form
                                    $('#project_name_add').on('change', function() {
                                        var project_name = $(this).val();

                                        $.post('get_tasks.php', {project_name: project_name}, function(data){
                                            $('#task_id_add').html(data);
                                        });
                                    });

                                    // EDIT form
                                    $('#project_name_edit').on('change', function() {
                                        var project_name = $(this).val();

                                        $.post('get_tasks.php', {project_name: project_name}, function(data){
                                            $('#task_id_edit').html(data);

                                            var selectedTask = "<?= $result_set['task_name'] ?? '' ?>";
                                            $('#task_id_edit').val(selectedTask);
                                        });
                                    });

                                    // trigger edit load
                                    if($('#project_name_edit').length){
                                        $('#project_name_edit').trigger('change');
                                    }

                                });
                                </script>
                                </script>
                                    <script>
                                    $(document).ready(function(){

                                        // When Edit button clicked
                                        $(".editBtn").click(function(e){
                                            e.preventDefault();

                                            $("#addDiv").hide();   // hide add form
                                            $("#editDiv").show();  // show edit form
                                        });

                                    });
                                    </script>
                                    <script>
    let serial =1;
    function addRow() {

    let tbody = document.getElementById("tableBody");

    let row = `
    <tr class="new-row">

        <td class="sno">${serial++}</td>

        <td><input type="text" name="supervisor_name[]" class="form-control"></td>

       <!-- <td><input type="date" name="week_from[]" class="form-control form-control-sm"></td>-->

        <!--<td><input type="date" name="week_to[]" class="form-control form-control-sm"></td>-->

        <td><input type="date" name="date[]" class="form-control form-control-sm"></td>

        
        <td>
        <select name="project_name[]" class="form-control form-control-sm"
            onchange="loadTasks(this)">
            <?= $projectOptions ?>
        </select>
    </td>

    <td>
        <select name="task_name[]" class="form-control form-control-sm task-dropdown">
            <option value="">Select Task</option>
        </select>
    </td>

        <td><input type="number" name="hrs[]" class="form-control form-control-sm"></td>

        <td><input type="number" name="ot[]" class="form-control form-control-sm text-center"></td>

        <td>--</td>

        <td>
            <button type="button" class="btn btn-danger btn-sm"
                onclick="this.closest('tr').remove()">X</button>
        </td>

    </tr>
    `;

    tbody.insertAdjacentHTML("beforeend", row);
}
function saveAll() {

    let rows = document.querySelectorAll(".new-row");
    let data = [];

    rows.forEach(row => {

        let supervisor = row.querySelector('[name="supervisor_name[]"]').value;

        // skip empty rows
        if (supervisor.trim() === "") return;

        data.push({
            supervisor: supervisor,
            // week_from: row.querySelector('[name="week_from[]"]').value,
            // week_to: row.querySelector('[name="week_to[]"]').value,
            date: row.querySelector('[name="date[]"]').value,
            project: row.querySelector('[name="project_name[]"]').value,
            task: row.querySelector('[name="task_name[]"]').value,
            hrs: row.querySelector('[name="hrs[]"]').value,
            ot: row.querySelector('[name="ot[]"]').value
        });
    });

    if (data.length === 0) {
        alert("No data to save");
        return;
    }

    fetch("save_bulk.php", {
        method: "POST",
        headers: {"Content-Type": "application/json"},
        body: JSON.stringify(data)
    })
    .then(() => {
        // 🚀 FORCE RELOAD (NO CONDITIONS, NO JSON)
        location.reload();
    })
    .catch(() => {
        alert("Save failed");
    });
}

function loadTasks(select) {

    let project = select.value;
    let row = select.closest("tr");

    let taskSelect = row.querySelector(".task-dropdown");

    if (!project) {
        taskSelect.innerHTML = '<option value="">Select Task</option>';
        return;
    }

    taskSelect.innerHTML = '<option>Loading...</option>';

    fetch("get_tasks.php", {
        method: "POST",
        headers: {"Content-Type": "application/x-www-form-urlencoded"},
        body: "project_name=" + encodeURIComponent(project)
    })
    .then(res => res.text())
    .then(data => {

        taskSelect.innerHTML = data;

    })
    .catch(err => {
        console.error("Task load error:", err);
        taskSelect.innerHTML = '<option>Error loading tasks</option>';
    });
}
    </script>
    <script>function deleteRow(id, btn) {

    if (!confirm("Are you sure you want to delete this record?")) {
        return;
    }

    fetch("delete_row.php", {
        method: "POST",
        headers: {"Content-Type": "application/json"},
        body: JSON.stringify({ id: id })
    })
    .then(res => res.text())
    .then(res => {

        alert(res);

        // remove row from table UI
        btn.closest("tr").remove();
    })
    .catch(err => {
        console.error("Delete error:", err);
        alert("Delete failed");
    });
}</script>
    <script>
let serial = <?= $i ?>; // last DB serial + 1
</script>

                                    <?php

                                        // Week From (today)
                                        function getWeekFrom() {
                                            return date('Y-m-d');
                                        }

                                        // Week To (after 7 days)
                                        function getWeekTo() {
                                            return date('Y-m-d', strtotime('+7 days'));
                                        }

                                        ?>
<?php include('includes/footer.php');?>