<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\WealthStatement;

use App\Models\FbrTax;
use App\Models\Asset;
use App\Models\FbrBank;
use App\Models\FbrLoan;
use App\Models\FbrExpense;
use App\Models\CashFbr;



class WealthController extends Controller
{
    public function index()
    {
        // Retrieve all wealth statements
        $wealthStatements = WealthStatement::all();
    
        // Pass the data to the view
        return view('wealth.index', compact('wealthStatements'));
    }
    

    public function create()
    {
        return view('wealth.create');
    }

    public function showWealth($id){
        // $taxForm = FbrTax::findOrFail($id);
        $taxForm = FbrTax::with('fbrBank', 'assets', 'fbrLoans','cash')->findOrFail($id);

           $totalExpense = FbrExpense::where('fbr_tax_id', $id)
            // ->where('expenseFor', 'Business Expense')
            ->sum('expense');

        // bank sums
        $startingBalanceSum = $taxForm->fbrBank->sum('starting_balance');
        $endingBalanceSum = $taxForm->fbrBank->sum('ending_balance');
        $decreaseSum = $taxForm->fbrBank->sum('decrease');
        $increaseSum = $taxForm->fbrBank->sum('increase');

        // cash sum
        $cashAtHandNowSum = $taxForm->cash->sum('cash_hand_now');
        $previousCashBalanceSum = $taxForm->cash->sum('previous_cash_balance');
        $increaseInCashSum = $taxForm->cash->sum('increase_in_cash');
        $decreaseInCashSum = $taxForm->cash->sum('decrease_in_cash');

        // Calculate the sums of the specific columns
        $sumStarting = $taxForm->assets->sum('starting');
        $sumEnding = $taxForm->assets->sum('ending');
        $sumIncrease = $taxForm->assets->sum('increase');
        $sumDecrease = $taxForm->assets->sum('decrease');
        $sumBought = $taxForm->assets->sum('bought');
        $sumSold = $taxForm->assets->sum('sold');

        return view('wealth.statement',compact('taxForm','totalExpense',
        'startingBalanceSum','endingBalanceSum','decreaseSum','increaseSum',
        'cashAtHandNowSum','previousCashBalanceSum','increaseInCashSum','decreaseInCashSum',
        'sumStarting','sumEnding','sumIncrease','sumDecrease','sumBought','sumSold'));
    }



    public function store(Request $request)
    {
        // Manually map the request data to the appropriate fields
        $data = [
            'property_type' => $request->input('propertyType'),
            'agricultural_number' => $request->input('agriculturalNumber'),
            'agricultural_address' => $request->input('agriculturalAddress'),
            'agricultural_area' => $request->input('agriculturalArea'),
            'commercial_number' => $request->input('commercialNumber'),
            'commercial_address' => $request->input('commercialAddress'),
            'commercial_area' => $request->input('commercialArea'),
            'business_number' => $request->input('businessNumber'),
            'business_name' => $request->input('businessName'),
            'equipment_number' => $request->input('equipmentNumber'),
            'animal_number' => $request->input('animalNumber'),
            'investment_number' => $request->input('investmentNumber'),
            'investment_iban' => $request->input('investmentIBAN'),
            'investment_details' => $request->input('investmentDetails'),
            'debt_number' => $request->input('debtNumber'),
            'debt_cnic' => $request->input('debtCnic'),
            'debt_details' => $request->input('debtDetails'),
            'motor_vehicles_number' => $request->input('motorVehiclesNumber'),
            'motor_vehicles_registration' => $request->input('motorVehiclesRegistration'),
            'motor_vehicles_details' => $request->input('motorVehiclesDetails'),
            'precious_possessions_number' => $request->input('preciousPossessionsNumber'),
            'household_effect_number' => $request->input('householdEffectNumber'),
            'personal_items_number' => $request->input('personalItemsNumber'),
            'cash_non_business_number' => $request->input('cashNonBusinessNumber'),
            'any_other_assets_number' => $request->input('anyOtherAssetsNumber'),
            'any_other_assets_details' => $request->input('anyOtherAssetsDetails'),
            'assets_in_others_name_number' => $request->input('assetsInOthersNameNumber'),
            'assets_in_others_name_details' => $request->input('assetsInOthersNameDetails'),
            'assets_outside_pakistan_number' => $request->input('assetsOutsidePakistanNumber'),
            'assets_outside_pakistan_details' => $request->input('assetsOutsidePakistanDetails'),
            'foreign_company_capital_number' => $request->input('foreignCompanyCapitalNumber'),
            'foreign_company_name' => $request->input('foreignCompanyName'),
            'foreign_company_country' => $request->input('foreignCompanyCountry'),
            'foreign_company_reg_number' => $request->input('foreignCompanyRegNumber'),
            'foreign_company_incorporation_date' => $request->input('foreignCompanyIncorporationDate'),
            'foreign_company_share_percentage' => $request->input('foreignCompanySharePercentage'),
            'foreign_company_income_declared' => $request->input('foreignCompanyIncomeDeclared'),
            'foreign_company_tax_year' => $request->input('foreignCompanyTaxYear'),
            'credit_non_business_number' => $request->input('creditNonBusinessNumber'),
            'credit_non_business_cnic' => $request->input('creditNonBusinessCNIC'),
            'credit_non_business_details' => $request->input('creditNonBusinessDetails')
        ];
    
        // Create a new WealthStatement record
        $wealthStatement = WealthStatement::create($data);
    
        // Redirect or return response
        return redirect()->route('wealth.create')->with('message', 'Wealth statement created successfully.');
    }
    
    
}
