@extends('admin_frontend.master')
@section('content')

    
 <div class="content-wrapper">
{{-- <form action="{{ url('Quotes/4')}}" method="Get" enctype="multipart/form-data">
@csrf --}}

    <div class="card my-2" id="cloneILPContainer">
    <div class="card-body">

        <h4 class="card-title">Wealth Statement </h4>
         <p class="card-description"></p>

         {{-- {{$taxForm}} --}}
         @php
                $totalTaxHeld = 
                $taxForm->total_salary_tax_withheld +
                $taxForm->pension_tax_withheld +
                $taxForm->tax_withheld_life +
                $taxForm->tax_withheld_non_life +
                $taxForm->tax_withheld_advertising +
                $taxForm->tax_withheld_other +
                $taxForm->tax_withheld_agricultural_rental +
                $taxForm->tax_withheld_other_rental +
                $taxForm->tax_withheld_bank +
                $taxForm->tax_withheld_another_bank +
                $taxForm->tax_withheld_dividend +
                $taxForm->tax_withheld_asset_sale +
                $taxForm->tax_withheld_bonds +
                $taxForm->commission_life_held +
                $taxForm->commission_non_life_held +
                $taxForm->commission_ad_held +
                $taxForm->commission_other_held +
                $taxForm->freelance_pak_held +
                $taxForm->freelance_out_held +
                $taxForm->bonds_held +
                $taxForm->dividend_held +
                $taxForm->debt_held +
                $taxForm->asset_sale_held +
                $taxForm->rental_ag_held +
                $taxForm->rental_no_held +
                $taxForm->pak_withheld +
                $taxForm->abroad_withheld;
         @endphp

         {{-- due task card --}}
    <div class="row ">
     
              
          
              <h4 class="card-title">Statement</h4>
              <div class="table-responsive">
                <table class="table table-bordered">
                    <thead>
                    <tr>
                      
                      <th class="card-title">Name</th>
                      <th class="card-title">Amount</th>
                      <th class="card-title">Inflow </th>
                      <th class="card-title">Outflow</th>
                     
                    </tr>
                  </thead>
                  <tbody>

                    <tr>
                        <td>Total Inflow</td>
                        <td id="total-income2"></td>
                        <td class="inflow-amount" id="total-income3"></td>
                        <td></td>
                    </tr>

                    <tr>
                        <td>Expenses</td>
                        <td id="expense-amount">{{$totalExpense}}</td>
                        <td></td>
                        <td id="expense-amount2" class="outflow-amount">{{$totalExpense}}</td>
                    </tr>

                    <tr>
                        <td>Funds from Family/Friends</td>
                        <td id="funds-amount">0 </td>
                        <td id="funds-amount2" class="inflow-amount"></td>
                        <td></td>
                    </tr>

                    <tr>
                        <td>Funds from Family/Friends Abroad</td>
                        <td>{{ $taxForm->funds_received_abroad }}</td>
                        <td></td>
                        <td></td>
                    </tr>

                    <tr>
                        <td>Tax with held</td>
                        <td>{{ $totalTaxHeld }}</td>
                        <td></td>
                        <td class="outflow-amount">{{ $totalTaxHeld }}</td>
                    </tr>

                  
                    <tr>
                        <td colspan="4"></td>
                    </tr>


                    <tr>
                        <td>Assets  Bought This Year</td>
                        <td>{{$sumBought}}</td>
                        <td></td>
                        <td></td>
                    </tr>

                    <tr>
                        <td>Assets Sold This Year</td>
                        <td>{{$sumSold}}</td>
                        <td></td>
                        <td></td>
                    </tr>

                    <tr>
                        <td>Previous Assets Total</td>
                        <td>{{$sumStarting}}</td>
                        <td></td>
                        <td></td>
                    </tr>

                    <tr>
                        <td>Total Assets  Now</td>
                        <td>{{$sumEnding}}</td>
                        <td></td>
                        <td></td>
                    </tr>

                    <tr>
                        <td>Assets Increase</td>
                        <td>{{$sumIncrease}}</td>
                        <td></td>
                        <td class="outflow-amount">{{$sumIncrease}}</td>
                    </tr>

                    <tr>
                        <td>Assets Decrease</td>
                        <td>{{$sumDecrease}}</td>
                        <td class="inflow-amount">{{$sumDecrease}}</td>
                        <td></td>
                    </tr>

                    <tr>
                        <td colspan="4"></td>
                    </tr>


                    <tr>
                        <td>Cash at hand now if any</td>
                        <td>{{$cashAtHandNowSum}}</td>
                        <td></td>
                        <td></td>
                    </tr>

                    <tr>
                        <td>Previous Cash Balance if any</td>
                        <td>{{$previousCashBalanceSum}}</td>
                        <td></td>
                        <td></td>
                    </tr>

                    <tr>
                        <td>Increase in Cash  if any</td>
                        <td>{{$increaseInCashSum}}</td>
                        <td></td>
                        <td class="outflow-amount">{{$increaseInCashSum}}</td>
                    </tr>

                    <tr>
                        <td>Decrease in Cash if any</td>
                        <td>{{$decreaseInCashSum}}</td>
                        <td class="inflow-amount">{{$decreaseInCashSum}}</td>
                        <td></td>
                    </tr>

                    <tr>
                        <td colspan="4"></td>
                    </tr>

                    <tr>
                        <td>Bank Accounts Balance Now</td>
                        <td>{{$endingBalanceSum}}</td>
                        <td></td>
                        <td></td>
                    </tr>

                    <tr>
                        <td>Previous Bank Accounts Balance</td>
                        <td>{{$startingBalanceSum}}</td>
                        <td></td>
                        <td></td>
                    </tr>

                    <tr>
                        <td>Increase in Balance</td>
                        <td>{{$increaseSum}}</td>
                        <td></td>
                        <td class="outflow-amount">{{$increaseSum}}</td>
                    </tr>

                    <tr>
                        <td>Decrease in Balance</td>
                        <td>{{$decreaseSum}}</td>
                        <td class="inflow-amount">{{$decreaseSum}}</td>
                        <td></td>
                    </tr>

                    <tr>
                        <td colspan="4"></td>
                    </tr>

                    <tr>
                        <td class="card-title">Total</td>
                        <td></td>
                        <td class="card-title" id="total-in"></td>
                        <td class="card-title" id="total-out"></td>
                    </tr>
                          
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

{{-- new card --}}
<div class="card my-2" id="cloneILPContainer">
    <div class="card-body">

        <h4 class="card-title">Step 2 </h4>
         <p class="card-description"></p>

    <div class="row ">

        <h4 class="card-title">Table Inflow</h4>
        <div class="table-responsive">
          <table class="table table-bordered">
              <thead>
              <tr>
                
                <th class="card-title">Income Source</th>
                <th class="card-title">Amount</th>
              </tr>
            </thead>
            <tbody>

                <tr>
                    <td>Salary</td>
                    <td class="income">{{ $taxForm->total_annual_salary }}</td>
                </tr>

                <tr>
                    <td>Pension</td>
                    <td class="income">{{ $taxForm->annual_pension_one_source  + $taxForm->pension_another_source}} </td>
                </tr>

                <tr>
                    <td>Business Net</td>
                    <td class="income">{{ $taxForm->total_annual_business}}</td>
                </tr>

                <tr>
                    <td>Commissions Net</td>
                    <td class="income">
                        {{ 
                            $taxForm->commission_life +
                            $taxForm->commission_non_life +
                            $taxForm->commission_ad +
                            $taxForm->commission_other
                         }}
                    </td>
                </tr>

                <tr>
                    <td>Freelance Net</td>
                    <td class="income">{{ $taxForm->freelance_pak + $taxForm->freelance_out }} </td>
                </tr>

                <tr>
                    <td>Rental Income </td>
                    <td class="income">{{ $taxForm->rental_ag + $taxForm->rental_no }}</td>
                </tr>

                <tr>
                    <td>Capital Gains</td>
                    <td class="income">//from where ?</td>
                </tr>

                <tr>
                    <td>Profit on Debt </td>
                    <td class="income"> {{ $taxForm->total_amount_profit_bank}}</td>
                </tr>

                <tr>
                    <td>Funds from Overseas Friends and Family </td>
                    <td class="income">{{ $taxForm->funds_received_abroad }}</td>
                </tr>

                <tr>
                    <td colspan="4"></td>
                </tr>

                <tr>
                    <td>Total Inflow </td>
                    <td id="total-income"></td>
                </tr>
                   

                  </tbody>
              </table>
        </div>
    </div>
   



</div></div>
{{-- step 2 end --}}

{{-- new card --}}
<div class="card my-2" id="cloneILPContainer">
    <div class="card-body">

        <h4 class="card-title">Step 3 </h4>
         <p class="card-description"></p>

          {{-- due task card --}}
    <div class="row ">
     
        <h4 class="card-title">Assets</h4>
        <div class="table-responsive">
            {{-- <p>fields will change - after updating tax form -</p> --}}
            
          <table class="table table-bordered">
              <thead>
              <tr>
                
                <th class="card-title">Asset</th>
                <th class="card-title">Starting Assets/previous year</th>
                <th class="card-title">Ending Assets/asset now</th>
                <th class="card-title">Decrease</th>
                <th class="card-title">Increase</th>
                <th class="card-title">Assets  Bought This Year</th>
                <th class="card-title">Assets Sold This Year</th>

                {{-- <th><h6 class="card-title">Asset Value</h6></th>
                <th><h6 class="card-title">Purchase Date</h6></th>
                <th><h6 class="card-title">Asset Type</h6></th>
                <th><h6 class="card-title">TimeLine</h6></th> --}}
               
              </tr>
            </thead>
            <tbody>

                @foreach($taxForm->assets as $asset)
                    <tr>
                        <td>{{ $asset->asset_type }}</td>
                        <td>{{ $asset->starting }}</td>
                        <td>{{ $asset->ending }}</td>
                        <td>{{ $asset->decrease }}</td>
                        <td>{{ $asset->increase }}</td>
                        <td>{{ $asset->bought }}</td>
                        <td>{{ $asset->sold }}</td>


                    </tr>
                @endforeach
            
                  </tbody>
              </table>
        </div>
    </div>
   

{{-- due task card end  --}}


</div></div>
{{-- step 3 end --}}



{{-- new card --}}
<div class="card my-2" id="cloneILPContainer">
    <div class="card-body">

        <h4 class="card-title">Step 4 </h4>
         <p class="card-description"></p>

    <div class="row ">
     
      
        <h4 class="card-title">Cash</h4>
        <div class="table-responsive">
            {{-- <p>need to add in tax form - so client will submit data first -</p> --}}
          <table class="table table-bordered">
              <thead>
              <tr>
                
                <th class="card-title">Cash at hand now </th>
                <th class="card-title">Previous Cash Balance </th>
                <th class="card-title">Difference</th>
                <th class="card-title">Increase in Cash</th>
                <th class="card-title">Decrease in Cash</th>
               
              </tr>
            </thead>
            <tbody>

                @foreach($taxForm->cash as $cash)
                <tr>
                    <td>{{ $cash->cash_hand_now }}</td>
                    <td>{{ $cash->previous_cash_balance }}</td>
                    <td>{{ $cash->difference }}</td>
                    <td>{{ $cash->increase_in_cash }}</td>
                    <td>{{ $cash->decrease_in_cash }}</td>
                </tr>
            @endforeach
               
                  </tbody>
              </table>
        </div>
      </div>
   



</div></div>
{{-- step 4 end --}}

{{-- new card --}}
<div class="card my-2" id="cloneILPContainer">
    <div class="card-body">

        <h4 class="card-title">Step 5 </h4>
         <p class="card-description"></p>

    <div class="row ">
     
      
        <h4 class="card-title">Bank</h4>
        <div class="table-responsive">
          <table class="table table-bordered">
              <thead>
              <tr>
                
                <th class="card-title">Bank</th>
                <th class="card-title">Address</th>
                <th class="card-title">Account No</th>
                <th class="card-title">Starting Balance</th>
                <th class="card-title">Ending Balance</th>
                <th class="card-title">Decrease</th>
                <th class="card-title">Increase</th>

                {{-- <th><h6 class="card-title">TimeLine</h6></th>
                <th><h6 class="card-title">IBN</h6></th>
                <th><h6 class="card-title">Detail</h6></th>
                <th><h6 class="card-title">Balance</h6></th> --}}

              </tr>
            </thead>
            <tbody>

                    @foreach($taxForm->fbrBank as $bank)
                        <tr>
                            <td>{{ $bank->bank }}</td>
                            <td>{{ $bank->address }}</td>
                            <td>{{ $bank->account_no }}</td>
                            <td>{{ $bank->starting_balance }}</td>
                            <td>{{ $bank->ending_balance }}</td>
                            <td>{{ $bank->decrease }}</td>
                            <td>{{ $bank->increase }}</td>


                        </tr>
                    @endforeach

                  </tbody>
              </table>
        </div>
      </div>
   



</div></div>
{{-- step 5 end --}}


{{-- new card --}}
{{-- <div class="card my-2" id="cloneILPContainer">
    <div class="card-body">

        <h4 class="card-title">Step 2 </h4>
         <p class="card-description"></p>



</div></div> --}}
{{-- step 6 end --}}



<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>

<script>
    $(document).ready(function() {
        var totalIncome = 0;

        $('.income').each(function() {
            var value = parseFloat($(this).text()) || 0; // Parse the text as a float or use 0 if it's not a number
            totalIncome += value;
        });

        $('#total-income').text(totalIncome.toFixed(2)); 
        $('#total-income2').text(totalIncome.toFixed(2));
        $('#total-income3').text(totalIncome.toFixed(2)); // Display the sum with two decimal places
         // Display the sum with two decimal places
    });

</script>

<script>
    $(document).ready(function() {
        function updateTotals() {
            // Sum the inflow amounts
            var totalIn = 0;
            $('.inflow-amount').each(function() {
                var value = parseFloat($(this).text()) || 0;
                totalIn += value;
            });
            $('#total-in').text(totalIn.toFixed(2));

            // Sum the outflow amounts
            var totalOut = 0;
            $('.outflow-amount').each(function() {
                var value = parseFloat($(this).text()) || 0;
                totalOut += value;
            });
            $('#total-out').text(totalOut.toFixed(2));

            // If totalIn and totalOut are not equal, balance them
            if (totalIn !== totalOut) {
                var difference = Math.abs(totalIn - totalOut);
                
                if (totalIn > totalOut) {
                    // Add the difference to expenses to balance inflow and outflow
                    $('#expense-amount').text(difference.toFixed(2));
                    $('#expense-amount2').text(difference.toFixed(2));
                } else {
                    // Add the difference to funds to balance inflow and outflow
                    $('#funds-amount').text(difference.toFixed(2));
                    $('#funds-amount2').text(difference.toFixed(2));
                }
                
                // Recalculate totals after adjustment
                totalIn = 0;
                $('.inflow-amount').each(function() {
                    var value = parseFloat($(this).text()) || 0;
                    totalIn += value;
                });
                $('#total-in').text(totalIn.toFixed(2));

                totalOut = 0;
                $('.outflow-amount').each(function() {
                    var value = parseFloat($(this).text()) || 0;
                    totalOut += value;
                });
                $('#total-out').text(totalOut.toFixed(2));
            }
        }

        // Initial calculation
        updateTotals();
    });


</script>

@endsection
