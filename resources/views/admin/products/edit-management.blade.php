@extends('layouts.admin')

@section('title', 'Edit Product')
@section('description', 'Edit product details, pricing, and images')
@section('active-page', 'Products')

@section('content')
    <product-edit-management :product-id="{{ $productId }}"></product-edit-management>
@endsection