@extends('admin_frontend.master')
@section('content')

    
 <div class="content-wrapper">
<form action="{{ url('inflow/form')}}" method="Post" enctype="multipart/form-data">
@csrf

    <div class="card my-2" id="cloneILPContainer">
    <div class="card-body">

        <h4 class="card-title">Assests Means </h4>
         <p class="card-description"></p>


            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="totalInflow">Total Inflow</label>
                        <input type="number" class="form-control" id="totalInflow" name="total_inflow" placeholder="Enter Total Inflow">
                    </div>
                    <div class="form-group">
                        <label for="expenses">Expenses</label>
                        <input type="number" class="form-control" id="expenses" name="expenses" placeholder="Enter Expenses">
                    </div>
                    <div class="form-group">
                        <label for="fundsFromFamilyFriends">Funds from Family/Friends</label>
                        <input type="number" class="form-control" id="fundsFromFamilyFriends" name="funds_from_family_friends" placeholder="Enter Funds from Family/Friends">
                    </div>
                    <div class="form-group">
                        <label for="fundsFromFamilyFriendsAbroad">Funds from Family/Friends Abroad</label>
                        <input type="number" class="form-control" id="fundsFromFamilyFriendsAbroad" name="funds_from_family_friends_abroad" placeholder="Enter Funds from Family/Friends Abroad">
                    </div>


                    <div class="form-group">
                        <label for="assetsBoughtThisYear">Assets Bought This Year</label>
                        <input type="number" class="form-control" id="assetsBoughtThisYear" name="assets_bought_this_year" placeholder="Enter Assets Bought This Year">
                    </div>
                </div>


                <div class="col-md-6">

                    <div class="form-group">
                        <label for="assetsSoldThisYear">Assets Sold This Year</label>
                        <input type="number" class="form-control" id="assetsSoldThisYear" name="assets_sold_this_year" placeholder="Enter Assets Sold This Year">
                    </div>
                    <div class="form-group">
                        <label for="previousAssetsTotal">Previous Assets Total</label>
                        <input type="number" class="form-control" id="previousAssetsTotal" name="previous_assets_total" placeholder="Enter Previous Assets Total">
                    </div>
                    <div class="form-group">
                        <label for="totalAssets">Total Assets</label>
                        <input type="number" class="form-control" id="totalAssets" name="total_assets" placeholder="Enter Total Assets">
                    </div>
                    <div class="form-group">
                        <label for="assetsIncrease">Assets Increase</label>
                        <input type="number" class="form-control" id="assetsIncrease" name="assets_increase" placeholder="Enter Assets Increase">
                    </div>
                    <div class="form-group">
                        <label for="assetsDecrease">Assets Decrease</label>
                        <input type="number" class="form-control" id="assetsDecrease" name="assets_decrease" placeholder="Enter Assets Decrease">
                    </div>
                </div>
            </div>
        

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="cashAtHandNow">Cash at hand now if any</label>
                            <input type="number" class="form-control" id="cashAtHandNow" name="cash_at_hand_now" placeholder="Enter Cash at hand now">
                        </div>
                        <div class="form-group">
                            <label for="previousCashBalance">Previous Cash Balance if any</label>
                            <input type="number" class="form-control" id="previousCashBalance" name="previous_cash_balance" placeholder="Enter Previous Cash Balance">
                        </div>
                        <div class="form-group">
                            <label for="increaseInCash">Increase in Cash if any</label>
                            <input type="number" class="form-control" id="increaseInCash" name="increase_in_cash" placeholder="Enter Increase in Cash">
                        </div>
                        <div class="form-group">
                            <label for="decreaseInCash">Decrease in Cash if any</label>
                            <input type="number" class="form-control" id="decreaseInCash" name="decrease_in_cash" placeholder="Enter Decrease in Cash">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="bankAccountsBalanceNow">Bank Accounts Balance Now</label>
                            <input type="number" class="form-control" id="bankAccountsBalanceNow" name="bank_accounts_balance_now" placeholder="Enter Bank Accounts Balance Now">
                        </div>
                        <div class="form-group">
                            <label for="previousBankAccountsBalance">Previous Bank Accounts Balance</label>
                            <input type="number" class="form-control" id="previousBankAccountsBalance" name="previous_bank_accounts_balance" placeholder="Enter Previous Bank Accounts Balance">
                        </div>
                        <div class="form-group">
                            <label for="increaseInBalance">Increase in Balance</label>
                            <input type="number" class="form-control" id="increaseInBalance" name="increase_in_balance" placeholder="Enter Increase in Balance">
                        </div>
                        <div class="form-group">
                            <label for="decreaseInBalance">Decrease in Balance</label>
                            <input type="number" class="form-control" id="decreaseInBalance" name="decrease_in_balance" placeholder="Enter Decrease in Balance">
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



@endsection
