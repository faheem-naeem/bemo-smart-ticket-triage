<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class TicketFactory extends Factory
{
    public function definition(): array
    {
        $subjects = [
            'Unable to login to account',
            'Billing discrepancy on invoice',
            'Connection drops intermittently',
            'Feature request: export report',
            'Password reset not working',
            'App crashes on startup'
        ];
        $body = $this->faker->paragraphs(3, true);
        $subject = $this->faker->randomElement($subjects);
        $status = $this->faker->randomElement(['open','in_progress','closed']);
        $note = $this->faker->boolean(40) ? $this->faker->sentence() : null;

        return [ 'subject'=>$subject, 'body'=>$body, 'status'=>$status, 'note'=>$note ];
    }
}
