@extends('layouts.dashboard')

@section('title', '推定結果の入力待ち')
@section('header-title', '推定結果の入力待ち')

@section('content')
<div class="py-8">
    <div class="max-w-7xl mx-auto px-4">
        <div class="mb-4">
            <a href="{{ route('measurements.index') }}" class="inline-flex items-center text-sm text-blue-600 hover:text-blue-800 font-semibold">測定データ一覧に戻る</a>
        </div>

        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">{{ session('error') }}</div>
        @endif

        <div class="bg-white rounded-2xl shadow p-8">
            <div class="flex flex-wrap justify-between items-center gap-4 mb-4">
                <div>
                    <h2 class="text-xl font-semibold text-gray-800">推定結果の入力待ち</h2>
                    <p class="text-sm text-gray-500 mt-1">新しい順に50件まで表示します。</p>
                </div>
                <a href="{{ route('upload-management.create') }}" class="inline-flex items-center bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-lg transition">
                    測定を手動で登録
                </a>
            </div>
            @if($pendingUploads->isEmpty())
                <p class="text-gray-500">入力待ちの測定はありません。</p>
            @else
                <ul class="divide-y divide-gray-200">
                    @foreach($pendingUploads as $pending)
                        <li class="py-3 flex flex-wrap items-center justify-between gap-2">
                            <div class="text-sm text-gray-800">
                                <span class="font-medium">ID: {{ $pending->id }}</span>
                                <span class="ml-2">{{ $pending->farm?->farm_name ?? '-' }}</span>
                                <span class="ml-2 text-gray-600">{{ $pending->measuredAtLabel() }}</span>
                            </div>
                            <div class="flex items-center gap-4">
                                @if($pending->status === \App\Models\Upload::STATUS_PROCESSING && $pending->analysisResult)
                                    <a href="{{ route('estimation-results.input-result-value', ['farm' => $pending->farm_id, 'analysisResult' => $pending->analysisResult->id]) }}" class="text-blue-600 hover:text-blue-800 font-semibold text-sm">測定値を入力</a>
                                @else
                                    <a href="{{ route('estimation-results.input', ['farm' => $pending->farm_id]) }}?upload_id={{ $pending->id }}" class="text-blue-600 hover:text-blue-800 font-semibold text-sm">測定点を入力</a>
                                @endif
                                <a href="{{ route('measurements.pending.delete', $pending) }}" class="text-sm text-red-700 hover:text-red-800">削除</a>
                            </div>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>
    </div>
</div>
@endsection
