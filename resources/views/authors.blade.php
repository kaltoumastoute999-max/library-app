@extends('layouts.app')

@section('title', 'Authors')

@section('content')
<section id="authors" class="authors section">
  <div class="container">
    <h2>Our Authors</h2>
    <div class="row">
      @foreach($authors as $author)
        <div class="col-md-4">
          <img src="{{ asset('assets/img/authors/' . $author['photo']) }}" class="img-fluid" alt="">
          <h3>{{ $author['name'] }}</h3>
          <p>{{ $author['bio'] }}</p>
        </div>
      @endforeach
    </div>
  </div>
</section>
@endsection
