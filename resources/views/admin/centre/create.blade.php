@extends('admin.layout')
@section('styles')
    <link rel="stylesheet" href="{{ asset('_admin/css/jquery-gmaps-latlon-picker.css')}}">
    <link type="text/css" rel="stylesheet" href="https://fonts.googleapis.com/css?family=Roboto:300,400,500">

@endsection
@section('content')
    <div class="container-fluid">
        <div class="row bg-title">
            <div class="col-lg-3 col-md-4 col-sm-4 col-xs-12">
                <h4 class="page-title">Ajouter centre</h4> </div>
            <div class="col-lg-9 col-sm-8 col-md-8 col-xs-12"> <a href="{{url('admin\centre')}}" class="btn btn-danger pull-right m-l-20 btn-rounded btn-outline hidden-xs hidden-sm waves-effect waves-light">Liste des centres</a>

            </div>
            <!-- /.col-lg-12 -->
        </div>
        <div class="row">
            <div class="col-sm-12">
                <div class="white-box">
                    <h3 class="box-title">Informations</h3>
                    <form class="form-material form-horizontal" action="{{ url('admin/centre') }}" method="post" enctype="multipart/form-data" >
                        {{ csrf_field() }}

                        <div class="form-group @if($errors->get('libelle')) has-error @endif">
                            <label class="col-md-12"  for="libelle">Nom</span>
                            </label>
                            <div class="col-md-12">
                                <input type="text" id="libelle" name="libelle" value= "{{old('libelle')}}" class="form-control">
                                @if ($errors->has('libelle'))<div class="help-block with-errors"><ul class="list-unstyled"><li>{{ $errors->first('libelle') }}</li></ul></div>@endif

                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-sm-12">Image</label>
                            <div class="col-sm-12">
                                <div class="fileinput fileinput-new input-group" data-provides="fileinput">
                                    <div class="form-control" data-trigger="fileinput"> <i class="glyphicon glyphicon-file fileinput-exists"></i> <span class="fileinput-filename"></span></div> <span class="input-group-addon btn btn-default btn-file"> <span class="fileinput-new">{{ __('adm.select_file') }}</span> <span class="fileinput-exists">{{ __('adm.change') }}</span>
                                            <input type="file" name="image"> </span> <a href="#" class="input-group-addon btn btn-default fileinput-exists" data-dismiss="fileinput">{{ __('adm.remove') }}</a> </div>
                            </div>
                        </div>
                        <div class="form-group @if($errors->get('ville')) has-error @endif">
                            <label class="col-sm-12">Ville</label>
                            <div class="col-sm-12">
                                <select class="form-control select2" id="ville" name="ville">
                                    <option value="" >Sélectionnez une ville</option>
                                    @foreach($villes as $item)
                                        @if (old('ville') == $item->id)
                                            <option value="{{$item->id}}" selected>{{$item->libelle}}</option>
                                        @else
                                            <option value="{{$item->id}}">{{$item->libelle}}</option>
                                        @endif
                                    @endforeach
                                </select>
                                @if ($errors->has('ville'))<div class="help-block with-errors"><ul class="list-unstyled"><li>{{ $errors->first('ville') }}</li></ul></div>@endif

                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-md-12" @if($errors->get('adresse')) has-error @endif for="adresse">Adresse</span>
                            </label>
                            <div class="col-md-12">
                                <textarea type="text" id="adresse" rows="3" name="adresse" value= "{{old('adresse')}}" class="form-control"></textarea>
                                @if ($errors->has('adresse'))<div class="help-block with-errors"><ul class="list-unstyled"><li>{{ $errors->first('adresse') }}</li></ul></div>@endif

                            </div>
                        </div>
                        <div class="form-group @if($errors->get('location')) has-error @endif">
                            <label class="col-md-12" for="location" >Localisation
                            </label>
                            <div class="col-md-12">
                                <fieldset class="gllpLatlonPicker">
                                    <div class="row">
                                        <div class="col-md-9">
                                            <input type="text" name="location" value= "{{old('location')}}" placeholder="Entrer une localisation" class="gllpSearchField form-control">
                                        </div>
                                        <div class="col-md-3">
                                            <input type="button" class="gllpSearchButton btn btn-default" value="Montrer sur la carte">
                                        </div>
                                    </div>
                                    <br/><br/>
                                    <div class="gllpMap gmaps">Google Maps</div>
                                    <input type="hidden" name="lat" class="gllpLatitude" value="{{old('lat',31.791702)}}"/>
                                    <input type="hidden" name="long" class="gllpLongitude" value="{{old('long',-7.092620000000011)}}" />
                                    <input type="hidden" name="zoom" class="gllpZoom" value="{{old('zoom',5)}}"/>
                                </fieldset>
                                @if ($errors->has('location'))<div class="help-block with-errors"><ul class="list-unstyled"><li>{{ $errors->first('location') }}</li></ul></div>@endif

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
    <script src="http://maps.googleapis.com/maps/api/js?key={{env('GOOGLE_MAPS_API', '')}}&language=fr&region=MA&libraries=places"></script>

    <script src="{{ asset('_admin/js/jquery-gmaps-latlon-picker.js')}}"></script>

    <script type="text/javascript">
        $(document).ready(function() {
            $('.gllpSearchField').keydown(function(event){
                if(event.keyCode == 13) {
                    event.preventDefault();
                    $('.gllpSearchButton').click();
                    return false;
                }
            });

            $('#ville').on('change',function () {
                $ville = $("#ville option:selected").text();

                //if ($('.gllpSearchField').val()==''){
                    $('.gllpSearchField').val($ville);
                    $('.gllpSearchButton').click();
                //}
            });
        });
    </script>

    <script>
        var options = {
            //types: ['(cities)'],
            componentRestrictions: {country: "ma"}
        };
        var autocomplete = new google.maps.places.Autocomplete($(".gllpSearchField")[0], options);

        google.maps.event.addListener(autocomplete, 'place_changed', function() {
            var place = autocomplete.getPlace();
            //console.log(place.address_components);
            $('.gllpSearchButton').click();
        });
    </script>

@endsection