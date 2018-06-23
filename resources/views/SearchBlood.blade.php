@extends('layouts.Master')

@section('content')

<section id="Modale">
	<div id="myModal1" class="modal fade">
		<div class="modal-dialog">
	        <div class="modal-content">
	        	<div class="modal-header">
	        		<button type="button" class="close" data-dismiss="modal">&times;</button>
          			<h4 class="modal-title">Enregistrez vos données</h4>
	        	</div>
	        	<div class="modal-body" style="padding:1% 10% 0% 10%;">
						<input name="Fname" type="text" id="Fname" class="form-control Marg" placeholder="Nom Complet..." >
						<div class="input-group Marg" style="width: 100%;">
					       	<input name="Fville" type="text" id="Fname" class="form-control" placeholder="Ville..." style="width: 60%;">
					        <select name="Ville" id="Filière" class="form-control" style="width: 40%;border-top-right-radius: 4px;border-bottom-right-radius: 4px;">
								@foreach($villes as $ville)
									<option value="{{$ville->id}}">{{$ville->libelle}}</option>
								@endforeach
					        </select>
			        	</div>
			        	<input name="Ftele" type="text" id="Fname" class="form-control Marg" placeholder="Télephone..." >
			        	<select name="FtypeS" class="form-control Marg" style="border-top-right-radius: 4px;border-bottom-right-radius: 4px;">
				            <option selected="selected" value="Classe">Type De Sang</option>
				            <option value="">A+</option>
				            <option value="">A-</option>
				            <option value="">B+</option>
				            <option value="">B-</option>
				            <option value="">O+</option>
				            <option value="">O-</option>
				            <option value="">AB+</option>
				            <option value="">AB-</option>
			            </select>
			        	<input name="Fmail" type="email" id="Fname" class="form-control Marg" placeholder="Email..." >
			        	<!-- <select name="FtypeC" class="form-control Marg" style="border-top-right-radius: 4px;border-bottom-right-radius: 4px;">
				            <option selected="selected" value="Classe">Type De Contact</option>
				            <option value="">Tout</option>
				            <option value="">Appel Téléphonique</option>
				            <option value="">Message Téléphonique</option>
				            <option value="">Message Électronique</option>
			            </select> -->
			            <div class="input-group Marg" style="width: 100%;">
					       	<input name="FtypeC" type="text" id="Fname" class="form-control" placeholder="Temps De Conatct..." style="width: 60%;">
					        <select name="Ville" id="Filière" class="form-control" style="width: 40%;border-top-right-radius: 4px;border-bottom-right-radius: 4px;">
						        <option selected="selected" value="">24H/24H</option>
						        <option value="">08H/21H</option>
						        <option value="">21H/08H</option>
						        <option value="">08H/12H</option>
						        <option value="">12H/21H</option>
					        </select>
			        	</div>
			        	<label>Type De Contact</label>
			            <div class="checkbox">
						  <label><input class="CheckMar" type="checkbox" value="">Appel Téléphonique</label><br>
						  <label><input class="CheckMar" type="checkbox" value="">Message Téléphonique</label><br>
						  <label><input class="CheckMar" type="checkbox" value="">Message Électronique</label>
						</div>
						<!-- <div class="checkbox">
							<label><input type="checkbox" value="">Message Téléphonique</label>
						</div>
						<div class="checkbox">
							<label><input type="checkbox" value="">Message Électronique</label>
						</div> -->

		        </div>
		        <div class="modal-footer">
		        	<button type="button" class="btn btn-info" data-dismiss="modal">Enregistrer</button>
		          	<button type="button" class="btn btn-default" data-dismiss="modal">Quitter</button>
		        </div>
	        </div>
	    </div>
	</div>
</section>

<div class="container" style="padding-top: 10%;padding-bottom: 8%;">
	<div class="row" >
		<div class="col-md-12">
			<div class="col-md-9">
				<div class="col-md-7">
					<div class="input-group" style="width: 100%;">
		              	<input name="Fname" type="text" id="Fname" class="form-control" placeholder="Ville..." style="width: 60%;">
		              	<select name="Ville" id="Filière" class="form-control" style="width: 40%;border-top-right-radius: 4px;border-bottom-right-radius: 4px;">
			                <option selected="selected" value="Classe">Tout</option>
							@foreach($villes as $ville)
								<option value="{{$ville->id}}">{{$ville->libelle}}</option>
							@endforeach
		              	</select>
	            	</div>
				</div>
				<div class="col-md-5">
					<select name="Filière" id="Filière" class="form-control" style="border-top-right-radius: 4px;border-bottom-right-radius: 4px;">
			            <option selected="selected" value="Classe">Type de sang</option>
			            <option value="">A+</option>
			            <option value="">A-</option>
			            <option value="">B+</option>
			            <option value="">B-</option>
			            <option value="">O+</option>
			            <option value="">O-</option>
			            <option value="">AB+</option>
			            <option value="">AB-</option>
		            </select>
				</div>
			</div>
			<div class="col-md-3">
				<button type="button" class="btn btn-primary" style="margin-top: 3%;" onclick="myFunction1()">Nouveau Donateur</button>
			</div>
		</div>
	</div>
	<div class="row" style="margin-top: 5%;">
		<div class="col-md-12">
			<table class="table table-hover">
			  <thead>
			    <tr style="background-color: whitesmoke;">
			      <th class="col-md-2">Nom</th>
			      <th class="col-md-3">Adresse</th>
			      <th class="col-md-1.5">Téléphone</th>
			      <th class="col-md-1.5 Cntr">Type Sang</th>
			      <th class="col-md-2 Cntr">Type Contact</th>
			      <th class="col-md-2 Cntr">Temps Contact</th>
			    </tr>
			  </thead>
			  <tbody>
			    <tr>
			      <th>Donneur 1</th>
			      <td>Casablanca</td>
			      <td>0600000001</td>
			      <td class="Cntr">A+</td>
			      <td class="Cntr">Appel</td>
			      <td class="Cntr">24H/24H</td>
			    </tr>
			    <tr>
			      <th>Donneur 2</th>
			      <td>Casablanca</td>
			      <td>0600000002</td>
			      <td class="Cntr">B+</td>
			      <td class="Cntr">Appel</td>
			      <td class="Cntr">08H/21H</td>
			    </tr>
			    <tr>
			      <th>Donneur 3</th>
			      <td>Casablanca</td>
			      <td>0600000003</td>
			      <td class="Cntr">AB+</td>
			      <td class="Cntr">Appel</td>
			      <td class="Cntr">08H/12H</td>
			    </tr>
			  </tbody>
			</table>
		</div>
	</div>
</div>


@endsection