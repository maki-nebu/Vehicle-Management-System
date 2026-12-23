<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use RuntimeException;
use GuzzleHttp\Client;

class SmsService
{
    /**
     * Send SMS notification using SMS Ethiopia API
     * 
     * @param string $phoneNumber - Recipient phone number (format: +251912345678 or 0912345678)
     * @param string $message - SMS message content
     * @return array - Response with success status
     */
    public function send(string $phone, string $message): array
    {
        try {
            // Format phone number for SMS Ethiopia (must start with 251)
            $formattedPhone = $this->formatPhoneNumber($phone);

            // Use Guzzle directly with SSL verification disabled
            $client = new Client([
                'verify' => false, // Disable SSL verification for local development
                'timeout' => 30,
            ]);

            $apiKey = config('services.smsethiopia.key');
            $apiUrl = config('services.smsethiopia.url');
            if (empty($apiKey) || empty($apiUrl)) {
                throw new RuntimeException('SMS Ethiopia is not configured.');
            }

            $response = $client->post($apiUrl, [
                'headers' => [
                    'KEY' => $apiKey,
                    'Content-Type' => 'application/json; charset=UTF-8',
                    'Accept' => 'application/json',
                ],
                'body' => json_encode([
                    'msisdn' => $formattedPhone,
                    'text' => $message,
                ], JSON_UNESCAPED_UNICODE),
            ]);

            $statusCode = $response->getStatusCode();
            $body = $response->getBody()->getContents();

            // Log the response
            Log::info('SMS sent', [
                'phone' => $formattedPhone,
                'status' => $statusCode,
                'response' => $body
            ]);

            $decoded = json_decode($body, true);
            $apiStatus = is_array($decoded)
                ? strtolower((string) ($decoded['status'] ?? $decoded['success'] ?? 'success'))
                : 'success';

            if ($statusCode >= 400 || in_array($apiStatus, ['error', 'failed', 'fail', 'false', '0'], true)) {
                Log::error('SMS failed', [
                    'phone' => $formattedPhone,
                    'error' => $body
                ]);

                throw new RuntimeException(
                    'SMS sending failed: ' . $body
                );
            }

            return is_array($decoded) ? $decoded : ['status' => 'sent'];

        } catch (\GuzzleHttp\Exception\RequestException $e) {
            $errorMsg = $e->getMessage();
            if ($e->hasResponse()) {
                $errorMsg = $e->getResponse()->getBody()->getContents();
            }
            
            Log::error('SMS exception', [
                'phone' => $phone,
                'error' => $errorMsg
            ]);

            throw new RuntimeException('SMS exception: ' . $errorMsg);
            
        } catch (\Exception $e) {
            Log::error('SMS exception', [
                'phone' => $phone,
                'error' => $e->getMessage()
            ]);

            throw new RuntimeException(
                'SMS exception: ' . $e->getMessage()
            );
        }
    }

    /**
     * Format phone number for SMS Ethiopia API
     * Accepts: 0912345678, +251912345678, 251912345678
     * Returns: 251912345678 (without +)
     * 
     * @param string $phone
     * @return string
     */
    protected function formatPhoneNumber($phone)
    {
        // Remove spaces, dashes, parentheses, and plus sign
        $phone = preg_replace('/[^0-9]/', '', $phone);

        // If starts with 0, replace with 251
        if (substr($phone, 0, 1) === '0') {
            $phone = '251' . substr($phone, 1);
        }

        // If doesn't start with 251, add it
        if (substr($phone, 0, 3) !== '251') {
            $phone = '251' . $phone;
        }

        return $phone; // Return without + sign: 251912345678
    }

    /**
     * Driver records store the number on phone or phone_numbers.
     */
    public function resolvePhone($driver): ?string
    {
        if (!$driver) {
            return null;
        }

        if (!empty($driver->id)) {
            $fresh = \App\Models\Driver::find($driver->id);
            if ($fresh) {
                $driver = $fresh;
            }
        }

        $candidates = [];
        if (!empty($driver->phone)) {
            $candidates[] = $driver->phone;
        }

        $numbers = $driver->phone_numbers ?? null;
        if (is_string($numbers)) {
            $decoded = json_decode($numbers, true);
            $numbers = is_array($decoded) ? $decoded : preg_split('/[,\s]+/', $numbers);
        }
        if (is_array($numbers)) {
            foreach ($numbers as $number) {
                if (is_string($number) && trim($number) !== '') {
                    $candidates[] = $number;
                }
            }
        }

        foreach ($candidates as $raw) {
            $formatted = $this->formatPhoneNumber($raw);
            if (preg_match('/^251[79]\d{8}$/', $formatted)) {
                return $formatted;
            }
        }

        return null;
    }

    /**
     * Send trip assignment notification in Amharic
     * 
     * @param object $driver - Driver model
     * @param object $trip - Trip/Request model (can be VehicleRequest or EmployeeRequest)
     * @return array
     */
    public function sendTripAssignmentNotification($driver, $trip)
    {
        // Get requester info (can be Employee or Department Head)
        $requesterName = null;
        $requesterPhone = null;
        
        // Check for Employee Request
        if (isset($trip->employee_id) && $trip->employee_id) {
            $employee = \App\Models\Employee::find($trip->employee_id);
            if ($employee) {
                $requesterName = $employee->name;
                $requesterPhone = $employee->phone;
            }
        }
        
        // Check for Department Head Request
        if (!$requesterName && isset($trip->department_head_id) && $trip->department_head_id) {
            $departmentHead = \App\Models\DepartmentHead::find($trip->department_head_id);
            if ($departmentHead) {
                $requesterName = $departmentHead->name;
                // Handle phone_numbers (might be array or string)
                if (isset($departmentHead->phone_numbers)) {
                    if (is_array($departmentHead->phone_numbers)) {
                        $requesterPhone = !empty($departmentHead->phone_numbers) ? $departmentHead->phone_numbers[0] : null;
                    } else {
                        $requesterPhone = $departmentHead->phone_numbers;
                    }
                } elseif (isset($departmentHead->phone)) {
                    $requesterPhone = $departmentHead->phone;
                }
            }
        }
        
        // If still not found, try to load from relationships
        if (!$requesterName && isset($trip->employee)) {
            $requesterName = $trip->employee->name;
            $requesterPhone = $trip->employee->phone ?? null;
        }
        
        if (!$requesterName && isset($trip->departmentHead)) {
            $requesterName = $trip->departmentHead->name;
            if (isset($trip->departmentHead->phone_numbers)) {
                if (is_array($trip->departmentHead->phone_numbers)) {
                    $requesterPhone = !empty($trip->departmentHead->phone_numbers) ? $trip->departmentHead->phone_numbers[0] : null;
                } else {
                    $requesterPhone = $trip->departmentHead->phone_numbers;
                }
            } elseif (isset($trip->departmentHead->phone)) {
                $requesterPhone = $trip->departmentHead->phone;
            }
        }
        
        $phone = $this->resolvePhone($driver);
        if (!$phone) {
            throw new RuntimeException('Driver has no valid phone number for SMS.');
        }

        $from = $trip->start_location ?? null;
        $to = $trip->end_location ?? ($trip->destination ?? null);
        $when = $trip->start_at ?? null;
        $whenText = $when ? (string) $when : null;

        $vehicleName = null;
        $plate = null;
        if (isset($trip->vehicle) && $trip->vehicle) {
            $vehicleName = $trip->vehicle->name ?? null;
            $plate = $trip->vehicle->plate_number ?? null;
        }

        $locale = app()->getLocale() === 'am' ? 'am' : 'en';
        $message = $locale === 'am'
            ? $this->amharicTripMessage($requesterName, $requesterPhone, $from, $to, $whenText, $vehicleName, $plate)
            : $this->englishTripMessage($requesterName, $requesterPhone, $from, $to, $whenText, $vehicleName, $plate);

        return $this->send($phone, $message);
    }

    protected function englishTripMessage($requesterName, $requesterPhone, $from, $to, $when, $vehicleName, $plate): string
    {
        $message = "VMS: New trip assigned.";
        if ($requesterName) {
            $message .= "\nRequester: " . $requesterName;
        }
        if ($requesterPhone) {
            $message .= "\nPhone: " . $requesterPhone;
        }
        if ($from) {
            $message .= "\nFrom: " . $from;
        }
        if ($to) {
            $message .= "\nTo: " . $to;
        }
        if ($when) {
            $message .= "\nDate: " . $when;
        }
        if ($vehicleName || $plate) {
            $message .= "\nVehicle: " . trim(($vehicleName ?: '') . ($plate ? ' (' . $plate . ')' : ''));
        }

        return $message;
    }

    protected function amharicTripMessage($requesterName, $requesterPhone, $from, $to, $when, $vehicleName, $plate): string
    {
        $message = "ሰላም! አዲስ ጉዞ ተመድቦልዎታል።";
        if ($requesterName) {
            $message .= "\nጠያቂ: " . $requesterName;
        }
        if ($requesterPhone) {
            $message .= "\nስልክ: " . $requesterPhone;
        }
        if ($from) {
            $message .= "\nመነሻ: " . $from;
        }
        if ($to) {
            $message .= "\nመድረሻ: " . $to;
        }
        if ($when) {
            $message .= "\nቀን: " . $when;
        }
        if ($vehicleName || $plate) {
            $message .= "\nተሽከርካሪ: " . trim(($vehicleName ?: '') . ($plate ? ' (' . $plate . ')' : ''));
        }
        $message .= "\nአመሰግናለሁ - VMS";

        return $message;
    }
}
