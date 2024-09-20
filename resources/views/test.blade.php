@extends('admin_frontend.master')
@section('content')

    
 <div class="content-wrapper">        
        
        {{-- step3 card --}}
        <div class="card" id="Step3" style="display: block">
            <div class="card-body">
                <h4 class="card-title">Assets Bought</h4>
                {{-- <p class="card-description"> </p> --}}




                <br>
                <!-- Assets Bought this Tax Year Section -->
                <div class="row" id="assets-bought-section">
                    
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Assets Bought this Tax Year</label>
                            <div class="radio-group">
                                <input type="radio" id="assets_bought_yes" name="assets_bought" value="yes">
                                <label for="assets_bought_yes" class="radio-label">Yes</label>
                                <input type="radio" id="assets_bought_no" name="assets_bought" value="no">
                                <label for="assets_bought_no" class="radio-label">No</label>
                            </div>
                        </div>
                    </div>
                
                    <div id="asset-type-box" style="display: none">

                       

                        <div id="assets-bought-fields-wrapper">
                            <!-- This is where cloned asset fields will be appended -->
                        </div>

                    

                        {{-- asset-bought-box --}}


                        <!-- Hidden template for cloning -->
                        <div id="assets-bought-fields-template" style="display: none">
                            <div class="assets-bought-fields">
                                <div class="row asset-fields">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="asset_type">Bought Asset Type</label>
                                            <select class="form-control asset_type" name="asset_type[]">
                                                <option value="" selected disabled>Select Asset Type</option>
                                                <option value="Real Estate">Real Estate</option>
                                                <option value="Motor Cycle/Cars">Motor Cycle/Cars</option>
                                                <option value="Gold">Gold</option>
                                                <option value="Precious Processions">Precious Processions</option>
                                                <option value="Non Business Investments">Non Business Investments</option>
                                                <option value="Non Business Equipment">Non Business Equipment</option>
                                                <option value="Non Business Animals">Non Business Animals</option>
                                                <option value="Household Effects">Household Effects</option>
                                                <option value="Personal Items">Personal Items</option>
                                                <option value="Other Assets">Other Assets</option>
                                                <option value="Assets in Others Name">Assets in Others Name</option>
                                                <option value="Assets Outside Pakistan">Assets Outside Pakistan</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>

                                <!-- Placeholder for dynamic asset fields -->
                                <div class="dynamic-asset-fields"></div>
                                {{-- <br> --}}

                            </div>
                        </div>



                  

                        <div id="bought-add-div" class="col-md-3">
                            <button id="bought-add-btn" type="button" class="btn btn-primary mt-4">Add More Assets </button>

                            {{-- <button id="sold-add-btn" type="button" class="btn btn-info mt-4">Add More Assets Sold this Year</button> --}}

                        </div>

           








                    </div>






                </div>
                {{-- assets box end --}}





                <br>
                <div class="col-12 grid-margin">
                    <button type="button" id="btn13" class="btn btn-info mr-2">Back </button>
                    <button type="button" id="btn3" class="btn btn-primary mr-2">Next </button>
                </div>

            </div>
        </div>
        {{-- step3 card end --}}
    
    
    
    
    <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>

    <style>
        .radio-group {
            display: flex;
            gap: 10px;
            align-items: center;
        }
        .radio-label {
            margin-left: 5px;
            margin-right: 20px;
        }
        #asset-type-box {
            margin-top: 20px;
        }
    </style>
    
<script>
        $(document).ready(function () {
            $('input[name="assets_bought"]').on('change', function () {
                if ($(this).val() === 'yes') {
                    $('#asset-type-box').slideDown();
                    $('#assets-bought-fields-wrapper').append($('#assets-bought-fields-template').html());

                    // edit
                } else if ($(this).val() === 'no') {
                    $('#asset-type-box').slideUp();
                }
            });

            // Toggle the display of the #assets-bought-fields div on button click
            $('#add-asset-bought').on('click', function () {
                $('#assets-bought-fields').toggle(); // Toggle visibility
            });


        });

</script>





<script>

$(document).ready(function() {
    // Show the asset fields on clicking "Add Assets Bought this Year"
    $('#add-asset-bought').on('click', function () {
        $('#assets-bought-fields-wrapper').append($('#assets-bought-fields-template').html());
    });


    // Handle cloning on button click
    $('#bought-add-btn').on('click', function () {
        // Clone the template and append it to the wrapper
        $('#assets-bought-fields-wrapper').append($('#assets-bought-fields-template').html());
    });

    // Dynamically show asset-specific fields based on asset type
    $(document).on('change', '.asset_type', function() {
        var assetType = $(this).val();
        var dynamicFieldsContainer = $(this).closest('.assets-bought-fields').find('.dynamic-asset-fields');
        dynamicFieldsContainer.empty(); // Clear previous fields
        
        // Generate fields based on the selected asset type
        switch (assetType) {
        case 'Real Estate':
            dynamicFieldsContainer.append(`
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="purchase_amount">Purchase Amount</label>
                            <input type="number" class="form-control" name="purchase_amount[]" />
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="area">Area</label>
                            <input type="text" class="form-control" name="area[]" />
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="location">Detailed Address/Location</label>
                            <input type="text" class="form-control" name="location[]" />
                        </div>
                    </div>
                   
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="tax_paid_on_sale">Tax Paid on Purchase </label>
                            <input type="number" class="form-control" name="tax_paid_on_purchase[]" />
                        </div>
                    </div>

                </div>
            `);
            break;
        case 'Motor Cycle/Cars':
            dynamicFieldsContainer.append(`
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="purchase_amount">Purchase Amount</label>
                            <input type="number" class="form-control" name="purchase_amount[]" />
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="registration_number">Registration Number</label>
                            <input type="text" class="form-control" name="registration_number[]" />
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="make">Make</label>
                            <input type="text" class="form-control" name="make[]" />
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="model">Model</label>
                            <input type="text" class="form-control" name="model[]" />
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="tax_paid_on_purchase">Tax Paid on Purchase</label>
                            <input type="number" class="form-control" name="tax_paid_on_purchase[]" />
                        </div>
                    </div>
                </div>
            `);
            break;
        case 'Gold':
            dynamicFieldsContainer.append(`
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="purchase_amount">Purchase Amount</label>
                            <input type="number" class="form-control" name="purchase_amount[]" />
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="quantity">Quantity</label>
                            <input type="text" class="form-control" name="quantity[]" />
                        </div>
                    </div>
                </div>
            `);
            break;
        case 'Precious Processions':
        case 'Non Business Investments':
        case 'Non Business Equipment':
        case 'Non Business Animals':
        case 'Assets in Others Name':
        case 'Assets Outside Pakistan':
        dynamicFieldsContainer.append(`
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="details">Details</label>
                            <input type="text" class="form-control" name="details[]" />
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="purchase_amount">Purchase Amount</label>
                            <input type="number" class="form-control" name="purchase_amount[]" />
                        </div>
                    </div>
                   
                </div>
            `);
            break;


        case 'Household Effects':
        case 'Personal Items':
        case 'Other Assets':
            dynamicFieldsContainer.append(`
                <div class="row">
                   
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="purchase_amount">Purchase Amount</label>
                            <input type="number" class="form-control" name="purchase_amount[]" />
                        </div>
                    </div>
                  
                  

                </div>
            `);
            break;
        // Add more cases for other asset types as needed
    }

    });
});

</script>

    
@endsection