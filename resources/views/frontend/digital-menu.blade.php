@extends('layouts.app')

@section('title', 'Digital Menu Boards — SimSun Futronics Inc.')

@section('content')

<!-- ================= HERO ================= -->
<section class="relative py-32 bg-gradient-to-br from-[#061226] via-[#0A1F3D] to-[#0D2C54] overflow-hidden">

    <div class="absolute inset-0 bg-[linear-gradient(rgba(255,255,255,0.03)_1px,transparent_1px),linear-gradient(90deg,rgba(255,255,255,0.03)_1px,transparent_1px)] bg-[size:60px_60px]"></div>

    <div class="relative max-w-7xl mx-auto px-6">

        <div class="flex items-center gap-3 mb-6">
            <div class="w-10 h-[2px] bg-[#F0A500]"></div>
            <span class="uppercase tracking-widest text-sm text-[#F0A500] font-mono">
                Cloud Managed Displays
            </span>
        </div>

        <h1 class="text-[clamp(2.5rem,6vw,4.5rem)] font-extrabold text-white leading-tight">
            Digital Menu Boards
            <span class="block text-[#F0A500] mt-3">
                Built for Performance & Control
            </span>
        </h1>

        <p class="mt-8 max-w-3xl text-lg text-[#B8C8DC] leading-relaxed">
            Indoor and outdoor digital menu board solutions with centralized
            content management, POS integration, and performance optimization.
        </p>

    </div>
</section>


<!-- ================= OVERVIEW ================= -->
<section class="py-24 bg-[#0A1628]">
    <div class="max-w-7xl mx-auto px-6 grid md:grid-cols-2 gap-16 items-center">

        <div>
            <h2 class="text-3xl font-extrabold text-white mb-6">
                Modernize Your Storefront
            </h2>

            <p class="text-[#B8C8DC] leading-relaxed mb-6">
                Digital menu boards allow QSR operators to control pricing,
                promotions, and brand messaging in real-time across multiple locations.
            </p>

            <p class="text-[#B8C8DC] leading-relaxed">
                We provide structured deployment, display installation,
                system integration, and centralized CMS management.
            </p>
        </div>

        <div class="bg-[#0D1F3C] border border-[#1A6CC4]/30 p-10 rounded-2xl">
            <h3 class="text-white text-xl font-bold mb-6">
                What We Deliver
            </h3>

            <ul class="space-y-4 text-[#B8C8DC] text-sm">
                <li>• Indoor & Outdoor Display Installation</li>
                <li>• Cloud-Based Content Management</li>
                <li>• POS Integration</li>
                <li>• Scheduled Promotions & Dayparting</li>
                <li>• Multi-Location Sync</li>
                <li>• Hardware & Media Player Configuration</li>
            </ul>
        </div>

    </div>
</section>


<!-- ================= BENEFITS ================= -->
<section class="py-24 bg-[#060E1A]">
    <div class="max-w-7xl mx-auto px-6 text-center mb-16">
        <h2 class="text-4xl font-extrabold text-white">
            Operational <span class="text-[#F0A500]">Benefits</span>
        </h2>
    </div>

    <div class="max-w-7xl mx-auto px-6 grid md:grid-cols-3 gap-10">

        <div class="bg-[#0D1F3C] p-8 rounded-xl border border-[#1A6CC4]/30">
            <h3 class="text-white font-bold mb-4">Real-Time Updates</h3>
            <p class="text-[#B8C8DC] text-sm">
                Instantly update pricing and promotions across all locations.
            </p>
        </div>

        <div class="bg-[#0D1F3C] p-8 rounded-xl border border-[#1A6CC4]/30">
            <h3 class="text-white font-bold mb-4">Improved Order Accuracy</h3>
            <p class="text-[#B8C8DC] text-sm">
                Clear digital visuals reduce miscommunication at the counter.
            </p>
        </div>

        <div class="bg-[#0D1F3C] p-8 rounded-xl border border-[#1A6CC4]/30">
            <h3 class="text-white font-bold mb-4">Revenue Optimization</h3>
            <p class="text-[#B8C8DC] text-sm">
                Promote high-margin items dynamically based on daypart.
            </p>
        </div>

    </div>
</section>


<!-- ================= PROCESS ================= -->
<section class="py-24 bg-[#0A1628]">
    <div class="max-w-6xl mx-auto px-6 text-center">

        <h2 class="text-4xl font-extrabold text-white mb-12">
            Our Deployment Process
        </h2>

        <div class="grid md:grid-cols-4 gap-8 text-left">

            <div>
                <h4 class="text-[#F0A500] font-bold mb-2">01 Assessment</h4>
                <p class="text-[#B8C8DC] text-sm">Site survey & infrastructure review.</p>
            </div>

            <div>
                <h4 class="text-[#F0A500] font-bold mb-2">02 Installation</h4>
                <p class="text-[#B8C8DC] text-sm">Display mounting & wiring configuration.</p>
            </div>

            <div>
                <h4 class="text-[#F0A500] font-bold mb-2">03 Integration</h4>
                <p class="text-[#B8C8DC] text-sm">POS and CMS system integration.</p>
            </div>

            <div>
                <h4 class="text-[#F0A500] font-bold mb-2">04 Optimization</h4>
                <p class="text-[#B8C8DC] text-sm">Testing, calibration & performance tuning.</p>
            </div>

        </div>

    </div>
</section>


<!-- ================= CTA ================= -->
<section class="py-24 bg-gradient-to-br from-[#0D1F3C] via-[#0F4C8A] to-[#0D1F3C] text-center">
    <div class="max-w-4xl mx-auto px-6">

        <h2 class="text-4xl font-extrabold text-white">
            Upgrade to Intelligent Digital Displays
        </h2>

        <p class="text-[#B8C8DC] mt-6">
            Book a free consultation and explore how digital menu boards
            can improve store efficiency and customer experience.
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