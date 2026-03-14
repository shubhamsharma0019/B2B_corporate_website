@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('content')

<section class="min-h-screen bg-[#0A1628] py-20">

    <div class="max-w-7xl mx-auto px-6">

        <h1 class="text-3xl font-bold text-white mb-10">
            Admin Dashboard
        </h1>

        <!-- ================= STATS CARDS ================= -->
        <div class="grid md:grid-cols-2 gap-8 mb-12">

            <!-- Total Services -->
            <div class="bg-[#0D1F3C] p-8 rounded-2xl border border-[#1A6CC4]/30">
                <h2 class="text-[#F0A500] text-lg mb-2">Total Services</h2>
                <p class="text-4xl font-bold text-white">
                    {{ $totalServices }}
                </p>
            </div>

            <!-- Total Contacts -->
            <div class="bg-[#0D1F3C] p-8 rounded-2xl border border-[#1A6CC4]/30">
                <h2 class="text-[#F0A500] text-lg mb-2">Total Contacts</h2>
                <p class="text-4xl font-bold text-white">
                    {{ $totalContacts }}
                </p>
            </div>

        </div>

        <!-- ================= RECENT CONTACTS ================= -->
        <div class="bg-[#0D1F3C] p-8 rounded-2xl border border-[#1A6CC4]/30">

            <h2 class="text-white text-xl font-bold mb-6">
                Recent Contact Messages
            </h2>

            @forelse($recentContacts as $contact)

                <div class="border-b border-[#1A6CC4]/20 py-4">

                    <p class="text-white font-semibold">
                        {{ $contact->name }}
                    </p>

                    <p class="text-[#B8C8DC] text-sm">
                        {{ $contact->email }}
                    </p>

                    <p class="text-[#F0A500] text-sm mt-2">
                        {{ \Illuminate\Support\Str::limit($contact->message, 80) }}
                    </p>

                    <p class="text-gray-400 text-xs mt-1">
                        {{ $contact->created_at->format('d M Y') }}
                    </p>

                </div>

            @empty

                <p class="text-[#B8C8DC]">
                    No contact messages yet.
                </p>

            @endforelse

        </div>

    </div>

</section>

@endsection