<?php
$HOSTNAME='localhost';
$USERNAME='root';
$PASSWORD='';
$DB='task_manager';

$connection=mysqli_connect($HOSTNAME,$USERNAME,$PASSWORD,$DB);
if(!$connection){
    die(mysqli_error($connection));
}
else{
    
}

// Fetch reminder tasks (tasks due now or past due)
$now = date("Y-m-d H:i:s");
$overdue = $connection->query("SELECT * FROM tasks WHERE due_date <= '$now' AND status!='completed' AND status!='archived'");
$overdueTasks = $overdue->fetch_all(MYSQLI_ASSOC);
?>