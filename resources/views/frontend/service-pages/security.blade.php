@extends('layouts.app')

@section('title', 'Security & Loss Prevention — SimSun Futronics Inc.')

@section('content')

<!-- ================= HERO ================= -->
<section class="relative py-32 bg-gradient-to-br from-[#061226] via-[#0A1F3D] to-[#0D2C54] overflow-hidden">

    <div class="absolute inset-0 bg-[linear-gradient(rgba(255,255,255,0.03)_1px,transparent_1px),linear-gradient(90deg,rgba(255,255,255,0.03)_1px,transparent_1px)] bg-[size:60px_60px]"></div>

    <div class="relative max-w-7xl mx-auto px-6">

        <div class="flex items-center gap-3 mb-6">
            <div class="w-10 h-[2px] bg-[#F0A500]"></div>
            <span class="uppercase tracking-widest text-sm text-[#F0A500] font-mono">
                Multi-Site Capable Systems
            </span>
        </div>

        <h1 class="text-[clamp(2.5rem,6vw,4.5rem)] font-extrabold text-white leading-tight">
            Security &
            <span class="block text-[#F0A500] mt-3">
                Loss Prevention
            </span>
        </h1>

        <p class="mt-8 max-w-3xl text-lg text-[#B8C8DC] leading-relaxed">
            Structured video surveillance, NVR systems, and remote monitoring
            solutions designed specifically for QSR and multi-location operators.
        </p>

    </div>
</section>



<!-- ================= OVERVIEW ================= -->
<section class="py-24 bg-[#0A1628]">
    <div class="max-w-7xl mx-auto px-6 grid md:grid-cols-2 gap-16 items-center">

        <div>
            <h2 class="text-3xl font-extrabold text-white mb-6">
                Protect Your Assets. Protect Your Profit.
            </h2>

            <p class="text-[#B8C8DC] leading-relaxed mb-6">
                In high-volume QSR environments, security is directly tied
                to operational stability and financial performance.
            </p>

            <p class="text-[#B8C8DC] leading-relaxed">
                We deploy structured surveillance systems that provide visibility,
                accountability, and compliance support across all store locations.
            </p>
        </div>

        <div class="bg-[#0D1F3C] border border-[#1A6CC4]/30 p-10 rounded-2xl">
            <h3 class="text-white text-xl font-bold mb-6">
                What We Deliver
            </h3>

            <ul class="space-y-4 text-[#B8C8DC] text-sm">
                <li>• Indoor & Outdoor CCTV Installation</li>
                <li>• NVR / DVR Configuration</li>
                <li>• Remote Multi-Site Monitoring</li>
                <li>• Loss Prevention Camera Placement Strategy</li>
                <li>• Secure Network Configuration</li>
                <li>• Compliance Documentation Support</li>
            </ul>
        </div>

    </div>
</section>



<!-- ================= BENEFITS ================= -->
<section class="py-24 bg-[#060E1A]">
    <div class="max-w-7xl mx-auto px-6 text-center mb-16">
        <h2 class="text-4xl font-extrabold text-white">
            Why Security Infrastructure <span class="text-[#F0A500]">Matters</span>
        </h2>
    </div>

    <div class="max-w-7xl mx-auto px-6 grid md:grid-cols-3 gap-10">

        <div class="bg-[#0D1F3C] p-8 rounded-xl border border-[#1A6CC4]/30">
            <h3 class="text-white font-bold mb-4">Reduce Internal Shrinkage</h3>
            <p class="text-[#B8C8DC] text-sm">
                Visible and properly placed cameras reduce operational leakage.
            </p>
        </div>

        <div class="bg-[#0D1F3C] p-8 rounded-xl border border-[#1A6CC4]/30">
            <h3 class="text-white font-bold mb-4">Incident Documentation</h3>
            <p class="text-[#B8C8DC] text-sm">
                High-quality footage supports dispute resolution and compliance audits.
            </p>
        </div>

        <div class="bg-[#0D1F3C] p-8 rounded-xl border border-[#1A6CC4]/30">
            <h3 class="text-white font-bold mb-4">Multi-Location Oversight</h3>
            <p class="text-[#B8C8DC] text-sm">
                Centralized monitoring for operators managing multiple stores.
            </p>
        </div>

    </div>
</section>



<!-- ================= DEPLOYMENT PROCESS ================= -->
<section class="py-24 bg-[#0A1628]">
    <div class="max-w-6xl mx-auto px-6 text-center">

        <h2 class="text-4xl font-extrabold text-white mb-12">
            Our Deployment Framework
        </h2>

        <div class="grid md:grid-cols-4 gap-8 text-left">

            <div>
                <h4 class="text-[#F0A500] font-bold mb-2">01 Site Review</h4>
                <p class="text-[#B8C8DC] text-sm">
                    Security risk assessment and blind spot analysis.
                </p>
            </div>

            <div>
                <h4 class="text-[#F0A500] font-bold mb-2">02 System Design</h4>
                <p class="text-[#B8C8DC] text-sm">
                    Camera layout planning and hardware specification.
                </p>
            </div>

            <div>
                <h4 class="text-[#F0A500] font-bold mb-2">03 Installation</h4>
                <p class="text-[#B8C8DC] text-sm">
                    Structured wiring, mounting, and NVR configuration.
                </p>
            </div>

            <div>
                <h4 class="text-[#F0A500] font-bold mb-2">04 Optimization</h4>
                <p class="text-[#B8C8DC] text-sm">
                    Testing, calibration, and remote access setup.
                </p>
            </div>

        </div>

    </div>
</section>



<!-- ================= CTA ================= -->
<section class="py-24 bg-gradient-to-br from-[#0D1F3C] via-[#0F4C8A] to-[#0D1F3C] text-center">
    <div class="max-w-4xl mx-auto px-6">

        <h2 class="text-4xl font-extrabold text-white">
            Strengthen Your Security Infrastructure
        </h2>

        <p class="text-[#B8C8DC] mt-6">
            Book a free consultation and evaluate your current
            surveillance and loss prevention setup.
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