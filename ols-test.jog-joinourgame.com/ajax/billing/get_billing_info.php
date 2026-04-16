<?php
	session_start();

	if(!isset($_SESSION["JOGOLS"])){
		$a_result["result"] = "fail";
		$a_result["msg"] = "Your login session expired. Please login again.";
		echo json_encode($a_result);
		exit();
	}

	if( !isset($_POST["addr_id"]) || $_POST["addr_id"]=="" ){
		$a_result["result"] = "fail";
		$a_result["msg"] = "Invalid parameter.";
		echo json_encode($a_result);
		exit();
	}

	include('../../db.php');

	$sql_select = "SELECT * FROM tbl_address WHERE addr_id=".$_POST["addr_id"]."; ";
	$rs_select = $conn->query($sql_select);
	$row_addr = $rs_select->fetch_assoc();

	$a_result["company_name"] = $row_addr["addr_name"];
	$a_result["contact"] = $row_addr["contact_name"];
	$a_result["address_info"] = $row_addr["address"];
	$a_result["city"] = $row_addr["city"];
	$a_result["country"] = $row_addr["country"];
	$a_result["zipcode"] = $row_addr["zip_code"];
	$a_result["tel"] = $row_addr["tel"];
	$a_result["email_info"] = $row_addr["email"];
	$a_result["tax_no"] = $row_addr["tax_id"];

	$a_result["result"] = "success";

	echo json_encode($a_result);

?>
