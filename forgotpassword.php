<?php
require_once('lib/config.php');
if($_SERVER['REQUEST_METHOD']=='POST')
{
$email = $_POST['email'];
 
$sql = "SELECT email FROM employees WHERE email='$email'";
$result = $conn->query($sql)->fetch(PDO::FETCH_OBJ);
//print_r($result->id);die;
if($result->id !='')
{
$newpassword = rand(176459,345863);
$sql_update = "UPDATE employees SET password='".$newpassword."'";
$statement = $conn->prepare($sql_update);
if($statement->execute()===TRUE)
{

$to= $result->email;
//print_r($to);die;
//$to = "m.v.chudamani191@gmail.com";
$subject = "Forgot Password";
$from = "info@helloarogyamm.com";
$headers.= 'MIME-Version: 1.0' . "\r\n";
$headers.= 'Bcc: info@helloarogyamm.com' . "\r\n";
$headers.= 'Content-type: text/html; charset=iso-8859-1' . "\r\n";
$headers .= 'From: info@helloarogyamm.com' . "\r\n";
$headers .= 'Reply-To: noreply@noreply.com' . "\r\n";
$message = "Your Newpassword : $newpassword set successfully";
mail($to,$subject,$message,$headers);

header('location:login.php?forgotpassword=success');
}
}
else
{
header('location:forgotpassword.php?password=failed');
}
}
?>
<?php include('includes/header2.php');?>
<style type="text/css">
  .contact-form-box #contact-form input[type="email"], .contact-form-box #comment-form input[type="email"], .contact-form-box #contact-form textarea, .contact-form-box #comment-form textarea {
display: block;
width: 100%;
padding: 12px 20px;
/* background: #fafafa; */
color: #333333;
font-size: 13px;
font-family: 'Lato', sans-serif;
outline: none;
border: 1px solid #e1e1e1;
margin: 0 0 16px;
transition: all 0.2s ease-in-out;
-moz-transition: all 0.2s ease-in-out;
-webkit-transition: all 0.2s ease-in-out;
-o-transition: all 0.2s ease-in-out;
border-radius: 4px;
}
  .contact-form-box #contact-form input[type="password"], .contact-form-box #comment-form input[type="password"], .contact-form-box #contact-form textarea, .contact-form-box #comment-form textarea {
display: block;
width: 100%;
padding: 12px 20px;
/* background: #fafafa; */
color: #333333;
font-size: 13px;
font-family: 'Lato', sans-serif;
outline: none;
border: 1px solid #e1e1e1;
margin: 0 0 16px;
transition: all 0.2s ease-in-out;
-moz-transition: all 0.2s ease-in-out;
-webkit-transition: all 0.2s ease-in-out;
-o-transition: all 0.2s ease-in-out;
border-radius: 4px;
}
</style>
<section class="block-wrapper">
  <div class="container">
    <div class="row">
      <div class="col-md-6 col-md-offset-3">
        <!-- block content -->
        <div class="block-content">
          
          <div class="contact-form-box">
            <div class="title-section">
              <h1 style="text-align: center;"><span>Forgot Password</span></h1>
            </div>
            <form id="contact-form" method="post" >
              <?php
              if(isset($_GET['password']) && $_GET['password'] == 'failed')
              {?>
              <div class="alert alert-danger text-center ">Email not Matching</div>
              <?php } ?>
              <div class="row">
                <div class="col-md-12">
                  <label for="name">Email*</label>
                  <input id="name"  type="email" name="email" Placeholder="Enter your email..." required="">
                </div>
                <div class="col-md-12 text-right">
              <a href="login.php" > Back to Login?</a>
            </div>
              </div>
             
              
              
              
              <button type="submit" id="submit-contact">
              <i class="fa fa-paper-plane"></i> Submit
              </button>
            </form><br><br>
            
            
          </div>
          <!-- End contact form box -->
        </div>
        
        
        
        <!-- End block content -->
      </div>
      
    </div>
  </div>
</section>
<div class="header-empty-space1"></div>
<?php include('includes/footer.php');?>
