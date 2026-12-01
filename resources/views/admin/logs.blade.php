@extends('layouts.admin')

@section('title', 'Activity Logs')

@section('content')
    <h1 class="text-xl font-semibold mb-4">Activity Logs</h1>

    <div class="overflow-x-auto rounded-lg border border-gray-200 bg-white">
        <table class="min-w-full text-sm">
            <thead class="bg-gray-50 text-left text-gray-600">
                <tr>
                    <th class="px-3 py-2 font-medium">Waktu</th>
                    <th class="px-3 py-2 font-medium">User</th>
                    <th class="px-3 py-2 font-medium">Aksi</th>
                    <th class="px-3 py-2 font-medium">Subjek</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse ($logs as $log)
                    <tr>
                        <td class="px-3 py-2 text-gray-600 whitespace-nowrap">{{ $log->created_at->format('d/m/Y H:i') }}</td>
                        <td class="px-3 py-2">{{ $log->user?->name ?? 'sistem' }}</td>
                        <td class="px-3 py-2">{{ $log->action }}</td>
                        <td class="px-3 py-2 text-gray-600">
                            {{ $log->subject_type ? class_basename($log->subject_type).'#'.$log->subject_id : '—' }}
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="px-3 py-6 text-center text-gray-500">Belum ada log.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $logs->links() }}</div>
@endsection
