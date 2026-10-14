<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Campaign;
use App\Models\Client;
use App\Enums\CampaignChannel;
use App\Enums\CampaignStatus;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Campaign>
 */
class CampaignFactory extends Factory
{
    protected $model = Campaign::class;

    public function definition(): array
    {
        $startDate = fake()->dateTimeBetween('-3 months', '+3 months');
        $endDate = fake()->dateTimeBetween($startDate, '+6 months');

        return [
            'client_id' => Client::factory(),
            'name' => fake()->catchPhrase(),
            'channel' => fake()->randomElement(CampaignChannel::cases()),
            'budget' => fake()->randomFloat(2, 100, 50000),
            'start_date' => $startDate->format('Y-m-d'),
            'end_date' => $endDate->format('Y-m-d'),
            'status' => fake()->randomElement(CampaignStatus::cases()),
            'notes' => fake()->sentence(),
        ];
    }
}