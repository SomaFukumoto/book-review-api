@extends('layouts.app')

@section('title','Books')
@section('content')
<meta name="csrf-token" content="{{ csrf_token() }}">

<div class="container py-4">
  <h1 class="h4 mb-3">本の一覧（API連携）</h1>
  <div id="list">読み込み中...</div>
</div>

<script>
(async () => {
  try {
    // Sanctum(セッション方式): 最初にCSRFクッキーを取得
    await fetch('/sanctum/csrf-cookie', { credentials: 'same-origin' });

    const res = await fetch('/api/books', { credentials: 'same-origin' });
    if (!res.ok) throw new Error(`HTTP ${res.status}`);
    const data = await res.json();

    const html = data.map(b => `
      <li data-id="${b.id}">
        <strong>${b.title}</strong>（平均: ${Number(b.average_rating).toFixed(2)}）
      </li>
    `).join('');

    document.getElementById('list').innerHTML = `<ul>${html}</ul>`;
  } catch (e) {
    document.getElementById('list').textContent = '読み込みに失敗しました: ' + e.message;
  }
})();
</script>
@endsection
