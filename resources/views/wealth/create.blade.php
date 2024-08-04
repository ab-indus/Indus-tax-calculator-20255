@extends('admin_frontend.master')
@section('content')

    
 <div class="content-wrapper">
<form action="{{ url('Wealth/Statement')}}" method="Get" enctype="multipart/form-data">
@csrf

    <div class="card my-2" id="cloneILPContainer">
    <div class="card-body">

        <h4 class="card-title">Wealth Statement  </h4>
         <p class="card-description"></p>


        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label>
                            <input type="checkbox" name="propertyType" value="agricultural" class="property-type-checkbox"> Agricultural Property
                        </label>
                    </div>
                    <div id="agricultural-fields" class="property-fields">
                        <div class="form-group">
                            <label for="agriculturalNumber">Number</label>
                            <input type="number" class="form-control asset-income" id="agriculturalNumber">
                        </div>
                        <div class="form-group">
                            <label for="agriculturalAddress">Address</label>
                            <input type="text" class="form-control" id="agriculturalAddress">
                        </div>
                        <div class="form-group">
                            <label for="agriculturalArea">Area and other details</label>
                            <input type="text" class="form-control" id="agriculturalArea">
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label>
                            <input type="checkbox" name="propertyType" value="commercial" class="property-type-checkbox"> Commercial /Industrial / Residential Property (Non-Business)
                        </label>
                    </div>
                    <div id="commercial-fields" class="property-fields">
                        <div class="form-group">
                            <label for="commercialNumber">Number</label>
                            <input type="number" class="form-control asset-income" id="commercialNumber">
                        </div>
                        <div class="form-group">
                            <label for="commercialAddress">Address</label>
                            <input type="text" class="form-control" id="commercialAddress">
                        </div>
                        <div class="form-group">
                            <label for="commercialArea">Area and other details</label>
                            <input type="text" class="form-control" id="commercialArea">
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label>
                            <input type="checkbox" name="propertyType" value="business" class="property-type-checkbox"> Business Capital
                        </label>
                    </div>
                    <div id="business-fields" class="property-fields">
                        <div class="form-group">
                            <label for="businessNumber">Number</label>
                            <input type="number" class="form-control asset-income" id="businessNumber">
                        </div>
                        <div class="form-group">
                            <label for="businessName">Business Name</label>
                            <input type="text" class="form-control" id="businessName">
                        </div>
                    </div>
                </div>
            </div>

        </div>

        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label>
                            <input type="checkbox" name="propertyType" value="equipment" class="property-type-checkbox"> Equipment (Non-Business)
                        </label>
                    </div>
                    <div id="equipment-fields" class="property-fields">
                        <div class="form-group">
                            <label for="equipmentNumber">Number</label>
                            <input type="number" class="form-control asset-income" id="equipmentNumber">
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label>
                            <input type="checkbox" name="propertyType" value="animal" class="property-type-checkbox"> Animal (Non-Business)
                        </label>
                    </div>
                    <div id="animal-fields" class="property-fields">
                        <div class="form-group">
                            <label for="animalNumber">Number</label>
                            <input type="number" class="form-control asset-income" id="animalNumber">
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label>
                            <input type="checkbox" name="propertyType" value="investment" class="property-type-checkbox"> Investment (Non-Business) (Account / Annuity / bond / certificate / deposit / fund / bond / certificate / debentures / deposit / fund/ instrument/ policy / share / Unit etc)
                        </label>
                    </div>
                    <div id="investment-fields" class="property-fields">
                        <div class="form-group">
                            <label for="investmentNumber">Number</label>
                            <input type="number" class="form-control asset-income" id="investmentNumber">
                        </div>
                        <div class="form-group">
                            <label for="investmentIBAN">IBAN / IBFT</label>
                            <input type="text" class="form-control" id="investmentIBAN">
                        </div>
                        <div class="form-group">
                            <label for="investmentDetails">Type and other details</label>
                            <input type="text" class="form-control" id="investmentDetails">
                        </div>
                    </div>
                </div>
            </div>
        </div>

        
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label>
                            <input type="checkbox" name="propertyType" value="debt" class="property-type-checkbox"> Debt (Non-Business) (Advance/ deposit / prepayment / receivable / security)
                        </label>
                    </div>
                    <div id="debt-fields" class="property-fields">
                        <div class="form-group">
                            <label for="debtNumber">Number</label>
                            <input type="number" class="form-control asset-income" id="debtNumber">
                        </div>
                        <div class="form-group">
                            <label for="debtCnic">Debtor's CNIC / Registration no</label>
                            <input type="text" class="form-control" id="debtCnic">
                        </div>
                        <div class="form-group">
                            <label for="debtDetails">Other details</label>
                            <input type="text" class="form-control" id="debtDetails">
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label>
                            <input type="checkbox" name="propertyType" value="motorVehicles" class="property-type-checkbox"> Motor Vehicles (Non-Business)
                        </label>
                    </div>
                    <div id="motorVehicles-fields" class="property-fields">
                        <div class="form-group">
                            <label for="motorVehiclesNumber">Number</label>
                            <input type="number" class="form-control asset-income" id="motorVehiclesNumber">
                        </div>
                        <div class="form-group">
                            <label for="motorVehiclesRegistration">E&TD Registration number</label>
                            <input type="text" class="form-control" id="motorVehiclesRegistration">
                        </div>
                        <div class="form-group">
                            <label for="motorVehiclesDetails">Year, Make, Model</label>
                            <input type="text" class="form-control" id="motorVehiclesDetails">
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label>
                            <input type="checkbox" name="propertyType" value="preciousPossessions" class="property-type-checkbox"> Precious Possessions
                        </label>
                    </div>
                    <div id="preciousPossessions-fields" class="property-fields">
                        <div class="form-group">
                            <label for="preciousPossessionsNumber">Number</label>
                            <input type="number" class="form-control asset-income" id="preciousPossessionsNumber">
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label>
                            <input type="checkbox" name="propertyType" value="householdEffect" class="property-type-checkbox"> Household Effect
                        </label>
                    </div>
                    <div id="householdEffect-fields" class="property-fields">
                        <div class="form-group">
                            <label for="householdEffectNumber">Number</label>
                            <input type="number" class="form-control asset-income" id="householdEffectNumber">
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label>
                            <input type="checkbox" name="propertyType" value="personalItems" class="property-type-checkbox"> Personal Items
                        </label>
                    </div>
                    <div id="personalItems-fields" class="property-fields">
                        <div class="form-group">
                            <label for="personalItemsNumber">Number</label>
                            <input type="number" class="form-control asset-income" id="personalItemsNumber">
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label>
                            <input type="checkbox" name="propertyType" value="cashNonBusiness" class="property-type-checkbox"> Cash-Non Business
                        </label>
                    </div>
                    <div id="cashNonBusiness-fields" class="property-fields">
                        <div class="form-group">
                            <label for="cashNonBusinessNumber">Number</label>
                            <input type="number" class="form-control asset-income" id="cashNonBusinessNumber">
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label>
                            <input type="checkbox" name="propertyType" value="anyOtherAssets" class="property-type-checkbox"> Any other Assets
                        </label>
                    </div>
                    <div id="anyOtherAssets-fields" class="property-fields">
                        <div class="form-group">
                            <label for="anyOtherAssetsNumber">Number</label>
                            <input type="number" class="form-control asset-income" id="anyOtherAssetsNumber">
                        </div>
                        <div class="form-group">
                            <label for="anyOtherAssetsDetails">Details</label>
                            <input type="text" class="form-control" id="anyOtherAssetsDetails">
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label>
                            <input type="checkbox" name="propertyType" value="assetsInOthersName" class="property-type-checkbox"> Assets in Others Name
                        </label>
                    </div>
                    <div id="assetsInOthersName-fields" class="property-fields">
                        <div class="form-group">
                            <label for="assetsInOthersNameNumber">Number</label>
                            <input type="number" class="form-control asset-income"  id="assetsInOthersNameNumber">
                        </div>
                        <div class="form-group">
                            <label for="assetsInOthersNameDetails">Details</label>
                            <input type="text" class="form-control" id="assetsInOthersNameDetails">
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- <br> --}}
        {{-- <p id="assetBox">Total Assets inside Pakistan : </p> --}}
        <div class="container mt-4">
            <div class="row">
                <div class="col-md-6">
                    <p id="assetBox" class="alert alert-info">Total Assets inside Pakistan : 0 </p>                </div>
            </div>
        </div>
        <br>
        
   
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label>
                            <input type="checkbox" name="propertyType" value="assetsOutsidePakistan" class="property-type-checkbox"> Assets held outside Pakistan
                        </label>
                    </div>
                    <div id="assetsOutsidePakistan-fields" class="property-fields">
                        <div class="form-group">
                            <label for="assetsOutsidePakistanNumber">Number</label>
                            <input type="number" class="form-control asset-held" id="assetsOutsidePakistanNumber">
                        </div>
                        <div class="form-group">
                            <label for="assetsOutsidePakistanDetails">Details</label>
                            <input type="text" class="form-control" id="assetsOutsidePakistanDetails">
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label>
                            <input type="checkbox" name="propertyType" value="foreignCompanyCapital" class="property-type-checkbox"> Capital or Voting Right in a Foreign Company
                        </label>
                    </div>
                    <div id="foreignCompanyCapital-fields" class="property-fields">
                        <div class="form-group">
                            <label for="foreignCompanyCapitalNumber">Number</label>
                            <input type="number" class="form-control asset-held" id="foreignCompanyCapitalNumber">
                        </div>
                        <div class="form-group">
                            <label for="foreignCompanyName">Name</label>
                            <input type="text" class="form-control" id="foreignCompanyName">
                        </div>
                        <div class="form-group">
                            <label for="foreignCompanyCountry">Country</label>
                            <input type="text" class="form-control" id="foreignCompanyCountry">
                        </div>
                        <div class="form-group">
                            <label for="foreignCompanyRegNumber">Reg / Incorporation Number</label>
                            <input type="text" class="form-control" id="foreignCompanyRegNumber">
                        </div>
                        <div class="form-group">
                            <label for="foreignCompanyIncorporationDate">Date of Incorporation</label>
                            <input type="date" class="form-control" id="foreignCompanyIncorporationDate">
                        </div>
                        <div class="form-group">
                            <label for="foreignCompanySharePercentage">% Share</label>
                            <input type="number" class="form-control" id="foreignCompanySharePercentage">
                        </div>
                        <div class="form-group">
                            <label for="foreignCompanyIncomeDeclared">Income Declared</label>
                            <input type="number" class="form-control" id="foreignCompanyIncomeDeclared">
                        </div>
                        <div class="form-group">
                            <label for="foreignCompanyTaxYear">Tax Year</label>
                            <input type="text" class="form-control" id="foreignCompanyTaxYear">
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <br>
        {{-- <p id="assetHeldBox">Total Assets Held outside Pakistan </p> --}}

        <div class="container mt-4">
            <div class="row">
                <div class="col-md-6">
                    <p id="assetHeldBox" class="alert alert-info">Total Assets Held outside Pakistan : 0</p>
                    <p id="totalAsset" class="alert alert-info">Total Assets </p>
                </div>
            </div>
        </div>
        <br>

        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label>
                            <input type="checkbox" name="propertyType" value="creditNonBusiness" class="property-type-checkbox"> Credit (Non-Business) Advance, Loan, deposit, mortgage, overdraft, payable
                        </label>
                    </div>
                    <div id="creditNonBusiness-fields" class="property-fields">
                        <div class="form-group">
                            <label for="creditNonBusinessNumber">Number</label>
                            <input type="number" class="form-control liability" id="creditNonBusinessNumber">
                        </div>
                        <div class="form-group">
                            <label for="creditNonBusinessCNIC">Creditor's CNIC / Registration no</label>
                            <input type="text" class="form-control" id="creditNonBusinessCNIC">
                        </div>
                        <div class="form-group">
                            <label for="creditNonBusinessDetails">Other details</label>
                            <input type="text" class="form-control" id="creditNonBusinessDetails">
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        {{-- <br> --}}
        {{-- <p id="TotalLiabilities">Total Liabilities   </p> --}}

        <div class="container mt-4">
            <div class="row">
                <div class="col-md-6">
                    <p id="TotalLiabilities" class="alert alert-warning">Total Liabilities: 0</p>
                </div>
            </div>
        </div>
        


<br>
<div class="col-12 grid-margin">
    <button type="submit" class="btn btn-primary mr-2" >Submit </button> 
 
 </div>



</div></div>

</form>




<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>

<script>
    $(document).ready(function() {


         


        // Hide all fields initially
        $('.property-fields').hide();

        // Show or hide fields based on checkbox state
        $('.property-type-checkbox').on('change', function() {
            var selectedValue = $(this).val();
            if ($(this).is(':checked')) {
                $('#' + selectedValue + '-fields').show();
            } else {
                $('#' + selectedValue + '-fields').hide();
            }
        });
    });

</script>

<script>
$(document).ready(function() {
    // Function to sum all the values of inputs with the class 'asset-income'
    function calculateTotalAssets() {
        let totalAssetsInsidePakistan = 0;
        $('.asset-income').each(function() {
            let value = parseFloat($(this).val());
            if (!isNaN(value)) {
                totalAssetsInsidePakistan += value;
            }
        });
        $('#assetBox').text('Total Assets inside Pakistan: ' + totalAssetsInsidePakistan);
        return totalAssetsInsidePakistan;
    }

    // Function to sum all the values of inputs with the class 'asset-held'
    function calculateTotalAssetsHeld() {
        let totalAssetsHeldOutsidePakistan = 0;
        $('.asset-held').each(function() {
            let value = parseFloat($(this).val());
            if (!isNaN(value)) {
                totalAssetsHeldOutsidePakistan += value;
            }
        });
        $('#assetHeldBox').text('Total Assets Held outside Pakistan: ' + totalAssetsHeldOutsidePakistan);
        return totalAssetsHeldOutsidePakistan;
    }

    // Function to calculate total assets inside and outside Pakistan
    function calculateTotalAssetsOverall() {
        let totalInside = calculateTotalAssets();
        let totalOutside = calculateTotalAssetsHeld();
        let totalAssets = totalInside + totalOutside;
        $('#totalAsset').text('Total Assets: ' + totalAssets);
    }

    // Calculate totals on page load
    calculateTotalAssetsOverall();

    // Recalculate totals whenever the value of an input field changes
    $('.asset-income, .asset-held').on('input', function() {
        calculateTotalAssetsOverall();
    });

     // Function to sum all the values of inputs with the class 'liability'
     function calculateTotalLiabilities() {
        let totalLiabilities = 0;
        $('.liability').each(function() {
            let value = parseFloat($(this).val());
            if (!isNaN(value)) {
                totalLiabilities += value;
            }
        });
        $('#TotalLiabilities').text('Total Liabilities: ' + totalLiabilities);
    }

    // Calculate totals on page load
    calculateTotalLiabilities();

    // Recalculate totals whenever the value of an input field changes
    $('.liability').on('input', function() {
        calculateTotalLiabilities();
    });


});
</script>

@endsection
