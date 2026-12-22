<?php

namespace Database\Seeders;

use App\Models\ActivityLog;
use App\Models\Company;
use App\Models\CompanyDocument;
use App\Models\Demand;
use App\Models\Listing;
use App\Models\Offer;
use App\Models\OfferStatusHistory;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\Reservation;
use App\Models\Sanction;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        /*
        |--------------------------------------------------------------------------
        | Admin
        |--------------------------------------------------------------------------
        */

        $admin = User::factory()->create([
            'name' => 'Omer Varlık',
            'email' => 'admin@kiymetag.test',
            'password' => Hash::make('password'),
            'company_id' => null,
        ]);

        /*
        |--------------------------------------------------------------------------
        | Product Categories
        |--------------------------------------------------------------------------
        */

        $sarrafiye = ProductCategory::factory()->create([
            'name' => 'Sarrafiye',
            'slug' => 'sarrafiye',
        ]);

        $gramAltin = ProductCategory::factory()->create([
            'name' => 'Gram Altın',
            'slug' => 'gram-altin',
        ]);

        $banknot = ProductCategory::factory()->create([
            'name' => 'Banknot',
            'slug' => 'banknot',
        ]);

        /*
        |--------------------------------------------------------------------------
        | Products
        |--------------------------------------------------------------------------
        */

        $ceyrek = Product::factory()->create([
            'product_category_id' => $sarrafiye->id,
            'name' => 'Çeyrek Altın',
            'code' => 'SAR-CEYREK',
            'unit' => 'adet',
        ]);

        $yarim = Product::factory()->create([
            'product_category_id' => $sarrafiye->id,
            'name' => 'Yarım Altın',
            'code' => 'SAR-YARIM',
            'unit' => 'adet',
        ]);

        $tam = Product::factory()->create([
            'product_category_id' => $sarrafiye->id,
            'name' => 'Tam Altın',
            'code' => 'SAR-TAM',
            'unit' => 'adet',
        ]);

        $gram1 = Product::factory()->create([
            'product_category_id' => $gramAltin->id,
            'name' => '1 Gram Altın',
            'code' => 'GR-1',
            'unit' => 'gram',
        ]);

        $gram5 = Product::factory()->create([
            'product_category_id' => $gramAltin->id,
            'name' => '5 Gram Altın',
            'code' => 'GR-5',
            'unit' => 'gram',
        ]);

        $usd = Product::factory()->create([
            'product_category_id' => $banknot->id,
            'name' => 'USD',
            'code' => 'BN-USD',
            'unit' => 'adet',
        ]);

        /*
        |--------------------------------------------------------------------------
        | Companies + Users
        |--------------------------------------------------------------------------
        */

        $companies = collect();

        foreach ([
                     'Kardeşler Kuyumculuk',
                     'Gümüş Kuyum',
                     'Merkez Altın',
                     'Kapalıçarşı Kuyum',
                     'İstanbul Sarrafiye',
                     'Değer Kuyumculuk',
                 ] as $name) {

            $company = Company::factory()
                ->approved()
                ->create([
                    'name' => $name,
                ]);

            $user = User::factory()->create([
                'name' => fake()->name(),
                'company_id' => $company->id,
            ]);

            $company->update([
                'approved_by' => $admin->id,
                'approved_at' => now(),
            ]);

            $companies->push([
                'company' => $company,
                'user' => $user,
            ]);
        }

        /*
        |--------------------------------------------------------------------------
        | Company Documents
        |--------------------------------------------------------------------------
        */

        foreach ($companies as $item) {
            CompanyDocument::factory()->create([
                'company_id' => $item['company']->id,
                'status' => 'approved',
                'reviewed_at' => now(),
                'reviewed_by' => $admin->id,
            ]);
        }

        /*
        |--------------------------------------------------------------------------
        | Listings
        |--------------------------------------------------------------------------
        */

        foreach ($companies->take(4) as $item) {
            Listing::factory()->create([
                'company_id' => $item['company']->id,
                'product_id' => $ceyrek->id,
                'quantity' => 100,
                'unit_price' => 8150,
            ]);

            Listing::factory()->create([
                'company_id' => $item['company']->id,
                'product_id' => $gram1->id,
                'quantity' => 250,
                'unit_price' => 4380,
            ]);
        }

        /*
        |--------------------------------------------------------------------------
        | Main Demand Scenario
        |--------------------------------------------------------------------------
        */

        $buyer = $companies[0]['company'];

        $demand = Demand::factory()->create([
            'company_id' => $buyer->id,
            'product_id' => $ceyrek->id,
            'quantity' => 100,
            'unit_price' => 8150,
            'expires_at' => now()->addDay(),
            'description' => '100 adet çeyrek altın alım talebi.',
            'status' => 'open',
        ]);

        /*
        |--------------------------------------------------------------------------
        | Offers
        |--------------------------------------------------------------------------
        */

        $seller1 = $companies[1]['company'];
        $seller2 = $companies[2]['company'];
        $seller3 = $companies[3]['company'];

        $offer1 = Offer::factory()->create([
            'demand_id' => $demand->id,
            'company_id' => $seller1->id,
            'quantity' => 40,
            'unit_price' => 8100,
            'status' => 'accepted',
        ]);

        $offer2 = Offer::factory()->create([
            'demand_id' => $demand->id,
            'company_id' => $seller2->id,
            'quantity' => 30,
            'unit_price' => 8125,
            'status' => 'pending',
        ]);

        $offer3 = Offer::factory()->create([
            'demand_id' => $demand->id,
            'company_id' => $seller3->id,
            'quantity' => 30,
            'unit_price' => 8150,
            'status' => 'rejected',
        ]);

        /*
        |--------------------------------------------------------------------------
        | Offer History
        |--------------------------------------------------------------------------
        */

        OfferStatusHistory::factory()->create([
            'offer_id' => $offer1->id,
            'from_status' => 'pending',
            'to_status' => 'accepted',
            'changed_by' => $buyer->user->id,
        ]);

        OfferStatusHistory::factory()->create([
            'offer_id' => $offer3->id,
            'from_status' => 'pending',
            'to_status' => 'rejected',
            'changed_by' => $buyer->user->id,
        ]);

        /*
        |--------------------------------------------------------------------------
        | Reservation
        |--------------------------------------------------------------------------
        */

        $reservation = Reservation::factory()->create([
            'offer_id' => $offer1->id,
            'demand_id' => $demand->id,

            'buyer_company_id' => $buyer->id,
            'seller_company_id' => $seller1->id,

            'quantity' => 40,
            'unit_price' => 8100,

            'reserved_at' => now(),
            'expires_at' => now()->addMinutes(30),

            'status' => 'active',
        ]);

        /*
        |--------------------------------------------------------------------------
        | Completed Order
        |--------------------------------------------------------------------------
        */

        $completedReservation = Reservation::factory()
            ->completed()
            ->create([
                'offer_id' => $offer1->id,
                'demand_id' => $demand->id,

                'buyer_company_id' => $buyer->id,
                'seller_company_id' => $seller1->id,

                'quantity' => 20,
                'unit_price' => 8100,
            ]);

        Order::factory()
            ->completed()
            ->create([
                'reservation_id' => $completedReservation->id,

                'buyer_company_id' => $buyer->id,
                'seller_company_id' => $seller1->id,

                'quantity' => 20,
                'unit_price' => 8100,
                'total_amount' => 162000,
            ]);

        /*
        |--------------------------------------------------------------------------
        | Settings
        |--------------------------------------------------------------------------
        */

        Setting::create([
            'key' => 'offer_validity_business_days',
            'value' => '1',
            'type' => 'integer',
            'description' => 'Teklif geçerlilik süresi.',
        ]);

        Setting::create([
            'key' => 'reservation_timeout_minutes',
            'value' => '30',
            'type' => 'integer',
            'description' => 'Rezervasyon ödeme süresi.',
        ]);

        /*
        |--------------------------------------------------------------------------
        | Sanction Example
        |--------------------------------------------------------------------------
        */

        Sanction::factory()->create([
            'company_id' => $companies[5]['company']->id,
            'admin_user_id' => $admin->id,
            'type' => 'warning',
            'reason' => 'Demo yaptırım kaydı.',
        ]);

        /*
        |--------------------------------------------------------------------------
        | Activity Logs
        |--------------------------------------------------------------------------
        */

        ActivityLog::factory()->create([
            'user_id' => $admin->id,
            'company_id' => null,
            'action' => 'company.approved',
            'properties' => [
                'source' => 'demo-seeder',
            ],
        ]);

        ActivityLog::factory()->create([
            'user_id' => $buyer->user->id,
            'company_id' => $buyer->id,
            'action' => 'demand.created',
            'properties' => [
                'demand_id' => $demand->id,
            ],
        ]);
    }
}
