@extends('layouts.app')

@section('title', 'Events')

@section('content')
<section id="events" class="events section">
  <div class="container">
    <h2>Library Events</h2>
    <div class="row">
      @foreach($events as $event)
        <div class="col-md-6">
          <h3>{{ $event['title'] }}</h3>
          <p>{{ $event['date'] }} - {{ $event['location'] }}</p>
          <p>{{ $event['description'] }}</p>
        </div>
      @endforeach
    </div>
  </div>
</section>
@endsection
