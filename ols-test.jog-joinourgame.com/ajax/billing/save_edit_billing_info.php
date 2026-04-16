<?php
	session_start();

	if(!isset($_SESSION["JOGOLS"])){
		$a_result["result"] = "fail";
		$a_result["msg"] = "Your login session expired. Please login again.";
		echo json_encode($a_result);
		exit();
	}

	if( !isset($_POST["edit_addr_id"]) || $_POST["edit_addr_id"]=="" ){
		$a_result["result"] = "fail";
		$a_result["msg"] = "Invalid parameter.";
		echo json_encode($a_result);
		exit();
	}

	include('../../db.php');
	
	$addr_id = $_POST["edit_addr_id"];

	$addr_name = addslashes($_POST["company_name"]);
	$contact_name = addslashes($_POST["contact"]);
    $address = addslashes($_POST["address_info"]);
    $city = addslashes($_POST["city"]);
    $country = addslashes($_POST["country"]);
    $zip_code = addslashes($_POST["zipcode"]);
    $tel = addslashes($_POST["tel"]);
    $email = addslashes($_POST["email_info"]);
    $tax_id = addslashes($_POST["tax_no"]);
	
    //addr_name	contact_name	address	city	country	zip_code	tel	email	tax_id	user_id	enable	date_add

	$sql_update = "UPDATE tbl_address SET addr_name='".$addr_name."',contact_name='".$contact_name."',address='".$address."',city='".$city."',country='".$country."',zip_code='".$zip_code."'";
	$sql_update .= ",tel='".$tel."',email='".$email."',tax_id='".$tax_id."' WHERE addr_id='".$addr_id."'; ";

	if($conn->query($sql_update)){

		$a_result["result"] = "saved";
		
	}else{
		
		$a_result["result"] = "fail";
		$a_result["msg"] = "Edit info fail!";

	}

	echo json_encode($a_result);

?>
