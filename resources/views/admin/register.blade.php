@extends('layouts.app')

@section('title', 'Admin Register')

@section('content')

<section class="min-h-screen flex items-center justify-center bg-[#0A1628]">

    <div class="bg-[#0D1F3C] p-10 rounded-2xl w-full max-w-md">

        <h2 class="text-white text-2xl font-bold mb-6 text-center">
            Admin Registration
        </h2>

        @if($errors->any())
            <div class="mb-4 text-red-400 text-sm">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('register.submit') }}">
            @csrf

            <div class="mb-4">
                <input type="text"
                       name="name"
                       placeholder="Full Name"
                       class="w-full px-4 py-3 bg-[#0A1628] text-white border border-[#1A6CC4]/40 rounded-md">
            </div>

            <div class="mb-4">
                <input type="email"
                       name="email"
                       placeholder="Email"
                       class="w-full px-4 py-3 bg-[#0A1628] text-white border border-[#1A6CC4]/40 rounded-md">
            </div>

            <div class="mb-4">
                <input type="password"
                       name="password"
                       placeholder="Password"
                       class="w-full px-4 py-3 bg-[#0A1628] text-white border border-[#1A6CC4]/40 rounded-md">
            </div>

            <div class="mb-6">
                <input type="password"
                       name="password_confirmation"
                       placeholder="Confirm Password"
                       class="w-full px-4 py-3 bg-[#0A1628] text-white border border-[#1A6CC4]/40 rounded-md">
            </div>

            <button type="submit"
                    class="w-full bg-[#F0A500] text-[#0A1628] font-bold py-3 rounded-md">
                Register
            </button>

        </form>

    </div>

</section>

@endsection