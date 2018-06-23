@extends('layouts.Master')
@section('styles')

@endsection
@section('content')


        <div class="container" style="min-height: 500px" >
            <form id="contact" style="margin-top: 35px" action="" method="post">
                <h3>Contactez-nous</h3>

                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead>
                        <tr>
                            <th>Centre</th>
                            <th>Date</th>
                            <th>Heure</th>
                            <th>Observation</th>
                            <th>Date demande</th>
                            <th>Statut</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($rdvs as $rdv)
                            <tr>
                                <td>{{$rdv->get_centre()}}</td>
                                <td>{{$rdv->date_planifier}}</td>
                                <td>{{$rdv->heure_planifier}}</td>
                                <td>{{$rdv->observation}}</td>
                                <td>{{$rdv->created_at->diffForHumans()}}</td>
                                <td>{{$rdv->get_statut()}}</td>
                            </tr>
                        @endforeach


                        </tbody>
                    </table>
                </div>
            </form>
        </div>
@endsection

@section('scripts')
    <script>
        $( document ).ready(function() {
            $('nav li.active').removeClass('active');
            $('#nvMesRdvs').addClass('active');
        });
    </script>
@endsection