<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
class IAController extends Controller
{
    public function sugerir(Request $request)
    {
        try {
            $tipo = $request->input('tipo', 'título');
            $texto = $request->input('texto_atual', 'projeto');
            $path = base_path('app/LangChain/Agents/projetoAgent.ts');
            $key = env('OPENAI_API_KEY');

            // Comando simplificado para Windows
            $comando = "npx ts-node --esm \"$path\" \"$tipo\" \"$texto\" \"$key\" 2>&1";
            
            $output = [];
            exec($comando, $output);
            $resultado = implode("\n", $output);

            if (preg_match('/\{.*\}/s', $resultado, $matches)) {
                return response()->json(json_decode($matches[0], true));
            }

            Log::error("IA falhou: " . $resultado);
            return response()->json(['sugestao' => 'Erro na IA: ' . $resultado], 500);

        } catch (\Exception $e) {
            return response()->json(['sugestao' => $e->getMessage()], 500);
        }
    }
}