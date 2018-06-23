@extends('admin.layout')
@section('styles')
    <style>

    </style>
@endsection
@section('content')
    <div class="container-fluid">
        <div class="row bg-title">
            <div class="col-lg-3 col-md-4 col-sm-4 col-xs-12">
                <h4 class="page-title">Ajouter Rendez-vous</h4> </div>
            <div class="col-lg-9 col-sm-8 col-md-8 col-xs-12"> <a href="{{url('admin/rdv')}}"  class="btn btn-danger pull-right m-l-20 btn-rounded btn-outline hidden-xs hidden-sm waves-effect waves-light">Liste des rendez-vous</a>

            </div>
            <!-- /.col-lg-12 -->
        </div>
        <form  action="{{ url('admin/rdv') }}" method="post">
            {{ csrf_field() }}
            <div class="row row-eq-height">
                <div class="col-sm-12">
                    <div class="white-box">
                        <h3 class="box-title">{{ __('adm.basic_information') }}</h3>
                        <div class="form-material form-horizontal">
                            <div class="form-group @if($errors->get('nom')) has-error @endif">
                                <label class="col-md-12" for="example-text">Donneur</span>
                                </label>
                                <div class="col-md-12">
                                    <select id="donneur" name="donneur" class="form-control select2">
                                        @foreach($donneurs as $item)
                                            <option value="{{$item->id}}">{{$item->nom.' '.$item->prenom}}</option>
                                        @endforeach
                                    </select>
                                    @if ($errors->has('donneur'))<div class="help-block with-errors"><ul class="list-unstyled"><li>{{ $errors->first('donneur') }}</li></ul></div>@endif
                                </div>
                            </div>
                            <div class="form-group @if($errors->get('centre')) has-error @endif">
                                <label class="col-md-12" for="example-text">Type Centre</span>
                                </label>
                                <div class="col-md-12 bt-switch">
                                        <input type="checkbox" name="isCentre"  id="isCentre" checked data-on-color="danger" data-off-color="warning" data-on-text="Centre" data-off-text="Caravane">
                                    @if ($errors->has('centre_type'))<div class="help-block with-errors"><ul class="list-unstyled"><li>{{ $errors->first('centre_type') }}</li></ul></div>@endif
                                </div>
                            </div>
                            <div id="CentrePanel">
                                <div class="form-group @if($errors->get('centre')) has-error @endif">
                                    <label class="col-md-12" for="example-text">Centre</span>
                                    </label>
                                    <div class="col-md-12">
                                        <select id="centre" name="centre" class="form-control select2">
                                            @foreach($centres as $item)
                                                <option value="{{$item->id}}">{{$item->libelle}}</option>
                                            @endforeach
                                        </select>
                                        @if ($errors->has('centre'))<div class="help-block with-errors"><ul class="list-unstyled"><li>{{ $errors->first('centre') }}</li></ul></div>@endif

                                    </div>
                                </div>
                            </div>
                            <div id="CaravanePanel" style="display: none">
                                <div class="form-group @if($errors->get('caravane')) has-error @endif">
                                    <label class="col-md-12" for="example-text">Caravane</span>
                                    </label>
                                    <div class="col-md-12">
                                        <select id="caravane" name="caravane" class="form-control select2">
                                            @foreach($caravanes as $item)
                                                <option value="{{$item->id}}">{{$item->libelle}}</option>
                                            @endforeach
                                        </select>
                                        @if ($errors->has('caravane'))<div class="help-block with-errors"><ul class="list-unstyled"><li>{{ $errors->first('caravane') }}</li></ul></div>@endif

                                    </div>
                                </div>
                                <div class="form-group @if($errors->get('caravane_itineraire')) has-error @endif">
                                    <label class="col-md-12" for="example-text">Caravane itineraire</span>
                                    </label>
                                    <div class="col-md-12">
                                        <select id="caravane_itineraire" name="caravane_itineraire" class="form-control select2">

                                        </select>
                                        @if ($errors->has('caravane_itineraire'))<div class="help-block with-errors"><ul class="list-unstyled"><li>{{ $errors->first('caravane_itineraire') }}</li></ul></div>@endif
                                    </div>
                                </div>
                            </div>
                            <div class="form-group @if($errors->get('date_planifiee')) has-error @endif" >
                                <label class="col-md-12" for="date_planifiee">Date planifiée</span>
                                </label>
                                <div class="col-md-12">
                                    <input type="text" id="date_planifiee" data-date name="date_planifiee" value="{{old('date_planifiee')}}" class="form-control mydatepicker" placeholder="{{ __('adm.date_placeholder') }}">
                                    @if ($errors->has('date_planifiee'))<div class="help-block with-errors"><ul class="list-unstyled"><li>{{ $errors->first('date_planifiee') }}</li></ul></div>@endif

                                </div>
                            </div>
                            <div class="form-group @if($errors->get('heure_planifiee')) has-error @endif" >
                                <label class="col-md-12" for="date_planifiee">Heure planifiée</span>
                                </label>
                                <div class="col-md-12">
                                    <input type="text" id="heure_planifiee" name="heure_planifiee" value="{{old('heure_planifiee')}}" class="form-control clockpicker" placeholder="hh:mm">
                                    @if ($errors->has('heure_planifiee'))<div class="help-block with-errors"><ul class="list-unstyled"><li>{{ $errors->first('heure_planifiee') }}</li></ul></div>@endif

                                </div>
                            </div>
                            <div class="form-group @if($errors->get('observation')) has-error @endif" >
                                <label class="col-md-12" for="observation">Observation</span>
                                </label>
                                <div class="col-md-12">
                                    <input type="text" id="observation" name="observation" value="{{old('observation')}}" class="form-control" >
                                    @if ($errors->has('observation'))<div class="help-block with-errors"><ul class="list-unstyled"><li>{{ $errors->first('observation') }}</li></ul></div>@endif

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>


            <button type="submit" class="btn btn-success waves-effect waves-light m-r-10">Submit</button>
            <button type="submit" class="btn btn-inverse waves-effect waves-light">Cancel</button>
        </form>

        <!-- /.right-sidebar -->
    </div>
@endsection

@section('scripts')

    <!-- Date Picker Plugin JavaScript -->
    <script type="text/javascript">
        jQuery(document).ready(function() {

            $('#isCentre').on('switchChange.bootstrapSwitch', function () {
                if (!this.checked) {
                    $('#CentrePanel').fadeOut();
                    $('#CaravanePanel').fadeIn();
                }
                else {
                    $('#CentrePanel').fadeIn();
                    $('#CaravanePanel').fadeOut();
                }
            });

            $('#caravane').on('change',function () {
                var codeCaravane=($(this).val());
                var _url='{{url('/admin/rdv/get_list_caravane_itineraire/')}}/'+codeCaravane;
                $("#caravane_itineraire").html('').select2();


                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });
                $.ajax({
                    type:'GET',
                    url:_url,
                    success:function(data){

                        var $element = $('#caravane_itineraire').select2();
                        for (var d = 0; d < data.length; d++) {
                            var item = data[d];
                            //console.log(item);
                            var date=(item.date_debut!=item.date_fin)?'de '+item.date_debut+' à '+item.date_fin:item.date_debut;
                            // Create the DOM option that is pre-selected by default
                            option = new Option(item.location.libelle+' / '+date, item.id, false, false);
                            option.attributes['data-dateD']=item.date_debut;
                            option.attributes['data-dateF']=item.date_fin;
                            $('<option/>', {
                                text: item.location.libelle+' / '+date,
                                value: item.id,
                                data: {
                                    dateD: item.date_debut,
                                    dateF: item.date_fin
                                }
                            }).appendTo($element);
                            //$element.append(option);
                        }

                        // Update the selected options that are displayed
                        $element.trigger('change');
                        //console.log(data);
                    }
                });

            })

            $('#caravane_itineraire').on('change',function () {
                console.log('Bingo!!!"');

                var DateD=($(this).find(':selected').data('dateD'));
                var DateF=($(this).find(':selected').data('dateF'));
                $('#date_planifiee').datepicker({
                    format: "dd/mm/yyyy",
                    startDate: new Date()
                });
            });
        });

    </script>
@endsection