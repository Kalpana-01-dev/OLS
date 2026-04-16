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

	$obj_user = json_decode(base64_decode($_SESSION["JOGOLS"]));

    $user_id = $obj_user->user_id;
	$sql_update1 = "UPDATE tbl_address SET is_billing_addr=0 WHERE user_id='".$user_id."'; ";
	$conn->query($sql_update1);

	$sql_update2 = "UPDATE tbl_address SET is_billing_addr=1 WHERE addr_id='".$addr_id."'; ";

	if($conn->query($sql_update2)){

		$a_result["result"] = "success";
		
	}else{
		
		$a_result["result"] = "fail";
		$a_result["msg"] = "Setting fail!";

	}

	echo json_encode($a_result);

?>
