<?php
include('lib/config.php');
if(isset($_POST["action"]))
{
 //$connect = mysqli_connect("localhost", "root", "", "testing");
 if($_POST["action"] == "fetch")
 {
  $query = "SELECT * FROM ex ORDER BY id DESC";
  $result = $conn->query($query);
  $output = '
   <table class="table table-bordered table-striped">  
    <tr>
     <th width="10%">ID</th>
     <th width="70%">Image</th>
      <th width="70%">Image1</th>
     <th width="10%">Change</th>
     <th width="10%">Remove</th>
    </tr>
  ';
  while($row = $result->fetch(PDO::FETCH_ASSOC))
  {
   $output .= '

    <tr>
     <td>'.$row["id"].'</td>
     <td>
      <img src="data:image/jpeg;base64,'.base64_encode($row['image'] ).'" height="60" width="75" class="img-thumbnail" />
     </td>
      <td>
      <img src="data:image/jpeg;base64,'.base64_encode($row['image1'] ).'" height="60" width="75" class="img-thumbnail" />
     </td>
     <td><button type="button" name="update" class="btn btn-warning bt-xs update" id="'.$row["id"].'">Change</button></td>
     <td><button type="button" name="delete" class="btn btn-danger bt-xs delete" id="'.$row["id"].'">Remove</button></td>
    </tr>
   ';
  }
  $output .= '</table>';
  echo $output;
 }

 if($_POST["action"] == "insert")
 {
  $file = addslashes(file_get_contents($_FILES["image"]["tmp_name"]));
   $file1 = addslashes(file_get_contents($_FILES["image1"]["tmp_name"]));
  $query = "INSERT INTO ex(image,image1) VALUES ('$file','$file1')";
  if($conn->query($query))
  {
   echo 'Image Inserted into Database';
  }
 }
 if($_POST["action"] == "update")
 {
  $file = addslashes(file_get_contents($_FILES["image"]["tmp_name"]));
  $query = "UPDATE ex SET image = '$file',image1= '$file1' WHERE id = '".$_POST["image_id"]."'";
  if($conn->query($query))
  {
   echo 'Image Updated into Database';
  }
 }
 if($_POST["action"] == "delete")
 {
  $query = "DELETE FROM ex WHERE id = '".$_POST["image_id"]."'";
  if($conn->query($query))
  {
   echo 'Image Deleted from Database';
  }
 }
}
?>