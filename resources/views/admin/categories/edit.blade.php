@extends('layouts.admin')

@section('headTitle' , 'Edit Category')

@section('title', 'Edit Category')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="h4">Edit Category: {{ $category->name }}</h2>
        <a href="{{ route('admin.categories.index') }}" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left"></i> Back to Categories
        </a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <form action="{{ route('admin.categories.update', $category) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="name" class="form-label">Category Name *</label>
                    <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $category->name) }}" required>
                    <small class="text-muted">Current slug: <strong>{{ $category->slug }}</strong> (will update automatically)</small>
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="description" class="form-label">Description (Optional)</label>
                    <textarea name="description" id="description" rows="4"  class="form-control @error('description') is-invalid @enderror">
                        {{ old('description', $category->description) }}
                    </textarea>
                    @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="alert alert-warning">
                    <i class="fas fa-info-circle"></i> 
                    <strong>Note:</strong> Editing this category will affect all products associated with it.
                    @if($category->products_count > 0)
                        <span class="badge bg-warning text-dark">{{ $category->products_count }} products</span> are currently in this category.
                    @endif
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-amber">
                        <i class="fas fa-save"></i> Update Category
                    </button>
                    <a href="{{ route('admin.categories.index') }}" class="btn btn-outline-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
@endsection