@extends('layouts.admin-one')

@section('title', 'Edit Page')

@section('content')
<div class="card">
    <header class="card-header">
        <p class="card-header-title">
            <span class="icon"><i class="mdi mdi-pencil"></i></span>
            Edit Page
        </p>
    </header>
    <div class="card-content">
        <form action="{{ route('admin.pages.update', $page) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="field">
                <label class="label">Title</label>
                <div class="control">
                    <input class="input" type="text" name="title" value="{{ $page->title }}" required>
                </div>
            </div>
            <div class="field">
                <label class="label">Slug</label>
                <div class="control">
                    <input class="input" type="text" name="slug" value="{{ $page->slug }}" required>
                </div>
            </div>
            <div class="field">
                <label class="label">Content</label>
                <div class="control">
                    <textarea class="textarea" name="content" required>{{ $page->content }}</textarea>
                </div>
            </div>
            <div class="field">
                <div class="control">
                    <button type="submit" class="button blue">Update</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
