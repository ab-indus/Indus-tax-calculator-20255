@extends('admin_frontend.master')
@section('content')

    
 <div class="content-wrapper">        
        
        {{-- step3 card --}}
        <div class="card" id="Step3" style="display: block">
            <div class="card-body">
                <h4 class="card-title">Assets Sold</h4>
                {{-- <p class="card-description"> </p> --}}




                <br>
                <!-- Assets Bought this Tax Year Section -->
                <div class="row" id="assets-sold-section">
                    
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Assets Sold this Tax Year</label>
                            <div class="radio-group">
                                <input type="radio" id="assets_sold_yes" name="assets_sold" value="yes">
                                <label for="" class="radio-label">Yes</label>
                                <input type="radio" id="assets_sold_no" name="assets_sold" value="no">
                                <label for="" class="radio-label">No</label>
                            </div>
                        </div>
                    </div>
                
                    <div id="asset-type-box-sold" style="display: none">

                        {{-- add buttons --}}
                        <div class="row">

                            <div class="col-md-3">
                                {{-- <button id="add-asset-bought" type="button" class="btn btn-primary mt-4">Add Assets Bought this Year</button> --}}
                            </div>
                
                            {{-- <div class="col-md-3">
                                <button id="add-asset-sold" type="button" class="btn btn-primary mt-4">Add Assets Sold this Year</button>
                            </div> --}}

                        </div>
                        <br>

                        {{-- <div id="assets-bought-fields-wrapper">
                            <!-- This is where cloned asset fields will be appended -->
                        </div> --}}

                        <div id="assets-sold-fields-wrapper">
                            <!-- This is where cloned asset fields for sold assets will be appended -->
                        </div>

                        {{-- asset-bought-box --}}


   


                        <!-- Hidden template for cloning sold assets -->
                        <div id="assets-sold-fields-template" style="display: none">
                            <div class="assets-sold-fields">
                                <div class="row sold-asset-fields">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="sold_asset_type">Sold Asset Type</label>
                                            <select class="form-control sold_asset_type" name="sold_asset_type[]">
                                                <option value="" selected disabled>Select Sold Asset Type</option>
                                                <option value="Real Estate">Real Estate</option>
                                                <option value="Motorcycle /Car">Motorcycle /Car</option>
                                                <option value="Gold">Gold</option>
                                                <option value="Precious Possessions">Precious Possessions</option>
                                                <option value="Non-Business Investment">Non-Business Investment</option>
                                                <option value="Non-Business Equipment">Non-Business Equipment</option>
                                                <option value="Non-Business Animal">Non-Business Animal</option>
                                                <option value="House Hold Effect">House Hold Effect</option>
                                                <option value="Personal Items">Personal Items</option>
                                                <option value="Other Assets">Other Assets</option>
                                                <option value="Assets in Others Name">Assets in Others Name</option>
                                                <option value="Assets outside Pakistan">Assets outside Pakistan</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>

                                <!-- Placeholder for dynamic asset sold fields -->
                                <div class="dynamic-sold-asset-fields"></div>
                                <br>
                            </div>
                        </div>

                        {{-- hidden sold end --}}

                  

                        <div id="sold-add-div" class="col-md-3">
                            {{-- <button id="bought-add-btn" type="button" class="btn btn-primary mt-4">Add More Assets </button> --}}

                            <button id="sold-add-btn" type="button" class="btn btn-info mt-4">Add More Assets Sold this Year</button>

                        </div>

                        {{-- asset-sold-box --}}

                        <div id="assets-sold-box">
                                                    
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
            $('input[name="assets_sold"]').on('change', function () {
                if ($(this).val() === 'yes') {
                    $('#asset-type-box-sold').slideDown();
                    $('#assets-sold-fields-wrapper').append($('#assets-sold-fields-template').html());

                    // edit
                } else if ($(this).val() === 'no') {
                    $('#asset-type-box-sold').slideUp();
                }
            });

            // Toggle the display of the #assets-bought-fields div on button click
            $('#add-asset-sold').on('click', function () {
                $('#assets-sold-fields').toggle(); // Toggle visibility
            });


        });

</script>

{{-- sold --}}
<script>

        $(document).ready(function() {
        // Show the sold asset fields on clicking "Add Assets Sold this Year"
        $('#add-asset-sold').on('click', function () {
            $('#assets-sold-fields-wrapper').append($('#assets-sold-fields-template').html());
        });

        // Handle cloning for "Add More Assets Sold"
        $('#sold-add-btn').on('click', function () {
            $('#assets-sold-fields-wrapper').append($('#assets-sold-fields-template').html());
        });

        // Dynamically show fields based on selected sold asset type
        $(document).on('change', '.sold_asset_type', function() {
            var soldAssetType = $(this).val();
            var dynamicSoldFieldsContainer = $(this).closest('.assets-sold-fields').find('.dynamic-sold-asset-fields');
            dynamicSoldFieldsContainer.empty(); // Clear previous fields
            
       // Generate fields based on the selected sold asset type
        switch (soldAssetType) {
            case 'Real Estate':
                dynamicSoldFieldsContainer.append(`
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="purchase_amount_sold">Purchase Amount</label>
                                <input type="number" class="form-control" name="purchase_amount_sold[]" />
                            </div>

                            <div class="form-group">
                                <label for="area_sold">Area</label>
                                <input type="text" class="form-control" name="area_sold[]" />
                            </div>

                                <div class="form-group">
                                    <label for="tax_paid_on_sold">Tax Paid on Sale </label>
                                    <input type="number" class="form-control" name="tax_paid_on_sold[]" />
                                </div>


                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="location_sold">Detailed Address/Location</label>
                                <input type="text" class="form-control" name="location_sold[]" />
                            </div>
                            <div class="form-group">
                                <label for="sale_price_sold">Sale Price</label>
                                <input type="number" class="form-control" name="sale_price_sold[]" />
                            </div>

                            <div class="form-group">
                                <label for="tax_paid_on_sale_sold">Tax Paid on Sale</label>
                                <input type="number" class="form-control" name="tax_paid_on_sale_sold[]" />
                            </div>

                        </div>
                    </div>
                `);
                break;
            case 'Motorcycle /Car':
                dynamicSoldFieldsContainer.append(`
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="purchase_amount_sold">Purchase Amount</label>
                                <input type="number" class="form-control" name="purchase_amount_sold[]" />
                            </div>
                            <div class="form-group">
                                <label for="registration_number_sold">Registration Number</label>
                                <input type="text" class="form-control" name="registration_number_sold[]" />
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="make_sold">Make</label>
                                <input type="text" class="form-control" name="make_sold[]" />
                            </div>
                            <div class="form-group">
                                <label for="model_sold">Model</label>
                                <input type="text" class="form-control" name="model_sold[]" />
                            </div>
                            <div class="form-group">
                                <label for="sale_price_sold">Sale Price</label>
                                <input type="number" class="form-control" name="sale_price_sold[]" />
                            </div>
                        </div>
                    </div>
                `);
                break;
            case 'Gold':
                dynamicSoldFieldsContainer.append(`
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="purchase_amount_sold">Purchase Amount</label>
                                <input type="number" class="form-control" name="purchase_amount_sold[]" />
                            </div>
                            <div class="form-group">
                                <label for="quantity_sold">Quantity</label>
                                <input type="text" class="form-control" name="quantity_sold[]" />
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="sale_price_sold">Sale Price</label>
                                <input type="text" class="form-control" name="sale_price_sold[]" />
                            </div>
                        </div>
                    </div>
                `);
                break;
            case 'Precious Possessions':
                dynamicSoldFieldsContainer.append(`
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="details_sold">Details</label>
                                <input type="text" class="form-control" name="details_sold[]" />
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="amount_sold">Amount</label>
                                <input type="number" class="form-control" name="amount_sold[]" />
                            </div>
                        </div>
                    </div>
                `);
                break;
            // Continue similarly for other cases...
            // Add two-column layout and append 'sold' to input names
            case 'Non-Business Investment':
            case 'Non-Business Equipment':
            case 'Non-Business Animal':
            case 'Assets outside Pakistan':

            

                dynamicSoldFieldsContainer.append(`
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="details_sold">Details</label>
                                <input type="text" class="form-control" name="details_sold[]" />
                            </div>
                            <div class="form-group">
                                <label for="amount_sold">Purchase Amount</label>
                                <input type="number" class="form-control" name="amount_sold[]" />
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="sale_price_sold">Sale Price</label>
                                <input type="number" class="form-control" name="sale_price_sold[]" />
                            </div>
                        </div>
                    </div>
                `);
                break;

                case 'Precious Possessions':
                dynamicSoldFieldsContainer.append(`
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="details_sold">Details</label>
                                <input type="text" class="form-control" name="details_sold[]" />
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="amount_sold">Amount</label>
                                <input type="number" class="form-control" name="amount_sold[]" />
                            </div>
                        </div>
                    </div>
                `);
                break; 
                case 'House Hold Effect':
                case 'Personal Items':
                case 'Other Assets':

                dynamicSoldFieldsContainer.append(`
                    <div class="row">
                       

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="amount_sold">Sale Amount</label>
                                <input type="number" class="form-control" name="sale_amount_sold[]" />
                            </div>
                        </div>
                    </div>
                `);
                break;

                case 'Assets in Others Name':

                dynamicSoldFieldsContainer.append(`
                <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="details_sold">Details</label>
                                <input type="text" class="form-control" name="details_sold[]" />
                            </div>
                            <div class="form-group">
                                <label for="amount_sold">Purchase Amount</label>
                                <input type="number" class="form-control" name="amount_sold[]" />
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="sale_price_sold">Sale Price</label>
                                <input type="number" class="form-control" name="sale_price_sold[]" />
                            </div>

                            <div class="form-group">
                                <label for="tax_paid_on_sale_sold">Tax Paid</label>
                                <input type="number" class="form-control" name="tax_paid_sold[]" />
                            </div>


                        </div>

     

                    </div>
                `);
                break;
            // ... Continue for the other asset types
            default:
                break;
        }

        });
    });


</script>
{{-- sold end --}}






    
@endsection