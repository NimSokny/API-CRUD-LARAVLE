@extends('layouts.app')
@section('contant')
<div class="container mt-4">

    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Update Category</h5>

            <a href="/categories" class="btn btn-primary btn-sm">
                Back
            </a>
        </div>

        <div class="card-body">

            <form action="{{route('categories.update', $category->id)}}" method="POST">
                @csrf
                @method('PUT')
                <!-- Name -->
                <div class="mb-3">
                    <label class="form-label">Name</label>

                    <input
                        type="text"
                        name="name"
                        class="form-control"
                        value="{{$category->name}}"
                    >

                    {{-- <small class="text-danger">
                        The name field is required.
                    </small> --}}
                </div>

                <!-- Description -->
                <div class="mb-3">
                    <label class="form-label">Description</label>

                    <textarea
                        name="dec"
                        class="form-control"
                        rows="4"
                    >{{$category->dec}}</textarea>

                    {{-- <small class="text-danger">
                        The description field is required.
                    </small> --}}
                </div>

                <!-- Is Active -->
                <div class="mb-3">
                    <label class="form-label">IS Active</label>

                    <input
                        type="text"
                        name="active"
                        class="form-control"
                        value="{{$category->active}}"
                    >
                </div>

                <!-- Save Button -->
                <button type="submit" class="btn btn-primary">
                    Save
                </button>

            </form>

        </div>
    </div>

</div>  
@endsection
