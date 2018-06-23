@extends('layouts.Master')

@section('content')
    <div class="container" style="padding-top: 10%;padding-bottom: 8%;">
        <div class="row" >
            <div class="col-md-12">
    <form>
        <div class="form-group">
            <label for="oldMotDePasse">Ancien Mot de passe</label>
            <input type="password" class="form-control" name="oldMotDePasse" id="oldMotDePasse" >
        </div>
        <div class="form-group">
            <label for="newMotDePasse">Nouveau Mot de passe</label>
            <input type="password" class="form-control" id="newMotDePasse" name="newMotDePasse">
        </div>

        <button type="submit" class="btn btn-primary">Submit</button>
    </form>
            </div>
        </div>
    </div>


@endsection