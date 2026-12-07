@extends('layouts.dashboard')

@section('title', '入力待ちの測定を削除')
@section('header-title', '入力待ちの測定を削除')

@section('content')
<div class="py-8">
    <div class="max-w-3xl mx-auto px-4">
        <div class="bg-white rounded-2xl shadow p-8">
            <h2 class="text-xl font-semibold text-gray-800 mb-2">この測定を削除しますか？</h2>
            <p class="text-sm text-gray-500 mb-6">削除されるのはこの測定の一覧上の行だけです。分析結果と生データは残ります。</p>
            <dl class="grid grid-cols-3 gap-x-4 gap-y-3 text-sm mb-8">
                <dt class="font-semibold text-gray-600">測定ID</dt>
                <dd class="col-span-2 text-gray-900">{{ $upload->id }}</dd>
                <dt class="font-semibold text-gray-600">測定番号</dt>
                <dd class="col-span-2 text-gray-900">{{ $upload->measurement_number ?? '未設定' }}</dd>
                <dt class="font-semibold text-gray-600">圃場名</dt>
                <dd class="col-span-2 text-gray-900">{{ $upload->farm?->farm_name ?? '-' }}</dd>
                <dt class="font-semibold text-gray-600">測定日時</dt>
                <dd class="col-span-2 text-gray-900">{{ $upload->measuredAtLabel() !== '' ? $upload->measuredAtLabel() : '未設定' }}</dd>
                <dt class="font-semibold text-gray-600">現在の状態</dt>
                <dd class="col-span-2 text-gray-900">{{ $statusLabel }}</dd>
            </dl>
            <form method="POST" action="{{ route('measurements.pending.destroy', $upload) }}" class="flex flex-wrap items-center gap-4">
                @csrf
                <input type="hidden" name="status" value="{{ $upload->status }}">
                <button type="submit" class="bg-red-600 hover:bg-red-700 text-white font-bold py-2 px-4 rounded-lg">削除する</button>
                <a href="{{ route('measurements.pending') }}" class="text-sm text-gray-700 hover:text-gray-900">キャンセル</a>
            </form>
        </div>
    </div>
</div>
@endsection
