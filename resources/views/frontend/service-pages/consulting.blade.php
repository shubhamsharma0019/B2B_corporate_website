@extends('layouts.app')

@section('title', 'Operational Consulting & Audits — SimSun Futronics Inc.')

@section('content')

<!-- ================= HERO ================= -->
<section class="relative py-32 bg-gradient-to-br from-[#061226] via-[#0A1F3D] to-[#0D2C54] overflow-hidden">

    <div class="absolute inset-0 bg-[linear-gradient(rgba(255,255,255,0.03)_1px,transparent_1px),linear-gradient(90deg,rgba(255,255,255,0.03)_1px,transparent_1px)] bg-[size:60px_60px]"></div>

    <div class="relative max-w-7xl mx-auto px-6">

        <div class="flex items-center gap-3 mb-6">
            <div class="w-10 h-[2px] bg-[#F0A500]"></div>
            <span class="uppercase tracking-widest text-sm text-[#F0A500] font-mono">
                First Consultation Free
            </span>
        </div>

        <h1 class="text-[clamp(2.5rem,6vw,4.5rem)] font-extrabold text-white leading-tight">
            Operational Consulting
            <span class="block text-[#F0A500] mt-3">
                & Performance Audits
            </span>
        </h1>

        <p class="mt-8 max-w-3xl text-lg text-[#B8C8DC] leading-relaxed">
            Strategic operational assessments designed to identify inefficiencies,
            reduce profit leakage, and improve store-level performance.
        </p>

    </div>
</section>



<!-- ================= OVERVIEW ================= -->
<section class="py-24 bg-[#0A1628]">
    <div class="max-w-7xl mx-auto px-6 grid md:grid-cols-2 gap-16 items-center">

        <div>
            <h2 class="text-3xl font-extrabold text-white mb-6">
                Turning Operational Pressure into Measurable Gains
            </h2>

            <p class="text-[#B8C8DC] leading-relaxed mb-6">
                Rising food costs, labor pressures, aggregator commissions,
                and franchisor requirements are compressing margins
                across the QSR industry.
            </p>

            <p class="text-[#B8C8DC] leading-relaxed">
                Our consulting framework analyzes your systems,
                processes, and performance metrics to uncover
                inefficiencies and unlock profit improvement opportunities.
            </p>
        </div>

        <div class="bg-[#0D1F3C] border border-[#F0A500]/30 p-10 rounded-2xl">
            <h3 class="text-white text-xl font-bold mb-6">
                What We Evaluate
            </h3>

            <ul class="space-y-4 text-[#B8C8DC] text-sm">
                <li>• Speed of Service & Throughput</li>
                <li>• Technology Utilization</li>
                <li>• Labor Deployment Efficiency</li>
                <li>• System Configuration & Accuracy</li>
                <li>• Drive-Thru Performance Metrics</li>
                <li>• Operational Leakage & Shrinkage</li>
            </ul>
        </div>

    </div>
</section>



<!-- ================= VALUE SECTION ================= -->
<section class="py-24 bg-[#060E1A]">
    <div class="max-w-7xl mx-auto px-6 text-center mb-16">
        <h2 class="text-4xl font-extrabold text-white">
            Why Structured Consulting <span class="text-[#F0A500]">Matters</span>
        </h2>
    </div>

    <div class="max-w-7xl mx-auto px-6 grid md:grid-cols-3 gap-10">

        <div class="bg-[#0D1F3C] p-8 rounded-xl border border-[#1A6CC4]/30">
            <h3 class="text-white font-bold mb-4">Data-Driven Insights</h3>
            <p class="text-[#B8C8DC] text-sm">
                Identify measurable performance gaps backed by real operational data.
            </p>
        </div>

        <div class="bg-[#0D1F3C] p-8 rounded-xl border border-[#1A6CC4]/30">
            <h3 class="text-white font-bold mb-4">Cost Reduction</h3>
            <p class="text-[#B8C8DC] text-sm">
                Improve margin by eliminating inefficiencies and reducing waste.
            </p>
        </div>

        <div class="bg-[#0D1F3C] p-8 rounded-xl border border-[#1A6CC4]/30">
            <h3 class="text-white font-bold mb-4">Scalable Framework</h3>
            <p class="text-[#B8C8DC] text-sm">
                Solutions designed for single stores or multi-location operators.
            </p>
        </div>

    </div>
</section>



<!-- ================= CONSULTING FRAMEWORK ================= -->
<section class="py-24 bg-[#0A1628]">
    <div class="max-w-6xl mx-auto px-6 text-center">

        <h2 class="text-4xl font-extrabold text-white mb-12">
            Our Consulting Framework
        </h2>

        <div class="grid md:grid-cols-4 gap-8 text-left">

            <div>
                <h4 class="text-[#F0A500] font-bold mb-2">01 Discovery</h4>
                <p class="text-[#B8C8DC] text-sm">
                    Initial consultation and operational review.
                </p>
            </div>

            <div>
                <h4 class="text-[#F0A500] font-bold mb-2">02 Audit</h4>
                <p class="text-[#B8C8DC] text-sm">
                    On-site or virtual system and process assessment.
                </p>
            </div>

            <div>
                <h4 class="text-[#F0A500] font-bold mb-2">03 Analysis</h4>
                <p class="text-[#B8C8DC] text-sm">
                    KPI evaluation and profitability impact modeling.
                </p>
            </div>

            <div>
                <h4 class="text-[#F0A500] font-bold mb-2">04 Action Plan</h4>
                <p class="text-[#B8C8DC] text-sm">
                    Clear roadmap for operational improvement.
                </p>
            </div>

        </div>

    </div>
</section>



<!-- ================= CTA ================= -->
<section class="py-24 bg-gradient-to-br from-[#0D1F3C] via-[#0F4C8A] to-[#0D1F3C] text-center">
    <div class="max-w-4xl mx-auto px-6">

        <h2 class="text-4xl font-extrabold text-white leading-tight">
            First Consultation —
            <span class="text-[#F0A500] block mt-2">
                On-Site or Virtual — Absolutely Free
            </span>
        </h2>

        <p class="text-[#B8C8DC] mt-6">
            Identify inefficiencies, uncover profit leaks,
            and create a structured path to operational excellence.
        </p>

        <div class="mt-10 flex justify-center gap-6">
            <a href="{{ route('contact') }}"
               class="px-8 py-4 bg-[#F0A500] text-[#0A1628] font-bold uppercase rounded-md hover:scale-105 transition">
                Book Free Consultation
            </a>

            <a href="{{ route('services') }}"
               class="px-8 py-4 border border-[#F0A500] text-[#F0A500] font-bold uppercase rounded-md hover:bg-[#F0A500] hover:text-[#0A1628] transition">
                View All Services
            </a>
        </div>

    </div>
</section>

@endsection