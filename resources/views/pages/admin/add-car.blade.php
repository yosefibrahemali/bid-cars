@extends('layouts.app')
@section('content')
    <div>
          <div class="col-lg-17">
            <div class="right-side">
              <div class="row">
                <div class="col-12">
                  <!-- account setting -->
                  <div class="account-settings">
                    <div class="account-settings-heading">
                      <h5>Account Settings</h5>
                    </div>

                    <div class="account-settings-body">
                      <div class="row">
                        <form action="{{ route('admin.add-car.send') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                            <div class="col-xl-7">
                            <div class="account-settings-body-form">
                            
                                
                                <div class="form-group">
                                    <label for="first-name">Car Name</label>
                                    <input
                                    type="text"
                                    id="car-name"
                                    class="form-control"
                                    placeholder="Car Name"
                                    name="car_name"
                                    value="{{ old('car_name') }}"
                                    />
                                </div>
                                @error('car_name')
                                    <div class="text-danger">{{ $message }}</div>
                                @enderror
                                <div class="form-group">
                                    <label for="first-name">Bin Number</label>
                                    <input
                                    type="text"
                                    id="car-name"
                                    class="form-control"
                                    placeholder="Car Bin Number"
                                    name="bin_num"
                                    value="{{ old('bin_num') }}"
                                    />
                                </div>
                                @error('bin_num')
                                    <div class="text-danger">{{ $message }}</div>
                                @enderror
                                <div class="form-group">
                                    <label for="first-name">Damage</label>
                                    <input
                                    type="text"
                                    id="car-name"
                                    class="form-control"
                                    placeholder="Car Damage"
                                    name="damage"
                                    value="{{ old('damage') }}"
                                    />
                                </div>
                                @error('damage')
                                    <div class="text-danger">{{ $message }}</div>
                                @enderror
                        
                                

                                <div class="form-group mt-3">
                                    <label for="last-name">Mileage</label>
                                    <input
                                    type="text"
                                    id="last-name"
                                    class="form-control"
                                    placeholder="123124"
                                    name="mileage"
                                    value="{{ old('mileage') }}"
                                    />
                                </div>
                                @error('mileage')
                                    <div class="text-danger">{{ $message }}</div>
                                @enderror

                                <div class="form-group mt-3">
                                    <label for="last-name">Images</label>
                                    <input
                                    type="file"
                                    multiple
                                    id="last-name"
                                    class="form-control"
                                    placeholder="Car Images"
                                    name="images[]"
                                    value="{{ old('images') }}"
                                    />
                                </div>
                                @error('images')
                                    <div class="text-danger">{{ $message }}</div>
                                @enderror

                                
                                
                            </div>
                            </div>
                            <div class="col-xl-5">
                            <div class="account-settings-body-profile">
                            

                                <div class="form-group">
                                    <button type="submit">Add Car</button>
                                </div>

                            </div>
                            </div>
                        </form>    
                      </div>
                    </div>
                  </div>

                  
                </div>
              </div>
            </div>
          </div>
    </div>    
@endsection    