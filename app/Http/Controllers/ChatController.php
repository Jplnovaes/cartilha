<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\AnthropicService;
use Illuminate\Support\Facades\DB;

class ChatController extends Controller
{
    protected AnthropicService $anthropic;

    public function __construct(AnthropicService $anthropic)
    {
        $this->anthropic = $anthropic;
    }

    public function index()
    {
        return view('chat');
    }

    public function send(Request $request)
    {
        $request->validate([
            'message' => 'required|string|max:1000',
            'perfil' => 'required|in:produtor,analista',
            'car' => 'nullable|string',
            'historico' => 'nullable|array',
        ]);

        $contextoImovel = '';

        if ($request->car) {
            $imovel = DB::table('pe_area_imovel')
                ->where('cod_imovel', 'LIKE', '%' . $request->car . '%')
                ->first();

            if ($imovel) {
                $app = DB::table('pe_apps')
                    ->where('cod_imovel', $imovel->cod_imovel)
                    ->first();

                $rl = DB::table('pe_reserva_legal')
                    ->where('cod_imovel', $imovel->cod_imovel)
                    ->first();

                $vegNativa = DB::table('pe_vegetacao_nativa')
                    ->where('cod_imovel', $imovel->cod_imovel)
                    ->first();

                $contextoImovel = "
DADOS REAIS DO IMÓVEL NO SICAR:
- Código CAR:  {$imovel->cod_imovel}
- Município: {$imovel->municipio}
- Área total: {$imovel->num_area} hectares
- Situação: {$imovel->ind_status}
- APP registrada: " . ($app ? $app->num_area . ' ha' : 'Não registrada') . "
- Reserva Legal: " . ($rl ? $rl->num_area . ' ha' : 'Não registrada') . "
- Vegetação Nativa: " . ($vegNativa ? $vegNativa->num_area . ' ha' : 'Não registrada') . "
                ";
            }
        }

        $systemPrompt = $this->buildSystemPrompt($request->perfil, $contextoImovel);

        $messages = $request->historico ?? []; 
        $messages[] = ['role' => 'user', 'content' => $request->message];

        $resposta = $this->anthropic->chat($systemPrompt, $messages);

        return response()->json([
            'resposta' => $resposta,
            'imovel_encontrado' => !empty($contextoImovel),
        ]);
    }

    private function buildSystemPrompt(string $perfil, string $contextoImovel): string
    {
        $base = "Você é o CARtilha, um assistente especializado no Cadastro Ambiental Rural (CAR) e no Código Florestal Brasileiro (Lei 12.651/2012).";

        if ($perfil === 'produtor') {
            return $base . "
Você está conversando com um PRODUTOR RURAL. Use linguagem simples, direta e acessível. Evite termos jurídicos. Explique como se estivesse conversando com alguém que não tem formação técnica. Use exemplos práticos do dia a dia rural. Seja encorajador e explique os benefícios da regularização ambiental.
" . ($contextoImovel ? "\n$contextoImovel\nUse esses dados reais para personalizar sua resposta ao produtor." : "");
        }

        return $base . "
Você está conversando com uma ANALISTA AMBIENTAL. Use linguagem técnica precisa. Cite artigos da lei quando relevante. Seja objetivo e direto. Foque em procedimentos, prazos e critérios técnicos de análise.
" . ($contextoImovel ? "\n$contextoImovel\nUse esses dados reais na sua análise técnica." : "");
    }
}
