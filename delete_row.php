<?php
require_once('lib/config.php'); 
require_once('lib/path.php'); 

$data = json_decode(file_get_contents("php://input"), true);

$id = $data['id'] ?? 0;

if ($id > 0) {

    $stmt = $conn->prepare("DELETE FROM timesheets WHERE id = :id");
    $stmt->execute([':id' => $id]);

    echo "Deleted successfully";

} else {
    echo "Invalid ID";
}