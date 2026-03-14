@extends('layouts.app')

@section('title', 'Contact Us — SimSun Futronics Inc.')

@section('content')

<!-- ================= HERO ================= -->
<section class="relative py-32 bg-gradient-to-br from-[#061226] via-[#0A1F3D] to-[#0D2C54] overflow-hidden">

    <div class="absolute inset-0 bg-[linear-gradient(rgba(255,255,255,0.03)_1px,transparent_1px),linear-gradient(90deg,rgba(255,255,255,0.03)_1px,transparent_1px)] bg-[size:60px_60px]"></div>

    <div class="relative max-w-7xl mx-auto px-6 text-center">

        <div class="flex justify-center items-center gap-3 mb-6">
            <div class="w-10 h-[2px] bg-[#F0A500]"></div>
            <span class="uppercase tracking-widest text-sm text-[#F0A500] font-mono">
                Get In Touch
            </span>
        </div>

        <h1 class="text-[clamp(2.5rem,6vw,4.5rem)] font-extrabold text-white leading-tight">
            Let’s Improve Your
            <span class="text-[#F0A500] block mt-3">
                Operational Performance
            </span>
        </h1>

        <p class="mt-8 max-w-3xl mx-auto text-lg text-[#B8C8DC] leading-relaxed">
            Whether you're facing rising costs, operational challenges,
            or planning a new technology deployment — we’re ready to help.
        </p>

    </div>
</section>



<!-- ================= CONTACT SECTION ================= -->
<section class="py-24 bg-[#0A1628]">
    <div class="max-w-7xl mx-auto px-6 grid md:grid-cols-2 gap-16">

        <!-- LEFT INFO -->
        <div>
            <h2 class="text-3xl font-extrabold text-white mb-8">
                Contact Information
            </h2>

            <div class="space-y-8 text-[#B8C8DC]">

                <div>
                    <p class="text-[#F0A500] font-semibold uppercase text-sm mb-2">
                        Email
                    </p>
                    <p>info@simsunfutronics.com</p>
                </div>

                <div>
                    <p class="text-[#F0A500] font-semibold uppercase text-sm mb-2">
                        Phone
                    </p>
                    <p>+1 (XXX) XXX-XXXX</p>
                </div>

                <div>
                    <p class="text-[#F0A500] font-semibold uppercase text-sm mb-2">
                        Service Area
                    </p>
                    <p>Canada — Serving QSR & TSR Operators Nationwide</p>
                </div>

                <div class="border-l-4 border-[#F0A500] pl-6 mt-10">
                    <p class="text-white font-semibold">
                        First consultation is absolutely free —
                        no obligation, no pressure.
                    </p>
                </div>

            </div>
        </div>


        <!-- RIGHT FORM -->
        <div class="bg-[#0D1F3C] border border-[#1A6CC4]/30 p-10 rounded-2xl">

            <h3 class="text-white text-2xl font-bold mb-8">
                Book Free Consultation
            </h3>

            {{-- Success Message --}}
            @if(session('success'))
                <div class="mb-6 p-4 bg-green-600 text-white rounded-md">
                    {{ session('success') }}
                </div>
            @endif

            <form method="POST" action="{{ route('contact.store') }}">
                @csrf

                <div class="space-y-6">

                    <!-- Name -->
                    <div>
                        <label class="block text-sm text-[#B8C8DC] mb-2">
                            Full Name
                        </label>
                        <input type="text"
                               name="name"
                               value="{{ old('name') }}"
                               class="w-full bg-[#0A1628] border border-[#1A6CC4]/40 text-white px-4 py-3 rounded-md focus:outline-none focus:border-[#F0A500] transition"
                               placeholder="Enter your full name">
                        @error('name')
                            <p class="text-red-400 text-sm mt-2">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Email -->
                    <div>
                        <label class="block text-sm text-[#B8C8DC] mb-2">
                            Email Address
                        </label>
                        <input type="email"
                               name="email"
                               value="{{ old('email') }}"
                               class="w-full bg-[#0A1628] border border-[#1A6CC4]/40 text-white px-4 py-3 rounded-md focus:outline-none focus:border-[#F0A500] transition"
                               placeholder="Enter your email">
                        @error('email')
                            <p class="text-red-400 text-sm mt-2">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Phone -->
                    <div>
                        <label class="block text-sm text-[#B8C8DC] mb-2">
                            Phone
                        </label>
                        <input type="text"
                               name="phone"
                               value="{{ old('phone') }}"
                               class="w-full bg-[#0A1628] border border-[#1A6CC4]/40 text-white px-4 py-3 rounded-md focus:outline-none focus:border-[#F0A500] transition"
                               placeholder="Phone number (optional)">
                    </div>

                    <!-- Message -->
                    <div>
                        <label class="block text-sm text-[#B8C8DC] mb-2">
                            Message
                        </label>
                        <textarea rows="4"
                                  name="message"
                                  class="w-full bg-[#0A1628] border border-[#1A6CC4]/40 text-white px-4 py-3 rounded-md focus:outline-none focus:border-[#F0A500] transition"
                                  placeholder="Tell us about your operational challenges...">{{ old('message') }}</textarea>
                        @error('message')
                            <p class="text-red-400 text-sm mt-2">{{ $message }}</p>
                        @enderror
                    </div>

                    <button type="submit"
                            class="w-full bg-[#F0A500] text-[#0A1628] font-bold uppercase py-4 rounded-md hover:scale-105 transition-all duration-300">
                        Submit Request
                    </button>

                </div>
            </form>

        </div>

    </div>
</section>


<!-- ================= FINAL CTA STRIP ================= -->
<section class="py-16 bg-gradient-to-r from-[#0D1F3C] via-[#0F4C8A] to-[#0D1F3C] text-center">
    <div class="max-w-4xl mx-auto px-6">
        <p class="text-[#B8C8DC] text-lg">
            70+ Years Combined QSR Experience —
            <span class="text-[#F0A500] font-semibold">
                Field-Tested. Performance-Focused.
            </span>
        </p>
    </div>
</section>

@endsection