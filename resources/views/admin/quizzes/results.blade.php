<x-app-layout>
<div class="py-6">
    <div class="max-w-5xl mx-auto px-4">
        
        {{-- HEADER --}}
        <div class="mb-6">
            <a href="{{ route('admin.quizzes.show', $quiz->id) }}" class="text-indigo-600 hover:text-indigo-800 text-sm font-semibold">
                ← Kembali ke Detail Quiz
            </a>
            <h1 class="text-3xl font-extrabold text-gray-800 mt-2">📊 Hasil: {{ $quiz->title }}</h1>
        </div>

        @if($results->count() > 0)
        <div class="card overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50 border-b">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase">No</th>
                            <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase">Nama Siswa</th>
                            <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase">Email</th>
                            <th class="px-6 py-3 text-center text-xs font-bold text-gray-500 uppercase">Nilai</th>
                            <th class="px-6 py-3 text-center text-xs font-bold text-gray-500 uppercase">Benar</th>
                            <th class="px-6 py-3 text-center text-xs font-bold text-gray-500 uppercase">Status</th>
                            <th class="px-6 py-3 text-center text-xs font-bold text-gray-500 uppercase">Tanggal</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        @foreach($results as $index => $result)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 text-sm font-bold text-gray-600">{{ $index + 1 }}</td>
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 bg-indigo-100 rounded-full flex items-center justify-center font-bold text-indigo-600 text-sm">
                                        {{ strtoupper(substr($result->user->name, 0, 1)) }}
                                    </div>
                                    <span class="font-semibold text-gray-700">{{ $result->user->name }}</span>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-500">{{ $result->user->email }}</td>
                            <td class="px-6 py-4 text-center">
                                <span class="inline-block px-3 py-1 rounded-full text-sm font-bold
                                    {{ $result->score >= 80 ? 'bg-green-100 text-green-700' : 
                                       ($result->score >= 60 ? 'bg-yellow-100 text-yellow-700' : 'bg-red-100 text-red-700') }}">
                                    {{ $result->score }}%
                                </span>
                            </td>
                            <td class="px-6 py-4 text-center text-sm font-bold text-gray-600">
                                {{ $result->correct_answers }}/{{ $result->total_questions }}
                            </td>
                            <td class="px-6 py-4 text-center">
                                @if($result->is_passed)
                                    <span class="text-green-500 font-bold">✅ Lulus</span>
                                @else
                                    <span class="text-red-500 font-bold">❌ Belum Lulus</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-center text-sm text-gray-500">
                                {{ $result->completed_at->format('d M Y H:i') }}
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        @else
        <div class="card p-12 text-center">
            <p class="text-6xl mb-4">👥</p>
            <p class="text-xl font-bold text-gray-400">Belum ada siswa yang mengerjakan quiz ini</p>
        </div>
        @endif

    </div>
</div>
</x-app-layout>