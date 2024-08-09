<!DOCTYPE html>
<html lang="en">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Insurance Management System</title>
     <!-- boot css -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-rbsA2VBKQhggwzxH7pPCaAqO46MgnOM80zW1RWuH61DGLwZJEdK2Kadq2F9CUG65" crossorigin="anonymous">
    <!-- plugins:css -->
    <link rel="stylesheet" href="{{asset('assets/vendors/mdi/css/materialdesignicons.min.css')}}">
    <link rel="stylesheet" href="{{asset('assets/vendors/css/vendor.bundle.base.css')}}">
    <!-- endinject -->
    <!-- Plugin css for this page -->
    <link rel="stylesheet" href="{{asset('assets/vendors/jvectormap/jquery-jvectormap.css')}}">
    <link rel="stylesheet" href="{{asset('assets/vendors/flag-icon-css/css/flag-icon.min.css')}}">
    <link rel="stylesheet" href="{{asset('assets/vendors/owl-carousel-2/owl.carousel.min.css')}}">
    <link rel="stylesheet" href="{{asset('assets/vendors/owl-carousel-2/owl.theme.default.min.css')}}">
    <!-- End plugin css for this page -->
    <!-- inject:css -->
    <!-- endinject -->
    <!-- Layout styles -->
    <link rel="stylesheet" href="{{asset('assets/css/style.css')}}">
    <link rel="stylesheet" href="{{asset('assets/css/mystyle.css')}}">
    <!-- End layout styles -->
    <link rel="shortcut icon" href="{{asset('assets/images/ins_logo.jpg')}}" />
    {{-- jquery  --}}
    <!-- Add this before your </head> tag -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>




  </head>
  <body>
    <div class="container-scroller">
      <!-- partial:partials/_sidebar.html -->
      <nav style="display:block" class="sidebar sidebar-offcanvas" id="sidebar">
        <div class="sidebar-brand-wrapper d-none d-lg-flex align-items-center justify-content-center fixed-top">
          <a class="sidebar-brand brand-logo" href="{{url('dashboard')}}"><img src="{{asset('assets/images/ins_logo.jpg')}}" alt="logo" /></a>
          <a class="sidebar-brand brand-logo-mini" href="{{url('dashboard')}}"><img src="{{asset('assets/images/ins_logo.jpg')}}" alt="logo" /></a>
        </div>
                @php
                $isAuth = auth()->check() && in_array(auth()->user()->type, ['Admin', 'Employee', 'Customer']);
            @endphp

@if($isAuth)

        <ul style="display:block" id="navlist" class="nav">
          <li class="nav-item profile">
            <div class="profile-desc">
              <div class="profile-pic">
                <div class="count-indicator">
                  <img class="img-xs rounded-circle " src="{{ asset('assets/images/faces/face15.jpg') }}" alt="">
                  
                  <span class="count bg-success"></span>
                </div>

                  
                <div class="profile-name">
                  @if(auth()->check())
                <h5 class="mb-0 font-weight-normal">{{ auth()->user()->name }}</h5>
                <span>{{ auth()->user()->type }}</span>
            @else
                <!-- Handle the case where the user is not authenticated -->
                <p>Guest</p>
           
                 
                </div>
                @endif

              </div>
              <a href="#" id="profile-dropdown" data-toggle="dropdown"><i class="mdi mdi-dots-vertical"></i></a>
              <div class="dropdown-menu dropdown-menu-right sidebar-dropdown preview-list" aria-labelledby="profile-dropdown">
                <div class="dropdown-divider"></div>
                <div class="dropdown-divider"></div>
                <a href="{{url('record/todo')}}" class="dropdown-item preview-item">
                  <div class="preview-thumbnail">
                    <div class="preview-icon bg-dark rounded-circle">
                      <i class="mdi mdi-calendar-today text-success"></i>
                    </div>
                  </div>
                  <div class="preview-item-content">
                    <p class="preview-subject ellipsis mb-1 text-small">To-do list</p>
                  </div>
                </a>
              </div>
            </div>
          </li>
          <li class="nav-item nav-category">
            <!-- <span class="nav-link">Navigation</span> -->
          </li>
          
          @endif
         
          @php
          $isAuth = auth()->check() && in_array(auth()->user()->type, ['Admin', 'Employee', 'Customer']);
      @endphp
      
      @if ($isAuth)
          <li class="nav-item menu-items">
              <a class="nav-link" href="{{ url('dashboard') }}">
                  <span class="menu-icon">
                      <i class="mdi mdi-speedometer"></i>
                  </span>
                  <span class="menu-title">Dashboard</span>
              </a>
          </li>
      @endif
      
          


          <!-- check for admin -->

          @if(Auth::check()) <!-- Check if a user is logged in -->
            @if(Auth::user()->type == 'Admin')
                <!-- User is an admin, hide the div -->
               <!-- user management start -->
          <li class="nav-item menu-items">

            <a class="nav-link" data-toggle="collapse" href="#ui-basic" aria-expanded="false" aria-controls="ui-basic">
              <span class="menu-icon">
                
              
              <i class="mdi mdi-laptop"></i>
              </span>
              <span class="menu-title">Users Management</span>
              
              <i class="menu-arrow"></i>
            </a>
            <div class="collapse" id="ui-basic">
              <ul class="nav flex-column sub-menu">
                <li class="nav-item"> <a class="nav-link" href="{{ route('permissions.create') }}">Add Module</a></li>
                <li class="nav-item"> <a class="nav-link" href="{{ route('permissions.index') }}">Module List</a></li>
                <li class="nav-item"> <a class="nav-link" href="{{ route('roles.create') }}">Add Roles</a></li>
                <li class="nav-item"> <a class="nav-link" href="{{ route('roles.index') }}">Roles List</a></li>
                <li class="nav-item"> <a class="nav-link" href="{{ route('users.create') }}">Add Users</a></li>
                <li class="nav-item"> <a class="nav-link" href="{{ route('users.index') }}">Users List</a></li>
              </ul>
            </div>
            </li>
            <!-- user management end -->
            @else
            <div id="new_div1" style="display: none;">
                    not admin
                </div>
            @endif
        @endif

      

    
          


        @can('tax form')
        <li class="nav-item menu-items">
          <a class="nav-link" data-toggle="collapse" href="#auth3266" aria-expanded="false" aria-controls="auth3266">
            <span class="menu-icon">
              <i class="mdi mdi-book"></i>
            </span>
            <span class="menu-title">Tax Forms</span>
            <i class="menu-arrow"></i>
          </a>
          <div class="collapse" id="auth3266">
            <ul class="nav flex-column sub-menu">
              
              {{-- <li class="nav-item"> <a class="nav-link" href="{{ URL::TO('Wealth/Statement') }}"> Wealth Statement </a></li>
              <li class="nav-item"> <a class="nav-link" href="{{ URL::TO('Wealth/Index') }}"> Wealth Statement List </a></li> --}}
              {{-- <li class="nav-item"> <a class="nav-link" href="{{ URL::TO('Wealth/Statement') }}"> Wealth Statement </a></li>  --}}
              

              <li class="nav-item"> <a class="nav-link" href="{{ URL::TO('Tax/Form') }}"> Tax Form </a></li>
              <li class="nav-item"> <a class="nav-link" href="{{ URL::TO('Tax/Form/lists') }}"> Tax Form List </a></li>
              
              <li class="nav-item"> <a class="nav-link" href="{{ URL::TO('inflow/form') }}"> Asset Means </a></li>


              <li class="nav-item"> <a class="nav-link" href="{{ URL::TO('Employee/Benefits') }}"> Employee Benefits  </a></li>
              <li class="nav-item"> <a class="nav-link" href="{{ URL::TO('Employee/Benefits/list') }}"> Employee Benefits List  </a></li>

              
              <li class="nav-item"> <a class="nav-link" href="{{ URL::TO('Accounting/Form') }}"> Accounting Form  </a></li>
              <li class="nav-item"> <a class="nav-link" href="{{ URL::TO('Accounting/list') }}"> Accounting Form List  </a></li>
              
              <li class="nav-item"> <a class="nav-link" href="{{ URL::TO('Website/Form') }}"> Website Form  </a></li>
              <li class="nav-item"> <a class="nav-link" href="{{ URL::TO('Website/Form/List') }}"> Website Form List </a></li>
              
              <li class="nav-item"> <a class="nav-link" href="{{ URL::TO('Seo/Website') }}"> Web SEO </a></li>
              <li class="nav-item"> <a class="nav-link" href="{{ URL::TO('Seo/list') }}"> Web SEO List </a></li>

              <li class="nav-item"> <a class="nav-link" href="{{ URL::TO('Quote/IndividualTaxForm/FBRTaxFilerInformation') }}"> Individual Tax Form </a></li>
              <li class="nav-item"> <a class="nav-link" href="{{ URL::TO('Quote/BusinessRegistrationforms/SoleProprietor') }}"> Sole Proprietor </a></li>
              <li class="nav-item"> <a class="nav-link" href="{{ URL::TO('SoleProprietor/list') }}"> Sole Proprietor List </a></li>
              
              <li class="nav-item"> <a class="nav-link" href="{{ URL::TO('Business/Form') }}"> Business Registration </a></li>
              <li class="nav-item"> <a class="nav-link" href="{{ URL::TO('Business/list') }}"> Business Registration List </a></li>
              

              
              <li class="nav-item"> <a class="nav-link" href="{{ URL::TO('Quote/BusinessRegistrationforms/Partnership') }}"> Partnership </a></li>
              <li class="nav-item"> <a class="nav-link" href="{{ URL::TO('Quote/BusinessRegistrationforms/AOP') }}"> AOP </a></li>
              <li class="nav-item"> <a class="nav-link" href="{{ URL::TO('Quote/BusinessRegistrationforms/SECP') }}"> SECP </a></li>
              <li class="nav-item"> <a class="nav-link" href="{{ URL::TO('Quote/BioDataProposalform/BioData') }}"> Bio Data Proposal </a></li>
              <li class="nav-item"> <a class="nav-link" href="{{ URL::TO('Group-Health-Insurance') }}"> Group Health Insurance </a></li>
              <li class="nav-item"> <a class="nav-link" href="{{ URL::TO('NonMedicalProposal/NonMedical') }}"> Non Medical </a></li>
      
              <li class="nav-item"><a class="nav-link" href="{{ URL::to('Chamber/Federal') }}">Federal</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ URL::to('Chamber/Karachi') }}">Karachi</a></li>
                  <li class="nav-item">
                    <a class="nav-link" href="{{ URL::to('Chamber/Lahore') }}">Lahore</a>
                </li>
                <li class="nav-item">
                  <a class="nav-link" href="{{ URL::to('Chamber/Pishawar') }}">Pishawar</a>
              </li>
              <li class="nav-item">
                <a class="nav-link" href="{{ URL::to('Chamber/Quetta') }}">Quetta</a>
            </li>

            <li class="nav-item"> <a class="nav-link" href="{{ URL::TO('Freelancer/Registration') }}"> Freelancer </a></li>
            <li class="nav-item"> <a class="nav-link" href="{{ URL::TO('PSEB') }}"> Call Centre </a></li>
            <li class="nav-item"> <a class="nav-link" href="{{ URL::TO('PSEB/Company') }}"> Company </a></li>
              
            </ul>
          </div>
        </li>
        @endcan

        @can('tax')
        <li class="nav-item menu-items">
          <a class="nav-link" data-toggle="collapse" href="#auth1234" aria-expanded="false" aria-controls="auth1234">
            <span class="menu-icon">
              <i class="mdi mdi-security"></i>
            </span>
            <span class="menu-title">Tax</span>
            <i class="menu-arrow"></i>
          </a>
          <div class="collapse" id="auth1234">
            <ul class="nav flex-column sub-menu">

              <li class="nav-item"> <a class="nav-link" href="{{ URL::TO('Income/Tax/Calculator') }}"> Salary Tax Calculator </a></li>
              <li class="nav-item"> <a class="nav-link" href="{{ URL::TO('Income/Tax/Calculator/withholding') }}">  Payroll Withholding Calculator </a></li>
              <li class="nav-item"> <a class="nav-link" href="{{ URL::TO('Income/Tax/Calculator/AOP-non') }}">  Business Person Tax Calculator </a></li>
              <li class="nav-item"> <a class="nav-link" href="{{ URL::TO('Income/Tax/Calculator/Commission') }}"> Commission Withholding  Calculator </a></li>
              <li class="nav-item"> <a class="nav-link" href="{{ URL::TO('Income/Tax/Calculator/Freelancers') }}"> Freelancers Calculator </a></li>
              <li class="nav-item"> <a class="nav-link" href="{{ URL::TO('Sales/Tax/Calculator/Provincial') }}"> Provincial Sales Tax Calculator </a></li>
              <li class="nav-item"> <a class="nav-link" href="{{ URL::TO('Sales/Tax/Calculator/Immovable') }}"> WHT Sale/Purchase of Immovable Property Calculator  </a></li>
              <li class="nav-item"> <a class="nav-link" href="{{ URL::TO('Sales/Tax/Calculator/Luxury') }}"> Luxury Good Sales Tax Calculator  </a></li>
              <li class="nav-item"> <a class="nav-link" href="{{ URL::TO('Sales/Tax/Calculator/Super') }}"> Super Tax Calculator  </a></li>
              <li class="nav-item"> <a class="nav-link" href="{{ URL::TO('Sales/Tax/Calculator/Sukuk') }}"> Sukuk WTH Calculator  </a></li>
              <li class="nav-item"> <a class="nav-link" href="{{ URL::TO('Tax/Calculator/Profit') }}"> Profit on Debt Calculator  </a></li>
              <li class="nav-item"> <a class="nav-link" href="{{ URL::TO('Tax/Calculator/Royalties') }}"> Royalties WTH Calculator   </a></li>
              <li class="nav-item"> <a class="nav-link" href="{{ URL::TO('Tax/Calculator/Capital') }}"> Capital Gains WHT Calculators   </a></li>
              <li class="nav-item"> <a class="nav-link" href="{{ URL::TO('Tax/Calculator/GST') }}"> GST Calculator  </a></li>
              <li class="nav-item"> <a class="nav-link" href="{{ URL::TO('Tax/Calculator/Prize') }}"> Prize bonds, lottery tickets WHT Calculator </a></li>
              <li class="nav-item"> <a class="nav-link" href="{{ URL::TO('Tax/Calculator/Dividend') }}"> Dividend WHT calculator </a></li>
              <li class="nav-item"> <a class="nav-link" href="{{ URL::TO('Tax/Calculator/Services') }}"> Services Tax calculator </a></li>
              <li class="nav-item"> <a class="nav-link" href="{{ URL::TO('Tax/Calculator/Combine') }}"> Combine Tax calculator </a></li>
              <li class="nav-item"> <a class="nav-link" href="{{ URL::TO('Tax/FBR') }}"> FBR Tax Form </a></li>


              
              

              




            </ul>
          </div>
        </li>
        @endcan




          {{-- taxes --}}
          @can('taxes')
          <li class="nav-item menu-items">
            <a class="nav-link" data-toggle="collapse" href="#ui-basic-99" aria-expanded="false" aria-controls="ui-basic-99">
              <span class="menu-icon">
                <i class="mdi mdi-laptop"></i>
              </span>
              <span class="menu-title">Taxes</span>
              <i class="menu-arrow"></i>
            </a>
            <div class="collapse" id="ui-basic-99">
              <ul class="nav flex-column sub-menu">
                <li class="nav-item"> <a class="nav-link" href="{{ URL::TO('taxes/create') }}">Add Taxes</a></li>
                <li class="nav-item"> <a class="nav-link" href="{{ URL::TO('taxes') }}">Taxes List</a></li>
                <li class="nav-item"> <a class="nav-link" href="{{ URL::TO('taxes') }}">Franchise Tax</a></li>
                <li class="nav-item"> <a class="nav-link" href="{{ URL::TO('taxes') }}">Sales Tax</a></li>
                <li class="nav-item"> <a class="nav-link" href="{{ URL::TO('taxes') }}">Payroll Tax </a></li>
                <li class="nav-item"> <a class="nav-link" href="{{ URL::TO('individual') }}">Individual Income Tax</a></li>
                <li class="nav-item"> <a class="nav-link" href="{{ URL::TO('Self-Employment') }}">Self-employment/ Freelancer Income Tax</a></li>
                <li class="nav-item"> <a class="nav-link" href="{{ URL::TO('taxes') }}">Partnership Income Tax</a></li>
                <li class="nav-item"> <a class="nav-link" href="{{ URL::TO('taxes') }}">LLC Income Tax</a></li>
                <li class="nav-item"> <a class="nav-link" href="{{ URL::TO('taxes') }}">S Corp Income Tax</a></li>
                <li class="nav-item"> <a class="nav-link" href="{{ URL::TO('taxes') }}">C Corp Income tax</a></li>
                
                <li class="nav-item"> <a class="nav-link" href="{{ URL::TO('income-Adjustments') }}">SCHEDULE 1</a></li>
                <li class="nav-item"> <a class="nav-link" href="{{ URL::TO('Individual-return') }}">Individual-return </a></li>


              </ul>
            </div>
          </li>
          @endcan
      
  
          



          {{-- new Reminder --}}
          @if ($isAuth)
          <li class="nav-item menu-items">
            <a class="nav-link" data-toggle="collapse" href="#ui-basic_reminder" aria-expanded="false" aria-controls="ui-basic_x">
              <span class="menu-icon">
                <i class="mdi mdi-laptop"></i>
              </span>
              <span class="menu-title">Reminder</span>
              <i class="menu-arrow"></i>
            </a>
            <div class="collapse" id="ui-basic_reminder">
              <ul class="nav flex-column sub-menu">
                <li class="nav-item"> <a class="nav-link" href="{{ URL::TO('reminder/create') }}">Add Reminder</a></li>
                <li class="nav-item"> <a class="nav-link" href="{{url('record/remainder')}}">Reminder List</a></li>
              </ul>
            </div>
          </li>

            {{-- new task --}}
            <li class="nav-item menu-items">
              <a class="nav-link" data-toggle="collapse" href="#ui-basic_task" aria-expanded="false" aria-controls="ui-basic_x">
                <span class="menu-icon">
                  <i class="mdi mdi-calendar-today"></i>
                </span>
                <span class="menu-title">Task Todo</span>
                <i class="menu-arrow"></i>
              </a>
              <div class="collapse" id="ui-basic_task">
                <ul class="nav flex-column sub-menu">
                  <li class="nav-item"> <a class="nav-link" href="{{ URL::TO('todo/create') }}">Add Task</a></li>
                  <li class="nav-item"> <a class="nav-link" href="{{url('record/todo')}}">Task List</a></li>
                </ul>
              </div>
            </li> 
          @endif
          
     
          
          
        </ul>
      </nav>
      <!-- partial -->