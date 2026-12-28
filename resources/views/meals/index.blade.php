@extends('layouts.admin')

@section('content')

<h2>Meals Management</h2>

@if(session('success'))
<div class="alert alert-success">
    {{ session('success') }}
</div>
@endif

<h4>Add New Meal</h4>

<form action="{{ route('meals.store') }}" method="POST">
    @csrf

    <div class="mb-3">
        <label>Meal Name</label>
        <input type="text" name="name" class="form-control">
    </div>

    <div class="mb-3">
        <label>Price</label>
        <input type="number" name="price" class="form-control">
    </div>

    <div class="mb-3">
        <label>Category</label>

        <select name="category_id" class="form-control">
            @foreach($categories as $category)
            <option value="{{ $category->id }}">
                {{ $category->name }}
            </option>
            @endforeach
        </select>
    </div>

    <button type="submit" class="btn btn-primary">
        Add Meal
    </button>
</form>

<hr>

<h4>All Meals</h4>

<table class="table table-bordered">
    <tr>
        <th>ID</th>
        <th>Meal Name</th>
        <th>Category</th>
        <th>Price</th>
        <th>Action</th>
    </tr>

    @foreach($meals as $meal)
    <tr>
        <td>{{ $meal->id }}</td>
        <td>{{ $meal->name }}</td>
        <td>{{ $meal->category->name }}</td>
        <td>{{ $meal->price }}</td>

        <td>
            <form action="{{ route('meals.destroy', $meal->id) }}"
                method="POST"
                onsubmit="return confirm('Are you sure?')">

                @csrf
                @method('DELETE')

                <button class="btn btn-danger">Delete</button>
            </form>
        </td>
    </tr>
    @endforeach
</table>

@endsection