<!DOCTYPE html>
<html lang="ja">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="ie=edge">
  <title></title>
</head>
<body>

    <h1>ユーザー画面トップ</h1>

    @if (session('message'))
        <p>{{ session('message') }}</p>
    @endif

    @if (Auth::guard('users')->check())
        <p>ユーザ（User）ユーザID {{ Auth::guard('users')->user()->user_id }}でログインしています</p>
    @else
        <p>ユーザ（User）でログインしていません。</p>
    @endif

    <p><a href="/logout">ログアウト</a></p>

</body>
</html>