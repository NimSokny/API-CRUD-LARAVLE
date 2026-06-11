@extends('layouts.app')
@section('contant')
<div class="container mt-4">

    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Categories</h5>

            <a href="{{route('categories.create')}}" class="btn btn-primary btn-sm">
                Add Category
            </a>
        </div>

        <div class="card-body">
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th width="80">ID</th>
                        <th>Name</th>
                        <th>Description</th>
                        <th>Is Active</th>
                        <th width="120">Action</th>
                    </tr>
                </thead>

                <tbody>

                    @foreach ($categories as $index => $category)    
                    <tr>
                        <td>{{$index + 1}}</td>
                        <td>{{$category->name}}</td>
                        <td>{{$category->dec}}</td>
                        <td>{{$category->active}}</td>
                        <td>
                            <a href="{{ route('categories.edit', $category->id) }}">
                                Edit
                            </a>

                            |

                            <a href="" data-bs-toggle="modal" data-bs-target="#deleteCategory{{ $category->id }}">
                                Delete
                            </a>

                            @include('categories.delete')
                        </td>
                    </tr>
                    @endforeach

                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection