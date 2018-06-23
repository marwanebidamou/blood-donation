@extends('layouts.Master')

@section('content')


	<section class="content" style="padding-top: 5%;">
		<div class="row" style="border: 2px solid lightblue;padding: 2% 2% 2% 2%;border-radius: 0.5rem;box-shadow: 0px 0px 5px 2px lightblue;background-color: whitesmoke;margin: 4% 5% 1% 5%;">
			<div class="col-md-12">
				<div class="row">
					<form method="get">
						<div class="col-md-12" style="margin-bottom: 10px">

						{{$centre->id}}
						</div>
					</form>
				</div>
			</div>
		</div>
	</section>

@endsection