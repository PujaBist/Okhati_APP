<?php

namespace Database\Seeders;

use App\Models\Generic;
use Illuminate\Database\Seeder;

class GenericSeeder extends Seeder
{
    public function run(): void
    {
        $generics = [
            [
                'name'          => 'Paracetamol',
                'uses'          => 'Fever, mild to moderate pain, headache, toothache, body ache',
                'benefits'      => 'Reduces fever quickly, relieves pain without stomach irritation',
                'side_effects'  => 'Nausea, liver damage on overdose, skin rash',
                'habit_forming' => false,
                'dosage_form'   => 'Tablet (500mg, 650mg), Syrup, Suppository',
                'how_it_works'  => 'Blocks prostaglandin synthesis in the brain to reduce pain and fever',
            ],
            [
                'name'          => 'Amoxicillin',
                'uses'          => 'Bacterial infections — throat, ear, urinary tract, pneumonia',
                'benefits'      => 'Broad-spectrum antibiotic effective against common bacterial infections',
                'side_effects'  => 'Diarrhoea, nausea, skin rash, allergic reaction',
                'habit_forming' => false,
                'dosage_form'   => 'Capsule (250mg, 500mg), Syrup, Injection',
                'how_it_works'  => 'Inhibits bacterial cell wall synthesis leading to cell death',
            ],
            [
                'name'          => 'Metformin',
                'uses'          => 'Type 2 diabetes, blood sugar control, PCOS',
                'benefits'      => 'Lowers blood glucose, does not cause weight gain, low hypoglycaemia risk',
                'side_effects'  => 'Nausea, diarrhoea, stomach pain, lactic acidosis (rare)',
                'habit_forming' => false,
                'dosage_form'   => 'Tablet (500mg, 850mg, 1000mg)',
                'how_it_works'  => 'Reduces glucose production in liver and improves insulin sensitivity',
            ],
            [
                'name'          => 'Amlodipine',
                'uses'          => 'High blood pressure (hypertension), angina, heart disease',
                'benefits'      => 'Relaxes blood vessels, reduces blood pressure, once daily dosing',
                'side_effects'  => 'Ankle swelling, flushing, headache, dizziness',
                'habit_forming' => false,
                'dosage_form'   => 'Tablet (5mg, 10mg)',
                'how_it_works'  => 'Calcium channel blocker that relaxes and widens blood vessels',
            ],
            [
                'name'          => 'Omeprazole',
                'uses'          => 'Acidity, GERD, stomach ulcers, H. pylori infection',
                'benefits'      => 'Fast relief from heartburn, heals stomach lining',
                'side_effects'  => 'Headache, diarrhoea, nausea, low magnesium on long use',
                'habit_forming' => false,
                'dosage_form'   => 'Capsule (20mg, 40mg), Tablet, Injection',
                'how_it_works'  => 'Proton pump inhibitor that blocks acid production in stomach',
            ],
            [
                'name'          => 'Cetirizine',
                'uses'          => 'Allergic rhinitis, urticaria (hives), hay fever, skin allergy',
                'benefits'      => 'Non-drowsy antihistamine, fast-acting allergy relief',
                'side_effects'  => 'Drowsiness, dry mouth, headache',
                'habit_forming' => false,
                'dosage_form'   => 'Tablet (5mg, 10mg), Syrup',
                'how_it_works'  => 'Blocks histamine H1 receptors to reduce allergic symptoms',
            ],
            [
                'name'          => 'Azithromycin',
                'uses'          => 'Respiratory infections, typhoid, STIs, skin infections',
                'benefits'      => 'Short 3–5 day course, once daily dosing, broad spectrum',
                'side_effects'  => 'Nausea, diarrhoea, stomach pain, hearing loss (high dose)',
                'habit_forming' => false,
                'dosage_form'   => 'Tablet (250mg, 500mg), Syrup, Injection',
                'how_it_works'  => 'Inhibits bacterial protein synthesis by binding to 50S ribosome',
            ],
            [
                'name'          => 'Ibuprofen',
                'uses'          => 'Pain, fever, inflammation, arthritis, menstrual cramps',
                'benefits'      => 'Anti-inflammatory, analgesic and antipyretic in one',
                'side_effects'  => 'Stomach ulcer, GI bleeding, kidney issues on long use',
                'habit_forming' => false,
                'dosage_form'   => 'Tablet (200mg, 400mg, 600mg), Syrup, Gel',
                'how_it_works'  => 'NSAID that inhibits COX enzymes reducing prostaglandin production',
            ],
            [
                'name'          => 'Atorvastatin',
                'uses'          => 'High cholesterol, prevention of heart attack and stroke',
                'benefits'      => 'Reduces LDL cholesterol, lowers cardiovascular risk',
                'side_effects'  => 'Muscle pain, liver enzyme elevation, headache',
                'habit_forming' => false,
                'dosage_form'   => 'Tablet (10mg, 20mg, 40mg, 80mg)',
                'how_it_works'  => 'HMG-CoA reductase inhibitor that blocks cholesterol production in liver',
            ],
            [
                'name'          => 'ORS (Oral Rehydration Salt)',
                'uses'          => 'Diarrhoea, dehydration, cholera, heat exhaustion',
                'benefits'      => 'Restores fluid and electrolyte balance, safe for all ages',
                'side_effects'  => 'Nausea if taken too fast, hypernatremia on excess',
                'habit_forming' => false,
                'dosage_form'   => 'Sachet (dissolve in 1L water)',
                'how_it_works'  => 'Glucose-sodium co-transport enhances water absorption in intestine',
            ],
        ];

        foreach ($generics as $data) {
            Generic::firstOrCreate(['name' => $data['name']], $data);
        }
    }
}
