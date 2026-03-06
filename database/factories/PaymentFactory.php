<?php


namespace Database\Factories;

use App\Enums\CurrencyCode;
use App\Models\Payment;
use Illuminate\Database\Eloquent\Factories\Factory;


class PaymentFactory extends Factory
{
    protected $model = Payment::class;

    public function definition(): array
    {
        return [
            'reference' => 'PAY' . $this->faker->unique()->randomNumber(6),
            'currency' => $this->faker->randomElement(CurrencyCode::cases())->value,
            'amount' => $this->faker->randomFloat(2, 100, 2000),
            'provider' => $this->faker->randomElement(['stripe', 'paypal']),
            'method' => $this->faker->randomElement([
               
                ...array_fill(0, 8, 'credit_card'),
                ...array_fill(0, 4, 'paypal'),
                ...array_fill(0, 3, 'bank_transfer'),
                ...array_fill(0, 3, 'apple_pay'),
                ...array_fill(0, 2, 'google_pay'),
            ]),
            'created_at' => $this->faker->dateTimeBetween('-1 year', '-6 month'),
            'updated_at' => $this->faker->dateTimeBetween('-5 month', 'now'),
        ];
    }
}

