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
 <li class="active level-2 first current "><a href="{{url('/beforeDonation')}}">Avant Donation</a></li>
 <li class="active level-2 "><a class=" currentnavsub" href="{{url('/duringDonation')}}">Durant Donation</a></li>
 <li class="active level-2 first "><a href="{{url('/afterDonation')}}">Après Donation</a></li>
 
</ul>
</div>
 
                 </aside>
								</div>
						
					</div>
					<div class="col-md-9 two-col-padding">
						<div class="fh5co-text">
								<h1 style="font-family:sans-serif; font-weight: 700;font-size: 36px;margin-top: 15px;margin-bottom: 40px;color: #ff3332">Avant donation
								</h1>
								<h3 style="font-family:sans-serif;margin: 0 0 15px; font-size: 26px; font-weight: 500; line-height: 1.15;  letter-spacing: -.3px; color: #4a4a4a">Réduisez votre risque d'évanouissement
								</h3>
								<p style="font-family:sans-serif;color: #4e4e4e;letter-spacing: 1px;font-size: 18px !important; margin: 0 0 10px;"> Il faut boire beaucoup de liquides froids et non alcoolisés dans les 24 heures avant de faire un don et de manger des aliments salés et / ou des collations salées la veille du don réduira grandement le risque d'évanouissement pendant ou après le don. De plus, assurez-vous de manger quelque chose de substantiel dans les 3 heures précédant votre don.</p>
								<h3 style="font-family:sans-serif;margin: 0 0 15px; font-size: 26px; font-weight: 500; line-height: 1.15;  letter-spacing: -.3px; color: #4a4a4a">Evitez les exercices</h3>
								<p style="font-family:sans-serif;color: #4e4e4e;letter-spacing: 1px;font-size: 18px !important; margin: 0 0 10px;">Évitez de faire des exercices vigoureux ou de soulever des objets lourds le jour de votre don - avant et après avoir donné du sang. Garder votre corps dans un état reposé est important pour lui donner une chance de reconstituer les fluides perdus pendant le don, ce qui vous aidera à éviter de vous sentir étourdi et de vous garder bien. Un exercice léger comme la marche est bien, mais assurez-vous que vous êtes complètement récupéré et hydraté avant votre don.</p>
								<h3 style="font-family:sans-serif;margin: 0 0 15px; font-size: 26px; font-weight: 500; line-height: 1.15;  letter-spacing: -.3px; color: #4a4a4a">Porter les vêtement approprié</h3>
								<p style="font-family:sans-serif;color: #4e4e4e;letter-spacing: 1px;font-size: 18px !important; margin: 0 0 10px;">Nous aurons besoin de retrousser votre manche lorsque vous donnez du sang pour permettre un accès facile à vos veines. Pour vous assurer que vous êtes à l'aise, portez des vêtements avec des manches amples.</p>
								<h3 style="font-family:sans-serif;margin: 0 0 15px; font-size: 26px; font-weight: 500; line-height: 1.15;  letter-spacing: -.3px; color: #4a4a4a">Le sommeil</h3>
								<p style="font-family:sans-serif;color: #4e4e4e;letter-spacing: 1px;font-size: 18px !important; margin: 0 0 10px;">Nous vous recommandons de dormir une nuit complète de 7 à 9 heures la nuit précédant votre don. Cela vous aidera à vous sentir plus alerte lorsque vous donnerez du sang, ce qui réduira le risque de malaise.</p>
							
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