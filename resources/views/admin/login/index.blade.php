<!DOCTYPE html>
<html lang="ja">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="ie=edge">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-Zenh87qX5JnK2Jl0vWa8Ck2rdkQ2Bzep5IDxbcnCeuOxjzrPF/et3URy9Bv1WTRi" crossorigin="anonymous">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-OERcA2EqjJCMA+/3y+gxIOqMEjwtxJY7qPCqsdltbNJuaOe923+mo//f6V8Qbsw3" crossorigin="anonymous"></script>
  <style>
  html,
  body {
    height: 100%;
  }

  body {
    display: flex;
    align-items: center;
    padding-top: 40px;
    padding-bottom: 40px;
    background-color: #f5f5f5;
  }

  .form-signin {
    max-width: 330px;
    padding: 15px;
  }

  .form-signin .form-floating:focus-within {
    z-index: 2;
  }

  .form-signin input[type="text"] {
    margin-bottom: -1px;
    border-bottom-right-radius: 0;
    border-bottom-left-radius: 0;
  }

  .form-signin input[type="password"] {
    margin-bottom: 10px;
    border-top-left-radius: 0;
    border-top-right-radius: 0;
  }
  </style>
  <title>ログイン画面</title>
</head>
<body class="text-center">
  <main class="form-signin w-100 m-auto">
    <form method="POST" action="/admin/login">
      @csrf
      
      @if (session('message'))
        <p>{{ session('message') }}</p>
      @endif
      
      @error('login')
        <p>{{ $message }}</p>
      @enderror
      
      @error('userid')
          <p>{{ $message }}</p>
      @enderror
      @error('password')
          <p>{{ $message }}</p>
      @enderror

      <div class="form-floating">
        <input type="text" name="user_id" class="form-control" id="floatingInput" placeholder="shinkin1234" value="{{ old('userid') }}">
        <label for="floatingInput">ユーザーID</label>
      </div>
      
      <div class="form-floating">
        <input type="password" name="password" class="form-control" id="floatingPassword" placeholder="Password" value="{{ old('password') }}">
        <label for="floatingPassword">パスワード</label>
      </div>

      <button class="w-100 btn btn-lg btn-primary mt-4" type="submit">ログイン</button>


      <p class="mt-5 mb-3 text-muted">&copy しんきん保証</p>

    </form>
  </main>

</body>
</html>