@extends('layouts.app')

@section('title', 'About')

@section('about')
<section id="about" class="about section">
  <div class="container">
    <div class="row gy-4">
      <div class="col-lg-6 order-1 order-lg-2" data-aos="fade-up" data-aos-delay="100">
        <img src="{{ asset('assets/img/about.jpg') }}" class="img-fluid" alt="">
      </div>
      <div class="col-lg-6 order-2 order-lg-1 content" data-aos="fade-up" data-aos-delay="200">
        <h3>About Our Library</h3>
        <p class="fst-italic">
          We provide access to thousands of books, authors, and events for all readers.
        </p>
        <ul>
          <li><i class="bi bi-check-circle"></i> <span>Wide collection of books across genres.</span></li>
          <li><i class="bi bi-check-circle"></i> <span>Events and workshops for readers.</span></li>
          <li><i class="bi bi-check-circle"></i> <span>Membership plans tailored for students and professionals.</span></li>
        </ul>
      </div>
    </div>
  </div>
</section>
@endsection
