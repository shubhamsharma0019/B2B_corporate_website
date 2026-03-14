@extends('layouts.app')

@section('title', 'Our Services — SimSun Futronics Inc.')

@section('content')

<!-- ================= HERO ================= -->
<section class="relative py-32 bg-gradient-to-br from-[#061226] via-[#0A1F3D] to-[#0D2C54] overflow-hidden">

    <div class="absolute inset-0 bg-[linear-gradient(rgba(255,255,255,0.03)_1px,transparent_1px),linear-gradient(90deg,rgba(255,255,255,0.03)_1px,transparent_1px)] bg-[size:60px_60px]"></div>

    <div class="relative max-w-7xl mx-auto px-6 text-center">

        <div class="flex justify-center items-center gap-3 mb-6">
            <div class="w-10 h-[2px] bg-[#F0A500]"></div>
            <span class="uppercase tracking-widest text-sm text-[#F0A500] font-mono">
                What We Deliver
            </span>
        </div>

        <h1 class="text-[clamp(2.5rem,6vw,4rem)] font-extrabold text-white leading-tight">
            Core Technology &
            <span class="block text-[#F0A500] mt-3">
                Operational Services
            </span>
        </h1>

        <p class="mt-8 max-w-3xl mx-auto text-lg text-[#B8C8DC] leading-relaxed">
            Structured deployment, field execution, and performance-focused
            solutions for QSR and TSR operators.
        </p>

    </div>
</section>



<!-- ================= SERVICES GRID ================= -->
<section class="py-24 bg-[#0A1628]">
    <div class="max-w-7xl mx-auto px-6 grid md:grid-cols-3 gap-10">

        @forelse($services as $service)

            <a href="{{ route('services.show', $service->slug) }}"
               class="group bg-[#0D1F3C] border border-[#1A6CC4]/30 p-8 rounded-2xl hover:border-[#F0A500] hover:-translate-y-2 transition-all duration-300">

                <h3 class="text-white text-xl font-bold mb-4 group-hover:text-[#F0A500]">
                    {{ $service->title }}
                </h3>

                <p class="text-[#B8C8DC] text-sm leading-relaxed">
                    {{ $service->short_description }}
                </p>

            </a>

        @empty

            <div class="col-span-3 text-center text-[#B8C8DC]">
                No services available yet.
            </div>

        @endforelse

    </div>
</section>

@endsection