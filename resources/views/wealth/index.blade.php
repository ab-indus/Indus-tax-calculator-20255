@extends('admin_frontend.master')
@section('content')

    
 <div class="content-wrapper">
{{-- <form action="{{ url('Quotes/4')}}" method="Get" enctype="multipart/form-data">
@csrf --}}

    <div class="card my-2" id="cloneILPContainer">
    <div class="card-body">

        <h4 class="card-title">Wealth Details </h4>
         <p class="card-description"></p>


         {{-- due task card --}}
    <div class="row ">
     
              
         
              {{-- <h4 class="card-title">Wealth</h4> --}}
              <div class="table-responsive">

                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th class="card-title">Agricultural Number</th>
                            <th class="card-title">Agricultural Address</th>
                            <th class="card-title">Agricultural Area</th>
                            <th class="card-title">Commercial Number</th>
                            <th class="card-title">Commercial Address</th>
                            <th class="card-title">Commercial Area</th>
                            <th class="card-title">Business Number</th>
                            <th class="card-title">Business Name</th>
                            <th class="card-title">Equipment Number</th>
                            <th class="card-title">Animal Number</th>
                            <th class="card-title">Investment Number</th>
                            <th class="card-title">Investment IBAN</th>
                            <th class="card-title">Investment Details</th>
                            <th class="card-title">Debt Number</th>
                            <th class="card-title">Debt CNIC</th>
                            <th class="card-title">Debt Details</th>
                            <th class="card-title">Motor Vehicles Number</th>
                            <th class="card-title">Motor Vehicles Registration</th>
                            <th class="card-title">Motor Vehicles Details</th>
                            <th class="card-title">Precious Possessions Number</th>
                            <th class="card-title">Household Effect Number</th>
                            <th class="card-title">Personal Items Number</th>
                            <th class="card-title">Cash Non-Business Number</th>
                            <th class="card-title">Any Other Assets Number</th>
                            <th class="card-title">Any Other Assets Details</th>
                            <th class="card-title">Assets In Others Name Number</th>
                            <th class="card-title">Assets In Others Name Details</th>
                            <th class="card-title">Assets Outside Pakistan Number</th>
                            <th class="card-title">Assets Outside Pakistan Details</th>
                            <th class="card-title">Foreign Company Capital Number</th>
                            <th class="card-title">Foreign Company Name</th>
                            <th class="card-title">Foreign Company Country</th>
                            <th class="card-title">Foreign Company Reg Number</th>
                            <th class="card-title">Foreign Company Incorporation Date</th>
                            <th class="card-title">Foreign Company Share Percentage</th>
                            <th class="card-title">Foreign Company Income Declared</th>
                            <th class="card-title">Foreign Company Tax Year</th>
                            <th class="card-title">Credit Non-Business Number</th>
                            <th class="card-title">Credit Non-Business CNIC</th>
                            <th class="card-title">Credit Non-Business Details</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($wealthStatements as $item)
                            <tr>
                                <td>{{ $item->agricultural_number }}</td>
                                <td>{{ $item->agricultural_address }}</td>
                                <td>{{ $item->agricultural_area }}</td>
                                <td>{{ $item->commercial_number }}</td>
                                <td>{{ $item->commercial_address }}</td>
                                <td>{{ $item->commercial_area }}</td>
                                <td>{{ $item->business_number }}</td>
                                <td>{{ $item->business_name }}</td>
                                <td>{{ $item->equipment_number }}</td>
                                <td>{{ $item->animal_number }}</td>
                                <td>{{ $item->investment_number }}</td>
                                <td>{{ $item->investment_iban }}</td>
                                <td>{{ $item->investment_details }}</td>
                                <td>{{ $item->debt_number }}</td>
                                <td>{{ $item->debt_cnic }}</td>
                                <td>{{ $item->debt_details }}</td>
                                <td>{{ $item->motor_vehicles_number }}</td>
                                <td>{{ $item->motor_vehicles_registration }}</td>
                                <td>{{ $item->motor_vehicles_details }}</td>
                                <td>{{ $item->precious_possessions_number }}</td>
                                <td>{{ $item->household_effect_number }}</td>
                                <td>{{ $item->personal_items_number }}</td>
                                <td>{{ $item->cash_non_business_number }}</td>
                                <td>{{ $item->any_other_assets_number }}</td>
                                <td>{{ $item->any_other_assets_details }}</td>
                                <td>{{ $item->assets_in_others_name_number }}</td>
                                <td>{{ $item->assets_in_others_name_details }}</td>
                                <td>{{ $item->assets_outside_pakistan_number }}</td>
                                <td>{{ $item->assets_outside_pakistan_details }}</td>
                                <td>{{ $item->foreign_company_capital_number }}</td>
                                <td>{{ $item->foreign_company_name }}</td>
                                <td>{{ $item->foreign_company_country }}</td>
                                <td>{{ $item->foreign_company_reg_number }}</td>
                                <td>{{ $item->foreign_company_incorporation_date }}</td>
                                <td>{{ $item->foreign_company_share_percentage }}</td>
                                <td>{{ $item->foreign_company_income_declared }}</td>
                                <td>{{ $item->foreign_company_tax_year }}</td>
                                <td>{{ $item->credit_non_business_number }}</td>
                                <td>{{ $item->credit_non_business_cnic }}</td>
                                <td>{{ $item->credit_non_business_details }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
               

              </div>
            </div>
         
  
  {{-- due task card end  --}}
   
        


<br>
{{-- <div class="col-12 grid-margin">
    <button type="submit" class="btn btn-primary mr-2" >Submit </button> 
 
 </div> --}}



</div></div>

{{-- </form> --}}




<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>



@endsection
