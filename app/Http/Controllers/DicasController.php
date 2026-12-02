<?php

namespace App\Http\Controllers;

use App\Models\Dicas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DicasController extends Controller
{
    public function dicas_html(Request $request)
    {
        $funcionario = $request->funcionario;
        $aluno = $request->aluno;
        $sou_aluno = $request->sou_aluno;
        $dados = Dicas::select('dicas.imagem', 'dicas.titulo', 'dicas.descricao','dicas.id')->get();

        return view('dicas')->with('funcionario', $funcionario)->with('aluno', $aluno)->with('sou_aluno', $sou_aluno)->with('dados', $dados);
    }

    public function cadastro_dicas(Request $request)
    {
        $funcionario = $request->funcionario;
        $aluno = $request->aluno;
        $sou_aluno = $request->sou_aluno;
        $dados = Dicas::select('dicas.imagem', 'dicas.titulo', 'dicas.descricao', 'dicas.id')->get();

        return view('cadastro_dicas')->with('funcionario', $funcionario)->with('aluno', $aluno)->with('sou_aluno', $sou_aluno)->with('dados', $dados);
    }

    public function editar_dicas_html(Request $request, $id)
    {
        $funcionario = $request->funcionario;
        $aluno = $request->aluno;
        $sou_aluno = $request->sou_aluno;
        $dados = Dicas::select('dicas.imagem', 'dicas.titulo', 'dicas.descricao', 'dicas.id')->get();
        $dica = Dicas::find($id);
        if ($dica) {
            return view('editar_dicas')->with('dica', $dica)->with('funcionario', $funcionario)->with('aluno', $aluno)->with('sou_aluno', $sou_aluno)->with('dados', $dados);
        }

        return redirect()->route('dicas');
    }

    public function salvar_dica(Request $request)
    {
        $request->validate([
            'titulo' => 'required|string|max:255',
            'descricao' => 'nullable|string|max:255',
            'categoria' => 'required|string|max:255',
            'imagem' => 'nullable|image',
            'id_funcionario' => 'required|integer|exists:funcionario,id',
        ]);
        try {
            $dica = new Dicas;
            $imagem = $request->file('imagem')->store('dicas', 'public');
            $dica->imagem = $imagem;
            $dica->titulo = $request->titulo;
            $dica->descricao = $request->descricao;
            $dica->categoria = $request->categoria;
            $dica->id_funcionario = $request->id_funcionario;
            $dica->save();

            return response()->json(['message' => 'Dica cadastrada com sucesso!', 'erro' => 'n'], 200);

        } catch (\Throwable $th) {
            return response()->json(['message' => 'Erro ao cadastrar dica', 'erro' => 's', 'msg_erro' => $th->getMessage()], 200);
        }
    }

    public function ver_dica(Request $request)
    {
        $request->validate([
            'titulo' => 'required|string|exists:dicas,titulo',
        ]);
        $dica = Dicas::where('titulo', $request->titulo)->first();
        if ($dica) {
            return response()->json(['dica' => $dica, 'erro' => 'n'], 200);
        } else {
            return response()->json(['message' => 'Dica não encontrada', 'erro' => 's'], 200);
        }
    }

    public function listar_dicas()
    {
        $dicas = Dicas::all();

        return response()->json(['dicas' => $dicas, 'erro' => 'n'], 200);
    }

    public function alterar_dica(Request $request)
    {
        $request->validate([
            'dica_id' => 'required|integer|exists:dicas,id',
            'titulo' => 'required|string|max:255',
            'descricao' => 'nullable|string|max:255',
            'categoria' => 'required|string|max:255',
            'id_funcionario' => 'required|integer|exists:funcionario,id',
        ]);
        try {
            $dica = Dicas::findOrFail($request->dica_id);
            $dica->funcionario;
            $dica->titulo = $request->titulo;
            $dica->descricao = $request->descricao;
            $dica->categoria = $request->categoria;
            $dica->id_funcionario = $request->id_funcionario;
            if ($request->hasFile('imagem')) {
                if ($dica->imagem) {
                    Storage::disk('public')->delete($dica->imagem);
                }
                $dica->imagem = $request->file('imagem')->store('dicas', 'public');
            }
            $dica->save();

            return response()->json(['message' => 'Dica atualizada com sucesso!', 'erro' => 'n'], 200);

        } catch (\Throwable $th) {
            return response()->json(['message' => 'Erro ao atualizar dica', 'erro' => 's', 'msg_erro' => $th->getMessage()], 200);
        }
    }

    public function deletar_dica(Request $request)
    {
        $request->validate([
            'dica_id' => 'required|integer|exists:dicas,id',
        ]);
        try {
            $dica = Dicas::find($request->dica_id);
            if($dica->imagem != null){
                Storage::disk('public')->delete($dica->imagem);
            }
            
            $dica->delete();

            return response()->json(['message' => 'Dica deletada com sucesso!', 'erro' => 'n'], 200);
        } catch (\Throwable $th) {
            return response()->json(['message' => 'Erro ao deletar dica', 'erro' => 's', 'msg_erro' => $th->getMessage()], 200);
        }
    }
}
