<?php
error_reporting(1);
require_once('lib/config.php');
if(isset($_SESSION['sadmin_id'])=='')
 {
  header("Location:login.php");
  
 }
include('includes/header.php'); ?>
<?php
extract($_POST);
extract($_GET);
if(isset($_POST) && $_POST['submit']=='EDIT')
{
extract($_POST);
extract($_GET);
$phone = $_POST['phone'];
$email = $_POST['email'];
$password = $_POST['password'];
$created_at = date('d-m-Y');


$sql = "UPDATE  employees  SET `email` ='$email',`phone` ='$phone',`password` ='$password' WHERE id='$id'";
$statement = $conn->prepare($sql);
if ($statement->execute() === TRUE)
{
	$_SESSION['message']= "updated successfully";
	header("Location:myprofile.php");
	die();
}
else
{
	echo "message";
}

}
?>
<!-- content -->
<?php
extract($_GET);
if(isset($_GET['action']))
{
$action=$_GET['action'];
}

?>
<?php
if(isset($action) && $action=='edit')
{
$id = $_GET['id'];
$sql = "SELECT * FROM employees WHERE id='$id'";
$result_set =$conn->query($sql)->fetch(PDO::FETCH_ASSOC);?>
<div class="content mt-3">
	<div class="animated fadeIn">
		<div class="row">
			<div class="col-lg-8">
    <div class="card shadow-lg" style="border-radius:12px;">

        <!-- Header -->
        <div class="card-header text-white d-flex justify-content-between align-items-center"
             style="background: linear-gradient(45deg, #17a2b8, #007bff); border-radius:12px 12px 0 0;">

            <strong>My Profile</strong>

            <a href="myprofile.php" class="btn btn-light btn-sm" style="border-radius:20px;">
                <i class="fa fa-arrow-left"></i> Back
            </a>
        </div>

        <!-- Body -->
        <div class="card-body card-block">

            <form method="post" enctype="multipart/form-data" class="form-horizontal">

                <!-- Name -->
                <div class="row form-group align-items-center mb-3">
                    <div class="col-md-3">
                        <label class="form-control-label fw-bold">
                            <i class="fa fa-user text-primary"></i> Name
                        </label>
                    </div>
                    <div class="col-md-9">
                        <input type="text" name="username"
                               class="form-control"
                               value="<?php echo $result_set['name'];?>"
                               readonly
                               style="background:#f8f9fa; border-radius:8px;">
                    </div>
                </div>

                <!-- Email -->
                <div class="row form-group align-items-center mb-3">
                    <div class="col-md-3">
                        <label class="form-control-label fw-bold">
                            <i class="fa fa-envelope text-primary"></i> Email
                        </label>
                    </div>
                    <div class="col-md-9">
                        <input type="email" name="email"
                               value="<?php echo $result_set['email'];?>"
                               class="form-control"
                               placeholder="Enter Email"
                               style="border-radius:8px;">
                    </div>
                </div>

                <!-- Phone -->
                <div class="row form-group align-items-center mb-4">
                    <div class="col-md-3">
                        <label class="form-control-label fw-bold">
                            <i class="fa fa-phone text-primary"></i> Phone
                        </label>
                    </div>
                    <div class="col-md-9">
                        <input type="text" name="phone"
                               value="<?php echo $result_set['phone'];?>"
                               class="form-control"
                               placeholder="Enter Phone"
                               style="border-radius:8px;">
                    </div>
                </div>
				<div class="row form-group align-items-center mb-4">
				<div class="col-md-3">
					<label class="form-control-label fw-bold">
						<i class="fa fa-lock text-primary"></i> Password
					</label>
				</div>
				<div class="col-md-9 position-relative">

					<input type="password" id="password"
						name="password" value="<?php echo $result_set['password'];?>"
						class="form-control"
						placeholder="Enter Password"
						style="border-radius:8px; padding-right:40px;">

					<!-- Eye Icon -->
					<span onclick="togglePassword1()" 
						style="position:absolute; right:15px; top:50%; transform:translateY(-50%);
								cursor:pointer; color:#007bff;">
						<i class="fa fa-eye" id="eyeIcon"></i>
					</span>

				</div>
			</div>
                <!-- Buttons -->
                <div class="text-center">
                    <button type="reset" class="btn btn-outline-secondary px-4" style="border-radius:20px;">
                        Reset
                    </button>

                    <button type="submit" name="submit" value="EDIT"
                            class="btn btn-primary px-4"
                            style="border-radius:20px;">
                        <i class="fa fa-save"></i> Update
                    </button>
                </div>

            </form>
        </div>
    </div>
</div>
											<?php }else{?>
											<?php
											
											 $sql = "SELECT * from employees WHERE id =".$_SESSION['sadmin_id'];
											$result = $conn->query($sql)->fetch(PDO :: FETCH_ASSOC);
											?>
											<div class="content mt-4">
								<div class="animated fadeIn">
									<div class="row justify-content-center">
										<div class="col-md-8">
											<div class="card shadow-lg" style="border-radius:10px;">

												<!-- Header -->
												<div class="card-header text-white" style="background: linear-gradient(45deg, #17a2b8, #007bff); border-radius:10px 10px 0 0;">
													<strong class="card-title">My Profile Details</strong>

													<a href="myprofile.php?action=edit&id=<?= $result['id'];?>" 
													class="btn btn-light btn-sm" 
													style="float:right; border-radius:20px;">
													<i class="fa fa-edit"></i>
													</a>
												</div>

												<!-- Body -->
												<div class="card-body text-center">

													<!-- Profile Icon + Name -->
													<div style="margin-bottom:20px;">
														<i class="fa fa-user-circle" style="font-size:70px; color:#007bff;"></i>
														<h4 style="margin-top:10px; font-weight:600;">
															<?php echo htmlspecialchars($result["name"]); ?>
														</h4>
													</div>

													<!-- Table -->
													<table class="table table-borderless" style="font-size:16px;">

														<tr>
															<th style="width:30%; text-align:left;">
																<i class="fa fa-user text-primary"></i> Name
															</th>
															<td style="text-align:left;">
																<?php echo htmlspecialchars($result["name"]); ?>
															</td>
														</tr>

														<tr>
															<th style="text-align:left;">
																<i class="fa fa-envelope text-primary"></i> Email
															</th>
															<td style="text-align:left;">
																<?php echo htmlspecialchars($result["email"]); ?>
															</td>
														</tr>

														<tr>
															<th style="text-align:left;">
																<i class="fa fa-phone text-primary"></i> Phone
															</th>
															<td style="text-align:left;">
																<?php echo htmlspecialchars($result["phone"]); ?>
															</td>
														</tr>

														<tr>
														<th style="text-align:left;">
															<i class="fa fa-lock text-primary"></i> Password
														</th>
														<td style="text-align:left;">
															
															<span id="passwordText"><?php echo ($result["password"]); ?></span>

															<button onclick="togglePassword()" 
																	style="border:none; background:none; color:#007bff; cursor:pointer;">
																<i class="fa fa-eye"></i>
															</button>

														</td>
													</tr>

													</table>

												</div>

												</div>
											</div>
										</div>
										</div><!-- .animated -->
										</div><!-- content -->

											<?php }?>
											
											<?php include('includes/footer.php'); ?>
											
											<script>
												function togglePassword() {
													var text = document.getElementById("passwordText");

													if (text.innerHTML === "********") {
														text.innerHTML = "<?php echo $result['password']; ?>";
													} else {
														text.innerHTML = "********";
													}
												}
												</script>
												<script>
													function togglePassword1() {
														var input = document.getElementById("password");
														var icon = document.getElementById("eyeIcon");

														if (input.type === "password") {
															input.type = "text";
															icon.classList.remove("fa-eye");
															icon.classList.add("fa-eye-slash");
														} else {
															input.type = "password";
															icon.classList.remove("fa-eye-slash");
															icon.classList.add("fa-eye");
														}
													}
													</script>