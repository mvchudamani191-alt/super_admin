<?php

require_once('lib/config.php');
 include('lib/path.php');



if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $username   = trim($_POST['username']);
    $password   = trim($_POST['password']);
    $login_type = strtolower(trim($_POST['login_type']));

    // Secure prepared statement
    $sql = "SELECT id, employee_no, name, role, password, user_type
            FROM employees
            WHERE name = '$username'";
	
    $statement = $conn->prepare($sql);
    $statement->execute();

    $row = $statement->fetch(PDO::FETCH_ASSOC);

    if ($row) {

        // Password check
        if ($row['password'] === $password) {

            // Database user type
            $user_type = strtolower(trim($row['user_type']));
				// print_r($user_type);exit;
            // Validate selected login type
            if ($login_type !== $user_type) {

                header("Location: login.php?error=invalid_login_type");
                exit;
            }
			
            // Sessions
            $_SESSION['sadmin_id']   = $row['id'];
            $_SESSION['employee_no'] = $row['employee_no'];
            $_SESSION['name']        = $row['name'];
            $_SESSION['role']        = $row['role'];
            $_SESSION['user_type']   = $user_type;

            // Redirect by role
            switch ($user_type) {

                case 'admin':
                    header("Location: index.php?login=success");
                    break;

                case 'manager':
                    header("Location: mdashboard.php?login=success");
                    break;

                case 'employee':
                    header("Location: edashboard.php?login=success");
                    break;

                default:
                    header("Location: login.php?error=invalid_role");
                    break;
            }

            exit;

        } else {

            header("Location: login.php?error=password_incorrect");
            exit;
        }

    } else {

        header("Location: login.php?error=username_incorrect");
        exit;
    }
}
?>
<html lang="en">
	<head>
		<title>ManagLine</title>
		<meta charset="utf-8">
		<meta charset="UTF-8">
		<meta name="viewport" content="width=device-width, initial-scale=1">
		<!--===============================================================================================-->
		<link rel="icon" type="image/png" href="login_assets/images/icons/favicon.ico"/>
		<!--===============================================================================================-->
		<link rel="stylesheet" type="text/css" href="login_assets/vendor/bootstrap/css/bootstrap.min.css">
		<!--===============================================================================================-->
		<link rel="stylesheet" type="text/css" href="login_assets/fonts/font-awesome-4.7.0/css/font-awesome.min.css">
		<!--===============================================================================================-->
		<link rel="stylesheet" type="text/css" href="login_assets/fonts/iconic/css/material-design-iconic-font.min.css">
		<!--===============================================================================================-->
		<link rel="stylesheet" type="text/css" href="login_assets/vendor/animate/animate.css">
		<!--===============================================================================================-->
		<link rel="stylesheet" type="text/css" href="login_assets/vendor/css-hamburgers/hamburgers.min.css">
		<!--===============================================================================================-->
		<link rel="stylesheet" type="text/css" href="login_assets/vendor/animsition/css/animsition.min.css">
		<!--===============================================================================================-->
		<link rel="stylesheet" type="text/css" href="login_assets/vendor/select2/select2.min.css">
		<!--===============================================================================================-->
		<link rel="stylesheet" type="text/css" href="login_assets/vendor/daterangepicker/daterangepicker.css">
		<!--===============================================================================================-->
		<link rel="stylesheet" type="text/css" href="login_assets/css/util.css">
		<link rel="stylesheet" type="text/css" href="login_assets/css/main.css">
		<!--===============================================================================================-->
	</head>

	<style>
		.box1{
			background: #C70039 ;
    
    padding: 10px;
    border-radius: 5px;
    margin-right: 20px;
    width: 150px;
		}
	.box1 a{
		color:white;
		text-align: center !important;
	}

		.box2{
			background: #FF5733;
   			  padding: 10px;
    		border-radius: 5px;
    		 width: 150px;
		}
		.box2 a{
		color:white;
		text-align: center;
	}

.box3{
			background: #900C3F;
   			  padding: 10px;
    		border-radius: 5px;
    		margin-right: 20px;
		}
		.box3 a{
		color:white;
		text-align: center;
	}

	.box4{
			background: #581845;
   			  padding: 10px;
    		border-radius: 5px;
    		margin-right: 20px;
		}
		.box4 a{
		color:white;
		text-align: center;
	}

	.box5{
			background: #59764E;
   			  padding: 10px;
    		border-radius: 5px;
    		margin-right: 20px;
		}
		.box5 a{
		color:white;
		text-align: center;
	}

	.box6{
			background: #302342;
   			  padding: 8px;
    		border-radius: 5px;
		}
		.box6 a{
		color:white;
		text-align: center;
	}
	
	</style>

	<body>
		
		<div class="limiter">
			<div class="container-login100" style="background-image: url('login_assets/images/banner.jpg');background-repeat: ;background-size: cover;">
				<div class="wrap-login100 p-b-20" style="margin-left: 72%;">
					
					<form class="login100-form " method="post"  onsubmit="validateCaptcha()">
						<!-- <img style="width:50px;height:50px;" src="login_assets/images/ava.jpg" alt="AVATAR"> -->
					<h4 class="text-center"style="color: green;"> Admin</h4>
					<?php
					if(isset($_GET['login']) && $_GET['login'] == 'failed')
					{?>
					<div class="alert alert-danger text-center">Login failed  <button type="button" class="close" data-dismiss="alert">&times;</button></div>
					<?php } ?>
					
					<?php if(isset($_GET['logout'])  && $_GET['logout'] == 'success'){?>
					<div class="alert alert-success text-center" >Logout success  <button type="button" class="close" data-dismiss="alert">&times;</button></div>
					
					<?php } ?>
					<?php if(isset($_GET['forgotpassword'])  && $_GET['forgotpassword'] == 'success'){?>
					<div class="alert alert-success text-center">Email sent successfully  <button type="button" class="close" data-dismiss="alert">&times;</button></div>
					<?php } ?>
					
					<?php
					if(isset($_GET['username']) && $_GET['username'] == 'incorrect')
					{?>
					<div class="alert alert-danger text-center">Username incorrect  <button type="button" class="close" data-dismiss="alert">&times;</button></div>
					<?php } ?>
					<div class="wrap-input100 validate-input m-t-85 m-b-35" data-validate = "Enter username">
							<select name="login_type" class="input100">
								<option value="admin">Admin</option>
								<option value="employee">Employee</option>
							</select>
							
						</div>
						<div class="wrap-input100 validate-input m-t-85 m-b-35" data-validate = "Enter username">
							<input class="input100" type="text" name="username" required>
							<span class="focus-input100" data-placeholder="Username"></span>
						</div>
						<?php
						if(isset($_GET['password']) && $_GET['password'] == 'incorrect')
						{?>
						<div class="alert alert-danger text-center">password incorrect  <button type="button" class="close" data-dismiss="alert">&times;</button></div>
						<?php } ?>
						<div class="wrap-input100 validate-input m-b-50" data-validate="Enter password">
							<input class="input100" type="password" name="password" required>
							<span class="focus-input100" data-placeholder="Password"></span>
						</div>
						<!-- <div class="row">
							
							<div class="form-group col-sm-4">
								<div id="captcha" class="text-center" >
								</div>
							</div>
							<div class="form-group col-sm-2" >
								<span style="width:50px;height:40px;"onclick="createCaptcha()" class="text-center form-control"><center><img style="width:20px;height:20px;"src="admin_assets/images/refresh.png"></center></span>
							</div>
							<div class="form-group col-md-6 col-sm-6">
								<input class="form-control" id="cpatchaTextBox" required="" name="" placeholder="Captcha" type="text">
							</div>
							<div class="col-md-12 text-right">
							 <a href="forgotpassword.php" >Forgot Password ?</a> 
						 </div>

						</div> -->

						<div class="container-login100-form-btn" >
							<button class="login100-form-btn" type="submit">
							Login
							</button>
						</div>
					</div>
					
					
				</form>
			</div>
		</div>
	</div>
	
	<div id="dropDownSelect1"></div>
	
	<!--===============================================================================================-->
	<script src="login_assets/vendor/jquery/jquery-3.2.1.min.js"></script>
	<!--===============================================================================================-->
	<script src="login_assets/vendor/animsition/js/animsition.min.js"></script>
	<!--===============================================================================================-->
	<script src="login_assets/vendor/bootstrap/js/popper.js"></script>
	<script src="login_assets/vendor/bootstrap/js/bootstrap.min.js"></script>
	<!--===============================================================================================-->
	<script src="login_assets/vendor/select2/select2.min.js"></script>
	<!--===============================================================================================-->
	<script src="login_assets/vendor/daterangepicker/moment.min.js"></script>
	<script src="login_assets/vendor/daterangepicker/daterangepicker.js"></script>
	<!--===============================================================================================-->
	<script src="login_assets/vendor/countdowntime/countdowntime.js"></script>
	<!--===============================================================================================-->
	<script src="login_assets/js/main.js"></script>
</body>
</html>
<script type="text/javascript">
    var code;
function createCaptcha() {
  //clear the contents of captcha div first 
  document.getElementById('captcha').innerHTML = "";
  var charsArray =
  "0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ@!#$%^&*";
  var lengthOtp = 6;
  var captcha = [];
  for (var i = 0; i < lengthOtp; i++) {
    //below code will not allow Repetition of Characters
    var index = Math.floor(Math.random() * charsArray.length + 1); //get the next character from the array
    if (captcha.indexOf(charsArray[index]) == -1)
      captcha.push(charsArray[index]);
    else i--;
  }
  var canv = document.createElement("canvas");
  canv.id = "captcha";
  canv.width = 120;
  canv.height = 50;
  var ctx = canv.getContext("2d");
  ctx.font = "25px Georgia";
  ctx.strokeText(captcha.join(""), 0, 30);
  //storing captcha so that can validate you can save it somewhere else according to your specific requirements
  code = captcha.join("");
  document.getElementById("captcha").appendChild(canv); // adds the canvas to the body element
}
function validateCaptcha() {
  
  //debugger
  if (document.getElementById("cpatchaTextBox").value == code) {
    $("#form").submit();
  }else{
    event.preventDefault();
    alert("Invalid Captcha. try Again");
    createCaptcha();
  }
}
createCaptcha();

</script>