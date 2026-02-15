@extends('layouts.admin')

@section('title', 'Books')

@section('content')
<h3>📚 Manage Books</h3>

<a href="#" class="btn btn-primary mb-3">+ Add Book</a>

<table class="table table-bordered">
    <tr>
        <th>ID</th>
        <th>Title</th>
        <th>Actions</th>
    </tr>
    <tr>
        <td>1</td>
        <td>Clean Code</td>
        <td>
            <a class="btn btn-sm btn-warning">Edit</a>
            <a class="btn btn-sm btn-danger">Delete</a>
        </td>
    </tr>
</table>
@endsection
