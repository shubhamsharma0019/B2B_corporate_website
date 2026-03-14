@extends('layouts.app')

@section('title', 'Drive-Thru Headsets — SimSun Futronics Inc.')

@section('content')

<!-- ================= HERO ================= -->
<section class="relative py-32 bg-gradient-to-br from-[#061226] via-[#0A1F3D] to-[#0D2C54] overflow-hidden">

    <div class="absolute inset-0 bg-[linear-gradient(rgba(255,255,255,0.03)_1px,transparent_1px),linear-gradient(90deg,rgba(255,255,255,0.03)_1px,transparent_1px)] bg-[size:60px_60px]"></div>

    <div class="relative max-w-7xl mx-auto px-6">

        <div class="flex items-center gap-3 mb-6">
            <div class="w-10 h-[2px] bg-[#F0A500]"></div>
            <span class="uppercase tracking-widest text-sm text-[#F0A500] font-mono">
                PAR / Panasonic / Quail Compatible
            </span>
        </div>

        <h1 class="text-[clamp(2.5rem,6vw,4.5rem)] font-extrabold text-white leading-tight">
            Drive-Thru Headsets
            <span class="block text-[#F0A500] mt-3">
                Clear Communication. Faster Throughput.
            </span>
        </h1>

        <p class="mt-8 max-w-3xl text-lg text-[#B8C8DC] leading-relaxed">
            Supply, installation, replacement, and performance tuning
            of drive-thru headset systems for high-volume QSR environments.
        </p>

    </div>
</section>



<!-- ================= OVERVIEW ================= -->
<section class="py-24 bg-[#0A1628]">
    <div class="max-w-7xl mx-auto px-6 grid md:grid-cols-2 gap-16 items-center">

        <div>
            <h2 class="text-3xl font-extrabold text-white mb-6">
                Communication Drives Performance
            </h2>

            <p class="text-[#B8C8DC] leading-relaxed mb-6">
                In drive-thru operations, clear and stable communication
                directly impacts speed-of-service and order accuracy.
            </p>

            <p class="text-[#B8C8DC] leading-relaxed">
                We deploy structured headset systems designed to minimize
                interference, reduce downtime, and improve crew efficiency.
            </p>
        </div>

        <div class="bg-[#0D1F3C] border border-[#1A6CC4]/30 p-10 rounded-2xl">
            <h3 class="text-white text-xl font-bold mb-6">
                What We Provide
            </h3>

            <ul class="space-y-4 text-[#B8C8DC] text-sm">
                <li>• New Headset System Installation</li>
                <li>• Base Station Configuration</li>
                <li>• Antenna Placement & Signal Optimization</li>
                <li>• Replacement & Upgrade Services</li>
                <li>• Audio Calibration & Interference Testing</li>
                <li>• Ongoing Field Support</li>
            </ul>
        </div>

    </div>
</section>



<!-- ================= BENEFITS ================= -->
<section class="py-24 bg-[#060E1A]">
    <div class="max-w-7xl mx-auto px-6 text-center mb-16">
        <h2 class="text-4xl font-extrabold text-white">
            Why Headset Performance <span class="text-[#F0A500]">Matters</span>
        </h2>
    </div>

    <div class="max-w-7xl mx-auto px-6 grid md:grid-cols-3 gap-10">

        <div class="bg-[#0D1F3C] p-8 rounded-xl border border-[#1A6CC4]/30">
            <h3 class="text-white font-bold mb-4">Improved Order Accuracy</h3>
            <p class="text-[#B8C8DC] text-sm">
                Clear communication reduces mistakes and customer complaints.
            </p>
        </div>

        <div class="bg-[#0D1F3C] p-8 rounded-xl border border-[#1A6CC4]/30">
            <h3 class="text-white font-bold mb-4">Faster Service Times</h3>
            <p class="text-[#B8C8DC] text-sm">
                Efficient crew communication increases drive-thru throughput.
            </p>
        </div>

        <div class="bg-[#0D1F3C] p-8 rounded-xl border border-[#1A6CC4]/30">
            <h3 class="text-white font-bold mb-4">Reduced Downtime</h3>
            <p class="text-[#B8C8DC] text-sm">
                Proper configuration minimizes signal failure and technical issues.
            </p>
        </div>

    </div>
</section>



<!-- ================= DEPLOYMENT PROCESS ================= -->
<section class="py-24 bg-[#0A1628]">
    <div class="max-w-6xl mx-auto px-6 text-center">

        <h2 class="text-4xl font-extrabold text-white mb-12">
            Our Installation Framework
        </h2>

        <div class="grid md:grid-cols-4 gap-8 text-left">

            <div>
                <h4 class="text-[#F0A500] font-bold mb-2">01 Assessment</h4>
                <p class="text-[#B8C8DC] text-sm">
                    Signal interference and coverage analysis.
                </p>
            </div>

            <div>
                <h4 class="text-[#F0A500] font-bold mb-2">02 Installation</h4>
                <p class="text-[#B8C8DC] text-sm">
                    Structured base unit mounting and wiring.
                </p>
            </div>

            <div>
                <h4 class="text-[#F0A500] font-bold mb-2">03 Calibration</h4>
                <p class="text-[#B8C8DC] text-sm">
                    Audio tuning and noise optimization.
                </p>
            </div>

            <div>
                <h4 class="text-[#F0A500] font-bold mb-2">04 Optimization</h4>
                <p class="text-[#B8C8DC] text-sm">
                    Performance testing and crew training.
                </p>
            </div>

        </div>

    </div>
</section>



<!-- ================= CTA ================= -->
<section class="py-24 bg-gradient-to-br from-[#0D1F3C] via-[#0F4C8A] to-[#0D1F3C] text-center">
    <div class="max-w-4xl mx-auto px-6">

        <h2 class="text-4xl font-extrabold text-white">
            Optimize Your Drive-Thru Communication
        </h2>

        <p class="text-[#B8C8DC] mt-6">
            Book a free consultation and evaluate your current
            headset system performance.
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