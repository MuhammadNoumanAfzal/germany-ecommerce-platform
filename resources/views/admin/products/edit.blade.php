@extends('admin.layouts.app')

@section('title', 'Edit Product | Maison MEHAAJ')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div>
            <a href="{{ route('admin.products.index') }}" class="inline-flex items-center gap-1.5 text-xs text-stone-500 hover:text-stone-900 dark:hover:text-white mb-1">
                <i data-lucide="arrow-left" class="w-3.5 h-3.5"></i>
                <span>Back to Products</span>
            </a>
            <h1 class="text-2xl font-bold text-espresso-950 dark:text-white tracking-tight">Edit: {{ $product->name }}</h1>
        </div>
    </div>

    @include('admin.products._form', ['product' => $product])
</div>
@endsection
