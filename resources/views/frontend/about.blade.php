@extends('layouts.app')

@section('title', 'About Us — SimSun Futronics Inc.')

@section('content')

<!-- ================= HERO ================= -->
<section class="relative py-32 bg-gradient-to-br from-[#061226] via-[#0A1F3D] to-[#0D2C54] overflow-hidden">

    <div class="absolute inset-0 bg-[linear-gradient(rgba(255,255,255,0.03)_1px,transparent_1px),linear-gradient(90deg,rgba(255,255,255,0.03)_1px,transparent_1px)] bg-[size:60px_60px]"></div>

    <div class="relative max-w-7xl mx-auto px-6 text-center">

        <div class="flex justify-center items-center gap-3 mb-6">
            <div class="w-10 h-[2px] bg-[#F0A500]"></div>
            <span class="uppercase tracking-widest text-sm text-[#F0A500] font-mono">
                Who We Are
            </span>
        </div>

        <h1 class="text-[clamp(2.5rem,6vw,4.5rem)] font-extrabold text-white leading-tight">
            Built by Operators.
            <span class="text-[#F0A500] block mt-3">
                Designed for Performance.
            </span>
        </h1>

        <p class="mt-8 max-w-3xl mx-auto text-lg text-[#B8C8DC] leading-relaxed">
            SimSun Futronics Inc. was founded with a clear mission —
            to bridge the gap between technology deployment and real-world QSR operations.
        </p>

    </div>
</section>


<!-- ================= COMPANY STORY ================= -->
<section class="py-24 bg-[#0A1628]">
    <div class="max-w-7xl mx-auto px-6 grid md:grid-cols-2 gap-16 items-center">

        <div>
            <h2 class="text-4xl font-extrabold text-white leading-tight">
                70+ Years of Combined
                <span class="text-[#F0A500]">QSR Experience</span>
            </h2>

            <p class="mt-8 text-[#B8C8DC] leading-relaxed">
                Our leadership team has worked across multiple continents,
                brands, and operational environments.
                We understand QSR performance from the inside — not just from a technical perspective.
            </p>

            <p class="mt-6 text-[#B8C8DC] leading-relaxed">
                From store-level execution to multi-unit operations,
                we combine technology expertise with operational discipline.
            </p>
        </div>

        <div class="bg-[#0D1F3C] border border-[#1A6CC4]/30 p-10 rounded-2xl">
            <div class="text-6xl font-extrabold text-[#F0A500] mb-4">70+</div>
            <p class="text-white font-semibold text-xl mb-3">
                Years Combined Experience
            </p>
            <p class="text-[#B8C8DC] text-sm">
                Across QSR chains, independent operators,
                international markets, and structured franchise systems.
            </p>
        </div>

    </div>
</section>


<!-- ================= OUR APPROACH ================= -->
<section class="py-24 bg-[#060E1A]">
    <div class="max-w-7xl mx-auto px-6 text-center mb-16">
        <h2 class="text-4xl font-extrabold text-white">
            Our <span class="text-[#F0A500]">Approach</span>
        </h2>
        <p class="text-[#B8C8DC] mt-4 max-w-2xl mx-auto">
            We don't just install technology — we optimize performance.
        </p>
    </div>

    <div class="max-w-7xl mx-auto px-6 grid md:grid-cols-3 gap-10">

        <div class="bg-[#0D1F3C] p-8 rounded-xl border border-[#1A6CC4]/30 hover:border-[#F0A500] transition-all">
            <h3 class="text-white text-xl font-bold mb-4">Field Execution</h3>
            <p class="text-[#B8C8DC] text-sm">
                On-site deployment, hands-on implementation,
                and real-world troubleshooting.
            </p>
        </div>

        <div class="bg-[#0D1F3C] p-8 rounded-xl border border-[#1A6CC4]/30 hover:border-[#F0A500] transition-all">
            <h3 class="text-white text-xl font-bold mb-4">Performance Focus</h3>
            <p class="text-[#B8C8DC] text-sm">
                Every system is measured against operational efficiency
                and bottom-line impact.
            </p>
        </div>

        <div class="bg-[#0D1F3C] p-8 rounded-xl border border-[#1A6CC4]/30 hover:border-[#F0A500] transition-all">
            <h3 class="text-white text-xl font-bold mb-4">Structured Consulting</h3>
            <p class="text-[#B8C8DC] text-sm">
                Clear assessments, technology audits,
                and structured performance reviews.
            </p>
        </div>

    </div>
</section>


<!-- ================= VALUES ================= -->
<section class="py-24 bg-[#0A1628]">
    <div class="max-w-6xl mx-auto px-6 text-center">

        <h2 class="text-4xl font-extrabold text-white mb-10">
            What Sets Us Apart
        </h2>

        <div class="grid md:grid-cols-2 gap-12 text-left">

            <div>
                <h4 class="text-[#F0A500] font-bold uppercase mb-3">Operational Mindset</h4>
                <p class="text-[#B8C8DC] text-sm leading-relaxed">
                    We understand store-level pressures and decision-making realities.
                </p>
            </div>

            <div>
                <h4 class="text-[#F0A500] font-bold uppercase mb-3">Technology Discipline</h4>
                <p class="text-[#B8C8DC] text-sm leading-relaxed">
                    Structured deployment, compliance awareness,
                    and enterprise-grade implementation.
                </p>
            </div>

            <div>
                <h4 class="text-[#F0A500] font-bold uppercase mb-3">Independent & Objective</h4>
                <p class="text-[#B8C8DC] text-sm leading-relaxed">
                    We recommend what works — not what vendors push.
                </p>
            </div>

            <div>
                <h4 class="text-[#F0A500] font-bold uppercase mb-3">Performance Driven</h4>
                <p class="text-[#B8C8DC] text-sm leading-relaxed">
                    Technology must improve speed, cost control,
                    and operational consistency.
                </p>
            </div>

        </div>

    </div>
</section>


<!-- ================= FINAL CTA ================= -->
<section class="py-24 bg-gradient-to-br from-[#0D1F3C] via-[#0F4C8A] to-[#0D1F3C] text-center">
    <div class="max-w-4xl mx-auto px-6">

        <h2 class="text-4xl font-extrabold text-white leading-tight">
            Let’s Improve Your
            <span class="text-[#F0A500]">Operational Performance</span>
        </h2>

        <p class="text-[#B8C8DC] mt-6">
            Book your free consultation and see how structured technology
            deployment can improve your store performance.
        </p>

        <div class="mt-10 flex justify-center gap-6">
            <a href="{{ route('contact') }}"
               class="px-8 py-4 bg-[#F0A500] text-[#0A1628] font-bold uppercase rounded-md hover:scale-105 transition">
                Book Consultation
            </a>

            <a href="{{ route('services') }}"
               class="px-8 py-4 border border-[#F0A500] text-[#F0A500] font-bold uppercase rounded-md hover:bg-[#F0A500] hover:text-[#0A1628] transition">
                View Services
            </a>
        </div>

    </div>
</section>

@endsection