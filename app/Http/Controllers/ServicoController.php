<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Servico;
use Illuminate\Support\Facades\Storage;

class ServicoController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'nome_servico' => 'required|string|max:50',
            'url_servico' => 'required|url',
            'cor_card_servico' => 'required|string|max:7',
            'img_servico' => 'required|file|mimetypes:image/svg,image/svg+xml|max:4196',
        ]);
        

        $imgPath = null;
        if ($request->hasFile('img_servico')) {
            $imgPath = $request->file('img_servico')->storeAs(
                'images', 
                $request->file('img_servico')->getClientOriginalName(), 
                'public'
            );
            $imgPath = 'storage/' . $imgPath;
        }

        Servico::create([
            'nome_servico' => $request->input('nome_servico'),
            'url_servico' => $request->input('url_servico'),
            'cor_card_servico' => $request->input('cor_card_servico'),
            'img_servico' => $imgPath,
        ]);

        return redirect()->back()
            ->with('toast_success', "Serviço '{$request->input('nome_servico')}' adicionado com sucesso!");
    }
    
    public function show($id)
    {
        $servico = Servico::findOrFail($id);
        return response()->json($servico);
    }

    public function update(Request $request, $id)
    {
        $servico = Servico::findOrFail($id);

        $servico->nome_servico = $request->input('nome_servico');
        $servico->url_servico = $request->input('url_servico');
        $servico->cor_card_servico = $request->input('cor_card_servico');

        if ($request->hasFile('img_servico')){
            if ($servico->img_servico && Storage::disk('public')->exists($servico->img_servico)){
                Storage::disk('public')->delete($servico->img_servico);
            }
            $imgPath = $request->file('img_servico')->storeAs('images', $request->file('img_servico')->getClientOriginalName(), 'public');
            $servico->img_servico = 'storage/' . $imgPath;
        }

        $servico->save();
        return redirect()
        ->route('intranet.home')
        ->with('toast_success', 'Serviço atualizado com sucesso.');
    }

    public function destroy($id)
    {
        $servico = Servico::find($id);

        if (!$servico) {
            return redirect()->back()->with('toast_error', 'Serviço não encontrado.');
        }

        $servico->delete();

        return redirect()
            ->route('intranet.home')
            ->with('toast_success', 'Serviço excluído com sucesso.');
    }
}
