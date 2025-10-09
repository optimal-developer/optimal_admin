<?php

namespace App\Filament\Clusters\Overviews\Resources\PaymentMethods\Pages;

use App\Filament\Clusters\Overviews\Resources\PaymentMethods\PaymentMethodResource;
use Filament\Resources\Pages\CreateRecord;

class CreatePaymentMethod extends CreateRecord
{
    protected static string $resource = PaymentMethodResource::class;
}
