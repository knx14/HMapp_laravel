@extends('layouts.dashboard')

@section('title', 'ユーザー詳細')
@section('header-title', 'ユーザー詳細')

@section('content')
<div class="py-8">
    <div class="max-w-3xl mx-auto px-4">
        <div class="mb-4">
            <a href="{{ route('user-management.index') }}" class="inline-flex items-center text-blue-600 hover:text-blue-800 font-semibold">ユーザー一覧に戻る</a>
        </div>

        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">{{ session('success') }}</div>
        @endif
        @if($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                {{ $errors->first() }}
            </div>
        @endif

        <div class="bg-white rounded-2xl shadow p-8 mb-6 space-y-4">
            <h2 class="text-xl font-semibold mb-4">ユーザー情報</h2>
            <p class="text-gray-700"><span class="font-semibold">Cognito Sub:</span> {{ $user->cognito_sub ?? '-' }}</p>
            <p class="text-gray-700"><span class="font-semibold">登録日:</span> {{ $user->created_at?->copy()->timezone(config('measurements.display_timezone'))->format('Y-m-d H:i') ?? '-' }}</p>
            <p class="text-gray-700"><span class="font-semibold">所属:</span> {{ $user->organization ?? '未入力' }}</p>
            <form method="POST" action="{{ route('user-management.organization', $user) }}" class="space-y-2"
                  data-user-name="{{ $user->name }}"
                  data-current-organization="{{ $user->organization ?? '' }}"
                  onsubmit="return confirmOrganizationCorrection(this);">
                @csrf
                @method('PUT')
                <label class="block text-sm font-semibold">所属
                    <input type="text" name="organization" required maxlength="100" value="{{ old('organization', $user->organization) }}" class="mt-1 w-full border rounded px-3 py-2">
                </label>
                <p class="text-xs text-gray-500">保存すると、このユーザーの圃場と測定を見たり操作したりできる所属が変わることがあります。</p>
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-lg">所属を保存</button>
            </form>
            <form method="POST" action="{{ route('user-management.update', $user) }}" class="space-y-2">
                @csrf
                @method('PUT')
                <label class="block text-sm font-semibold">ユーザー名
                    <input type="text" name="name" required maxlength="255" value="{{ old('name', $user->name) }}" class="mt-1 w-full border rounded px-3 py-2">
                </label>
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-lg">ユーザー名を保存</button>
            </form>
            <form method="POST" action="{{ route('user-management.update', $user) }}" class="space-y-2">
                @csrf
                @method('PUT')
                <label class="block text-sm font-semibold">メールアドレス
                    <input type="email" name="email" required maxlength="255" value="{{ old('email', $user->email) }}" class="mt-1 w-full border rounded px-3 py-2">
                </label>
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-lg">メールアドレスを保存</button>
            </form>
            <p class="text-gray-700"><span class="font-semibold">権限:</span> {{ $user->isAdmin() ? '管理者' : '一般ユーザー' }}</p>
            @if($user->isAdmin())
                <p class="text-gray-700"><span class="font-semibold">管理者になった日時:</span> {{ $user->admin_granted_at?->format('Y-m-d H:i') ?? '-' }}</p>

                @if(! $user->is(auth()->user()))
                    <form method="POST" action="{{ route('user-management.revoke-admin', $user) }}" class="mt-6"
                          onsubmit="return confirm(@js(($user->name ?? '') . ' さんを一般ユーザーに戻します。よろしいですか？'));">
                        @csrf
                        <button type="submit" class="bg-red-600 hover:bg-red-700 text-white font-bold py-2 px-4 rounded">
                            一般ユーザーに戻す
                        </button>
                    </form>
                @endif
            @endif
        </div>

        <div class="bg-white rounded-2xl shadow p-8 mb-6">
            <h2 class="text-xl font-semibold mb-4">管理者権限の履歴</h2>
            @if($roleEvents->isEmpty())
                <p class="text-gray-500">履歴はありません。</p>
            @else
                <table class="w-full text-sm">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-2 text-left font-semibold text-gray-700">日時</th>
                            <th class="px-4 py-2 text-left font-semibold text-gray-700">内容</th>
                            <th class="px-4 py-2 text-left font-semibold text-gray-700">操作した人</th>
                            <th class="px-4 py-2 text-left font-semibold text-gray-700">IPアドレス</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @foreach($roleEvents as $event)
                            <tr>
                                <td class="px-4 py-2 text-gray-900">{{ $event->created_at?->format('Y-m-d H:i') }}</td>
                                <td class="px-4 py-2 {{ $event->action === 'grant_failed' ? 'text-red-700' : 'text-gray-900' }}">{{ $event->actionLabel() }}</td>
                                <td class="px-4 py-2 text-gray-900">{{ $event->actor?->name ?? 'サーバー上のコマンド' }}</td>
                                <td class="px-4 py-2 text-gray-900">{{ $event->ip_address ?? '-' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>

        <div class="bg-white rounded-2xl shadow p-8">
            <h2 class="text-xl font-semibold mb-4">所属訂正の履歴</h2>
            @if($organizationEvents->isEmpty())
                <p class="text-gray-500">履歴はありません。</p>
            @else
                <table class="w-full text-sm">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-2 text-left font-semibold text-gray-700">日時</th>
                            <th class="px-4 py-2 text-left font-semibold text-gray-700">内容</th>
                            <th class="px-4 py-2 text-left font-semibold text-gray-700">操作した人</th>
                            <th class="px-4 py-2 text-left font-semibold text-gray-700">IPアドレス</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @foreach($organizationEvents as $event)
                            <tr>
                                <td class="px-4 py-2 text-gray-900">{{ $event->created_at?->format('Y-m-d H:i') }}</td>
                                <td class="px-4 py-2 text-gray-900">{{ $event->actionLabel() }}</td>
                                <td class="px-4 py-2 text-gray-900">{{ $event->actor?->name ?? 'サーバー上のコマンド' }}</td>
                                <td class="px-4 py-2 text-gray-900">{{ $event->ip_address ?? '-' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>
    </div>
</div>
<script>
function confirmOrganizationCorrection(form) {
    const name = form.dataset.userName || 'このユーザー';
    const before = form.dataset.currentOrganization || '未入力';
    const input = form.querySelector('[name="organization"]');
    const after = (input && input.value.trim()) || '未入力';
    return confirm(name + ' さんの所属を「' + before + '」から「' + after + '」に変更します。圃場と測定の共有範囲が変わることがあります。保存しますか？');
}
</script>
@endsection
