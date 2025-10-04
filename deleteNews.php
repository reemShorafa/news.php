<?php
include "connection.php";
if($_GET['id']){
    $id = $_GET['id'];
 $result=$connection->query("UPDATE news SET deleted=1 WHERE id=$id");
 if($result){
    header("Location: viewNews.php?deleted==true");


 }

}

?>