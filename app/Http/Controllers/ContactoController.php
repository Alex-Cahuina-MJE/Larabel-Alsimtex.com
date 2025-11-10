<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

class ContactoController extends Controller
{
    /**
     * Enviar mensaje de contacto
     */
    public function enviarMensaje(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'nombre' => 'required|string|max:100',
                'email' => 'required|email',
                'telefono' => 'nullable|string|max:20',
                'mensaje' => 'required|string'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'error' => $validator->errors()->first()
                ], 400);
            }

            Log::info('Nuevo mensaje de contacto recibido:', [
                'nombre' => $request->nombre,
                'email' => $request->email,
                'telefono' => $request->telefono ?? 'No proporcionado',
                'timestamp' => now()
            ]);

            // Enviar correo (comentado por ahora, descomentar cuando configures SMTP)
            /*
            try {
                Mail::send('emails.contacto', [
                    'nombre' => $request->nombre,
                    'email' => $request->email,
                    'telefono' => $request->telefono ?? 'No proporcionado',
                    'mensaje' => $request->mensaje
                ], function ($message) use ($request) {
                    $message->from(config('mail.from.address'), 'ALSIMTEX Web');
                    $message->to('contacto@alsimtex.com');
                    $message->subject('Nuevo mensaje de contacto de ' . $request->nombre);
                });

                Log::info('Correo de contacto enviado correctamente');
            } catch (\Exception $e) {
                Log::error('Error al enviar correo de contacto:', ['error' => $e->getMessage()]);
                return response()->json([
                    'error' => 'No se pudo enviar el mensaje por correo. Intenta más tarde.'
                ], 500);
            }
            */

            return response()->json([
                'success' => true,
                'message' => 'Mensaje recibido exitosamente. Te contactaremos pronto.'
            ]);

        } catch (\Exception $e) {
            Log::error('Error al procesar mensaje de contacto:', ['error' => $e->getMessage()]);
            return response()->json([
                'error' => 'Error interno del servidor'
            ], 500);
        }
    }
}
