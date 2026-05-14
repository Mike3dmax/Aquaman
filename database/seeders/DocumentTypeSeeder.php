<?php

namespace Database\Seeders;

use App\Models\DocumentType;
use Illuminate\Database\Seeder;

class DocumentTypeSeeder extends Seeder
{
    public function run(): void
    {
        DocumentType::create([
            'name' => 'Barangay Clearance',
            'slug' => 'barangay-clearance',
            'description' => 'Official clearance certifying good moral character and residency for employment, travel, or other purposes.',
            'fee' => 50.00,
            'requirements_text' => 'Valid ID, Proof of Residency',
            'is_active' => true,
        ]);

        DocumentType::create([
            'name' => 'Certificate of Indigency',
            'slug' => 'certificate-of-indigency',
            'description' => 'Certification for financial assistance, medical aid, or scholarship applications.',
            'fee' => 0.00,
            'requirements_text' => 'Valid ID, Barangay verification',
            'is_active' => true,
        ]);

        DocumentType::create([
            'name' => 'Certificate of Residency',
            'slug' => 'certificate-of-residency',
            'description' => 'Proof of residence for school enrollment, bank requirements, or legal purposes.',
            'fee' => 30.00,
            'requirements_text' => 'Valid ID, Utility Bill',
            'is_active' => true,
        ]);

        DocumentType::create([
            'name' => 'Business Clearance',
            'slug' => 'business-clearance',
            'description' => 'Clearance for local business permit application and renewal.',
            'fee' => 200.00,
            'requirements_text' => 'DTI/SEC Registration, Valid ID, Sketch of Business Location',
            'is_active' => true,
        ]);
    }
}
