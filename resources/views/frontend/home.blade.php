@extends('layouts.app')

@section('title', 'SimSun Futronics Inc. — QSR Technology & Operational Performance')

@section('content')

<!-- ================= HERO ================= -->
<section class="relative min-h-screen flex items-center overflow-hidden bg-gradient-to-br from-[#061226] via-[#0A1F3D] to-[#0D2C54]">

    <!-- Glow Effects -->
    <div class="absolute -top-40 -right-40 w-[600px] h-[600px] bg-[#1A6CC4] opacity-20 blur-[180px] rounded-full"></div>
    <div class="absolute bottom-0 left-0 w-[500px] h-[500px] bg-[#F0A500] opacity-10 blur-[150px] rounded-full"></div>

    <!-- Grid Overlay -->
    <div class="absolute inset-0 bg-[linear-gradient(rgba(255,255,255,0.03)_1px,transparent_1px),linear-gradient(90deg,rgba(255,255,255,0.03)_1px,transparent_1px)] bg-[size:60px_60px]"></div>

    <div class="relative max-w-7xl mx-auto px-6 pt-32 pb-24">

        <div class="flex items-center gap-3 mb-8">
            <div class="w-10 h-[2px] bg-[#F0A500]"></div>
            <span class="uppercase tracking-widest text-sm text-[#F0A500] font-mono">
                Canada’s QSR Technology Partner
            </span>
        </div>

        <h1 class="font-extrabold leading-[1.05] text-white text-[clamp(3rem,7vw,6rem)]">
            QSR Technology <br>
            <span class="text-[#F0A500]">& Operational</span> <br>
            Performance —
            <span class="block text-[#3A8DDE] mt-4">
                Delivered in the Field
            </span>
        </h1>

        <p class="mt-10 text-lg text-[#B8C8DC] max-w-2xl leading-relaxed">
            We help QSR and TSR operators modernize store technology,
            improve speed-of-service, and reduce operational leakage
            through proven systems and field execution.
        </p>

        <div class="mt-12 flex flex-wrap gap-6">
            <a href="{{ route('contact') }}"
               class="px-8 py-4 bg-[#F0A500] text-[#0A1628] font-bold uppercase tracking-wide rounded-md shadow-lg hover:scale-105 transition-all duration-300">
                Book Free Consultation
            </a>

            <a href="{{ route('services') }}"
               class="px-8 py-4 border border-[#F0A500] text-[#F0A500] font-bold uppercase tracking-wide rounded-md hover:bg-[#F0A500] hover:text-[#0A1628] transition-all duration-300">
                Explore Services
            </a>
        </div>

        <div class="mt-16 flex items-center gap-6">
            <div class="text-4xl font-extrabold text-[#F0A500]">70+</div>
            <div class="text-[#B8C8DC] text-sm uppercase tracking-wider">
                Years of Combined QSR Experience
            </div>
        </div>

    </div>
</section>


<!-- ================= STATS ================= -->
<section class="bg-gradient-to-r from-[#0D1F3C] via-[#0F4C8A] to-[#0D1F3C] py-16">
    <div class="max-w-7xl mx-auto px-6 grid md:grid-cols-4 gap-10 text-center">

        <div>
            <div class="text-5xl font-extrabold text-[#F0A500]">70+</div>
            <div class="text-sm uppercase text-[#B8C8DC] mt-2">Years Combined Experience</div>
        </div>

        <div>
            <div class="text-5xl font-extrabold text-[#F0A500]">9</div>
            <div class="text-sm uppercase text-[#B8C8DC] mt-2">Technology Service Areas</div>
        </div>

        <div>
            <div class="text-5xl font-extrabold text-[#F0A500]">100%</div>
            <div class="text-sm uppercase text-[#B8C8DC] mt-2">Field-Tested Solutions</div>
        </div>

        <div>
            <div class="text-5xl font-extrabold text-[#F0A500]">Free</div>
            <div class="text-sm uppercase text-[#B8C8DC] mt-2">First Consultation</div>
        </div>

    </div>
</section>


<!-- ================= MARKET REALITY ================= -->
<section class="py-24 bg-[#0A1628]">
    <div class="max-w-7xl mx-auto px-6 grid md:grid-cols-2 gap-16">

        <div>
            <h2 class="text-4xl font-extrabold text-white leading-tight">
                QSR Margins Are <span class="text-[#F0A500]">Under Pressure</span> —
                Technology & Process Must Work Together
            </h2>
        </div>

        <div class="text-[#B8C8DC] space-y-6 leading-relaxed">
            <p>
                Rising food costs, increasing labour expenses, higher aggregator commissions,
                and stricter franchisor standards are putting pressure on store-level profitability.
            </p>

            <p>
                Many operators are facing shrinking margins and rising technology complexity.
            </p>

            <p class="text-white font-semibold border-l-4 border-[#F0A500] pl-4">
                SimSun Futronics Inc. helps operators turn these pressures
                into measurable operational gains.
            </p>
        </div>

    </div>
</section>


<!-- ================= FINAL CTA ================= -->
<section class="py-24 bg-gradient-to-br from-[#0D1F3C] via-[#0F4C8A] to-[#0D1F3C] text-center">
    <div class="max-w-4xl mx-auto px-6">

        <h2 class="text-4xl font-extrabold text-white leading-tight">
            First Consultation —
            <span class="text-[#F0A500]">On-Site or Virtual — Absolutely Free</span>
        </h2>

        <p class="text-[#B8C8DC] mt-6">
            If you are facing operational challenges,
            we are ready to help.
        </p>

        <div class="mt-10 flex justify-center gap-6">
            <a href="{{ route('contact') }}"
               class="px-8 py-4 bg-[#F0A500] text-[#0A1628] font-bold uppercase rounded-md hover:scale-105 transition">
                Book Consultation
            </a>

            <a href="{{ route('contact') }}"
               class="px-8 py-4 border border-[#F0A500] text-[#F0A500] font-bold uppercase rounded-md hover:bg-[#F0A500] hover:text-[#0A1628] transition">
                Talk to an Expert
            </a>
        </div>

    </div>
</section>

@endsection