<?php 
session_start();
if (!isset($_SESSION['userId'])) { http_response_code(403); exit; }
$allowed = array('jpg', 'jpeg', 'png', 'gif');
$ext = strtolower(pathinfo($_FILES['file']['name'], PATHINFO_EXTENSION));
if (!in_array($ext, $allowed, true) || @getimagesize($_FILES['file']['tmp_name']) === false) { http_response_code(400); exit; }
$_FILES['file']['name'] = basename($_FILES['file']['name']);

	$sourcePath = $_FILES['file']['tmp_name']; // Storing source path of the file in a variable
	$targetPath = "photo/".$_FILES['file']['name']; // Target path where file is to be stored
	move_uploaded_file($sourcePath,$targetPath) ; // Moving Uploaded file

	echo "<img id='image_preview' class=' ' src='photo/" . htmlspecialchars($_FILES["file"]["name"], ENT_QUOTES) . "' width='133px' style='margin: auto;padding-top: 6px'>";

 ?>