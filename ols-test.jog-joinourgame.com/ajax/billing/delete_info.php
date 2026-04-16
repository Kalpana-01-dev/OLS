<?php
	session_start();

	if(!isset($_SESSION["JOGOLS"])){
		$a_result["result"] = "fail";
		$a_result["msg"] = "Your login session expired. Please login again.";
		echo json_encode($a_result);
		exit();
	}

	include('../../db.php');
	
	$addr_id = $_POST["addr_id"];

	$sql_update = "UPDATE tbl_address SET enable=0 WHERE addr_id='".$addr_id."'; ";

	if($conn->query($sql_update)){

		$a_result["result"] = "success";
		
	}else{
		
		$a_result["result"] = "fail";
		$a_result["msg"] = "Delete fail!";

	}

	echo json_encode($a_result);

?>
