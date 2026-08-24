<?php
session_start();
require_once('lib/config.php'); 
require_once('lib/path.php'); 

header('Content-Type: application/json');

try {

    // Read JSON input
    $data = json_decode(file_get_contents("php://input"), true);

    if (empty($data) || !is_array($data)) {
        echo json_encode([
            "status" => "error",
            "message" => "No data received"
        ]);
        exit;
    }

    // Start transaction (important for bulk insert safety)
    $conn->beginTransaction();
    $emp_id = $_SESSION['sadmin_id'];

    $stmt = $conn->prepare("SELECT * FROM employees WHERE id = :id");
    $stmt->execute([':id' => $emp_id]);

    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    $employee_name =$row['name'];

    $sql = "INSERT INTO timesheets 
        (supervisor_name, week_from, week_to, date, task_name, employee_name,project_name, hrs, overtime_hrs)
        VALUES 
        (:supervisor_name, :week_from, :week_to, :date, :task_name, :employee_name, :project_name, :hrs, :overtime_hrs)";

    $stmt = $conn->prepare($sql);

    foreach ($data as $row) {

        // optional: skip empty rows
        if (empty($row['task']) && empty($row['project'])) {
            continue;
        }

        $stmt->execute([
            ':supervisor_name' => $row['supervisor'] ?? '',
            ':week_from'       => $row['week_from'] ?? '',
            ':week_to'         => $row['week_to'] ?? '',
            ':date'            => $row['date'] ?? '',
            ':task_name'       => $row['task'] ?? '',
            ':employee_name'    => $employee_name,
            ':project_name'    => $row['project'] ?? '',
            ':hrs'             => $row['hrs'] ?? 0,
            ':overtime_hrs'    => $row['ot'] ?? 0
        ]);
    }

    // Commit if all OK
    $conn->commit();

    echo json_encode([
        "status" => "success",
        "message" => "All rows saved successfully"
    ]);

} catch (Exception $e) {

    // rollback on error
    if ($conn->inTransaction()) {
        $conn->rollBack();
    }

    echo json_encode([
        "status" => "error",
        "message" => "Failed to save data",
        "debug" => $e->getMessage()
    ]);
}