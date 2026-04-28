<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>単語登録</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body>
    <div class="container mt-4">

        <h1>単語登録</h1>

        {{-- バリデーションエラーがあれば表示する --}}
        @if ($errors->any())
            <div class="alert alert-danger">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        {{-- 登録フォーム --}}
        <form action="{{ route('words.store') }}" method="POST">
            @csrf {{-- セキュリティ用トークン（必須） --}}

            <div class="mb-3">
                <label>英単語</label>
                <input type="text" name="english" class="form-control" value="{{ old('english') }}">
            </div>

            <div class="mb-3">
                <label>日本語訳</label>
                <input type="text" name="japanese" class="form-control" value="{{ old('japanese') }}">
            </div>

            <div class="mb-3">
                <label>例文（任意）</label>
                <textarea name="example_sentence" class="form-control">{{ old('example_sentence') }}</textarea>
            </div>

            <div class="mb-3">
                <label>難易度</label>
                <select name="difficulty" class="form-control">
                    <option value="easy">easy</option>
                    <option value="medium" selected>medium</option>
                    <option value="hard">hard</option>
                </select>
            </div>

            <button type="submit" class="btn btn-primary">登録する</button>
            <a href="{{ route('words.index') }}" class="btn btn-secondary">戻る</a>
        </form>

    </div>
</body>
</html>
