@extends('layouts.app')

@section('title', 'Contact')

@section('content')
<section id="contact" class="contact section">
  <div class="container">
    <h2>Contact Us</h2>
    <form action="#" method="post" class="php-email-form">
      <div class="row gy-4">
        <div class="col-md-6">
          <input type="text" name="name" class="form-control" placeholder="Your Name" required>
        </div>
        <div class="col-md-6">
          <input type="email" name="email" class="form-control" placeholder="Your Email" required>
        </div>
        <div class="col-md-12">
          <input type="text" name="subject" class="form-control" placeholder="Subject" required>
        </div>
        <div class="col-md-12">
          <textarea name="message" rows="6" class="form-control" placeholder="Message" required></textarea>
        </div>
        <div class="col-md-12 text-center">
          <button type="submit">Send Message</button>
        </div>
      </div>
    </form>
  </div>
</section>
@endsection
