<?php
	session_start();

	if(!isset($_SESSION["JOGOLS"])){
		$a_result["result"] = "fail";
		$a_result["msg"] = "Your login session expired. Please login again.";
		echo json_encode($a_result);
		exit();
	}

	include('../../db.php');
	
	$addr_name = addslashes($_POST["company_name"]);
	$contact_name = addslashes($_POST["contact"]);
    $address = addslashes($_POST["address_info"]);
    $city = addslashes($_POST["city"]);
    $country = addslashes($_POST["country"]);
    $zip_code = addslashes($_POST["zipcode"]);
    $tel = addslashes($_POST["tel"]);
    $email = addslashes($_POST["email_info"]);
    $tax_id = addslashes($_POST["tax_no"]);

    $obj_user = json_decode(base64_decode($_SESSION["JOGOLS"]));

    $user_id = $obj_user->user_id;
    $date_add = date("Y-m-d H:i:s");
	
    //addr_name	contact_name	address	city	country	zip_code	tel	email	tax_id	user_id	enable	date_add

	$sql_insert = "INSERT INTO tbl_address (addr_name,contact_name,address,city,country,zip_code,tel,email,tax_id,user_id,date_add) VALUES (";
	$sql_insert .= "'".$addr_name."','".$contact_name."','".$address."','".$city."','".$country."','".$zip_code."','".$tel."','".$email."','".$tax_id."','".$user_id."','".$date_add."'";
	$sql_insert .= "); ";

	if($conn->query($sql_insert)){

		$a_result["result"] = "saved";
		
	}else{
		
		$a_result["result"] = "fail";
		$a_result["msg"] = "Save info fail!";

	}

	echo json_encode($a_result);

?>
