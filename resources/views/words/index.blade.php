<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>単語帳</title>
    <!-- BootstrapでCSSを読み込む -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body>
    <div class="container mt-4">

        <h1>単語一覧</h1>

        <!-- 新規登録ボタン -->
        <a href="{{ route('words.create') }}" class="btn btn-primary mb-3">新規登録</a>

        <!-- 単語の一覧テーブル -->
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>英単語</th>
                    <th>日本語訳</th>
                    <th>難易度</th>
                    <th>操作</th>
                </tr>
            </thead>
            <tbody>
                {{-- $wordsの中身をループして1行ずつ表示する --}}
                @foreach ($words as $word)
                <tr>
                    <td>{{ $word->english }}</td>
                    <td>{{ $word->japanese }}</td>
                    <td>{{ $word->difficulty }}</td>
                    <td>
                        <!-- 詳細ボタン -->
                        <a href="{{ route('words.show', $word->id) }}" class="btn btn-info btn-sm">詳細</a>
                        <!-- 編集ボタン -->
                        <a href="{{ route('words.edit', $word->id) }}" class="btn btn-warning btn-sm">編集</a>
                        <!-- 削除ボタン -->
                        <form action="{{ route('words.destroy', $word->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm">削除</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

    </div>
</body>
</html>
