@extends('admin.layout')
@section('content')
    <div class="container-fluid">
        <div class="row bg-title">
            <div class="col-lg-3 col-md-4 col-sm-4 col-xs-12">
                <h4 class="page-title">Profile</h4> </div>
            <div class="col-lg-9 col-sm-8 col-md-8 col-xs-12"> <a href="{{url('admin/donneur')}}" class="btn btn-danger pull-right m-l-20 btn-rounded btn-outline hidden-xs hidden-sm waves-effect waves-light">Liste des employées</a>

            </div>
        </div>
        <div class="row">
            <div class="col-md-4 col-xs-12">
                <div class="white-box">
                    <div class="user-bg"> <img width="100%" alt="user" src="{{$emp->photo}}"> </div>
                    <div class="user-btm-box">
                        <!-- .row -->
                        <div class="row text-center m-t-10">
                            <div class="col-md-12 b-r"><strong>Nom</strong>
                                <p>{{$emp->full_name()}}</p>
                            </div>

                        </div>
                        <!-- /.row -->
                        <hr>
                        <!-- .row -->
                        <div class="row text-center m-t-10">
                            <div class="col-md-12"><strong>Email</strong>
                                <p>{{$emp->email}}</p>
                            </div>
                        </div>
                        <hr>
                        <div class="row text-center m-t-10">
                            <div class="col-md-12"><strong>Télephone</strong>
                                <p>{{$emp->tel}}</p>
                            </div>
                        </div>
                        <!-- /.row -->
                        <hr>
                    </div>
                </div>
            </div>
            <div class="col-md-8 col-xs-12">
                <div class="white-box">
                    <ul class="nav nav-tabs" role="tablist">
                        <li role="presentation" class="nav-item"><a href="#infoGenerale" class="nav-link active" aria-controls="infoGenerale" role="tab" data-toggle="tab" aria-expanded="true"><span class="visible-xs"><i class="ti-home"></i></span><span class="hidden-xs"> Modification Information.</span></a></li>
                        <li role="presentation" class="nav-item"><a href="#droitsCentres" class="nav-link" aria-controls="droitsCentres" role="tab" data-toggle="tab" aria-expanded="false"><span class="visible-xs"><i class="ti-user"></i></span> <span class="hidden-xs">Liste Rendez-vous</span></a></li>
                        <li role="presentation" class="nav-item"><a href="#droitsSpeciales" class="nav-link" aria-controls="droitsSpeciales" role="tab" data-toggle="tab" aria-expanded="false"><span class="visible-xs"><i class="ti-user"></i></span> <span class="hidden-xs">Liste des Dons</span></a></li>

                    </ul>
                    <!-- Tab panes -->
                    <div class="tab-content">
                        <div role="tabpanel" class="tab-pane fade in active show" id="infoGenerale" aria-expanded="true">
                            <form class="form-material form-horizontal" method="post" action="{{url('admin/donneur/'.$emp->id)}}" enctype='multipart/form-data'>
                                {{csrf_field()}}
                                {{ method_field('PATCH') }}
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group @if($errors->get('nom')) has-error @endif">
                                            <label class="col-md-12" for="example-text">{{ __('adm.last_name') }}</span>
                                            </label>
                                            <div class="col-md-12">
                                                <input type="text" id="nom" name="nom" value="{{old('nom',$emp->nom)}}" placeholder="{{ __('adm.last_name') }}"  class="form-control">
                                                @if ($errors->has('nom'))<div class="help-block with-errors"><ul class="list-unstyled"><li>{{ $errors->first('nom') }}</li></ul></div>@endif
                                            </div>

                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group @if($errors->get('prenom')) has-error @endif">
                                            <label class="col-md-12" for="example-text">{{ __('adm.first_name') }}</span>
                                            </label>
                                            <div class="col-md-12">
                                                <input type="text" id="prenom" name="prenom" value="{{old('prenom',$emp->prenom)}}" placeholder="{{ __('adm.first_name') }}" class="form-control">
                                                @if ($errors->has('prenom'))<div class="help-block with-errors"><ul class="list-unstyled"><li>{{ $errors->first('prenom') }}</li></ul></div>@endif

                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group @if($errors->get('bdate')) has-error @endif" >
                                            <label class="col-md-12" for="bdate">{{ __('adm.date_of_birth') }}</span>
                                            </label>
                                            <div class="col-md-12">
                                                <input type="text" id="bdate" name="bdate" value="{{old('bdate',\Carbon\Carbon::parse($emp->date_naissance)->format('d/m/Y'))}}" class="form-control mydatepicker" placeholder="{{ __('adm.date_placeholder') }}">
                                                @if ($errors->has('bdate'))<div class="help-block with-errors"><ul class="list-unstyled"><li>{{ $errors->first('bdate') }}</li></ul></div>@endif

                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="col-sm-12">{{ __('adm.gender') }}</label>
                                            <div class="col-sm-12">
                                                <select class="form-control select2 @if($errors->get('sexe')) has-error @endif" id="sexe" name="sexe">
                                                    <option value="M" @if (old('sexe',$emp->sexe) == "M") selected @endif>{{ __('adm.male') }}</option>
                                                    <option value="F" @if (old('sexe',$emp->sexe) == "F") selected @endif>{{ __('adm.female') }}</option>
                                                </select>
                                                @if ($errors->has('sexe'))<div class="help-block with-errors"><ul class="list-unstyled"><li>{{ $errors->first('sexe') }}</li></ul></div>@endif

                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group @if($errors->get('email')) has-error @endif">
                                            <label class="col-md-12" for="email">{{ __('adm.email') }}</span>
                                            </label>
                                            <div class="col-md-12">
                                                <input type="email" id="email" value="{{old('email',$emp->email)}}" name="email" class="form-control" placeholder="user@gmail.com">
                                                @if ($errors->has('email'))<div class="help-block with-errors"><ul class="list-unstyled"><li>{{ $errors->first('email') }}</li></ul></div>@endif
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group @if($errors->get('phone')) has-error @endif">
                                            <label class="col-md-12" for="phone">{{ __('adm.phone') }}</span>
                                            </label>
                                            <div class="col-md-12">
                                                <input type="text" id="phone" value="{{old('phone',$emp->tel)}}" name="phone" class="form-control" placeholder="06 XX XX XX XX" data-mask="09 99 99 99 99">
                                                @if ($errors->has('phone'))<div class="help-block with-errors"><ul class="list-unstyled"><li>{{ $errors->first('phone') }}</li></ul></div>@endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group @if($errors->get('ville')) has-error @endif">
                                            <label class="col-md-12" for="ville">Ville</span>
                                            </label>
                                            <div class="col-md-12">
                                                <select id="ville" name="ville" class="form-control select2">
                                                    @foreach($villes as $item)
                                                        @if (old('ville',$emp->donneur->ville_id) == $item->id)
                                                            <option value="{{$item->id}}" selected>{{$item->libelle}}</option>
                                                        @else
                                                            <option value="{{$item->id}}">{{$item->libelle}}</option>
                                                        @endif
                                                    @endforeach
                                                </select>
                                                @if ($errors->has('ville'))<div class="help-block with-errors"><ul class="list-unstyled"><li>{{ $errors->first('ville') }}</li></ul></div>@endif
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="col-sm-12">{{ __('adm.profile_image') }}</label>
                                            <div class="col-sm-12">
                                                <div class="fileinput fileinput-new input-group" data-provides="fileinput">
                                                    <div class="form-control" data-trigger="fileinput"> <i class="glyphicon glyphicon-file fileinput-exists"></i> <span class="fileinput-filename"></span></div> <span class="input-group-addon btn btn-default btn-file"> <span class="fileinput-new">{{ __('adm.select_file') }}</span> <span class="fileinput-exists">{{ __('adm.change') }}</span>
                                            <input type="file" id="image" name="image"> </span> <a href="#" class="input-group-addon btn btn-default fileinput-exists" data-dismiss="fileinput">{{ __('adm.remove') }}</a> </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="">
                                            <div class="form-group">
                                                <label class="col-sm-12">Groupe sanguin</label>
                                                <div class="col-sm-12">
                                                    <select class="form-control select2 @if($errors->get('groupe_sanguin')) has-error @endif" id="groupe_sanguin" name="groupe_sanguin">
                                                        <option value="">Veuillez faire un choix</option>
                                                        <option value="A+" @if (old('groupe_sanguin',$emp->donneur->groupe_sanguin) == "A+") selected @endif>A+</option>
                                                        <option value="A-" @if (old('groupe_sanguin',$emp->donneur->groupe_sanguin) == "A-") selected @endif>A-</option>
                                                        <option value="B+" @if (old('groupe_sanguin',$emp->donneur->groupe_sanguin) == "B+") selected @endif>B+</option>
                                                        <option value="B-" @if (old('groupe_sanguin',$emp->donneur->groupe_sanguin) == "B-") selected @endif>B-</option>
                                                        <option value="AB+" @if (old('groupe_sanguin',$emp->donneur->groupe_sanguin) == "AB+") selected @endif>AB+</option>
                                                        <option value="AB-" @if (old('groupe_sanguin',$emp->donneur->groupe_sanguin) == "AB-") selected @endif>AB-</option>
                                                        <option value="O+" @if (old('groupe_sanguin',$emp->donneur->groupe_sanguin) == "O+") selected @endif>O+</option>
                                                        <option value="O-" @if (old('groupe_sanguin',$emp->donneur->groupe_sanguin) == "O-") selected @endif>O-</option>
                                                    </select>
                                                    @if ($errors->has('groupe_sanguin'))<div class="help-block with-errors"><ul class="list-unstyled"><li>{{ $errors->first('groupe_sanguin') }}</li></ul></div>@endif

                                                </div>
                                            </div>
                                        </div></div>
                                    <div class="col-md-6">
                                        <button type="submit" class="btn btn-info waves-effect waves-light m-r-10">Submit</button>
                                        <button type="submit" class="btn btn-inverse waves-effect waves-light">Cancel</button>
                                    </div>
                                </div>

                            </form>
                            <div class="clearfix"></div>
                        </div>
                        <div role="tabpanel" class="tab-pane fade" id="droitsCentres" aria-expanded="false">

                            <div class="clearfix"></div>
                        </div>
                        <div role="tabpanel" class="tab-pane fade" id="droitsSpeciales" aria-expanded="false">

                            <div class="clearfix"></div>
                        </div>


                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection

@section('scripts')

@endsection
