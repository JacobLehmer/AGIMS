<?php
#This will need to be passed a list of objects and then create the appropriate json files in the appropriate locations

session_start();

$oldFilePath = $_REQUEST['oldFilePath'];
$newFileName = $_REQUEST['newFileName'];
$json = json_decode($_REQUEST['jsonContent']);



$directory = dirname($oldFilePath);
unlink($oldFilePath);
file_put_contents($directory.'/'.$newFileName, json_encode($json,JSON_PRETTY_PRINT));

?>