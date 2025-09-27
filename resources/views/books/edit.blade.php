@extends('layouts.app')

@section('content')
<div style="width:60%; margin:auto; border:2px solid rgb(102, 102, 220); padding:30px;" class="container mt-5">
    <h1 style="color: rgb(11, 91, 91); margin-left:234px;font-size:30px;font-weight:bolder">Update Book</h1>
    <form action="{{ route('books.update', $book) }}" method="POST">
        @csrf
        @method('PUT')
        <div style=" margin-bottom:20px; margin-left:234px;" class="mb-3" >
            <label style="padding:12px:; margin-bottom:10px;  color:white;" for="title" class="form-label">Book Title</label><br>
            <input style="border-radius: 20px;width:250px;background-color:rgb(11, 91, 91);" type="text" class="form-control" id="title" name="title" value="{{ $book->title }}" required>
        </div>
        <div style="margin-bottom:20px; margin-left:234px;" class="mb-3">
            <label style="padding:12px: border:1px solid white; color:white;" for="author" class="form-label">Author</label><br>
            <input style="border-radius: 20px;width:250px;background-color:rgb(11, 91, 91);" type="text" class="form-control" id="author" name="author" value="{{ $book->author }}" required>
        </div>
        <div style="margin-bottom:20px; margin-left:234px;" class="mb-3">
            <label style="padding:12px: border:1px solid white; color:white;" for="publish_date" class="form-label">Publish Date</label><br>
            <input style="border-radius: 20px;width:250px;background-color:rgb(11, 91, 91);" type="date" class="form-control" id="publish_date" name="publish_date" value="{{ $book->publish_date }}">
        </div><br>
        <button style="color: blue;background-color:rgb(87, 232, 232); padding:10px; border-radius:20px; margin-left:234px;" type="submit" class="btn btn-primary">Update Book</button>
        <a style="color: blue;background-color:rgb(96, 236, 236);padding:10px; border-radius:20px; margin-left:23px;" href="{{ route('books.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
</div>
@endsection