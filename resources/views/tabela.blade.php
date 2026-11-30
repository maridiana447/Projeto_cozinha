@extends('layout.principal')
@section('title', 'Tabela')
@section('fundo', '#BD2323')
@section('content')
    @vite('resources/js/tabela.js')
    <h2 class="text-center text-white mb-3">Tabela de funcionários</h2>
    <div class="border rounded-3 overflow-auto">
        <table class="table mb-0">
            <thead>
                <tr>
                    <th scope="col">Imagem</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($dados as $d)
                    <tr>
                        <td>
                            @if (isset($d->imagem))
                                <img src="{{ Storage::url($d->imagem) }}" alt="imagem"
                                    style="max-width: 100px; max-height:100px;">
                            @endif
                        </td>
                        <td>
                            <a onclick="deleta_cardapio({{ $d->id }})" class="btn btn-primary">Excluir</a>
                        </td>    
                    </tr>
                @endforeach

            </tbody>
        </table>
    </div>
    <div class="row mt-3 justify-content-center d-flex">
        @foreach ($dados as $d)
            <div class="col-3 mb-3">
                <div class="card" style="width: 18rem;">
                    <img src="{{ Storage::url($d->imagem) }}" class="card-img-top" alt="...">
                    <div class="card-body">
                        <h5 class="card-title">{{ $d->nome}}</h5>
                        <p class="card-text"></p>
                        <a href="#" class="btn btn-primary">Editar</a>
                        <a onclick="deleta_cardapio({{ $d->id }})" class="btn btn-primary">Excluir</a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

@endsection
