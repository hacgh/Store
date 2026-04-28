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
                    <h5 class="card-title   ">Create Category</h5>
                    <p class="card-text">
                        <form action="{{ route('categories.store') }}" method="POST" enctype="multipart/form-data" >
                            @csrf
                           @include('dashboard.Categories._form')
                        </form>

@endsection
