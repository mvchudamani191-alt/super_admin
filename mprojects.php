<?php
error_reporting(1);
require_once('lib/config.php');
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

$id_proof = $_FILES['id_proof']['name'];
$image  = basename($_FILES['id_proof']['name']);
$file_size = $_FILES['id_proof']['size'];
$file_tmp  = $_FILES['id_proof']['tmp_name'];
$file_ext= pathinfo($id_proof, PATHINFO_EXTENSION);
$extension  = array("jpeg","jpg","png");
$id_proof= time()."_".$id_proof;
move_uploaded_file($file_tmp,"../uploads/".$id_proof);


      $r_count = $conn->query("select project_no from `projects` ORDER by `id` DESC")->fetch();
      
      if(empty($r_count['project_no'])){
            $project_no = 'Prj001';
      } else {
        $t_num = (int)(substr($r_count['project_no'],4));
        $t_no = $t_num+1;
       
        if(strlen($t_no) == 1){
            $project_no = 'Prj00'.$t_no;    
        }
        if(strlen($t_no) == 2){
            $project_no = 'Prj0'.$t_no;    
        }
        if(strlen($t_no) == 3){
            $project_no = 'Prj'.$t_no;    
        }
        
      }

$sql = "INSERT INTO projects(project_no,project_name,employee_no,email,start_date,end_date,total_manhours,created_at)
VALUES('$project_no','$project_name','$employee_no','$email','$start_date','$end_date','$total_manhours','$created_at')";
$statement = $conn->prepare($sql);
if ($statement->execute() === TRUE)
{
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

$sql = "UPDATE projects SET `project_name`='$project_name',`employee_no`='$employee_no',email ='$email',`start_date` ='$start_date',`end_date` ='$end_date',`total_manhours` ='$total_manhours' WHERE id='$id'";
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


?>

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
                 <?php $emp = $conn->query("SELECT * FROM employees where role='manager'");?>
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
                    <label for="text-input" class=" form-control-label">Email</label>
                  </div>
                  <div class="col-12 col-md-9">
                    <input type="text" id="text-input" name="email" placeholder="Enter Email" class="form-control" required=""></div>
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
                 <?php $emp = $conn->query("SELECT * FROM employees where role='manager'");?>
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
										<label for="text-input" class=" form-control-label">Email</label>
									</div>
									<div class="col-12 col-md-9">
										<input type="text" id="text-input" name="email" value="<?php echo $result_set['email'];?>" placeholder="Enter Email" class="form-control" ></div>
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
                                
                               
                                $sql = "SELECT * from projects where project_status='assigned'";
                                $result = $conn->query($sql);
                                ?>
                                <div class="content mt-3">
                                  <div class="animated fadeIn">
                                    <div class="row">
                                      <div class="col-md-12">
                                        <div class="card">
                                         
                                          <div class="card-header">
                                            <a href="projects.php?action=add" style="margin-left: 90%;border-radius: 12px;" class="btn btn-info">
                                            <i class="fa fa-plus"></i> Add Project</a>
                                            <br>
                                            <strong class="card-title"><?php echo $state['name'];?>  Projects Details</strong>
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
                                                  <th>Project  ID</th>
                                                  <th>Project Name</th>
                                                  <th>Employee No</th>
                                                   <th>Email</th>
                                                  <th>Start Date</th>
                                                  <th>End Date</th>
                                                  <th>Total hrs</th>
                                                  <th>Admin Status</th>
                                                  <th>Status</th>
                                                  <th>Action</th>
                                                </tr>
                                              </thead>
                                              <tbody id="display">
                                                <?php $i=1; while($row = $result->fetch(PDO::FETCH_ASSOC)) { ?>
                                                <tr>
                                                
                                                  <td><?php echo $i++ ;?></td>
                                                  <td><?php echo $row["project_no"];?></td>
                                                  <td><?php echo $row["project_name"];?></td>
                                                  <td><?php echo $row["employee_no"];?></td>
                                                  <td><?php echo $row["email"];?></td>
                                                  <td><?php echo $row["start_date"];?></td>
                                                  <td><?php echo $row["end_date"];?></td>
                                                  <td><?php echo $row["total_manhours"];?> Hrs</td>
                                                  <td><span style="background:#007bff;color:white;padding:5px 10px;border-radius:5px;"><?php echo ucfirst($row["project_status"]);?></span></td>
                                                  

                                                  <td><select name="manager_status"  class="statusChange" data-id="<?php echo $row['id'];?>">
                                                  <option value="pending" <?php if($row['manager_status']=='pending'){ echo "selected"; } ?>>Pending</option>
                                                  <option value="assigned" <?php if($row['manager_status']=='assigned'){ echo "selected"; } ?>>Assigned</option>
                                                  <option value="in_progress" <?php if($row['manager_status']=='in_progress'){ echo "selected"; } ?>>In progress</option>
                                                  <option value="completed" <?php if($row['manager_status']=='completed'){ echo "selected"; } ?>>Completed</option>
                                                  <option value="on_hold" <?php if($row['manager_status']=='on_hold'){ echo "selected"; } ?>>On hold</option>
                                                </select></td>
                                                <td> <a class="btn btn-info btn-sm" href="mprojects.php?action=edit&id=<?= $row['id'];?>"><i class="fa fa-edit "></i></a>
                                            </td>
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