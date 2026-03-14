@extends('layouts.admin')

@section('title', 'Contact Submissions')

@section('content')

<div class="p-8">

    <h2 class="text-2xl font-bold text-white mb-8">Contact Submissions</h2>

    @if(session('success'))
        <div class="bg-green-500/20 text-green-400 px-4 py-3 rounded mb-6">
            {{ session('success') }}
        </div>
    @endif

    <div class="overflow-x-auto rounded-xl border border-[#1A6CC4]/30">
        <table class="w-full text-sm text-[#B8C8DC]">

            <thead class="bg-[#0D1F3C] text-[#F0A500] uppercase text-xs">
                <tr>
                    <th class="px-6 py-4 text-left">#</th>
                    <th class="px-6 py-4 text-left">Name</th>
                    <th class="px-6 py-4 text-left">Email</th>
                    <th class="px-6 py-4 text-left">Phone</th>
                    <th class="px-6 py-4 text-left">Message</th>
                    <th class="px-6 py-4 text-left">Date</th>
                    <th class="px-6 py-4 text-left">Action</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-[#1A6CC4]/20">
                @forelse($contacts as $contact)
                <tr class="bg-[#0A1628] hover:bg-[#0D1F3C] transition">
                    <td class="px-6 py-4">{{ $loop->iteration }}</td>
                    <td class="px-6 py-4 font-medium text-white">{{ $contact->name }}</td>
                    <td class="px-6 py-4">{{ $contact->email }}</td>
                    <td class="px-6 py-4">{{ $contact->phone ?? '—' }}</td>
                    <td class="px-6 py-4 max-w-xs truncate">{{ $contact->message }}</td>
                    <td class="px-6 py-4 whitespace-nowrap">{{ $contact->created_at->format('M d, Y h:i A') }}</td>
                    <td class="px-6 py-4">
                        <form method="POST" action="{{ route('admin.contacts.destroy', $contact) }}"
                              onsubmit="return confirm('Delete this message?')">
                            @csrf
                            @method('DELETE')
                            <button class="text-red-400 hover:text-red-300 text-xs uppercase font-bold">
                                Delete
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="px-6 py-12 text-center text-[#B8C8DC]">
                        No contact submissions yet.
                    </td>
                </tr>
                @endforelse
            </tbody>

        </table>
    </div>

</div>

@endsection