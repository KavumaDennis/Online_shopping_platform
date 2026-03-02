@extends('admin.layouts.layout')

@section('title', 'User Management - Admin Console')

@section('content')
<div class="space-y-8">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 tracking-tight">Customer Repository</h1>
            <p class="text-sm text-gray-500 mt-1 uppercase tracking-widest font-black">Management of registered accounts and profiles</p>
        </div>
    </div>

    <div class="bg-black/5 border border-dashed border-black/30 shadow-sm  overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead class="bg-gray-50/50 border-b border-gray-50">
                    <tr>
                        <th class="px-8 py-5 text-[10px] font-black text-gray-600 uppercase tracking-[0.2em]">Identity</th>
                        <th class="px-8 py-5 text-[10px] font-black text-gray-600 uppercase tracking-[0.2em]">Communication Channel</th>
                        <th class="px-8 py-5 text-[10px] font-black text-gray-600 uppercase tracking-[0.2em]">Auth Provider</th>
                        <th class="px-8 py-5 text-[10px] font-black text-gray-600 uppercase tracking-[0.2em]">Member Since</th>
                        <th class="px-8 py-5 text-[10px] font-black text-gray-600 uppercase tracking-[0.2em]">Role</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($users as $user)
                    <tr class="hover:bg-gray-50/50 transition-colors group">
                        <td class="px-8 py-6">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 bg-black/90 text-white rounded-full flex items-center justify-center font-bold text-sm border-2 border-white shadow-sm uppercase">
                                    {{ substr($user->name, 0, 1) }}
                                </div>
                                <div>
                                    <div class="text-sm font-bold text-gray-900">{{ $user->name }}</div>
                                    <div class="text-[10px] text-gray-400 font-bold uppercase tracking-widest">UID: #{{ str_pad($user->id, 5, '0', STR_PAD_LEFT) }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-8 py-6">
                            <div class="text-sm font-medium text-gray-600">{{ $user->email }}</div>
                        </td>
                        <td class="px-8 py-6">
                            @if($user->google_id)
                                <div class="flex items-center gap-2">
                                    <span class="text-[9px] font-black px-3 py-1 bg-red-50 text-red-600 uppercase tracking-widest border border-red-100 flex items-center gap-1.5">
                                        <svg class="w-2.5 h-2.5" viewBox="0 0 24 24" fill="currentColor"><path d="M12.48 10.92v3.28h7.84c-.24 1.84-.92 3.24-2.08 4.4a9.7 9.7 0 01-6.92 2.76c-5.24 0-9.52-4.28-9.52-9.52s4.28-9.52 9.52-9.52c2.8 0 5.16 1.04 6.92 2.76l2.32-2.32C17.96 1.04 15.24 0 12.48 0 6.04 0 0 6.04 0 12.48s6.04 12.48 12.48 12.48c3.2 0 6.12-1.04 8.76-3.2 3.12-3.12 3.12-7.84 2.8-10.84h-11.56z"/></svg>
                                        Google OAuth
                                    </span>
                                </div>
                            @else
                                <span class="text-[9px] font-black px-3 py-1 bg-gray-50 text-gray-400 uppercase tracking-widest border border-gray-100">Standard Credential</span>
                            @endif
                        </td>
                        <td class="px-8 py-6 text-xs font-bold text-gray-500 tabular-nums uppercase">
                            {{ $user->created_at->format('M d, Y') }}
                        </td>
                        <td class="px-8 py-6">
                            @if($user->is_admin)
                                <span class="text-[9px] font-black px-3 py-1 bg-primary-600 text-white uppercase tracking-widest shadow-sm">Master Admin</span>
                            @else
                                <span class="text-[9px] font-black px-3 py-1 bg-gray-100 text-gray-500 uppercase tracking-widest border border-gray-200">Standard User</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-8 py-20 text-center text-gray-400 font-bold uppercase tracking-widest">No customer records found.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($users->hasPages())
        <div class="p-8 border-t border-gray-100 bg-gray-50/30">
            {{ $users->links() }}
        </div>
        @endif
    </div>
</div>

<script src="https://unpkg.com/lucide@latest"></script>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        if (typeof lucide !== 'undefined') {
            lucide.createIcons();
        }
    });
</script>
@endsection
