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
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
