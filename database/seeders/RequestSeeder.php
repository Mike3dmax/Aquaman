<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RequestSeeder extends Seeder
{
    public function run(): void
    {
        $admin = DB::table('users')->where('role', 'admin')->first();
        $residents = DB::table('users')->where('role', 'resident')->get();
        $docTypes = DB::table('document_types')->get();

        if (!$admin || $residents->isEmpty() || $docTypes->isEmpty()) return;

        $sampleRequests = [
            ['purpose' => 'For employment application at local company', 'status' => 'released', 'user_idx' => 0, 'doc_idx' => 0],
            ['purpose' => 'For financial assistance from DSWD', 'status' => 'released', 'user_idx' => 1, 'doc_idx' => 1],
            ['purpose' => 'For school enrollment requirement', 'status' => 'approved', 'user_idx' => 2, 'doc_idx' => 2],
            ['purpose' => 'For business permit renewal', 'status' => 'pending', 'user_idx' => 3, 'doc_idx' => 3],
            ['purpose' => 'For hospital financial assistance', 'status' => 'ready', 'user_idx' => 4, 'doc_idx' => 1],
            ['purpose' => 'For passport application requirement', 'status' => 'pending', 'user_idx' => 0, 'doc_idx' => 0],
            ['purpose' => 'For bank loan requirement', 'status' => 'approved', 'user_idx' => 1, 'doc_idx' => 2],
            ['purpose' => 'For scholarship application', 'status' => 'released', 'user_idx' => 2, 'doc_idx' => 1],
            ['purpose' => 'For government ID application', 'status' => 'rejected', 'user_idx' => 3, 'doc_idx' => 0],
            ['purpose' => 'For relocation assistance program', 'status' => 'pending', 'user_idx' => 4, 'doc_idx' => 2],
        ];

        foreach ($sampleRequests as $i => $data) {
            $resident = $residents[$data['user_idx']] ?? null;
            $docType = $docTypes[$data['doc_idx']] ?? null;
            if (!$resident || !$docType) continue;

            $year = 2026;
            $randomCode = str_pad($i + 1, 3, '0', STR_PAD_LEFT);
            $referenceCode = "BRG-{$year}-{$randomCode}";

            $status = $data['status'];
            $requestData = [
                'user_id' => $resident->id,
                'document_type_id' => $docType->id,
                'status' => $status,
                'reference_code' => $referenceCode,
                'purpose' => $data['purpose'],
                'created_at' => now()->subDays(rand(1, 14)),
                'updated_at' => now(),
            ];

            if (in_array($status, ['approved', 'ready', 'released'])) {
                $requestData['approved_by'] = $admin->id;
                $requestData['approved_at'] = now()->subDays(rand(0, 5));
                $requestData['admin_notes'] = 'Document verified and approved.';
            }

            if ($status === 'rejected') {
                $requestData['admin_notes'] = 'Incomplete requirements. Please resubmit with complete documents.';
            }

            if (in_array($status, ['released'])) {
                $requestData['released_at'] = now()->subDays(rand(0, 2));
            }

            $existing = DB::table('requests')->where('reference_code', $referenceCode)->first();
            if ($existing) {
                DB::table('requests')->where('id', $existing->id)->update($requestData);
                continue;
            }

            $reqId = DB::table('requests')->insertGetId($requestData);

            if ($docType->fee > 0) {
                $payment = DB::table('payments')->where('request_id', $reqId)->first();
                if (!$payment) {
                    $paymentStatus = in_array($status, ['released', 'ready', 'approved']) ? 'paid' : 'pending';
                    DB::table('payments')->insert([
                        'request_id' => $reqId,
                        'amount' => $docType->fee,
                        'status' => $paymentStatus,
                        'method' => $paymentStatus === 'paid' ? 'cash' : null,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }
        }
    }
}
