@extends('layouts.app')

@section('content')
<div class="container py-4" style="max-width: 420px;">
  <h1 class="h4 mb-3">ログイン</h1>

  @if ($errors->any())
    <div class="alert alert-danger">
      {{ $errors->first() }}
    </div>
  @endif

  <form method="POST" action="/login">
    @csrf
    <div class="mb-3">
      <label class="form-label">メールアドレス</label>
      <input name="email" type="email" class="form-control" value="{{ old('email') }}" required autofocus>
    </div>
    <div class="mb-3">
      <label class="form-label">パスワード</label>
      <input name="password" type="password" class="form-control" required>
    </div>
    <div class="form-check mb-3">
      <input class="form-check-input" type="checkbox" name="remember" id="remember">
      <label class="form-check-label" for="remember">ログイン状態を保持</label>
    </div>
    <button class="btn btn-primary w-100" type="submit">ログイン</button>
  </form>
</div>
@endsection
