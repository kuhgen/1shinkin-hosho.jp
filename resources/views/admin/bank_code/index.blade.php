<x-admin-layout>

    <div class="table-responsive">
        <table class="table bg-white">
            <colgroup>
                <col width="50%">
                <col width="50%">
            </colgroup>
            <thead>
                <tr>
                    <th class="text-center py-3">信用金庫名</th>
                    <th class="text-center py-3">金融コード</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($users as $user)
                    <tr>
                        <td class="text-center align-middle">{{ $user->bank_name}}</td>
                        <td class="text-center align-middle">{{ $user->bank_code}}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="my-5">
        {{ $users->links() }}
    </div>

</x-admin-layout>
