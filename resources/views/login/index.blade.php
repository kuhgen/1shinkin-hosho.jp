<!DOCTYPE html>
<html lang="ja">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="ie=edge">
  <title></title>
</head>
<body>
  <h1>ユーザーログイン</h1>
  
  @if (session('message'))
    <p>{{ session('message') }}</p>
  @endif
  
  @error('login')
  <p>{{ $message }}</p>
  @enderror

  <form method="POST" action="/login">
    @csrf
    <div>
        <label>ユーザーID</label>
        <input type="text" name="user_id" value="{{ old('user_id') }}">
        @error('user_id')
            <p>{{ $message }}</p>
        @enderror
    </div>
    
    <div>
        <label>パスワード</label>
        <input type="password" name="password" value="{{ old('password') }}">
        @error('password')
            <p>{{ $message }}</p>
        @enderror
    </div>

    <button type="submit">ログイン</button>

  </form>

</body>
</html>