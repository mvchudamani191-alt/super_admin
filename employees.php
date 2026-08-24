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

// print_r($state_id);die;
$get_dealer = "SELECT * FROM employees WHERE phone ='$phone'";
$result = $conn->query($get_dealer)->fetch(PDO::FETCH_ASSOC);
    if($result['phone'] !='')
    {
    header("Location:employees.php?employee=alreadyexist");
    }
    
$sql = "INSERT INTO employees(employee_no,name,password,phone,image,email,role,designation,created_at)
VALUES('$employee_no','$name','$password','$phone','$image','$email','$role','$designation','$created_at')";
$statement = $conn->prepare($sql);
if ($statement->execute() === TRUE)
{
$_SESSION['message']= "Inserted successfully";
header("Location:employees.php");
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

$sql = "UPDATE employees SET `role`='$role',`name`='$name',`password` ='$password',phone ='$phone',email ='$email',`designation` ='$designation' WHERE id='$id'";
$statement = $conn->prepare($sql);
if ($statement->execute() === TRUE)
{
$_SESSION['message']= "updated successfully";
header("Location:employees.php");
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
$sql = "DELETE FROM employees WHERE id='$id'";
$statement = $conn->prepare($sql);
if($statement->execute() == TRUE)
{
$_SESSION['message']= "Deleted sucessfully";
header("Location: employees.php");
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
    $sql = "INSERT INTO employees(employee_no,name,email,password,role,designation,created_at)
    VALUES (?,?,?,?,?,?,?)";
    
    $statement = $conn->prepare($sql);

    foreach ($rows as $key => $row)
    {
     
        if ($key == 0) continue; // skip header

        if (empty(array_filter($row))) continue; // skip empty row

        $employee_no = trim($row[0]);;
        $name = trim($row[1]);
        $email = trim($row[2]);
        $password = trim($row[3]);
        // $phone = (string)trim($row[4]);
        $role = trim($row[4]);
        $designation = trim($row[5]);
        $created_at = date('Y-m-d');
       

        // ✅ Execute with values (THIS IS IMPORTANT)
        if (!$statement->execute([
           $employee_no,
            $name,
            $email,
            $password,
            $role,
            $designation,
            $created_at,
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

<?php if(isset($action) && $action=='add') { ?>
<div class="content mt-3">
  <div class="animated fadeIn">
    <div class="row">
      <div class="col-lg-8">
        <div class="card">
          <div class="card-header">
            
            <a href="employees.php"  style="margin-left: 90%"class="btn btn-info"><i class="fa fa-arrow-left"></i>Back</a><br><br>
            <strong>Add New Employee details </strong>
          </div>
          <div class="card-body card-block">
            <form  method="post" enctype="multipart/form-data" class="form-horizontal">
              <div class="row form-group">
								<div class="col col-md-3">
									<label for="text-input" class=" form-control-label"> Employee NO </label>
								</div>
								<div class="col-12 col-md-9">
									<input type="text" id="text-input" name="employee_no" placeholder="Enter UserName" class="form-control" ></div>
								</div>
              <div class="row form-group">
                <div class="col col-md-3">
                  <label for="text-input" class=" form-control-label">Employee Name</label>
                </div>
                <div class="col-12 col-md-9">
                  <input type="text" id="text-input" name="name" placeholder="Enter New employee" class="form-control" required=""></div>
                </div>
                <div class="row form-group">
                  <div class="col col-md-3">
                    <label for="text-input" class=" form-control-label">Email</label>
                  </div>
                  <div class="col-12 col-md-9">
                    <input type="text" id="text-input" name="email" placeholder="Enter Email" class="form-control" required=""></div>
                  </div>
                  
                  <div class="row form-group">
                    <div class="col col-md-3">
                      <label for="text-input" class=" form-control-label">Password</label>
                    </div>
                    <div class="col-12 col-md-9">
                      <div class="password-wrapper">
                      <input type="password" id="password" name="password" placeholder="Enter Password" class="form-control" required=""></div>
                       <span class="eye-icon" onclick="togglePassword()">👁</span>
                    </div>
                    </div>
                    <div class="row form-group">
                    <div class="col col-md-3">
                      <label for="text-input" class=" form-control-label">Role</label>
                    </div>
                    <div class="col-12 col-md-9">
                      <select type="text" id="text-input" name="role"  class="form-control" required="">
                        <optgroup label="Manager">
                          <option value="Director Finance">Director Finance</option>
                          <option value="HR Manager">HR Manager</option>
                          <option value="manager">Manager</option>
                            </optgroup>

                            <optgroup label="Team Lead">
                                <option value="Sr. Engineer">Sr. Engineer</option>
                                <option value="Sr. Civil Designer">Sr. Civil Designer</option>
                                <option value="Sr. Piping & Pipeline Designer">Sr. Piping & Pipeline Designer</option>
                                <option value="Senior Piping Designer">Senior Piping Designer</option>
                                <option value="Planning Engineer">Planning Engineer</option>
                                <option value="Electrical Design">Electrical Design</option>
                                <option value="Pipeline Design">Pipeline Design</option>
                            </optgroup>

                            <optgroup label="Admin">
                                <option value="Admin Officer">Admin Officer</option>
                            </optgroup>

                            <optgroup label="Employee">
                                <option value="Structure Engineer">Structure Engineer</option>
                                <option value="AutoCAD Draftsman">AutoCAD Draftsman</option>
                                <option value="Junior Piping Engineer">Junior Piping Engineer</option>
                                <option value="Draftsman">Draftsman</option>
                                <option value="Document Controller">Document Controller</option>
                                <option value="Junior I&C Engineer">Junior I&C Engineer</option>
                                <option value="Process Draftsman">Process Draftsman</option>
                                <option value="Office Boy">Office Boy</option>
                                <option value="Junior Engineer">Junior Engineer</option>
                                <option value="Engineer">Engineer</option>
                                <option value="Trainee Engineer">Trainee Engineer</option>
                                <option value="Mechanical Engineer">Mechanical Engineer</option>
                                <option value="Chemical Engineer">Chemical Engineer</option>
                                <option value="Civil Engineer">Civil Engineer</option>
                            </optgroup>
                        </select>
                      </div>
                    </div>
                    <div class="row form-group">
                  <div class="col col-md-3">
                    <label for="text-input" class=" form-control-label">Desigination</label>
                  </div>
                  <div class="col-12 col-md-9">
                    <input type="text" id="text-input" name="designation" placeholder="Enter designation" class="form-control" required=""></div>
                  </div>
                    <!-- <div class="row form-group">
                      <div class="col col-md-3">
                        <label for="text-input" class=" form-control-label">Phone</label>
                      </div>
                      <div class="col-12 col-md-9">
                        <input type="text" id="text-input" name="phone" maxlength="10" placeholder="Enter Phone" class="form-control" required=""></div>
                      </div> -->
                     
                      <div class="row form-group">
                        <button type="reset" class="btn btn-secondary">Reset</button>
                        <button type="submit" class="btn btn-primary" name="submit" value="ADD">Submit</button>
                      </div>
                    </form>
                  </div>
<?php }else if(isset($action) && $action=='edit')
{
$id = $_GET['id'];
$sql = "SELECT * FROM employees WHERE id='$id'";
$result_set =$conn->query($sql)->fetch(PDO::FETCH_ASSOC);?>
<div class="content mt-3">
	<div class="animated fadeIn">
		<div class="row">
			<div class="col-lg-8">
				<div class="card">
					<div class="card-header">
						
						<a href="employees.php"  style="margin-left: 90%;border-radius: 10px;"class="btn btn-info"><i class="fa fa-arrow-left"></i>Back</a><br><br>
						<strong>Employee details</strong>
					</div>
					<div class="card-body card-block">
						<form  method="post" enctype="multipart/form-data" class="form-horizontal">
							
							<div class="row form-group">
								<div class="col col-md-3">
									<label for="text-input" class=" form-control-label"> EMployee NO </label>
								</div>
								<div class="col-12 col-md-9">
									<input type="text" id="text-input" name="employee_no" placeholder="Enter UserName" class="form-control" value="<?php echo $result_set['employee_no'];?>" readonly></div>
								</div>
							  <div class="row form-group">
								<div class="col col-md-3">
									<label for="text-input" class=" form-control-label"> Name</label>
								</div>
								<div class="col-12 col-md-9">
									<input type="text" id="text-input" name="name" placeholder="Enter  Name" class="form-control" value="<?php echo $result_set['name'];?>" readonly></div>
								</div>
								<div class="row form-group">
                    <div class="col col-md-3">
                        <label for="text-input" class="form-control-label">Password</label>
                    </div>

                    <div class="col-12 col-md-9">
                        <div class="password-wrapper">
                            <input type="password"
                                  id="password"
                                  name="password"
                                  placeholder="Enter Password"
                                  class="form-control"
                                  value="<?php echo $result_set['password']; ?>">

                            <span class="eye-icon" onclick="togglePassword()">👁</span>
                        </div>
                    </div>
                </div>
							  <div class="row form-group">
								<div class="col col-md-3">
									<label for="text-input" class=" form-control-label"> Name</label>
								</div>
								<div class="col-12 col-md-9">
									<input type="text" id="text-input" name="name" placeholder="Enter  Name" class="form-control" value="<?php echo $result_set['name'];?>" readonly></div>
								</div>
								<div class="row form-group">
									<div class="col col-md-3">
										<label for="text-input" class=" form-control-label">Email</label>
									</div>
									<div class="col-12 col-md-9">
										<input type="text" id="text-input" name="email" value="<?php echo $result_set['email'];?>" placeholder="Enter Email" class="form-control" ></div>
									</div>
                  
								 <div class="row form-group">
									<div class="col col-md-3">
										<label for="text-input" class=" form-control-label">Role</label>
									</div>
									<div class="col-12 col-md-9">
										<input type="text" id="text-input" name="role" value="<?php echo $result_set['role'];?>" placeholder="Enter Email" class="form-control" ></div>
									</div>
              <div class="row form-group">
									<div class="col col-md-3">
										<label for="text-input" class=" form-control-label">Desigination</label>
									</div>
									<div class="col-12 col-md-9">
										<input type="text" id="text-input" name="designation" value="<?php echo $result_set['designation'];?>" placeholder="Enter Email" class="form-control" ></div>
									</div>
									<!-- <div class="row form-group">
									<div class="col col-md-3">
										<label for="text-input" class=" form-control-label">Phone</label>
									</div>
									<div class="col-12 col-md-9">
										<input type="text" id="text-input" name="phone" maxlengh="10" value="<?php //echo //$result_set['phone'];?>" placeholder="Enter Email" class="form-control" ></div>
									</div>	 -->
									<div class="row form-group">
													<button type="reset" class="btn btn-secondary">Reset</button>
													<button type="submit" class="btn btn-primary" name="submit" value="EDIT">Submit</button>
												</div>
											</div>
											
											<?php }else{?>
                                <?php
                                
                               
                                $sql = "SELECT * from employees ORDER BY id DESC";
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

                                                <a href="sheets/employees_sheet.xlsx" download 
                                                  class="btn btn-success" style="border-radius:12px;">
                                                    <i class="fa fa-download"></i> Download Excel
                                                </a>

                                                <a href="employees.php?action=add" 
                                                  class="btn btn-info" style="border-radius:12px;">
                                                    <i class="fa fa-plus"></i> Add New
                                                </a>

                                            </div>
                                           
                                          </div>
                                </div>
                                <table id="bootstrap-data-table-export" class="table table-striped table-bordered">
    
                                <thead>
                                    <tr>
                                        <th>S.no</th>
                                        <th>Employee ID</th>
                                        <th>Employee Name</th>
                                        <th>Email</th>
                                        <th>Department/Role</th>
                                        <th>Designation</th>
                                        <th>User Type</th>
                                        <th>Status</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>

                                <tbody id="display">
                                    <?php $i=1; while($row = $result->fetch(PDO::FETCH_ASSOC)) { ?>
                                    <tr>

                                        <td class="text-center"><?php echo $i++; ?></td>
                                        <td class="text-center"><?php echo $row["employee_no"]; ?></td>
                                        <td><?php echo $row["name"]; ?></td>
                                        <td><?php echo $row["email"]; ?></td>
                                        <td class="text-center"><?php echo ucfirst($row["role"]); ?></td>
                                        <td><?php echo $row["designation"]; ?></td>

                                        <!-- User Type -->
                                        <td class="text-center">
                                            <select name="user_status" class="userstatusChange" data-id="<?php echo $row['id']; ?>">
                                                <option value="admin" <?php if($row['user_type']=='admin') echo "selected"; ?>>Admin</option>
                                                <option value="manager" <?php if($row['user_type']=='manager') echo "selected"; ?>>Manager</option>
                                                <option value="employee" <?php if($row['user_type']=='employee') echo "selected"; ?>>Employee</option>
                                            </select>
                                        </td>

                                        <!-- Status -->
                                        <td class="text-center">
                                            <select name="login_status" class="statusChange" data-id="<?php echo $row['id']; ?>">
                                                <option value="active" <?php if($row['status']=='active') echo "selected"; ?>>Active</option>
                                                <option value="inactive" <?php if($row['status']=='inactive') echo "selected"; ?>>Inactive</option>
                                            </select>
                                        </td>

                                        <!-- Actions -->
                                        <td class="text-center action-btns">
                                            <a class="btn btn-info btn-sm" href="employees.php?action=edit&id=<?= $row['id']; ?>">
                                                <i class="fa fa-edit"></i>
                                            </a>
                                            <a class="btn btn-danger btn-sm" href="employees.php?action=delete&id=<?= $row['id']; ?>" onclick="return checkdelete();">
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
                                                url:"employeestatus.php",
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
                                  <script>
                                        $("body").on("change",".userstatusChange",function(){
                                      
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
                                                url:"employee_user_typechange.php",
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
                                      function togglePassword() {
                                          var input = document.getElementById("password");
                                          input.type = input.type === "password" ? "text" : "password";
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