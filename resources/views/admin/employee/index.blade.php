
@extends('admin.layout')
@section('content')
    <!-- Page Content -->
        <div class="container-fluid">
            <div class="row bg-title">
                <div class="col-lg-3 col-md-4 col-sm-4 col-xs-12">
                    <h4 class="page-title">{{ __('adm.all_employe') }}</h4> </div>
                <div class="col-lg-9 col-sm-8 col-md-8 col-xs-12"> <a href="{{url('admin/employee/create')}}" class="btn btn-danger pull-right m-l-20 btn-rounded btn-outline hidden-xs hidden-sm waves-effect waves-light">Ajouter</a>
                </div>
                <!-- /.col-lg-12 -->
            </div>
                @if (count($employees)==0)
                    Aucune donnée trouvée
                @else
                    @foreach($employees->chunk(3) as $empp)
                        <div class="row">
                            @foreach($empp as $emp)
                                <div class="col-md-4 col-sm-4">
                                    <div class="white-box">
                                        <div class="row">
                                            <div class="col-md-4 col-sm-4 text-center">
                                                <a href="{{url('admin/employee/'.$emp->id)}}"><img src="{{$emp->photo}}" alt="user" class="img-circle img-responsive"></a>
                                            </div>
                                            <p></p>
                                            <div class="col-md-8 col-sm-8">
                                                <h3 class="box-title m-b-0">{{$emp->nom.' '.$emp->prenom}}</h3> <small>{{$emp->fonction()}}</small>
                                                <p>
                                                <address style="text-overflow: ellipsis;  overflow: hidden; ">
                                                    <!--<abbr title="Email"><i class="fa fa-at"></i></abbr>--> <a href="mailto:{{$emp->email}}">{{$emp->email}}</a>
                                                    <br/><br>
                                                    <abbr title="Phone"><i class="fa fa-phone"></i></abbr> <a href="tel:{{$emp->tel}}">{{$emp->tel}}</a>
                                                </address>
                                                </p>
                                            </div>
                                            <div style="position: absolute;right: 20px;">
                                                <a href="{{url('admin/employee/'.$emp->id)}}" class="btn btn-primary btn-circle btn-outline "><i class="fa fa-list"></i> </a>
                                            </div>

                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endforeach
                        {{ $employees->links() }}

            @endif

        </div>
@endsection