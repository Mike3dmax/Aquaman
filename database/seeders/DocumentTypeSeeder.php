<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DocumentTypeSeeder extends Seeder
{
    public function run(): void
    {
        $types = [
            // Residency & Identity Documents
            [
                'name' => 'Barangay Clearance',
                'slug' => 'barangay-clearance',
                'category' => 'Residency & Identity',
                'description' => 'Official clearance certifying good moral character and residency for employment, travel, or other purposes.',
                'fee' => 50.00,
                'requirements_text' => 'Valid ID, Proof of Residency',
            ],
            [
                'name' => 'Certificate of Residency',
                'slug' => 'certificate-of-residency',
                'category' => 'Residency & Identity',
                'description' => 'Proof of residence for school enrollment, bank requirements, or legal purposes.',
                'fee' => 30.00,
                'requirements_text' => 'Valid ID, Utility Bill',
            ],
            [
                'name' => 'Barangay Certification for National ID / Postal ID Support',
                'slug' => 'certification-national-postal-id',
                'category' => 'Residency & Identity',
                'description' => 'Certification to support National ID or Postal ID application requirements.',
                'fee' => 30.00,
                'requirements_text' => 'Valid ID, Proof of Residency',
            ],

            // Indigency & Financial Assistance
            [
                'name' => 'Certificate of Indigency',
                'slug' => 'certificate-of-indigency',
                'category' => 'Indigency & Financial Assistance',
                'description' => 'Certification for financial assistance, medical aid, or scholarship applications.',
                'fee' => 0.00,
                'requirements_text' => 'Valid ID, Barangay verification',
            ],
            [
                'name' => 'Certificate of Indigency for Medical / Financial Assistance',
                'slug' => 'certificate-indigency-medical-financial',
                'category' => 'Indigency & Financial Assistance',
                'description' => 'Specific certification for medical billing discounts, hospital assistance, or financial aid programs.',
                'fee' => 0.00,
                'requirements_text' => 'Medical certificate, Valid ID, Barangay verification',
            ],
            [
                'name' => 'Certificate of Low Income / No Income',
                'slug' => 'certificate-low-income',
                'category' => 'Indigency & Financial Assistance',
                'description' => 'Certification for low-income or unemployed residents applying for government assistance programs.',
                'fee' => 0.00,
                'requirements_text' => 'Valid ID, Self-declaration of income',
            ],
            [
                'name' => 'Certificate for 4Ps Eligibility Support',
                'slug' => 'certificate-4ps-eligibility',
                'category' => 'Indigency & Financial Assistance',
                'description' => 'Supporting certification for Pantawid Pamilyang Pilipino Program (4Ps) applicants or beneficiaries.',
                'fee' => 0.00,
                'requirements_text' => 'Valid ID, 4Ps registration form',
            ],

            // Business & Livelihood
            [
                'name' => 'Barangay Business Clearance / Permit',
                'slug' => 'barangay-business-clearance',
                'category' => 'Business & Livelihood',
                'description' => 'Clearance for local business permit application and renewal within the barangay.',
                'fee' => 200.00,
                'requirements_text' => 'DTI/SEC Registration, Valid ID, Sketch of Business Location',
            ],
            [
                'name' => 'Certificate of Business Closure',
                'slug' => 'certificate-business-closure',
                'category' => 'Business & Livelihood',
                'description' => 'Certification confirming formal closure of a business registered within the barangay.',
                'fee' => 100.00,
                'requirements_text' => 'Valid ID, Business Permit',
            ],
            [
                'name' => 'Barangay Clearance for Tricycle / Trimobile Operators',
                'slug' => 'clearance-tricycle-trimobile',
                'category' => 'Business & Livelihood',
                'description' => 'Clearance for tricycle or trimobile operators to secure or renew franchise/permits.',
                'fee' => 100.00,
                'requirements_text' => 'Valid ID, Proof of Residency, Vehicle Registration (if applicable)',
            ],
            [
                'name' => 'Vendor / Market Clearance',
                'slug' => 'vendor-market-clearance',
                'category' => 'Business & Livelihood',
                'description' => 'Clearance for market vendors and ambulant sellers to operate within the barangay.',
                'fee' => 100.00,
                'requirements_text' => 'Valid ID, Proof of Residency',
            ],

            // Civil Registry & Social Services
            [
                'name' => 'Certificate of Solo Parent Status',
                'slug' => 'certificate-solo-parent',
                'category' => 'Civil Registry & Social Services',
                'description' => 'Certification for solo parents to access benefits under the Solo Parents Welfare Act.',
                'fee' => 0.00,
                'requirements_text' => 'Valid ID, Proof of solo parent status (children\'s birth certificates, spouse death cert, etc.)',
            ],
            [
                'name' => 'Certification for Late Birth Registration',
                'slug' => 'certification-late-birth-registration',
                'category' => 'Civil Registry & Social Services',
                'description' => 'Barangay certification supporting late registration of birth at the Civil Registry.',
                'fee' => 30.00,
                'requirements_text' => 'Valid ID of parent/guardian, School records or other supporting docs',
            ],
            [
                'name' => 'Barangay Death Certification Support',
                'slug' => 'death-certification-support',
                'category' => 'Civil Registry & Social Services',
                'description' => 'Certification to support death certificate application or claims processing.',
                'fee' => 30.00,
                'requirements_text' => 'Valid ID of claimant, Death details, Witness affidavits if available',
            ],

            // Property & Utilities
            [
                'name' => 'Certificate of Land Ownership / Occupancy',
                'slug' => 'certificate-land-ownership',
                'category' => 'Property & Utilities',
                'description' => 'Certification of land ownership or long-term occupancy for legal and tax purposes.',
                'fee' => 50.00,
                'requirements_text' => 'Valid ID, Tax Declaration, Proof of Ownership or Affidavit of Occupancy',
            ],
            [
                'name' => 'Barangay Clearance for Electrical / Water Connection',
                'slug' => 'clearance-electrical-water-connection',
                'category' => 'Property & Utilities',
                'description' => 'Clearance for new electrical or water service connection applications.',
                'fee' => 50.00,
                'requirements_text' => 'Valid ID, Proof of Residency or Land Ownership',
            ],
            [
                'name' => 'Barangay Certificate for Rice Farmland / Crop Production',
                'slug' => 'certificate-rice-farmland',
                'category' => 'Property & Utilities',
                'description' => 'Certification for rice farmers and crop producers for government subsidy or loan applications.',
                'fee' => 50.00,
                'requirements_text' => 'Valid ID, Proof of Land Ownership or Tenancy Agreement',
            ],
            [
                'name' => 'Certificate of Livestock Ownership',
                'slug' => 'certificate-livestock-ownership',
                'category' => 'Property & Utilities',
                'description' => 'Certification of livestock ownership for transport, sale, or loan collateral purposes.',
                'fee' => 30.00,
                'requirements_text' => 'Valid ID, Proof of Purchase or Breeding Records',
            ],
            [
                'name' => 'Certificate of No Objection',
                'slug' => 'certificate-no-objection',
                'category' => 'Property & Utilities',
                'description' => 'Certification that the barangay has no objection to a proposed activity, construction, or project.',
                'fee' => 50.00,
                'requirements_text' => 'Valid ID, Project proposal or description',
            ],

            // Judicial & Barangay Dispute Documents
            [
                'name' => 'Certificate to File Action (CFA)',
                'slug' => 'certificate-to-file-action',
                'category' => 'Judicial & Dispute',
                'description' => 'Required certification that a dispute has undergone barangay conciliation before filing in court.',
                'fee' => 100.00,
                'requirements_text' => 'Valid IDs of both parties, Complaint details',
            ],
            [
                'name' => 'Certificate of Amicable Settlement',
                'slug' => 'certificate-amicable-settlement',
                'category' => 'Judicial & Dispute',
                'description' => 'Official certification of a settlement reached between parties through barangay mediation.',
                'fee' => 100.00,
                'requirements_text' => 'Valid IDs of both parties, Settlement agreement',
            ],
        ];

        foreach ($types as $type) {
            $existing = DB::table('document_types')->where('slug', $type['slug'])->first();
            if ($existing) {
                DB::table('document_types')->where('id', $existing->id)->update($type);
            } else {
                DB::table('document_types')->insert($type);
            }
        }
    }
}
