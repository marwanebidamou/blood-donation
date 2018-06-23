@extends('layouts.Master')

@section('content')

    
<section class="content" style="padding-top: 5%;">
  <div class="row" style="border: 2px solid lightblue;padding: 2% 2% 2% 2%;border-radius: 0.5rem;box-shadow: 0px 0px 5px 2px lightblue;background-color: whitesmoke;margin: 4% 5% 1% 5%;">
    <div class="col-md-12">
      <div class="row">
        <form  method="get">
        <div class="col-md-12" style="margin-bottom: 10px">
          <div class="col-md-4">
            <div class="input-group" style="width: 100%;">
              <select name="ville" id="ville" class="form-control">
                <option selected="selected" value="">Choisir une ville</option>
                @foreach($villes as $ville)
                  <option value="{{$ville->id}}" @if ( app('request')->input('ville') == $ville->id) selected @endif>{{$ville->libelle}}</option>
                @endforeach
              </select>
            </div>
          </div>
          <div class="col-md-4">
            <div class="input-group" style="width: 100%;">
              <input name="centre" value="{{Request::query('centre','')}}" type="text" id="centre" class="form-control" placeholder="Centre">
            </div>
          </div>
          <div class="col-md-4">
            <input type="submit" class="btn btn-primary btn-sm" value="Rechercher">
          </div>
        </div>
        </form>
      </div>
      <div class="col-md-4" style="width: 31.33333%;margin-right: 2%;">
        <div class="row" style="border: 2px solid lightgray;border-radius: 0.8rem;padding:2% 5% 2% 2%;height: 350px;box-shadow: 0px 0px 5px 1px lightgray;overflow-y:scroll;overflow-x: hidden;background-color: white;">
          @php ($i = 1)

        @foreach($centres as $centre)

            <div class="col-md-12" style="padding-right: 0;">
            <div class="panel-group" id="accordion{{$i}}" style="margin-bottom: 2%;">
              <div class="panel panel-default">
                <div class="panel-heading">
                  <h4 class="panel-title"><a data-toggle="collapse" onclick="HrefClick({{$centre->centreFixe->location->lat}},{{$centre->centreFixe->location->long}})" data-parent="#accordion{{$i}}" href="#collapse{{$i}}" style="color: black;">{{$centre->libelle}}</a></h4>
                </div>
                <div id="collapse{{$i}}" class="panel-collapse collapse">
                  <div class="panel-body">
                    <div class="row" style="display: flex;">
                      <div class="col-md-12">
                        <h4>{{$centre->centreFixe->location->libelle}}</h4>
                        <h5>{{$centre->centreFixe->adresse}}</h5>
                        <div class="row">
                          <div class="col-md-7">
                            <h5>{{strtoupper($centre->centreFixe->ville->libelle)}}</h5>
                          </div>
                          <div class="col-md-5">
                            <button type="button" onclick="prendre_rdv({{$centre->toJson()}})" class="btn btn-info btn-xs" style="float: right;">
                              Prendre rendez-vous
                            </button>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
            @php ($i++)

          @endforeach
      </div>
    </div>
    <div class="col-md-8" id="map1" style="border:2px solid lightgray;height: 350px;border: 2px solid lightgray;border-radius: 0.8rem;padding: 2%;box-shadow: 0px 0px 5px 1px lightgray;">
    </div>
  </div>
</div>
</section>
<div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h2 class="modal-title" id="exampleModalLabel">Prendre un nouveau rendez-vous</h2>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <h3 id="centre_libelle"></h3>
        <h4 id="centre_adresse"></h4>
        <div class="row">
          <form  class="form" id="frm_rdv">
            <div class="form-material form-horizontal">
              <div class=" row">
                <div class="col-md-6">
                  <div class="form-group">
                    <label class="col-md-12" for="date_planifiee">Date</label>
                    <div class="">
                      <input type="text" id="date_planifiee" name="date_planifiee" value="{{old('date_planifiee')}}" placeholder="jj/mm/aaaa"  class="form-control mydatepicker">
                    </div>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="form-group">
                    <label class="col-md-12" for="heure_planifiee">Heure</label>
                    <div class="">
                      <input type="text" id="heure_planifiee" name="heure_planifiee" value="{{old('heure_planifiee')}}" placeholder="hh:mm"  class="form-control clockpicker">
                    </div>
                  </div>
                </div>
                <div class="col-md-12">
                  <div class="form-group">
                    <label class="col-md-12" for="observation">Observation</label>
                    <div class="">
                      <input id="observation" name="observation" placeholder="Observation" value="{{old('observation')}}" class="form-control"/>
                    </div>
                  </div>
                </div>
              </div>


            </div>


          </form>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" id="closeModal" class="btn btn-secondary" data-dismiss="modal">Annuler</button>
        <button type="button" onclick="add_rdv();" class="btn btn-primary">Enregistrer</button>
      </div>
    </div>
  </div>
</div>

@endsection
@section("scripts")

<script>
  function prendre_rdv(centre) {
      _centre=centre;
      var auth='{{\Illuminate\Support\Facades\Auth::check()}}';
      if (auth!='1'){
          helper.showNotification('top','right', 'warning', 'Veuillez Connecter d\'abord');
      }
      else {
          $('#centre_libelle').text(centre.libelle);
          $('#centre_adresse').text(centre.centre_fixe.adresse);

          $("#exampleModal").modal();
      }

  }

  function add_rdv() {
      $.ajaxSetup({
          headers: {
              'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
          }
      });
      var form=$('#frm_rdv');
       formData = {};
      $(form).find("input[name],[textarea]").each(function (index, node) {
          formData[node.name] = node.value;
      });
      formData.donneur = '@if(\Illuminate\Support\Facades\Auth::check()) {{\Illuminate\Support\Facades\Auth::user()->id}}@endif';
      formData.centre = _centre.id;
      formData.isCentre = 'on';
      $.ajax({
          type:'POST',
          url:'{{url('/SearchCenter')}}',
          data:formData,
          success:function(){
              $('#closeModal').trigger("click");
              helper.showNotification('top','right', 'success', 'Rendez vous enregistrer avec succées');
              document.getElementById("frm_rdv").reset();

          }
      });
  }

  function getFormattedDate(date) {
      var year = date.getFullYear();

      var month = (1 + date.getMonth()).toString();
      month = month.length > 1 ? month : '0' + month;

      var day = date.getDate().toString();
      day = day.length > 1 ? day : '0' + day;

      return day + '/' + month + '/' + year;
  }
</script>

    <script>
        $( document ).ready(function() {
            $('nav li.active').removeClass('active');
            $('#nvCentre').addClass('active');
        });
    </script>

@endsection