<?php

namespace Database\Factories;

use App\Models\HkiStatus;
use Illuminate\Database\Eloquent\Factories\Factory;

class HkiStatusFactory extends Factory
{
    protected $model = HkiStatus::class;
    public function definition()
    {
            return [[
                'slug' => 'DRAFT',
                'status' => 'Draft',
                'description' => null,
            ],
            [
                'slug' => 'PENDING_PAYMENT',
                'status' => 'Pending Payment',
                'description' => null,
            ],
            [
                'slug' => 'IN_PROGRESS',
                'status' => 'In Progress',
                'description' => null,
            ],
            [
                'slug' => 'COMPLETED',
                'status' => 'Completed',
                'description' => null,
            ],
            [
                'slug' => 'CANCELLED',
                'status' => 'Cancelled',
                'description' => null,
            ]
        ];
    }


}


?>
