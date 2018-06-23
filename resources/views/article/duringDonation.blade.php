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
 <li class="active level-2 first "><a href="{{url('/beforeDonation')}}">Avant Donation</a></li>
 <li class="active level-2 current "><a class=" currentnavsub" href="{{url('/duringDonation')}}">Durant Donation</a></li>
 <li class="active level-2 first "><a href="{{url('/afterDonation')}}">Après Donation</a></li>
 
</ul>
</div>
 
                 </aside>
								</div>
						
					</div>
					<div class="col-md-9 two-col-padding">
						<div class="fh5co-text">
								<h1 style="font-family:sans-serif; font-weight: 700;font-size: 36px;margin-top: 15px;margin-bottom: 40px;color: #ff3332">Durant donation
								</h1>
								<h3 style="font-family:sans-serif;margin: 0 0 15px; font-size: 26px; font-weight: 500; line-height: 1.15;  letter-spacing: -.3px; color: #4a4a4a">Enregister
								</h3>
								<p style="font-family:sans-serif;color: #4e4e4e;letter-spacing: 1px;font-size: 18px !important; margin: 0 0 10px;"> Lorsque vous vous portez volontaire pour donner du sang et que vous fréquentez un centre de don de sang, vous serez invité à vous inscrire au service de transfusion sanguine. Nous vous demandons votre nom, adresse, date de naissance et numéros de téléphone. Cette information est saisie dans la base de données informatisée des donneurs et utiliser par nous pour communiquer avec vous, par exemple envoyer des invitations aux futures centres de donneurs de sang. Les informations relatives à vous et à vos dons de sang sont stockées de manière sécurisée dans la base de données.</p>
								<h3 style="font-family:sans-serif;margin: 0 0 15px; font-size: 26px; font-weight: 500; line-height: 1.15;  letter-spacing: -.3px; color: #4a4a4a">Entrevues avec des donateurs</h3>
								<p style="font-family:sans-serif;color: #4e4e4e;letter-spacing: 1px;font-size: 18px !important; margin: 0 0 10px;">Vous recevrez des informations à lire et un questionnaire sur la santé et le mode de vie à remplir. Vous aurez ensuite une entrevue avec un professionnel de la santé qualifié pour déterminer si vous êtes admissible à faire un don. Le but de l'entrevue est de s'assurer qu'il est sécuritaire pour vous de faire un don et sans danger pour un patient de recevoir votre sang. Toutes les informations fournies par vous seront traitées dans la plus stricte confidentialité. Il y a plusieurs raisons pour lesquelles vous pourriez ne pas être éligible pour faire un don et si vous n'êtes pas éligible, la raison de ceci vous sera entièrement expliquée et vous serez informé quand vous pourrez retourner faire un don. Bien que nous comprenions que cela puisse être décevant pour les donneurs qui sont incapables de faire un don un jour donné, nous encourageons tous les donneurs à revenir pour donner du sang lorsque nous leur notifions qu'ils sont à nouveau éligibles, pour nous aider à maintenir l'approvisionnement en sang en centre.</p>
								<h3 style="font-family:sans-serif;margin: 0 0 15px; font-size: 26px; font-weight: 500; line-height: 1.15;  letter-spacing: -.3px; color: #4a4a4a">Test d'Hémoglobine</h3>
								<p style="font-family:sans-serif;color: #4e4e4e;letter-spacing: 1px;font-size: 18px !important; margin: 0 0 10px;">Si vous êtes admissible à faire un don, votre hémoglobine sera testée. Ce test est effectué sur un échantillon capillaire, c'est-à-dire une petite goutte de sang prélevée sur votre doigt.</p>
								<h3 style="font-family:sans-serif;margin: 0 0 15px; font-size: 26px; font-weight: 500; line-height: 1.15;  letter-spacing: -.3px; color: #4a4a4a">Don du sang</h3>
								<p style="font-family:sans-serif;color: #4e4e4e;letter-spacing: 1px;font-size: 18px !important; margin: 0 0 10px;">Une aiguille attachée à une poche de sang est insérée dans l'une des veines de votre avant-bras. Votre don est collecté dans ce pack. Des échantillons de sang sont recueillis à partir de ce paquet pendant le don et ceux-ci sont testés dans le laboratoire après le don. 470 ml de sang sont prélevés pendant le don et cela prend environ 8 minutes. Vous serez surveillé de près par un membre du personnel pendant cette période.</p>

								<h3 style="font-family:sans-serif;margin: 0 0 15px; font-size: 26px; font-weight: 500; line-height: 1.15;  letter-spacing: -.3px; color: #4a4a4a">Après le don</h3>
								<p style="font-family:sans-serif;color: #4e4e4e;letter-spacing: 1px;font-size: 18px !important; margin: 0 0 10px;">Nous vous conseillons de rester dans la clinique de dons pendant au moins 15 minutes après le don. Ce temps est passé dans la cantine où vous recevrez des rafraîchissements. Il est important de boire des fluides froids après le don afin de vous réhydrater.</p>
							
								</div>
						</div>
					</div>
			</div>
				
		</div>
	</section>
@endsection

@section('scripts')
    <script>
        $( document ).ready(function() {
            $('nav li.active').removeClass('active');
            $('#nvArticles').addClass('active');
        });
    </script>
@endsection