@extends('layout.principal')

@section('fundo', '#fcf7f7')

@section('title', 'Cadastro de dicas')

@section('content')
    @vite('resources/js/editar_dica.js')

    <div class="container d-flex justify-content-center py-4">

        <div class="col-md-8 col-lg-7 rounded-5 p-5 text-white" style="background-color: #bd2323;">

            <h1 class="text-center mb-5">
                Editar dica
            </h1>
            @if ($dica->imagem)
                <img src="{{ Storage::url($dica->imagem) }}" alt="Imagem da dica" class="img-thumbnail mb-2 d-block mx-auto"
                    style="max-width: 200px;">
            @else
                <p>Nenhuma imagem cadastrada.</p>
            @endif
            <div class="col-lg-12 col-md-12 col-sm-12 mt-3 mb-3">
                <label class="form-label">Título</label>
                <input type="text" class="form-control form-control-sm" id="titulo" name="titulo" placeholder="">
            </div>

            <div class="col-lg-12 col-md-12 col-sm-12 mt-3 mb-3">
                <label class="form-label">
                    Carregue o arquivo do cardápio:
                </label>

                <input type="file" name="imagem" id="imagem" class="form-control border">
            </div>

            <div class="col-lg-12 col-md-12 col-sm-12 mt-3 mb-3">
                <label class="form-label">Descrição</label>
                <input type="text" class="form-control form-control-sm" id="descricao" name="descricao" placeholder="">
            </div>
            <div class="col-lg-12  col-md-12 col-sm-12 mt-3 mb-3">
                <label for="categoria" class="form-label text-start">Categoria:</label>
                <select name="tipo_categoria" id="categoria"
                    class="form-select w-60 border d-flex flex-column align-items-end">
                    <option selected> </option>
                    <option value="1">Frutas e verduras</option>
                    <option value="2">Proteínas</option>
                    <option value="3">Hidratação</option>
                    <option value="4">Lanches saudáveis</option>
                </select>
            </div>
            <input type="hidden" id="dica_id" value="{{ $dica->id }}">
            <div class="text-center mt-5">
                <button type="submit" class="btn btn-danger rounded-4 fs-3 px-4" id="editar">
                    Salvar
                </button>
            </div>

        </div>

    </div>

@endsection
