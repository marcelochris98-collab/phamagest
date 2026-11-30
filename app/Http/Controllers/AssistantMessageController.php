<?php

namespace App\Http\Controllers;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class AssistantMessageController extends Controller
{
    public function __invoke(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'message' => ['required', 'string', 'max:1500'],
            'history' => ['sometimes', 'array', 'list', 'max:10'],
            'history.*' => ['required', 'array:role,content'],
            'history.*.role' => ['required', 'in:user,assistant'],
            'history.*.content' => ['required', 'string', 'max:4000'],
        ]);

        $key = config('services.deepseek.key');
        if (blank($key)) {
            return response()->json(['message' => 'L’assistant n’est pas encore configuré.'], 503);
        }

        try {
            $response = Http::withToken($key)
                ->acceptJson()
                ->connectTimeout(5)
                ->timeout(25)
                ->post('https://api.deepseek.com/chat/completions', [
                    'model' => config('services.deepseek.model'),
                    'thinking' => ['type' => 'disabled'],
                    'max_tokens' => 600,
                    'messages' => [
                        ['role' => 'system', 'content' => $this->instructions()],
                        ...($validated['history'] ?? []),
                        ['role' => 'user', 'content' => $validated['message']],
                    ],
                ]);
        } catch (ConnectionException) {
            return $this->unavailable();
        }

        $reply = $response->successful() ? $response->json('choices.0.message.content') : null;
        if (! is_string($reply) || trim($reply) === '') {
            return $this->unavailable();
        }

        return response()->json(['reply' => trim($reply)]);
    }

    private function unavailable(): JsonResponse
    {
        return response()->json(['message' => 'L’assistant est momentanément indisponible. Réessaie dans un instant.'], 502);
    }

    private function instructions(): string
    {
        return <<<'PROMPT'
            Tu es l’assistant d’utilisation de PharmaGest. Réponds en français, de façon concise, en texte simple.
            Aide à trouver les écrans et à comprendre leurs procédures. Les fonctions visibles dépendent des droits de l’utilisateur.
            Commandes : l’utilisateur prépare une commande fournisseur puis la réceptionne pour ajouter le stock.
            Ventes : l’utilisateur crée un brouillon, le valide pour enregistrer la sortie de stock et peut télécharger la facture PDF.
            Stock : le module affiche les quantités, les alertes et l’historique des mouvements.
            Les fiches des médicaments, clients et fournisseurs sont accessibles par l’icône œil depuis les listes.
            Tu n’as aucun accès aux données de l’entreprise et tu ne peux réaliser aucune opération.
            Pour une question sur les données réelles, oriente l’utilisateur vers l’écran approprié. Ne donne pas de conseil médical.
            PROMPT;
    }
}
