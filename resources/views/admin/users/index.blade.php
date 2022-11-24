<x-admin-layout>
    
   
        <div class="d-flex align-items-md-center justify-content-end my-5">
            <div class="row">
                <div class="col-auto ms-auto">
                    <form class="" action="{{ route('admin.users.index') }}" method="get">
                        <div class="input-group">
                            <input name="bank_code" value="{{ $bank_code }}" type="text" class="form-control" placeholder="金融コード">
                            <button class="btn btn-primary" type="submit">検索</button>
                            @if(Request::get('withTrashed'))
                            <input type="hidden" name="withTrashed" value="1">
                            @endif
                        </div>
                    </form>
                </div>
            </div>
        </div>


    @if (session('message'))
        <div class="alert alert-danger" role="alert">
            <p class="mb-0">{{ session('message') }}</p>
        </div>
    @endif

    <div class="table-responsive">
        <table class="table bg-white">
            <colgroup>
                <col width="20%">
                <col width="20%">
                <col width="20%">
                <col width="20%">
                <col width="20%">
            </colgroup>
            <thead>
                <tr>
                    <th class="text-center py-3">信用金庫名</th>
                    <th class="text-center py-3">金融コード</th>
                    <th class="text-center py-3">ユーザID</th>
                    <th class="text-center py-3">パスワード</th>
                    <th class="text-center py-3"></th>
                </tr>
            </thead>
            <tbody>
                @foreach ($users as $user)
                    @php
                        $deleted = $user->deleted_at ? 1 : 0;    
                    @endphp
                    <tr class="{{ $deleted ? 'bg-light text-muted' : '' }}">
                        <td class="text-center align-middle">{{ $user->bank_name}}</td>
                        <td class="text-center align-middle">{{ $user->bank_code}}</td>
                        <td class="text-center align-middle">{{ $user->user_id }}</td>
                        <td class="text-center align-middle">{{ $user->password }}</td>
                        <td class="text-center">
                            @if( !$deleted )
                                <div class="d-flex justify-content-end">
                                    <a href="{{ route('admin.users.edit', $user) }}"
                                    class="btn btn-outline-primary text-nowrap mx-2">編集</a>
                                    <form action="{{ route('admin.users.destroy', $user ) }}" class="mx-2" method="POST" onsubmit="return confirm('本当に削除しますか？')">
                                        @csrf
                                        @method('delete')
                                        <button type="submit" class="btn btn-outline-primary text-nowrap">削除</button>
                                    </form>
                                </div>
                            @else
                                <div class="d-flex justify-content-end">
                                    <span class="mx-2 py-2">削除済</span>
                                </div>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="my-5">
        {{ $users->links() }}
    </div>

</x-admin-layout>
