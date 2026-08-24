<?php
error_reporting(1); 
require_once('lib/config.php'); 
require_once('lib/path.php');

if (!isset($_SESSION['user_type']) || $_SESSION['user_type'] !== 'admin') 
 {
    header("Location:login.php");
  
 }
 else{ include('includes/header.php');
 ?>
       <div class="content mt-3">
    <div class="row">
     <!-- Timesheets -->
        <div class="col-lg-3 col-md-6 mb-3">
            <div class="card text-white shadow" style="border-radius:15px; background: linear-gradient(45deg,#7a1175,#c218a3);">
                <div class="card-body text-center">
                    <i class="fa fa-clock-o mb-2" style="font-size:28px;"></i>
                    <h5>Timesheets</h5>
                    <?php $s_st = $conn->query("SELECT count(*) as st_count FROM timesheets")->fetch(PDO::FETCH_ASSOC); ?>
                    <h2><?= $s_st['st_count']; ?></h2>
                    <a href="timesheets.php" class="btn btn-light btn-sm mt-2">View</a>
                </div>
            </div>
        </div>

        <!-- Projects -->
        <div class="col-lg-3 col-md-6 mb-3">
            <div class="card text-white shadow" style="border-radius:15px; background: linear-gradient(45deg,#117A65,#1abc9c);">
                <div class="card-body text-center">
                    <i class="fa fa-folder mb-2" style="font-size:28px;"></i>
                    <h5>Projects</h5>
                    <?php $s_st = $conn->query("SELECT count(*) as st_count FROM projects")->fetch(PDO::FETCH_ASSOC); ?>
                    <h2><?= $s_st['st_count']; ?></h2>
                    <a href="projects.php" class="btn btn-light btn-sm mt-2">View</a>
                </div>
            </div>
        </div>

        <!-- Tasks -->
        <div class="col-lg-3 col-md-6 mb-3">
            <div class="card text-white shadow" style="border-radius:15px; background: linear-gradient(45deg,#737a11,#c0ca33);">
                <div class="card-body text-center">
                    <i class="fa fa-tasks mb-2" style="font-size:28px;"></i>
                    <h5>Tasks</h5>
                    <?php $s_st = $conn->query("SELECT count(*) as st_count FROM tasks")->fetch(PDO::FETCH_ASSOC); ?>
                    <h2><?= $s_st['st_count']; ?></h2>
                    <a href="tasks.php" class="btn btn-light btn-sm mt-2">View</a>
                </div>
            </div>
        </div>

        <!-- Employees -->
        <div class="col-lg-3 col-md-6 mb-3">
            <div class="card text-white shadow" style="border-radius:15px; background: linear-gradient(45deg,#2b7bc5,#4dabf7);">
                <div class="card-body text-center">
                    <i class="fa fa-users mb-2" style="font-size:28px;"></i>
                    <h5>Employees</h5>
                    <?php $s_st = $conn->query("SELECT count(*) as st_count FROM employees")->fetch(PDO::FETCH_ASSOC); ?>
                    <h2><?= $s_st['st_count']; ?></h2>
                    <a href="employees.php" class="btn btn-light btn-sm mt-2">View</a>
                </div>
            </div>
        </div>

    </div>



  <div class="row">
    <div class="col-md-12">

        <div class="card shadow-lg" style="border-radius:15px; overflow:hidden;">

            <!-- Header -->
            <div class="card-header text-white text-center"
                 style="background: linear-gradient(45deg,#007bff,#17a2b8);">
                <strong style="font-size:18px;">Add Timesheet</strong>
            </div>

            <!-- Body -->
            <div class="card-body" style="background:#f4f6f9;">

                <form action="timesheets.php" method="post" enctype="multipart/form-data">

                    <!-- Row 1 -->
                    <div class="row">

                        <div class="col-md-3 mb-3">
                            <label class="fw-bold">Week From</label>
                            <input type="date" name="week_from"
                                   class="form-control shadow-sm"
                                   style="border-radius:8px;" required>
                        </div>

                        <div class="col-md-3 mb-3">
                            <label class="fw-bold">Week To</label>
                            <input type="date" name="week_to"
                                   class="form-control shadow-sm"
                                   style="border-radius:8px;" required>
                        </div>

                        <div class="col-md-3 mb-3">
                            <label class="fw-bold">Employee</label>
                            <?php $emp = $conn->query("SELECT name,id FROM employees"); ?>
                            <select name="employee_name"
                                    class="form-control shadow-sm"
                                    style="border-radius:8px;" required>
                                <option value="">Select</option>
                                <?php while($row = $emp->fetch(PDO::FETCH_ASSOC)){ ?>
                                    <option value="<?= $row['name'] ?>"><?= $row['name'] ?></option>
                                <?php } ?>
                            </select>
                        </div>

                        <div class="col-md-3 mb-3">
                            <label class="fw-bold">Supervisor</label>
                            <input type="text" name="supervisor_name"
                                   class="form-control shadow-sm"
                                   style="border-radius:8px;" required>
                        </div>

                    </div>

                    <!-- Row 2 -->
                    <div class="row">

                        <div class="col-md-3 mb-3">
                            <label class="fw-bold">Date</label>
                            <input type="date" name="date"
                                   class="form-control shadow-sm"
                                   style="border-radius:8px;" required>
                        </div>

                        <div class="col-md-3 mb-3">
                            <label class="fw-bold">Project</label>
                            <?php $emp = $conn->query("SELECT project_name,id FROM projects"); ?>
                            <select name="project_name" id="project_name"
                                    class="form-control shadow-sm"
                                    style="border-radius:8px;" required>
                                <option value="">Select</option>
                                <?php while($row = $emp->fetch(PDO::FETCH_ASSOC)){ ?>
                                    <option value="<?= $row['project_name'] ?>"><?= $row['project_name'] ?></option>
                                <?php } ?>
                            </select>
                        </div>

                        <div class="col-md-3 mb-3">
                            <label class="fw-bold">Task</label>
                            <select name="task_name" id="task_id"
                                    class="form-control shadow-sm"
                                    style="border-radius:8px;" required>
                                <option value="">Select</option>
                            </select>
                        </div>

                        <div class="col-md-3 mb-3">
                            <label class="fw-bold">Hours</label>
                            <input type="text" name="hrs"
                                   class="form-control shadow-sm"
                                   style="border-radius:8px;" required>
                        </div>

                    </div>

                    <!-- Row 3 -->
                    <div class="row align-items-end">

                        <div class="col-md-3 mb-3">
                            <label class="fw-bold">Overtime</label>
                            <input type="text" name="overtime_hrs"
                                   class="form-control shadow-sm"
                                   style="border-radius:8px;" required>
                        </div>

                        <div class="col-md-9 text-right">
                            <button type="submit" name="submit" value="ADD"
                                    class="btn px-5"
                                    style="background:#007bff; color:white; border-radius:25px;">
                                <i class="fa fa-save"></i> Submit Timesheet
                            </button>
                        </div>

                    </div>

                </form>

            </div>
        </div>

    </div>
</div>       
            

 <?php
    $sql = "SELECT * from timesheets";
    $result = $conn->query($sql);
 ?>
 
    
        <div class="animated fadeIn">
    <div class="row">
        <div class="col-md-12">

            <div class="card shadow-lg" style="border-radius:15px; overflow:hidden;">

                <!-- Header -->
               <div class="card-header text-white text-center"
                     style="background: linear-gradient(45deg,#28a745,#20c997); border-radius:12px 12px 0 0;">
                    <strong style="font-size:18px;">Weekly Timesheets Details</strong>
                </div>

                    <!-- Add Button -->
                    <!-- <a href="timesheets.php?action=add"
                       class="btn btn-light btn-sm"
                       style="border-radius:20px;">
                        <i class="fa fa-plus"></i> Add New
                    </a> -->

                </div>

                <!-- Body -->
                <div class="card-body" style="background:#f8f9fa;">

                    <div class="table-responsive">

                        <table id="bootstrap-data-table-export"
                               class="table table-hover table-bordered text-center">

                            <!-- Table Head -->
                            <thead style="background:#343a40; color:#fff;">
                                <tr>
                                    <th>#</th>
                                    <th>Employee</th>
                                    <th>Supervisor</th>
                                    <th>Week</th>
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
                            <tbody>
                                <?php $i=1; while($row = $result->fetch(PDO::FETCH_ASSOC)) { ?>
                                <tr>

                                    <td><?= $i++ ?></td>

                                    <td><?= $row["employee_name"] ?></td>

                                    <td><?= $row["supervisor_name"] ?></td>

                                    <!-- Week combined -->
                                    <td>
                                        <?= $row["week_from"] ?><br>
                                        <small class="text-muted">to <?= $row["week_to"] ?></small>
                                    </td>

                                    <td><?= $row["date"] ?></td>

                                    <td>
                                        <span class="badge badge-info px-3 py-2">
                                            <?= $row["project_name"] ?>
                                        </span>
                                    </td>

                                    <td><?= $row["task_name"] ?></td>

                                    <!-- Hours -->
                                    <td>
                                        <span class="badge badge-primary px-3 py-2">
                                            <?= $row["hrs"] ?>h
                                        </span>
                                    </td>

                                    <!-- Overtime -->
                                    <td>
                                        <span class="badge badge-warning px-3 py-2">
                                            <?= $row["overtime_hrs"] ?>h
                                        </span>
                                    </td>

                                    <!-- Total -->
                                    <td>
                                        <span class="badge badge-success px-3 py-2">
                                            <?= $row["hrs"] + $row["overtime_hrs"] ?>h
                                        </span>
                                    </td>

                                    <!-- Action -->
                                    <td>
                                        <a class="btn btn-info btn-sm"
                                           href="timesheets.php?action=edit&id=<?= $row['id'];?>">
                                            <i class="fa fa-edit"></i>
                                        </a>

                                        <a class="btn btn-danger btn-sm"
                                           href="timesheets.php?action=delete&id=<?= $row['id'];?>"
                                           onclick="return checkdelete();">
                                            <i class="fa fa-trash"></i>
                                        </a>
                                    </td>

                                </tr>
                                <?php } ?>
                            </tbody>

                        </table>

                    </div>

                </div>
            </div>

        </div>
    </div>
</div>
    

<?php } ?> <script type="text/javascript">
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
<?php include('includes/footer.php');?>