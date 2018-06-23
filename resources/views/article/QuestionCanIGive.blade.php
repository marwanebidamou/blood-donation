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
 <li class="active level-2 first current "><a href="{{url('/QuestionCanIGive')}}">Pré Questionnaire</a></li>
 <li class="active level-2 "><a class=" currentnavsub" href="{{url('/quiz')}}">Quiz</a></li>
</ul>
</div>
 
                 </aside>
								</div>
						
					</div>
					<div class="col-md-9 two-col-padding">
						<div class="fh5co-text">
								<h1 style="font-family:sans-serif; font-weight: 700;font-size: 36px;margin-top: 15px;margin-bottom: 40px;color: #ff3332">Pré Questionnaire
								</h1>
								<h3 style="font-family:sans-serif;margin: 0 0 15px; font-size: 26px; font-weight: 500; line-height: 1.15;  letter-spacing: -.3px; color: #4a4a4a">Puis-je faire un don si je me sens malade, si j'ai une toux thoracique, un bouton de fièvre ou si je suis enrhumé?
								</h3>
								<p style="font-family:sans-serif;color: #4e4e4e;letter-spacing: 1px;font-size: 18px !important; margin: 0 0 10px;">Si vous vous sentez mal à l'aise avec l'une de ces choses, il vaut mieux attendre que vous vous sentiez mieux avantde donner du sang.</p>
								<h3 style="font-family:sans-serif;margin: 0 0 15px; font-size: 26px; font-weight: 500; line-height: 1.15;  letter-spacing: -.3px; color: #4a4a4a">Puis-je donner du sang si je prends des antibiotiques ou si j'ai une infection?</h3>
								<p style="font-family:sans-serif;color: #4e4e4e;letter-spacing: 1px;font-size: 18px !important; margin: 0 0 10px;">Vous devez être complètement guéri ou guéri de toute infection pendant au moins 14 jours avant de donner du sang. Si vous prenez des antibiotiques, vous devrez peut-être attendre un certain temps après votre dernier comprimé.</p>
								<h3 style="font-family:sans-serif;margin: 0 0 15px; font-size: 26px; font-weight: 500; line-height: 1.15;  letter-spacing: -.3px; color: #4a4a4a">Puis-je faire un don si je suis enceinte ou si j'ai récemment été enceinte?</h3>
								<p style="font-family:sans-serif;color: #4e4e4e;letter-spacing: 1px;font-size: 18px !important; margin: 0 0 10px;">Pendant votre grossesse, vous n'êtes pas capable de donner du sang. Si vous avez reçu une transfusion sanguine pendant votre grossesse ou à l'accouchement, vous ne pourrez pas devenir un donneur de sang.</p>
								<h3 style="font-family:sans-serif;margin: 0 0 15px; font-size: 26px; font-weight: 500; line-height: 1.15;  letter-spacing: -.3px; color: #4a4a4a">Puis-je donner du sang si je reçois un traitement médical ou si je prends des médicaments?</h3>
								<p style="font-family:sans-serif;color: #4e4e4e;letter-spacing: 1px;font-size: 18px !important; margin: 0 0 10px;">il faut vérifier si vous pouvez faire un don. Que vous puissiez ou non faire un don dépendra du médicament que vous recevez ainsique de l'état pour lequel vous êtes traité.</p>
								<h3  style="font-family:sans-serif;margin: 0 0 15px; font-size: 26px; font-weight: 500; line-height: 1.15;  letter-spacing: -.3px; color: #4a4a4a">Puis-je donner du sang si j'ai été chez le dentiste ou si j'ai reçu un traitement dentaire?</h3>
								<p style="font-family:sans-serif;color: #4e4e4e;letter-spacing: 1px;font-size: 18px !important; margin: 0 0 10px;"> Les remplissages et les vérifications simples sont généralement ok après 24 heures. Cependant, certains traitements entraînerontun report plus long.</p>
								<h3 style="font-family:sans-serif;margin: 0 0 15px; font-size: 26px; font-weight: 500; line-height: 1.15;  letter-spacing: -.3px; color: #4a4a4a">Puis-je faire un don si j'ai un tatouage ou un piercing?</h3>
								<p style="font-family:sans-serif;color: #4e4e4e;letter-spacing: 1px;font-size: 18px !important; margin: 0 0 10px;">Si vous l'avez fait récemment, vous devrez peut-être attendre avant de pouvoir faire un nouveau don.</p>
								<h3 style="font-family:sans-serif;margin: 0 0 15px; font-size: 26px; font-weight: 500; line-height: 1.15;  letter-spacing: -.3px; color: #4a4a4a">puis-je faire un don si j'ai subi une chirurgie majeure ?</h3>
								<p style="font-family:sans-serif;color: #4e4e4e;letter-spacing: 1px;font-size: 18px !important; margin: 0 0 10px;">si vous devenez de subir une chirurgie majeure il vaut mieux attendre en moins 6 mois jusqu'a vous vous sentiez mieux avantde donner du sang.</p>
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