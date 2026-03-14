<footer class="bg-[#060E1A] border-t border-[#1A6CC4]/20 mt-24">

    <div class="max-w-7xl mx-auto px-6 py-16 grid md:grid-cols-3 gap-10">

        <!-- Company -->
        <div>
            <h3 class="text-white font-bold mb-4">SimSun Futronics Inc.</h3>
            <p class="text-[#B8C8DC] text-sm leading-relaxed">
                Helping QSR and TSR operators modernize technology,
                improve speed-of-service, and reduce operational leakage.
            </p>
        </div>

        <!-- Services -->
        <div>
            <h3 class="text-white font-bold mb-4">Services</h3>
            <ul class="space-y-2 text-sm text-[#B8C8DC]">

                <li><a href="{{ route('services.show', 'pos-systems') }}" class="hover:text-[#F0A500]">POS Systems</a></li>
                <li><a href="{{ route('services.show', 'drive-thru-headsets') }}" class="hover:text-[#F0A500]">Drive-Thru Headsets</a></li>
                <li><a href="{{ route('services.show', 'digital-menu-boards') }}" class="hover:text-[#F0A500]">Digital Menu Boards</a></li>
                <li><a href="{{ route('services.show', 'ai-drive-thru') }}" class="hover:text-[#F0A500]">AI Drive-Thru</a></li>
                <li><a href="{{ route('services.show', 'security') }}" class="hover:text-[#F0A500]">Security</a></li>
                <li><a href="{{ route('services.show', 'cabling') }}" class="hover:text-[#F0A500]">Cabling</a></li>
                <li><a href="{{ route('services.show', 'consulting') }}" class="hover:text-[#F0A500]">Consulting</a></li>

            </ul>
        </div>

        <!-- Contact -->
        <div>
            <h3 class="text-white font-bold mb-4">Contact</h3>
            <p class="text-[#B8C8DC] text-sm mb-2">Canada — Nationwide Service</p>
            <a href="{{ route('contact') }}"
               class="inline-block mt-4 bg-[#F0A500] text-[#0A1628] px-6 py-2 text-sm font-bold uppercase rounded hover:scale-105 transition">
                Book Free Consult
            </a>
        </div>

    </div>

    <div class="border-t border-[#1A6CC4]/20 py-6 text-center text-[#B8C8DC] text-xs">
        © {{ date('Y') }} SimSun Futronics Inc. All rights reserved.
    </div>

</footer>