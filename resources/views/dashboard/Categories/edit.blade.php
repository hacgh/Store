@extends('layout.index')
@section('title')
    <title>Categories</title>
@endsection



@section('content')
    <div class="content-wrapper">

        <div class="content">
        <div class="container-fluid">
            <div class="row">
            <div class="col-lg-12">
                <div class="card">
                <div class="card-body">
                    <h5 class="card-title   ">Edit Category</h5>
                    <p class="card-text">
                        <form action="{{ route('categories.update', $Category->id) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')

                           @include('dashboard.Categories._form')

                                   @if ($Category->logo_image)
                                    <div class="mt-2">
                                        <img src="{{ asset('storage/' . $Category->logo_image) }}" alt="Current Logo" style="max-width: 150px; max-height: 150px;">
                                    </div>

                                   @endif
                        </form>

@endsection
