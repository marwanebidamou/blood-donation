@extends('layouts.Master')
@section('styles')

@endsection
@section('content')
    <div class="container">

        <div class="row" style="margin-top: 60px">

            <div class="col-md-8 col-xs-12">
                <form class="form-material form-horizontal" method="post" action="{{url('profile')}}" enctype='multipart/form-data'>
                    {{csrf_field()}}
                    {{ method_field('POST') }}
                    <h3>Profile</h3>
                    <hr>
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
                                    <select class="form-control @if($errors->get('sexe')) has-error @endif" id="sexe" name="sexe">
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
                                    <select id="ville" name="ville" class="form-control ">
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
                                        <select class="form-control @if($errors->get('groupe_sanguin')) has-error @endif" id="groupe_sanguin" name="groupe_sanguin">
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
                            <button type="submit" class="btn btn-info btn-lg">Modifier Information</button>
                        </div>
                    </div>

                </form>
            </div>
            <div class="col-md-4 col-xs-12">
                <div class="white-box" style="width: 100%">
                    <div class="user-bg"> <img width="100%" alt="user"  style="border-radius: 50%;box-shadow: 5px 4px 5px 4px grey;" src="{{$emp->photo}}"> </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        $( document ).ready(function() {
            $('nav li.active').removeClass('active');
            $('#nvProfile').addClass('active');
        });
    </script>
@endsection