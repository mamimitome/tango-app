<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>単語詳細</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body>
    <div class="container mt-4">

        <h1>単語詳細</h1>

        <table class="table table-bordered">
            <tr>
                <th>英単語</th>
                {{-- コントローラーから渡された$wordの英単語を表示 --}}
                <td>{{ $word->english }}</td>
            </tr>
            <tr>
                <th>日本語訳</th>
                <td>{{ $word->japanese }}</td>
            </tr>
            <tr>
                <th>例文</th>
                {{-- 例文はnullableなので空の場合は「なし」と表示 --}}
                <td>{{ $word->example_sentence ?? 'なし' }}</td>
            </tr>
            <tr>
                <th>難易度</th>
                <td>{{ $word->difficulty }}</td>
            </tr>
        </table>

        {{-- 編集ボタン・一覧に戻るボタン --}}
        <a href="{{ route('words.edit', $word->id) }}" class="btn btn-warning">編集</a>
        <a href="{{ route('words.index') }}" class="btn btn-secondary">一覧に戻る</a>

    </div>
</body>
</html>
