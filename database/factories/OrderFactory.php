<?php

namespace Database\Factories;
use App\Enums\CurrencyCode;
use App\Models\Order;
use Illuminate\Database\Eloquent\Factories\Factory;


class OrderFactory extends Factory
{
 
    protected $model = Order::class;

    public function definition(): array
    {
        return [
            'number' => 'OR' . $this->faker->unique()->randomNumber(6),
            'currency' => $this->faker->randomElement(CurrencyCode::cases())->value,
            'total_price' => $this->faker->randomFloat(2, 100, 2000),
            'status' => $this->faker->randomElement([

                ...array_fill(0, 8, 'delivered'),
                ...array_fill(0, 4, 'shipped'),
                ...array_fill(0, 3, 'processing'),
                ...array_fill(0, 3, 'new'),
                ...array_fill(0, 2, 'cancelled'),
            ]),
            'shipping_price' => $this->faker->randomFloat(2, 100, 500),
            'shipping_method' => $this->faker->randomElement(['free', 'flat', 'flat_rate', 'flat_rate_per_item']),
            'notes' => $this->faker->realText(100),
            'created_at' => $this->faker->dateTimeBetween('-1 year', 'now'),
            'updated_at' => $this->faker->dateTimeBetween('-5 month', 'now'),
        ];
    }

    public function configure(): Factory
    {
        return $this->afterCreating(function (Order $order): void {
            $order->address()->save(OrderAddressFactory::new()->make());
        });
    }
}