@include('layouts.Master')

@section('content')
    
<style type="text/css">
  /*#map {
        height: 100%;
      }
       Optional: Makes the sample page fill the window. 
      html, body {
        height: 100%;
        margin: 0;
        padding: 0;
      }*/
      .controls {
        margin-top: 10px;
        border: 1px solid transparent;
        border-radius: 2px 0 0 2px;
        box-sizing: border-box;
        -moz-box-sizing: border-box;
        height: 32px;
        outline: none;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.3);
      }

      #pac-input,.pac-input {
        background-color: #fff;
        font-family: Roboto;
        font-size: 15px;
        font-weight: 300;
        margin-left: 12px;
        padding: 0 11px 0 13px;
        text-overflow: ellipsis;
        width: 300px;
      }

      #pac-input:focus,.pac-input:focus {
        border-color: #4d90fe;
      }

      .pac-container {
        font-family: Roboto;
      }

      #type-selector {
        color: #fff;
        background-color: #4d90fe;
        padding: 5px 11px 0px 11px;
      }

      #type-selector label {
        font-family: Roboto;
        font-size: 13px;
        font-weight: 300;
      }
</style>
<section style="padding-top: 10%;">
    <div class="container">
      <div class="row">
        <div class="col-md-12">
          <div class="col-md-4"></div>
          <div class="col-md-8"></div>   
        </div>
      </div>
      <div class="row">
        <div class="col-md-4">
          <input id="pac-input" class="controls" type="text"
        placeholder="Entrez un lieu">
        </div>
        <div class="col-md-4">
          <input class="pac-input controls" type="text"
        placeholder="Entrez une region">
        </div>
        <div class="col-md-4" style="padding-left: 0; padding-top: 0.6%;">
          <div class="col-md-2" style="margin-left: -10%;">
            <a href="#" class="btn btn-info" style="margin-left: 2%;"><i class="fa fa-search"></i></a>
            <h6 style="margin-left:-10%;margin-top: 12%;">Chercher</h6>
          </div>
          <div class="col-md-2" style="margin-left: 7%;">
            <a href="#" class="btn btn-info" style="margin-left: -15%;"><i class="fa fa-location-arrow"></i></a>
            <h6 style="text-align: center;margin-left: -21%;margin-top: 10%;">Position<br>  Actuel</h6>
          </div>
        </div>
        <!-- <div id="type-selector" class="controls">
          <input type="radio" name="type" id="changetype-all" checked="checked">
          <label for="changetype-all">All</label>

          <input type="radio" name="type" id="changetype-establishment">
          <label for="changetype-establishment">Establishments</label>

          <input type="radio" name="type" id="changetype-address">
          <label for="changetype-address">Addresses</label>

          <input type="radio" name="type" id="changetype-geocode">
          <label for="changetype-geocode">Geocodes</label>
        </div> -->
        
      </div>
      <div class="row">
        <div id="map"></div>
      </div>
    </div>
</section>
    
