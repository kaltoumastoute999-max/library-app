@extends('layouts.app')

@section('title', 'Membership')

@section('content')
<section id="membership" class="membership section">
  <div class="container">
    <h2>Membership Plans</h2>
    <div class="row">
      <div class="col-md-4">
        <h3>Free</h3>
        <p>Access to limited books</p>
      </div>
      <div class="col-md-4">
        <h3>Student</h3>
        <p>Discounted access for students</p>
      </div>
      <div class="col-md-4">
        <h3>Premium</h3>
        <p>Unlimited access to all books and events</p>
      </div>
    </div>
  </div>
</section>
@endsection
