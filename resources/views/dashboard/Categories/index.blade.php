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
                    <h5 class="card-title   ">Categories</h5>
                    <p class="card-text">

                        <div class="d-flex justify-content-end">
                            <a href="{{ route('categories.create') }}" class="btn btn-primary mb-3">Create Category</a>
                            <a href="{{ route('categories.trash') }}" class="btn btn-secondary mb-3">View Trashed Categories</a>
                        </div>
                        <form action="{{ URL::current() }}" method="GET" class="mb-3">
                            <div class="input-group">
                                <input type="text" name="name" class="form-control" placeholder="Search categories... "value="{{ request('name') }}">
                                <button class="btn btn-outline-secondary" type="submit">Search</button>
                            </div>
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Logo</th>
                                    <th>ID</th>
                                    <th>Name</th>
                                    <th>Parent</th>
                                    <th>Status</th>
                                    <th>Description</th>
                                    <th>Create At</th>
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
                                        <td>{{ $category->created_at }}</td>
                                        <td><a href="{{ route('categories.edit', $category->id) }}" class="btn btn-sm btn-primary">Edit</a></td>
                                        <td>
                                            <form action="{{ route('categories.destroy', $category->id) }}" method="POST" style="display: inline;">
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
