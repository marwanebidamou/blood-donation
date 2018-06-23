
@extends('admin.layout')
@section('content')

    <!-- Page Content -->
    <div class="container-fluid">
        <div class="row bg-title">
            <div class="col-lg-3 col-md-4 col-sm-4 col-xs-12">
                <h4 class="page-title">Liste des donneurs</h4> </div>
            <div class="col-lg-9 col-sm-8 col-md-8 col-xs-12"> <a href="{{url('admin/donneur/create')}}" class="btn btn-danger pull-right m-l-20 btn-rounded btn-outline hidden-xs hidden-sm waves-effect waves-light">Nouveau</a>
            </div>
            <!-- /.col-lg-12 -->
        </div>
        <div class="table-responsive">
            <table class="table table-bordered">
                <thead>
                <tr>
                    <th>Donneur</th>
                    <th>Date naissance</th>
                    <th>Email</th>
                    <th>Tél</th>
                    <th>Groupe sanguin</th>
                    <th>Date Création</th>
                    <th>Actions</th>
                </tr>
                </thead>
                <tbody>
                @foreach($donneurs as $donneur)
                    <tr>

                        <td>{{$donneur->nom.' '.$donneur->prenom}}</td>
                        <td>{{$donneur->date_naissance}}</td>
                        <td>{{$donneur->email}}</td>
                        <td>{{$donneur->tel}}</td>
                        <td>{{$donneur->donneur->groupe_sanguin}}</td>
                        <td>{{$donneur->created_at->diffForHumans()}}</td>
                        <td class="text-nowrap">
                            <form action="{{ url('admin/donneur', ['id' => $donneur->id]) }}" method="post">

                                <a href="{{url('admin/donneur/'.$donneur->id)}}" data-toggle="tooltip" data-original-title="Editer"> <i class="fa fa-pencil text-inverse m-r-10"></i> </a>
                                {{ method_field('DELETE') }}
                                <a href="#" onclick="$(this).closest('form').submit();return false;" data-toggle="tooltip" data-original-title="Supprimer"> <i class="fa fa-close text-danger m-r-10"></i></a>


                                {{ csrf_field() }}
                            </form>

                        </td>
                    </tr>
                @endforeach

                {{ $donneurs->links() }}

                </tbody>
            </table>
        </div>
        <hr>


    </div>



@endsection

