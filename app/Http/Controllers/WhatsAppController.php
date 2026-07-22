<?php

namespace App\Http\Controllers;

use App\Services\WhatsAppService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class WhatsAppController extends Controller
{
    protected $whatsappService;

    public function __construct(WhatsAppService $whatsappService)
    {
        $this->whatsappService = $whatsappService;
    }

    /**
     * Handle WhatsApp webhook verification
     */
    public function verifyWebhook(Request $request)
    {
        $mode = $request->query('hub_mode');
        $token = $request->query('hub_verify_token');
        $challenge = $request->query('hub_challenge');

        if ($mode === 'subscribe' && $token === config('services.whatsapp.webhook_verify_token')) {
            Log::info('WhatsApp webhook verified successfully');
            return response($challenge, 200);
        }

        Log::warning('WhatsApp webhook verification failed', [
            'mode' => $mode,
            'token' => $token,
            'expected_token' => config('services.whatsapp.webhook_verify_token')
        ]);

        return response('Forbidden', 403);
    }

    /**
     * Handle WhatsApp webhook messages
     */
    public function handleWebhook(Request $request)
    {
        try {
            $data = $request->all();
            Log::info('WhatsApp webhook received', $data);

            // Handle different types of webhooks
            if (isset($data['entry'][0]['changes'][0]['value']['messages'])) {
                $this->handleIncomingMessage($data['entry'][0]['changes'][0]['value']['messages'][0]);
            }

            return response('OK', 200);
        } catch (\Exception $e) {
            Log::error('WhatsApp webhook error', [
                'error' => $e->getMessage(),
                'data' => $request->all()
            ]);
            return response('Error', 500);
        }
    }

    /**
     * Handle incoming WhatsApp messages
     */
    protected function handleIncomingMessage(array $message)
    {
        $from = $message['from'];
        $messageType = $message['type'] ?? 'text';
        $timestamp = $message['timestamp'];

        Log::info('Incoming WhatsApp message', [
            'from' => $from,
            'type' => $messageType,
            'timestamp' => $timestamp
        ]);

        // Handle text messages
        if ($messageType === 'text') {
            $text = $message['text']['body'] ?? '';
            $this->processTextMessage($from, $text);
        }
    }

    /**
     * Process incoming text messages
     */
    protected function processTextMessage(string $from, string $text)
    {
        $text = strtolower(trim($text));

        // Simple auto-reply system
        switch ($text) {
            case 'hello':
            case 'hi':
            case 'hey':
                $this->whatsappService->sendMessage($from, "Hello! Welcome to Mobile Sell Purchase System. How can I help you today?");
                break;

            case 'help':
                $helpMessage = "Available commands:\n";
                $helpMessage .= "• hello/hi - Greeting\n";
                $helpMessage .= "• help - Show this help\n";
                $helpMessage .= "• status - Check system status\n";
                $helpMessage .= "• contact - Get contact information";
                $this->whatsappService->sendMessage($from, $helpMessage);
                break;

            case 'status':
                $statusMessage = "🟢 System Status: Online\n";
                $statusMessage .= "📱 Service: Mobile Sell Purchase System\n";
                $statusMessage .= "⏰ Time: " . now()->format('M d, Y g:i A');
                $this->whatsappService->sendMessage($from, $statusMessage);
                break;

            case 'contact':
                $contactMessage = "📞 Contact Information:\n";
                $contactMessage .= "🏪 Business: Mobile Sell Purchase System\n";
                $contactMessage .= "📧 Email: support@mobile.com\n";
                $contactMessage .= "🌐 Website: www.mobile.com";
                $this->whatsappService->sendMessage($from, $contactMessage);
                break;

            default:
                $defaultMessage = "Thank you for your message. Type 'help' to see available commands.";
                $this->whatsappService->sendMessage($from, $defaultMessage);
                break;
        }
    }

    /**
     * Test WhatsApp service
     */
    public function test(Request $request)
    {
        if (!$this->whatsappService->isConfigured()) {
            return response()->json([
                'success' => false,
                'message' => 'WhatsApp service is not configured'
            ], 400);
        }

        $phoneNumber = $request->input('phone_number');
        $message = $request->input('message', 'This is a test message from Mobile Sell Purchase System');

        if (!$phoneNumber) {
            return response()->json([
                'success' => false,
                'message' => 'Phone number is required'
            ], 400);
        }

        try {
            $result = $this->whatsappService->sendMessage($phoneNumber, $message);

            if ($result) {
                return response()->json([
                    'success' => true,
                    'message' => 'Test message sent successfully'
                ]);
            } else {
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to send test message'
                ], 500);
            }
        } catch (\Exception $e) {
            Log::error('WhatsApp test message error: ' . $e->getMessage(), [
                'phone_number' => $phoneNumber,
                'exception' => $e
            ]);
            return response()->json([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Test phone number formatting
     */
    public function testPhoneFormat(Request $request)
    {
        $phoneNumber = $request->input('phone_number');

        if (!$phoneNumber) {
            return response()->json([
                'success' => false,
                'message' => 'Phone number is required'
            ], 400);
        }

        try {
            $result = $this->whatsappService->testPhoneNumberFormat($phoneNumber);

            return response()->json([
                'success' => true,
                'data' => $result
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get WhatsApp service status
     */
    public function status()
    {
        $isConfigured = $this->whatsappService->isConfigured();

        return response()->json([
            'configured' => $isConfigured,
            'status' => $isConfigured ? 'Ready' : 'Not Configured',
            'timestamp' => now()->toISOString()
        ]);
    }
}
