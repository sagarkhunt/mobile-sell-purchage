<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Purchase;
use App\Models\Sale;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Hash;
use Faker\Factory as Faker;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create super admin role
        $superAdminRole = Role::firstOrCreate(['name' => 'super_admin']);

        // Create super admin user
        $user = User::firstOrCreate(
            ['email' => 'admin@mobile.com'],
            [
                'name' => 'Super Admin',
                'password' => Hash::make('admin123'),
            ]
        );

        // Assign super admin role
        $user->assignRole($superAdminRole);

        $this->command->info('Super admin user created successfully!');
        $this->command->info('Email: admin@mobile.com');
        $this->command->info('Password: admin123');

        // Seed fake data
        $this->seedFakeData();
    }

    /**
     * Seed fake data for testing
     */
    private function seedFakeData()
    {
        $faker = Faker::create();

        // Mobile phone models for realistic data
        $mobileModels = [
            'iPhone 15 Pro Max',
            'iPhone 15 Pro',
            'iPhone 15',
            'iPhone 14 Pro Max',
            'iPhone 14 Pro',
            'iPhone 14',
            'Samsung Galaxy S24 Ultra',
            'Samsung Galaxy S24+',
            'Samsung Galaxy S24',
            'Samsung Galaxy Z Fold5',
            'Samsung Galaxy Z Flip5',
            'Google Pixel 8 Pro',
            'Google Pixel 8',
            'OnePlus 12',
            'OnePlus Open',
            'Xiaomi 14 Ultra',
            'Xiaomi 14 Pro',
            'OPPO Find X7 Ultra',
            'Vivo X100 Pro+',
            'Nothing Phone (2)',
            'Motorola Edge 40 Pro',
            'Realme GT Neo 5',
            'iQOO 12 Pro',
            'Redmi Note 13 Pro+',
            'POCO X6 Pro'
        ];

        // Customer names for realistic data
        $customerNames = [
            'Rajesh Kumar',
            'Priya Sharma',
            'Amit Patel',
            'Neha Singh',
            'Vikram Malhotra',
            'Anjali Gupta',
            'Rahul Verma',
            'Sneha Reddy',
            'Arjun Kapoor',
            'Zara Khan',
            'Karan Johar',
            'Ishita Mehta',
            'Dhruv Shah',
            'Aisha Nair',
            'Vivaan Iyer',
            'Mira Choudhury',
            'Aditya Rao',
            'Kavya Menon',
            'Rohan Pillai',
            'Ananya Das',
            'Shaurya Bhat',
            'Kiara Nambiar',
            'Advait Kurian',
            'Riya Zachariah',
            'Aarav Thomas',
            'Zoya Fernandez',
            'Vihaan Rodrigues',
            'Myra Pereira',
            'Arnav D\'Souza',
            'Aisha Coutinho'
        ];

        // Cities for addresses
        $cities = [
            'Mumbai',
            'Delhi',
            'Bangalore',
            'Hyderabad',
            'Chennai',
            'Kolkata',
            'Pune',
            'Ahmedabad',
            'Jaipur',
            'Surat',
            'Lucknow',
            'Kanpur',
            'Nagpur',
            'Indore',
            'Thane',
            'Bhopal',
            'Visakhapatnam',
            'Pimpri-Chinchwad',
            'Patna',
            'Vadodara'
        ];

        $this->command->info('Creating fake purchases...');

        // Create fake purchases
        for ($i = 0; $i < 50; $i++) {
            $purchasePrice = $faker->numberBetween(8000, 150000);
            $mobileModel = $faker->randomElement($mobileModels);
            $customerName = $faker->randomElement($customerNames);
            $city = $faker->randomElement($cities);

            Purchase::create([
                'invoice_no' => 'PUR' . str_pad($i + 1, 4, '0', STR_PAD_LEFT),
                'customer_name' => $customerName,
                'customer_mobile' => '9' . $faker->numberBetween(100000000, 999999999),
                'address' => $faker->streetAddress() . ', ' . $city . ', ' . $faker->state() . ' - ' . $faker->postcode(),
                'mobile_model' => $mobileModel,
                'purchase_price' => $purchasePrice,
                'imei_no' => $faker->optional(0.7)->numerify('##########'),
                'id_proof_front' => $faker->optional(0.6)->filePath(),
                'id_proof_back' => $faker->optional(0.6)->filePath(),
                'invoice_bill_photo' => 'sample_bills/purchase_' . ($i + 1) . '.jpg',
                'live_photo' => $faker->optional(0.4)->filePath(),
                'created_at' => $faker->dateTimeBetween('-6 months', 'now'),
                'updated_at' => $faker->dateTimeBetween('-6 months', 'now'),
            ]);
        }

        $this->command->info('Creating fake sales...');

        // Create fake sales (some with exchange details)
        for ($i = 0; $i < 35; $i++) {
            $sellPrice = $faker->numberBetween(10000, 180000);
            $mobileModel = $faker->randomElement($mobileModels);
            $customerName = $faker->randomElement($customerNames);
            $city = $faker->randomElement($cities);
            $hasExchange = $faker->boolean(30); // 30% chance of having exchange

            $saleData = [
                'invoice_no' => 'SAL' . str_pad($i + 1, 4, '0', STR_PAD_LEFT),
                'customer_name' => $customerName,
                'customer_mobile' => '9' . $faker->numberBetween(100000000, 999999999),
                'address' => $faker->streetAddress() . ', ' . $city . ', ' . $faker->state() . ' - ' . $faker->postcode(),
                'mobile_model' => $mobileModel,
                'sell_price' => $sellPrice,
                'imei_no' => $faker->optional(0.7)->numerify('##########'),
                'invoice_bill_photo' => $faker->optional(0.7)->filePath(),
                'created_at' => $faker->dateTimeBetween('-6 months', 'now'),
                'updated_at' => $faker->dateTimeBetween('-6 months', 'now'),
            ];

            // Add exchange details if applicable
            if ($hasExchange) {
                $exchangeModel = $faker->randomElement($mobileModels);
                $exchangePrice = $faker->numberBetween(5000, 80000);
                $exchangeCondition = $faker->randomElement(['Excellent', 'Good', 'Fair', 'Poor']);

                $saleData['exchange_model'] = $exchangeModel;
                $saleData['exchange_imei'] = $faker->numerify('##########');
                $saleData['exchange_price'] = $exchangePrice;
                $saleData['exchange_condition'] = $exchangeCondition;
            }

            Sale::create($saleData);
        }

        $this->command->info('Fake data created successfully!');
        $this->command->info('Total Purchases: ' . Purchase::count());
        $this->command->info('Total Sales: ' . Sale::count());
        $this->command->info('Sample data includes:');
        $this->command->info('- 50 purchase records');
        $this->command->info('- 35 sales records (30% with exchange details)');
        $this->command->info('- Realistic mobile models (iPhone, Samsung, Google, etc.)');
        $this->command->info('- Indian customer names and addresses');
        $this->command->info('- Realistic pricing (₹8,000 - ₹1,80,000)');
        $this->command->info('- Data spread over the last 6 months');
    }
}
