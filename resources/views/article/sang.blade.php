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
                  active level-2 first current"><a href="{{url('/sang')}}">Sang</a></li>
  <li class="active level-2 "><a class=" currentnavsub" href="{{url('/groupeSang')}}">groupe Sanguin</a></li>
 
</ul>
</div>
 
                 </aside>
								</div>
						
					</div>
					<div class="col-md-9 two-col-padding">
						<div class="fh5co-text">
								<h1 style="font-family:sans-serif; font-weight: 700;font-size: 36px;margin-top: 15px;margin-bottom: 40px;color: #ff3332">Le Sang
								</h1>
								<h3 style="font-family:sans-serif;margin: 0 0 15px; font-size: 26px; font-weight: 500; line-height: 1.15;  letter-spacing: -.3px; color: #4a4a4a">qu'est ce que le sang ?
								</h3>
								<p style="font-family:sans-serif;color: #4e4e4e;letter-spacing: 1px;font-size: 18px !important; margin: 0 0 10px;"> Le sang est un liquide biologique vital qui circule continuellement dans les vaisseaux sanguins et le cœur, notamment grâce à la pompe cardiaque. Il est composé d'un fluide aqueux, le plasma, et de milliards de cellules, principalement les globules rouges, qui lui donnent la couleur. Ce liquide transporte le dioxygène (O2) et les éléments nutritifs nécessaires aux processus vitaux de tous les tissus du corps, ainsi que les déchets, tels que le dioxyde de carbone (CO2) ou les déchets azotés, vers les sites d'évacuation (rênes, poumons, foie, intestins). Il permet également d'acheminer les cellules et les molécules du système vers les tissus, et de diffuser les hormones dans tout l'organisme. Chez l'adulte, c'est la moelle osseuse qui produit les cellules sanguines au cours d'un processus appelé l'hématopoïèse. Hors de la moelle, le sang est dit périphérique.</p>
								<h3 style="font-family:sans-serif;margin: 0 0 15px; font-size: 26px; font-weight: 500; line-height: 1.15;  letter-spacing: -.3px; color: #4a4a4a">Globules rouges : les transporteurs de l’oxygène</h3>
								<p style="font-family:sans-serif;color: #4e4e4e;letter-spacing: 1px;font-size: 18px !important; margin: 0 0 10px;">Les globules rouges transportent l’oxygène des poumons vers les tissus et captent en retour le gaz carbonique afin de l’évacuer lors de l’expiration. Ce sont les cellules les plus nombreuses dans le plasma : de l’ordre de 5 millions par mm3 de sang. Egalement appelées érythrocytes ou hématies, ces cellules contiennent une protéine, l’hémoglobine, capable de fixer l’oxygène et qui donne au sang sa couleur rouge. Leur membrane est hérissée de protéines, les antigènes, qui déterminent l’appartenance aux différents groupes sanguins. Un manque de globules rouges – on parle alors d'anémie – entraîne une forte fatigue. La transfusion de globules rouges peut être nécessaire lors d’une grave anémie ou d'une forte hémorragie.</p>
								<h3 style="font-family:sans-serif;margin: 0 0 15px; font-size: 26px; font-weight: 500; line-height: 1.15;  letter-spacing: -.3px; color: #4a4a4a">Globules blancs : les spécialistes de la défense immunitaire</h3>
								<p style="font-family:sans-serif;color: #4e4e4e;letter-spacing: 1px;font-size: 18px !important; margin: 0 0 10px;">Les globules blancs (ou leucocytes) jouent un rôle capital dans la défense de l'organisme contre les agressions extérieures (bactéries, virus, parasites…). On en dénombre entre 4 000 et 10 000 par mm3 de sang. Lorsqu’un agent pathogène envahit l’organisme, certains globules blancs le détectent et forment contre lui des anticorps spécifiques. A la suite d’un don de sang, les globules blancs sont filtrés : on parle alors de déleucocytation. En effet, ceux-ci pourraient entraîner des effets indésirables chez le receveur (allo-immunisation anti-HLA, réaction de frissons-hyperthermie…)</p>
								<h3 style="font-family:sans-serif;margin: 0 0 15px; font-size: 26px; font-weight: 500; line-height: 1.15;  letter-spacing: -.3px; color: #4a4a4a">Plaquettes : guérir les blessures et les hémorragies</h3>
								<p style="font-family:sans-serif;color: #4e4e4e;letter-spacing: 1px;font-size: 18px !important; margin: 0 0 10px;">Les plaquettes permettent d’arrêter les saignements, de prévenir ou de stopper les hémorragies. On en compte de 150 000 à 400 000 par mm3 de sang. En cas de rupture de la paroi d’un vaisseau, ces minuscules cellules se collent dessus et colmatent la brèche. Ensuite, différentes protéines du plasma vont renforcer ce « bouchon » grâce au processus de coagulation. La leucémie ou un traitement par chimiothérapie peuvent entraîner un déficit en plaquettes. La transfusion de plaquettes peut également être nécessaire lors de certaines interventions chirurgicales lourdes.</p>

								<h3 style="font-family:sans-serif;margin: 0 0 15px; font-size: 26px; font-weight: 500; line-height: 1.15;  letter-spacing: -.3px; color: #4a4a4a">Plasma : le liquide de communication de l’organisme</h3>
								<p style="font-family:sans-serif;color: #4e4e4e;letter-spacing: 1px;font-size: 18px !important; margin: 0 0 10px;">Le plasma est la partie liquide du sang. Composé à 90 % d’eau salée, il permet aux globules rouges et aux plaquettes de circuler dans le système vasculaire. Il apporte également les substances nutritives aux tissus, dont il recueille en retour les déchets pour les acheminer vers les organes d’élimination. Le plasma contient plus d’une centaine de protéines. L’albumine, qui représente à elle seule 60 % des protéines du sang, maintient le volume de fluide et l’hydratation de l’organisme. Elle transporte également des hormones et d’autres molécules. Les immunoglobulines sont quant à elles indispensables dans la lutte contre les agents infectieux. Elles permettent de prévenir et de lutter contre des maladies telles que le tétanos, les hépatites ou la rubéole. Le plasma contient également des facteurs de coagulation dont les facteurs anti-hémophiliques et des facteurs contre les thromboses. Un déficit héréditaire de ces protéines peut provoquer des hémorragies graves, comme chez les hémophiles. Le plasma, transfusé ou utilisé sous forme de médicaments dérivés du sang, permet de soigner des malades souffrant d’hémorragies, de troubles de la coagulation ou de déficit immunitaire grave. L’albumine est également indiquée en cas d'insuffisance rénale et hépatique.</p>
							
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