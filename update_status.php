<?php
session_start();

if(!isset($_SESSION['admin']))
{
    header("Location: login.php");
    exit();
}

include("../includes/db.php");

if(isset($_POST['id']) && isset($_POST['status']))
{
    $id = $_POST['id'];
    $status = $_POST['status'];

    $sql = "UPDATE complaints SET status='$status' WHERE id='$id'";

    if(mysqli_query($conn, $sql))
    {
        header("Location: view_complaints.php");
        exit();
    }
    else
    {
        echo "Error updating status: " . mysqli_error($conn);
    }
}
else
{
    echo "Invalid Request!";
}
?>