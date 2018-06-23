@extends('admin.layout')
@section('styles')
    <link rel="stylesheet" href="{{ asset('_admin/css/jquery-gmaps-latlon-picker.css')}}">
    <link type="text/css" rel="stylesheet" href="https://fonts.googleapis.com/css?family=Roboto:300,400,500">

@endsection
@section('content')
    <div class="container-fluid">
        <div class="row bg-title">
            <div class="col-lg-3 col-md-4 col-sm-4 col-xs-12">
                <h4 class="page-title">Ajouter caravane</h4> </div>
            <div class="col-lg-9 col-sm-8 col-md-8 col-xs-12"> <a href="{{url('admin\caravane')}}" class="btn btn-danger pull-right m-l-20 btn-rounded btn-outline hidden-xs hidden-sm waves-effect waves-light">Liste des caravanes</a>

            </div>
            <!-- /.col-lg-12 -->
        </div>
        <div class="row">
            <div class="col-sm-12">
                <div class="white-box">
                    <h3 class="box-title">Informations</h3>
                    <form class="form-material form-horizontal" action="{{ url('admin/caravane') }}" method="post">
                        {{ csrf_field() }}
                        <div class="form-group @if($errors->get('libelle')) has-error @endif ">
                            <label class="col-md-12" for="libelle">Nom</span>
                            </label>
                            <div class="col-md-12">
                                <input type="text" id="libelle" name="libelle" value= "{{old('libelle')}}" class="form-control">
                                @if ($errors->has('libelle'))<div class="help-block with-errors"><ul class="list-unstyled"><li>{{ $errors->first('libelle') }}</li></ul></div>@endif

                            </div>
                        </div>
                        <div class="form-group  @if($errors->get('description')) has-error @endif ">
                            <label class="col-md-12" for="description">Description</span>
                            </label>
                            <div class="col-md-12">
                                <textarea id="description" rows="4" name="description" class="form-control">{{old('description')}}</textarea>
                                @if ($errors->has('description'))<div class="help-block with-errors"><ul class="list-unstyled"><li>{{ $errors->first('description') }}</li></ul></div>@endif

                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-md-12"  for="slogan">Slogan</span>
                            </label>
                            <div class="col-md-12">
                                <input type="text" id="slogan" name="slogan" value= "{{old('slogan')}}" class="form-control">
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-md-12"  for="objectif">Objectif</span>
                            </label>
                            <div class="col-md-12">
                                <input type="text" id="objectif" name="objectif" value= "{{old('objectif')}}" class="form-control">
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-md-12"  for="objectif">Durée</span>
                            </label>
                            <div class="col-md-12">
                                <input type="text" id="duree" name="duree" value= "{{old('duree')}}" class="form-control">
                            </div>
                        </div>
                        <button type="submit" class="btn btn-info waves-effect waves-light m-r-10">Submit</button>
                        <button type="submit" class="btn btn-inverse waves-effect waves-light">Cancel</button>
                    </form>
                </div>
            </div>
        </div>

    </div>

@endsection

@section('scripts')


@endsection