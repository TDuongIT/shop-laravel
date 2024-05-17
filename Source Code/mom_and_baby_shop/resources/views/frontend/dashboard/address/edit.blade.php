@extends('frontend.dashboard.layouts.master')

@section('content')
    <section id="wsus__dashboard">
        <div class="container-fluid">
            @include('frontend.dashboard.layouts.sidebar')
            <div class="row">
                <div class="col-xl-9 col-xxl-10 col-lg-9 ms-auto">
                    <div class="dashboard_content mt-2 mt-md-0">
                        <h3><i class="fal fa-gift-card"></i>Thêm địa chỉ</h3>
                        <div class="wsus__dashboard_add wsus__add_address">
                            <form action="{{route('user.address.update', $address->id)}}" method="POST">
                                @csrf
                                @method('PUT')

                                <div class="row">
                                    <div class="col-xl-6 col-md-6">
                                        <div class="wsus__add_address_single">
                                            <label>Tên <b>*</b></label>
                                            <input type="text" placeholder="Tên" name="name" value="{{$address->name}}">
                                        </div>
                                    </div>
                                    <div class="col-xl-6 col-md-6">
                                        <div class="wsus__add_address_single">
                                            <label>Email</label>
                                            <input type="email" placeholder="Email" name="email" value="{{$address->email}}">
                                        </div>
                                    </div>
                                    <div class="col-xl-6 col-md-6">
                                        <div class="wsus__add_address_single">
                                            <label>Số điện thoại <b>*</b></label>
                                            <input type="text" placeholder="Số điện thoại" name="phone" value="{{$address->phone}}">
                                        </div>
                                    </div>
                                    <div class="col-xl-6 col-md-6">
                                        <div class="wsus__add_address_single">
                                            <label for="province">Tỉnh <b>*</b></label>
                                            <div class="wsus__topbar_select">
                                                <select class="select_2 province" id="province" name="province">
                                                    <option>Chọn Tỉnh</option>
                                                    @foreach ($addresses as $province)
                                                        <option {{ $province['name'] === $address->province ? 'selected' : '' }} value="{{ $province['name'] }}">{{ $province['name'] }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-xl-6 col-md-6">
                                        <div class="wsus__add_address_single">
                                            <label for="district">Quận/Huyện <b>*</b></label>
                                            <div class="wsus__topbar_select">
                                                <select class="select_2 district" id="district" name="district">
                                                    <option value="">Chọn Quận/Huyện</option>
                                                    {{-- Districts will be loaded via JavaScript --}}
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-xl-6 col-md-6">
                                        <div class="wsus__add_address_single">
                                            <label for="ward">Phường/Xã <b>*</b></label>
                                            <div class="wsus__topbar_select">
                                                <select class="select_2 ward" id="ward" name="ward">
                                                    <option>Chọn Phường/Xã</option>
                                                    {{-- Wards will be loaded via JavaScript --}}
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-xl-6 col-md-6">
                                        <div class="wsus__add_address_single">
                                            <label>Ghi chú <b>*</b></label>
                                            <input type="text" placeholder="Số nhà, đường" name="note" value="{{$address->note}}">
                                        </div>
                                    </div>
                                    <div class="col-xl-12">
                                        <button type="submit" class="common_btn">Cập nhật</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
<script>
$(document).ready(function(){
    function loadDistricts(provinceName, selectedDistrict = '') {
        $('#district').empty().append('<option value="">Chọn Quận/Huyện</option>');
        $('#ward').empty().append('<option value="">Chọn Phường/Xã</option>');
        
        if(provinceName) {
            $.ajax({
                url: '{{ route("user.get-districts") }}',
                method: 'GET',
                data: { province: provinceName },
                success: function(response){
                    var districtsDropdown = $('#district');
                    $.each(response, function(index, district){
                        districtsDropdown.append('<option value="' + district + '"' + (district === selectedDistrict ? ' selected' : '') + '>' + district + '</option>');
                    });
                },
                error: function(xhr, status, error) {
                    console.error(xhr.responseText);
                }
            });
        }
    }

    function loadWards(provinceName, districtName, selectedWard = '') {
        $('#ward').empty().append('<option value="">Chọn Phường/Xã</option>');
        
        if(provinceName && districtName) {
            $.ajax({
                url: '{{ route("user.get-wards") }}',
                method: 'GET',
                data: {
                    province: provinceName,
                    district: districtName
                },
                success: function(response){
                    var wardsDropdown = $('#ward');
                    $.each(response, function(index, ward){
                        wardsDropdown.append('<option value="' + ward + '"' + (ward === selectedWard ? ' selected' : '') + '>' + ward + '</option>');
                    });
                },
                error: function(xhr, status, error) {
                    console.error(xhr.responseText);
                }
            });
        }
    }

    // Initial load
    var initialProvince = '{{ $address->province }}';
    var initialDistrict = '{{ $address->district }}';
    var initialWard = '{{ $address->ward }}';

    if(initialProvince) {
        loadDistricts(initialProvince, initialDistrict);
    }

    if(initialProvince && initialDistrict) {
        loadWards(initialProvince, initialDistrict, initialWard);
    }

    // Event listeners
    $('.province').on('change', function(){
        var provinceName = $(this).val();
        loadDistricts(provinceName);
    });

    $('.district').on('change', function(){
        var districtName = $(this).val();
        var provinceName = $('#province').val();
        loadWards(provinceName, districtName);
    });
});
</script>
@endpush
