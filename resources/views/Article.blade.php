@extends('layouts.Master')

@section('content')
<section id="fh5co-work" data-section="Article" style="background-color: whitesmoke;">
		<div class="container" style="margin-top: 2%;">
			<div class="row row-bottom-padded-sm">
				<div class="col-md-12">
					<div class="col-md-3 col-sm-6">
						<a href="{{url('/beforeDonation')}}" class="fh5co-project-item to-animate">
							<img src="{{asset('assets/images/before-attending.jpg')}}" alt="Image" class="img-responsive">
							<div class="fh5co-text">
								<h2>Avant Donation</h2>
								
							</div>
						</a>
					</div>
					<div class="col-md-3 col-sm-6">
						<a href="{{url('/duringDonation')}}" class="fh5co-project-item to-animate">
							<img src="{{asset('assets/images/during-donation.jpg')}}" alt="Image" class="img-responsive">
							<div class="fh5co-text">
								<h2>Durant Donation</h2>
								
							</div>
						</a>
					</div>
					<div class="col-md-3 col-sm-6">
						<a href="{{url('/afterDonation')}}" class="fh5co-project-item  to-animate">
							<img src="{{asset('assets/images/After-donation1.jpg')}}" alt="Image" class="img-responsive">
							<div class="fh5co-text">
								<h2>Après Donation</h2>
								
							</div>
						</a>
					</div>
					<div class="col-md-3 col-sm-6">
						<a href="{{url('/QuestionCanIGive')}}" class="fh5co-project-item to-animate">
							<img src="{{asset('assets/images/work_2.jpg')}}" alt="Image" class="img-responsive">
							<div class="fh5co-text">
								<h2>Pré Questionnaire</h2>
								
							</div>
						</a>
					</div>
				</div>
			</div>
			<div class="row row-bottom-padded-sm">
				<div class="col-md-12">
                    <div class="col-md-2"></div>
					<div class="col-md-3 col-sm-6">
						<a href="{{url("/quiz")}}" class="fh5co-project-item  to-animate">
							<img src="{{asset('assets/images/work_1.jpg')}}" alt="Image" class="img-responsive">
							<div class="fh5co-text">
								<h2>Quiz</h2>
								
							</div>
						</a>
					</div>
					<div class="col-md-3 col-sm-6">
						<a href="{{url('/sang')}}" class="fh5co-project-item to-animate">
							<img src="{{asset('assets/images/pic_sang.jpg')}}" alt="Image" class="img-responsive">
							<div class="fh5co-text">
								<h2>Sang</h2>
								
							</div>
						</a>
					</div>
					<div class="col-md-3 col-sm-6">
						<a href="{{url('/groupeSang')}}" class="fh5co-project-item to-animate">
							<img src="{{asset('assets/images/groupblood.jpg')}}" alt="Image" class="img-responsive">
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