@extends('layouts.app')
@section('content')
    <div>
        <section class="car-section fix section-padding section-bg">
      <div class="container">
        <div class="section-title-area">
          <div class="section-title">
            <h2 class="wow fadeInUp" data-wow-delay=".3s">Our Cars</h2>
          </div>
        </div>
        <div class="car-section-3-short">
          <div class="left-section">
            <button class="car-section-3-active">All</button>
          </div>
       
        </div>
        <div class="tab-content">
          <div id="All" class="tab-pane fade show active">
            <div class="row">
                @foreach($cars as $car)
                    <div class="col-xl-4 col-lg-6 col-md-6">
                        <div class="car-box-items">
                        <div class="car-titile">
                            <h4><a href="{{route('car-details',['bin_num'=> $car->bin_num])}}">{{$car->name}}</a></h4>
                           
                        </div>
                      
                      <div class="car-image">
                            @if($car->images->isNotEmpty())
                                <img src="{{ asset('storage/' . $car->images->first()->image_path) }}" alt="Car Image" />
                            @endif
                        </div>

                        <div class="car-list-items">
                            <ul>
                            <li>
                                <i class="fa-sharp fa-light fa-gauge"></i>
                             {{$car->mileage}} Mile
                            </li>
                            </ul>
                            <div class="price-items">
                            {{-- <h3>{{$car->name}}</h3> --}}
                            <div class="d-flex align-items-lg-center gap-2">
                                <a href="{{route('car-details',['bin_num'=> $car->bin_num])}}" class="theme-btn"
                                >View More</a
                                >
                              
                            </div>
                            </div>
                        </div>
                        </div>
                    </div>
                @endforeach
            </div>
          </div>
          
        </div>
      </div>
    </section>
    

    </div>
@endsection