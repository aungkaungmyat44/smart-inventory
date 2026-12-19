<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Domains\Catalog\Models\Product;
use App\Domains\Catalog\Models\ProductCategory;
use App\Domains\Organizations\Models\Organization;
use App\Domains\Organizations\Models\User;
use App\Domains\Purchasing\Models\PurchaseOrder;
use App\Domains\Purchasing\Models\Supplier;
use App\Domains\Stock\Models\ProductLocation;
use App\Domains\Stock\Models\Warehouse;
use Database\Seeders\Concerns\RunsOnlyInFixtureEnvironments;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class PTDemoDataSeeder extends Seeder
{
    use RunsOnlyInFixtureEnvironments;

    private const CURRENCY = 'MMK';

    private const CATEGORIES = [
        'GAD' => 'Gaming Gadgets',
        'PC' => 'Gaming PC',
        'DRK' => 'Energy Drink & Juices',
        'FOD' => 'Food & Snacks',
    ];

    private const LOCATIONS = [
        'GAD' => 'Gaming Gadgets Area',
        'PC' => 'Gaming PC Area',
        'DRK' => 'Beverage Storage Area',
        'FOD' => 'Food & Snacks Area',
    ];

    // Illustrative demo catalogue, not a verified supplier price or availability list.
    // Each row: [category code, product name, unit purchase price in MMK, order quantity].
    private const CATALOGUE = [
        'LOG' => ['Logitech Myanmar', [
            ['GAD', 'Logitech G102 LIGHTSYNC Gaming Mouse', 85000, 10],
            ['GAD', 'Logitech G304 LIGHTSPEED Wireless Mouse', 145000, 8],
            ['GAD', 'Logitech G502 HERO Gaming Mouse', 195000, 5],
            ['GAD', 'Logitech G PRO X SUPERLIGHT 2 Gaming Mouse', 520000, 3],
            ['GAD', 'Logitech G435 Wireless Gaming Headset', 240000, 6],
            ['GAD', 'Logitech G335 Gaming Headset', 175000, 6],
            ['PC', 'Logitech G213 Prodigy Gaming Keyboard', 165000, 5],
            ['PC', 'Logitech G413 SE Mechanical Keyboard', 245000, 4],
            ['PC', 'Logitech G PRO X TKL Gaming Keyboard', 530000, 3],
            ['PC', 'Logitech G560 Gaming Speakers', 690000, 2],
        ]],
        'FAN' => ['Fantech Myanmar', [
            ['GAD', 'Fantech Aria XD7 Wireless Gaming Mouse', 185000, 6],
            ['GAD', 'Fantech Helios II Pro XD3V3 Gaming Mouse', 230000, 5],
            ['GAD', 'Fantech Rumble GP12 Gamepad', 65000, 8],
            ['GAD', 'Fantech Shooter II WGP13 Gamepad', 115000, 6],
            ['GAD', 'Fantech Sonata MH90 Gaming Headset', 135000, 5],
            ['GAD', 'Fantech Sven MP25 Mouse Pad', 16000, 12],
            ['PC', 'Fantech MAXFIT61 Mechanical Keyboard', 125000, 5],
            ['PC', 'Fantech MAXFIT81 Frost Keyboard', 235000, 4],
            ['PC', 'Fantech ATOM MK886 Mechanical Keyboard', 99000, 6],
            ['PC', 'Fantech GS203 Gaming Speakers', 55000, 5],
        ]],
        'MFF' => ['Myanmar Food Factory', [
            ['DRK', 'Mango Juice 250 ml', 1500, 24],
            ['DRK', 'Orange Juice 250 ml', 1300, 24],
            ['DRK', 'Lychee Juice 250 ml', 1500, 24],
            ['DRK', 'Pineapple Juice 250 ml', 1400, 24],
            ['FOD', 'Sea Salt Potato Chips 50 g', 1600, 24],
            ['FOD', 'Spicy Potato Chips 50 g', 1700, 24],
            ['FOD', 'BBQ Corn Puffs 45 g', 1100, 24],
            ['FOD', 'Roasted Peanuts 80 g', 1800, 20],
            ['FOD', 'Crispy Broad Beans 70 g', 1400, 20],
            ['FOD', 'Rice Crackers 60 g', 1200, 24],
            ['FOD', 'Butter Cookies 100 g', 2400, 12],
            ['FOD', 'Chocolate Wafers 45 g', 1200, 24],
            ['FOD', 'Spicy Chicken Cup Noodles 65 g', 2200, 12],
            ['FOD', 'Tom Yum Cup Noodles 65 g', 2300, 12],
        ]],
        'MON' => ['Monster Energy Drink Myanmar', [
            ['DRK', 'Monster Energy Original 500 ml', 6500, 24],
            ['DRK', 'Monster Zero Ultra 500 ml', 6800, 24],
            ['DRK', 'Monster Mango Loco 500 ml', 7200, 12],
            ['DRK', 'Monster Pipeline Punch 500 ml', 7200, 12],
            ['DRK', 'Monster Ultra Paradise 500 ml', 6800, 12],
            ['DRK', 'Monster Ultra Fiesta Mango 500 ml', 7000, 12],
        ]],
        'RBL' => ['Redbull Myanmar', [
            ['DRK', 'Red Bull Original 250 ml', 4500, 24],
            ['DRK', 'Red Bull Sugarfree 250 ml', 4600, 24],
            ['DRK', 'Red Bull Yellow Edition 250 ml', 4900, 12],
            ['DRK', 'Red Bull Red Edition 250 ml', 4900, 12],
            ['DRK', 'Red Bull Blue Edition 250 ml', 4900, 12],
        ]],
        'SPD' => ['Speed Myanmar', [
            ['DRK', 'Speed Energy Drink 250 ml Can', 1500, 48],
            ['DRK', 'Speed Energy Drink 250 ml Twin Pack', 2900, 24],
            ['DRK', 'Speed Energy Drink 250 ml Pack of 6', 8500, 12],
            ['DRK', 'Speed Energy Drink 250 ml Pack of 12', 16500, 6],
            ['DRK', 'Speed Energy Drink 250 ml Case of 24', 32000, 4],
        ]],
    ];

    public function run(): void
    {
        $this->ensureFixtureEnvironment();

        DB::transaction(function (): void {
            // No ScreenshotSeeder or E2ETestSeeder: create only PT Myanmar data.
            $organization = Organization::firstOrCreate(
                ['name' => 'PT Myanmar'],
                [
                    'slug' => 'pt-myanmar',
                    'country' => 'Myanmar',
                    'currency' => self::CURRENCY,
                    'timezone' => 'Asia/Yangon',
                    'is_active' => true,
                ],
            );

            $user = User::firstOrCreate(
                ['email' => 'admin@ptmyanmar.test'],
                [
                    'organization_id' => $organization->id,
                    'name' => 'PT Myanmar Admin',
                    'password' => Hash::make('password123'),
                    'role' => 'admin',
                    'email_verified_at' => now(),
                ]
            );

            $scope = ['organization_id' => $organization->id];

            $warehouse = Warehouse::firstOrCreate(
                $scope + ['code' => 'PT-WH-YGN'],
                [
                    'name' => 'Yangon Main Warehouse',
                    'description' => 'PT Myanmar main storage warehouse.',
                    'city' => 'Yangon',
                    'country' => 'Myanmar',
                    'timezone' => 'Asia/Yangon',
                    'currency' => self::CURRENCY,
                    'is_default' => true,
                    'is_active' => true,
                    'priority' => 10,
                ],
            );

            $categories = [];
            $locations = [];

            foreach (self::CATEGORIES as $code => $name) {
                $categories[$code] = ProductCategory::firstOrCreate(
                    $scope + ['name' => $name],
                    [
                        'slug' => Str::slug($name),
                        'is_active' => true,
                    ],
                )->id;

                $locations[$code] = ProductLocation::firstOrCreate(
                    $scope + ['code' => 'PT-YGN-'.$code],
                    [
                        'name' => self::LOCATIONS[$code],
                        'warehouse_id' => $warehouse->id,
                        'is_active' => true,
                    ],
                )->id;
            }

            foreach (self::CATALOGUE as $code => [$supplierName, $rows]) {
                $supplier = Supplier::firstOrCreate(
                    $scope + ['name' => $supplierName],
                    [
                        'code' => 'PT-'.$code,
                        'currency' => self::CURRENCY,
                        'is_active' => true,
                    ],
                );

                // One draft purchase order per supplier; do not receive it.
                $order = PurchaseOrder::firstOrCreate(
                    $scope + ['po_number' => 'PT-PO-'.$code.'-001'],
                    [
                        'supplier_id' => $supplier->id,
                        'status' => PurchaseOrder::STATUS_DRAFT,
                        'currency' => self::CURRENCY,
                        'order_date' => today(),
                        'shipping' => 0,
                    ],
                );

                // Re-running the seeder must not change an existing PO or its receipts.
                if (! $order->wasRecentlyCreated) {
                    continue;
                }

                foreach ($rows as $index => [$category, $name, $cost, $qty]) {
                    $sku = sprintf('PT-%s-%03d', $code, $index + 1);
                    $product = Product::firstOrCreate(
                        $scope + ['sku' => $sku],
                        [
                            'name' => $name,
                            'category_id' => $categories[$category],
                            'location_id' => $locations[$category],
                            'currency' => self::CURRENCY,
                            'stock' => 0,
                            'purchase_price' => $cost,
                            // Sample retail price: 15% above cost, rounded to 100 MMK.
                            'price' => (int) (ceil($cost * 115 / 10000) * 100),
                            'is_active' => true,
                        ],
                    );

                    $product->suppliers()->syncWithoutDetaching([
                        $supplier->id => [
                            'cost_price' => $cost,
                            'cost_currency' => self::CURRENCY,
                            'is_primary' => true,
                        ],
                    ]);

                    $order->items()->create([
                        'product_id' => $product->id,
                        'product_name' => $product->name,
                        'sku' => $product->sku,
                        'receiving_location_id' => $locations[$category],
                        'quantity_ordered' => $qty,
                        'quantity_received' => 0,
                        'unit_cost' => $cost,
                        'subtotal' => $cost * $qty,
                        'tax' => 0,
                        'total' => $cost * $qty,
                    ]);
                }

                $order->unsetRelation('items')->calculateTotals();
            }
        });

        $this->command?->info(
            'PT Myanmar demo seeding completed: 4 categories, 1 warehouse, '
            .'4 locations, 6 suppliers, 50 catalogue products and 6 draft purchase orders.'
        );
    }
}
