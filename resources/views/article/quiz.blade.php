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
 <li class="active level-2 first "><a href="{{url('/QuestionCanIGive')}}">Pré-Questionnaire</a></li>
 <li class="active level-2 first current "><a href="{{url('/quiz')}}">Quiz</a></li>
 
</ul>
</div>
 
                 </aside>
								</div>
						
					</div>
					<div class="col-md-9 two-col-padding">
						<div class="fh5co-text">
								<h1 style="font-family:sans-serif; font-weight: 700;font-size: 36px;margin-top: 15px;margin-bottom: 40px;color: #ff3332">QUIZ
								</h1>
								<h3 style="font-family:sans-serif;margin: 0 0 15px; font-size: 26px; font-weight: 500; line-height: 1.15;  letter-spacing: -.3px; color: #4a4a4a">Avant de vous rendre dans l’un de nos sites ou collectes et si vous avez entre 18 et 70 ans, répondez à ces quelques questions pour savoir si vous pouvez donner votre sang.
								</h3>
								<div class="pall">
									
									<h3>Êtes-vous agé plus de 18 ans?</h3>
									<div class="pallet">
										<h1>1</h1>
									</div>
								<form action="" class="form form-pallet">
								 <label class="container1" style="color: black;">oui
								  <input class="btn1"  type="radio" name="qu1">
								  <span class="checkmark1"></span>
								</label>
								<label class="container1" style="color: black;">non
								  <input class="btn2" type="radio" name="qu1">
								  <span class="checkmark1"></span>
								</label>

								<p class="p para1">Vous ne pouvez pas faire de don en ce moment. Cependant, nous serions ravis de vous voir quand vous aurez 18 ans.</p>
								</form>
								</div>

                                <div class="pall">
								<h3>Avez-vous moins de 65 ans?</h3>
								<div class="pallet">
									<h1>2</h1>
								</div>
								<form action="" class="form form-pallet">
								<label class="container1" style="color: black;">oui
								  <input class="btn3"  type="radio" name="qu2">
								  <span class="checkmark1"></span>
								</label>
								<label class="container1" style="color: black;">non
								  <input class="btn4" type="radio" name="qu2">
								  <span class="checkmark1"></span>
								</label>
								<p class="p para2">Si vous n'avez jamais donné de sang auparavant, vous ne pouvez pas faire un don. Toutefois si vous avez entre 65 et 69 ans et que vous avez donné du sang au cours des 10 dernières années, vous pouvez donner du sang. Si vous avez 70 ans ou plus et que vous avez donné du sang au cours des 2 dernières années et que vous avez un certificat d'aptitude de votre médecin généraliste, vous pouvez donner du sang. Le certificat est valide pour 12 mois à compter de la date d'émission.</p>
								</form>
								
								</div>
                                 <div class="pall">
								<h3>Pesez-vous plus de 50 kg ou moin de 130 kg?</h3>
								<div class="pallet">
									<h1>3</h1>
								</div>
								<form action="" class="form form-pallet">
								<label class="container1" style="color: black;">oui
								  <input  class="btn5" type="radio" name="qu3">
								  <span class="checkmark1"></span>
								</label>
								<label class="container1" style="color: black;">non
								  <input class="btn6" type="radio" name="qu3">
								  <span class="checkmark1"></span>
								</label>
								<p class="p para3">Vous devez peser plus de 50 kg car ce poids minimum garantit votre sécurité.</p>
							</form>
							</div>

							<div class="pall">
									
							<h3>Aujourd'hui ou au cours des 2 dernières semaines, avez-vous eu une maladie ou une blessure, par ex. une toux, un rhume, un mal de gorge, des vomissements, de la diarrhée ou une plaie ouverte?</h3>
									<div class="pallet">
									<h1>4</h1>
									</div>
								<form action="" class="form form-pallet">
								 <label class="container1" style="color: black;">oui
								  <input class="btn7"  type="radio" name="qu4">
								  <span class="checkmark1"></span>
								</label>
								<label class="container1" style="color: black;">non
								  <input class="btn8" type="radio" name="qu4">
								  <span class="checkmark1"></span>
								</label>
								<p class="p para4">Il faut attendre 15 jours après la disparition des symptômes pour donner son sang.</p>
								</form>
								
								</div>

								<div class="pall">
									
									<h3>Pour femme; êtes-vous enceinte ou avez-vous été enceinte au cours des 12 derniers mois?</h3>
									<div class="pallet">
										<h1>5</h1>
									</div>
								<form action="" class="form form-pallet">
								 <label class="container1" style="color: black;">oui
								  <input class="btn9"  type="radio" name="qu5">
								  <span class="checkmark1"></span>
								</label>
								<label class="container1" style="color: black;">non
								  <input class="btn10" type="radio" name="qu5">
								  <span class="checkmark1"></span>
								</label>
								<p class="p para5">Pour éviter tout risque de carence, vous ne pouvez pas donner si vous êtes enceinte. Et vous devez attendre 6 mois après l’accouchement.</p>
								</form>
								
								</div>
								<div class="pall">
									
									<h3>Pour femme; avez-vous plus de 26 ans?</h3>
									<div class="pallet">
										<h1>6</h1>
									</div>
								<form action="" class="form form-pallet">
								 <label class="container1" style="color: black;">oui
								  <input class="btn11"  type="radio" name="qu6">
								  <span class="checkmark1"></span>
								</label>
								<label class="container1" style="color: black;">non
								  <input class="btn12" type="radio" name="qu6">
								  <span class="checkmark1"></span>
								</label>
								<p class="p para6">Si vous êtes une femme de moins de 26 ans et que vous mesurez moins de 168 cm de hauteur et moins de 65 kg, votre taille et votre poids devront être évalués pour établir votre admissibilité à faire un don.</p>
								</form>
								
								</div>
								<div class="pall">
									
								<h3>Avez-vous déjà eu une infection transmise sexuellement (ITS)?</h3>
									<div class="pallet">
										<h1>7</h1>
									</div>
								<form action="" class="form form-pallet">
								 <label class="container1" style="color: black;">oui
								  <input class="btn13"  type="radio" name="qu7">
								  <span class="checkmark1"></span>
								</label>
								<label class="container1" style="color: black;">no
								  <input class="btn14" type="radio" name="qu7">
								  <span class="checkmark1"></span>
								</label>
								<p class="p para7">Vous ne pouvez pas donner si vous avez eu une relation sexuelle, même protégée, avec plus d’un partenaire au cours des 4 derniers mois.</p>
								</form>
								
								</div>
								<div class="pall">
									
									<h3>Avez-vous déjà eu une transfusion sanguine?</h3>
									<div class="pallet">
										<h1>8</h1>
									</div>
								<form action="" class="form form-pallet">
								 <label class="container1" style="color: black;">oui
								  <input class="btn15"  type="radio" name="qu8">
								  <span class="checkmark1"></span>
								</label>
								<label class="container1" style="color: black;">non
								  <input class="btn16" type="radio" name="qu8">
								  <span class="checkmark1"></span>
								</label>
								<p class="p para8">Par mesure de précaution, le don de sang n’est pas possible actuellement si vous avez reçu une transfusion sanguine ou une greffe. Attention, il ne faut pas confondre transfusion et perfusion.</p>
								</form>
								
								</div>
								<div class="pall">
									
									<h3>Avez-vous une anémie ou un manque de fer ? </h3>
									<div class="pallet">
										<h1>9</h1>
									</div>
								<form action="" class="form form-pallet">
								 <label class="container1" style="color: black;">oui
								  <input class="btn17"  type="radio" name="qu9">
								  <span class="checkmark1"></span>
								</label>
								<label class="container1" style="color: black;">non
								  <input class="btn18" type="radio" name="qu9">
								  <span class="checkmark1"></span>
								</label>
								<p class="p para9">Si vous souffrez d’anémie, vous devez attendre que votre taux d’hémoglobine revienne à la normale pour donner votre sang.</p>
								
								</form>
								</div>
								<div class="pall">
									
									<h3>Avez-vous eu des soins dentaires depuis moins de 24 heures (carie, détartrage), un traitement de racine ou une extraction dentaire depuis moins d’une semaine ? </h3>
									<div class="pallet">
										<h1>10</h1>
									</div>
								<form action="" class="form form-pallet">
								 <label class="container1" style="color: black;">oui
								  <input class="btn19"  type="radio" name="qu9">
								  <span class="checkmark1"></span>
								</label>
								<label class="container1" style="color: black;">non
								  <input class="btn20" type="radio" name="qu9">
								  <span class="checkmark1"></span>
								</label>
								<p class="p para10">Le don de sang est possible un jour après un détartrage ou le traitement d’une carie et une semaine après une extraction dentaire.</p>
								
								</form>
								</div>
								<div class="pall">
									
									<h3>Avez-vous eu un piercing (boucle d’oreille compris) ou un tatouage dans les 4 derniers mois ? </h3>
									<div class="pallet">
										<h1>11</h1>
									</div>
								<form action="" class="form form-pallet">
								 <label class="container1" style="color: black;">oui
								  <input class="btn21"  type="radio" name="qu9">
								  <span class="checkmark1"></span>
								</label>
								<label class="container1" style="color: black;">non
								  <input class="btn22" type="radio" name="qu9">
								  <span class="checkmark1"></span>
								</label>
								<p class="p para11">Pour éviter tout risque d’infection lié à une mauvaise stérilisation du matériel, vous devez attendre 4 mois après un piercing ou un tatouage pour donner votre sang.</p>
								
								</form>
								</div>
								<div class="pall">
									
									<h3>Avez-vous eu récemment des douleurs cardiaques après un effort ?</h3>
									<div class="pallet">
										<h1>12</h1>
									</div>
								<form action="" class="form form-pallet">
								 <label class="container1" style="color: black;">oui
								  <input class="btn23"  type="radio" name="qu9">
								  <span class="checkmark1"></span>
								</label>
								<label class="container1" style="color: black;">non
								  <input class="btn24" type="radio" name="qu9">
								  <span class="checkmark1"></span>
								</label>
								<p class="p para12">Pour garantir la sécurité du donneur, le don de sang n’est pas possible quand on a des problèmes cardiaques ou que l’on a été victime d’un AVC.</p>
								
								</form>
								</div>

								<div class="pall">
									
									<h3>Avez-vous déjà pris des drogues par voie intraveineuse ?</h3>
									<div class="pallet">
										<h1>13</h1>
									</div>
								<form action="" class="form form-pallet">
								 <label class="container1" style="color: black;">oui
								  <input class="btn25"  type="radio" name="qu9">
								  <span class="checkmark1"></span>
								</label>
								<label class="container1" style="color: black;">non
								  <input class="btn26" type="radio" name="qu9">
								  <span class="checkmark1"></span>
								</label>
								<p class="p para13">Tout antécédent d'injection de produits stupéfiants par voie intraveineuse, même remontant à plusieurs années, constitue une contre-indication permanente au don de sang.</p>
								
								</form>
								</div>

								<div class="pall">
									
									<h3>Prenez-vous actuellement des médicaments? Cela comprend les analgésiques prescrits ou en vente libre, l'aspirine, les anti-inflammatoires et les crèmes, les gels ou les gouttes.</h3>
									<div class="pallet">
										<h1>14</h1>
									</div>
								<form action="" class="form form-pallet">
								 <label class="container1" style="color: black;">oui
								  <input class="btn27"  type="radio" name="qu9">
								  <span class="checkmark1"></span>
								</label>
								<label class="container1" style="color: black;">non
								  <input class="btn28" type="radio" name="qu9">
								  <span class="checkmark1"></span>
								</label>
								<p class="p para14">Certains médicaments peuvent être nocifs pour un patient recevant une transfusion sanguine. Vous ne pourrez peut-être pas faire un don si vous prenez des médicaments pour traiter une maladie ou une infection. En général, vous devez être complètement guéri d'une maladie ou d'une infection et avoir terminé le traitement avant de faire un don. Certaines conditions médicales exigent l'utilisation à long terme de médicaments.</p>
								
								</form>
								</div>
								<!-- Button trigger modal -->
<button type="button" class="btn btn-primary btnTest" data-toggle="modal" data-target="#exampleModal" >
  tester
</button>

<!-- Modal -->
<div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Modal title</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        
			<div class="alert alert-success good">
				<h4>Félicitation le test a été avec succès</h4>
			</div>
			<div class="alert alert-danger bad">
				<h4>Dommage, Vous ne pouvez pas donner votre sang</h4>
			</div>
		
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Quiter</button>
        <a href="{{url('/SearchCenter')}}" class="btn btn-primary rend" >Prendre rendez-vous</a>
      </div>
    </div>
  </div>
</div>
								
							
								</div>
						</div>
					</div>
			</div>
				
		</div>
	</section>
	
@endsection


@section('javascript')
<script>
$(document).ready(function(){
	 $("p").hide();
    $(".btn1").click(function(){
        $(".para1").hide();
    });
    $(".btn2").click(function(){
        $(".para1").show();
    });
     $(".btn3").click(function(){
        $(".para2").hide();
    });
    $(".btn4").click(function(){
        $(".para2").show();
    });
     $(".btn5").click(function(){
        $(".para3").hide();
    });
    $(".btn6").click(function(){
        $(".para3").show();
    });
     $(".btn7").click(function(){
        $(".para4").show();
    });
    $(".btn8").click(function(){
        $(".para4").hide();
    });
     $(".btn9").click(function(){
        $(".para5").show();
    });
    $(".btn10").click(function(){
        $(".para5").hide();
    });
     $(".btn11").click(function(){
        $(".para6").hide();
    });
    $(".btn12").click(function(){
        $(".para6").show();
    });
     $(".btn13").click(function(){
        $(".para7").show();
    });
    $(".btn14").click(function(){
        $(".para7").hide();
    });
     $(".btn15").click(function(){
        $(".para8").show();
    });
    $(".btn16").click(function(){
        $(".para8").hide();
    });
     $(".btn17").click(function(){
        $(".para9").show();
    });
    $(".btn18").click(function(){
        $(".para9").hide();
    });
     $(".btn19").click(function(){
        $(".para10").show();
    });
    $(".btn20").click(function(){
        $(".para10").hide();
    });
     $(".btn21").click(function(){
        $(".para11").show();
    });
    $(".btn22").click(function(){
        $(".para11").hide();
    });
     $(".btn23").click(function(){
        $(".para12").show();
    });
    $(".btn24").click(function(){
        $(".para12").hide();
    });
     $(".btn25").click(function(){
        $(".para13").show();
        //  $(".bad").show();
        // $(".good").hide();
    });
    $(".btn26").click(function(){
        $(".para13").hide();
        // $(".good").show(); 
        // $(".bad").hide();
    });
     $(".btn27").click(function(){
        $(".para14").show();
        // $(".bad").show();
        // $(".good").hide();
    });
    $(".btn28").click(function(){
        $(".para14").hide();
        //  $(".good").show(); 
        // $(".bad").hide();
    });
    $(".btnTest").click(function () {
	    if ($(".btn27").is(":checked") || $(".btn25").is(":checked") || $(".btn25").is(":checked") || $(".btn2").is(":checked") || $(".btn4").is(":checked") || $(".btn6").is(":checked") || $(".btn7").is(":checked") || $(".btn9").is(":checked") || $(".btn12").is(":checked") || $(".btn13").is(":checked") || $(".btn15").is(":checked") || $(".btn17").is(":checked") || $(".btn19").is(":checked")|| $(".btn21").is(":checked")|| $(".btn23").is(":checked")) {
	        $(".good").hide(); 
	        $(".bad").show();
	        $(".rend").css("display","none");
	            document.getElementById("rend").disabled = true;

		}
		else
		{
			$(".good").show(); 
	        $(".bad").hide();
	        $(".rend").css("display","");
		}
	});
    // if( $(".btn25 || .btn27").click(function(){
    //      $(".bad").show();
    //     $(".good").hide();
    // }));
    // 	else if( $(".btn26 || .btn28").click(function(){
       
    //     $(".good").show(); 
    //     $(".bad").hide();
    // }));
    		/*else if( $(".btn27").click(function(){
       
        $(".bad").show();
        $(".good").hide();
    }));
    			else if( $(".btn28").click(function(){
       
         $(".good").show(); 
        $(".bad").hide();
    }));*/
    
    //pour le modal//
    /*
    $(".btn25").click(function(){
        $(".bad").show();
        $(".good").hide();
    });
    $(".btn26").click(function(){
        $(".good").show(); 
        $(".bad").hide();
    });
     $(".btn27").click(function(){
        $(".bad").show();
        $(".good").hide();
    });
    $(".btn28").click(function(){
        $(".good").show(); 
        $(".bad").hide();
    });*/
});
$('#myModal').on('shown.bs.modal', function () {
  $('#myInput').trigger('focus');
 
});

</script> 
<!-- <script>

	$(document).ready(function () {                            
	    $(".btn23").change(function () {
	        if ($(".btn23").is(":checked")) {
	            $('.bad').show();
	            $('.para12').hide();
	        }
	        else if ($(".btn25").is(":checked")) {
	            $('.bad').show();
	        }
	        else 
	            $('.para14').show();
	    });        
	});



	$('#myModal').on('shown.bs.modal', function () {
	  $('#myInput').trigger('focus');
	});
</script> -->
@endsection









