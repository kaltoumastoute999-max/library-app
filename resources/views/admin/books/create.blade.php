@extends('layouts.admin')

@section('title', 'Add Book')

@section('content')
<h3>Add Book</h3>

<form>
    <div class="mb-3">
        <label>Title</label>
        <input class="form-control">
    </div>

    <div class="mb-3">
        <label>Author</label>
        <input class="form-control">
    </div>

    <button class="btn btn-success">Save</button>
</form>
@endsection
