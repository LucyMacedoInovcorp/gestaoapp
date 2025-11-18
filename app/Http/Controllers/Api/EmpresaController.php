<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Empresa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class EmpresaController extends Controller
{
    /**
     * Obter configurações da empresa
     */
    public function show()
    {
        $empresa = Empresa::getInstance();
        
        return response()->json([
            'id' => $empresa->id,
            'nome' => $empresa->nome,
            'morada' => $empresa->morada,
            'codigo_postal' => $empresa->codigo_postal,
            'localidade' => $empresa->localidade,
            'numero_contribuinte' => $empresa->numero_contribuinte,
            'logotipo' => $empresa->logotipo,
            'logotipo_url' => $empresa->logotipo_url,
        ]);
    }

    /**
     * Atualizar configurações da empresa
     */
    public function update(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nome' => 'required|string|max:255',
            'morada' => 'nullable|string|max:500',
            'codigo_postal' => 'nullable|string|max:10',
            'localidade' => 'nullable|string|max:255',
            'numero_contribuinte' => 'nullable|string|max:20',
        ], [
            'nome.required' => 'O nome da empresa é obrigatório.',
            'nome.max' => 'O nome da empresa não pode ter mais de 255 caracteres.',
            'morada.max' => 'A morada não pode ter mais de 500 caracteres.',
            'codigo_postal.max' => 'O código postal não pode ter mais de 10 caracteres.',
            'localidade.max' => 'A localidade não pode ter mais de 255 caracteres.',
            'numero_contribuinte.max' => 'O número de contribuinte não pode ter mais de 20 caracteres.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Dados inválidos',
                'errors' => $validator->errors()
            ], 422);
        }

        $empresa = Empresa::getInstance();
        
        $dadosAnteriores = $empresa->toArray();

        $empresa->update($request->only([
            'nome',
            'morada', 
            'codigo_postal',
            'localidade',
            'numero_contribuinte'
        ]));

        // Registar log de atualização
        activity('Configurações - Empresa')
            ->causedBy(request()->user())
            ->performedOn($empresa)
            ->withProperties([
                'menu' => 'Configurações - Empresa',
                'ip' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'dados_anteriores' => $dadosAnteriores,
            ])
            ->log('Atualizou configurações da empresa');

        return response()->json([
            'id' => $empresa->id,
            'nome' => $empresa->nome,
            'morada' => $empresa->morada,
            'codigo_postal' => $empresa->codigo_postal,
            'localidade' => $empresa->localidade,
            'numero_contribuinte' => $empresa->numero_contribuinte,
            'logotipo' => $empresa->logotipo,
            'logotipo_url' => $empresa->logotipo_url,
            'message' => 'Configurações atualizadas com sucesso'
        ]);
    }

    /**
     * Upload do logotipo da empresa
     */
    public function uploadLogotipo(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'logotipo' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ], [
            'logotipo.required' => 'Por favor, selecione um ficheiro de imagem.',
            'logotipo.image' => 'O ficheiro deve ser uma imagem.',
            'logotipo.mimes' => 'A imagem deve ser do tipo: jpeg, png, jpg, gif ou svg.',
            'logotipo.max' => 'A imagem não pode ter mais de 2MB.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Ficheiro inválido',
                'errors' => $validator->errors()
            ], 422);
        }

        $empresa = Empresa::getInstance();

        // Remover logotipo anterior se existir
        if ($empresa->logotipo && Storage::exists($empresa->logotipo)) {
            Storage::delete($empresa->logotipo);
        }

        // Fazer upload do novo logotipo
        $path = $request->file('logotipo')->store('logos', 'public');
        
        $empresa->update(['logotipo' => $path]);

        // Registar log de upload
        activity('Configurações - Empresa')
            ->causedBy(request()->user())
            ->performedOn($empresa)
            ->withProperties([
                'menu' => 'Configurações - Empresa',
                'ip' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'ficheiro' => $path,
            ])
            ->log('Carregou novo logotipo da empresa');

        return response()->json([
            'logotipo' => $empresa->logotipo,
            'logotipo_url' => $empresa->logotipo_url,
            'message' => 'Logotipo carregado com sucesso'
        ]);
    }

    /**
     * Remover logotipo da empresa
     */
    public function removerLogotipo(Request $request)
    {
        $empresa = Empresa::getInstance();

        if ($empresa->logotipo && Storage::exists($empresa->logotipo)) {
            Storage::delete($empresa->logotipo);
        }

        $empresa->update(['logotipo' => null]);

        // Registar log de remoção
        activity('Configurações - Empresa')
            ->causedBy(request()->user())
            ->performedOn($empresa)
            ->withProperties([
                'menu' => 'Configurações - Empresa',
                'ip' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ])
            ->log('Removeu logotipo da empresa');

        return response()->json([
            'message' => 'Logotipo removido com sucesso'
        ]);
    }
}
