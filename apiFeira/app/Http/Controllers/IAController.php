<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class IAController extends Controller
{
    // IAController.php

   public function sugerir(Request $request)
    {
        $tipo = $request->input('tipo');
        $textoAtual = $request->input('texto_atual', 'projeto');

        try {
            $path = base_path('app/LangChain/Agents/projetoAgent.ts');
            $tipoArg = escapeshellarg($tipo);
            $textoArg = escapeshellarg($textoAtual);

            // Comando completo com tratamento de erro
            $comando = "npx ts-node --esm -r dotenv/config \"{$path}\" {$tipoArg} {$textoArg} 2>&1";

            // Usamos exec para capturar a saída em um array ($output)
            $output = [];
            $return_var = 0;
            exec($comando, $output, $return_var);

            // Junta as linhas da resposta
            $resultado = implode("\n", $output);
            
            // LOG PARA DEBUG (Olhe o terminal do Laravel!)
            \Log::info("Saída da IA: " . $resultado);

            // Tenta encontrar o JSON dentro da resposta (limpa avisos do Node)
            if (preg_match('/\{.*\}/s', $resultado, $matches)) {
                return response()->json(json_decode($matches[0], true));
            }

            return response()->json(['sugestao' => 'IA não respondeu corretamente.'], 500);

        } catch (\Exception $e) {
            return response()->json(['sugestao' => 'Erro interno.'], 500);
        }
    }
}