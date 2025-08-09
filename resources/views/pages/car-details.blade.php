@extends('layouts.app')
@section('head')
    <meta name="description" content="معلومات كاملة عن سيارة {{ $car->name }}، رقم الشاسيه {{ $car->bin_num }}، عدد الكيلومترات {{ $car->mileage }}، وحالة الضرر: {{ $car->damage }}." />
@endsection
@section('content')
    <div>
        
    <section class="car-details-section fix section-padding">
      <div class="container">
        <div class="car-details-wrapper">
          <div class="row">
            <div class="col-lg-7">
              

                <div class="car-details-image">

                    {{-- عرض الصور الكبيرة --}}
                    <div class="tab-content">
                        @foreach($car->images as $index => $image)
                            <div id="thumb{{ $index + 1 }}" class="tab-pane fade {{ $loop->first ? 'show active' : '' }}">
                                <div class="car-thumb">
                                    <img src="{{ asset('storage/'.$image->image_path) }}" alt="Car Image" />
                                </div>
                            </div>
                        @endforeach
                    </div>
                    {{-- عرض الصور المصغرة --}}
                    <ul class="nav mb-5">
                        @foreach($car->images as $index => $image)
                            <li class="nav-item">
                                <a href="#thumb{{ $index + 1 }}" 
                                data-bs-toggle="tab" 
                                class="nav-link {{ $loop->first ? 'ps-0 active' : '' }}">
                                    <img src="{{ asset('storage/'.$image->image_path) }}" alt="Car Thumbnail" />
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>


            
             
            </div>
            <div class="col-lg-5">
              <div class="car-details-right-items">
                <div class="car-details-box-items">
                  <h2>{{$car->name}}</h2>
                 
                 
                  <h3>{{$car->bin_num}}</h3>
                  <ul class="details-list">
                    <li>Mileage <span>{{$car->mileage}} Mile</span></li>
                    <li>Damage <span>{{$car->damage}}</span></li>
                     <li>Bin Number <span>{{$car->bin_num}}</span></li>
                    
                  </ul>
                </div>
              
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
    </div>
@endsection    