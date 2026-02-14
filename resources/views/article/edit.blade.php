@extends('base')

@section('title', 'Edition d\' un article')

@section('content')
    <div>
        <h1 class="text-3xl">Edition d'un article</h1>
        <span class="block text-gray-300 text-sm font-light">Veuillez renseigner les informations</span>
    </div>
    @if (Session::has('success'))
        <div class="bg-green-700 p-3 w-fit">
            <p>{{Session::get('success')}}</p>
        </div>
    @endif
    <div>
        <form class="space-y-6" action="{{ route('article.update',['article'=>$article->id]) }}" method="post">
            @csrf
            @method('put')
            <div class="flex flex-col items-start gap-2">
                <label for="contenu">Contenu <span class="text-red-300">*</span></label>
                <input value="{{ $article->contenu }}" type="text" class="text-white bg-transparent border-0 border-b-2 focus:outline-hidden" id="contenu" name="contenu">
                @error('contenu')
                    <span class="text-red-500 font-light text-sm">{{$message}}</span>
                @enderror
            </div>
            <div class="flex flex-col items-start gap-2">
                <label for="categorie_id">Categorie <span class="text-red-300">*</span></label>
                <select class="bg-transparent" name="categorie_id" id="categorie_id">
                    @foreach ($categories as $categorie)
                        <option {{ $article->categorie->id == $categorie->id ? 'selected' : '' }} value="{{ $categorie->id }}">{{$categorie->libelle_categorie}}</option>
                    @endforeach
                </select>
                @error('categorie_id')
                    <span class="text-red-500 font-light text-sm">{{$message}}</span>
                @enderror
            </div>
            <div class="flex flex-col items-start gap-2">
                <label for="publish">Publié <span class="text-red-300">*</span></label>
                <input {{ $article->publish ? 'checked' : '' }} type="checkbox"  id="publish" name="publish">
                @error('publish')
                    <span class="text-red-500 font-light text-sm">{{$message}}</span>
                @enderror
            </div>
            <button type="submit" class="bg-blue-300 text-black p-3 rounded-2xl outline">Enregistrer</button>
        </form>
    </div>
@endsection
