@extends('layouts.app')

@section('title', 'Manage Services')

@section('content')

<section class="py-24 bg-[#0A1628] min-h-screen">

    <div class="max-w-6xl mx-auto px-6">

        <!-- Header -->
        <div class="flex justify-between items-center mb-10">
            <h1 class="text-3xl font-bold text-white">
                Manage Services
            </h1>

            <a href="{{ route('admin.services.create') }}"
               class="bg-[#F0A500] hover:bg-yellow-400 text-black font-bold px-5 py-2 rounded-lg transition">
                + Add Service
            </a>
        </div>

        <!-- Success Message -->
        @if(session('success'))
            <div class="mb-6 p-4 rounded bg-green-600/20 border border-green-500 text-green-400">
                {{ session('success') }}
            </div>
        @endif

        <!-- Table Container -->
        <div class="bg-[#0D1F3C] border border-[#1A6CC4]/30 rounded-2xl overflow-hidden">

            <table class="w-full text-left">

                <thead class="bg-[#061226] text-[#F0A500] uppercase text-sm">
                    <tr>
                        <th class="px-6 py-4">Title</th>
                        <th class="px-6 py-4">Slug</th>
                        <th class="px-6 py-4 text-right">Actions</th>
                    </tr>
                </thead>

                <tbody class="text-[#B8C8DC] text-sm">

                    @forelse($services as $service)

                        <tr class="border-t border-[#1A6CC4]/20 hover:bg-[#1A6CC4]/10 transition">

                            <td class="px-6 py-4 font-semibold text-white">
                                {{ $service->title }}
                            </td>

                            <td class="px-6 py-4 text-gray-400">
                                {{ $service->slug }}
                            </td>

                            <td class="px-6 py-4 text-right">

                                <div class="flex justify-end gap-4">

                                    <a href="{{ route('admin.services.edit', $service->id) }}"
                                       class="text-yellow-400 hover:text-yellow-300 transition">
                                        Edit
                                    </a>

                                    <form action="{{ route('admin.services.destroy', $service->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Are you sure?')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="text-red-400 hover:text-red-300 transition">
                                            Delete
                                        </button>

                                    </form>

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="3" class="px-6 py-12 text-center text-gray-400">
                                No services found.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</section>

@endsection