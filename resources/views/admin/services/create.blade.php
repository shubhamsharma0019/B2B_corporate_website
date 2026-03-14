@extends('layouts.app')

@section('content')

<div class="max-w-4xl mx-auto py-20">

    <h1 class="text-white text-2xl mb-6">Create Service</h1>

    <form method="POST" action="{{ route('admin.services.store') }}">
        @csrf

        <input name="title" placeholder="Title"
               class="w-full mb-4 p-3 bg-[#0D1F3C] text-white rounded">

        <textarea name="short_description" placeholder="Short Description"
                  class="w-full mb-4 p-3 bg-[#0D1F3C] text-white rounded"></textarea>

        <textarea name="description" placeholder="Full Description"
                  class="w-full mb-6 p-3 bg-[#0D1F3C] text-white rounded"></textarea>

        <button class="bg-[#F0A500] px-6 py-3 rounded font-bold">
            Save
        </button>

    </form>

</div>

@endsection