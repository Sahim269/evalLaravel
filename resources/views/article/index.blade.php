@extends('base')

@section('title',"Liste")

@section('content')
    <div class="flex flex-row-reverse justify-between">
        <a href="{{ route('article.create') }}" class="bg-primary p-3 rounded-2xl">Nouvel article</a>
        @if (Session::has('success'))
            <div class="bg-green-700 w-fit text-center p-3 flex items-center">
                <p>{{ Session::get('success') }}</p>
            </div>
        @endif
    </div>
    <div>
        <table style="width: 100%" class="border-separate border-spacing-2 border border-gray-400 dark:border-gray-500">
            <thead>
                <tr>
                    <th class="border p-2.5 border-gray-300 dark:border-gray-600">Id Cour</th>
                    <th class="border p-2.5 border-gray-300 dark:border-gray-600">Contenu</th>
                    <th class="border p-2.5 border-gray-300 dark:border-gray-600">Libelle</th>
                    <th class="border p-2.5 border-gray-300 dark:border-gray-600">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($articles as $article)
                    <tr>
                        <td class="border p-2.5 border-gray-300 dark:border-gray-700"> {{ $article->id }}
                        </td>
                        <td class="border p-2.5 border-gray-300 dark:border-gray-700">
                            {{ $article->contenu }} </td>
                        <td class="border p-2.5 border-gray-300 dark:border-gray-700">
                            {{ $article->categorie->libelle_categorie }} </td>
                        <td class="border p-2.5 border-gray-300 dark:border-gray-700">
                            <div class="flex  shrink justify-evenly">
                                <a href="{{ route('article.edit', ['article' => $article->id]) }}">
                                    <span class="material-symbols-outlined text-green-300">
                                        edit
                                    </span>
                                </a>
                                <form action="{{ route('article.destroy', ['article' => $article->id]) }}" method="POST">
                                    @csrf
                                    @method('delete')
                                    <button onclick="confirm('Voulez vous supprimer cet article ?')" type="submit">
                                        <span class="material-symbols-outlined text-red-300">
                                            delete
                                        </span>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr style="">
                        <td colspan="3" class="text-center font-bold p-2.5 text-gray-300">Aucun article enregistrer
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
