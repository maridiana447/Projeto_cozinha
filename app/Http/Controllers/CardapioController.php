<?php

namespace App\Http\Controllers;

use App\Models\Cardapio;
use Illuminate\Http\Request;

class CardapioController extends Controller
{
    public function cardapio_html(Request $request)
    {
        $funcionario = $request->funcionario;
        $aluno = $request->aluno;
        $sou_aluno = $request->sou_aluno;
        return view('cadastro_cardapio')->with('funcionario', $funcionario)->with('aluno', $aluno)->with('sou_aluno', $sou_aluno);
    }

    public function tabela_html(Request $request)
    {
        /*puxando informações de duas tabelas com inner join:
        $dados = Usuario::select('usuarios.nome', 'usuarios.email', 'usuarios.cpf', 'funcionarios.cargo', funcionarios.nif)
        ->join('funcionarios', 'usuarios.id', '=', 'funcionarios.usuario_id')
        ->get();
        */
        $aluno = $request->aluno;
        $dados = Cardapio::select('cardapios.imagem', 'cardapios.id')->get();

        return view('tabela')->with('dados', $dados)->with('aluno', $aluno);
    }

    public function mostrar(Request $request)
    {
        /*puxando informações de duas tabelas com inner join:
        $dados = Usuario::select('usuarios.nome', 'usuarios.email', 'usuarios.cpf', 'funcionarios.cargo', funcionarios.nif)
        ->join('funcionarios', 'usuarios.id', '=', 'funcionarios.usuario_id')
        ->get();
        */
        
        $funcionario = $request->funcionario;
        $sou_aluno = $request->sou_aluno;
        $aluno = $request->aluno;
        $dados = Cardapio::select('cardapios.imagem')->get();

        return view('cardapio')->with('dados', $dados)->with('aluno', $aluno)->with('funcionario', $funcionario)->with('sou_aluno', $sou_aluno);
    }

    public function salvar_cardapio(Request $request)
    {
        $request->validate([
            'imagem' => 'required|image',
            'turno' => 'required|string|max:255',
        ]);
        try {
            $cardapio = new Cardapio;
            $imagem = $request->file('imagem')->store('cardapios', 'public');
            $cardapio->imagem = $imagem;
            $cardapio->turno = $request->turno;
            $cardapio->save();

            return response()->json(['message' => 'Cardápio cadastrado com sucesso!', 'erro' => 'n'], 200);

        } catch (\Throwable $th) {
            return response()->json(['message' => 'Erro ao cadastrar cardápio', 'erro' => 's', 'msg_erro' => $th->getMessage()], 200);
        }
    }

    public function ver_cardapio(Request $request)
    {
        $request->validate([
            'turno' => 'required|string|max:255',
        ]);
        $cardapio = Cardapio::where('turno', $request->turno)->first();
        $cardapio = Cardapio::select('imagem')->get();
        if ($cardapio) {
            return response()->json(['cardapio' => $cardapio, 'erro' => 'n'], 200);
        } else {
            return response()->json(['message' => 'Cardápio não encontrado', 'erro' => 's'], 200);
        }
    }

    public function deletar_cardapio(Request $request)
    {
        $request->validate([
            'cardapio_id' => 'required|exists:cardapios,id',
        ]);
        try {
            $cardapio = Cardapio::find($request->cardapio_id);
            \Storage::disk('public')->delete($cardapio->imagem);
            $cardapio->delete();

            return response()->json(['message' => 'Cardápio deletado com sucesso!', 'erro' => 'n'], 200);
        } catch (\Throwable $th) {
            return response()->json(['message' => 'Erro ao deletar cardápio', 'erro' => 's', 'msg_erro' => $th->getMessage()], 200);
        }
    }
    public function editar_cardapio(Request $request,$id)
    {
        $cardapio = Cardapio::find($id);
        if($cardapio){
        return view('editar_cardapio')->with('cardapio',$cardapio);
        }
        return redirect()->route('tabela');
    }
    public function alterar_cardapio(Request $request){
        $request->validate([
            'imagem' => 'required|image',
            'turno' => 'required|string|max:255',
            "id_cardapio"=>'required|integer'
        ]);
        try {
            if (!$funcionario){
                return response()->json(['message'=>'cardápio não encontrado','erro'=>'S'], 200);
            }
            $cardapio = new Cardapio;
            $imagem = $request->file('imagem')->store('cardapios', 'public');
            $cardapio->imagem = $imagem;
            $cardapio->turno = $request->turno;
            $cardapio->save();

            return response()->json(['message' => 'Cardápio cadastrado com sucesso!', 'erro' => 'n'], 200);

        } catch (\Throwable $th) {
            return response()->json(['message' => 'Erro ao cadastrar cardápio', 'erro' => 's', 'msg_erro' => $th->getMessage()], 200);
        }
    }
}
