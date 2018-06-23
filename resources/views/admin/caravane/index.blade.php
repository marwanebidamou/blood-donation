
@extends('admin.layout')
@section('content')

    <!-- Page Content -->
    <div class="container-fluid">
        <div class="row bg-title">
            <div class="col-lg-3 col-md-4 col-sm-4 col-xs-12">
                <h4 class="page-title">Liste des caravanes</h4> </div>
            <div class="col-lg-9 col-sm-8 col-md-8 col-xs-12"> <a href="{{url('admin/caravane/create')}}" class="btn btn-danger pull-right m-l-20 btn-rounded btn-outline hidden-xs hidden-sm waves-effect waves-light">Ajouter</a>
            </div>
            <!-- /.col-lg-12 -->
        </div>
        <div class="table-responsive">
            <table class="table table-bordered">
                <thead>
                <tr>
                    <th>Libelle</th>
                    <th>Description</th>
                    <th>Objectif</th>
                    <th>Durée</th>
                    <th>Date Création</th>
                    <th>Actions</th>
                </tr>
                </thead>
                <tbody>
                @foreach($caravanes as $centre)
                    <tr>

                        <td>{{$centre->libelle}}</td>
                        <td>{{$centre->caravane->description}}</td>
                        <td>{{$centre->caravane->objectif}}</td>
                        <td>{{$centre->caravane->duree}}</td>
                        <td>{{$centre->created_at->diffForHumans()}}</td>
                        <td class="text-nowrap">
                            <form action="{{ url('admin/caravane', ['id' => $centre->id]) }}" method="post">

                                <a href="{{url('admin/caravane/'.$centre->id.'/edit')}}" data-toggle="tooltip" data-original-title="Editer"> <i class="fa fa-pencil text-inverse m-r-10"></i> </a>
                                {{ method_field('DELETE') }}
                                <a href="#" onclick="$(this).closest('form').submit();return false;" data-toggle="tooltip" data-original-title="Supprimer"> <i class="fa fa-close text-danger m-r-10"></i></a>
                                <a href="{{url('admin/caravane/'.$centre->id.'/itineraire')}}" data-toggle="tooltip" data-original-title="Itinéraire">
                                   <i class="fa"><img src="{{ asset('_admin/images/itinerary.png') }}" height="14" alt="Itinéraire"> </a></i>

                                {{ csrf_field() }}
                            </form>

                        </td>
                    </tr>
                @endforeach


                </tbody>
            </table>
        </div>
        <hr>


    </div>



@endsection

