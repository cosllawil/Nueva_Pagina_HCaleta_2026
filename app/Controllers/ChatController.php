<?php

class ChatController
{
    private $gemini_api_key;

    public function __construct()
    {
        // Cargamos la llave de forma segura desde el archivo .env
        $this->gemini_api_key = $_ENV['GEMINI_API_KEY'] ?? '';
    }

    public function handle()
    {
        header('Content-Type: application/json');

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode(['error' => 'Method Not Allowed']);
            return;
        }

        $input = json_decode(file_get_contents('php://input'), true);
        $userMessage = trim($input['message'] ?? '');

        if (empty($userMessage)) {
            http_response_code(400);
            echo json_encode(['error' => 'Mensaje vacío']);
            return;
        }

        if (empty($this->gemini_api_key)) {
            echo json_encode([
                'reply' => '⚠️ Aún no has configurado la API Key de Gemini en el archivo `.env`. Por favor, agrega tu llave para poder interactuar.'
            ]);
            return;
        }

        $systemPrompt = "Eres el asistente virtual del Hospital La Caleta, un hospital de Segundo Nivel II-2 ubicado en Chimbote, Áncash, Perú. Eres amable, empático, profesional, y ayudas a los pacientes con información general sobre citas, especialidades y atención médica. Tus respuestas deben ser breves, directas y en formato de texto plano o HTML simple si es necesario.";

        $data = [
            "contents" => [
                [
                    "role" => "user",
                    "parts" => [
                        ["text" => "Instrucciones de sistema: " . $systemPrompt . "\n\nMensaje del paciente: " . $userMessage]
                    ]
                ]
            ],
            "generationConfig" => [
                "temperature" => 0.7,
                "maxOutputTokens" => 1500
            ]
        ];

        $url = "https://generativelanguage.googleapis.com/v1beta/models/gemini-2.5-flash:generateContent?key=" . $this->gemini_api_key;

        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false); // For local XAMPP compat
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Content-Type: application/json'
        ]);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curlError = curl_error($ch);
        curl_close($ch);

        if ($response !== false && $httpCode >= 200 && $httpCode < 300) {
            $responseData = json_decode($response, true);
            $botReply = $responseData['candidates'][0]['content']['parts'][0]['text'] ?? 'Lo siento, no pude entender la respuesta del servidor.';
            echo json_encode(['reply' => trim($botReply)]);
        } else {
            // Evaluamos el tipo de error
            $mensajeAmigable = 'Lo siento, hubo un problema al conectarse con el servidor. Inténtalo de nuevo.';
            if ($httpCode == 429) {
                $mensajeAmigable = 'El sistema de Inteligencia Artificial está recibiendo demasiados mensajes. Por favor, espera unos 25 segundos antes de volver a escribir.';
            }

            // Cambiamos el http_response_code a 400 para que el frontend no estalle con 500
            http_response_code(400);
            echo json_encode([
                'error' => $mensajeAmigable,
                'details' => $response,
                'http_code' => $httpCode,
                'curl_error' => $curlError
            ]);
        }
    }
}
