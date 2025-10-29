<?php

namespace App\Services;

use App\Models\Appointment;
use App\Models\User;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Http;

/**
 * ToyyibPay Payment Gateway Service
 *
 * TESTING ALL STATUS OUTCOMES (replace {id} with actual appointment ID):
 *
 * Success: http://localhost:8000/appointment/{id}/callback?status_id=1&billcode=TEST123&order_id=APT001
 * Pending: http://localhost:8000/appointment/{id}/callback?status_id=2&billcode=TEST123&order_id=APT001
 * Failed:  http://localhost:8000/appointment/{id}/callback?status_id=3&billcode=TEST123&order_id=APT001
 *
 * IMPORTANT: ToyyibPay REQUIRES publicly accessible callback URLs!
 * - localhost/127.0.0.1 URLs will NOT work
 * - Use ngrok or deploy to a public server
 * - Add APP_URL to .env with your public URL
 */
class ToyyibPayService
{
    protected $secretKey;
    protected $categoryCode;
    protected $apiUrl;

    public function __construct()
    {
        $this->secretKey = config('services.toyyibpay.secret_key');
        $this->categoryCode = config('services.toyyibpay.category_code');
        $this->apiUrl = config('services.toyyibpay.api_url');
    }

    /**
     * Create a bill for payment
     *
     * @param Appointment $appointment
     * @param User $client
     * @return array|null
     */
    public function createBill(Appointment $appointment, User $client)
    {
        $data = [
            'userSecretKey' => $this->secretKey,
            'categoryCode' => $this->categoryCode,
            'billName' => $appointment->appointment_id,
            'billDescription' => $client->name . ' - ' . ($appointment->service->name ?? 'Service'),
            'billPriceSetting' => 1,
            'billPayorInfo' => 1,
            'billAmount' => $appointment->pay_amount * 100, // Convert to cents
            'billReturnUrl' => route('appointment.callback', $appointment->id),
            'billCallbackUrl' => route('appointment.callback', $appointment->id),
            'billTo' => $client->name,
            'billEmail' => $client->email,
            'billPhone' => $client->phone ?? '',
            'billSplitPayment' => 0,
            'billPaymentChannel' => 0,
        ];

        Log::info('Creating ToyyibPay bill', ['data' => $data]);

        try {
            $response = Http::asForm()->post($this->apiUrl . '/index.php/api/createBill', $data);

            if ($response->successful()) {
                $result = $response->json();
                Log::info('ToyyibPay bill created successfully', ['response' => $result]);

                if (isset($result[0]['BillCode'])) {
                    // Update appointment with bill code
                    $appointment->billcode = $result[0]['BillCode'];
                    $appointment->save();

                    return [
                        'success' => true,
                        'billcode' => $result[0]['BillCode'],
                        'url' => $this->apiUrl . '/' . $result[0]['BillCode']
                    ];
                }
            }

            Log::error('ToyyibPay bill creation failed', [
                'status_code' => $response->status(),
                'response' => $response->body(),
                'api_url' => $this->apiUrl,
                'has_secret_key' => !empty($this->secretKey),
                'has_category_code' => !empty($this->categoryCode)
            ]);
            
            return ['success' => false, 'message' => 'Failed to create payment bill. Check if callback URLs are publicly accessible and credentials are valid.'];

        } catch (\Exception $e) {
            Log::error('ToyyibPay API error', ['error' => $e->getMessage(), 'trace' => $e->getTraceAsString()]);
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }

    /**
     * Get bill transactions/status
     *
     * @param string $billCode
     * @return array|null
     */
    public function getBillTransactions($billCode)
    {
        $data = [
            'billCode' => $billCode,
        ];

        try {
            $response = Http::asForm()->post($this->apiUrl . '/index.php/api/getBillTransactions', $data);

            if ($response->successful()) {
                return $response->json();
            }

            Log::error('Failed to get bill transactions', ['response' => $response->body()]);
            return null;

        } catch (\Exception $e) {
            Log::error('ToyyibPay getBillTransactions error', ['error' => $e->getMessage()]);
            return null;
        }
    }

    /**
     * Verify payment callback
     *
     * @param array $callbackData
     * @param string $appointmentBillCode
     * @return bool
     */
    public function verifyCallback($callbackData, $appointmentBillCode = null)
    {
        // Check required fields exist
        $requiredFields = ['status_id', 'billcode', 'order_id'];

        foreach ($requiredFields as $field) {
            if (!isset($callbackData[$field])) {
                return false;
            }
        }

        // Verify billcode matches the appointment's billcode
        if ($appointmentBillCode !== null && $callbackData['billcode'] !== $appointmentBillCode) {
            \Log::warning('Billcode mismatch', [
                'callback_billcode' => $callbackData['billcode'],
                'appointment_billcode' => $appointmentBillCode
            ]);
            return false;
        }

        return true;
    }

    /**
     * Check if payment is successful based on status_id
     *
     * @param int $statusId
     * @return bool
     */
    public function isPaymentSuccessful($statusId)
    {
        // Status 1 = Success
        // Status 2 = Pending
        // Status 3 = Failed
        return $statusId == 1;
    }
}


