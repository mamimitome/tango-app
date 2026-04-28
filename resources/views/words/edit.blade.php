<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>単語編集</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body>
    <div class="container mt-4">

        <h1>単語編集</h1>

        {{-- バリデーションエラーがあれば表示する --}}
        @if ($errors->any())
            <div class="alert alert-danger">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        {{-- 編集フォーム --}}
        {{-- PUTメソッドはHTMLのformに直接書けないのでLaravelの@method('PUT')を使う --}}
        <form action="{{ route('words.update', $word->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label>英単語</label>
                {{-- old()がなければ現在のDBの値を表示する --}}
                <input type="text" name="english" class="form-control" value="{{ old('english', $word->english) }}">
            </div>

            <div class="mb-3">
                <label>日本語訳</label>
                <input type="text" name="japanese" class="form-control" value="{{ old('japanese', $word->japanese) }}">
            </div>

            <div class="mb-3">
                <label>例文（任意）</label>
                <textarea name="example_sentence" class="form-control">{{ old('example_sentence', $word->example_sentence) }}</textarea>
            </div>

            <div class="mb-3">
                <label>難易度</label>
                <select name="difficulty" class="form-control">
                    {{-- 現在の難易度と一致するものにselectedをつける --}}
                    <option value="easy"   {{ $word->difficulty === 'easy'   ? 'selected' : '' }}>easy</option>
                    <option value="medium" {{ $word->difficulty === 'medium' ? 'selected' : '' }}>medium</option>
                    <option value="hard"   {{ $word->difficulty === 'hard'   ? 'selected' : '' }}>hard</option>
                </select>
            </div>

            <button type="submit" class="btn btn-warning">更新する</button>
            <a href="{{ route('words.index') }}" class="btn btn-secondary">戻る</a>
        </form>

    </div>
</body>
</html>
