<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Word; // Wordモデルを使うと宣言

class WordController extends Controller
{
    /**
     * 単語の一覧を表示する
     */
    public function index()
    {
        // wordsテーブルから全件取得してビューに渡す
        $words = Word::all();

        // resources/views/words/index.blade.phpを表示する
        // $wordsというデータを持っていく
        return view('words.index', compact('words'));
    }

    /**
     * 単語登録フォームを表示する
     */
    public function create()
    {
        // 登録フォームのBladeを表示するだけ（DBは何もしない）
        return view('words.create');
    }

    /**
     * 入力された単語をDBに保存する
     */
    public function store(Request $request)
    {
        // バリデーション（入力チェック）
        // 条件を満たさない場合は自動でフォームに戻る
        $request->validate([
            'english'          => 'required',         // 英単語は必須
            'japanese'         => 'required',         // 日本語訳は必須
            'example_sentence' => 'nullable',         // 例文は空欄OK
            'difficulty'       => 'required|in:easy,medium,hard', // 難易度は3択のみ
        ]);

        // バリデーションを通過したデータをDBに保存する
        Word::create($request->only([
            'english',
            'japanese',
            'example_sentence',
            'difficulty',
        ]));

        // 保存後は一覧画面にリダイレクトする（PRGパターン）
        return redirect()->route('words.index');
    }


    /**
     * Display the specified resource.
     */
    //指定した単語の詳細を表示する
    public function show(string $id)
    {
            //idをもとにwordテーブルから1件取得する
            //見つからない場合は自動で404エラーを返す
            $word = Word::findOrFail($id);

            //取得した$wordBladeに渡して詳細画面を表示する
            return view('words.show', compact('word'));
        }

    /**
     * 編集フォームを表示する
     */
    public function edit(string $id)
    {
        //編集対象の単度を1件取得する
        $word = Word::findOrFail($id);

        //取得した$wordを編集フォームのBladeに渡す
        return view('words.edit', compact('word'));

    }

    /**
     * 編集内容をDBに保存する
     */
    public function update(Request $request, string $id)
    {
        //バリデーション)(store()と同じ内容)
        $request->validate([
            'english'          => 'required',
            'japanese'         => 'required',
            'example_sentence' => 'nullable',
            'difficulty'       => 'required|in:easy,medium,hard',
        ]);

        //編集対象の単語を取得してDBを更新する
        $word = Word::findOrFail($id);
        $word->update($request->only([
            'english',
            'japanese',
            'example_sentence',
            'difficulty',
        ]));

        //更新後は一覧画面にリダイレクトする
        return redirect()->route('words.index');
    }

    //指定した単語をDBから削除する
    public function destroy(string $id)
    {
        //削除対象の単語を一件取得する
        $word =Word::findOrFail($id);

        //DBから削除する
        $word->delete();

        //削除後は一覧画面にリダイレクトする
        return redirect()->route('words.index');
    }
}
