@extends('layouts.app')

@section('title', 'AI Drive-Thru Solutions — SimSun Futronics Inc.')

@section('content')

<!-- ================= HERO ================= -->
<section class="relative py-32 bg-gradient-to-br from-[#061226] via-[#0A1F3D] to-[#0D2C54] overflow-hidden">

    <div class="absolute inset-0 bg-[linear-gradient(rgba(255,255,255,0.03)_1px,transparent_1px),linear-gradient(90deg,rgba(255,255,255,0.03)_1px,transparent_1px)] bg-[size:60px_60px]"></div>

    <div class="relative max-w-7xl mx-auto px-6">

        <div class="flex items-center gap-3 mb-6">
            <div class="w-10 h-[2px] bg-[#F0A500]"></div>
            <span class="uppercase tracking-widest text-sm text-[#F0A500] font-mono">
                AI Powered Performance Systems
            </span>
        </div>

        <h1 class="text-[clamp(2.5rem,6vw,4.5rem)] font-extrabold text-white leading-tight">
            AI Drive-Thru Solutions
            <span class="block text-[#F0A500] mt-3">
                Optimize Speed. Maximize Throughput.
            </span>
        </h1>

        <p class="mt-8 max-w-3xl text-lg text-[#B8C8DC] leading-relaxed">
            Intelligent drive-thru performance systems designed to improve
            service time, reduce bottlenecks, and increase revenue per car.
        </p>

    </div>
</section>



<!-- ================= OVERVIEW ================= -->
<section class="py-24 bg-[#0A1628]">
    <div class="max-w-7xl mx-auto px-6 grid md:grid-cols-2 gap-16 items-center">

        <div>
            <h2 class="text-3xl font-extrabold text-white mb-6">
                Data-Driven Drive-Thru Optimization
            </h2>

            <p class="text-[#B8C8DC] leading-relaxed mb-6">
                Modern QSR operators depend on measurable performance.
                AI-powered drive-thru systems provide real-time insights
                into service times, queue flow, and operational bottlenecks.
            </p>

            <p class="text-[#B8C8DC] leading-relaxed">
                We deploy intelligent analytics tools that help managers
                make data-backed decisions to improve speed-of-service
                and overall store efficiency.
            </p>
        </div>

        <div class="bg-[#0D1F3C] border border-[#1A6CC4]/30 p-10 rounded-2xl">
            <h3 class="text-white text-xl font-bold mb-6">
                What We Deliver
            </h3>

            <ul class="space-y-4 text-[#B8C8DC] text-sm">
                <li>• AI-Based Service Time Analytics</li>
                <li>• Drive-Thru Timer System Integration</li>
                <li>• Real-Time Performance Dashboards</li>
                <li>• Queue Flow Monitoring</li>
                <li>• Store-Level KPI Tracking</li>
                <li>• Multi-Location Reporting</li>
            </ul>
        </div>

    </div>
</section>



<!-- ================= BENEFITS ================= -->
<section class="py-24 bg-[#060E1A]">
    <div class="max-w-7xl mx-auto px-6 text-center mb-16">
        <h2 class="text-4xl font-extrabold text-white">
            Why AI Drive-Thru Systems <span class="text-[#F0A500]">Matter</span>
        </h2>
    </div>

    <div class="max-w-7xl mx-auto px-6 grid md:grid-cols-3 gap-10">

        <div class="bg-[#0D1F3C] p-8 rounded-xl border border-[#1A6CC4]/30">
            <h3 class="text-white font-bold mb-4">Increase Throughput</h3>
            <p class="text-[#B8C8DC] text-sm">
                Reduce service time and process more cars per hour.
            </p>
        </div>

        <div class="bg-[#0D1F3C] p-8 rounded-xl border border-[#1A6CC4]/30">
            <h3 class="text-white font-bold mb-4">Identify Bottlenecks</h3>
            <p class="text-[#B8C8DC] text-sm">
                Detect operational slowdowns before they impact revenue.
            </p>
        </div>

        <div class="bg-[#0D1F3C] p-8 rounded-xl border border-[#1A6CC4]/30">
            <h3 class="text-white font-bold mb-4">Improve Manager Oversight</h3>
            <p class="text-[#B8C8DC] text-sm">
                Real-time dashboards provide visibility across multiple stores.
            </p>
        </div>

    </div>
</section>



<!-- ================= DEPLOYMENT FRAMEWORK ================= -->
<section class="py-24 bg-[#0A1628]">
    <div class="max-w-6xl mx-auto px-6 text-center">

        <h2 class="text-4xl font-extrabold text-white mb-12">
            Our Implementation Process
        </h2>

        <div class="grid md:grid-cols-4 gap-8 text-left">

            <div>
                <h4 class="text-[#F0A500] font-bold mb-2">01 Assessment</h4>
                <p class="text-[#B8C8DC] text-sm">
                    Review current drive-thru performance metrics.
                </p>
            </div>

            <div>
                <h4 class="text-[#F0A500] font-bold mb-2">02 Installation</h4>
                <p class="text-[#B8C8DC] text-sm">
                    Deploy timer systems and AI tracking modules.
                </p>
            </div>

            <div>
                <h4 class="text-[#F0A500] font-bold mb-2">03 Integration</h4>
                <p class="text-[#B8C8DC] text-sm">
                    Connect analytics dashboard with store systems.
                </p>
            </div>

            <div>
                <h4 class="text-[#F0A500] font-bold mb-2">04 Optimization</h4>
                <p class="text-[#B8C8DC] text-sm">
                    Analyze data and fine-tune operational processes.
                </p>
            </div>

        </div>

    </div>
</section>



<!-- ================= CTA ================= -->
<section class="py-24 bg-gradient-to-br from-[#0D1F3C] via-[#0F4C8A] to-[#0D1F3C] text-center">
    <div class="max-w-4xl mx-auto px-6">

        <h2 class="text-4xl font-extrabold text-white">
            Transform Your Drive-Thru Performance
        </h2>

        <p class="text-[#B8C8DC] mt-6">
            Book a free consultation and discover how AI-driven systems
            can improve throughput and profitability.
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