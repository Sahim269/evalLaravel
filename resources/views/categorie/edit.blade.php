@extends('base')

@section('title', 'Edition d\' une categorie')

@section('content')
    <div>
        <h1 class="text-3xl">Edition d'une categorie</h1>
        <span class="block text-gray-300 text-sm font-light">Veuillez renseigner les informations</span>
    </div>
    @if (Session::has('success'))
        <div class="bg-green-700 p-3 w-fit">
            <p>{{Session::get('success')}}</p>
        </div>
    @endif
    <div>
        <form class="space-y-6" action="{{ route('categorie.update',['categorie'=>$categorie->id]) }}" method="post">
            @csrf
            @method('put')
            <div class="flex flex-col items-start gap-2">
                <label for="libelle_categorie">Libelle categorie <span class="text-red-300">*</span></label>
                <input value="{{ $categorie->libelle_categorie }}" type="text" class="text-white bg-transparent border-0 border-b-2 focus:outline-hidden" id="libelle_categorie" name="libelle_categorie">
                @error('libelle_categorie')
                    <span class="text-red-500 font-light text-sm">{{$message}}</span>
                @enderror
            </div>
            <button type="submit" class="bg-blue-300 text-black p-3 rounded-2xl outline">Enregistrer</button>
        </form>
    </div>
@endsection
