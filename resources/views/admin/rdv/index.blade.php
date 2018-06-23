
@extends('admin.layout')
@section('content')

    <!-- Page Content -->
    <div class="container-fluid">
        <div class="row bg-title">
            <div class="col-lg-3 col-md-4 col-sm-4 col-xs-12">
                <h4 class="page-title">Liste des rendez-vous</h4> </div>
            <div class="col-lg-9 col-sm-8 col-md-8 col-xs-12"> <a href="{{url('admin/rdv/create')}}" class="btn btn-danger pull-right m-l-20 btn-rounded btn-outline hidden-xs hidden-sm waves-effect waves-light">Nouveau</a>
            </div>
            <!-- /.col-lg-12 -->
        </div>
        <div class="table-responsive">
            <table class="table table-bordered">
                <thead>
                <tr>
                    <th>Donneur</th>
                    <th>Centre</th>
                    <th>Date</th>
                    <th>Heure</th>
                    <th>Observation</th>
                    <th>Date demande</th>
                    <th>Statut</th>
                    <th>Actions</th>
                </tr>
                </thead>
                <tbody>
                @foreach($rdvs as $rdv)
                    <tr>

                        <td>{{$rdv->donneur->user->nom.' '.$rdv->donneur->user->prenom}}</td>
                        <td>{{$rdv->get_centre()}}</td>
                        <td>{{$rdv->date_planifier}}</td>
                        <td>{{$rdv->heure_planifier}}</td>
                        <td>{{$rdv->observation}}</td>
                        <td>{{$rdv->created_at->diffForHumans()}}</td>
                        <td>{{$rdv->get_statut()}}</td>
                        <td>
                            <a href="{{url('/admin/rdv/'.$rdv->id.'/confirmer')}}" data-toggle="tooltip" data-original-title="Confirmé"> <i class="fa fa-check text-inverse m-r-10"></i> </a>
                            <a href="{{url('/admin/rdv/'.$rdv->id.'/annuler')}}" data-toggle="tooltip" data-original-title="Annuler"> <i class="fa fa-times text-inverse m-r-10"></i> </a>
                        </td>
                    </tr>
                @endforeach


                </tbody>
            </table>
        </div>
        <hr>


    </div>



@endsection

