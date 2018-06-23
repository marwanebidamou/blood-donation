<!DOCTYPE html>
<html>
<head>
	<title>Don &mdash; Sang</title>

	<!-- Map files -->
	<!-- <link rel="stylesheet" href="{{asset('assets/css/bootstrap.min.css')}}"/>
    <link rel="stylesheet" href="{{asset('assets/css/custom.css')}}"/> -->



	<!-- Login style  --> 
	<!-- <link rel="stylesheet" href="{{asset('assets/css/style0.css')}}"> -->
	<link rel="stylesheet" href="{{asset('assets/css/styleSign.css')}}">
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/normalize/5.0.0/normalize.min.css">
	<!-- Animate.css -->
	<link rel="stylesheet" href="{{asset('assets/css/animate.css')}}">
	<!-- Icomoon Icon Fonts-->
	<link rel="stylesheet" href="{{asset('assets/css/icomoon.css')}}">
	<!-- Simple Line Icons -->
	<link rel="stylesheet" href="{{asset('assets/css/simple-line-icons.css')}}">
	<!-- Magnific Popup  This for the video -->
	<link rel="stylesheet" href="{{asset('assets/css/magnific-popup.css')}}">
	<!-- Bootstrap  -->
	<link rel="stylesheet" href="{{asset('assets/css/bootstrap.css')}}">
	<link rel="stylesheet" href="{{asset('assets/css/bootstrap.min.css')}}">
	<link rel="stylesheet" type="text/css" href="{{asset('assets/css/MyStyle.css')}}">
	<!-- FontAwesome -->
	<link rel="stylesheet" type="text/css" href="{{asset('assets/font-awesome/css/font-awesome.css')}}">
	<link rel="stylesheet" id="theme-switch" href="{{asset('assets/css/style.css')}}">

	<!-- Custom Select -->
	<link href="{{ asset('plugins/bower_components/custom-select/custom-select.css')}}" rel="stylesheet" type="text/css" />
	<link href="{{ asset('plugins/bower_components/bootstrap-select/bootstrap-select.min.css')}}" rel="stylesheet" />

	<!-- Bootstrap Date Picker -->
	<link href="{{ asset('/plugins/bower_components/bootstrap-datepicker/bootstrap-datepicker.min.css')}}" rel="stylesheet" type="text/css" />

	<!-- Clock Picker -->
	<link href="{{ asset('/plugins/bower_components/clockpicker/dist/jquery-clockpicker.min.css')}}" rel="stylesheet" type="text/css" />

	<link rel="shortcut icon" href="{{asset('assets/images/img/heartIco.png')}}" />
	<meta name="csrf-token" content="{{ csrf_token() }}">

	<style>
		.popover{z-index:1151 !important;}

		.pac-container {
			background-color: #FFF;
			z-index: 1151;
			position: fixed;
			display: inline-block;
			float: left;
		}
		label{
			font-size: 18px !important;
		}
	</style>

@yield("styles")

<!-- Modernizr JS -->
	<script src="{{asset('assets/js/modernizr-2.6.2.min.js')}}"></script>
	<script type="text/javascript">
	    function myFunction(){
				$("#myModal").modal('show');
	    }


	    function initMap1() {
	        var uluru = {lat: 31.7478589, lng: -7.4158068};
	        var map = new google.maps.Map(document.getElementById('map1'), {
	          zoom: 4,
	          center: uluru
	        });
	        var marker = new google.maps.Marker({
	          position: uluru,
	          map: map
	        });
      	}

	    function HrefClick(lt,lg)
	    {
	    	var uluru = {lat: lt, lng: lg};
        	var map = new google.maps.Map(document.getElementById('map1'), {
		          zoom: 12,
		          center: uluru
		        });
	        var marker = new google.maps.Marker({
	          position: uluru,
	          map: map
	        });
	    }
	</script>
    <script async defer
    src="https://maps.googleapis.com/maps/api/js?key={{env('GOOGLE_MAPS_API')}}&libraries=places&callback=initMap1">
    </script>
</head>
<body>
	<header role="banner" id="fh5co-header">
		<div class="container">
			 <nav class="navbar navbar-default">
			    <div class="navbar-header">
			        <img src="{{asset('assets/images/img/heartIco.png')}}" style="float: inherit;padding-right: 7px;">
			        <!-- Mobile Toggle Menu Button -->
					<a href="#" class="js-fh5co-nav-toggle fh5co-nav-toggle" data-toggle="collapse" data-target="#navbar" aria-expanded="false" aria-controls="navbar"><i></i></a>
			        <a class="navbar-brand" href="{{url('/')}}">DonSang</a>
			    </div>
			    @if(Auth::check())
		        	@include('partials.menu2')
		        @endif
		        @if(!Auth::check())
		        	@include('partials.menu1')
		        @endif
			    </nav>
		</div>
	</header>
	<section id="Modale">
		<div id="myModal" class="modal fade">
			<div class="user-modal">
				<div class="user-modal-container" style="margin-top: 1%;">
					<ul class="switcher">
						<li><a href="#0">Se connecter</a></li>
						<li><a href="#0">Inscripion</a></li>
					</ul>
					
					<div id="login">
						<form class="form" method="POST" action="{{ route('login') }}">
							@csrf
							<p class="fieldset">
								<label class="image-replace email" for="signin-email">E-mail Address</label>
								<input class="full-width has-padding has-border" id="signin-email" name="email" type="email" placeholder="E-mail" value="{{ old('email') }}" required autofocus>
								<!-- <span class="error-message">An account with this email address does not exist!</span> -->

								@if ($errors->has('email'))
                                    <span class="invalid-feedback" id="connection_fail">
                                        <strong>{{ $errors->first('email') }}</strong>
                                    </span>
                                @endif
							</p>
							<p class="fieldset">
								<label class="image-replace password" for="signin-password">Password</label>
								<input class="full-width has-padding has-border" id="signin-password" type="password"  placeholder="Password" name="password" required>
								<a href="#0" class="hide-password">Show</a>
								<!-- <span class="error-message">Wrong password! Try again.</span> -->

								@if ($errors->has('password'))
                                    <span class="invalid-feedback">
                                        <strong>{{ $errors->first('password') }}</strong>
                                    </span>
                                @endif
							</p>

							<p class="fieldset">
								<input type="checkbox" id="remember-me" checked>
								<label for="remember-me">Reste connecté</label>
							</p>
							<p class="fieldset">
								<input class="full-width" type="submit" value="Connecter">
							</p>
							<h5 style="text-align: center;margin-top: 5%;font-weight: bold;">OU</h5>
							<!-- <div class="">
								<div class="row">
									<div class="col-md-12">
										<div class="col-md-6">
											<a href="#" class="btn btn-primary" style="width: 100%;"><i class="fa fa-facebook iconStyle fbp"></i></a>
										</div>
										<div class="col-md-6">
											<a href="#" class="btn btn-primary" style="width: 100%;"><i class="fa fa-google iconStyle ggl"></i></a>
										</div>

									</div>
								</div>
							</div> -->
							<p class="fieldset" style="margin-top: 6%;">
					            <div class="row" style="padding: 0px 15px;">
									<a class="btn" style="padding: 10.5px 0px;background-color: #3b5998;color: white;width: 100%;">
										<div class="col-md-8" style="margin-left: 14%;">
						                	<i class="fa fa-facebook iconStyle fbp"></i>  Connectez-vous avec Facebook
						            	</div>
					              	</a>
					            </div>
							</p>
							<p class="fieldset">
								<div class="row" style="padding: 0px 15px;">
									<a class="btn" style="padding: 10.5px 0px;background-color: #dd4b39;color: white;width: 100%;">
										<div class="col-md-8" style="margin-left: 14%;">
						                	<i class="fa fa-google iconStyle ggl"></i>&nbsp Connectez-vous avec Google
						            	</div>
					              	</a>
					            </div>
							</p>
						</form>
					</div>
					<div id="signup">
						<form class="form" action="{{ route('register') }}" method="POST" style="padding-top: 0.05%;padding-bottom: 5%;">
							{{csrf_field()}}
							<div class="form-group row">
								<label for="prenom" class="col-md-4 col-form-label text-md-right">{{ __('fields.prenom') }}</label>

								<div class="col-md-6">
									<input id="prenom" type="text" class="form-control{{ $errors->has('prenom') ? ' is-invalid' : '' }}" name="prenom" value="{{ old('prenom') }}" required autofocus>

									@if ($errors->has('prenom'))
										<span class="invalid-feedback">
                                        <strong>{{ $errors->first('prenom') }}</strong>
                                    </span>
									@endif
								</div>
							</div>
							<div class="form-group row">
								<label for="nom" class="col-md-4 col-form-label text-md-right">{{ __('fields.nom') }}</label>

								<div class="col-md-6">
									<input id="nom" type="text" class="form-control{{ $errors->has('nom') ? ' is-invalid' : '' }}" name="nom" value="{{ old('nom') }}" required>

									@if ($errors->has('nom'))
										<span class="invalid-feedback">
                                        <strong>{{ $errors->first('nom') }}</strong>
                                    </span>
									@endif
								</div>
							</div>

							<div class="form-group row">
								<label for="bdate" class="col-md-4 col-form-label text-md-right">{{ __('fields.date_naissance') }}</label>

								<div class="col-md-6">
									<input id="bdate" type="date" class="form-control{{ $errors->has('bdate') ? ' is-invalid' : '' }}" name="bdate" value="{{ old('bdate') }}" required>

									@if ($errors->has('bdate'))
										<span class="invalid-feedback">
                                        <strong>{{ $errors->first('bdate') }}</strong>
                                    </span>
									@endif
								</div>
							</div>
							<div class="form-group row">
								<label for="sexe" class="col-md-4 col-form-label text-md-right">Sexe</label>

								<div class="col-md-6">
									<label class="checkbox-inline"><input type="radio" name="sexe" value="M">Masculin</label>
									<label class="checkbox-inline"><input type="radio" name="sexe" value="F">Féminin</label>
								</div>
							</div>
							<div class="form-group row">
								<label for="email" class="col-md-4 col-form-label text-md-right">{{ __('fields.email') }}</label>

								<div class="col-md-6">
									<input id="email" type="email" class="form-control{{ $errors->has('email') ? ' is-invalid' : '' }}" name="email" value="{{ old('email') }}" required>

									@if ($errors->has('email'))
										<span class="invalid-feedback">
                                        <strong>{{ $errors->first('email') }}</strong>
                                    </span>
									@endif
								</div>
							</div>

							<div class="form-group row">
								<label for="password" class="col-md-4 col-form-label text-md-right">{{ __('fields.password') }}</label>

								<div class="col-md-6">
									<input id="password" type="password" class="form-control{{ $errors->has('password') ? ' is-invalid' : '' }}" name="password" required>

									@if ($errors->has('password'))
										<span class="invalid-feedback">
                                        <strong>{{ $errors->first('password') }}</strong>
                                    </span>
									@endif
								</div>
							</div>

							<div class="form-group row">
								<label for="password-confirm" class="col-md-4 col-form-label text-md-right">{{ __('fields.confirm_password') }}</label>

								<div class="col-md-6">
									<input id="password-confirm" type="password" class="form-control" name="password_confirmation" required>
								</div>
							</div>

							<div class="form-group row mb-0">
								<div class="col-md-6 offset-md-4">
									<button type="submit" class="btn btn-primary">
										{{ __('Register') }}
									</button>
								</div>
							</div>
						</form>

							<!-- <a href="#0" class="cd-close-form">Close</a> -->
						</div>
						<div id="reset-password">
							<p class="form-message">Lost your password? Please enter your email address.</br> You will receive a link to create a new password.</p>

							<form class="form">
								<p class="fieldset">
									<label class="image-replace email" for="reset-email">E-mail</label>
									<input class="full-width has-padding has-border" id="reset-email" type="email" placeholder="E-mail">
									<span class="error-message">An account with this email does not exist!</span>
								</p>

								<p class="fieldset">
									<input class="full-width has-padding" type="submit" value="Reset password">
								</p>
							</form>

							<p class="form-bottom-message"><a href="#0">Back to log-in</a></p>
						</div>
						<a href="#0" class="close-form">Close</a>
					</div>
				</div>
			<!-- </div> -->
		</div>
	</section>

	@yield('content')

	<footer id="footer" role="contentinfo">
		<a href="#" class="gotop js-gotop"><i class="icon-arrow-up2"></i></a>
		<div class="container">
			<div class="">
				<div class="col-md-12 text-center">
					<p>&copy; DonSang. All Rights Reserved. <br>Created by <a href="http://www.itlearning-settat.com/" target="_blank">itLearning Developpers</a> Images: <a href="#" target="_blank">Pexels</a>, <a href="#" target="_blank">it.Le</a></p>
				</div>
			</div>
			<div class="row">
				<div class="col-md-12 text-center">
					<ul class="social social-circle">
						<li><a href="#"><i class="icon-twitter"></i></a></li>
						<li><a href="#"><i class="icon-facebook"></i></a></li>
						<li><a href="#"><i class="icon-youtube"></i></a></li>
					</ul>
				</div>
			</div>
		</div>
	</footer>

	<!-- jQuery -->
	<script src="{{asset('assets/js/jquery.min.js')}}"></script>

	<script src="{{asset('assets/js/indexSign.js')}}"></script>
	<!-- Bootstrap -->
	<script src="{{asset('assets/js/bootstrap.min.js')}}"></script>
	<!-- Waypoints -->
	<script src="{{asset('assets/js/jquery.waypoints.min.js')}}"></script>
	<!-- Stellar Parallax -->
	<script src="{{asset('assets/js/jquery.stellar.min.js')}}"></script>
	<!-- Magnific Popup -->
	<script src="{{asset('assets/js/jquery.magnific-popup.min.js')}}"></script>
	<script src="{{asset('assets/js/magnific-popup-options.js')}}"></script>
	<!-- End demo purposes only -->

	<!-- Main JS (Do not remove) -->
	<script src="{{asset('assets/js/main.js')}}"></script>

	<script src="{{asset('assets/js/jquery.flip.min.js')}}"></script>


    <script>
      var map;
      function initMap() {
        map = new google.maps.Map(document.getElementById('map'), {
          zoom: 11,
          center: new google.maps.LatLng(33.5731259, -7.6199541),
          mapTypeId: 'roadmap'
        });
		var input = /** @type {!HTMLInputElement} */(
            document.getElementById('pac-input'));

        // var types = document.getElementById('type-selector');
        // map.controls[google.maps.ControlPosition.TOP_LEFT].push(input);
        // map.controls[google.maps.ControlPosition.TOP_LEFT].push(types);
         var options = {
		  types: ['(cities)'],
		  componentRestrictions: {country: "ma"}
		 };
        var autocomplete = new google.maps.places.Autocomplete(input,options);
        autocomplete.bindTo('bounds', map);

        var infowindow = new google.maps.InfoWindow();
        var marker = new google.maps.Marker({
          map: map,
          anchorPoint: new google.maps.Point(0, -29)
        });

        autocomplete.addListener('place_changed', function() {
          infowindow.close();
          marker.setVisible(false);
          var place = autocomplete.getPlace();
          if (!place.geometry) {
            // User entered the name of a Place that was not suggested and
            // pressed the Enter key, or the Place Details request failed.
            window.alert("No details available for input: '" + place.name + "'");
            return;
          }

          // If the place has a geometry, then present it on a map.
          if (place.geometry.viewport) {
            map.fitBounds(place.geometry.viewport);
          } else {
            map.setCenter(place.geometry.location);
            map.setZoom(17);  // Why 17? Because it looks good.
          }
          marker.setIcon(/** @type {google.maps.Icon} */({
            url: place.icon,
            size: new google.maps.Size(71, 71),
            origin: new google.maps.Point(0, 0),
            anchor: new google.maps.Point(17, 34),
            scaledSize: new google.maps.Size(35, 35)
          }));
          marker.setPosition(place.geometry.location);
          marker.setVisible(true);

          var address = '';
          if (place.address_components) {
            address = [
              (place.address_components[0] && place.address_components[0].short_name || ''),
              (place.address_components[1] && place.address_components[1].short_name || ''),
              (place.address_components[2] && place.address_components[2].short_name || '')
            ].join(' ');
          }

          infowindow.setContent('<div><strong>' + place.name + '</strong><br>' + address);
          infowindow.open(map, marker);
        });

        // Sets a listener on a radio button to change the filter type on Places
        // Autocomplete.
        function setupClickListener(id, types) {
          var radioButton = document.getElementById(id);
          radioButton.addEventListener('click', function() {
            autocomplete.setTypes(types);
          });
        }

        
        var iconBase = 'https://maps.google.com/mapfiles/kml/shapes/';
        var icons = {
          parking: {
            icon:'assets/images/img/heartIco.ico'
          },
          library: {
            icon: 'assets/images/img/center.ico'
          },
          info: {
            icon: 'assets/images/img/caravane.ico'
          }
        };

        var features = [
          {
            position: new google.maps.LatLng(33.54832,-7.6211387),
            type: 'info'
          }, {
            position: new google.maps.LatLng(33.5223138,-7.6499778),
            type: 'info'
          }, {
            position: new google.maps.LatLng(33.5580837,-7.6806623),
            type: 'info'
          }, {
            position: new google.maps.LatLng(33.5754625,-7.6730234),
            type: 'info'
          }, {
            position: new google.maps.LatLng(-33.91666, 151.23468),
            type: 'info'
          }, {
            position: new google.maps.LatLng(33.5731259, -7.6199541),
            type: 'info'
          }, {
            position: new google.maps.LatLng(33.5871537,-7.655471),
            type: 'info'
          }, {
            position: new google.maps.LatLng(33.5915509,-7.632125),
            type: 'info'
          }, {
            position: new google.maps.LatLng(33.5909789,-7.5991661),
            type: 'info'
          }, {
            position: new google.maps.LatLng(-33.916988, 151.233640),
            type: 'info'
          }, {
            position: new google.maps.LatLng(33.5731259, -7.6199541),
            type: 'parking'
          }, {
            position: new google.maps.LatLng(33.5755698,-7.5849182),
            type: 'parking'
          }, {
            position: new google.maps.LatLng(33.5588705,-7.5974924),
            type: 'parking'
          }, {
            position: new google.maps.LatLng(33.5487134,-7.6148731),
            type: 'parking'
          }, {
            position: new google.maps.LatLng(-33.5315081,-7.6338846),
            type: 'parking'
          }, {
            position: new google.maps.LatLng(),
            type: 'parking'
          }, {
            position: new google.maps.LatLng(33.5640201,-7.5996381),
            type: 'parking'
          }, {
            position: new google.maps.LatLng(33.5366951,-7.6691181),
            type: 'library'
          }, {
            position: new google.maps.LatLng(33.5493572,-7.5892097),
            type: 'library'
          }, {
            position: new google.maps.LatLng(33.1780011,-7.916933),
            type: 'library'
          }
        ];

        // Create markers.
        features.forEach(function(feature) {
          var marker = new google.maps.Marker({
            position: feature.position,
            icon: icons[feature.type].icon,
            map: map
          });
        });

        marker.addListener('click', function() {
          map.setZoom(8);
          map.setCenter(marker.getPosition());
        });
      }
//   function initMap() {
//         var myLatlng = {lat: -25.363, lng: 131.044};

//         var map = new google.maps.Map(document.getElementById('map'), {
//           zoom: 4,
//           center: myLatlng
//         });
// // [
// //   new google.maps.LatLng(-24.363, 130.044),
// //   new google.maps.LatLng(-25.363, 131.044),
// //   new google.maps.LatLng(52.497622, 13.396110),
// //   new google.maps.LatLng(52.517683, 13.394393)
// // ];
//         var marker =[ new google.maps.Marker({
//           position: myLatlng,
//           map: map,
//           title: 'Click to zoom'
//         }),new google.maps.Marker({
//           position: {lat: -24.363, lng: 130.044},
//           map: map,
//           title: 'Click to zoom'
//         })];

//         map.addListener('center_changed', function() {
//           // 3 seconds after the center of the map has changed, pan back to the
//           // marker.
//           window.setTimeout(function() {
//             map.panTo(marker.getPosition());
//           }, 3000);
//         });

//         marker.addListener('click', function() {
//           map.setZoom(8);
//           map.setCenter(marker.getPosition());
//         });
//       }


      jQuery('button').click( function(e) {
          jQuery('.collapse').collapse('hide');
      });
    </script>
	<script type="text/javascript">
        $('.collapse').on('show.bs.collapse', function () {
            $('.collapse.in').each(function(){
                $(this).collapse('hide');
            });
        });
	</script>

	<!-- Custom Select  -->
	<script src="{{ asset('/plugins/bower_components/custom-select/custom-select.min.js')}}" type="text/javascript"></script>
	<script src="{{ asset('/plugins/bower_components/bootstrap-select/bootstrap-select.min.js')}}" type="text/javascript"></script>

	<!-- Date Picker Plugin JavaScript -->
	<script src="{{ asset('/plugins/bower_components/bootstrap-datepicker/bootstrap-datepicker.min.js')}}"></script>
	<script src="{{ asset('/plugins/bower_components/bootstrap-datepicker/bootstrap-datepicker.fr.min.js')}}"></script>

	<!-- Clock Picker JavaScript -->
	<script src="{{ asset('/plugins/bower_components/clockpicker/dist/jquery-clockpicker.min.js')}}"></script>

	<!-- Bootstrap Notify plugin -->
	<script src="{{ asset('/js/bootstrap-notify.min.js')}}"></script>

	<script src="{{ asset('/js/custom.js')}}"></script>


	<script async defer
    src="https://maps.googleapis.com/maps/api/js?key={{env('GOOGLE_MAPS_API')}}&libraries=places&callback=initMap">
    </script>

	<script type="text/javascript">
        // Date Picker
        jQuery('.mydatepicker').datepicker({
            format: 'dd/mm/yyyy',
            language: 'fr',
            autoclose:true,
        });
        jQuery('.clockpicker').clockpicker({
            donetext: 'Terminé',
            autoclose: true,
        }).find('input').change(function() {
            console.log(this.value);
        });

        jQuery(document).ready(function() {
            $(".select2").select2();
            $('.selectpicker').selectpicker();

            if ($('#connection_fail').length!=0) {
                helper.showNotification('top','right', 'warning', 'Ces identifiants ne correspondent pas à nos enregistrements. Veuillez réessayer svp !');
                $('#loginbtn').trigger("click");

            }
        });


	</script>
	@yield("scripts")
	@yield("javascript")
	@if(session()->has('message'))
		<script>
            window.onload = function() {
                helper.showNotification('top','right', '{{ session()->get('type') }}', '{{ session()->get('message') }}');
            }
		</script>
	@endif
</body>
</html>