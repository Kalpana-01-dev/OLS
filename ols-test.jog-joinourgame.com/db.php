<?php

	if (session_status() == PHP_SESSION_NONE) {

	    session_start();

	}



	ini_set('display_errors', 1);

	error_reporting(~0);

	

	date_default_timezone_set("Asia/Bangkok");

	

	

	/*$serverName = "localhost";

	$userName = "marnrood";

	$userPassword = "442105";

	$dbName = "whitty99_online_services";

	

	//$dbName2 = "inventory";

	$dbName3 = "internal";*/

	

	

	$serverName = "localhost";

	$userName = "jogjoino_root";

	

	$userPassword = "NhbdmEnG2UHGBH9";

	$dbName = "jogjoino_testing_ols";

	

	//$dbName2 = "whitty99_inventory";

	$dbName3 = "jogjoino_testing_lockerroom";

	

	

	$conn = new mysqli($serverName,$userName,$userPassword,$dbName);

	

	$conn3 = new mysqli($serverName,$userName,$userPassword,$dbName3);

	// jersey 3d order
	$userName4 = "jogjoino_3djersey";
	$userPassword4 = "jogjoino_3djersey";
	$dbName4 = "jogjoino_3djersey";
	$conn4 = new mysqli($serverName,$userName4,$userPassword4,$dbName4);
	

	mysqli_set_charset($conn, "utf8");


	$conn5 = new mysqli($serverName , 'jogjoino_salesrep_test' , 'jogjoino_salesrep_test' ,'jogjoino_salesrep_test');

	



	//---======= Permission in Production Schedule =======---



	if ($conn->connect_errno) {

		echo $conn->connect_error;

		exit;

	}else{}

?>