<?php

namespace App\Services;

use App\Models\Appointment;
use App\Models\User;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Http;

/**
 * ToyyibPay Payment Gateway Service
 * 
 * TESTING ALL STATUS OUTCOMES:
 * ============================
 * 
 * ToyyibPay Status Codes:
 * - status_id = 1: Payment SUCCESS
 * - status_id = 2: Payment PENDING
 * - status_id = 3: Payment FAILED
 * 
 * METHOD 1: Using ToyyibPay Sandbox/Test Mode
 * --------------------------------------------
 * 1. Set up a ToyyibPay sandbox account at https://dev.toyyibpay.com
 * 2. Use sandbox credentials in your .env file
 * 3. Create test bills and use ToyyibPay test card numbers:
 *    - Success: Use any valid card format in test mode (usually completes successfully)
 *    - Pending: Some test transactions may remain pending automatically
 *    - Failed: Use invalid card numbers or deliberately fail the payment
 * 
 * METHOD 2: Manual Testing with Real Account (Use Small Amounts)
 * ---------------------------------------------------------------
 * 1. SUCCESS: Complete a real payment transaction normally
 * 2. PENDING: 
 *    - Close browser during payment process
 *    - Do not complete the FPX/card authorization
 * 3. FAILED:
 *    - Use invalid card details
 *    - Cancel the payment during bank authorization
 *    - Use insufficient balance card
 * 
 * METHOD 3: Using HTTP Mocking in Tests (Recommended for Unit Tests)
 * -------------------------------------------------------------------
 * Use Laravel's Http::fake() to mock different responses:
 * 
 * // Test Success Response
 * Http::fake([
 *     '*/api/getBillTransactions' => Http::response([
 *         ['billpaymentStatus' => '1', 'billcode' => 'xxx', 'order_id' => 'yyy']
 *     ], 200)
 * ]);
 * 
 * // Test Pending Response
 * Http::fake([
 *     '*/api/getBillTransactions' => Http::response([
 *         ['billpaymentStatus' => '2', 'billcode' => 'xxx', 'order_id' => 'yyy']
 *     ], 200)
 * ]);
 * 
 * // Test Failed Response
 * Http::fake([
 *     '*/api/getBillTransactions' => Http::response([
 *         ['billpaymentStatus' => '3', 'billcode' => 'xxx', 'order_id' => 'yyy']
 *     ], 200)
 * ]);
 * 
 * METHOD 4: Direct Callback URL Testing
 * --------------------------------------
 * Manually call your callback endpoint with test data:
 * POST /appointment/{id}/callback
 * 
 * Success: status_id=1&billcode=TEST123&order_id=APT001
 * Pending: status_id=2&billcode=TEST123&order_id=APT001
 * Failed:  status_id=3&billcode=TEST123&order_id=APT001
 * 
 * WHAT TO VERIFY:
 * ---------------
 * - SUCCESS (status_id=1): Appointment status updated to 'paid', confirmation sent
 * - PENDING (status_id=2): Appointment remains in 'pending' state, no confirmation
 * - FAILED (status_id=3): Appointment marked as 'failed', user notified to retry
 * - Verify logs in storage/logs/laravel.log for all scenarios
 * - Check database appointment.payment_status and appointment.billcode fields
 * 
 * IMPORTANT NOTES:
 * ----------------
 * - Always test in sandbox/development environment first
 * - Monitor webhook/callback responses in logs
 * - Verify idempotency (same callback received multiple times)
 * - Test with various amounts including RM 0.01 for minimal cost testing
 * - Check billReturnUrl and billCallbackUrl are accessible from internet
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

            Log::error('ToyyibPay bill creation failed', ['response' => $response->body()]);
            return ['success' => false, 'message' => 'Failed to create payment bill'];

        } catch (\Exception $e) {
            Log::error('ToyyibPay API error', ['error' => $e->getMessage()]);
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


