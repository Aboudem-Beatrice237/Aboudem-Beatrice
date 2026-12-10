<?php 

$id = $_GET["id"];

$sql = "DELETE FROM user2 WHERE id=$id";

$exe = $conn->query($sql);

if ($exe) {
    header("locqtion: user.php");
    exit();
}

?>