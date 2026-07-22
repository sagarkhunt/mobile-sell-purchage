<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class WhatsAppService
{
    protected $accessToken;
    protected $phoneNumberId;
    protected $version;
    protected $baseUrl;

    public function __construct()
    {
        $this->accessToken = config('services.whatsapp.access_token');
        $this->phoneNumberId = config('services.whatsapp.phone_number_id');
        $this->version = config('services.whatsapp.version', 'v18.0');
        $this->baseUrl = "https://graph.facebook.com/{$this->version}/{$this->phoneNumberId}";
    }

    /**
     * Check if WhatsApp is configured
     */
    public function isConfigured(): bool
    {
        return !empty($this->accessToken) && !empty($this->phoneNumberId);
    }

    /**
     * Send text message via WhatsApp
     */
    public function sendMessage(string $phoneNumber, string $message): bool
    {
        if (!$this->isConfigured()) {
            Log::warning('WhatsApp not configured');
            return false;
        }

        try {
            $response = Http::withHeaders([
                'Authorization' => "Bearer {$this->accessToken}",
                'Content-Type' => 'application/json',
            ])->post("{$this->baseUrl}/messages", [
                'messaging_product' => 'whatsapp',
                'to' => $this->formatPhoneNumber($phoneNumber),
                'type' => 'text',
                'text' => [
                    'body' => $message
                ]
            ]);

            if ($response->successful()) {
                Log::info('WhatsApp message sent successfully', [
                    'phone' => $phoneNumber,
                    'response' => $response->json()
                ]);
                return true;
            } else {
                Log::error('WhatsApp message failed', [
                    'phone' => $phoneNumber,
                    'response' => $response->json(),
                    'status' => $response->status()
                ]);
                return false;
            }
        } catch (\Exception $e) {
            Log::error('WhatsApp message error', [
                'phone' => $phoneNumber,
                'error' => $e->getMessage()
            ]);
            return false;
        }
    }

    /**
     * Send document via WhatsApp
     */
    public function sendDocument(string $phoneNumber, string $filePath, string $caption = ''): bool
    {
        if (!$this->isConfigured()) {
            Log::warning('WhatsApp not configured');
            return false;
        }

        // Validate phone number
        $formattedPhone = $this->formatPhoneNumber($phoneNumber);

        if (empty($formattedPhone) || strlen($formattedPhone) < 10) {
            Log::error('Invalid phone number format', [
                'original' => $phoneNumber,
                'formatted' => $formattedPhone
            ]);
            return false;
        }

        try {
            // First, upload the document to WhatsApp
            $uploadResponse = $this->uploadDocument($filePath);

            if (!$uploadResponse) {
                Log::error('Failed to upload document to WhatsApp', ['file' => $filePath]);
                return false;
            }

            // Send the document using the uploaded ID
            $response = Http::withHeaders([
                'Authorization' => "Bearer {$this->accessToken}",
                'Content-Type' => 'application/json',
            ])->post("{$this->baseUrl}/messages", [
                'messaging_product' => 'whatsapp',
                'to' => $formattedPhone,
                'type' => 'document',
                'document' => [
                    'id' => $uploadResponse['id'],
                    'caption' => $caption
                ]
            ]);

            if ($response->successful()) {
                Log::info('WhatsApp document sent successfully', [
                    'phone' => $phoneNumber,
                    'formatted_phone' => $formattedPhone,
                    'file' => $filePath,
                    'response' => $response->json()
                ]);
                return true;
            } else {
                $errorData = $response->json();
                Log::error('WhatsApp document failed', [
                    'phone' => $phoneNumber,
                    'formatted_phone' => $formattedPhone,
                    'file' => $filePath,
                    'response' => $errorData,
                    'status' => $response->status(),
                    'headers' => $response->headers()
                ]);

                // Check for specific error types
                if (isset($errorData['error'])) {
                    $errorCode = $errorData['error']['code'] ?? null;
                    $errorMessage = $errorData['error']['message'] ?? '';

                    if ($errorCode === 131030) {
                        Log::error('Phone number not in allowed list', [
                            'phone' => $formattedPhone,
                            'message' => $errorMessage
                        ]);
                    }
                }

                return false;
            }
        } catch (\Exception $e) {
            Log::error('WhatsApp document error', [
                'phone' => $phoneNumber,
                'formatted_phone' => $formattedPhone,
                'file' => $filePath,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return false;
        }
    }

    /**
     * Upload document to WhatsApp
     */
    protected function uploadDocument(string $filePath): ?array
    {
        try {
            if (!file_exists($filePath)) {
                Log::error('File not found for WhatsApp upload', ['path' => $filePath]);
                return null;
            }

            $response = Http::withHeaders([
                'Authorization' => "Bearer {$this->accessToken}",
            ])->attach('file', file_get_contents($filePath), basename($filePath))
                ->post("https://graph.facebook.com/{$this->version}/{$this->phoneNumberId}/media", [
                    'messaging_product' => 'whatsapp',
                    'type' => 'application/pdf'
                ]);

            if ($response->successful()) {
                return $response->json();
            } else {
                Log::error('WhatsApp document upload failed', [
                    'file' => $filePath,
                    'response' => $response->json(),
                    'status' => $response->status()
                ]);
                return null;
            }
        } catch (\Exception $e) {
            Log::error('WhatsApp document upload error', [
                'file' => $filePath,
                'error' => $e->getMessage()
            ]);
            return null;
        }
    }

    /**
     * Send template message
     */
    public function sendTemplate(string $phoneNumber, string $templateName, array $components = []): bool
    {
        if (!$this->isConfigured()) {
            Log::warning('WhatsApp not configured');
            return false;
        }

        try {
            $data = [
                'messaging_product' => 'whatsapp',
                'to' => $this->formatPhoneNumber($phoneNumber),
                'type' => 'template',
                'template' => [
                    'name' => $templateName,
                    'language' => [
                        'code' => 'en'
                    ]
                ]
            ];

            if (!empty($components)) {
                $data['template']['components'] = $components;
            }

            $response = Http::withHeaders([
                'Authorization' => "Bearer {$this->accessToken}",
                'Content-Type' => 'application/json',
            ])->post("{$this->baseUrl}/messages", $data);

            if ($response->successful()) {
                Log::info('WhatsApp template sent successfully', [
                    'phone' => $phoneNumber,
                    'template' => $templateName,
                    'response' => $response->json()
                ]);
                return true;
            } else {
                Log::error('WhatsApp template failed', [
                    'phone' => $phoneNumber,
                    'template' => $templateName,
                    'response' => $response->json(),
                    'status' => $response->status()
                ]);
                return false;
            }
        } catch (\Exception $e) {
            Log::error('WhatsApp template error', [
                'phone' => $phoneNumber,
                'template' => $templateName,
                'error' => $e->getMessage()
            ]);
            return false;
        }
    }

    /**
     * Format phone number for WhatsApp API
     */
    protected function formatPhoneNumber(string $phoneNumber): string
    {
        // Remove any non-digit characters
        $phoneNumber = preg_replace('/\D/', '', $phoneNumber);

        // If number starts with 0, replace with country code
        if (strlen($phoneNumber) === 10 && substr($phoneNumber, 0, 1) === '0') {
            $phoneNumber = '91' . $phoneNumber; // Assuming India (+91)
        }

        // If number is 10 digits, add country code
        if (strlen($phoneNumber) === 10) {
            $phoneNumber = '91' . $phoneNumber; // Assuming India (+91)
        }

        // If number is 11 digits and starts with 91, keep as is
        if (strlen($phoneNumber) === 11 && substr($phoneNumber, 0, 2) === '91') {
            // Number is already formatted correctly
        }

        // If number is 12 digits and starts with 91, keep as is
        if (strlen($phoneNumber) === 12 && substr($phoneNumber, 0, 2) === '91') {
            // Number is already formatted correctly
        }

        // Log the formatted number for debugging
        Log::info('Phone number formatting', [
            'original' => $phoneNumber,
            'formatted' => $phoneNumber
        ]);

        return $phoneNumber;
    }

    /**
     * Get WhatsApp message status
     */
    public function getMessageStatus(string $messageId): ?array
    {
        if (!$this->isConfigured()) {
            return null;
        }

        try {
            $response = Http::withHeaders([
                'Authorization' => "Bearer {$this->accessToken}",
            ])->get("https://graph.facebook.com/{$this->version}/{$messageId}");

            if ($response->successful()) {
                return $response->json();
            }
        } catch (\Exception $e) {
            Log::error('WhatsApp message status error', [
                'message_id' => $messageId,
                'error' => $e->getMessage()
            ]);
        }

        return null;
    }

    /**
     * Send sale bill with exchange details
     */
    public function sendSaleBill($sale, string $pdfPath): bool
    {
        $caption = $this->generateSaleBillCaption($sale);
        return $this->sendDocument($sale->customer_mobile, $pdfPath, $caption);
    }

    /**
     * Generate caption for sale bill
     */
    protected function generateSaleBillCaption($sale): string
    {
        $caption = "📱 *Sale Bill - {$sale->invoice_no}*\n\n";
        $caption .= "👤 *Customer:* {$sale->customer_name}\n";
        $caption .= "📱 *Mobile:* {$sale->customer_mobile}\n";
        $caption .= "📱 *Model:* {$sale->mobile_model}\n";
        $caption .= "💰 *Amount:* ₹" . number_format($sale->sell_price, 2) . "\n";

        if ($sale->hasExchange()) {
            $caption .= "\n🔄 *Exchange Details:*\n";
            $caption .= "📱 *Model:* {$sale->exchange_model}\n";
            $caption .= "💰 *Value:* ₹" . number_format($sale->exchange_price, 2) . "\n";
            $caption .= "📝 *Condition:* {$sale->exchange_condition}\n";
            $caption .= "\n💵 *Net Amount:* ₹" . number_format($sale->sell_price - $sale->exchange_price, 2);
        }

        $caption .= "\n\n📅 *Date:* " . $sale->created_at->format('M d, Y') . "\n";
        $caption .= "🏪 *Mobile Sell Purchase System*";

        return $caption;
    }

    /**
     * Test phone number formatting
     */
    public function testPhoneNumberFormat(string $phoneNumber): array
    {
        $original = $phoneNumber;
        $formatted = $this->formatPhoneNumber($phoneNumber);

        return [
            'original' => $original,
            'formatted' => $formatted,
            'is_valid' => !empty($formatted) && strlen($formatted) >= 10,
            'length' => strlen($formatted),
            'country_code' => substr($formatted, 0, 2)
        ];
    }

    /**
     * Check if phone number is in allowed format
     */
    public function isPhoneNumberAllowed(string $phoneNumber): bool
    {
        $formatted = $this->formatPhoneNumber($phoneNumber);
        return !empty($formatted) && strlen($formatted) >= 10;
    }

    /**
     * Get WhatsApp test phone numbers for development
     */
    public function getTestPhoneNumbers(): array
    {
        return [
            'test_1' => '15550123456', // US test number
            'test_2' => '15550123457', // US test number
            'test_3' => '15550123458', // US test number
        ];
    }

    /**
     * Check if phone number is a test number
     */
    public function isTestPhoneNumber(string $phoneNumber): bool
    {
        $testNumbers = $this->getTestPhoneNumbers();
        $formatted = $this->formatPhoneNumber($phoneNumber);

        return in_array($formatted, $testNumbers);
    }

    /**
     * Send message with better error handling for allowed list issues
     */
    public function sendMessageWithValidation(string $phoneNumber, string $message): array
    {
        $formattedPhone = $this->formatPhoneNumber($phoneNumber);

        // Check if it's a test number
        if ($this->isTestPhoneNumber($formattedPhone)) {
            return [
                'success' => true,
                'message' => 'Test message sent to test number',
                'is_test' => true
            ];
        }

        // Try to send the actual message
        $result = $this->sendMessage($phoneNumber, $message);

        if ($result) {
            return [
                'success' => true,
                'message' => 'Message sent successfully',
                'is_test' => false
            ];
        }

        return [
            'success' => false,
            'message' => 'Failed to send message. Phone number may not be in allowed list.',
            'is_test' => false,
            'formatted_phone' => $formattedPhone
        ];
    }
}
