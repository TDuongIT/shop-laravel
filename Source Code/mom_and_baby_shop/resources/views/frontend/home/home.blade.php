@extends('frontend.layouts.master')

@section('content')
        @include('frontend.home.sections.banner-slider')
        @include('frontend.home.sections.flash-sale')
        @include('frontend.home.sections.type-product')
        @include('frontend.home.sections.brand-slider')
        @include('frontend.home.sections.category-product-slider-one')
        @include('frontend.home.sections.category-product-slider-two')
        @include('frontend.home.sections.best-item')
        @include('frontend.home.sections.services')
        @include('frontend.home.sections.blog')
@endsection
