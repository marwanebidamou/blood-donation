@extends('layouts.Master')

@section('content')
<section id="fh5co-work" data-section="Article" style="background-color: whitesmoke;">
		<div class="container" style="margin-top: 2%;">
			<div class="row row-bottom-padded-sm">
				<div class="col-md-12">
					<div class="col-md-6 col-sm-12">
						<div class="fh5co-text">
								<h1 style="font-size: 60px;font-weight: 600;margin-top: 0;color: #4a4a4a">A propos de sang</h1>
								</div>
						
					</div>
					<div class="col-md-6 col-sm-12">
						<div class="fh5co-text">
								<p style="font-family:sans-serif;color: #4e4e4e;letter-spacing: 1px;font-weight: 600 !important;font-size: 18px !important; margin: 0 0 10px;">Trouvez des informations sur  de sang et les groupes sanguin</p>
								</div>
						</div>
					</div>
			</div>
			<div class="row row-bottom-padded-sm">
				<div class="col-md-12">
					<div class="col-md-6 col-sm-12">
						<a href="{{url('/sang')}}" class="fh5co-project-item to-animate">
							<img src="{{asset('assets/images/pic_sang.jpg')}}" alt="Image" class="img-responsive" style="width: 100%">
							<div class="fh5co-text">
								<h2>Sang</h2>
								
							</div>
						</a>
					</div>
					<div class="col-md-6 col-sm-12">
						<a href="{{url('/groupeSang')}}" class="fh5co-project-item  to-animate">
							<img src="{{asset('assets/images/groupblood.jpg')}}" alt="Image" class="img-responsive" style="width: 100%">
							<div class="fh5co-text">
								<h2>Group Sanguin</h2>
								
							</div>
						</a>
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