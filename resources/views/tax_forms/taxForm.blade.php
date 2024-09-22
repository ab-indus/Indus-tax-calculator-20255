@extends('admin_frontend.master')
@section('content')



<div class="content-wrapper">
    <form action="{{ url('Tax/Form/Store')}}" method="Post" enctype="multipart/form-data">
        @csrf

        <div class="card my-2" id="cloneILPContainer">

            @if ($errors->any())
            <div class="col-md-12">
                <div class="alert alert-danger">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
            @endif

            <div class="card-body" id="step1" style="display: block">

                <h4 class="card-title">Tax Form  </h4>
                <p class="card-description">Info</p>

                <br>

                <div class="row">

                    <div class="col-md-6">


                        <div class="form-group">
                            <label for="name">Name</label>
                            <input type="text" class="form-control" id="name" name="name">
                        </div>
                        <div class="form-group">
                            <label for="cell_number">Cell Number</label>
                            <input type="text" class="form-control" id="cell_number" name="cell_number">
                        </div>

                      

                        <div class="form-group">
                            <label for="province">Service Provider</label>
                            <select name="partner_service_provider" id="partner_service_provider" class="form-control" >
                                <option value="" disabled selected>Select Provider</option>
                                <option value="Jazz">Jazz</option>
                                <option value="Telenor">Telenor</option>
                                <option value="Ufone">Ufone</option>
                                <option value="Warid">Warid</option>
                                <option value="Zong">Zong</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="province">Text Year</label>
                            <select name="TextYear" id="TextYear" class="form-control" >
                                {{-- <option value="null" disabled selected>Select option</option> --}}
                                <option value="2024">2024</option>
                                <option value="2023">2023</option>
             
                            </select>
                        </div>

                            

                        {{-- <div class="form-group">
                            <label for="fbr_password">FBR/ IRIS Password</label>
                            <input type="password" class="form-control" id="fbr_password" name="fbr_password">
                        </div> --}}


                    </div>

                    <div class="col-md-6">

                        <div class="form-group">
                            <label for="email">Email</label>
                            <input type="email" class="form-control" id="email" name="email">
                        </div>


                       

                        <div class="form-group">
                            <label for="cnic">CNIC</label>
                            <input type="text" class="form-control" id="cnic" name="cnic">
                        </div>

                           


                        {{-- <div class="form-group">
                            <label for="province">Are you a First Time Tax Filer?</label>
                            <select name="firstTime" id="firstTime" class="form-control" >
                                <option value="null" disabled selected>Select option</option>
                                <option value="Yes">Yes</option>
                                <option value="No">No</option>
                            </select>
                        </div> --}}

                        <div class="form-group">
                            <label>Are you a First Time Tax Filer?</label>
                            <div class="row">
                                <div class="col-auto">
                                    <div class="form-check">
                                        <input class="form-check-input firstTime" type="radio" name="firstTime" id="firstTimeYes" value="Yes">
                                        <label class="form-check-label" for="firstTimeYes">
                                            Yes
                                        </label>
                                    </div>
                                </div>
                                <div class="col-auto">
                                    <div class="form-check">
                                        <input class="form-check-input firstTime" type="radio" name="firstTime" id="firstTimeNo" value="No" checked>
                                        <label class="form-check-label" for="firstTimeNo">
                                            No
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                        


                    </div>

                </div>


                <div class="row" id="passSec" style="display: none">

                    <div class="form-group">
                        <label>Do you know your FBR/IRIS Password?</label>
                        <div class="row">
                            <div class="col-auto">
                                <div class="form-check">
                                    <input class="form-check-input passAsk" type="radio" name="passAsk" id="passAskYes" value="Yes" checked>
                                    <label class="form-check-label" for="passAskYes">
                                        Yes
                                    </label>
                                </div>
                            </div>
                            <div class="col-auto">
                                <div class="form-check">
                                    <input class="form-check-input passAsk" type="radio" name="passAsk" id="passAskNo" value="No" >
                                    <label class="form-check-label" for="passAskNo">
                                        No
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>


                 <div class="col-md-6">
                    <div id="passDiv" class="form-group" style="display: none">
                            <label for="fbr_password">Enter FBR/ IRIS Password</label>
                            <input type="password" class="form-control" id="fbr_password" name="fbr_password">
                    </div>
                 </div>

                 <div class="col-md-6" id="chargeDiv" style="display: none">
                    <p class="card-description">Extra price will charge</p>
                 </div>


                </div>

                <br>


                <div class="row" id="addressDiv" style="display: none">

                    <p class="card-description">Address Information</p>

                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="type">Type</label>
                                <select class="form-control" id="type" name="type" >
                                    <option value="">Select Type</option>
                                    <option value="Agricultural Property">Agricultural Property</option>
                                    <option value="Commercial Property">Commercial Property</option>
                                    <option value="Industrial Property">Industrial Property</option>
                                    <option value="Residential Property">Residential Property</option>
                                    <option value="Educational Property">Educational Property</option>
                                    <option value="Health Property">Health Property</option>
                                    <option value="Natural Property">Natural Property</option>
                                    <option value="Public Property">Public Property</option>
                                    <option value="Religious Property">Religious Property</option>
                                    <option value="Projects">Projects</option>
                                    <option value="Mix Use">Mix Use</option>
                                </select>
                                
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="form">Form</label>
                                <select class="form-control" id="form" name="form" >
                                    <option value="">Select Type First</option>
                                   
                                    <optgroup id="1" style="display: none" label="Agricultural Property">
                                        <option value="Farm">Farm</option>
                                        <option value="Land (Irrigated)">Land (Irrigated)</option>
                                        <option value="Land (Uncultivable)">Land (Uncultivable)</option>
                                        <option value="Land (Unirrigated)">Land (Unirrigated)</option>
                                        <option value="Nursery">Nursery</option>                                    </optgroup>
                                    </optgroup>

                                    <optgroup id="2" label="Commercial Property" style="display: none">
                                        <option value="Arcade">Arcade</option>
                                        <option value="Center">Center</option>
                                        <option value="Cinema">Cinema</option>
                                        <option value="Clinic">Clinic</option>
                                        <option value="Club">Club</option>
                                        <option value="College">College</option>
                                        <option value="Complex">Complex</option>
                                        <option value="Dispensery">Dispensery</option>
                                        <option value="Event Hall">Event Hall</option>
                                        <option value="Event Lawn">Event Lawn</option>
                                        <option value="Factory">Factory</option>
                                        <option value="Fuel Station">Fuel Station</option>
                                        <option value="Gallery">Gallery</option>
                                        <option value="Guest House">Guest House</option>
                                        <option value="Hall">Hall</option>
                                        <option value="Hospital">Hospital</option>
                                        <option value="Hostel">Hostel</option>
                                        <option value="Hotel">Hotel</option>
                                        <option value="Inn">Inn</option>
                                        <option value="Laboratory">Laboratory</option>
                                        <option value="Lawn">Lawn</option>
                                        <option value="Library">Library</option>
                                        <option value="Mall">Mall</option>
                                        <option value="Mess">Mess</option>
                                        <option value="Motel">Motel</option>
                                        <option value="Museum">Museum</option>
                                        <option value="Office">Office</option>
                                        <option value="Park">Park</option>
                                        <option value="Playground">Playground</option>
                                        <option value="Plaza">Plaza</option>
                                        <option value="Plot">Plot</option>
                                        <option value="Pool">Pool</option>
                                        <option value="Resort">Resort</option>
                                        <option value="Rest House">Rest House</option>
                                        <option value="Restaurant">Restaurant</option>
                                        <option value="School">School</option>
                                        <option value="Shed">Shed</option>
                                        <option value="Shop-land">Shop-land</option>
                                        <option value="Shop-superstructure">Shop-superstructure</option>
                                        <option value="Station">Station</option>
                                        <option value="Storage">Storage</option>
                                        <option value="Studio">Studio</option>
                                        <option value="Theatre">Theatre</option>
                                        <option value="Tomb">Tomb</option>
                                        <option value="University">University</option>
                                        <option value="Warehouse">Warehouse</option>
                                        <option value="Workshop">Workshop</option>
                                        <option value="Zoo">Zoo</option>

                                    </optgroup>

                                    <optgroup id="3" style="display: none" label="Industrial Property">
                                        <option value="Factory">Factory</option>
                                        <option value="Shed">Shed</option>
                                        <option value="Warehouse">Warehouse</option>
                                        <option value="Workshop">Workshop</option>
                                    </optgroup>

                                    <optgroup id="4" style="display: none" label="Residential Property">
                                        <option value="Apartment">Apartment</option>
                                        <option value="Bungalow">Bungalow</option>
                                        <option value="Cabin">Cabin</option>
                                        <option value="Camp">Camp</option>
                                        <option value="Chalet">Chalet</option>
                                        <option value="Compartment">Compartment</option>
                                        <option value="Condominium">Condominium</option>
                                        <option value="Cottage">Cottage</option>
                                        <option value="Flat">Flat</option>
                                        <option value="House">House</option>
                                        <option value="Hut">Hut</option>
                                        <option value="Lodge">Lodge</option>
                                        <option value="Mansion">Mansion</option>
                                        <option value="Plot">Plot</option>
                                        <option value="Quarter">Quarter</option>
                                        <option value="Rest House">Rest House</option>
                                        <option value="Shack">Shack</option>
                                        <option value="Studio">Studio</option>
                                        <option value="Villa">Villa</option>
                                    </optgroup>

                                    <optgroup id="5" style="display: none" label="Educational Property">
                                        <option value="">Select Educational Type</option>
                                        <option value="Select">Select</option>
                                        <option value="College">College</option>
                                        <option value="Library">Library</option>
                                        <option value="School">School</option>
                                        <option value="University">University</option>
                                    </optgroup>

                                    <optgroup id="6" style="display: none" label="Health Property">
                                        <option value="Clinic">Clinic</option>
                                        <option value="Dispensery">Dispensery</option>
                                        <option value="Hospital">Hospital</option>
                                        <option value="Laboratory">Laboratory</option>
                                    </optgroup>

                                    <optgroup id="7" style="display: none" label="Natural Property">
                                        <option value="Jungle">Jungle</option>
                                        <option value="Lake">Lake</option>
                                        <option value="Pond">Pond</option>
                                    </optgroup>

                                    <optgroup id="8" style="display: none" label="Public Property">
                                        <option value="Cemetery">Cemetery</option>
                                        <option value="Garden">Garden</option>
                                        <option value="Graveyard">Graveyard</option>
                                        <option value="Mausoleum">Mausoleum</option>
                                        <option value="Museum">Museum</option>
                                        <option value="Office">Office</option>
                                        <option value="Park">Park</option>
                                        <option value="Playground">Playground</option>
                                        <option value="Pool">Pool</option>
                                        <option value="Station">Station</option>
                                        <option value="Tomb">Tomb</option>
                                    </optgroup>

                                    <optgroup id="9" style="display: none" label="Religious Property">
                                        <option value="Church">Church</option>
                                        <option value="Mosque">Mosque</option>
                                        <option value="Shrine">Shrine</option>
                                        <option value="Synagogue">Synagogue</option>
                                        <option value="Temple">Temple</option>
                                    </optgroup>

                                    <optgroup id="10" style="display: none" label="Projects">
                                        <option value="Housing Society">Housing Society</option>
                                        <option value="Malls">Malls</option>
                                        <option value="Unspecified">Unspecified</option>
                                    </optgroup>

                                    <optgroup id="11" style="display: none" label="Mix Use">
                                        <option value="Apartment">Apartment</option>
                                        <option value="Arcade">Arcade</option>
                                        <option value="Bungalow">Bungalow</option>
                                        <option value="Cabin">Cabin</option>
                                        <option value="Camp">Camp</option>
                                        <option value="Cemetery">Cemetery</option>
                                        <option value="Center">Center</option>
                                        <option value="Chalet">Chalet</option>
                                        <option value="Church">Church</option>
                                        <option value="Cinema">Cinema</option>
                                        <option value="Clinic">Clinic</option>
                                        <option value="Club">Club</option>
                                        <option value="College">College</option>
                                        <option value="Compartment">Compartment</option>
                                        <option value="Complex">Complex</option>
                                        <option value="Condominium">Condominium</option>
                                        <option value="Cottage">Cottage</option>
                                        <option value="Dispensery">Dispensery</option>
                                        <option value="Event Hall">Event Hall</option>
                                        <option value="Event Lawn">Event Lawn</option>
                                        <option value="Factory">Factory</option>
                                        <option value="Farm">Farm</option>
                                        <option value="Flat">Flat</option>
                                        <option value="Fuel Station">Fuel Station</option>
                                        <option value="Gallery">Gallery</option>
                                        <option value="Garden">Garden</option>
                                        <option value="Graveyard">Graveyard</option>
                                        <option value="Guest House">Guest House</option>
                                        <option value="Hall">Hall</option>
                                        <option value="Hospital">Hospital</option>
                                        <option value="Hostel">Hostel</option>
                                        <option value="Hotel">Hotel</option>
                                        <option value="House">House</option>
                                        <option value="Hut">Hut</option>
                                        <option value="Inn">Inn</option>
                                        <option value="Jungle">Jungle</option>
                                        <option value="Laboratory">Laboratory</option>
                                        <option value="Lake">Lake</option>
                                        <option value="Land (Irrigated)">Land (Irrigated)</option>
                                        <option value="Land (Uncultivable)">Land (Uncultivable)</option>
                                        <option value="Land (Unirrigated)">Land (Unirrigated)</option>
                                        <option value="Lawn">Lawn</option>
                                        <option value="Library">Library</option>
                                        <option value="Lodge">Lodge</option>
                                        <option value="Mall">Mall</option>
                                        <option value="Mansion">Mansion</option>
                                        <option value="Mausoleum">Mausoleum</option>
                                        <option value="Mess">Mess</option>
                                        <option value="Mosque">Mosque</option>
                                        <option value="Motel">Motel</option>
                                        <option value="Museum">Museum</option>
                                        <option value="Nursery">Nursery</option>
                                        <option value="Office">Office</option>
                                        <option value="Park">Park</option>
                                        <option value="Playground">Playground</option>
                                        <option value="Plaza">Plaza</option>
                                        <option value="Plot">Plot</option>
                                        <option value="Pond">Pond</option>
                                        <option value="Pool">Pool</option>
                                        <option value="Quarter">Quarter</option>
                                        <option value="Resort">Resort</option>
                                        <option value="Rest House">Rest House</option>
                                        <option value="Restaurant">Restaurant</option>
                                        <option value="School">School</option>
                                        <option value="Shack">Shack</option>
                                        <option value="Shed">Shed</option>
                                        <option value="Shop-land">Shop-land</option>
                                        <option value="Shop-superstructure">Shop-superstructure</option>
                                        <option value="Shrine">Shrine</option>
                                        <option value="Station">Station</option>
                                        <option value="Storage">Storage</option>
                                        <option value="Studio">Studio</option>
                                        <option value="Synagogue">Synagogue</option>
                                        <option value="Temple">Temple</option>
                                        <option value="Theatre">Theatre</option>
                                        <option value="Tomb">Tomb</option>
                                        <option value="University">University</option>
                                        <option value="Villa">Villa</option>
                                        <option value="Warehouse">Warehouse</option>
                                        <option value="Workshop">Workshop</option>
                                        <option value="Zoo">Zoo</option>
                                    </optgroup>


                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="measurement_unit">Measurement Unit</label>
                                <select class="form-control" id="measurement_unit" name="measurement_unit" >
                                    <option value="">Select Measurement Unit</option>
                                    <option value="square meter (m2)">square meter (m2)</option>
                                    <option value="acre">acre</option>
                                    <option value="square yard (yd2)">square yard (yd2)</option>
                                    <option value="square foot (ft2)">square foot (ft2)</option>
                                    <option value="Murabbah">Murabbah</option>
                                    <option value="Ghamaon">Ghamaon</option>
                                    <option value="Begah">Begah</option>
                                    <option value="Kanal">Kanal</option>
                                    <option value="Marla">Marla</option>
                                    <option value="Other">Other</option>
                                </select>
                            </div>
                        </div>
                    </div>
                  
<script>

$(document).ready(function() {
    $('#type').change(function() {
        if ($(this).val() === 'Commercial Property') {
            $('#1').hide();
            $('#2').show();
            $('#3').hide();
            $('#4').hide();
            $('#5').hide();
            $('#6').hide();
            $('#7').hide();
            $('#8').hide();
            $('#9').hide();
            $('#10').hide();
            $('#11').hide();
        } 

        else if ($(this).val() === 'Agricultural Property') {
            $('#1').show();
            $('#2').hide();
            $('#3').hide();
            $('#4').hide();
            $('#5').hide();
            $('#6').hide();
            $('#7').hide();
            $('#8').hide();
            $('#9').hide();
            $('#10').hide();
            $('#11').hide();        
        }

        else if ($(this).val() === 'Industrial Property') {
            $('#1').hide();
            $('#2').hide();
            $('#3').show();
            $('#4').hide();
            $('#5').hide();
            $('#6').hide();
            $('#7').hide();
            $('#8').hide();
            $('#9').hide();
            $('#10').hide();
            $('#11').hide();        
        }

        else if ($(this).val() === 'Residential Property') {
            $('#1').hide();
            $('#2').hide();
            $('#3').hide();
            $('#4').show();
            $('#5').hide();
            $('#6').hide();
            $('#7').hide();
            $('#8').hide();
            $('#9').hide();
            $('#10').hide();
            $('#11').hide();        
        }

        else if ($(this).val() === 'Educational Property') {
            $('#1').hide();
            $('#2').hide();
            $('#3').hide();
            $('#4').hide();
            $('#5').show();
            $('#6').hide();
            $('#7').hide();
            $('#8').hide();
            $('#9').hide();
            $('#10').hide();
            $('#11').hide();        
        }

        else if ($(this).val() === 'Health Property') {
            $('#1').hide();
            $('#2').hide();
            $('#3').hide();
            $('#4').hide();
            $('#5').hide();
            $('#6').show();
            $('#7').hide();
            $('#8').hide();
            $('#9').hide();
            $('#10').hide();
            $('#11').hide();        
        }

        else if ($(this).val() === 'Natural Property') {
            $('#1').hide();
            $('#2').hide();
            $('#3').hide();
            $('#4').hide();
            $('#5').hide();
            $('#6').hide();
            $('#7').show();
            $('#8').hide();
            $('#9').hide();
            $('#10').hide();
            $('#11').hide();        
        }

        else if ($(this).val() === 'Public Property') {
            $('#1').hide();
            $('#2').hide();
            $('#3').hide();
            $('#4').hide();
            $('#5').hide();
            $('#6').hide();
            $('#7').hide();
            $('#8').show();
            $('#9').hide();
            $('#10').hide();
            $('#11').hide();        
        }

        else if ($(this).val() === 'Religious Property') {
            $('#1').hide();
            $('#2').hide();
            $('#3').hide();
            $('#4').hide();
            $('#5').hide();
            $('#6').hide();
            $('#7').hide();
            $('#8').hide();
            $('#9').show();
            $('#10').hide();
            $('#11').hide();        
        }

        else if ($(this).val() === 'Projects') {
            $('#1').hide();
            $('#2').hide();
            $('#3').hide();
            $('#4').hide();
            $('#5').hide();
            $('#6').hide();
            $('#7').hide();
            $('#8').hide();
            $('#9').hide();
            $('#10').show();
            $('#11').hide();        
        }

        else if ($(this).val() === 'Mix Use') {
            $('#1').hide();
            $('#2').hide();
            $('#3').hide();
            $('#4').hide();
            $('#5').hide();
            $('#6').hide();
            $('#7').hide();
            $('#8').hide();
            $('#9').hide();
            $('#10').hide();
            $('#11').show();        
        }

    });

});
                        
</script>


                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="total_area">Total Area</label>
                                <input type="number" class="form-control" id="total_area" name="total_area" >
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="unit_no">Unit No.</label>
                                <input type="number" class="form-control" id="unit_no" name="unit_no" >
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="complex_street">Complex / Street</label>
                                <input type="text" class="form-control" id="complex_street" name="complex_street" >
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="area_locality">Area / Locality</label>
                                <input type="text" class="form-control" id="area_locality" name="area_locality" >
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="city">City</label>
                                <input type="text" class="form-control" id="city" name="city" >
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="district">District</label>
                                <input type="text" class="form-control" id="district" name="district" >
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="capacity">Capacity</label>
                                <select class="form-control" id="capacity" name="capacity" >
                                    <option value="">Select Capacity</option>
                                    <option value="Benami / Lessee / Tenant / Franchisee / Occupant">Benami / Lessee / Tenant / Franchisee / Occupant</option>
                                    <option value="Owner">Owner</option>
                                </select>
                                
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="share_percentage">% Share</label>
                                <input type="number" class="form-control" id="share_percentage" name="share_percentage" >
                            </div>
                        </div>

                    </div>
                    

                </div>




                <br>
                <div class="col-12 grid-margin">
                    <button type="button" id="btn1" class="btn btn-primary mr-2">Next </button>

                </div>



            </div>
        </div>


        {{-- step2 card --}}
        <div class="card" id="Step2" style="display: none">
            <div class="card-body">

                {{-- <label class="ml-2">Are you tax filer</label>
                <div class="col-md-6">
                    <div class="form-group">
                        <div class="d-flex align-items-center">
                            <input type="radio" id="taxFiler" name="taxFiler" value="Yes">
                            <label class="ml-2">Active Tax Filer</label>
                            <input type="radio"  name="taxFiler" value="No">
                            <label class="ml-2">In-Active Tax Filer</label>
                            <input type="radio"  name="taxFiler" value="No">
                            <label class="ml-2">New Tax Filer (1st time Filer)</label>
                        </div>
                    </div>
                </div> --}}

                {{-- <h4 class="card-title">Choose Your Sources of Income</h4> --}}
                <p class="card-description">Click all sources of income that applies to you in this Tax Year. </p>
              
                <!-- Salary Section -->
                <div class="row" id="salary-section">

                    <div class="col-md-6">
                        <div class="form-group">
                            <div class="d-flex align-items-center">
                                <input type="radio" id="salary_yes" name="salary_yes" value="yes" onclick="toggleSalaryFields()">
                                <label class="ml-2">Salary</label>
                            </div>
                        </div>
                    </div>
                
                    <div id="salary-fields" style="display: none;">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="total_annual_salary">Total Annual Salary</label>
                                    <input type="number" class="form-control" name="total_annual_salary">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="total_salary_tax_withheld">Total Salary Tax Withheld</label>
                                    <input type="number" class="form-control" name="total_salary_tax_withheld">
                                </div>
                            </div>
                        </div>
                    </div>

                </div>

                <!-- Pension Section -->
                <div class="row" id="pension-section">
                    <div class="col-md-6">
                        <div class="form-group">
                            <div class="d-flex align-items-center">
                                <input type="radio" id="pension_yes" name="pension" value="yes" onclick="togglePensionFields()">
                                <label class="ml-2">Pension</label>
                            </div>
                        </div>
                    </div>

                    <div id="pension-fields" style="display: none;">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="annual_pension_one_source">Annual Pension - One Source</label>
                                    <input type="number" class="form-control" name="annual_pension_one_source">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="pension_another_source">Pension from Another Source</label>
                                    <input type="number" class="form-control" name="pension_another_source">
                                </div>
                                <div class="form-group">
                                    <label for="pension_tax_withheld">Amount of Tax Withheld</label>
                                    <input type="number" class="form-control" name="pension_tax_withheld">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- business Section -->
                <div class="row" id="business-section">

                    <div class="col-md-6">
                        <div class="form-group">
                            <div class="d-flex align-items-center">
                                <input type="radio" id="business_yes" name="business_yes" value="yes" onclick="toggleBusinessFields()">
                                <label class="ml-2">Business</label>
                            </div>
                        </div>
                    </div>
                
                    <div id="business-fields" style="display: none;">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="">Business Sales</label>
                                    <input type="number" class="form-control" name="total_annual_business">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="">Total Business Tax Withheld</label>
                                    <input type="number" class="form-control" name="total_business_tax_withheld">
                                </div>
                            </div>
                        </div>
                    </div>
                    
                </div>


                <!-- abroad Section -->
                <div class="row" id="abroad-section">

                    <div class="col-md-6">
                        <div class="form-group">
                            <div class="d-flex align-items-center">
                                <input type="radio" id="abroad_yes" name="abroad_yes" value="yes" onclick="toggleAbroadFields()">
                                <label class="ml-2 mt-2">Foreign Remittance from friends and family</label>
                            </div>
                        </div>
                    </div>
                
                    <div id="abroad-fields" style="display: none;">

                        <div class="row">

                            {{-- <div class="col-md-6">
                                <div class="form-group">
                                    <label for="">Business Sales</label>
                                    <input type="number" class="form-control" name="total_annual_business">
                                </div>
                            </div> --}}

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="funds_received_abroad">Amount</label>
                                    <input type="number" class="form-control" name="funds_received_abroad"
                                        id="funds_received_abroad">
                                </div>
                            </div>

                            {{-- <div class="col-md-6">
                                <div class="form-group">
                                    <label for="">Total Business Tax Withheld</label>
                                    <input type="number" class="form-control" name="total_business_takx_withheld">
                                </div>
                            </div> --}}

                        </div>
                    </div>
                    
                </div>

                <!-- Commissions Section -->
                <div class="row" id="commissions-section">
                    <div class="col-md-6">
                        <div class="form-group">
                            <input type="radio" id="commissions_button" name="commissions_button" value="yes" onclick="toggleCommissionsFields()">
                            <label>Commissions</label>
                          
                        </div>
                    </div>

                <div id="commissions-type-field" style="display: none;">
                    <p class="card-description ml-2"> Type of Commission </p>

                        {{-- <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="type_of_commission">Type of Commission</label>
                                    <input type="text" class="form-control" name="type_of_commission">
                                </div>
                            </div>
                        </div> --}}

                        {{-- new fields --}}

                        <!-- Life Commission Section -->
                    <div class="row" id="life-commission-section">
                    <div class="col-md-6 ml-4">
                        <div class="form-group">
                            <input type="radio" id="life_commission_button" name="life_commission_button" value="yes" onclick="toggleLifeCommissionFields()">
                            <label>Life</label>

                            {{-- <div>
                                <button type="button" id="life_commission_button" class="btn btn-primary"
                                        onclick="toggleLifeCommissionFields()">Add Income</button>
                            </div> --}}
                        </div>
                    </div>
                    <div id="life-commission-fields" style="display: none;">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="total_annual_commissions_life">Total Annual Commissions</label>
                                    <input type="number" class="form-control" name="total_annual_commissions_life">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="tax_withheld_life">Amount of Tax Withheld</label>
                                    <input type="number" class="form-control" name="tax_withheld_life">
                                </div>
                            </div>

                        </div>
                    </div>
                </div>

                 <!-- Non Life Commission Section -->
            <div class="row" id="non-life-commission-section">
                    <div class="col-md-6 ml-4">
                        <div class="form-group">
                            <input type="radio" id="non_life_commission_button" name="non_life_commission_button" value="yes" onclick="toggleNonLifeCommissionFields()">
                            <label>Non Life</label>
                            {{-- <div>
                                <button type="button" id="non_life_commission_button" class="btn btn-primary"
                                        onclick="toggleNonLifeCommissionFields()">Add Income</button>
                            </div> --}}
                        </div>
                    </div>
                    <div id="non-life-commission-fields" style="display: none;">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="total_annual_commissions_non_life">Total Annual Commissions</label>
                                    <input type="number" class="form-control" name="total_annual_commissions_non_life">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="tax_withheld_non_life">Amount of Tax Withheld</label>
                                    <input type="number" class="form-control" name="tax_withheld_non_life">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Advertising Commission Section -->
                <div class="row" id="advertising-commission-section">
                    <div class="col-md-6 ml-4">
                        <div class="form-group">
                            <input type="radio" id="advertising_commission_button" name="advertising_commission_button" value="yes" onclick="toggleAdvertisingCommissionFields()">
                            <label>Advertising</label>
                            {{-- <div>
                                <button type="button" id="advertising_commission_button" class="btn btn-primary"
                                        onclick="toggleAdvertisingCommissionFields()">Add Income</button>
                            </div> --}}
                        </div>
                    </div>
                    <div id="advertising-commission-fields" style="display: none;">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="total_annual_commissions_advertising">Total Annual Commissions</label>
                                    <input type="number" class="form-control" name="total_annual_commissions_advertising">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="tax_withheld_advertising">Amount of Tax Withheld</label>
                                    <input type="number" class="form-control" name="tax_withheld_advertising">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Other Commission Section -->
                <div class="row" id="other-commission-section">
                    <div class="col-md-6 ml-4">
                        <div class="form-group">
                            <input type="radio" id="other_commission_button" name="other_commission_button" value="yes" onclick="toggleOtherCommissionFields()">
                            <label>Other</label>
                            {{-- <div>
                                <button type="button" id="other_commission_button" class="btn btn-primary"
                                        onclick="toggleOtherCommissionFields()">Add Income</button>
                            </div> --}}
                        </div>
                    </div>
                
                    <div id="other-commission-fields" style="display: none;">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="total_annual_commissions_other">Total Annual Commissions</label>
                                    <input type="number" class="form-control" name="total_annual_commissions_other">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="tax_withheld_other">Amount of Tax Withheld</label>
                                    <input type="number" class="form-control" name="tax_withheld_other">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>




                        {{-- new fields end--}}

                    
                </div>
                </div>

                

               
                <!-- Freelancer Section -->
                <div class="row" id="freelancer-section">
                    <div class="col-md-6">
                        <div class="form-group">
                            <input type="radio" id="freelancer_button" name="freelancer_button" value="yes" onclick="toggleFreelancerFields()">
                            <label>Freelancer</label>
                            {{-- <div>
                                <button type="button" id="freelancer_button" class="btn btn-primary"
                                        onclick="toggleFreelancerFields()">Add Income</button>
                            </div> --}}
                        </div>
                    </div>
                    <div id="freelancer-fields" style="display: none;">

                        <div class="row">

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="total_income_pakistan">Total Income - From Pakistan</label>
                                    <input type="number" class="form-control" name="total_income_pakistan">
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="">Tax Withheld</label>
                                    <input type="number" class="form-control" name="pak_withheld">
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="total_foreign_income">Total Foreign Income</label>
                                    <input type="number" class="form-control" name="total_foreign_income">
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="">Tax Withheld</label>
                                    <input type="number" class="form-control" name="abroad_withheld">
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="">Type</label>
                                    <select class="form-control" id="abroad_type" name="abroad_type">
                                        <option value="PSEB UnRegistrated">PSEB UnRegistrated</option>
                                        <option value="PSEB Registrated">PSEB Registrated</option>
                                        <option value="PSEB Exempted">PSEB Exempted</option>
                                    </select>

                                </div>
                            </div>
                       

                        </div>

                    </div>
                </div>


                <!-- Rental Income Section -->
                <div class="row" id="rental-income-section">
                    <div class="col-md-6">
                        <div class="form-group">
                            <input type="radio" id="rental_income_button" name="rental_income_button" value="yes" onclick="toggleRentalIncomeFields()">
                            <label>Rental Income</label>
                            {{-- <div>
                                <button type="button" id="rental_income_button" class="btn btn-primary"
                                        onclick="toggleRentalIncomeFields()">Add Income</button>
                            </div> --}}
                        </div>
                    </div>
                    <div id="rental-income-fields" style="display: none;">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="agricultural_rental_income">Agricultural Rental Income</label>
                                    <input type="number" class="form-control" name="agricultural_rental_income">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="tax_withheld_agricultural_rental">Amount of Tax Withheld</label>
                                    <input type="number" class="form-control" name="tax_withheld_agricultural_rental">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="other_rental_income">Other Rental Income</label>
                                    <input type="number" class="form-control" name="other_rental_income">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="tax_withheld_other_rental">Amount of Tax Withheld</label>
                                    <input type="number" class="form-control" name="tax_withheld_other_rental">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Profit from Bank Section -->
                <div class="row" id="profit-bank-section">
                    <div class="col-md-6">
                        <div class="form-group">
                            <input type="radio" id="profit_bank_button" name="profit_bank_button" value="yes" onclick="toggleProfitBankFields()">
                            <label>Profit from Bank</label>
                            {{-- <div>
                                <button type="button" id="profit_bank_button" class="btn btn-primary"
                                        onclick="toggleProfitBankFields()">Add Income</button>
                            </div> --}}
                        </div>
                    </div>
                    <div id="profit-bank-fields" style="display: none;">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="bank_name">Bank Name</label>
                                    <input type="text" class="form-control" name="bank_name">
                                </div>
                                <div class="form-group">
                                    <label for="bank_address">Bank Address</label>
                                    <input type="text" class="form-control" name="bank_address">
                                </div>
                                <div class="form-group">
                                    <label for="iban">IBAN</label>
                                    <input type="text" class="form-control" name="iban">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="total_amount_profit_bank">Total Amount of Profit</label>
                                    <input type="number" class="form-control" name="total_amount_profit_bank">
                                </div>
                                <div class="form-group">
                                    <label for="tax_withheld_bank">Amount of Tax Withheld</label>
                                    <input type="number" class="form-control" name="tax_withheld_bank">
                                </div>
                            </div>
                        </div>
                    </div>

                     <!-- Profit from Another Bank Section -->
                <div class="row" id="profit-another-bank-section" style="display: none;">
                    <div class="col-md-6 ml-4">
                        <div class="form-group">
                            <input type="radio" id="profit_another_bank_button" name="profit_another_bank_button" value="yes" onclick="toggleProfitAnotherBankFields()">
                            <label>Profit from Another Bank</label>
                            {{-- <div>
                                <button type="button" id="profit_another_bank_button" class="btn btn-primary"
                                        onclick="toggleProfitAnotherBankFields()">Add Income</button>
                            </div> --}}
                        </div>
                    </div>
                <div id="profit-another-bank-fields" style="display: none;">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="another_bank_name">Bank Name</label>
                                <input type="text" class="form-control" name="another_bank_name">
                            </div>
                            <div class="form-group">
                                <label for="another_bank_address">Bank Address</label>
                                <input type="text" class="form-control" name="another_bank_address">
                            </div>
                            <div class="form-group">
                                <label for="another_iban">IBAN</label>
                                <input type="text" class="form-control" name="another_iban">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="total_amount_profit_another_bank">Total Amount of Profit</label>
                                <input type="number" class="form-control" name="total_amount_profit_another_bank">
                            </div>
                            <div class="form-group">
                                <label for="tax_withheld_another_bank">Amount of Tax Withheld</label>
                                <input type="number" class="form-control" name="tax_withheld_another_bank">
                            </div>
                        </div>
                    </div>
                </div>


                </div>

               


                <!-- Profit from Dividends Section -->
                <div class="row" id="profit-dividends-section">
                    <div class="col-md-6">
                        <div class="form-group">
                            <input type="radio" id="profit_dividends_button" name="profit_dividends_button" value="yes" onclick="toggleProfitDividendsFields()">
                            <label>Profit from Dividends</label>
                            {{-- <div>
                                <button type="button" id="profit_dividends_button" class="btn btn-primary"
                                    onclick="toggleProfitDividendsFields()">Add Income</button>
                            </div> --}}
                        </div>
                    </div>
                    <div id="profit-dividends-fields" style="display: none;">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="total_amount_dividend">Total Amount of Dividend</label>
                                    <input type="number" class="form-control" name="total_amount_dividend">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="tax_withheld_dividend">Amount of Tax Withheld</label>
                                    <input type="number" class="form-control" name="tax_withheld_dividend">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Profit/Loss from Asset Sale Section -->
                <div class="row" id="asset-sale-section">
                    <div class="col-md-6">
                        <div class="form-group">
                            <input type="radio" id="asset_sale_button" name="asset_sale_button" value="yes" onclick="toggleAssetSaleFields()">
                            <label>Profit/Loss from Asset Sale</label>
                            {{-- <div>
                                <button type="button" id="asset_sale_button" class="btn btn-primary"
                                    onclick="toggleAssetSaleFields()">Add Income</button>
                            </div> --}}
                        </div>
                    </div>
                    <div id="asset-sale-fields" style="display: none;">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="type_of_asset_sold">Type of Asset Sold</label>
                                    <input type="text" class="form-control" name="type_of_asset_sold">
                                </div>
                                <div class="form-group">
                                    <label for="date_of_purchase">Date of Purchase</label>
                                    <input type="date" class="form-control" name="date_of_purchase">
                                </div>
                                <div class="form-group">
                                    <label for="date_of_sale">Date of Sale</label>
                                    <input type="date" class="form-control" name="date_of_sale">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="amount_of_profit">Amount of Profit</label>
                                    <input type="number" class="form-control" name="amount_of_profit">
                                </div>
                                <div class="form-group">
                                    <label for="amount_of_loss">Amount of Loss</label>
                                    <input type="number" class="form-control" name="amount_of_loss">
                                </div>
                                <div class="form-group">
                                    <label for="tax_withheld_asset_sale">Any Tax Withheld</label>
                                    <input type="number" class="form-control" name="tax_withheld_asset_sale">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Profit from Bonds/Funds/Certificates Section -->
                <div class="row" id="profit-bonds-section">
                    <div class="col-md-6">
                        <div class="form-group d-flex align-items-center">
                            <input type="radio" id="profit_bonds_button" name="profit_bonds_button" value="yes" onclick="toggleProfitBondsFields()">
                            <label class="custom-margin mt-2">Profit from Bonds/Funds/Certificates</label>
                        </div>
                    </div>
                    
                    <style>
                        .custom-margin {
                            margin-left: 5px; /* Adjust the value as needed */
                        }
                    </style>
                    <div id="profit-bonds-fields" style="display: none;">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="name_of_bond">Name of Bond/Fund/Certificate</label>
                                    <input type="text" class="form-control" name="name_of_bond">
                                </div>
                                <div class="form-group">
                                    <label for="total_amount_profit_bonds">Total Amount of Profit</label>
                                    <input type="number" class="form-control" name="total_amount_profit_bonds">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="tax_withheld_bonds">Amount of Tax Withheld</label>
                                    <input type="number" class="form-control" name="tax_withheld_bonds">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>



               





                <br>
                <div class="col-12 grid-margin">
                    <button type="button" id="btn12" class="btn btn-info mr-2">Back </button>
                    <button type="button" id="btn2" class="btn btn-primary mr-2">Next </button>
                </div>

            </div>
        </div>
        {{-- step2 card end --}}

        {{-- step8 card --}}
                <div class="card" id="Step8" style="display: none">
                    <div class="card-body">
                        <h4 class="card-title"> Expenses</h4>
                        {{-- <p class="card-description"> </p> --}}
        
                        <!-- Bank Accounts Balance Section -->
                        <div id="expenses-container">
                            <div class="row" id="expense-section">

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="">Expense Amount</label>
                                        <input type="number" class="form-control expenseIncome" name="expense_0" id="expense_0">
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="">Expense For</label>
                                        <select class="form-control" id="expenseFor_0" name="expenseFor_0">
                                            <option value="unselected">Select Expense For</option>
                                            <option value="Business Expense">Business Expense</option>
                                            <option value="Freelance Pak Expense">Freelance Pak Expense</option>
                                            <option value="Freelance Abroad Expense">Freelance Abroad Expense</option>
                                            <option value="Life Insurance">Expense On Life Insurance Commission</option>
                                            <option value="Non Life Insurance">Expense On Non Life Insurance Commission</option>
                                            <option value="Advertising">Expense On Advertising Commission</option>
                                            <option value="Other">Expense On Other Commission</option>

                                            




                                        </select>
                                        
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="">Expense Type</label>
                                        <select class="form-control" id="expenseType_0" name="expenseType_0">
                                            <option value="unselected">Select Expense Type</option>
                                            <option value="Rent">Rent</option>
                                            <option value="Rates/ taxes / Cess">Rates/ taxes / Cess</option>
                                            <option value="Salaries / Wages">Salaries / Wages</option>
                                            <option value="Travelling / Vehicle Maintenance">Travelling / Vehicle Maintenance</option>
                                            <option value="Electricity / Water / Gas">Electricity / Water / Gas</option>
                                            <option value="Communication">Communication</option>
                                            <option value="Repair / Maintenance">Repair / Maintenance</option>
                                            <option value="Stationery / Office Supplies">Stationery / Office Supplies</option>
                                            <option value="Advertisement / Publicity / Promotion">Advertisement / Publicity / Promotion</option>
                                            <option value="Insurance">Insurance</option>
                                            <option value="Professional Charges">Professional Charges</option>
                                            <option value="Profit on debt / Mark up">Profit on debt / Mark up</option>
                                            <option value="Donation / Charity">Donation / Charity</option>
                                            <option value="Brokerage / Commission">Brokerage / Commission</option>
                                            <option value="Other Indirect Expenses">Other Indirect Expenses</option>
                                            <option value="Irrecoverable Debt written off">Irrecoverable Debt written off</option>
                                            <option value="Obsolete Stock / Fixed Assets Written off">Obsolete Stock / Fixed Assets Written off</option>
                                            <option value="Accounting Loss on sale of Intangibles Assets">Accounting Loss on sale of Intangibles Assets</option>
                                            <option value="Contribution to Approved Gratuity, pension, superannuation funds">Contribution to Approved Gratuity, pension, superannuation funds</option>
                                            <option value="Accounting loss on sale of Asset">Accounting loss on sale of Asset</option>
                                            <option value="Accounting Amortization">Accounting Amortization</option>
                                            <option value="Accounting Depreciation">Accounting Depreciation</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <button type="button" id="expenseAdd" class="btn btn-info mr-2">Add More Expense</button>

                        <br>
                        

                        <input hidden id="expenseCount" name="expenseCount" type="number" value="1">
                        <br><p id="totalExpense"></p>
        
                        <br>
                        <div class="col-12 grid-margin">
                            <button type="button" id="btn18" class="btn btn-info mr-2">Back </button>
                            <button type="button" id="btn8" class="btn btn-primary mr-2">Next </button>
                        </div>
        
                    </div>
                </div>
                {{-- step8 card end --}}



                {{-- step3 card --}}
                <div class="card" id="Step3" style="display: none">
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


                                <input name="registration_number[]" type="text"  hidden>
                                <input name="make[]" type="text"  hidden>
                                <input name="model[]" type="text"  hidden>
                                <input name="quantity[]" type="text"  hidden>
                                <input name="details[]" type="text"  hidden>
        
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

                                <input name="area[]" type="text"   hidden>
                                <input name="location[]" type="text"  hidden>
                                <input name="quantity[]" type="text"  hidden>
                                <input name="details[]" type="text"  hidden>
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

                                <input name="area[]" type="text"  hidden>
                                <input name="location[]" type="text"  hidden>
                                <input name="tax_paid_on_purchase[]" type="text"  hidden>
                                <input name="registration_number[]" type="text"  hidden>
                                <input name="make[]" type="text"  hidden>
                                <input name="model[]" type="text"  hidden>
                                <input name="details[]" type="text"  hidden>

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

                                <input name="area[]" type="text"  hidden>
                                <input name="location[]" type="text"  hidden>
                                <input name="tax_paid_on_purchase[]" type="text"  hidden>
                                <input name="registration_number[]" type="text"  hidden>
                                <input name="make[]" type="text"  hidden>
                                <input name="model[]" type="text"  hidden>
                                <input name="quantity[]" type="text"  hidden>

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

                                <input name="area[]" type="text"  hidden>
                                <input name="location[]" type="text"  hidden>
                                <input name="tax_paid_on_purchase[]" type="text"  hidden>
                                <input name="registration_number[]" type="text"  hidden>
                                <input name="make[]" type="text"  hidden>
                                <input name="model[]" type="text"  hidden>
                                <input name="quantity[]" type="text"  hidden>
                                <input name="details[]" type="text"  hidden>

                    `);
                    break;
                // Add more cases for other asset types as needed
            }
        
            });
        });
        
        </script>



            {{-- step31 card --}}
            <div class="card" id="Step31" style="display: none">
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
    
                      
                            <br>
                            <div id="sold-add-div" class="col-md-3">
                                {{-- <button id="bought-add-btn" type="button" class="btn btn-primary mt-4">Add More Assets </button> --}}
    
                                <button id="sold-add-btn" type="button" class="btn btn-primary mt-4">Add More Assets </button>
    
                            </div>
    
                            {{-- asset-sold-box --}}
    
                            <div id="assets-sold-box">
                                                        
                            </div>
    
    
    
    
    
    
    
    
                        </div>
    
    
    
    
    
    
                    </div>
                    {{-- assets box end --}}
    
    
    
    
    
                    <br>
                    <div class="col-12 grid-margin">
                        <button type="button" id="btn131" class="btn btn-info mr-2">Back </button>
                        <button type="button" id="btn31" class="btn btn-primary mr-2">Next </button>
                    </div>
    
                </div>
            </div>             </div>

            {{-- ss --}}
            {{-- step31 card end --}}
        
        
        
        
    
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

                            <input name="registration_number_sold[]" type="text" hidden  id="">
                            <input name="make_sold[]" type="text" hidden  >
                            <input name="quantity_sold[]" type="text" hidden  >
                            <input name="model_sold[]" type="text" hidden  >
                            <input name="details_sold[]" type="text" hidden  >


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

                            <input name="tax_paid_on_sold[]" type="text" hidden  id="">
                            <input name="tax_paid_on_sale_sold[]" type="text" hidden  id="">
                            <input name="location_sold[]" type="text" hidden  id="">
                            <input name="quantity_sold[]" type="text" hidden  >
                            <input name="details_sold[]" type="text" hidden  >
                            <input name="area_sold[]" type="text" hidden  >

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

                            <input name="tax_paid_on_sold[]" type="text" hidden  id="">
                            <input name="tax_paid_on_sale_sold[]" type="text" hidden  id="">
                            <input name="location_sold[]" type="text" hidden  id="">
                            <input name="registration_number_sold[]" type="text" hidden  id="">
                            <input name="make_sold[]" type="text" hidden  >
                            <input name="model_sold[]" type="text" hidden  >
                            <input name="details_sold[]" type="text" hidden  >
                            <input name="area_sold[]" type="text" hidden  >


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
                                    <input type="number" class="form-control" name="purchase_amount_sold[]" />
                                </div>
                            </div>
                        </div>


                            <input name="sale_price_sold[]" type="text" hidden  id="">
                            <input name="tax_paid_on_sold[]" type="text" hidden  id="">
                            <input name="tax_paid_on_sale_sold[]" type="text" hidden  id="">
                            <input name="location_sold[]" type="text" hidden  id="">
                            <input name="registration_number_sold[]" type="text" hidden  id="">
                            <input name="make_sold[]" type="text" hidden  >
                            <input name="quantity_sold[]" type="text" hidden  >
                            <input name="model_sold[]" type="text" hidden  >
                            <input name="area_sold[]" type="text" hidden  >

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
                                    <input type="number" class="form-control" name="purchase_amount_sold[]" />
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="sale_price_sold">Sale Price</label>
                                    <input type="number" class="form-control" name="sale_price_sold[]" />
                                </div>
                            </div>
                        </div>

                            <input name="tax_paid_on_sold[]" type="text" hidden  id="">
                            <input name="tax_paid_on_sale_sold[]" type="text" hidden  id="">
                            <input name="location_sold[]" type="text" hidden  id="">
                            <input name="registration_number_sold[]" type="text" hidden  id="">
                            <input name="make_sold[]" type="text" hidden  >
                            <input name="quantity_sold[]" type="text" hidden  >
                            <input name="model_sold[]" type="text" hidden  >
                            <input name="area_sold[]" type="text" hidden  >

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
                                    <input type="number" class="form-control" name="purchase_amount_sold[]" />
                                </div>
                            </div>
                        </div>

                            <input name="sale_price_sold[]" type="text" hidden  id="">
                            <input name="tax_paid_on_sold[]" type="text" hidden  id="">
                            <input name="tax_paid_on_sale_sold[]" type="text" hidden  id="">
                            <input name="location_sold[]" type="text" hidden  id="">
                            <input name="registration_number_sold[]" type="text" hidden  id="">
                            <input name="make_sold[]" type="text" hidden  >
                            <input name="quantity_sold[]" type="text" hidden  >
                            <input name="model_sold[]" type="text" hidden  >
                            <input name="area_sold[]" type="text" hidden  >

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
                                    <input type="number" class="form-control" name="sale_price_sold[]" />
                                </div>
                            </div>
                        </div>

                        <input name="purchase_amount_sold[]" type="text" hidden  id="">
                            <input name="tax_paid_on_sold[]" type="text" hidden  id="">
                            <input name="tax_paid_on_sale_sold[]" type="text" hidden  id="">
                            <input name="location_sold[]" type="text" hidden  id="">
                            <input name="registration_number_sold[]" type="text" hidden  id="">
                            <input name="make_sold[]" type="text" hidden  >
                            <input name="quantity_sold[]" type="text" hidden  >
                            <input name="model_sold[]" type="text" hidden  >
                            <input name="details_sold[]" type="text" hidden  >
                            <input name="area_sold[]" type="text" hidden  >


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
                                    <input type="number" class="form-control" name="purchase_amount_sold[]" />
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="sale_price_sold">Sale Price</label>
                                    <input type="number" class="form-control" name="sale_price_sold[]" />
                                </div>
    
                                <div class="form-group">
                                    <label for="tax_paid_on_sale_sold">Tax Paid</label>
                                    <input type="number" class="form-control" name="tax_paid_on_sale_sold[]" />
                                </div>
    
    
                            </div>
    
         
    
                        </div>

                            <input name="location_sold[]" type="text" hidden  id="">
                            <input name="registration_number_sold[]" type="text" hidden  id="">
                            <input name="make_sold[]" type="text" hidden  >
                            <input name="quantity_sold[]" type="text" hidden  >
                            <input name="model_sold[]" type="text" hidden  >
                            <input name="area_sold[]" type="text" hidden  >
                            <input name="tax_paid_on_sold[]" type="text" hidden  id="">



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



        {{-- step4 card --}}
        <div class="card" id="Step4" style="display: none">
            <div class="card-body">
                <h4 class="card-title">Bank Accounts Balance</h4>
                {{-- <p class="card-description"> </p> --}}

                <!-- Bank Accounts Balance Section -->
            <div class="row" id="bank-accounts-balance-section">

                  {{--   <div class="col-md-6">
                        <div class="form-group">
                            <label for="beginning_balance">Balance of all bank accounts beginning of this Tax Year (July
                                1)</label>
                            <input type="number" class="form-control" name="beginning_balance" id="beginning_balance">
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="end_balance">Balance of all bank accounts end of this Tax Year (June
                                30th)</label>
                            <input type="number" class="form-control" name="end_balance" id="end_balance">
                        </div>
                    </div> --}}
                

                <div class="col-md-6">
                    <div class="form-group">
                        <label for="cash_hand_now">Bank</label>
                        <input type="text" class="form-control" name="bank" id="">
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="form-group">
                        <label for="cash_hand_now">Address</label>
                        <input type="text" class="form-control" name="address" id="">
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="form-group">
                        <label for="cash_hand_now">Account No</label>
                        <input type="text" class="form-control" name="account_no" id="">
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="form-group">
                        <label for="cash_hand_now">Starting Balance</label>
                        <input type="number" class="form-control" name="starting_balance" id="">
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="form-group">
                        <label for="cash_hand_now">Ending Balance</label>
                        <input type="number" class="form-control" name="ending_balance" id="">
                    </div>
                </div>

            </div> 

                <br>
                <div class="col-12 grid-margin">
                    <button type="button" id="btn14" class="btn btn-info mr-2">Back </button>
                    <button type="button" id="btn4" class="btn btn-primary mr-2">Next </button>
                </div>

            </div>
        </div>
        {{-- step4 card end --}}

        {{-- step5 card --}}
        <div class="card" id="Step5" style="display: none">
            <div class="card-body">
                <h4 class="card-title">Cash Details</h4>
                {{-- <p class="card-description"> </p> --}}

                <!-- Funds from Friends or Family Abroad Section -->
                <div class="row" id="funds-from-abroad-section">

                    {{-- <div class="col-md-6">
                        <div class="form-group">
                            <label for="funds_received_abroad">Did you receive any funds from friends or family
                                abroad?</label>
                            <input type="number" class="form-control" name="funds_received_abroad"
                                id="funds_received_abroad">
                        </div>
                    </div> --}}

                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="cash_hand_now">Cash at hand now </label>
                            <input type="number" class="form-control" name="cash_hand_now"
                                id="cash_hand_now">
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="previous_cash_balance">Previous Cash Balance</label>
                            <input type="number" class="form-control" name="previous_cash_balance" id="previous_cash_balance">
                        </div>
                    </div>
                    
                   

                </div>



                <br>
                <div class="col-12 grid-margin">
                    <button type="button" id="btn15" class="btn btn-info mr-2">Back </button>
                    <button type="submit" id="btn5" class="btn btn-primary mr-2">Submit </button>
                </div>

            </div>
        </div>
        {{-- step5 card end --}}







    </form>
    <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>

    <script>
        $(document).ready(function() {


            // Function to calculate the total expense
            function calculateTotalExpense() {
                let totalExpense = 0;
                $('.expenseIncome').each(function() {
                    let value = parseFloat($(this).val());
                    if (!isNaN(value)) {
                        totalExpense += value;
                    }
                });
                $('#totalExpense').text('Total Expense: ' + totalExpense);
            }

            // Event listener for changes in the input fields with class 'expenseIncome'
            $(document).on('input', '.expenseIncome', calculateTotalExpense);

            // Initial calculation of total expense when the page loads
            $(document).ready(calculateTotalExpense);


            // Function to clone the expense section
            let expenseCount = 1; // Initialize a counter for unique IDs

            // Function to clone the expense section
            $('#expenseAdd').on('click', function() {
                // Clone the first expense section
                var clone = $('#expense-section').first().clone();

                // Clear the input values
                clone.find('input').val('');

                // Reset the select box to the default value
                clone.find('select').prop('selectedIndex', 0);

                // Update the IDs and names of the cloned inputs and selects

                clone.find('input').attr('id', 'expense_' + expenseCount);
                clone.find('input').attr('name', 'expense_' + expenseCount);
                // clone.find('select').attr('id', 'expenseType_' + expenseCount);
                clone.find('select#expenseType_0').attr('name', 'expenseType_' + expenseCount);
                clone.find('select#expenseFor_0').attr('name', 'expenseFor_' + expenseCount);


                clone.find('select#expenseFor_0').attr('id', 'expenseFor_' + expenseCount);
                // clone.find('select#expenseFor_0').attr('name', 'expenseFor_' + expenseCount);
                clone.find('select#expenseType_0').attr('id', 'expenseType_' + expenseCount);
                // clone.find('select#expenseType_0').attr('name', 'expenseType_' + expenseCount);
             

                // Increment the counter
                expenseCount++;
                // Update the hidden expense count input field
                $('#expenseCount').val(expenseCount);
              

                // Append the cloned section after the last expense section
                $('#expenses-container').append(clone);
            });



            $("#btn1").click(function() {
                $("#step1").hide();
                $("#Step2").show();
            });

            $("#btn2").click(function() {
                $("#Step2").hide();
                $("#Step3").show();  // change to 8
            });

            $("#btn8").click(function() {
                $("#Step8").hide();
                $("#Step3").show();
            });


            $("#btn3").click(function() {
                $("#Step3").hide();
                $("#Step31").show();
            });

            $("#btn31").click(function() {
                $("#Step31").hide();
                $("#Step4").show();
            });

            $("#btn4").click(function() {
                $("#Step4").hide();
                $("#Step5").show();
            });

            // back conditions
            $("#btn12").click(function() {
                $("#Step2").hide();
                $("#step1").show();
            });

            $("#btn18").click(function() {
                $("#Step8").hide();
                $("#Step2").show();
            });

            $("#btn13").click(function() {
                $("#Step3").hide();
                $("#Step31").show();  // 8 
            });

            $("#btn131").click(function() {
                $("#Step31").hide();
                $("#Step3").show();  // 8 
            });

            $("#btn14").click(function() {
                $("#Step4").hide();
                $("#Step3").show();
            });
            $("#btn15").click(function() {
                $("#Step5").hide();
                $("#Step4").show();
            });

            // hide show
            // $('#firstTime').change(function() {
            //     if ($(this).val() === 'Yes') {
            //         $('#addressDiv').show();
            //         $('#passSec').hide();
            //     } 
            //     else if ($(this).val() === 'No') {
            //         $('#addressDiv').hide();
            //         $('#passSec').show();
            //     }
            // });
            function toggleSections() {
                if ($('.firstTime:checked').val() === 'Yes') {
                    $('#addressDiv').show();
                    $('#passSec').hide();
                } else {
                    $('#addressDiv').hide();
                    $('#passSec').show();
                }
            }

            $(document).ready(function() {
                toggleSections(); // Run on page load
                $('.firstTime').change(function() {
                    toggleSections(); // Run on change
                });

                togglePassSections(); // Run on page load
                $('.passAsk').change(function() {
                    togglePassSections(); // Run on change
                });

            });

            // $('#passAsk').change(function() {
            //     if ($(this).val() === 'Yes') {
            //         $('#passDiv').show();
            //         $('#chargeDiv').hide();
            //     } 
            //     else if ($(this).val() === 'No') {
            //         $('#passDiv').hide();
            //         $('#chargeDiv').show();
            //     }
            // });

            function togglePassSections() {
                if ($('.passAsk:checked').val() === 'Yes') {
                    $('#passDiv').show();
                    $('#chargeDiv').hide();
                } else {
                    $('#passDiv').hide();
                    $('#chargeDiv').show();
                }
            }

           

        });
    </script>

<script>
    function toggleAssetsBoughtFields(show) {
        var fields = document.getElementById('assets-bought-fields');
        var beginningSection = document.getElementById('assets-beginning-section');
        fields.style.display = show ? 'block' : 'none';
        beginningSection.style.display = show ? 'block' : 'none';

        if (!show) {
            clearAssetFields();
        }
    }

    function addMoreAssetFields() {
        var container = document.getElementById('asset-fields-container');
        var original = document.querySelector('.asset-fields').cloneNode(true);

        // Clear the input values in the cloned node
        var inputs = original.querySelectorAll('input');
        inputs.forEach(input => input.value = '');

        container.appendChild(original);
    }

    function clearAssetFields() {
        var container = document.getElementById('asset-fields-container');
        container.innerHTML = '';
        addMoreAssetFields(); // Add one initial set of fields
    }
</script>

<script>
    //     function toggleSalaryFields(show) {
    //     var salaryFields = document.getElementById('salary-fields');
    //     var salaryFieldsTax = document.getElementById('salary-fields-tax');
    //     if (show) {
    //         salaryFields.style.display = 'block';
    //         salaryFieldsTax.style.display = 'block';
    //     } else {
    //         salaryFields.style.display = 'none';
    //         salaryFieldsTax.style.display = 'none';
    //     }
    // }
    function toggleSalaryFields() {
        var fields = document.getElementById('salary-fields');
        var salaryFieldsTax = document.getElementById('salary-fields-tax');
        var radioButton = document.getElementById('salary_yes');
        


        if (fields.style.display === 'none' || fields.style.display === '') {
            fields.style.display = 'block';
            radioButton.checked = true;

            salaryFieldsTax.style.display = 'block';

        } else {
            fields.style.display = 'none';
            radioButton.checked = false;
            salaryFieldsTax.style.display = 'none';

        }
    }

    function toggleBusinessFields() {
        var fields = document.getElementById('business-fields');
        var salaryFieldsTax = document.getElementById('business-fields-tax');
        var radioButton = document.getElementById('business_yes');
        


        if (fields.style.display === 'none' || fields.style.display === '') {
            fields.style.display = 'block';
            radioButton.checked = true;

            salaryFieldsTax.style.display = 'block';

        } else {
            fields.style.display = 'none';
            radioButton.checked = false;
            salaryFieldsTax.style.display = 'none';

        }
    }

    function toggleAbroadFields() {
        var fields = document.getElementById('abroad-fields');
        var salaryFieldsTax = document.getElementById('abroad-fields-tax');
        var radioButton = document.getElementById('abroad_yes');
        


        if (fields.style.display === 'none' || fields.style.display === '') {
            fields.style.display = 'block';
            radioButton.checked = true;

            salaryFieldsTax.style.display = 'block';

        } else {
            fields.style.display = 'none';
            radioButton.checked = false;
            salaryFieldsTax.style.display = 'none';

        }
    }

    function togglePensionFields() {
        var fields = document.getElementById('pension-fields');
        var radioButton = document.getElementById('pension_yes');
        if (fields.style.display === 'none' || fields.style.display === '') {
            fields.style.display = 'block';
            radioButton.checked = true;
        } else {
            fields.style.display = 'none';
            radioButton.checked = false;
        }
    }

    function toggleCommissionsFields() {
        var fields = document.getElementById('commissions-type-field');
        var radioButton = document.getElementById('commissions_button');

        if (fields.style.display === 'none' || fields.style.display === '') {
            fields.style.display = 'block';
            radioButton.checked = true;
        } else {
            fields.style.display = 'none';
            radioButton.checked = false;
        }
    }
                
    function toggleLifeCommissionFields() {
        var fields = document.getElementById('life-commission-fields');
        var radioButton = document.getElementById('life_commission_button');

          if (fields.style.display === 'none' || fields.style.display === '') {
            fields.style.display = 'block';
            radioButton.checked = true;
        } else {
            fields.style.display = 'none';
            radioButton.checked = false;
        }
    }

    function toggleNonLifeCommissionFields() {
        var fields = document.getElementById('non-life-commission-fields');
        var radioButton = document.getElementById('non_life_commission_button');

        if (fields.style.display === 'none' || fields.style.display === '') {
            fields.style.display = 'block';
            radioButton.checked = true;
        } else {
            fields.style.display = 'none';
            radioButton.checked = false;
        }
    }

    function toggleAdvertisingCommissionFields() {
        var fields = document.getElementById('advertising-commission-fields');
        var radioButton = document.getElementById('advertising_commission_button');

        if (fields.style.display === 'none' || fields.style.display === '') {
            fields.style.display = 'block';
            radioButton.checked = true;
        } else {
            fields.style.display = 'none';
            radioButton.checked = false;
        }
    }

    function toggleOtherCommissionFields() {
        var fields = document.getElementById('other-commission-fields');
        var radioButton = document.getElementById('other_commission_button');

        if (fields.style.display === 'none' || fields.style.display === '') {
            fields.style.display = 'block';
            radioButton.checked = true;
        } else {
            fields.style.display = 'none';
            radioButton.checked = false;
        }
    }

    function toggleFreelancerFields() {
        var fields = document.getElementById('freelancer-fields');
        var radioButton = document.getElementById('freelancer_button');

        if (fields.style.display === 'none' || fields.style.display === '') {
            fields.style.display = 'block';
            radioButton.checked = true;
        } else {
            fields.style.display = 'none';
            radioButton.checked = false;
        }
    }

    function toggleRentalIncomeFields() {
        var fields = document.getElementById('rental-income-fields');
        var radioButton = document.getElementById('rental_income_button');

        if (fields.style.display === 'none' || fields.style.display === '') {
            fields.style.display = 'block';
            radioButton.checked = true;
        } else {
            fields.style.display = 'none';
            radioButton.checked = false;
        }
    }

    function toggleProfitBankFields() {
        var fields = document.getElementById('profit-bank-fields');
        var radioButton = document.getElementById('profit_bank_button');
        var subOptions = document.getElementById('profit-another-bank-section');

        

        if (fields.style.display === 'none' || fields.style.display === '') {
            fields.style.display = 'block';
            subOptions.style.display = 'block';
            radioButton.checked = true;
        } else {
            fields.style.display = 'none';
            subOptions.style.display = 'none';
            radioButton.checked = false;
        }
    }

    function toggleProfitAnotherBankFields() {
        var fields = document.getElementById('profit-another-bank-fields');
        var radioButton = document.getElementById('profit_another_bank_button');

        if (fields.style.display === 'none' || fields.style.display === '') {
            fields.style.display = 'block';
            radioButton.checked = true;
        } else {
            fields.style.display = 'none';
            radioButton.checked = false;
        }
    }


    function toggleProfitDividendsFields() {
        var fields = document.getElementById('profit-dividends-fields');
        var radioButton = document.getElementById('profit_dividends_button');

        if (fields.style.display === 'none' || fields.style.display === '') {
            fields.style.display = 'block';
            radioButton.checked = true;
        } else {
            fields.style.display = 'none';
            radioButton.checked = false;
        }
    }

    function toggleAssetSaleFields() {
        var fields = document.getElementById('asset-sale-fields');
        var radioButton = document.getElementById('asset_sale_button');

        if (fields.style.display === 'none' || fields.style.display === '') {
            fields.style.display = 'block';
            radioButton.checked = true;
        } else {
            fields.style.display = 'none';
            radioButton.checked = false;
        }
    }

    function toggleProfitBondsFields() {
        var fields = document.getElementById('profit-bonds-fields');
        var radioButton = document.getElementById('profit_bonds_button');

        if (fields.style.display === 'none' || fields.style.display === '') {
            fields.style.display = 'block';
            radioButton.checked = true;
        } else {
            fields.style.display = 'none';
            radioButton.checked = false;
        }
    }


    </script>


    @endsection