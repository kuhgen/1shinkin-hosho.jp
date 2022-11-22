<header class="navbar navbar-expand-md navbar-dark bd-navbar">
  <nav class="container-xxl flex-wrap flex-md-nowrap" aria-label="Main navigation">
    <a class="navbar-brand p-0 me-2" href="{{ route('admin') }}" aria-label="">
      <img src="/admin_assets/images/identity.png" alt="" srcset="" class="navbar-brand-img">  
    </a>

    <div class="collapse navbar-collapse" id="bdNavbar">
      <ul class="navbar-nav flex-row flex-wrap bd-navbar-nav pt-2 py-md-0">
        <li class="nav-item col-6 col-md-auto">
          <a class="nav-link p-2" href="{{ route('admin.users.index') }}">信用金庫一覧</a>
        </li>
        <li class="nav-item col-6 col-md-auto">
          <a class="nav-link p-2" href="{{ route('admin.users.index', ['withTrashed'=> '1' ]) }}">信用金庫一覧（削除分込み）</a>
        </li>
        <li class="nav-item col-6 col-md-auto">
          <a class="nav-link p-2" href="{{ route('admin.users.create') }}">新規作成</a>
        </li>
        <li class="nav-item col-6 col-md-auto">
          <a class="nav-link p-2" href="{{ route('admin.bank_code.index') }}">金融コード一覧</a>
        </li>
      </ul>

      <ul class="navbar-nav flex-row flex-wrap ms-md-auto">
        <li class="nav-item dropdown">
          <button type="button" class="btn btn-link nav-link py-2 px-0 px-lg-2 dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false" data-bs-display="static">
            @if (Auth::guard('administrators')->check())
            ユーザID <strong>{{ Auth::guard('administrators')->user()->user_id }}</strong>
            @endif
          </button>
          <ul class="dropdown-menu dropdown-menu-end">
            <li>
                <a class="dropdown-item" href="/admin/logout">ログアウト</a>
            </li>
          </ul>
        </li>
      </ul>

    </div>
  </nav>
</header>