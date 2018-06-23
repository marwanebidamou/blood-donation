@extends('layouts.Master')

@section('content')
<section id="fh5co-work" data-section="Article" style="background-color: whitesmoke;">
		<div class="container" style="margin-top: 2%;">
			<div class="row row-bottom-padded-sm">
				<div class="col-md-12">
					<div class="col-md-3 padding 0">
						<div class="fh5co-text">
								<aside>
                     

<div id="aside">
    <ul>
  <li class="
                  active level-2 first "><a href="{{url('/sang')}}">Sang</a></li>
  <li class="active level-2 current"><a class=" currentnavsub" href="{{url('/groupeSang')}}">groupeSanguin</a></li>
 
</ul>
</div>
 
                 </aside>
								</div>
						
					</div>
					<div class="col-md-9 two-col-padding">
						<div class="fh5co-text">
								<h1 style="font-family:sans-serif; font-weight: 700;font-size: 36px;margin-top: 15px;margin-bottom: 40px;color: #ff3332">Groupe Sanguin
								</h1>
								<h3 style="font-family:sans-serif;margin: 0 0 15px; font-size: 26px; font-weight: 500; line-height: 1.15;  letter-spacing: -.3px; color: #4a4a4a">Classifications
								</h3>
								<p style="font-family:sans-serif;color: #4e4e4e;letter-spacing: 1px;font-size: 18px !important; margin: 0 0 10px;"> Il y a huit groupes sanguins et ils sont classés en utilisant deux systèmes.</p>
								<ul>
									<li style="font-family:sans-serif;color: #4e4e4e;letter-spacing: 1px;font-size: 18px !important; margin: 0 0 10px;">Système ABO</li>
									<li style="font-family:sans-serif;color: #4e4e4e;letter-spacing: 1px;font-size: 18px !important; margin: 0 0 10px;">Système Rhésus</li>
								</ul>
								<h3 style="font-family:sans-serif;margin: 0 0 15px; font-size: 26px; font-weight: 500; line-height: 1.15;  letter-spacing: -.3px; color: #4a4a4a">Système ABO</h3>
								<p style="font-family:sans-serif;color: #4e4e4e;letter-spacing: 1px;font-size: 18px !important; margin: 0 0 10px;">Le premier système est appelé le système ABO et il comprend quatre groupes principaux:</p>
								<ul>
									<li style="font-family:sans-serif;color: #4e4e4e;letter-spacing: 1px;font-size: 18px !important; margin: 0 0 10px;">Groupe O</li>
									<li style="font-family:sans-serif;color: #4e4e4e;letter-spacing: 1px;font-size: 18px !important; margin: 0 0 10px;">Groupe A</li>
									<li style="font-family:sans-serif;color: #4e4e4e;letter-spacing: 1px;font-size: 18px !important; margin: 0 0 10px;">Groupe B</li>
									<li style="font-family:sans-serif;color: #4e4e4e;letter-spacing: 1px;font-size: 18px !important; margin: 0 0 10px;">Groupe AB</li>
								</ul> 
								<h3 style="font-family:sans-serif;margin: 0 0 15px; font-size: 26px; font-weight: 500; line-height: 1.15;  letter-spacing: -.3px; color: #4a4a4a">Système Rhésus</h3>
								<p style="font-family:sans-serif;color: #4e4e4e;letter-spacing: 1px;font-size: 18px !important; margin: 0 0 10px;">Le deuxième système est appelé le système Rhésus et est classé comme Rhésus Positif (+) et Rhésus Négatif (-). Les deux systèmes se combinent pour définir la suite de huit groupes sanguins différents de O-, O+, A-, A +, B-, B+, AB- et AB+.</p>
								<h3 style="font-family:sans-serif;margin: 0 0 15px; font-size: 26px; font-weight: 500; line-height: 1.15;  letter-spacing: -.3px; color: #4a4a4a">Compatibilité des groupes sanguins</h3>
								<p style="font-family:sans-serif;color: #4e4e4e;letter-spacing: 1px;font-size: 18px !important; margin: 0 0 10px;">Le tableau ci-dessous montre la compatibilité du groupe sanguin. Une personne avec un groupe sanguin AB + peut recevoir du sang de tous les principaux groupes sanguins. À l'autre extrême, les personnes ayant un groupe sanguin O- ne peuvent recevoir que du sang provenant de donneurs ayant le même groupe sanguin.</p>
								<table class="table table-striped table-dark">
  <thead>
    <tr>
      <th scope="col">groupes sanguins</th>
      <th scope="col">donner à ces groupes</th>
      <th scope="col">reçoit de ces groupes</th>
      
    </tr>
  </thead>
  <tbody>
    <tr>
      <th scope="row">O-</th>
      <td>O-, O+, A-, A+, B-, B+, AB-,AB+</td>
      <td>O-</td>
    </tr>
    <tr>
      <th scope="row">O+</th>
      <td>O+A+,B+,AB+</td>
      <td>O-,O+</td>
    </tr>
    <tr>
      <th scope="row">A-</th>
      <td>AB-,AB+,A+,A-</td>
      <td>O-,A-</td>
    </tr>
     <tr>
      <th scope="row">A+</th>
      <td>AB+,A+</td>
      <td>O-,O+,A-,A+</td> 
    </tr>
     <tr>
      <th scope="row">B-</th>
      <td>AB-,AB+,B+,B-</td>
      <td>O-,B-</td>
    </tr>
     <tr>
      <th scope="row">B+</th>
      <td>AB+,B+</td>
      <td>O-,O+,B-,B+</td>
    </tr>
     <tr>
      <th scope="row">AB-</th>
      <td>AB-,AB+</td>
      <td>O-,A-,B-,AB-</td>
    </tr>
     <tr>
      <th scope="row">AB+</th>
      <td>AB+</td>
      <td>O-, O+, A-, A+, B-, B+, AB-,AB+</td>

    </tr>
  </tbody>
</table>

								<h3 style="font-family:sans-serif;margin: 0 0 15px; font-size: 26px; font-weight: 500; line-height: 1.15;  letter-spacing: -.3px; color: #4a4a4a">Distribution de fréquences de type groupe sanguin marrocain</h3>
								<p style="font-family:sans-serif;color: #4e4e4e;letter-spacing: 1px;font-size: 18px !important; margin: 0 0 10px;">Le groupe sanguin O est ce qu’on appelle un donneur universel. Le sang d’une personne O peut être transfusé à tous les autres groupes, mais la même personne ne peut recevoir de sang que de son propre groupe. C’est cette spécificité qui est derrière l’idée de sa rareté... qui est fausse. En fait, le groupe O est le plus répandu au Maroc. C’est le groupe AB, receveur universel, qui est le plus rare. Si l’on descend encore plus dans le détail, les groupes sanguins se subdivisent également selon le Rhésus (positif ou négatif). Globalement, un groupe sanguin de rhésus négatif est toujours plus rare que son pendant positif. Ci-dessous la répartition des groupes sanguins dans la population marocaine.</p>
								<table class="table table-striped table-dark">
  <thead>
    <tr>
      <th scope="col">groupes sanguins</th>
      <th scope="col">Pourcentage</th>
     
      
    </tr>
  </thead>
  <tbody>
    <tr>
      <th scope="row">O-</th>
      <td>6%</td>
     
    </tr>
    <tr>
      <th scope="row">O+</th>
      <td>40%</td>
     
    </tr>
    <tr>
      <th scope="row">A-</th>
      <td>4%</td>
      
    </tr>
     <tr>
      <th scope="row">A+</th>
      <td>30%</td>
     
    </tr>
     <tr>
      <th scope="row">B-</th>
      <td>2%</td>
      
    </tr>
     <tr>
      <th scope="row">B+</th>
      <td>14%</td>
     
    </tr>
     <tr>
      <th scope="row">AB-</th>
      <td>1%</td>
     
    </tr>
     <tr>
      <th scope="row">AB+</th>
      <td>3%</td>
      

    </tr>
  </tbody>
</table>

							
								</div>
						</div>
					</div>
				</div>
			</div>
</section>

@section('scripts')
    <script>
        $( document ).ready(function() {
            $('nav li.active').removeClass('active');
            $('#nvArticles').addClass('active');
        });
    </script>
@endsection