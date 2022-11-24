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
        <form class="needs-validation" action="{{ route('admin.users.store') }}" method="post">
            @csrf

            <div class="row g-3">
                <div class="col-12">
                    <label class="form-label" for="bankCode">金融コード</label>
                    <input class="form-control" id="bankCode" name="bank_code"
                        value="{{ old('bank_code', @$bank_code) }}" />
                </div>
                <div class="col-12">
                    <label class="form-label" for="bankName">信用金庫名</label>
                    <input class="form-control" id="bankName" name="bank_name"
                        value="{{ old('bank_name', @$bank_name) }}" />
                </div>
            </div>
            <hr class="my-4">
            <button class="w-100 btn btn-primary btn-lg" type="submit">登録する</button>
        </form>
    </div>
    <script>
        (function(){
            function convertHankaku(value){
                let ret;
                ret = value.replace(/[０-９]/g, (str) => {
                    return String.fromCharCode(str.charCodeAt(0) - 65248 );
                });
                return ret;
            }
            document.getElementById('bankCode').addEventListener('blur', (e)=>{
                e.target.value = convertHankaku(e.target.value);
            });
        })();
    </script>


</x-admin-layout>