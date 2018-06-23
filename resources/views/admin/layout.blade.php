<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="">
    <meta name="author" content="">
    <link rel="icon" type="image/png" sizes="16x16" href="../plugins/images/favicon.png">
    
    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Don Sang') }}</title>

    <!-- Bootstrap Core CSS -->
    <link href="{{ asset('_admin/bootstrap/dist/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('plugins/bower_components/bootstrap-extension/css/bootstrap-extension.css') }}" rel="stylesheet">
    <link href="{{ asset('plugins/bower_components/bootstrap-switch/bootstrap-switch.min.css') }}" rel="stylesheet">

    <!-- Menu CSS -->
    <link href="{{ asset('/plugins/bower_components/sidebar-nav/dist/sidebar-nav.min.css') }}" rel="stylesheet">
    <!-- morris CSS -->
    <link href="{{ asset('/plugins/bower_components/morrisjs/morris.css') }}" rel="stylesheet">
    <!-- animation CSS -->
    <link href="{{ asset('_admin/css/animate.css') }}" rel="stylesheet">
    <!-- Custom Select -->
    <link href="{{ asset('plugins/bower_components/custom-select/custom-select.css')}}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('plugins/bower_components/bootstrap-select/bootstrap-select.min.css')}}" rel="stylesheet" />

    <!-- Bootstrap Date Picker -->
    <link href="{{ asset('/plugins/bower_components/bootstrap-datepicker/bootstrap-datepicker.min.css')}}" rel="stylesheet" type="text/css" />

    <!-- Clock Picker -->
    <link href="{{ asset('/plugins/bower_components/clockpicker/dist/jquery-clockpicker.min.css')}}" rel="stylesheet" type="text/css" />

    <!-- Custom CSS -->
    <link href="{{ asset('_admin/css/style.css') }}" rel="stylesheet">
    <!-- color CSS -->
    <link href="{{ asset('_admin/css/colors/megna.css') }}" id="theme" rel="stylesheet">
    <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 9]>
    <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
    <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>

    <![endif]-->
    @yield('styles')
</head>

<body>
    <!-- Preloader -->
    <div class="preloader">
        <div class="cssload-speeding-wheel"></div>
    </div>
    <div id="wrapper">
        <!-- Navigation -->
        <nav class="navbar navbar-default navbar-static-top m-b-0">
            <div class="navbar-header"> <a class="navbar-toggle hidden-sm hidden-md hidden-lg " href="javascript:void(0)" data-toggle="collapse" data-target=".navbar-collapse"><i class="ti-menu"></i></a>
                <div class="top-left-part"><a class="logo" href="index.html"><b><img src="{{ asset('/plugins/images/eliteadmin-logo.png')}}" alt="home" /></b><span class="hidden-xs"><strong>Don</strong>Sang</span></a></div>
                <ul class="nav navbar-top-links navbar-left hidden-xs">
                    <li><a href="javascript:void(0)" class="open-close hidden-xs waves-effect waves-light"><i class="icon-arrow-left-circle ti-menu"></i></a></li>
                    <li>
                        <form role="search" class="app-search hidden-xs">
                            <input type="text" placeholder="Search..." class="form-control"> <a href=""><i class="fa fa-search"></i></a> </form>
                    </li>
                </ul>
            </div>
            <!-- /.navbar-header -->
            <!-- /.navbar-top-links -->
            <!-- /.navbar-static-side -->
        </nav>
        <!-- Left navbar-header -->
        <div class="navbar-default sidebar" role="navigation">
            <div class="sidebar-nav navbar-collapse slimscrollsidebar">
                <ul class="nav" id="side-menu">
                    <li class="sidebar-search hidden-sm hidden-md hidden-lg">
                        <!-- input-group -->
                        <div class="input-group custom-search-form">
                            <input type="text" class="form-control" placeholder="Search..."> <span class="input-group-btn">
            <button class="btn btn-default" type="button"> <i class="fa fa-search"></i> </button>
            </span> </div>
                        <!-- /input-group -->
                    </li>
                    <li class="user-pro">
                        <a href="#" class="waves-effect"><img src="{{\Illuminate\Support\Facades\Auth::user()->photo}}" alt="user-img" class="img-circle"> <span class="hide-menu">{{\Illuminate\Support\Facades\Auth::user()->full_name()}}<span class="fa arrow"></span></span>
                        </a>
                        <ul class="nav nav-second-level">
                            <li><a href="javascript:void(0)"><i class="ti-user"></i> {{ __('adm.my_profile') }}</a></li>
                            <li><a href="javascript:void(0)"><i class="ti-email"></i> {{ __('adm.inbox') }}</a></li>
                            <li><a href="javascript:void(0)"><i class="ti-settings"></i> {{ __('adm.account_settings') }}</a></li>
                            <li><a href="{{ route('logout') }}"  onclick="event.preventDefault(); document.getElementById('logout-form').submit();"><i class="fa fa-power-off"></i> {{ __('adm.logout') }}</a></li>
                        </ul>
                    </li>
                    <li class="nav-small-cap m-t-10">--- {{ __('adm.main_menu') }}</li>
                    <li> <a href="{{url('admin/')}}" class="waves-effect"><i class="ti-dashboard p-r-10"></i> <span class="hide-menu">{{ __('adm.dashboard') }}</span></a> </li>

                    <li class="nav-small-cap m-t-10">--- {{ __('adm.blood_donation') }}</li>
                    <li> <a href="javascript:void(0);" class="waves-effect"><i class="ti-calendar p-r-10"></i> <span class="hide-menu"> {{ __('adm.appointment') }} <span class="fa arrow"></span></span></a>
                        <ul class="nav nav-second-level">
                            <li> <a href="{{url('admin/rdv/create')}}">Nouveau Rendez-vous</a> </li>
                            <li> <a href="{{url('admin/rdv')}}">Liste des rendez-vous</a> </li>
                        </ul>
                    </li>
                    <li> <a href="javascript:void(0);" class="waves-effect"><i class="fa fa-user-md p-r-10"></i> <span class="hide-menu"> {{ __('adm.employe') }} <span class="fa arrow"></span></span></a>
                        <ul class="nav nav-second-level">
                            <li> <a href="{{url('admin/employee')}}">{{ __('adm.all_employe') }}</a> </li>
                            <li> <a href="{{url('admin/employee/create')}}">{{ __('adm.add_employe') }}</a> </li>
                        </ul>
                    </li>
                    <li> <a href="javascript:void(0);" class="waves-effect"><i class="icon-people p-r-10"></i> <span class="hide-menu"> {{ __('adm.donneurs') }} <span class="fa arrow"></span></span></a>
                        <ul class="nav nav-second-level">
                            <li> <a href="{{url('admin/donneur')}}">{{ __('adm.all_donneur') }}</a> </li>
                            <li> <a href="{{url('admin/donneur/create')}}">{{ __('adm.add_donneur') }}</a> </li>
                        </ul>
                    </li>
                    <li> <a href="javascript:void(0);" class="waves-effect"><i class="icon-location-pin p-r-10"></i> <span class="hide-menu"> {{ __('adm.centers') }} <span class="fa arrow"></span></span></a>
                        <ul class="nav nav-second-level">
                            <li> <a href="{{url('admin/centre')}}">{{ __('adm.fix_center') }}</a> </li>
                            <li> <a href="{{url('admin/caravane')}}">{{ __('adm.caravan') }}</a> </li>
                        </ul>
                    </li>
                    <li> <a href="javascript:void(0);" class="waves-effect"><i class="icon-chart p-r-10"></i> <span class="hide-menu"> {{ __('adm.reports') }} <span class="fa arrow"></span></span></a>
                        <ul class="nav nav-second-level">
                            <li> <a href="payment-report.html">Payment Report</a></li>
                            <li> <a href="income-report.html">Income Report</a></li>
                            <li> <a href="sales-report.html">Sales Report</a></li>
                        </ul>
                    </li>
                    <li> <a href="widgets.html" class="waves-effect"><i data-icon="P" class="linea-icon linea-basic fa-fw"></i> <span class="hide-menu">{{ __('adm.setting') }}</span></a> </li>                 
                    <li><a href="{{ route('logout') }}"  onclick="event.preventDefault(); document.getElementById('logout-form').submit();" class="waves-effect"><i class="icon-logout fa-fw"></i> <span class="hide-menu">{{ __('adm.logout') }}</span></a></li>

                </ul>
            </div>
        </div>
        <!-- Left navbar-header end -->
        <!-- Page Content -->
        <div id="page-wrapper">
            @yield('content')
            <!-- /.container-fluid -->
            <footer class="footer text-center"> 2018 &copy; DonSang. I</footer>
        </div>
        <!-- /#page-wrapper -->
    </div>
    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
        @csrf
    </form>
    <!-- /#wrapper -->
    <!-- jQuery -->
    <script src="{{ asset('/plugins/bower_components/jquery/dist/jquery.min.js') }}"></script>
    <!-- Bootstrap Core JavaScript -->
    <script src="{{ asset('_admin/bootstrap/dist/js/tether.min.js') }}"></script>
    <script src="{{ asset('_admin/bootstrap/dist/js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('/plugins/bower_components/bootstrap-extension/js/bootstrap-extension.min.js') }}"></script>
    <script src="{{ asset('/plugins/bower_components/bootstrap-switch/bootstrap-switch.min.js') }}"></script>

    <!-- Menu Plugin JavaScript -->
    <script src="{{ asset('/plugins/bower_components/sidebar-nav/dist/sidebar-nav.min.js') }}"></script>
    <!--slimscroll JavaScript -->
    <script src="{{ asset('_admin/js/jquery.slimscroll.js') }}"></script>
    <!--Wave Effects -->
    <script src="{{ asset('_admin/js/waves.js') }}"></script>

    <!-- Sparkline chart JavaScript -->
    <script src="{{ asset('/plugins/bower_components/jquery-sparkline/jquery.sparkline.min.js') }}"></script>
    <!-- jQuery peity -->
    <script src="{{ asset('/plugins/bower_components/peity/jquery.peity.min.js') }}"></script>
    <script src="{{ asset('/plugins/bower_components/peity/jquery.peity.init.js') }}"></script>
    <!-- Custom Select  -->
    <script src="{{ asset('/plugins/bower_components/custom-select/custom-select.min.js')}}" type="text/javascript"></script>
    <script src="{{ asset('/plugins/bower_components/bootstrap-select/bootstrap-select.min.js')}}" type="text/javascript"></script>

    <!-- Date Picker Plugin JavaScript -->
    <script src="{{ asset('/plugins/bower_components/bootstrap-datepicker/bootstrap-datepicker.min.js')}}"></script>
    <script src="{{ asset('/plugins/bower_components/bootstrap-datepicker/bootstrap-datepicker.fr.min.js')}}"></script>

    <!-- Clock Picker JavaScript -->
    <script src="{{ asset('/plugins/bower_components/clockpicker/dist/jquery-clockpicker.min.js')}}"></script>

    <!-- Bootstrap Notify plugin -->
    <script src="{{ asset('/js/bootstrap-notify.min.js')}}"></script>


    <script src="{{ asset('/plugins/bower_components/styleswitcher/jQuery.style.switcher.js')}}"></script>

    <!-- Custom JS -->
    <script src="{{ asset('/js/custom.js')}}"></script>

    <script type="text/javascript">
    // Date Picker
    jQuery('.mydatepicker').datepicker({
        format: 'dd/mm/yyyy',
        language: 'fr',
        autoclose:true,
    });
    jQuery('.clockpicker').clockpicker({
        donetext: 'Terminé',
        autoclose: true,
    }).find('input').change(function() {
        console.log(this.value);
    });

    jQuery(document).ready(function() {
        $(".select2").select2();
        $('.selectpicker').selectpicker();
    });

    jQuery(".bt-switch input[type='checkbox'], .bt-switch input[type='radio']").bootstrapSwitch();
    var radioswitch = function() {
        var bt = function() {
            jQuery(".radio-switch").on("switch-change", function() {
                jQuery(".radio-switch").bootstrapSwitch("toggleRadioState")
            }),
                jQuery(".radio-switch").on("switch-change", function() {
                    jQuery(".radio-switch").bootstrapSwitch("toggleRadioStateAllowUncheck")
                }),
                jQuery(".radio-switch").on("switch-change", function() {
                    jQuery(".radio-switch").bootstrapSwitch("toggleRadioStateAllowUncheck", !1)
                })
        };
        return {
            init: function() {
                bt()
            }
        }
    }();
    jQuery(document).ready(function() {
        radioswitch.init()
    });


    </script>
    @if(session()->has('message'))
        <script>
            window.onload = function() {
                helper.showNotification('top','right', '{{ session()->get('type') }}', '{{ session()->get('message') }}');
            }
        </script>
    @endif
    <!-- Custom Theme JavaScript -->
    <script src="{{ asset('_admin/js/custom.min.js') }}"></script>
    <script src="{{ asset('_admin/js/jasny-bootstrap.js')}}"></script>
    <script src="{{ asset('_admin/js/mask.js')}}"></script>
<script>
    
</script>
    <!-- Scripts -->
    @yield("scripts")
</body>

</html>
