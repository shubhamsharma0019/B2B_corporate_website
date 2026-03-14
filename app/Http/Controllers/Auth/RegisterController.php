@extends('layouts.app')

@section('title', $service->title . ' — SimSun Futronics Inc.')

@section('content')

<!-- ================= HERO ================= -->
<section class="relative py-32 bg-gradient-to-br from-[#061226] via-[#0A1F3D] to-[#0D2C54] overflow-hidden">

    <!-- Grid Overlay -->
    <div class="absolute inset-0 bg-[linear-gradient(rgba(255,255,255,0.03)_1px,transparent_1px),linear-gradient(90deg,rgba(255,255,255,0.03)_1px,transparent_1px)] bg-[size:60px_60px]"></div>

    <div class="relative max-w-5xl mx-auto px-6 text-center">

        <div class="flex justify-center items-center gap-3 mb-6">
            <div class="w-10 h-[2px] bg-[#F0A500]"></div>
            <span class="uppercase tracking-widest text-sm text-[#F0A500] font-mono">
                Our Service
            </span>
        </div>

        <h1 class="text-[clamp(2.5rem,6vw,4.5rem)] font-extrabold text-white leading-tight">
            {{ $service->title }}
        </h1>

        @if($service->short_description)
            <p class="mt-8 max-w-3xl mx-auto text-lg text-[#B8C8DC] leading-relaxed">
                {{ $service->short_description }}
            </p>
        @endif

    </div>
</section>



<!-- ================= SERVICE CONTENT ================= -->
<section class="py-24 bg-[#0A1628]">
    <div class="max-w-4xl mx-auto px-6">

        <div class="prose prose-invert max-w-none text-[#B8C8DC] leading-relaxed text-lg">

            {!! nl2br(e($service->description)) !!}

        </div>

    </div>
</section>



<!-- ================= CTA SECTION ================= -->
<section class="py-20 bg-gradient-to-r from-[#0D1F3C] via-[#0F4C8A] to-[#0D1F3C] text-center">

    <div class="max-w-4xl mx-auto px-6">

        <h2 class="text-3xl font-bold text-white mb-6">
            Ready to Improve Your Operations?
        </h2>

        <p class="text-[#B8C8DC] mb-8">
            Let’s discuss how {{ $service->title }} can improve your
            store performance and operational efficiency.
        </p>

        <a href="{{ route('contact') }}"
           class="inline-block bg-[#F0A500] text-[#0A1628] font-bold uppercase px-8 py-4 rounded-md hover:scale-105 transition-all duration-300">
            Book Free Consultation
        </a>

    </div>

</section>

@endsection