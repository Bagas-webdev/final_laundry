<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\Service;
use App\Models\Customer;

class Transaction extends Model
{
    use HasFactory;
    protected $fillable = ['customer_id','service_id','total_price','status','weight'];



    public function service()
    {
        return $this->belongsTo(Service::class);
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public static function total_price($serviceId,$customerId,$qty)
    {
        $service = Service::find($serviceId);
        $customer = Customer::find($customerId);

        $basePrice = $service->price * $qty;
        return $basePrice;
    }
}
