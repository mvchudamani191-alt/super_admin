<?php
require_once('lib/config.php');



if($_SESSION['sadmin_id'])
{
	unset($_SESSION['sadmin_id']);
	header("Location:login.php?logout=success");
}
else
{
	header("Location:login.php");
}
?>