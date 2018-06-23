
@extends('admin.layout')
@section('content')

    <!-- Page Content -->
    <div class="container-fluid">
        <div class="row bg-title">
            <div class="col-lg-3 col-md-4 col-sm-4 col-xs-12">
                <h4 class="page-title">Liste des centres</h4> </div>
            <div class="col-lg-9 col-sm-8 col-md-8 col-xs-12"> <a href="{{url('admin/centre/create')}}" class="btn btn-danger pull-right m-l-20 btn-rounded btn-outline hidden-xs hidden-sm waves-effect waves-light">Ajouter</a>
            </div>
            <!-- /.col-lg-12 -->
        </div>
        <div class="table-responsive">
            <table class="table table-bordered">
                <thead>
                <tr>
                    <th>Libelle</th>
                    <th>Adresse</th>
                    <th>Lieu</th>
                    <th>Ville</th>
                    <th>Date Création</th>
                    <th>Actions</th>
                </tr>
                </thead>
                <tbody>
                    @foreach($centres as $centre)
                        <tr>

                        <td>{{$centre->libelle}}</td>
                        <td>{{$centre->centreFixe->adresse}}</td>
                        <td>{{$centre->centreFixe->location->libelle}}</td>
                        <td>{{$centre->centreFixe->ville->libelle}}</td>
                        <td>{{$centre->created_at->diffForHumans()}}</td>
                        <td class="text-nowrap">
                            <form action="{{ url('admin/centre', ['id' => $centre->id]) }}" method="post">

                            <a href="{{url('admin/centre/'.$centre->id.'/edit')}}" data-toggle="tooltip" data-original-title="Editer"> <i class="fa fa-pencil text-inverse m-r-10"></i> </a>
                                {{ method_field('DELETE') }}
                                <a href="#" onclick="$(this).closest('form').submit();return false;" data-toggle="tooltip" data-original-title="Supprimer"> <i class="fa fa-close text-danger m-r-10"></i></a>

                                {{ csrf_field() }}

                                <span data-toggle="tooltip" data-original-title="Montrer sur la carte" >

                            <a href="#" data-toggle="modal" data-target="#myModal"
                               data-lat="{{$centre->centreFixe->location->lat}}" data-lng="{{$centre->centreFixe->location->long}}"
                               data-libelle="{{$centre->libelle}}" data-location="{{$centre->centreFixe->location->libelle}}"
                               data-zoom="{{$centre->centreFixe->location->zoom}}"
                            > <i class="fa fa-map-marker text-inverse "></i> </a>
                                </span>
                            </form>

                        </td>
                        </tr>
                    @endforeach


                </tbody>
            </table>
        </div>
        <hr>
        <div id="map" style="height: 500px;"></div>
        <!-- Modal -->
        <!-- sample modal content -->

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
    <!-- Button trigger modal -->


@endsection

@section('scripts')
    <script>

        function initMap() {


            var map = new google.maps.Map(document.getElementById('map'), {
                zoom: 7
            });

            @foreach($centres as $i=>$centre)
            var myLatLng{{$i}} = {lat: {{$centre->centreFixe->location->lat}}, lng: {{$centre->centreFixe->location->long}}};
            var marker{{$i}} = new google.maps.Marker({
                position: myLatLng{{$i}},
                map: map,
                title: '{{$centre->centreFixe->libelle}}',
            });
            map.setCenter(myLatLng{{$i}});
            @endforeach

        }

        // Code goes here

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
    <script async defer
            src="https://maps.googleapis.com/maps/api/js?key={{env('GOOGLE_MAPS_API')}}&callback=initMap">
    </script>
@endsection