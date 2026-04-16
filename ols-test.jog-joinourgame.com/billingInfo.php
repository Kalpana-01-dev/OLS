<?php

include('check-session.php');

include('db.php');

?>

<style>
   .gridForm{
        gap: 5px 10px; 
    }
    .billingInfoPage .themeBtn2grey { 
    gap: 4px; 
}
.gridForm label { 
    margin-bottom: 4px;
}
.billingInfoPage .themeBtn2grey{
    width: 100% !important;
}
</style>

<div class="container-fluid p-0 h-100 billingInfoPage">

    <div class="innerMainContent">

        <div class=" defaultHeader position-relative">
            
            <div class="pageHeader">

                <h2>Billing Info</h2>
                
                <p>Select billing and delivery address for your orders. </p>
            </div>

            <div class="goBackBtn  " id="newUserLink">

                <button type="button" class="btn themeBtn2 iconBTn XSmall"  onclick="return prepareNewAddress();">

                    <figure class="m-0"><img src="images/vector/add.png" alt=""></figure> Address

                </button>



            </div>

        </div>



        <div class="billingInfoTable p-0   ">

            <div class="toast w-100 bg-none" id="myToast" role="alert" aria-live="assertive" aria-atomic="true"

                data-bs-delay="500000">

                <div class="toast-header text-start">

                    <p class="m-0 text-start d-flex gap-3">

                    <figure class="mx-2"><img src="images/vector/notification.png" alt=""></figure> On

                    this page you

                    can edit your billing information as well as add and

                    maintain a list of

                    new

                    / additional addresses for billing or delivery. When you are ready to start a new order

                    please select the appropriate addresses: one for billing and one for delivery address to

                    populate your new order form.</p>

                    <figure><img src="images/vector/close.png" alt="" class="btn-close" data-bs-dismiss="toast"

                            aria-label="Close"></figure>

                </div>

            </div>



        </div>

        <div class="billingInfoTable">

            <div class="row infoHeader">

                <div class="col-4   text-start borderRight">

                    <h6 class="XSmall m-0">Contact</h6>

                </div>

                <div class="col-4  text-start borderRight">

                    <h6 class="XSmall  ">Address</h6>

                </div>

                <div class="col-1 borderRight">

                    <h6 class="XSmall ">TAX ID</h6>

                </div>

                <div class="col-1 borderRight">

                    <h6 class="XSmall    ">Billing</h6>

                </div>

                <div class="col-1 borderRight">

                    <h6 class="XSmall    ">Delivery</h6>

                </div>

                <div class="col-1">

                    <h6 class="XSmall   ">Action</h6>

                </div>

            </div>

            <div class="    activeInfoBody " id="billing_addr_content">



                <!-- <div class="col-4 text-start borderRight borderLeft">

                    <div class="card bg-none border-none">

                        <div class="gridCustom2">

                            <h6>Company</h6>

                            <p>Fisher and Henderson Co</p>

                        </div>

                        <div class="gridCustom2">

                            <h6 class="my-auto">Contact</h6>

                            <p>Voluptate eum elit in quis quas nihil unde voluptatum ullam cupidatat voluptatum

                                ut

                                dolore dolor</p>

                        </div>

                        <div class="gridCustom2">

                            <h6 class="my-auto">Contact</h6>

                            <p>Voluptate eum elit in quis quas nihil unde voluptatum ullam cupidatat voluptatum

                                ut

                                dolore dolor</p>

                        </div>

                        <div class="gridCustom2">

                            <h6 class="my-auto">Tel.</h6>

                            <p>Et dolor sint ex qui</p>

                        </div>

                    </div>



                </div>

                <div class="col-4  text-start borderRight  ">

                    <div class="card  bg-none border-none d-flex justify-content-center h-100">

                        <div class="gridCustom2">

                            <h6 class="my-auto">Address</h6>

                            <p>Fisher and Henderson Co</p>

                        </div>

                        <div class="gridCustom2">

                            <h6 class="my-auto">City</h6>

                            <p>Voluptate eum elit in quis quas nihil unde voluptatum ullam cupidatat voluptatum

                                ut

                                dolore dolor</p>

                        </div>

                        <div class="gridCustom2">

                            <h6 class="my-auto">Country</h6>

                            <p>Et dolor sint ex qui</p>

                        </div>

                        <div class="gridCustom2">

                            <h6 class="my-auto">Zip Code</h6>

                            <p>heryt@mailinator.com</p>

                        </div>

                    </div>



                </div>

                <div class="col-1    borderelative borderRight ">

                    <div class="card bg-none border-none d-flex justify-content-center h-100">

                        <p>Test</p>

                    </div>

                </div>

                <div class="col-1   position-relative bo borderelative borderRight">

                    <div class="card  bg-none border-none d-flex justify-content-center h-100">

                        <div class="radio-item"><input name="radio" id="radio1" type="radio"><label

                                for="radio1"></label>

                            </label></div>

                    </div>

                </div>

                <div class="col-1  position-relative borderelative borderRight ">

                    <div class="card  bg-none border-none d-flex justify-content-center h-100">

                        <div class="radio-item"><input name="radio" id="radio2" type="radio"><label

                                for="radio2">

                            </label></div>

                    </div>

                </div>

                <div class="col-1    ">

                    <div class="card  bg-none border-none d-flex justify-content-center h-100">

                        <h6 class="XSmall m-0">Action</h6>

                    </div>

                </div> -->



            </div>

        </div>



        <div class="newAddressForm d-none" id="newUserForm">

            <div class="boxes">

                <form action="">

                    <div class="formTitle d-flex align-items-center flex-row">

                        <h6 class="Small m-0">Fill details of your new address. </h6>

                        <span class="sm-Btn" id="cancelBtn">

                            <figure class="m-0"><img src="images/vector/close2.png" alt=""></figure>

                        </span>

                    </div>



                    <fieldset class="grid2 singleFrom">

                        <div class="form-group column2">

                            <label for="">Company</label>

                            <input type="text" name=" " value=" " placeholder=" ">

                        </div>

                        <div class="form-group column2">

                            <label for="">Contact</label>
                            <input type="text" name=" " value=" " placeholder=" ">

                        </div>



                        <div class="form-group column2">

                            <label for="">Address</label>

                            <input type="text" name=" " value=" " placeholder=" ">

                        </div>



                        <div class="form-group">

                            <label for="">City</label>

                            <input type="text" name=" " value=" " placeholder=" ">

                        </div>

                        <div class="form-group">

                            <label for="">ZipCode</label>

                            <input type="text" name="" value=" " placeholder=" ">

                        </div>

                        <div class="form-group column2">

                            <label for="">Email</label>

                            <input type="email" name=" " value=" " placeholder=" ">

                        </div>

                        <div class="form-group column2">

                            <label for="">Tel.</label>



                            <input type="text" name=" " value=" " placeholder=" ">

                        </div>

                        <div class="form-group column2">

                            <label for="">TAX-ID</label>

                            <input type="text" name=" " value=" " placeholder=" ">

                        </div>

                    </fieldset>



                    <div class="formTitle d-flex align-items-center flex-row">

                        <div class="grid2">

                            <div class="goBackBtn themeBtn2grey">

                                <a href="#" class="goback switch-tab" data-target="#order">Go

                                    Cancel</a>

                            </div>

                            <a href="#" class="themeBtn switch-tab" data-target="#order">Save and

                                Submit</a>

                        </div>

                    </div>

                </form>

            </div>

        </div>

    </div>

    <div class="main-content-footer">

        <a href="">Copyright © 2020 JOGSPORTS. All rights reserved. </a>

    </div>

</div>

<!-- Modal -->

<div class="modal fade" id="newAddressModal" tabindex="-1" aria-labelledby="modal_form_title" aria-hidden="true">

    <div class="modal-dialog smallModal">

        <div class="modal-content">

            <div class="modal-header">

                <h1 class="modal-title fs-5" id="modal_form_title">Add New Address</h1>

                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>

            </div>

            <div class="modal-body">

                <form class="addr_add_form" id="form_new_addr">

                    <div class="row">



                        <div class="grid2 gridForm">

                            <div class="form-group   ">

                                <label for=""> Company</label>

                                <input type="text" name="company_name" id="edit_company_name" class="form-control" maxlength="150" placeholder="Add Company Name..">

                                <i id="req_company_name" class="fa fa-exclamation-triangle"></i>

                            </div>

                            <div class="form-group   ">

                                <label for=""> Contact</label>

                                <input type="text" name="contact" id="edit_contact" class="form-control" maxlength="200" placeholder="Add Contact Number..">

                                <i id="req_contact" class="fa fa-exclamation-triangle"></i>

                            </div>



                            <div class="form-group   ">

                                <label for=""> City</label>

                                <input type="text" name="city" id="edit_city" class="form-control" maxlength="80" placeholder="Add Your City..">

                                <i id="req_city" class="fa fa-exclamation-triangle"></i>

                            </div>

                            <div class="form-group   ">

                                <label for=""> Country</label>

                                <input type="text" name="country" id="edit_country" class="form-control" maxlength="50" placeholder="Add Your Country..">

                                <i id="req_country" class="fa fa-exclamation-triangle"></i>

                            </div>

                            <div class="form-group   ">

                                <label for=""> Zipcode</label>

                                <input type="text" name="zipcode" id="edit_zipcode" class="form-control" maxlength="20" placeholder="Add Zip Code..">

                                <i id="req_zipcode" class="fa fa-exclamation-triangle"></i>

                            </div>

                            <div class="form-group   ">

                                <label for=""> Tel.</label>

                                <input type="text" name="tel" id="edit_tel" class="form-control" maxlength="30" placeholder="Add Telephone Number..">

                                <i id="req_tel" class="fa fa-exclamation-triangle"></i>

                            </div>

                            <div class="form-group   ">

                                <label for=""> Email</label>

                                <input type="text" name="email_info" id="edit_email_info" class="form-control" maxlength="200" placeholder="Add Your Email..">

                                <i id="req_email_info" class="fa fa-exclamation-triangle"></i>

                            </div>

                            <div class="form-group  ">

                                <label for=""> TAX ID</label>

                                <input type="text" name="tax_no" id="edit_tax_no" class="form-control" maxlength="30" placeholder="Add Your TAX -ID..">

                                <input type="hidden" name="edit_addr_id" id="edit_addr_id">

                            </div>

                            <div class="form-group  column2 ">

                                <label for=""> Address</label>

                                <textarea name="address_info" id="edit_address_info" class="form-control"></textarea>

                                <i id="req_address_info" class="fa fa-exclamation-triangle"></i>

                            </div>

                        </div>

                    </div>

                </form>

            </div>

            <div class="modal-footer">







                <button type="button" class="btn iconBTn themeBtn2grey" data-bs-dismiss="modal">

                    <figure class="m-0"><img src="images/vector/cancel.png" alt=""></figure> Close

                </button>

                <button type="button" class="btn iconBTn themeBtn" id="btn_submit_address" onclick="return saveAddressInfo();">

                    Submit <figure class="m-0"><img src="images/vector/nextBtn.png" alt=""></figure>

                </button>

            </div>

        </div>

    </div>

</div>





<!-- <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script> -->
<!-- <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script> -->

<script type="text/javascript">
   

    showBillingInfo();



    function checkValue() {



        $('.fa-exclamation-triangle').hide();



        var n_count = 0;

        //if($('#edit_company_name').val()==""){ $('#req_company_name').show(); n_count++; }

        if ($('#edit_contact').val() == "") {

            $('#req_contact').show();

            n_count++;

        }

        if ($('#edit_address_info').val() == "") {

            $('#req_address_info').show();

            n_count++;

        }

        if ($('#edit_city').val() == "") {

            $('#req_city').show();

            n_count++;

        }

        if ($('#edit_country').val() == "") {

            $('#req_country').show();

            n_count++;

        }

        if ($('#edit_zipcode').val() == "") {
            

            $('#req_zipcode').show();

            n_count++;

        }

        if ($('#edit_tel').val() == "") {

            $('#req_tel').show();

            n_count++;

        }

        if ($('#edit_email_info').val() == "") {

            $('#req_email_info').show();

            n_count++;

        }



        if (n_count > 0) {

            return false;

        } else {

            return true;

        }



    }



    function editAddrInfo(addr_id) {
        $('#newAddressModal').modal('show');

        $('#modal_form_title').html('Edit Address');

        $('#btn_submit_address').attr("onclick", "return saveEditAddressInfo();");



        $('.fa-exclamation-triangle').hide();



        $.ajax({

            type: "POST",

            dataType: "json",

            url: "ajax/billing/get_billing_info.php",

            data: {

                "addr_id": addr_id

            },

            success: function(resp) {



                if (resp.result == "success") {





                    $('#edit_addr_id').val(addr_id);



                    $('#edit_company_name').val(resp.company_name);

                    $('#edit_contact').val(resp.contact);

                    $('#edit_address_info').val(resp.address_info);

                    $('#edit_city').val(resp.city);

                    $('#edit_country').val(resp.country);

                    $('#edit_zipcode').val(resp.zipcode);

                    $('#edit_tel').val(resp.tel);

                    $('#edit_email_info').val(resp.email_info);

                    $('#edit_tax_no').val(resp.tax_no);





                } else {

                    alert(resp.msg);

                }

            }

        });



    }



    function saveEditAddressInfo() {



        if (checkValue()) {



            $.ajax({

                type: "POST",

                dataType: "json",

                url: "ajax/billing/save_edit_billing_info.php",

                data: $('#form_new_addr').serialize(),

                success: function(resp) {



                    if (resp.result == "saved") {



                        showBillingInfo();

                          $('#form_new_addr').trigger("reset");
                           $('#newAddressModal').modal('hide');
                        


                    } else {

                        alert(resp.msg);

                    }

                }

            });



        } else {

            alert("Please input required info.");

        }

    }



    function prepareNewAddress() {

        $('#newAddressModal').modal('show');
        $('#modal_form_title').html('Add New Address');

        $('#btn_submit_address').attr("onclick", "return saveNewAddressInfo();");

        $('#form_new_addr').trigger("reset");



        $('.fa-exclamation-triangle').hide();

    }



    function saveNewAddressInfo() {

        if (checkValue()) {
            $.ajax({

                type: "POST",

                dataType: "json",

                url: "ajax/billing/save_billing_info.php",

                data: $('#form_new_addr').serialize(),

                success: function(resp) {



                    if (resp.result == "saved") {



                        showBillingInfo();

                        $('#form_new_addr').trigger("reset");
                        $('#newAddressModal').modal("hide");
                    



                    } else {

                        alert(resp.msg);

                    }

                }

            });



        } else {

            alert("Please input required info.");

        }

    }



    function showBillingInfo() {



        $('#billing_addr_content').html('<i class="fa fa-cog fa-spin fa-1x fa-fw"></i> Loding...');



        $.ajax({

            type: "POST",

            dataType: "html",

            url: "ajax/billing/show_billing_info.php",

            success: function(resp) {



                $('#billing_addr_content').html(resp);



            }

        });



    }



    function deleteAddrInfo(addr_id) {



        if (confirm("Removing Address. Confirm?")) {

            $.ajax({

                type: "POST",

                dataType: "json",

                url: "ajax/billing/delete_info.php",

                data: {

                    "addr_id": addr_id

                },

                success: function(resp) {



                    if (resp.result == "success") {



                        showBillingInfo();



                    } else {

                        alert(resp.msg);

                    }

                }

            });

        }



    }



    function setDefaultBilling(addr_id) {

        $.ajax({

            type: "POST",

            dataType: "json",

            url: "ajax/billing/set_default_billing.php",

            data: {

                "addr_id": addr_id

            },

            success: function(resp) {
                if (resp.result != "success") {
                    alert(resp.msg);

                }

            }

        });



    }



    function setDefaultDeliver(addr_id) {



        $.ajax({

            type: "POST",

            dataType: "json",

            url: "ajax/billing/set_default_deliver.php",

            data: {

                "addr_id": addr_id

            },

            success: function(resp) {



                if (resp.result != "success") {

                    alert(resp.msg);

                }

            }

        });



    }

</script>

<!-- <script>

    var toastEl = document.getElementById('myToast');

    var toast = new bootstrap.Toast(toastEl);

    toast.show(); // Show the toast 

</script>



<script>

    $(document).ready(function () {

        // When New User link is clicked

        $('#newUserLink').click(function (e) {

            e.preventDefault(); // Prevent default link behavior

            $('#newUserLink').addClass('d-none'); // Hide New User link

            $('#newUserForm').removeClass('d-none'); // Show the form

        });



        // When Cancel button is clicked

        $('#cancelBtn').click(function (e) {

            e.preventDefault(); // Prevent default link behavior

            $('#newUserForm').addClass('d-none'); // Hide the form

            $('#newUserLink').removeClass('d-none'); // Show New User link

        });

    }); 

</script> -->