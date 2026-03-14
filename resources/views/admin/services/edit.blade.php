@extends('layouts.app')

@section('content')

<div class="max-w-4xl mx-auto py-20">

    <h1 class="text-white text-2xl mb-6">Edit Service</h1>

    <form method="POST" action="{{ route('admin.services.update', $service->id) }}">
        @csrf
        @method('PUT')

        <input name="title" value="{{ $service->title }}"
               class="w-full mb-4 p-3 bg-[#0D1F3C] text-white rounded">

        <textarea name="short_description"
                  class="w-full mb-4 p-3 bg-[#0D1F3C] text-white rounded">{{ $service->short_description }}</textarea>

        <textarea name="description"
                  class="w-full mb-6 p-3 bg-[#0D1F3C] text-white rounded">{{ $service->description }}</textarea>

        <button class="bg-[#F0A500] px-6 py-3 rounded font-bold">
            Update
        </button>

    </form>

</div>

@endsection