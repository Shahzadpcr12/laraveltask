@extends('layouts.app')

@section('content')
  <section class="hero">
    <div class="container text-center text-white">
      <h1 class="display-5 fw-bold">Professional <span style="color:#25c1ff;">Area Rug Cleaning</span></h1>
      <p class="lead">Expert Area Rug Cleaning to Revive Your Rug's Beauty. Brooklyn's Most Trusted Service.</p>

      <div class="d-flex justify-content-center gap-3 mt-4">
        <a href="#book" class="btn btn-outline-light btn-lg">Book A Cleaner</a>
        <button id="" class="btn btn-primary btn-lg" style="">Call Now</button>
      </div>
    </div>
  </section>

  <div class="promo-bar">Get 20% Off On Our Commercial Services — Limited Time Offer!</div>

  <section class="about-section">
    <div class="container">
      <div class="row align-items-center">
        <div class="col-lg-6">
          <div class="about-card">
            <small class="text-primary">About Us</small>
            <h2 class="mt-2">Why <span style="color:var(--button-fill)">Professional</span> Area Rug Cleaning is Essential?</h2>
            <p>Your area rugs are more than just floor coverings, they are investments that add warmth and style.</p>

            <a href="#" class="btn btn-outline-custom mt-3" style="background-color: rgb(9, 5, 240)" >Get a Quote</a>
            <ul class="mt-3">
              <li>Professional Care</li>
              <li>Eco-Friendly Environment</li>
            </ul>
          </div>
        </div>
        <div class="col-lg-6 text-end">
          <img src="https://images.pexels.com/photos/276583/pexels-photo-276583.jpeg" alt="rugs cleaning" class="img-fluid rounded">
        </div>
      </div>
    </div>
  </section>

  <section class="process-section py-5">
    <div class="container text-center">
      <small class="text-primary">Our Process</small>
      <h2 class="fw-bold my-3">Our Area Rug Cleaning <span style="color:#25c1ff;">Process</span></h2>

      <div class="row justify-content-center align-items-center mt-5">
        <!-- Step 1 -->
        <div class="col-md-5 d-flex justify-content-md-end mb-4">
          <div class="process-box text-start p-4 shadow rounded">
            <div class="d-flex align-items-center mb-2">
              <span class="badge bg-primary rounded-1 me-2 fs-5">01</span>
              <h5 class="fw-bold mb-0">Fiber Identification</h5>
            </div>
            <p class="text-muted mb-0">We carefully inspect your rug and identify the fiber type.</p>
          </div>
        </div>

        <div class="col-md-2 d-none d-md-flex justify-content-center">
          <img src="https://images.pexels.com/photos/1571463/pexels-photo-1571463.jpeg"
               alt="rug cleaning" class="img-fluid rounded-circle shadow" style="max-width:250px;">
        </div>

        <div class="col-md-5 d-flex justify-content-md-start mb-4">
          <div class="process-box bg-info text-white text-start p-4 shadow rounded">
            <div class="d-flex align-items-center mb-2">
              <span class="badge bg-light text-primary rounded-1 me-2 fs-5">02</span>
              <h5 class="fw-bold mb-0 text-white">Fiber Identification</h5>
            </div>
            <p class="mb-0">We carefully inspect your rug and identify the fiber type.</p>
          </div>
        </div>
      </div>

      <div class="row justify-content-center align-items-center mt-4">
        <!-- Step 3 -->
        <div class="col-md-5 d-flex justify-content-md-end mb-4">
          <div class="process-box bg-info text-white text-start p-4 shadow rounded">
            <div class="d-flex align-items-center mb-2">
              <span class="badge bg-light text-primary rounded-1 me-2 fs-5">03</span>
              <h5 class="fw-bold mb-0 text-white">Fiber Identification</h5>
            </div>
            <p class="mb-0">We carefully inspect your rug and identify the fiber type.</p>
          </div>
        </div>

        <!-- Step 4 -->
        <div class="col-md-5 d-flex justify-content-md-start mb-4">
          <div class="process-box text-start p-4 shadow rounded">
            <div class="d-flex align-items-center mb-2">
              <span class="badge bg-primary rounded-1 me-2 fs-5">04</span>
              <h5 class="fw-bold mb-0">Fiber Identification</h5>
            </div>
            <p class="text-muted mb-0">We carefully inspect your rug and identify the fiber type.</p>
          </div>
        </div>
      </div>
    </div>













<section class="about-section">
    <div class="container">
      <div class="row align-items-center">
        <div class="col-lg-6 text-end">
          <img src="https://images.pexels.com/photos/276583/pexels-photo-276583.jpeg" alt="rugs cleaning" class="img-fluid rounded">
        </div>
        <div class="col-lg-6">
          <div class="about-card">
            <small class="text-primary">About Us</small>
            <h2 class="mt-2">Why <span style="color:var(--button-fill)">Professional</span> Area Rug Cleaning is Essential?</h2>
            <p>Your area rugs are more than just floor coverings, they are investments that add warmth and style.</p>

            <a href="#" class="btn btn-outline-custom mt-3">Get a Quote</a>
            <ul class="mt-3">
              <li>Professional Care</li>
              <li>Eco-Friendly Environment</li>
            </ul>
          </div>
        </div>

      </div>
    </div>
  </section>


@endsection

@push('scripts')
<script>
  // functional button: show bootstrap alert
  document.addEventListener('DOMContentLoaded', function(){
    document.getElementById('requestQuoteBtn').addEventListener('click', function(){
      const alertContainer = document.getElementById('alertContainer');
      alertContainer.innerHTML = `
        <div class="alert alert-success alert-dismissible fade show" role="alert">
          <strong>Success!</strong> Your quote request has been submitted.
          <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>`;
      // optional: perform AJAX to backend to actually send the request
    });

    document.getElementById('callNowBtn').addEventListener('click', function(){
      window.location.href = 'tel:+1234567890';
    });
  });
</script>
@endpush
