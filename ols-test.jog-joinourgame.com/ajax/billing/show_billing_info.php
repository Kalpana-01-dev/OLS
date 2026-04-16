<?php
session_start();

if (!isset($_SESSION["JOGOLS"])) {
	echo '<tr><td colspan="5"><center>No data</center></td></tr>';
	exit();
}

include('../../db.php');

$obj_user = json_decode(base64_decode($_SESSION["JOGOLS"]));

$user_id = $obj_user->user_id;

//addr_name	contact_name	address	city	country	zip_code	tel	email	tax_id	user_id	enable	date_add

$sql_select = "SELECT * FROM tbl_address WHERE user_id='" . $user_id . "' AND enable=1 ORDER BY date_add DESC;";
$rs_select = $conn->query($sql_select);

if ($rs_select->num_rows == 0) {
	echo '<tr><td colspan="6"><center>No data.</center></td></tr>';
	exit();
}

$n_count_row = 1;
while ($row_addr = $rs_select->fetch_assoc()) {

	// $contact_info = '<table style="width:97%;" class="inner_content">';
	// $contact_info .= '<tr><th style="text-align:left; width:30%;">Company:</th><td id="td_addr_name'.$row_addr["addr_id"].'">'.$row_addr["addr_name"].'</td></tr>';
	// $contact_info .= '<tr><th style="text-align:left;">Contact:</th><td>'.$row_addr["contact_name"].'</td></tr>';
	// $contact_info .= '<tr><th style="text-align:left;">Tel.</th><td>'.$row_addr["tel"].'</td></tr>';
	// $contact_info .= '<tr><th style="text-align:left;">Email:</th><td>'.$row_addr["email"].'</td></tr>';
	// $contact_info .= '</table>';

	// $address_info = '<table style="width:97%;" class="inner_content">';
	// $address_info .= '<tr><th style="text-align:left;">Address:</th><td>'.$row_addr["address"].'</td></tr>';
	// $address_info .= '<tr><th style="text-align:left;">City:</th><td>'.$row_addr["city"].'</td></tr>';
	// $address_info .= '<tr><th style="text-align:left;">Country:</th><td>'.$row_addr["country"].'</td></tr>';
	// $address_info .= '<tr><th style="text-align:left;">Zip code:</th><td>'.$row_addr["zip_code"].'</td></tr>';
	// $address_info .= '</table>';

	$addr_id = $row_addr["addr_id"];
?>

	<style>
		.radio-item {
			display: flex;
			align-items: center;
			justify-content: center;
			cursor: pointer;
		}
	</style>
	<div class="row infoBody">
		<div class="col-12 col-md-4     text-start borderRight borderLeft">
			<div class="card bg-none border-none">
				<div class="gridCustom2">
					<h6>Company</h6>
					<p id="td_addr_name<?php echo $row_addr["addr_id"]; ?>"><?php echo $row_addr["addr_name"]; ?></p>
				</div>
				<div class="gridCustom2">
					<h6 class="my-auto">Contact</h6>
					<p><?php echo $row_addr["contact_name"]; ?></p>
				</div>
				<div class="gridCustom2">
					<h6 class="my-auto">Tel.</h6>
					<p><?php echo $row_addr["tel"]; ?></p>
				</div>
			</div>
		</div>
		<div class="col-12 col-md-4  text-start borderRight  ">
			<div class="card  bg-none border-none d-flex justify-content-center h-100">
				<div class="gridCustom2">
					<h6 class="my-auto">Address</h6>
					<p><?php echo $row_addr["address"]; ?></p>
				</div>
				<div class="gridCustom2">
					<h6 class="my-auto">City</h6>
					<p><?php echo $row_addr["city"]; ?></p>
				</div>
				<div class="gridCustom2">
					<h6 class="my-auto">Country</h6>
					<p><?php echo $row_addr["country"]; ?></p>
				</div>
				<div class="gridCustom2">
					<h6 class="my-auto">Zip Code</h6>
					<p><?php echo $row_addr["zip_code"]; ?></p>
				</div>
			</div>

		</div>
		<div class="col-12 col-md-1 borderelative borderRight ">
			<div class="card bg-none border-none d-flex justify-content-center h-100">
				<p><?php echo $row_addr["tax_id"]; ?></p>
			</div>
		</div>
		<div class="col-12 col-md-1 position-relative bo borderelative borderRight">
			<div class="card bg-none border-none d-flex justify-content-center h-100">
				<div class="radio-item">
					<input class="is_billing_addr" id="billing_<?php echo $addr_id; ?>" type="radio" name="is_billing_addr" name11="is_billing_addr_<?php echo $addr_id; ?>" 
					<?php if ($row_addr["is_billing_addr"] == "1") {
																																						                                                          echo "checked";
														} ?> onclick="return setDefaultBilling(<?php echo $addr_id; ?>);">
					<label for="billing_<?php echo $addr_id; ?>"> </label>
				</div>
			</div>
		</div>

		<div class="col-12 col-md-1 position-relative borderelative borderRight">
			<div class="card bg-none border-none d-flex justify-content-center h-100">
				<div class="radio-item">
					<input class="is_deliver_addr" id="deliver_<?php echo $addr_id; ?>" type="radio"  name="is_deliver_addr" name11="is_deliver_addr_<?php echo $addr_id; ?>" <?php if ($row_addr["is_deliver_addr"] == "1") {
																																						echo "checked";		} ?> onclick="return setDefaultDeliver(<?php echo $addr_id; ?>);">
					<label for="deliver_<?php echo $addr_id; ?>"> </label>
				</div>
			</div>
		</div>

		<div class="col-12 col-md-1  ">
			<div class="card  bg-none border-none d-flex justify-content-center h-100">
				<!-- <button type="button" class="btn themeBtn2grey iconBTn XSmall" onclick="return editAddrInfo(<?php echo $addr_id; ?>);"  data-bs-toggle="modal"  data-bs-target="#newAddressModal" style="    width: 5vw;
">
					<figure class="m-0"><img src="images/vector/editBlack.png" alt="" style="width: 16px;"></figure> <span class="noneOnscreen">Edit</span>
				</button> -->

				<button type="button" class="btn themeBtn2grey iconBTn XSmall" onclick="return editAddrInfo(<?php echo $addr_id; ?>);"  style="    width: 5vw;">
			<figure class="m-0"><img src="images/vector/editBlack.png" alt="" style="width: 16px;"></figure> <span class="noneOnscreen">Edit</span>
				</button>
				<button type="button" class="btn themeBtn2grey iconBTn XSmall" onclick="return deleteAddrInfo(<?php echo $addr_id; ?>);">
					<figure class="m-0"><img src="images/vector/delBlack.png" alt="" style="width: 16px;"></figure> <span class="noneOnscreen">Remove</span>
				</button>

			</div>
		</div>
	</div>

<?php
	$n_count_row++;
}
?>