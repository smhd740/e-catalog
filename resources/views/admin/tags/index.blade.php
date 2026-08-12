@extends('layouts.mainLayout')

@section('contect')
    <div class="page-header">
        <div>
            <h2 class="page-title">Tags</h2>
            <p class="page-subtitle">Manage product tags used for filtering and labeling.</p>
        </div>
    </div>

    @extends('layouts.mainLayout')

@section('contect')
    <div class="page-header">
        <div>
            <h2 class="page-title">Tags</h2>
            <p class="page-subtitle">Manage product tags used for filtering and labeling.</p>
        </div>
    </div>

    @if (session('success'))
        <div class="alert-success">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            {{ session('success') }}
        </div>
    @endif

    <div>
        <x-button href="{{ route('admin.tags.create') }}">
            Create New Tag
        </x-button>
    </div>

    <div class="table-card">

    {{-- <div>
        <x-button href="{{ route('admin.tags.create') }}">
            Create New Tag
        </x-button>
    </div> --}}

    <div class="table-card">

        <form action="{{ route('admin.tags.index') }}" method="GET">
            <input type="text" name="search_field" class="form-control" value="{{ request('search_field') }}" />
            <button type="submit">Search</button>
        </form>

        <table class="data-table">
            <thead>
                <tr>
                    <th>Tag Info</th>
                    <th>Created At</th>
                    <th class="text-right">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($tags as $tag)
                    <tr>
                        <td>
                            <div class="user-name">{{ $tag->name }}</div>
                            <div class="text-secondary text-xs">{{ $tag->slug }}</div>
                        </td>
                        <td class="text-secondary text-sm">
                            {{ $tag->created_at }}
                        </td>
                        <td>
                            <div class="flex-end-gap-2">
                                <a href="{{ route('admin.tags.edit', $tag->id) }}" class="btn-secondary">Edit</a>
                                <form action="{{ route('admin.tags.destroy', $tag->id) }}" method="post">
                                    @method('DELETE')
                                    @csrf
                                    <button class="btn-danger" type="submit"
                                        onclick="return confirm('Are you sure you want to delete this Tag?')">
                                        Delete
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="text-center text-secondary">No tags found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        {{ $tags->appends(request()->query())->links('pagination::bootstrap-5') }}
    </div>
@endsection
