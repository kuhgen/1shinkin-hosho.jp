<x-admin-layout>

    @if ($errors->any())
        <div class="alert alert-danger" role="alert">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="col-6 mx-auto my-5">
        <form class="needs-validation" action="{{ route('admin.users.update', $user) }}" method="post">
            @csrf
            @method('patch')

            <div class="row g-3">
                <div class="col-12">
                    <label class="form-label" for="bankCode">金融コード</label>
                    <input readonly disabled class="form-control"  id="bankCode" name="bank_code" value="{{ @$user->bank_code }}" />
                </div>
                <div class="col-12">
                    <label class="form-label" for="bankName">信用金庫名</label>
                    <input class="form-control" id="bankName" name="bank_name"
                        value="{{ old('bank_name', @$user->bank_name) }}" />
                </div>
                <div class="col-12">
                    <label class="form-label" for="userId">ユーザID</label>
                    <input readonly disabled class="form-control" id="userId" name="user_id"
                        value="{{ @$user->user_id }}" />
                </div>
                <div class="col-12">
                    <label class="form-label" for="password">パスワード</label>
                    <input class="form-control" id="password" name="password"
                        value="{{ old('password', @$user->password) }}" />
                </div>
            </div>
            <hr class="my-4">
            <button class="w-100 btn btn-primary btn-lg" type="submit">更新する</button>
        </form>
    </div>


</x-admin-layout>