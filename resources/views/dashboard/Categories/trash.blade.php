@extends('layout.index')
@section('title')
    <title>Categories Trash</title>
@endsection



@section('content')
    <div class="content-wrapper">

        <div class="content">
        <div class="container-fluid">
            <div class="row">
            <div class="col-lg-12">
                <div class="card">
                <div class="card-body">
                    <h5 class="card-title   ">Categories</h5>
                    <p class="card-text">

                        <div class="d-flex justify-content-end">
                            <a href="{{ route('categories.index') }}" class="btn btn-primary mb-3"> Back</a>

                        </div>

                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Logo</th>
                                    <th>ID</th>
                                    <th>Name</th>
                                    <th>Status</th>
                                    <th>Description</th>
                                    <th>Deleted At</th>
                                    <th></th>
                                </tr>

                            </thead>
                            <tbody>



                                @foreach ($categories as $category)

                                       <tr>
                                        <td><img src="{{ asset('storage/'. $category->logo_image) }}" alt="Category Image" style="max-width: 100px; max-height: 100px;"></td>
                                        <td>{{ $category->id }}</td>
                                        <td>{{ $category->name }}</td>
                                        <td>{{ $category->parent_id }}</td>
                                        <td>{{ $category->status }}</td>
                                        <td>{{ $category->description }}</td>
                                        <td>{{ $category->deleted_at }}</td>
                                        <td>
                                            <form action="{{ route('categories.restore', $category->id) }}" method="POST" style="display: inline;">
                                                @csrf
                                                @method('PUT')
                                                <button type="submit" class="btn btn-sm btn-primary">Restore</button>
                                            </form>
                                        </td>
                                        <td>
                                            <form action="{{ route('categories.force-delete', $category->id) }}" method="POST" style="display: inline;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</button>
                                            </form>
                                        </td>
                                    </tr>




                           @endforeach

                            </tbody>

                        </table>
{{ $categories->links() }}
                    </p>
                </div>
                </div>
            </div>
            </div>
        </div>
        </div>
    </div>

@endsection
