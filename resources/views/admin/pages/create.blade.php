@extends('layouts.admin-one')

@section('title', 'Create Page')

@section('content')
<div class="card">
    <header class="card-header">
        <p class="card-header-title">
            <span class="icon"><i class="mdi mdi-plus"></i></span>
            Create Page
        </p>
    </header>
    <div class="card-content">
        <form action="{{ route('admin.pages.store') }}" method="POST">
            @csrf
            <div class="field">
                <label class="label">Title</label>
                <div class="control">
                    <input class="input" type="text" name="title" required>
                </div>
            </div>
            <div class="field">
                <label class="label">Slug</label>
                <div class="control">
                    <input class="input" type="text" name="slug" required>
                </div>
            </div>
            <div class="field">
                <label class="label">Content</label>
                <div class="control">
                    <textarea class="textarea" name="content" required></textarea>
                </div>
            </div>
            <div class="field">
                <div class="control">
                    <button type="submit" class="button blue">Create</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
