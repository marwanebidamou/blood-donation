@extends('admin.layout')
@section('styles')
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <style>
        .popover{z-index:1151 !important;}

        .pac-container {
            background-color: #FFF;
            z-index: 1151;
            position: fixed;
            display: inline-block;
            float: left;
        }


    </style>
    <link rel="stylesheet" href="{{ asset('_admin/css/jquery-gmaps-latlon-picker.css')}}">
    <link type="text/css" rel="stylesheet" href="https://fonts.googleapis.com/css?family=Roboto:300,400,500">
@endsection
@section('content')
    <div class="container-fluid">
        <div class="row bg-title">
            <div class="col-lg-9 col-md-8 col-sm-8 col-xs-12">
                <h4 class="page-title">Itineraires Caravane {{$centre->libelle}}</h4> </div>
            <div class="col-lg-3 col-sm-4 col-md-4 col-xs-12"> <a href="{{url('admin\caravane')}}" class="btn btn-danger pull-right m-l-20 btn-rounded btn-outline hidden-xs hidden-sm waves-effect waves-light">Liste des caravanes</a>

            </div>
        </div>
        <div class="row">

            <div class="col-sm-12">
                <div class="white-box">
                    <div class="row">
                        <div class="col-9">
                            <h3 class="box-title">Informations</h3>
                        </div>
                        <div class="col pull-right">
                            <button class="btn btn-block btn-success" onclick="nouveau();">Nouveau Itineraires</button>
                            <button data-toggle="modal" id="btnShowModal" data-target=".bs-example-modal-lg" style="display: none"></button>
                        </div>
                    </div>


                    <div class="table-responsive">
                        <table class="table table-bordered" id="list">
                            <thead>
                            <tr>
                                <th>Date Début</th>
                                <th>Date Fin</th>
                                <th>Horaire</th>
                                <th>Lieu</th>
                                <th>Ville</th>
                                <th>Date Création</th>
                                <th class="text-nowrap">Action</th>
                            </tr>
                            </thead>
                            <tbody>
                            @if (count($itineraires)==0)
                                <td class="text-center" colspan="7">Aucune donnée trouvée</td>
                            @else
                                @foreach($itineraires as $item)
                                    <tr>
                                        <td>{{\Carbon\Carbon::parse($item->date_debut)->format('d/m/Y')}}</td>
                                        <td>{{\Carbon\Carbon::parse($item->date_fin)->format('d/m/Y')}}</td>
                                        <td> de {{\Carbon\Carbon::parse($item->heure_debut)->format('H:i')}} à {{\Carbon\Carbon::parse($item->heure_fin)->format('H:i')}}</td>
                                        <td>{{$item->location->libelle}}</td>
                                        <td>{{$item->ville->libelle}}</td>
                                        <td>{{$item->created_at->diffForHumans()}}</td>
                                        <td class="text-nowrap">
                                            <a href="#" onclick="editer({{$item->toJson()}})" data-toggle="tooltip" data-original-title="Modifier"> <i class="fa fa-pencil text-inverse m-r-10"></i> </a>
                                            <a href="#" data-toggle="tooltip" data-original-title="Supprimer"> <i class="fa fa-close text-danger m-r-10"></i> </a>
                                            <span data-toggle="tooltip" data-original-title="Montrer sur la carte" >
                                            <a href="#" data-toggle="modal" data-target="#myModal"
                                               data-lat="{{$item->location->lat}}" data-lng="{{$item->location->long}}"
                                               data-libelle="{{$centre->libelle}}" data-location="{{$item->location->libelle}}"
                                               data-zoom="{{$item->location->zoom}}"> <i class="fa fa-map-marker text-inverse "></i> </a>
                                            </span>
                                        </td>
                                    </tr>
                                @endforeach
                            @endif
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade bs-example-modal-lg" tabindex="-1"  role="dialog" aria-labelledby="myLargeModalLabel" style="display: none;" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                    <h4 class="modal-title" id="myLargeModalLabel">Nouveau Itineraires</h4>
                </div>
                <div class="modal-body">
                    <div class="row row-eq-height">
                        <div class="col-sm-12">
                            <form  class="form" id="frmItineraire">
                                <div class="form-material form-horizontal">
                                    <div class=" row">
                                        <div class="col-md-6">
                                            <div class="form-group @if($errors->get('dateDebut') || $errors->get('dateFin') ) has-error @endif">
                                                <label class="col-md-12" for="dateDebut">Période</label>
                                                <div class="input-daterange input-group" id="date-range">
                                                    <span class="input-group-addon bg-info b-0 text-white">De</span>
                                                    <input type="text" id="dateDebut" name="dateDebut" value="{{old('dateDebut')}}" placeholder="jj/mm/aaaa"  class="form-control mydatepicker">
                                                    <span class="input-group-addon bg-info b-0 text-white">à</span>
                                                    <input type="text" id="dateFin" name="dateFin" value="{{old('dateFin')}}" placeholder="jj/mm/aaaa"  class="form-control mydatepicker">
                                                    @if ($errors->has('dateDebut'))<div class="help-block with-errors"><ul class="list-unstyled"><li>{{ $errors->first('dateDebut') }}</li></ul></div>@endif
                                                    @if ($errors->has('dateFin'))<div class="help-block with-errors"><ul class="list-unstyled"><li>{{ $errors->first('dateFin') }}</li></ul></div>@endif
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group @if($errors->get('heureDebut') || $errors->get('heureFin') ) has-error @endif">
                                                <label class="col-md-12" for="heureDebut">Horaire</label>
                                                <div class="input-daterange input-group" id="date-range">
                                                    <span class="input-group-addon bg-info b-0 text-white">De</span>
                                                    <input type="text" id="heureDebut" name="heureDebut" value="{{old('heureDebut')}}" placeholder="hh:mm"  class="form-control clockpicker">
                                                    <span class="input-group-addon bg-info b-0 text-white">à</span>
                                                    <input type="text" id="heureFin" name="heureFin" value="{{old('heureFin')}}" placeholder="hh:mm"  class="form-control clockpicker">
                                                    @if ($errors->has('heureDebut'))<div class="help-block with-errors"><ul class="list-unstyled"><li>{{ $errors->first('heureDebut') }}</li></ul></div>@endif
                                                    @if ($errors->has('heureFin'))<div class="help-block with-errors"><ul class="list-unstyled"><li>{{ $errors->first('heureFin') }}</li></ul></div>@endif
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-12">
                                            <fieldset class="gllpLatlonPicker">
                                                <div class="row">
                                                    <div class="col-md-3">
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
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label class="col-sm-12">Location</label>

                                                        <input type="text" name="location" id="location" value= "{{old('location')}}" placeholder="Entrer une localisation" class="gllpSearchField form-control">
                                                    </div>
                                                    <div class="col-md-3">
                                                        <label class="col-sm-12"></label>

                                                        <input type="button" class="gllpSearchButton btn btn-default" value="Montrer sur la carte">
                                                    </div>
                                                </div>
                                                <div class="gllpMap gmaps">Google Maps</div>
                                                <input type="hidden" name="lat" class="gllpLatitude" value="{{old('lat',31.791702)}}"/>
                                                <input type="hidden" name="long" class="gllpLongitude" value="{{old('long',-7.092620000000011)}}" />
                                                <input type="hidden" name="zoom" class="gllpZoom" value="{{old('zoom',5)}}"/>
                                            </fieldset>
                                        </div>

                                    </div>
                                </div>


                            </form>
                        </div>
                    </div>

                </div>
                <div class="modal-footer">
                    <button type="button" onclick="submit_form();" class="btn btn-info waves-effect waves-light m-r-10">Submit</button>
                    <button type="button" class="btn btn-danger waves-effect text-left" data-dismiss="modal">Close</button>
                </div>
            </div>
            <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
    </div>


    <!-- Modal -->
    <div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                    <h4 class="modal-title" id="myModalLabel">Modal title</h4>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-12 modal_body_content">
                            <p id="myModalText">Some contents...</p>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12 modal_body_map">
                            <div class="location-map" id="location-map">
                                <div style="width: 600px; height: 400px;" id="map_canvas"></div>
                            </div>
                        </div>
                    </div>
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

    <script>


        function addItineraire() {
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            var form=$('#frmItineraire');
            var formData = {};
            $(form).find("input[name],select").each(function (index, node) {
                formData[node.name] = node.value;
            });
            $.ajax({
                type:'POST',
                url:'{{url('/admin/caravane/'.$centre->id.'/itineraire')}}',
                data:formData,
                success:function(data){
                    console.log(data);
                    location.reload();
                }
            });
        }
        function updateItineraire() {
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            var form=$('#frmItineraire');
            var formData = {};
            $(form).find("input[name],select").each(function (index, node) {
                formData[node.name] = node.value;
            });
            var _url='{{url('/admin/caravane/itineraire')}}/'+upIti.id;

            $.ajax({
                type:'POST',
                url:_url,
                data:formData,
                success:function(data){
                    console.log(data);
                    location.reload();
                }
            });
        }
        function _ajax_request(url, data, callback, method) {
            return jQuery.ajax({
                url: url,
                type: method,
                data: data,
                success: callback
            });
        }
        function submit_form() {
            var operation=$('#myLargeModalLabel').text();
            if (operation=='Nouveau Itinéraire'){
                addItineraire();
            }
            else if (operation=='Modification Itinéraire'){
                updateItineraire();
            }
        }
        function nouveau() {
            $('#myLargeModalLabel').text('Nouveau Itinéraire');
            $("#dateDebut").datepicker("update", null);
            $("#dateFin").datepicker("update", null);
            $("#heureDebut").val(null);
            $("#heureFin").val(null);
            $("#ville").val(null).trigger('change');;
            $("#location").val(null);
            $(".gllpLatitude").val(31.791702);
            $(".gllpLongitude").val(-7.092620000000011);
            $(".gllpZoom").val(5);
            if (!$.gMapsLatLonPickerNoAutoInit) {
                $(".gllpLatlonPicker").each(function () {
                    $obj = $(document).gMapsLatLonPicker();
                    $obj.init( $(this) );
                });
            }
            $('#btnShowModal').click();
        }

        function editer(obj) {
            upIti=obj;
            $("#dateDebut").datepicker("update", new Date(obj.date_debut));
            $("#dateFin").datepicker("update", new Date(obj.date_fin));
            $("#heureDebut").val(obj.heure_debut.substring(0,5));
            $("#heureFin").val(obj.heure_fin.substring(0,5));
            $("#ville").val(obj.ville_id).trigger('change');;
            $("#location").val(obj.location.libelle);
            $(".gllpLatitude").val(obj.location.lat);
            $(".gllpLongitude").val(obj.location.long);
            $(".gllpZoom").val(obj.location.zoom);

            if (!$.gMapsLatLonPickerNoAutoInit) {
                $(".gllpLatlonPicker").each(function () {
                    $obj = $(document).gMapsLatLonPicker();
                    $obj.init( $(this) );
                });
            }

            console.log(obj);
            $('#myLargeModalLabel').text('Modification Itinéraire');
            $('#btnShowModal').click();

        }

        function getFormattedDate(date) {
            var year = date.getFullYear();

            var month = (1 + date.getMonth()).toString();
            month = month.length > 1 ? month : '0' + month;

            var day = date.getDate().toString();
            day = day.length > 1 ? day : '0' + day;

            return day + '/' + month + '/' + year;
        }

        $(document).ready(function() {
            var map = null;
            var myMarker;
            var myLatlng;

            function initializeGMap(lat, lng ,zoom) {
                myLatlng = new google.maps.LatLng(lat, lng);

                _zoom = zoom || 12;

                var myOptions = {
                    zoom: _zoom,
                    zoomControl: true,
                    center: myLatlng,
                    mapTypeId: google.maps.MapTypeId.ROADMAP
                };

                map = new google.maps.Map(document.getElementById("map_canvas"), myOptions);

                myMarker = new google.maps.Marker({
                    position: myLatlng
                });
                myMarker.setMap(map);
            }


            // Re-init map before show modal
            $('#myModal').on('show.bs.modal', function(event) {
                var button = $(event.relatedTarget);
                $('#myModalLabel').text(button.data('libelle'));
                $('#myModalText').text(button.data('location'));
                initializeGMap(button.data('lat'), button.data('lng'),button.data('zoom'));
                $("#location-map").css("width", "100%");
                $("#map_canvas").css("width", "100%");

            });

            // Trigger map resize event after modal shown
            $('#myModal').on('shown.bs.modal', function() {
                google.maps.event.trigger(map, "resize");
                map.setCenter(myLatlng);
            });
        });
    </script>




@endsection