@php
use Illuminate\Support\Str;
@endphp
@extends('user.layouts.app')
@section('content')
<!-- Hero Section -->
    <section id="hero" class="hero section">
      <div class="container">
        <div class="row align-items-center">
          <div class="col-lg-6 hero-content" data-aos="fade-up" data-aos-delay="100">
            <h1 class="title">
              Transforming Ideas <span class="highlight">into</span>  Digital Impact
            </h1>

            <div class="description">
              <p>We help brands, creators, and businesses grow with powerful visuals, smart strategies, and result-driven digital services.</p>
            </div>

            <div class="hero-buttons">
              <a href="#services" class="primary-btn">
                Our Services
                <i class="bi bi-chevron-right"></i>
              </a>
              <a href="#portfolio" class="secondary-btn">
                View Portfolio
              </a>
            </div>
          </div>

          <div class="col-lg-6 hero-visual" data-aos="fade-up" data-aos-delay="200">
            <div class="image-wrapper">
              <img src="{{asset('assets/img/about/misc-square-16.webp') }}" alt="Creative Design" class="main-image">

              <div class="floating-element top-left">
                <i class="bi bi-star-fill"></i>
              </div>

              <div class="floating-element bottom-right">
                <i class="bi bi-circle-fill"></i>
              </div>

              <div class="experience-badge">
                <span class="years">11+</span>
                <span class="text">Years of Experience</span>
              </div>
            </div>

            <div class="client-counter">
              <div class="counter-number">
                <span>750+</span>
              </div>
              <div class="counter-text">
                <span>Happy Clients</span>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
    <!-- /Hero Section -->

    <!-- Deals section -->
     <div class="deal-banner">
        <p>
        @if (!empty($deal->details))
        {{$deal->details}}
        @endif
        </p>
    </div>
    <!-- /Deals section -->

    <!-- About Section -->
    <section id="about" class="about section light-background">

      <!-- Section Title -->
      <div class="container section-title" data-aos="fade-up">
        <span class="description-title">About</span>
        <h2>About</h2>
        <p>Vortex Digital Services is a creative digital agency helping brands grow through video editing, design, SEO, and automation.</p>
      </div><!-- End Section Title -->

      <div class="container" data-aos="fade-up" data-aos-delay="100">

        <div class="row align-items-center gy-5">
          <div class="col-lg-6" data-aos="fade-up" data-aos-delay="100">
            <div class="about-image-wrapper position-relative">
              <img src="{{asset('assets/img/about/about-8.webp') }}" alt="About Us" class="img-fluid rounded-4">
              <div class="mission-card">
                <div class="mission-icon">
                  <i class="bi bi-lightbulb"></i>
                </div>
                <div class="mission-content">
                  <h4>Our Purpose</h4>
                  <p>We empower brands and creators with digital solutions that boost visibility, engagement, and growth.</p>
                </div>
              </div>
            </div>
          </div>

          <div class="col-lg-6" data-aos="fade-up" data-aos-delay="200">
            <div class="about-content ps-lg-4">
              <div class="tag-badge" data-aos="fade-up" data-aos-delay="100">COMPANY OVERVIEW</div>

              <div class="about-info" data-aos="fade-up" data-aos-delay="300">
                <p>Vortex Digital Services is a full-service digital solutions agency specializing in video editing, 3D animation, graphic design, SEO, and YouTube automation. We combine creativity, technology, and strategy to help brands stand out and scale in today’s competitive digital landscape.</p>
                <p>From visually stunning content to data-driven optimization, we transform ideas into high-impact digital experiences. Our goal is simple: build strong online presence, increase visibility, and deliver measurable growth for our clients.</p>
                <p>Whether you’re a startup, content creator, or established business — Vortex is your trusted digital partner.</p>
              </div>

              <h4 class="values-title mt-4 mb-3" data-aos="fade-up" data-aos-delay="400">Fundamental Principles</h4>

              <div class="values-list" data-aos="fade-up" data-aos-delay="500">
                <div class="value-item">
                  <div class="value-icon"><i class="bi bi-check2"></i></div>
                  <span class="value-text">Trust & Transparency</span>
                </div>
                <div class="value-item">
                  <div class="value-icon"><i class="bi bi-check2"></i></div>
                  <span class="value-text">Quality Excellence</span>
                </div>
                <div class="value-item">
                  <div class="value-icon"><i class="bi bi-check2"></i></div>
                  <span class="value-text">Creative Innovation</span>
                </div>
                <div class="value-item">
                  <div class="value-icon"><i class="bi bi-check2"></i></div>
                  <span class="value-text">Responsiveness</span>
                </div>
                <div class="value-item">
                  <div class="value-icon"><i class="bi bi-check2"></i></div>
                  <span class="value-text">Collaboration</span>
                </div>
                <div class="value-item">
                  <div class="value-icon"><i class="bi bi-check2"></i></div>
                  <span class="value-text">Growth Mindset</span>
                </div>
              </div>
            </div>
          </div>
        </div>

      </div>

    </section>
    <!-- /About Section -->

    <!-- Stats Section -->
    <section id="stats" class="stats section">

      <div class="container" data-aos="fade-up" data-aos-delay="100">

        <div class="row justify-content-center">
          <div class="col-lg-10">
            <div class="stats-wrapper">
              <div class="stats-item" data-aos="zoom-in" data-aos-delay="150">
                <div class="icon-wrapper">
                  <i class="bi bi-emoji-smile"></i>
                </div>
                <span data-purecounter-start="0" data-purecounter-end="852" data-purecounter-duration="1" class="purecounter"></span>
                <p>Happy Clients</p>
              </div><!-- End Stats Item -->

              <div class="stats-item" data-aos="zoom-in" data-aos-delay="200">
                <div class="icon-wrapper">
                  <i class="bi bi-journal-richtext"></i>
                </div>
                <span data-purecounter-start="0" data-purecounter-end="1221" data-purecounter-duration="1" class="purecounter"></span>
                <p>Projects</p>
              </div><!-- End Stats Item -->

              <div class="stats-item" data-aos="zoom-in" data-aos-delay="250">
                <div class="icon-wrapper">
                  <i class="bi bi-headset"></i>
                </div>
                <span data-purecounter-start="0" data-purecounter-end="1163" data-purecounter-duration="1" class="purecounter"></span>
                <p>Hours Of Support</p>
              </div><!-- End Stats Item -->

              <div class="stats-item" data-aos="zoom-in" data-aos-delay="300">
                <div class="icon-wrapper">
                  <i class="bi bi-globe-americas"></i>
                </div>
                <span data-purecounter-start="0" data-purecounter-end="12" data-purecounter-duration="1" class="purecounter"></span>
                <p>Countries Served</p>
              </div><!-- End Stats Item -->
            </div>
          </div>
        </div>

      </div>

    </section>
    <!-- /Stats Section -->

    <!-- Services Section -->
    <section id="services" class="services section">

      <!-- Section Title -->
      <div class="container section-title" data-aos="fade-up">
        <span class="description-title">Services</span>
        <h2>Services</h2>
        <p>We offer creative and performance-driven digital services designed to elevate your brand and grow your online presence.</p>
      </div><!-- End Section Title -->

      <div class="container" data-aos="fade-up" data-aos-delay="100">

        <div class="services-header">
          <div class="row">
            <div class="col-lg-9" data-aos="fade-right">
              <div class="services-intro">
                <div class="services-tag">Strategic Consulting</div>
                <h2>Transform Your Brand With Smart Digital Solutions</h2>
                <p>We help businesses and creators build a strong online presence through creative content, strategic optimization, and performance-driven digital services. Our focus is on delivering solutions that not only look great but also generate real results in today’s competitive digital world.</p>
                <p>At Vortex Digital Services, we provide expert video editing, 3D animation, graphic design, SEO, and YouTube automation services tailored to your brand’s goals. Combining creativity, technology, and strategy, we craft impactful digital experiences that enhance visibility, engage audiences, and drive measurable growth — helping your brand stand out and succeed in today’s competitive digital landscape. Our experienced team is dedicated to delivering results that align with your vision and business objectives.</p>
              </div>
            </div>
            <div class="col-lg-3" data-aos="fade-left">
              <div class="services-stats">
                <div class="stat-item">
                  <span class="stat-number">1000+</span>
                  <span class="stat-label">Projects Completed</span>
                </div>
                <div class="stat-item">
                  <span class="stat-number">98%</span>
                  <span class="stat-label">Client Satisfaction</span>
                </div>
                <div class="stat-item">
                  <span class="stat-number">11+</span>
                  <span class="stat-label">Years Experience</span>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="row g-4">
           @if($services)
         @foreach ($services as $service)
          <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="100">
            <div class="service-card">
              <div class="service-card-inner">
                <h3>{{ $service->service }}</h3>
                <p>{{ $service->description }}</p>
              </div>
            </div>
          </div>
          @endforeach
          @endif

        </div>

      </div>

    </section>
    <!-- /Services Section -->

    <!-- Portfolio Section -->
    <section id="portfolio" class="portfolio section">

      <!-- Section Title -->
      <div class="container section-title" data-aos="fade-up">
        <span class="description-title">Portfolio</span>
        <h2>Portfolio</h2>
        <p>Explore our portfolio to see how Vortex Digital Services transforms ideas into impactful digital experiences.</p>
      </div><!-- End Section Title -->

      <div class="container" data-aos="fade-up" data-aos-delay="100">

        <div class="isotope-layout" data-default-filter="*" data-layout="masonry" data-sort="original-order">

          <div class="row">
            <div class="col-lg-3 filter-sidebar">
              <div class="filters-wrapper" data-aos="fade-right" data-aos-delay="150">
                <ul class="portfolio-filters isotope-filters">
                <li data-filter="*" class="filter-active">All Projects</li>
                  @if($categories && $categories->count())
  @foreach($categories as $category)
    <li data-filter=".filter-{{ Str::slug($category->name) }}">
      {{ $category->name }}
    </li>
  @endforeach
@endif

                </ul>
              </div>
            </div>

            <div class="col-lg-9">
              <d class="row gy-4 portfolio-container isotope-container" data-aos="fade-up" data-aos-delay="200">


@if($portfolios && $portfolios->count())
  @foreach($portfolios as $portfolio)

    <div class="col-lg-4 col-md-6 portfolio-item isotope-item
      @if($portfolio->category)
        filter-{{ \Illuminate\Support\Str::slug($portfolio->category->name) }}
      @endif
    ">

      <div class="portfolio-wrap">

        <img
          src="{{ asset('images/' . $portfolio->img) }}"
          class="img-fluid"
          alt="Portfolio Image">

        <div class="portfolio-info">
          <div class="content">
            <h4>{!! $portfolio->description !!}</h4>
          </div>
        </div>

      </div>

    </div>

  @endforeach
@endif


                <!-- End Portfolio Item -->

                {{-- <div class="col-lg-6 col-md-6 portfolio-item isotope-item filter-graphics-designing">
                  <div class="portfolio-wrap">
                    <img src="{{asset('assets/img/portfolio/graphic-designing-1.jpeg')}}" class="img-fluid" alt="Portfolio Image" loading="lazy">
                    <div class="portfolio-info">
                      <div class="content">
                        <h4>This logo design combines simplicity and visual balance to create a strong brand identity. Clean shapes, thoughtful typography, and a modern color approach reflect the brand’s energy and professionalism.</h4>
                      </div>
                    </div>
                  </div>
                </div><!-- End Portfolio Item -->

                <div class="col-lg-6 col-md-6 portfolio-item isotope-item filter-seo">
                  <div class="portfolio-wrap">
                    <img src="{{asset('assets/img/portfolio/seo-1.jpeg')}}" class="img-fluid" alt="Portfolio Image" loading="lazy">
                    <div class="portfolio-info">
                      <div class="content">
                        <h4>Our SEO service focuses on boosting website visibility, improving search engine rankings, and driving organic traffic. We implement keyword research, on-page and off-page optimization, backlink strategies, and content enhancement to ensure measurable growth.</h4>
                      </div>
                    </div>
                  </div>
                </div><!-- End Portfolio Item -->

                <div class="col-lg-6 col-md-6 portfolio-item isotope-item filter-youtube">
                  <div class="portfolio-wrap">
                    <img src="{{asset('assets/img/portfolio/youtube-1.webp')}}" class="img-fluid" alt="Portfolio Image" loading="lazy">
                    <div class="portfolio-info">
                      <div class="content">
                        <h4>This project showcases a YouTube dashboard tracking real-time growth in views and subscribers. Analytics highlight engagement trends and content performance, demonstrating the impact of strategic video automation. The result is a data-driven, high-performing YouTube channel optimized for growth.</h4>
                      </div>
                    </div>
                  </div>
                </div><!-- End Portfolio Item -->

                <div class="col-lg-6 col-md-6 portfolio-item isotope-item filter-video-editing">
                  <div class="portfolio-wrap">
                    <img src="{{asset('assets/img/portfolio/video-editing-2.jpeg')}}" class="img-fluid" alt="Portfolio Image" loading="lazy">
                    <div class="portfolio-info">
                      <div class="content">
                        <h4>This project highlights advanced video editing with precise cuts, layered visuals, and seamless pacing. Complex timelines, picture-in-picture effects, and clean transitions are used to maintain viewer focus throughout long-form content.</h4>
                      </div>
                    </div>
                  </div>
                </div><!-- End Portfolio Item -->

                <div class="col-lg-6 col-md-6 portfolio-item isotope-item filter-graphics-designing">
                  <div class="portfolio-wrap">
                    <img src="{{asset('assets/img/portfolio/graphic-designing-2.jpeg')}}" class="img-fluid" alt="Portfolio Image" loading="lazy">
                    <div class="portfolio-info">
                      <div class="content">
                        <h4>This logo is designed to convey trust, stability, and professionalism for a property-based brand. Strong typography and a clean structure create a confident visual identity that reflects reliability in the real estate industry.</h4>
                      </div>
                    </div>
                  </div>
                </div><!-- End Portfolio Item --> --}}

              </div><!-- End Portfolio Container -->
            </div>
          </div>

        </div>

      </div>

    </section>
    <!-- /Portfolio Section -->
            </div>
          </div>

        </div>

      </div>

    </section>
    <!-- /Portfolio Section -->

    <!-- Contact Section -->
    <section id="contact" class="contact section">
      <!-- Section Title -->
      <div class="container section-title" data-aos="fade-up">
        <span class="description-title">Contact</span>
        <h2>Contact</h2>
        <p>Get in touch with Vortex Digital Services to start your project and elevate your brand’s digital presence.</p>
      </div><!-- End Section Title -->

      <div class="container">
        <div class="contact-wrapper">
          <div class="contact-info-panel">
            <div class="contact-info-header">
              <h3>Contact Information</h3>
            </div>

            <div class="contact-info-cards">

              <div class="info-card">
                <div class="icon-container">
                  <i class="bi bi-envelope-open"></i>
                </div>
                <div class="card-content">
                  <h4>Email Us</h4>
                  <a href="#" style="color: #fff;">info@example.com</a>
                  <p></p>
                </div>
              </div>

            </div>

            <div>
              <div class="social-links-panel">
                <h5>What I Offer for Your Project</h5>
              </div>
              <ul style="list-style-type: circle;">
                <li>Responding within 24 hours to keep your project on track</li>
                <li>Understanding your goals before starting</li>
                <li>Custom quotes designed to fit your brand’s needs</li>
                <li>Transparent schedule so you know what to expect</li>
                <li>Professional, polished digital content that elevates your brand</li>
              </ul>
            </div>

            <div class="social-links-panel">
              <h5>Follow Us</h5>
              <div class="social-icons">
                <a href="https://www.facebook.com/profile.php?id=61585793820991"><i class="bi bi-facebook"></i></a>
                <a href="https://x.com/Vortex_VDS"><i class="bi bi-twitter-x"></i></a>
                <a href="https://www.instagram.com/vortexvds?igsh=MWt4c2g2a3FqdGhj"><i class="bi bi-instagram"></i></a>
                <a href="https://www.linkedin.com/in/vortexdigital-services"><i class="bi bi-linkedin"></i></a>
                <a href="#"><i class="bi bi-youtube"></i></a>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
    <!-- /Contact Section -->

@endsection

