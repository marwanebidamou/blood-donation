@extends('layouts.Master')
@section('styles')
@endsection
@section('content')


	<!-- style="background-image: url({{asset('assets/images/full_image_2.png')}});" -->
	<section id="fh5co-home" class="responsive" data-section="home" style="background-color: whitesmoke;"  data-stellar-background-ratio="0.5">
		<div class="gradient"></div>
		<div class="">
			<div class="text-wrap">
				<div class="text-inner">
					<div class="row rowSlider">
						<!--<div class="col-md-8 col-md-offset-2">
                            <h1 class="to-animate">Do something you love.</h1>
                            <h2 class="to-animate">Another free HTML5 bootstrap template by <a href="http://freehtml5.co/" target="_blank" title="Free HTML5 Bootstrap Templates">FREEHTML5.co</a> released under <a href="http://creativecommons.org/licenses/by/3.0/" target="_blank">Creative Commons 3.0</a></h2>
                        </div>-->
						<div id="myCarousel" class="carousel slide" data-ride="carousel" style="height: 500px;background-color: white;">
							<!-- Indicators -->
							<ol class="carousel-indicators">
								<li data-target="#myCarousel" data-slide-to="0" class="active"></li>
								<li data-target="#myCarousel" data-slide-to="1"></li>
								<li data-target="#myCarousel" data-slide-to="2"></li>
							</ol>
							<!-- Wrapper for slides -->
							<div class="carousel-inner">
								<div class="item active">
									<div class="row" style="margin: 2% 2% 2% 2%;">
										<div class="col-md-6 col-sm-12">
											<img src="{{asset('assets/images/img/DonSang.PNG')}}" style="width:100%;height: 420px;">
										</div>
										<div class="col-md-6 col-sm-12">
											<h3 style="color: crimson;">Savez-vous</h3><br>
											<p style="color: gray;">Le sang est un liquide biologique vital qui circule continuellement dans les vaisseaux sanguins et le cœur, notamment grâce à la pompe cardiaque. Il est composé d'un fluide aqueux, le plasma, et de milliards de cellules, principalement les globules rouges, qui lui donnent la couleur. Ce liquide transporte le dioxygène (O2) et les éléments nutritifs nécessaires aux processus vitaux de tous les tissus du corps, ainsi que les déchets, tels que le dioxyde de carbone (CO2) ou les déchets azotés, vers les sites d'évacuation (rênes, poumons, foie, intestins). Il permet également d'acheminer les cellules et les molécules du système vers les tissus, et de diffuser les hormones dans tout l'organisme. Chez l'adulte, c'est la moelle osseuse qui produit les cellules sanguines au cours d'un processus appelé l'hématopoïèse. Hors de la moelle, le sang est dit périphérique.</p><br>
											<div class="row">
												<a href="{{url('/aboutBlood')}}" class="btn btn-primary" style="background-color: cornflowerblue; "> A propos de sang</a>

											</div>
										</div>
									</div>
								</div>
								<div class="item">
									<div class="row" style="margin: 2% 2% 2% 2%;">
										<div class="col-md-6 col-sm-12">
											<img src="{{asset('assets/images/img/DonSang11.jpg')}}" alt="Los Angeles" style="width:100%;height: 420px;">
										</div>
										<div class="col-md-6 col-sm-12">
											<h3 style="color: crimson;">Savez-vous</h3><br>
											<p style="color: gray;">Le groupe sanguin O est ce qu’on appelle un donneur universel. Le sang d’une personne O peut être transfusé à tous les autres groupes, mais la même personne ne peut recevoir de sang que de son propre groupe. C’est cette spécificité qui est derrière l’idée de sa rareté... qui est fausse. En fait, le groupe O est le plus répandu au Maroc. C’est le groupe AB, receveur universel, qui est le plus rare. Si l’on descend encore plus dans le détail, les groupes sanguins se subdivisent également selon le Rhésus (positif ou négatif). Globalement, un groupe sanguin de rhésus négatif est toujours plus rare que son pendant positif. Ci-dessous la répartition des groupes sanguins dans la population marocaine.</p><br>
											<div class="row">
												<a href="{{url('/aboutBlood')}}" class="btn btn-primary" style="background-color: cornflowerblue; "> A propos de sang</a>

											</div>
										</div>
									</div>
								</div>
								<div class="item">
									<div class="row" style="margin: 2% 2% 2% 2%;">
										<div class="col-md-6 col-sm-12">
											<img src="{{asset('assets/images/img/DonSong.png')}}" alt="Los Angeles" style="width:100%;height: 420px;">
										</div>
										<div class="col-md-6 col-sm-12">
											<h3 style="color: crimson;">Savez-vous</h3><br>
											<p style="color: gray;">C’est une assertion difficile à soutenir quand on connaît les conditions d’hygiène strictes et les normes draconiennes avec lesquelles travaillent les centres de transfusion. À chaque prélèvement, une poche triple stérile à usage unique est utilisée tout comme l’aiguille qui est également stérile et à usage unique. La prise est effectuée par une personne qualifiée. "Ce système a été instauré au Maroc depuis 40 ans", précise Mohammed Benajiba. Par ailleurs, l’instauration d’un système de qualité dans les centres de transfusion et le projet de certification ISO 9001 inauguré au centre de transfusion de Rabat ont permis le renforcement du système de sécurité.</p><br>
											<div class="row">
												<a href="{{url('/aboutBlood')}}" class="btn btn-primary" style="background-color: cornflowerblue;"> A propos de sang</a>

											</div>
										</div>
									</div>
								</div>
							</div>
							<!-- Left and right controls -->
							<a class="left carousel-control" href="#myCarousel" data-slide="prev">
								<span class="glyphicon glyphicon-chevron-left"></span>
								<span class="sr-only">Previous</span>
							</a>
							<a class="right carousel-control" href="#myCarousel" data-slide="next">
								<span class="glyphicon glyphicon-chevron-right"></span>
								<span class="sr-only">Next</span>
							</a>
						</div>
					</div>
				</div>
			</div>
		</div>
		<div class="slant"></div>
	</section>
	<section id="fh5co-intro">
		<div class="container">
			<div class="row row-bottom-padded-lg">
				<div class="col-md-3 fh5co-block to-animate" style="margin-left: 5%;">
					<div class="overlay-darker"></div>
					<div class="overlay"></div>
					<div class="fh5co-text">
						<img src="{{asset('assets/images/img/locate.png')}}" class="ImgInfo" width="25%" height="25%">
						<h2>Trouver un centre</h2>
						<p>chercher les adresses des centres les plus proches de vous et prendre un rendez-vous.</p><br>
						<p><a href="{{url('/SearchCenter')}}" class="btn btn-primary">voir plus</a></p>
					</div>
				</div>
				<div class="col-md-3 fh5co-block to-animate">
					<div class="overlay-darker"></div>
					<div class="overlay"></div>
					<div class="fh5co-text">
						<img src="{{asset('assets/images/img/TestBlood.png')}}" width="30%" height="25%">
						<h2 style="margin-bottom: 10px;">Puis-je donner du sang</h2>
						<p style="margin-bottom: 15px;">Trouvez des informations sur le don de sang et répondez rapidement à notre questionnaire d'admissibilité.</p>
						<p><a href="{{url('/CanIGive')}}" class="btn btn-primary">voir plus</a></p>
					</div>
				</div>
				<div class="col-md-3 fh5co-block to-animate" style="margin-right: 0;">
					<div class="overlay-darker"></div>
					<div class="overlay"></div>
					<div class="fh5co-text">
						<img src="{{asset('assets/images/img/InfoBlood.png')}}" class="ImgInfo" width="30%" height="25%">
						<h2 style="margin-bottom: 12%;">Processus de donation</h2>
						<p style="margin-bottom: 0;"><p>Que faire avant et après d'assister et que se passe-t-il à la clinique?</p>
						<br>
						<p><a href="{{url('/Attending')}}" class="btn btn-primary">voir plus</a></p>
					</div>
				</div>
			</div>
			<div class="row watch-video text-center to-animate" style="color: blanchedalmond;height: 430px;background-image: url({{asset('assets/images/img/why.png')}});background-size: cover;margin: 0 auto;">
				<video autoplay muted controls style="margin: auto;height: 420px;width: auto;margin-top: 5px">
					<source src="{{asset('assets/video.mp4')}}" type="video/mp4">
					Your browser does not support the video tag.
				</video>
			<!--<a href="{{asset('assets/video.mp4')}}" type="video/mp4"  class="popup-vimeo btn-video"><i class="icon-play2"></i></a>-->
			</div>
		</div>
	</section>
	<!-- style="background-image: url({{asset('assets/images/full_image_2.png')}});background-size: cover;" -->
	<section id="fh5co-work" style="background-color: whitesmoke;">
		<div class="container">
			<div class="row">
				<div class="col-md-12 section-heading text-center">
					<h2 class="to-animate">Article</h2>
					<div class="row">
						<div class="col-md-8 col-md-offset-2 subtext to-animate">
							<h3>Vous trouvez ici tous les articles et les informations qui peuvent vous aidez en ce qui concerne le don de sang.</h3>
						</div>
					</div>
				</div>
			</div>
			<div class="row row-bottom-padded-sm">
				<div class="col-md-12">
					<div class="col-md-3 col-sm-6">
						<a href="{{url('/beforeDonation')}}" class="fh5co-project-item  to-animate">
							<img src="{{asset('assets/images/before-attending.jpg')}}" alt="Image" class="img-responsive">
							<div class="fh5co-text">
								<h2>Avant Donation</h2>

							</div>
						</a>
					</div>
					<div class="col-md-3 col-sm-6">
						<a href="{{url('/QuestionCanIGive')}}" class="fh5co-project-item  to-animate">
							<img src="{{asset('assets/images/work_2.jpg')}}" alt="Image" class="img-responsive">
							<div class="fh5co-text">
								<h2>Pré Questionnaire</h2>

							</div>
						</a>
					</div>
					<div class="col-md-3 col-sm-6">
						<a href="{{url('/sang')}}" class="fh5co-project-item image-popup to-animate">
							<img src="{{asset('assets/images/pic_sang.jpg')}}" alt="Image" class="img-responsive">
							<div class="fh5co-text">
								<h2>Sang</h2>

							</div>
						</a>
					</div>
					<div class="col-md-3 col-sm-6">
						<a href="{{url('/groupeSang')}}" class="fh5co-project-item image-popup to-animate">
							<img src="{{asset('assets/images/groupblood.jpg')}}" alt="Image" class="img-responsive">
							<div class="fh5co-text">
								<h2>Group Sanguin</h2>

							</div>
						</a>
					</div>
				</div>
			</div>
			<div class="row">
				<div class="col-md-12 text-center to-animate">
					<a href="{{url('/Article')}}" class="btn btn-primary">  Voir plus >></a>
				</div>
			</div>
		</div>
	</section>
@endsection

@section('scripts')
	<script>
        $( document ).ready(function() {
            $('nav li.active').removeClass('active');
            $('#nvAccueil').addClass('active');
        });
	</script>
@endsection