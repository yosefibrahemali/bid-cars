@extends('layouts.app')
@section('content')
    <div>
         <section class="cart-section section-padding section-bg pb-0">
      <div class="container">
        <div class="cart-wrapper-2">
          <div class="row">
            <!-- items -->
            <div class="col-xl-8 cart-container-2 px-0">
              <div class="cart-header">
                <div class="form-check" title="Select All">
                 
                </div>
                <h5>Cars</h5>
              </div>
              <!-- item 1 -->
                @foreach($cars as $car)
                    <div class="cart-item" style="padding-right: 20px" data-id="1">
                        <div class="d-flex align-items-center gap-2">
                    
                   
                            
                            <div class="cart-item-image">
                                @if($car->images->isNotEmpty())
                                    <img src="{{ asset('storage/' . $car->images->first()->image_path) }}" alt="Car Image" />
                                @else
                                    <img src="{{ asset('assets/img/shop/cart.jpg') }}" alt="Default Image" />
                                @endif
                            </div>

                        <div class="cart-item-title">
                            <h4>{{$car->name}}</h4>
                        </div>
                        
                        </div>
                        <div class="cart-item-money">
                            <p class="cart-item-price" id="cart-2-price-1">{{$car->mileage}}</p>
                        </div>

                        <div class="cart-item-money">
                            <p class="cart-item-price" id="cart-2-price-1">{{$car->damage}}</p>
                        </div>

                         <div class="cart-item-money">
                            <p class="cart-item-price" id="cart-2-price-1">{{$car->bin_num}}</p>
                        </div>
                       
                        <div>
                            <a href="{{ route('car-delete', ['id' => $car->id]) }}">
                                <button data-id="1" class="cart-2-delete-item-btn" >
                                    <i class="fa-sharp fa-solid fa-trash"></i>
                                </button>
                            </a>
                        
                        </div>
                    </div>
                    <br>
                @endforeach
              
            </div>

           
          </div>
        </div>

     
      </div>
    </section>
    </div>    
@endsection    