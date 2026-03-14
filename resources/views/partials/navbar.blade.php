<header class="fixed top-0 left-0 w-full z-50 bg-[#0A1628]/95 backdrop-blur-md border-b border-[#1A6CC4]/20">

    <div class="max-w-7xl mx-auto px-6 py-4 flex items-center justify-between">

        <!-- LOGO -->
        <a href="{{ route('home') }}" class="flex items-center gap-3">
            <div class="w-10 h-10 bg-[#F0A500] flex items-center justify-center font-bold text-[#0A1628]">
                SF
            </div>
            <div>
                <div class="text-white font-bold uppercase tracking-wide text-sm">
                    SimSun Futronics
                </div>
                <div class="text-[#F0A500] text-[10px] uppercase tracking-widest">
                    QSR Technology
                </div>
            </div>
        </a>

        <!-- DESKTOP NAV -->
        <nav class="hidden md:flex items-center gap-8 text-sm uppercase tracking-wide">

            <a href="{{ route('home') }}"
               class="{{ request()->routeIs('home') ? 'text-[#F0A500]' : 'text-[#B8C8DC]' }} hover:text-[#F0A500] transition">
                Home
            </a>

            <a href="{{ route('about') }}"
               class="{{ request()->routeIs('about') ? 'text-[#F0A500]' : 'text-[#B8C8DC]' }} hover:text-[#F0A500] transition">
                About
            </a>

            <!-- SERVICES DROPDOWN -->
            <div class="relative group">

                <a href="{{ route('services') }}"
                   class="{{ request()->routeIs('services*') ? 'text-[#F0A500]' : 'text-[#B8C8DC]' }} hover:text-[#F0A500] transition">
                    Services
                </a>

                <div class="absolute left-0 mt-4 w-60 bg-[#0D1F3C] border border-[#1A6CC4]/30 rounded-lg shadow-lg opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300">

                    @foreach(\App\Models\Service::orderBy('title')->get() as $service)
                        <a href="{{ route('services.show', $service->slug) }}"
                           class="block px-4 py-3 text-sm text-[#B8C8DC] hover:bg-[#1A6CC4]/20 hover:text-[#F0A500] transition">
                            {{ $service->title }}
                        </a>
                    @endforeach

                </div>
            </div>

            <a href="{{ route('contact') }}"
               class="{{ request()->routeIs('contact') ? 'text-[#F0A500]' : 'text-[#B8C8DC]' }} hover:text-[#F0A500] transition">
                Contact
            </a>

        </nav>

        <a href="{{ route('contact') }}"
           class="hidden md:inline-block bg-[#F0A500] text-[#0A1628] px-5 py-2 text-sm font-bold uppercase rounded hover:scale-105 transition">
            Free Consultation
        </a>

        <button id="mobile-menu-button" class="md:hidden text-white text-2xl">
            ☰
        </button>

    </div>

    <!-- MOBILE MENU -->
    <div id="mobile-menu" class="hidden md:hidden bg-[#0D1F3C] border-t border-[#1A6CC4]/30">
        <div class="flex flex-col px-6 py-6 space-y-4 text-sm uppercase">
            <a href="{{ route('home') }}" class="text-[#B8C8DC] hover:text-[#F0A500]">Home</a>
            <a href="{{ route('about') }}" class="text-[#B8C8DC] hover:text-[#F0A500]">About</a>
            <a href="{{ route('services') }}" class="text-[#B8C8DC] hover:text-[#F0A500]">Services</a>
            <a href="{{ route('contact') }}" class="text-[#B8C8DC] hover:text-[#F0A500]">Contact</a>
        </div>
    </div>

</header>

<script>
    document.getElementById('mobile-menu-button')
        .addEventListener('click', function () {
            document.getElementById('mobile-menu')
                .classList.toggle('hidden');
        });
</script>