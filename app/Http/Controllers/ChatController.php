<?php

namespace App\Http\Controllers;

use App\Models\Conversation;
use App\Models\Message;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ChatController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // Buscar conversación abierta o crear una nueva
        $conversation = Conversation::firstOrCreate(
            [
                'user_id'        => $user->id,
                'institution_id' => $user->institution_id,
                'status'         => 'open',
            ],
            []
        );

        // Cargar mensajes
        $messages = $conversation->messages()->orderBy('created_at', 'asc')->get();

        return view('chat.index', compact('conversation', 'messages'));
    }

    public function send(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'message' => 'required|string',
        ]);

        // Buscar conversación abierta
        $conversation = Conversation::where('user_id', $user->id)
            ->where('institution_id', $user->institution_id)
            ->where('status', 'open')
            ->first();

        if (! $conversation) {
            $conversation = Conversation::create([
                'user_id'        => $user->id,
                'institution_id' => $user->institution_id,
                'status'         => 'open',
            ]);
        }

        // 1. Guardar mensaje del usuario
        $userMessage = $request->message;

        Message::create([
            'conversation_id' => $conversation->id,
            'sender'          => 'user',
            'message'         => $userMessage,
        ]);

        // 2. Detectar intención (POR AHORA: reglas simples, sin IA)
        [$intentName, $confidence] = $this->simpleIntentDetection($userMessage, $user->institution_id);

        // 3. Buscar la intención en la BD
        $answerText = 'Lo siento, aún no tengo una respuesta para esa consulta.';

        $intentModel = null;

        if ($intentName) {
            $intentModel = \App\Models\Intent::where('institution_id', $user->institution_id)
                ->where('name', $intentName)
                ->where('active', true)
                ->first();

            if ($intentModel) {
                $answerText = $intentModel->default_answer;
            }
        }

        // 4. Guardar mensaje del bot
        Message::create([
            'conversation_id' => $conversation->id,
            'sender'          => 'bot',
            'message'         => $answerText,
            'intent'          => $intentName,
            'confidence'      => $confidence,
        ]);

        return redirect()->route('chat.index');
    }


    /**
     * Detección de intención SIMPLE por palabras clave (sin IA todavía).
     * Más adelante, aquí llamaremos a Lambda con el modelo de red neuronal.
     *
     * @return array [intentName|null, confidence|null]
     */
    protected function simpleIntentDetection(string $message, int $institutionId): array
    {
        $text = mb_strtolower($message, 'UTF-8');

        $rules = [
            'PAGOS_COSTOS'       => ['pago', 'cuesta', 'precio', 'mensualidad', 'pensión', 'pensiones'],
            'MATRICULA_INFO'     => [
                'matrícula', 'matricula', 'matricular', 'matriculo',
                'inscrib', 'inscripción', 'inscripcion'
            ],
            'PLATAFORMA_VIRTUAL' => ['plataforma virtual', 'plataforma', 'aula virtual', 'campus'],
        ];

        foreach ($rules as $intentName => $keywords) {
            foreach ($keywords as $word) {
                if (str_contains($text, mb_strtolower($word, 'UTF-8'))) {
                    // confianza ficticia por ahora
                    return [$intentName, 0.80];
                }
            }
        }

        return [null, null];
    }



}
