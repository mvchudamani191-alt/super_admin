<?php
require_once('lib/config.php');

if(isset($_POST['project_name'])){

    $project_name = $_POST['project_name'];

    $stmt = $conn->prepare("
        SELECT task_name 
        FROM tasks 
        WHERE project_name = :project_name
    ");

    $stmt->execute([':project_name' => $project_name]);

    echo '<option value="">Select Task Name</option>';

    while($row = $stmt->fetch(PDO::FETCH_ASSOC)){
        echo '<option value="'.$row['task_name'].'">'.$row['task_name'].'</option>';
    }

} else {
    echo '<option value="">No project received</option>';
}
?>