@extends('layouts.app')

@section('title', 'Cabling & Infrastructure — SimSun Futronics Inc.')

@section('content')

<!-- ================= HERO ================= -->
<section class="relative py-32 bg-gradient-to-br from-[#061226] via-[#0A1F3D] to-[#0D2C54] overflow-hidden">

    <div class="absolute inset-0 bg-[linear-gradient(rgba(255,255,255,0.03)_1px,transparent_1px),linear-gradient(90deg,rgba(255,255,255,0.03)_1px,transparent_1px)] bg-[size:60px_60px]"></div>

    <div class="relative max-w-7xl mx-auto px-6">

        <div class="flex items-center gap-3 mb-6">
            <div class="w-10 h-[2px] bg-[#F0A500]"></div>
            <span class="uppercase tracking-widest text-sm text-[#F0A500] font-mono">
                New Builds & Renovations
            </span>
        </div>

        <h1 class="text-[clamp(2.5rem,6vw,4.5rem)] font-extrabold text-white leading-tight">
            Cabling &
            <span class="block text-[#F0A500] mt-3">
                Infrastructure
            </span>
        </h1>

        <p class="mt-8 max-w-3xl text-lg text-[#B8C8DC] leading-relaxed">
            Structured low-voltage cabling and infrastructure solutions
            designed for modern QSR and multi-location restaurant environments.
        </p>

    </div>
</section>



<!-- ================= OVERVIEW ================= -->
<section class="py-24 bg-[#0A1628]">
    <div class="max-w-7xl mx-auto px-6 grid md:grid-cols-2 gap-16 items-center">

        <div>
            <h2 class="text-3xl font-extrabold text-white mb-6">
                Technology Starts with Strong Infrastructure
            </h2>

            <p class="text-[#B8C8DC] leading-relaxed mb-6">
                Reliable infrastructure is the backbone of POS systems,
                digital menu boards, drive-thru timers, and security systems.
            </p>

            <p class="text-[#B8C8DC] leading-relaxed">
                We design and install structured cabling systems that ensure
                clean layouts, minimal interference, and long-term stability.
            </p>
        </div>

        <div class="bg-[#0D1F3C] border border-[#1A6CC4]/30 p-10 rounded-2xl">
            <h3 class="text-white text-xl font-bold mb-6">
                What We Provide
            </h3>

            <ul class="space-y-4 text-[#B8C8DC] text-sm">
                <li>• Structured Cat6 / Cat6A Cabling</li>
                <li>• Rack & Patch Panel Installation</li>
                <li>• Device Relocation & Rewiring</li>
                <li>• Drive-Thru Lane Wiring</li>
                <li>• Security Camera Cabling</li>
                <li>• Renovation & Retrofit Projects</li>
            </ul>
        </div>

    </div>
</section>



<!-- ================= BENEFITS ================= -->
<section class="py-24 bg-[#060E1A]">
    <div class="max-w-7xl mx-auto px-6 text-center mb-16">
        <h2 class="text-4xl font-extrabold text-white">
            Why Structured Cabling <span class="text-[#F0A500]">Matters</span>
        </h2>
    </div>

    <div class="max-w-7xl mx-auto px-6 grid md:grid-cols-3 gap-10">

        <div class="bg-[#0D1F3C] p-8 rounded-xl border border-[#1A6CC4]/30">
            <h3 class="text-white font-bold mb-4">System Reliability</h3>
            <p class="text-[#B8C8DC] text-sm">
                Clean wiring reduces signal interference and downtime.
            </p>
        </div>

        <div class="bg-[#0D1F3C] p-8 rounded-xl border border-[#1A6CC4]/30">
            <h3 class="text-white font-bold mb-4">Scalability</h3>
            <p class="text-[#B8C8DC] text-sm">
                Infrastructure designed to support future technology upgrades.
            </p>
        </div>

        <div class="bg-[#0D1F3C] p-8 rounded-xl border border-[#1A6CC4]/30">
            <h3 class="text-white font-bold mb-4">Professional Compliance</h3>
            <p class="text-[#B8C8DC] text-sm">
                Meets franchisor standards and safety requirements.
            </p>
        </div>

    </div>
</section>



<!-- ================= DEPLOYMENT PROCESS ================= -->
<section class="py-24 bg-[#0A1628]">
    <div class="max-w-6xl mx-auto px-6 text-center">

        <h2 class="text-4xl font-extrabold text-white mb-12">
            Our Installation Process
        </h2>

        <div class="grid md:grid-cols-4 gap-8 text-left">

            <div>
                <h4 class="text-[#F0A500] font-bold mb-2">01 Assessment</h4>
                <p class="text-[#B8C8DC] text-sm">
                    Site inspection and infrastructure planning.
                </p>
            </div>

            <div>
                <h4 class="text-[#F0A500] font-bold mb-2">02 Design</h4>
                <p class="text-[#B8C8DC] text-sm">
                    Structured wiring layout and cable routing plan.
                </p>
            </div>

            <div>
                <h4 class="text-[#F0A500] font-bold mb-2">03 Installation</h4>
                <p class="text-[#B8C8DC] text-sm">
                    Clean mounting, labeling, and secure cable management.
                </p>
            </div>

            <div>
                <h4 class="text-[#F0A500] font-bold mb-2">04 Testing</h4>
                <p class="text-[#B8C8DC] text-sm">
                    Line testing and performance verification.
                </p>
            </div>

        </div>

    </div>
</section>



<!-- ================= CTA ================= -->
<section class="py-24 bg-gradient-to-br from-[#0D1F3C] via-[#0F4C8A] to-[#0D1F3C] text-center">
    <div class="max-w-4xl mx-auto px-6">

        <h2 class="text-4xl font-extrabold text-white">
            Build a Strong Technology Foundation
        </h2>

        <p class="text-[#B8C8DC] mt-6">
            Book a free consultation to evaluate your current infrastructure
            and plan for scalable growth.
        </p>

        <div class="mt-10 flex justify-center gap-6">
            <a href="{{ route('contact') }}"
               class="px-8 py-4 bg-[#F0A500] text-[#0A1628] font-bold uppercase rounded-md hover:scale-105 transition">
                Book Consultation
            </a>

            <a href="{{ route('services') }}"
               class="px-8 py-4 border border-[#F0A500] text-[#F0A500] font-bold uppercase rounded-md hover:bg-[#F0A500] hover:text-[#0A1628] transition">
                View All Services
            </a>
        </div>

    </div>
</section>

@endsection