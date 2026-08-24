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
  include('includes/header.php'); ?>
  <?php
  extract($_POST);
  extract($_GET);
  if(isset($_POST) && $_POST['submit']=='ADD')
  {

  extract($_GET);
  extract($_POST);
  date_default_timezone_set('Asia/Kolkata');
  $created_at = date('d-m-Y');

  $sql = "INSERT INTO tasks(task_name,project_name,start_date,end_date,total_hrs,created_at)
  VALUES('$task_name','$project_name','$start_date','$end_date','$total_hrs','$created_at')";
  $statement = $conn->prepare($sql);
  if ($statement->execute() === TRUE)
  {
  $_SESSION['message']= "Inserted successfully";
  header("Location:tasks.php");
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


  $sql = "UPDATE tasks SET `task_name`='$task_name',`project_name`='$project_name',`start_date` ='$start_date',`end_date` ='$end_date',`total_hrs` ='$total_hrs' WHERE id='$id'";
  $statement = $conn->prepare($sql);
  if ($statement->execute() === TRUE)
  {
  $_SESSION['message']= "updated successfully";
  header("Location:tasks.php");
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
  $sql = "DELETE FROM tasks WHERE id='$id'";
  $statement = $conn->prepare($sql);
  if($statement->execute() == TRUE)
  {
  $_SESSION['message']= "Deleted sucessfully";
  header("Location: tasks.php");
  die();
  }else
  {
  echo "no record deleted" . $sql ."<br>";;
  }
  }
  elseif (isset($_POST['submit']) && $_POST['submit'] == 'Tsheet') {

    try {
        $conn->beginTransaction();

        $project_nm     = trim($_POST['project_name']);
        $employee_no    = trim($_POST['employee_name']);
        $start_date     = $_POST['start_date'];
        $end_date       = $_POST['end_date'];
        $total_manhours = $_POST['total_manhours'];
        $created_date   = date('Y-m-d');

        // Validate file first
        if (!isset($_FILES['excel']) || $_FILES['excel']['error'] != 0) {
            throw new Exception("File not uploaded");
        }

        $file = $_FILES['excel']['tmp_name'];

        if (!file_exists($file)) {
            throw new Exception("File not found");
        }

        // Insert project only once
        $psql = "INSERT INTO projects(project_name, employee_no, start_date, end_date, total_manhours, created_at)
                 VALUES (?, ?, ?, ?, ?, ?)";
        $projectStmt = $conn->prepare($psql);
        $projectStmt->execute([
            $project_nm,
            $employee_no,
            $start_date,
            $end_date,
            $total_manhours,
            $created_date
        ]);

        $spreadsheet = IOFactory::load($file);
        $sheet = $spreadsheet->getActiveSheet();
        $rows = $sheet->toArray();

        $sql = "INSERT INTO tasks(task_name, project_name, total_hrs, assigned_to, created_at)
                VALUES (?, ?, ?, ?, ?)";
        $taskStmt = $conn->prepare($sql);

        foreach ($rows as $key => $row) {

            if ($key == 0) continue;
            if (empty(array_filter($row))) continue;

            $task_name    = trim($row[0]);
            $total_hrs    = trim($row[1]);
            $assigned_to  = trim($row[2]);

            $taskStmt->execute([
                $task_name,
                $project_nm,
                $total_hrs,
                $assigned_to,
                $created_date
            ]);
        }

        $conn->commit();

        header("Location: " . $_SERVER['PHP_SELF'] . "?success=1");
        exit;

    } catch (Exception $e) {
        $conn->rollBack();
        echo $e->getMessage();
    }
}

  ?>
  <style>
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
            
              <a href="tasks.php"  style="margin-left: 90%"class="btn btn-info"><i class="fa fa-arrow-left"></i>Back</a><br><br>
              <strong>Add New Task Details </strong>
            </div>
            <div class="card-body card-block">
              <form  method="post" enctype="multipart/form-data" class="form-horizontal">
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
                    <label for="text-input" class=" form-control-label">Task Name</label>
                  </div>
                  <div class="col-12 col-md-9">
                    <input type="text" id="text-input" name="task_name" placeholder="Enter Task Name" class="form-control" required=""></div>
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
                        <label for="text-input" class=" form-control-label">Total hrs</label>
                      </div>
                      <div class="col-12 col-md-9">
                        <input type="text" id="text-input" name="total_hrs" placeholder="Enter Hrs" class="form-control" required="">
                        </div>
                      
                      </div>
                      <div class="row form-group">
                        <div class="col col-md-3">
                          <label for="text-input" class=" form-control-label">Assigned to</label>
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
                          <button type="reset" class="btn btn-secondary">Reset</button>
                          <button type="submit" class="btn btn-primary" name="submit" value="ADD">Submit</button>
                        </div>
                      </form>
                    </div>
  <?php }else if(isset($action) && $action=='edit')
  {
  $id = $_GET['id'];
  $sql = "SELECT * FROM tasks WHERE id='$id'";
  $result_set =$conn->query($sql)->fetch(PDO::FETCH_ASSOC);?>
  <div class="content mt-3">
  	<div class="animated fadeIn">
  		<div class="row">
  			<div class="col-lg-8">
  				<div class="card">
  					<div class="card-header">
						
  						<a href="tasks.php"  style="margin-left: 90%;border-radius: 10px;"class="btn btn-info"><i class="fa fa-arrow-left"></i>Back</a><br><br>
  						<strong>Employee details</strong>
  					</div>
  					<div class="card-body card-block">
  						<form  method="post" enctype="multipart/form-data" class="form-horizontal">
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
  									<label for="text-input" class=" form-control-label"> Task Name</label>
  								</div>
  								<div class="col-12 col-md-9">
  									<input type="text" id="text-input" name="task_name" placeholder="Enter Task Name" class="form-control" value="<?php echo $result_set['task_name'];?>" ></div>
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
                                      <input type="text" id="text-input" name="total_hrs" placeholder="Enter Hrs" value="<?php echo $result_set['total_hrs'];?>" class="form-control" required="">
                                      </div>
                                    
                                      </div>
                      <div class="row form-group">
                  <div class="col col-md-3">
                    <label for="text-input" class=" form-control-label">Select Manager</label>
                  </div>
                  <div class="col-12 col-md-9">
                   <?php $emp = $conn->query("SELECT * FROM employees ");?>
                             <select type="text" id="emp" name="assigned_to" class="form-control" required>
                              <option value="">Select </option>
                              <?php while($row = $emp->fetch(PDO::FETCH_ASSOC)){?>
                                <option value="<?php echo $row['name']?>" <?=(isset($result_set['assigned_to']) && $result_set['assigned_to'] == $row['name'])? 'selected' : '' ?>><?php echo $row['name']?></option>
                              <?php }?>
                             </select>
                  </div>
                </div>
  									<div class="row form-group">
  											<button type="reset" class="btn btn-secondary">Reset</button>
  											<button type="submit" class="btn btn-primary" name="submit" value="EDIT">Submit</button>
  										</div>
  									</div>
											
  											<?php }else{?>
                                  <?php
                                
                               
                                  $sql = "SELECT * from tasks $srr";
                                  $result = $conn->query($sql);
                                
                                  ?>
                                  <div class="content mt-3">
                                    <div class="animated fadeIn">
                                      <div class="row">
                                        <div class="col-md-12">

                                        <div class="card shadow-lg" style="border-radius:15px; overflow:hidden;">

                                            <!-- Header -->
                                            <div class="card-header text-white text-center"
                                                style="background: linear-gradient(45deg,#007bff,#17a2b8);">
                                                <strong style="font-size:18px;">Add Project and Task</strong>
                                            </div>

                                            <!-- Body -->
                                            <div class="card-body" style="background:#f4f6f9;">

                                                <form  method="post" enctype="multipart/form-data">

                                                    <!-- Row 1 -->
                                                    <div class="row">
                                                        <div class="col-md-3 mb-3">
                                                            <label class="fw-bold">Project</label>
                                                        
                                                            <input name="project_name" id="project_name"
                                                                    class="form-control shadow-sm"
                                                                    style="border-radius:8px;" required placeholder="Project Name">
                                                            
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
                                                            <label class="fw-bold">Planned Start Date </label>
                                                            <input type="date" name="start_date"
                                                                  class="form-control shadow-sm"
                                                                  style="border-radius:8px;" required>
                                                        </div>
                                                        <div class="col-md-3 mb-3">
                                                            <label class="fw-bold">Planned Finish Date</label>
                                                            <input type="date" name="end_date"
                                                                  class="form-control shadow-sm"
                                                                  style="border-radius:8px;" required>
                                                        </div>

                                                    </div>

                                                    <!-- Row 2 -->
                                                    <div class="row">

                                                        <div class="col-md-3 mb-3">
                                                            <label class="fw-bold">Man Hours</label>
                                                            <input type="text" name="total_manhours"
                                                                  class="form-control shadow-sm"
                                                                  style="border-radius:8px;" required>
                                                        </div>
                                                        <div class="col-md-3 mb-3">
                                                            <label class="fw-bold">Task list</label>
                                                            <input type="file" name="excel" id="excel"
                                                                  class="form-control shadow-sm"
                                                                  style="border-radius:8px;" required>
                                                        </div>
                                                        <div class="col-md-3 mb-3 d-flex align-items-end">
                                                          <button type="submit" name="submit" value="Tsheet"
                                                                  class="btn px-5 w-100"
                                                                  style="background:#007bff; color:white; border-radius:25px; height:38px;">
                                                              <i class="fa fa-upload"></i> Upload Excel
                                                          </button>

                                                    </div>

                                                
                                                </form>

                                            </div>
                                        </div>

                                    </div>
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

                                              
                                                  <a href="sheets/tasks_sheet.xlsx" download 
                                                    class="btn btn-success" style="border-radius:12px;">
                                                      <i class="fa fa-download"></i> Download Excel
                                                  </a>

                                                

                                              </div>
                                              </div>
                                              <table id="bootstrap-data-table-export" class="table table-striped table-bordered">
                                              <thead >
                                                  <tr>
                                                    <th>S.no</th>
                                                    <th>Project Name</th>
                                                    <th>Task Name</th>
                                                     <th>Assigned To</th>
                                                    <th>Man Hours Total hrs</th>
                                                    <!-- <th>Start Date</th>
                                                    <th>End Date</th> -->
                                                  
                                                    <th>Action</th>
                                                  </tr>
                                                </thead>
                                                <tbody id="display">
                                                  <?php $i=1; while($row = $result->fetch(PDO::FETCH_ASSOC)) { ?>
                                                  <tr>
                                                    <td><?php echo $i++ ;?></td>
                                                    <td><?php echo $row["project_name"];?></td>
                                                    <td><?php echo $row["task_name"];?></td>
                                                    <td><?php echo $row["assigned_to"];?></td>
                                                    <td><?php echo $row["total_hrs"];?> Hrs</td>
                                                    <!-- <td><?php //echo $row["start_date"];?></td>
                                                    <td><?php // echo $row["end_date"];?></td> -->
                                                  
                                                  <td> <a class="btn btn-info btn-sm" href="tasks.php?action=edit&id=<?= $row['id'];?>"><i class="fa fa-edit "></i></a>
                                                <a class="btn btn-danger btn-sm" href="tasks.php?action=delete&id=<?= $row['id'];?>"onclick="return checkdelete();"><i class="fa fa-remove"></i></a></td>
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
                                                  url:"taskstatus.php",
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