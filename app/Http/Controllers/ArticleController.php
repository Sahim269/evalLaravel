<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Categorie;
use Illuminate\Http\Request;

class ArticleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $articles = Article::where('publish', '=', true)->get();
        return view('article.index', compact('articles'));
    }

    public function indexArchive()
    {
        $articles = Article::where('publish', '=', false)->get();
        return view('article.index', compact('articles'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Categorie::all();
        return view('article.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'contenu' => 'required',
            'categorie_id' => 'required',
            'publish' => ''
        ]);

        $validated['publish'] = $request->publish != null ? true : false;

        Article::create($validated);

        return back()->with('success', 'Article ajouter avec succés');
    }

    /**
     * Display the specified resource.
     */
    public function show(Article $article)
    {
        return view('article.show', compact('article'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Article $article)
    {
        $categories = Categorie::all();
        return view('article.edit', compact('article', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Article $article)
    {
        $validated = $request->validate([
            'contenu' => 'required',
            'categorie_id' => 'required',
            'publish' => ''
        ]);

        $validated['publish'] = $request->publish != null ? true : false;


        $article->update($validated);

        return redirect()->route('article.index')->with('success', 'Article modifié avec succés');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Article $article)
    {
        $article->delete();

        return back()->with('success', 'Article supprimé avec succés');
    }
}
