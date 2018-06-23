@extends('admin.layout')
@section('content')
<div class="container-fluid">
    <div class="row bg-title">
        <div class="col-lg-3 col-md-4 col-sm-4 col-xs-12">
            <h4 class="page-title">{{ __('adm.dashboard') }}</h4>
        </div>
        <div class="col-lg-9 col-sm-8 col-md-8 col-xs-12"> <a href="#" class="btn btn-danger pull-right m-l-20 btn-rounded btn-outline hidden-xs hidden-sm waves-effect waves-light">Extras</a>
            <ol class="breadcrumb">
                <li><a href="index.html">{{ __('adm.center') }}</a></li>
                <li class="active">{{ __('adm.dashboard') }}</li>
            </ol>
        </div>
        <!-- /.col-lg-12 -->
    </div>
    <!--row -->
    <div class="row">
        <div class="col-md-3 col-sm-6">
            <div class="white-box">
                <div class="r-icon-stats">
                    <i class="ti-user bg-megna"></i>
                    <div class="bodystate">
                        <h4>{{$countDonneur}}</h4>
                        <span class="text-muted">Σ donneurs</span>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="white-box">
                <div class="r-icon-stats">
                    <i class="ti-calendar bg-info"></i>
                    <div class="bodystate">
                        <h4>{{$countRdv}}</h4>
                        <span class="text-muted">Σ Rendez-vous</span>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="white-box">
                <div class="r-icon-stats">
                    <i class="ti-heart bg-success"></i>
                    <div class="bodystate">
                        <h4>{{$countDon}}</h4>
                        <span class="text-muted">Σ Dons</span>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="white-box">
                <div class="r-icon-stats">
                    <i class="ti-wallet bg-inverse"></i>
                    <div class="bodystate">
                        <h4>{{$countCentres}}</h4>
                        <span class="text-muted">Σ Centres</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!--/row -->
    <!-- .row -->
    <div class="row">
        <div class="col-md-4 col-sm-12 col-xs-12">
            <div class="white-box">
                <h3 class="box-title"><small class="pull-right m-t-10 text-success"><i class="fa fa-sort-asc"></i> 18% Plus haut que le mois dernier</small> Nouveau Donneurs</h3>
                <div class="stats-row">
                    <div class="stat-item">
                        <h6>Total</h6>
                        <b>80.40%</b></div>
                    <div class="stat-item">
                        <h6>Mensuel</h6>
                        <b>15.40%</b></div>
                    <div class="stat-item">
                        <h6>Jour</h6>
                        <b>5.50%</b></div>
                </div>
                <div id="sparkline8" class="minus-mar"></div>
            </div>
        </div>
        <div class="col-md-4 col-sm-12 col-xs-12">
            <div class="white-box">
                <h3 class="box-title"><small class="pull-right m-t-10 text-danger"><i class="fa fa-sort-desc"></i> 18% moins que le mois dernier</small>Ancien Donneurs</h3>
                <div class="stats-row">
                    <div class="stat-item">
                        <h6>Total</h6>
                        <b>80.40%</b></div>
                    <div class="stat-item">
                        <h6>Mensuel</h6>
                        <b>15.40%</b></div>
                    <div class="stat-item">
                        <h6>Jour</h6>
                        <b>5.50%</b></div>
                </div>
                <div id="sparkline9" class="minus-mar"></div>
            </div>
        </div>
        <div class="col-md-4 col-sm-12 col-xs-12">
            <div class="white-box">
                <h3 class="box-title"><small class="pull-right m-t-10 text-success"><i class="fa fa-sort-asc"></i> 18% Plus haut que le mois dernier</small>Rendez-vous</h3>
                <div class="stats-row">
                    <div class="stat-item">
                        <h6>Croissance globale</h6>
                        <b>80.40%</b></div>
                    <div class="stat-item">
                        <h6>Mensuel</h6>
                        <b>15.40%</b></div>
                    <div class="stat-item">
                        <h6>Jour</h6>
                        <b>5.50%</b></div>
                </div>
                <div id="sparkline10" class="minus-mar"></div>
            </div>
        </div>
    </div>
    <!-- /.row -->
    <!--row -->
    <div class="row">
        <div class="col-md-6 col-lg-6 col-sm-12 col-xs-12">
            <div class="white-box">
                <h3 class="box-title">Donneurs en</h3>
                <ul class="list-inline text-center">
                    <li>
                        <h5><i class="fa fa-circle m-r-5" style="color: #00bfc7;"></i>Centre</h5>
                    </li>
                    <li>
                        <h5><i class="fa fa-circle m-r-5" style="color: #b4becb;"></i>Caravane</h5>
                    </li>
                </ul>
                <div id="morris-area-chart1" style="height: 370px;"></div>
            </div>
        </div>
        <div class="col-md-6 col-lg-6 col-sm-12 col-xs-12">
            <div class="white-box">
                <h3 class="box-title">Donneurs en</h3>
                <ul class="list-inline text-center">
                    <li>
                        <h5><i class="fa fa-circle m-r-5" style="color: #00bfc7;"></i>Sang</h5>
                    </li>
                    <li>
                        <h5><i class="fa fa-circle m-r-5" style="color: #b4becb;"></i>Plasma</h5>
                    </li>
                </ul>
                <div id="morris-area-chart2" style="height: 370px;"></div>
            </div>
        </div>
    </div>
    <!-- row -->
    <!-- /row -->
    <div class="row">
        <div class="col-sm-6">
            <div class="white-box">
                <h3 class="box-title m-b-0">NOUVELLE LISTE DES DONNEURS </h3>
                <p class="text-muted">this is the sample data here for crm</p>
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Nom</th>
                                <th>Prénom</th>
                                <th>Tel</th>
                                <th>Groupe Sanguin</th>
                            </tr>
                        </thead>
                        <tbody>
                        @foreach ($users as $key=>$user)
                            <tr>
                                <td>{{++$key}}</td>
                                <td>{{$user->nom}}</td>
                                <td>{{$user->prenom}}</td>
                                <td>{{$user->tel}}</td>
                                <td>{{$user->donneur->groupe_sanguin}}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <div class="col-sm-6">
            <div class="white-box">
                <h3 class="box-title m-b-0">TOP 5 Centres</h3>
                <p class="text-muted">this is the sample data here for crm</p>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Centre</th>
                                <th>Rendez-vous</th>
                                <th>Dons</th>
                            </tr>
                        </thead>
                        <tbody>
                        @foreach ($centres as $key=>$centre)
                            <tr>
                                <td>{{++$key}}</td>
                                <td>{{$centre->libelle}}</td>
                                <td><span class="peity-line" data-width="120" data-peity='{ "fill": ["#01c0c8"], "stroke":["#01c0c8"]}' data-height="40">0,-3,-2,-4,-5,-4,-3,-2,-5,-1</span> </td>
                                <td><span class="text-danger text-semibold"><i class="fa fa-level-down" aria-hidden="true"></i> 28.76%</span> </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <!-- /.row -->
    <!-- .right-sidebar -->
    <div class="right-sidebar">
        <div class="slimscrollright">
            <div class="rpanel-title"> Service Panel <span><i class="ti-close right-side-toggle"></i></span> </div>
            <div class="r-panel-body">
                <ul>
                    <li><b>Layout Options</b></li>
                    <li>
                        <div class="checkbox checkbox-info">
                            <input id="checkbox1" type="checkbox" class="fxhdr">
                            <label for="checkbox1"> Fix Header </label>
                        </div>
                    </li>
                    <li>
                        <div class="checkbox checkbox-warning">
                            <input id="checkbox2" type="checkbox" class="fxsdr">
                            <label for="checkbox2"> Fix Sidebar </label>
                        </div>
                    </li>
                    <li>
                        <div class="checkbox checkbox-success">
                            <input id="checkbox4" type="checkbox" class="open-close">
                            <label for="checkbox4"> Toggle Sidebar </label>
                        </div>
                    </li>
                </ul>
                <ul id="themecolors" class="m-t-20">
                    <li><b>With Light sidebar</b></li>
                    <li><a href="javascript:void(0)" theme="default" class="default-theme">1</a></li>
                    <li><a href="javascript:void(0)" theme="green" class="green-theme">2</a></li>
                    <li><a href="javascript:void(0)" theme="gray" class="yellow-theme">3</a></li>
                    <li><a href="javascript:void(0)" theme="blue" class="blue-theme">4</a></li>
                    <li><a href="javascript:void(0)" theme="purple" class="purple-theme">5</a></li>
                    <li><a href="javascript:void(0)" theme="megna" class="megna-theme working">6</a></li>
                    <li><b>With Dark sidebar</b></li>
                    <br/>
                    <li><a href="javascript:void(0)" theme="default-dark" class="default-dark-theme">7</a></li>
                    <li><a href="javascript:void(0)" theme="green-dark" class="green-dark-theme">8</a></li>
                    <li><a href="javascript:void(0)" theme="gray-dark" class="yellow-dark-theme">9</a></li>
                    <li><a href="javascript:void(0)" theme="blue-dark" class="blue-dark-theme">10</a></li>
                    <li><a href="javascript:void(0)" theme="purple-dark" class="purple-dark-theme">11</a></li>
                    <li><a href="javascript:void(0)" theme="megna-dark" class="megna-dark-theme">12</a></li>
                </ul>
                <ul class="m-t-20 chatonline">
                    <li><b>Chat option</b></li>
                    <li>
                        <a href="javascript:void(0)"><img src="../plugins/images/users/varun.jpg" alt="user-img" class="img-circle"> <span>Varun Dhavan <small class="text-success">online</small></span></a>
                    </li>
                    <li>
                        <a href="javascript:void(0)"><img src="../plugins/images/users/genu.jpg" alt="user-img" class="img-circle"> <span>Genelia Deshmukh <small class="text-warning">Away</small></span></a>
                    </li>
                    <li>
                        <a href="javascript:void(0)"><img src="../plugins/images/users/ritesh.jpg" alt="user-img" class="img-circle"> <span>Ritesh Deshmukh <small class="text-danger">Busy</small></span></a>
                    </li>
                    <li>
                        <a href="javascript:void(0)"><img src="../plugins/images/users/arijit.jpg" alt="user-img" class="img-circle"> <span>Arijit Sinh <small class="text-muted">Offline</small></span></a>
                    </li>
                    <li>
                        <a href="javascript:void(0)"><img src="../plugins/images/users/govinda.jpg" alt="user-img" class="img-circle"> <span>Govinda Star <small class="text-success">online</small></span></a>
                    </li>
                    <li>
                        <a href="javascript:void(0)"><img src="../plugins/images/users/hritik.jpg" alt="user-img" class="img-circle"> <span>John Abraham<small class="text-success">online</small></span></a>
                    </li>
                    <li>
                        <a href="javascript:void(0)"><img src="../plugins/images/users/john.jpg" alt="user-img" class="img-circle"> <span>Hritik Roshan<small class="text-success">online</small></span></a>
                    </li>
                    <li>
                        <a href="javascript:void(0)"><img src="../plugins/images/users/pawandeep.jpg" alt="user-img" class="img-circle"> <span>Pwandeep rajan <small class="text-success">online</small></span></a>
                    </li>
                </ul>
            </div>
        </div>
    </div>
    <!-- /.right-sidebar -->
</div>
@endsection

@section('scripts')
<!--Morris JavaScript -->
<script src="{{ asset('/plugins/bower_components/raphael/raphael-min.js') }}"></script>
<script src="{{ asset('/plugins/bower_components/morrisjs/morris.js') }}"></script>
<script src="{{ asset('_admin/js/dashboard1.js') }}"></script>
@endsection