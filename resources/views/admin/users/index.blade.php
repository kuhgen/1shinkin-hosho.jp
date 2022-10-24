<x-app-layout>

    @if (session('message'))
        <div class="alert alert-danger" role="alert">
            <p class="mb-0">{{ session('message') }}</p>
        </div>
    @endif

    <div class="table-responsive">
        <table class="table bg-white">
            <thead>
                <tr>
                    <th class="text-center">信用金庫名</th>
                    <th class="text-center">金融コード</th>
                    <th class="text-center">ユーザID</th>
                    <th class="text-center">パスワード</th>
                    <th class="text-center"></th>
                </tr>
            </thead>
            <tbody>
                @foreach ($users as $user)
                    <tr>
                        <td class="text-center">{{ $user->bank_name}}</td>
                        <td class="text-center">{{ $user->bank_code}}</td>
                        <td class="text-center">{{ $user->user_id }}</td>
                        <td class="text-center">********</td>
                        <td class="text-center">
                            <a href="{{ route('admin.users.edit', $user) }}"
                            class="btn btn-outline-primary text-nowrap">編集</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="my-5">
        {{ $users->links() }}
    </div>

</x-app-layout>
