<?php

namespace Database\Seeders;

use App\Filament\Resources\Orders\OrdersResource;
use App\Models\Address;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Comment;
use App\Models\Customer;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\Product;
use App\Models\User;
use Closure;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Query\Expression;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\Console\Helper\ProgressBar;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        DB::raw('SET time_zone=\'+00:00\'');

        // +10% random variation so seeded counts aren't perfectly round
        $vary = fn (int $n): int => rand($n, (int) ceil($n * 1.1));

        // Clear images
        Storage::deleteDirectory('public');

        // Admin
        $this->command->warn(PHP_EOL . 'Creating admin user...');
        $user = $this->withProgressBar(1, fn () => User::factory(1)->create([
            'name' => 'Demo User',
            'email' => 'admin@filamentphp.com',
            'password' => Hash::make('demo.Filament@2021!'),

        ]))->first();
        $user->syncRoles(['admin']);
        $this->command->info('Admin user created.');

        // Shop
        $this->command->warn(PHP_EOL . 'Creating brands...');
        $brands = $this->withProgressBar($vary(20), fn () => Brand::factory()->count(20)
            ->has(Address::factory()->count(rand(1, 3)))
            ->create());
        Brand::query()->update(['sort' => new Expression('id')]);
        $this->command->info('Brands created.');

        $this->command->warn(PHP_EOL . 'Creating product categories...');
        $categories = $this->withProgressBar($vary(20), fn () => Category::factory(1)
            ->has(
                Category::factory()->count(3),
                'children'
            )->create());
        $this->command->info('Product categories created.');

        $this->command->warn(PHP_EOL . 'Creating customers...');
        $customers = $this->withProgressBar($vary(100), fn () => Customer::factory()->count(1)
            ->has(Address::factory()->count(rand(1, 3)))
            ->create());
        $this->command->info('Customers created.');
 



   $this->command->warn(PHP_EOL . 'Creating products...');
        $products = $this->withProgressBar($vary(50), fn () => Product::factory(1)
            ->sequence(fn ($sequence) => ['brand_id' => $brands->random(1)->first()->id])
            ->hasAttached($categories->random(rand(3, 6)), ['created_at' => now(), 'updated_at' => now()])
          
            ->create());
        $this->command->info('Products created.');
       
        $anomalies = [
            ['price' => 450, 'qty' => 85],  
            ['price' => 480, 'qty' => 60],  
            ['price' => 12, 'qty' => 3],    
            ['price' => 8, 'qty' => 2],     
            ['price' => 250, 'qty' => 70],  
        ];

        foreach ($anomalies as $anomaly) {
            $products->push(Product::factory()
                ->state([
                    'old_price' => $anomaly['price'],
                    'price' => $anomaly['price'] * fake()->randomFloat(2, 0.7, 1.0),
                    'cost' => $anomaly['price'] * fake()->randomFloat(2, 0.3, 0.6),
                    'qty' => $anomaly['qty'],
                ])
                ->sequence(fn ($sequence) => ['brand_id' => $brands->random(1)->first()->id])
                ->hasAttached($categories->random(rand(3, 6)), ['created_at' => now(), 'updated_at' => now()])
                ->create());
        }

        $this->command->warn(PHP_EOL . 'Creating orders...');

       
        $monthlyWeights = [
      
            25, 20, 30, 35, 45, 55, 65, 60, 50, 40, 80, 30,
            40, 30, 45, 60, 75, 90, 110, 100, 80, 65, 130, 50,
        ];
        $totalWeight = array_sum($monthlyWeights);

       
        $monthlyPriceRanges = [
            [100, 1000], [100, 800], [100, 1200], [100, 1400],
            [150, 1600], [150, 1800], [200, 2000], [150, 1800],
            [100, 1500], [100, 1200], [200, 2500], [100, 1000],
            [100, 1200], [100, 1000], [100, 1400], [150, 1600],
            [150, 1800], [200, 2200], [200, 2500], [200, 2200],
            [150, 1800], [100, 1500], [250, 3000], [100, 1200],
        ];

        $pickMonth = function () use ($monthlyWeights, $totalWeight): int {
            $rand = rand(1, $totalWeight);
            $cumulative = 0;

            foreach ($monthlyWeights as $i => $weight) {
                $cumulative += $weight;

                if ($rand <= $cumulative) {
                    return $i;
                }
            }

            return count($monthlyWeights) - 1;
        };

       
        $pickOrderItemCount = fn (): int => fake()->randomElement([
         
            ...array_fill(0, 6, 1),
            ...array_fill(0, 5, 2),
            ...array_fill(0, 4, 3),
            ...array_fill(0, 2, 4),
            ...array_fill(0, 2, 5),
            1 => 6, 7, 8,
        ]);

        $orders = $this->withProgressBar($vary(1000), fn () => Order::factory(1)
            ->sequence(function () use ($customers, $pickMonth, $monthlyPriceRanges) {
                $monthIndex = $pickMonth();
                $monthsAgo = 23 - $monthIndex;
                $start = now()->subMonths($monthsAgo)->startOfMonth();
                $end = min(now(), now()->subMonths($monthsAgo)->endOfMonth());
                [$minPrice, $maxPrice] = $monthlyPriceRanges[$monthIndex];

                return [
                   
                    'customer_id' => fake()->boolean(85) ? $customers->random(1)->first()->id : null,
                    'created_at' => fake()->dateTimeBetween($start, $end),
                    'total_price' => fake()->randomFloat(2, $minPrice, $maxPrice),
                ];
            })
            ->has(Payment::factory()->count(rand(1, 3)))
            ->has(
                OrderItem::factory()->count($pickOrderItemCount())
                    ->state(fn (array $attributes, Order $order) => ['product_id' => $products->random(1)->first()->id]),
                'orderItems'
            )
            ->create());

        foreach ($orders->random(rand(5, 8)) as $order) {
            $customerName = $order->customer->name ?? 'A guest customer';

       Notification::make()
                ->title('New order')
                ->icon('heroicon-o-shopping-bag')
                ->body("{$customerName} ordered {$order->orderItems->count()} products.")
                ->actions([
                    Action::make('View')
                        ->url(OrdersResource::getUrl('edit', ['record' => $order])),
                ])
                ->sendToDatabase($user);
        }
      
        $this->command->info('Orders created.');
       

      

       

       
    }

    protected function withProgressBar(int $amount, Closure $createCollectionOfOne): Collection
    {
        $progressBar = new ProgressBar($this->command->getOutput(), $amount);

        $progressBar->start();

        $items = new Collection;

        foreach (range(1, $amount) as $i) {
            $items->push(...$createCollectionOfOne());
            $progressBar->advance();
        }

        $progressBar->finish();

        $this->command->getOutput()->writeln('');

        return $items;
    }
}
       