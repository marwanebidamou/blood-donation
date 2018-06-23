@extends('admin.layout')
@section('content')
    <div class="container-fluid">
        <div class="row bg-title">
            <div class="col-lg-3 col-md-4 col-sm-4 col-xs-12">
                <h4 class="page-title">{{ __('adm.add_donneur') }}</h4> </div>
            <div class="col-lg-9 col-sm-8 col-md-8 col-xs-12"> <a href="{{url('admin/donneur')}}"  class="btn btn-danger pull-right m-l-20 btn-rounded btn-outline hidden-xs hidden-sm waves-effect waves-light">Liste des donneurs</a>

            </div>
            <!-- /.col-lg-12 -->
        </div>
        <form  action="{{ url('admin/donneur') }}" method="post" enctype='multipart/form-data'>
            {{ csrf_field() }}
            <div class="row row-eq-height">
                <div class="col-sm-6">
                    <div class="white-box">
                        <h3 class="box-title">{{ __('adm.basic_information') }}</h3>
                        <div class="form-material form-horizontal">
                            <div class="form-group @if($errors->get('nom')) has-error @endif">
                                <label class="col-md-12" for="example-text">{{ __('adm.last_name') }}</span>
                                </label>
                                <div class="col-md-12">
                                    <input type="text" id="nom" name="nom" value="{{old('nom')}}" placeholder="{{ __('adm.last_name') }}"  class="form-control">
                                    @if ($errors->has('nom'))<div class="help-block with-errors"><ul class="list-unstyled"><li>{{ $errors->first('nom') }}</li></ul></div>@endif
                                </div>
                            </div>
                            <div class="form-group @if($errors->get('prenom')) has-error @endif">
                                <label class="col-md-12" for="example-text">{{ __('adm.first_name') }}</span>
                                </label>
                                <div class="col-md-12">
                                    <input type="text" id="prenom" name="prenom" value="{{old('prenom')}}" placeholder="{{ __('adm.first_name') }}" class="form-control">
                                    @if ($errors->has('prenom'))<div class="help-block with-errors"><ul class="list-unstyled"><li>{{ $errors->first('prenom') }}</li></ul></div>@endif

                                </div>
                            </div>
                            <div class="form-group @if($errors->get('bdate')) has-error @endif" >
                                <label class="col-md-12" for="bdate">{{ __('adm.date_of_birth') }}</span>
                                </label>
                                <div class="col-md-12">
                                    <input type="text" id="bdate" name="bdate" value="{{old('bdate')}}" class="form-control mydatepicker" placeholder="{{ __('adm.date_placeholder') }}">
                                    @if ($errors->has('bdate'))<div class="help-block with-errors"><ul class="list-unstyled"><li>{{ $errors->first('bdate') }}</li></ul></div>@endif

                                </div>
                            </div>
                            <div class="form-group">
                                <label class="col-sm-12">{{ __('adm.gender') }}</label>
                                <div class="col-sm-12">
                                    <select class="form-control select2 @if($errors->get('sexe')) has-error @endif" id="sexe" name="sexe">
                                    <!--<option>{{ __('adm.select_gender') }}</option>-->
                                        <option value="M">{{ __('adm.male') }}</option>
                                        <option value="F">{{ __('adm.female') }}</option>
                                    </select>
                                    @if ($errors->has('sexe'))<div class="help-block with-errors"><ul class="list-unstyled"><li>{{ $errors->first('sexe') }}</li></ul></div>@endif

                                </div>
                            </div>
                            <div class="form-group @if($errors->get('groupe_sanguin')) has-error @endif">
                                <label class="col-md-12" for="ville">Groupe sanguin</span>
                                </label>
                                <div class="col-md-12">
                                    <select id="groupe_sanguin" name="groupe_sanguin" class="form-control select2">
                                        <option value="">Veuillez faire un choix</option>
                                        <option value="A+">A+</option>
                                        <option value="A-">A-</option>
                                        <option value="B+">B+</option>
                                        <option value="B-">B-</option>
                                        <option value="AB+">AB+</option>
                                        <option value="AB-">AB-</option>
                                        <option value="O+">O+</option>
                                        <option value="O-">O-</option>
                                    </select>
                                    @if ($errors->has('groupe_sanguin'))<div class="help-block with-errors"><ul class="list-unstyled"><li>{{ $errors->first('groupe_sanguin') }}</li></ul></div>@endif

                                </div>
                            </div>
                            <div class="form-group">
                                <label class="col-sm-12">{{ __('adm.profile_image') }}</label>
                                <div class="col-sm-12">
                                    <div class="fileinput fileinput-new input-group" data-provides="fileinput">
                                        <div class="form-control" data-trigger="fileinput"> <i class="glyphicon glyphicon-file fileinput-exists"></i> <span class="fileinput-filename"></span></div> <span class="input-group-addon btn btn-default btn-file"> <span class="fileinput-new">{{ __('adm.select_file') }}</span> <span class="fileinput-exists">{{ __('adm.change') }}</span>
                                            <input type="file" name="image"> </span> <a href="#" class="input-group-addon btn btn-default fileinput-exists" data-dismiss="fileinput">{{ __('adm.remove') }}</a> </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6">
                    <div class="white-box">
                        <h3 class="box-title">{{ __('adm.account_information') }}</h3>
                        <div class="form-material form-horizontal">

                            <div class="form-group @if($errors->get('email')) has-error @endif">
                                <label class="col-md-12" for="email">{{ __('adm.email') }}</span>
                                </label>
                                <div class="col-md-12">
                                    <input type="email" id="email" value="{{old('email')}}" name="email" class="form-control" placeholder="user@gmail.com">
                                    @if ($errors->has('email'))<div class="help-block with-errors"><ul class="list-unstyled"><li>{{ $errors->first('email') }}</li></ul></div>@endif
                                </div>
                            </div>
                            <div class="form-group @if($errors->get('phone')) has-error @endif">
                                <label class="col-md-12" for="phone">{{ __('adm.phone') }}</span>
                                </label>
                                <div class="col-md-12">
                                    <input type="text" id="phone" value="{{old('phone')}}" name="phone" class="form-control" placeholder="06 XX XX XX XX" data-mask="09 99 99 99 99">
                                    @if ($errors->has('phone'))<div class="help-block with-errors"><ul class="list-unstyled"><li>{{ $errors->first('phone') }}</li></ul></div>@endif

                                </div>
                            </div>
                            <div class="form-group @if($errors->get('ville')) has-error @endif">
                                <label class="col-md-12" for="ville">Ville</span>
                                </label>
                                <div class="col-md-12">
                                    <select id="ville" name="ville" class="form-control select2">
                                        <option value="">Veuillez faire un choix</option>
                                        @foreach($villes as $item)
                                            <option value="{{$item->id}}">{{$item->libelle}}</option>
                                        @endforeach
                                    </select>
                                    @if ($errors->has('ville'))<div class="help-block with-errors"><ul class="list-unstyled"><li>{{ $errors->first('ville') }}</li></ul></div>@endif

                                </div>
                            </div>

                            <div class="form-group @if($errors->get('pwd')) has-error @endif">
                                <label class="col-md-12" for="pwd">{{ __('adm.password') }}</span>
                                </label>
                                <div class="col-md-12">
                                    <input type="password" id="pwd" name="pwd" class="form-control" placeholder="enter your password">
                                    @if ($errors->has('pwd'))<div class="help-block with-errors"><ul class="list-unstyled"><li>{{ $errors->first('pwd') }}</li></ul></div>@endif

                                </div>
                            </div>
                            <div class="form-group @if($errors->get('cpwd')) has-error @endif">
                                <label class="col-md-12" for="cpwd">{{ __('adm.confirm_password') }}</span>
                                </label>
                                <div class="col-md-12">
                                    <input type="password" id="cpwd" name="cpwd" class="form-control" placeholder="confirm your password">
                                    @if ($errors->has('cpwd'))<div class="help-block with-errors"><ul class="list-unstyled"><li>{{ $errors->first('cpwd') }}</li></ul></div>@endif

                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>


            <button type="submit" class="btn btn-success waves-effect waves-light m-r-10">Submit</button>
            <button type="submit" class="btn btn-inverse waves-effect waves-light">Cancel</button>
        </form>

        <!-- /.right-sidebar -->
    </div>
@endsection

@section('scripts')

    <!-- Date Picker Plugin JavaScript -->
    <script type="text/javascript">
        // Date Picker
    </script>
@endsection