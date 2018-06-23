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
 <li class="active level-2 "><a class=" currentnavsub" href="{{url('/duringDonation')}}">Durant Donation</a></li>
 <li class="active level-2 first current "><a href="{{url('/afterDonation')}}">Après Donation</a></li>
 
</ul>
</div>
 
                 </aside>
								</div>
						
					</div>
					<div class="col-md-9 two-col-padding">
						<div class="fh5co-text">
								<h1 style="font-family:sans-serif; font-weight: 700;font-size: 36px;margin-top: 15px;margin-bottom: 40px;color: #ff3332">Après donation
								</h1>
								<h3 style="font-family:sans-serif;margin: 0 0 15px; font-size: 26px; font-weight: 500; line-height: 1.15;  letter-spacing: -.3px; color: #4a4a4a">Que faire après avoir donné du sang?
								</h3>
								<p style="font-family:sans-serif;color: #4e4e4e;letter-spacing: 1px;font-size: 18px !important; margin: 0 0 10px;"> Pour vous aider à rester bien après que vous ayez donné du sang, nous vous conseillons de Gardez le pansement sous pression sur votre bras pendant environ 30 minutes après l'administration de sang et le plâtre pendant 6 heures.Se reposer pendant une courte période après avoir donné du sang.Manger et boire - vous serez encouragé à avoir au moins 2 verres et une collation avant de partir et évitez d'utiliser le bras de donation pour transporter quelque chose de très lourd pour le reste de la journée. Evitez de prendre un bain chaud après avoir donné du sang. Si vous fumez, ne fumez pas pendant deux heures après le don, car l'inhalation de fumée stimule le sang qui va dans les poumons et provoque une sensation de vertige et de lézard etne faites pas d'exercice pénible ou stressant pendant 24 heures et bien sur vous pouvait Faire votre activité habituelle après le don, tout en évitant un effort physique excessif.</p>

								<h3 style="font-family:sans-serif;margin: 0 0 15px; font-size: 26px; font-weight: 500; line-height: 1.15;  letter-spacing: -.3px; color: #4a4a4a">vous sentez mal après avoir donné du sang?</h3>
								<p style="font-family:sans-serif;color: #4e4e4e;letter-spacing: 1px;font-size: 18px !important; margin: 0 0 10px;">Si vous vous sentez faible (léger ou étourdi, chaud, transpirant, tremblant, tremblant et nauséeux) allongez-vous immédiatement, et reposez-vous jusqu'à ce que vous vous sentiez mieux et buvez beaucoup de liquide. Eviter les chambres chaudes et les douches / bains chauds et éviter aussi un exercice vigoureux, et de rester debout pendant de longues périodes.</p>

								<h3 style="font-family:sans-serif;margin: 0 0 15px; font-size: 26px; font-weight: 500; line-height: 1.15;  letter-spacing: -.3px; color: #4a4a4a">avez-vous encore l'ecchymose après le don du sang ?</h3>
								<p style="font-family:sans-serif;color: #4e4e4e;letter-spacing: 1px;font-size: 18px !important; margin: 0 0 10px;">L'ecchymose peut sembler dramatique et certaines personnes peuvent trouver cela inquiétant, surtout si elle apparaît loin de la zone de don. Les ecchymoses sont généralement inoffensives et disparaissent avec le temps et il est normal qu'elles s'étalent avant de se faner. Si vous souffrez d'une ecchymose, les conseils suivants peuvent vous aider pendant les 36 premières heures après l'apparition de l'ecchymose: laisser le temps pour que l'ecchymose guérisse. Protégez l'ecchymose en évitant de soulever des objets lourds, par exemple à la salle de sport ou en faisant de gros achats, et seul un léger mouvement léger est recommandé. Après 36 heures, retournez à l'activité normale. Mettez de la glace mais ne le placer pas directement sur la peau mais sous un tissu.Faites de la Compression  en appuyant sur le point où l'aiguille a été insérée. Si c'est possible, levez votre bras au-dessus du niveau de votre cœur quand vous êtes au repos. Si vous avez besoin de soulager la douleur, prenez du paracétamol (selon les instructions du fabricant), mais évitez l'aspirine et l'ibuprofène pendant les premières 24 heures. Après 36 heures, le «bain de contraste» peut aider à réduire tout gonflement. Cela nécessite de mettre un chiffon froid sur la zone affectée pendant 10 minutes, puis un chiffon chaud pendant 10 minutes et de répéter ceci plusieurs fois, en terminant par un chiffon froid.
								</p>
							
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