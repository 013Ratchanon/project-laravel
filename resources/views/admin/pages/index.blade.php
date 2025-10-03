@extends('layouts.admin-one')

@section('title', 'Pages')

@section('content')
<div class="card has-table">
    <header class="card-header">
        <p class="card-header-title">
            <span class="icon"><i class="mdi mdi-file-document-outline"></i></span>
            Pages
        </p>
        <a href="{{ route('admin.pages.create') }}" class="card-header-icon">
            <span class="icon"><i class="mdi mdi-plus"></i></span>
        </a>
    </header>
    <div class="card-content">
        <table>
            <thead>
            <tr>
                <th>Title</th>
                <th>Slug</th>
                <th></th>
            </tr>
            </thead>
            <tbody>
            @foreach ($pages as $page)
                <tr>
                    <td data-label="Title">{{ $page->title }}</td>
                    <td data-label="Slug">{{ $page->slug }}</td>
                    <td class="actions-cell">
                        <div class="buttons right nowrap">
                            <a href="{{ route('admin.pages.edit', $page) }}" class="button small blue">
                                <span class="icon"><i class="mdi mdi-pencil"></i></span>
                            </a>
                            <form action="{{ route('admin.pages.destroy', $page) }}" method="POST" class="inline-block">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="button small red">
                                    <span class="icon"><i class="mdi mdi-trash-can"></i></span>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
