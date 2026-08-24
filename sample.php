<?php

$conn = mysqli_connect("localhost","root","","managline");

if(isset($_POST['submit']))
{

    $supervisor_name = $_POST['supervisor_name'];
    $week_from       = $_POST['week_from'];
    $week_to         = $_POST['week_to'];
    $date            = $_POST['date'];
    $task_name       = $_POST['task_name'];
    $project_name    = $_POST['project_name'];
    $hrs             = $_POST['hrs'];
    $overtime_hrs    = $_POST['overtime_hrs'];

    for($i=0; $i<count($task_name); $i++)
    {

        $supervisor = $supervisor_name[$i];
        $from       = $week_from[$i];
        $to         = $week_to[$i];
        $dates      = $date[$i];
        $task       = $task_name[$i];
        $project    = $project_name[$i];
        $hour       = $hrs[$i];
        $ot         = $overtime_hrs[$i];

        if($project != '' && $task != '')
        {

            $sql = "INSERT INTO timesheets
            (
                supervisor_name,
                week_from,
                week_to,
                date,
                task_name,
                project_name,
                hrs,
                overtime_hrs
            )

            VALUES
            (
                '$supervisor',
                '$from',
                '$to',
                '$dates',
                '$task',
                '$project',
                '$hour',
                '$ot'
            )";

            mysqli_query($conn,$sql);
        }
    }

   header("Location: ".$_SERVER['PHP_SELF']."?success=1");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Row and Insert</title>

    <script>

    function addRow()
    {
        var table = document.getElementById("myTable");

        var row = table.insertRow(-1);

        row.innerHTML = `
            <td>
                <input type="text" name="supervisor_name[]">
            </td>

            <td>
                <input type="date" name="week_from[]">
            </td>
            <td>
                <input type="date" name="week_to[]">
            </td>
            <td>
                <input type="date" name="date[]">
            </td>
            <td>
                <input type="text" name="task_name[]">
            </td>
             <td>
                <input type="text" name="project_name[]">
            </td>
            <td>
                <input type="text" name="hrs[]">
            </td>
             <td>
                <input type="text" name="overtime_hrs[]">
            </td>
            <td>
                <button type="button" onclick="removeRow(this)">
                    Remove
                </button>
            </td>
        `;
    }

    function removeRow(btn)
    {
        var row = btn.parentNode.parentNode;
        row.remove();
    }

    </script>

</head>

<body>

<form method="POST">

<table border="1" cellpadding="10" id="myTable">

    <tr>
        <th>Supervisor</th>
          <th>Week from</th>
          <th>Week to</th>
                                <th>Date</th>
                                <th>Project</th>
                                <th>Task</th>
                                <th>Hours</th>
                                <th>OT</th>
                                
        <th>Action</th>
    </tr>

    <tr>
        <td>
            <input type="text" name="supervisor_name[]">
        </td>

        <td>
            <input type="date" name="week_from[]">
        </td>
        <td>
            <input type="date" name="week_to[]">
        </td>
        <td>
            <input type="date" name="date[]">
        </td>

        <td>
            <input type="text" name="project_name[]">
        </td>
        <td>
            <input type="text" name="task_name[]">
        </td>
        <td>
            <input type="text" name="hrs[]">
        </td>
        <td>
            <input type="text" name="overtime_hrs[]">
        </td>
        <td>
            <button type="button" onclick="removeRow(this)">
                Remove
            </button>
        </td>
    </tr>

</table>

<br>

<button type="button" onclick="addRow()">
    Add Row
</button>

<input type="submit" name="submit" value="Save">

</form>

</body>
</html>