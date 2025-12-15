<?php
// app/Models/Customer.php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'phone',
        'address',
        'block',
        'street',
        'barangay',
        'city',
        'province',
        'zip_code',
        'is_regular',
    ];
    
    /**
     * The accessors to append to the model's array form.
     *
     * @var array
     */
    protected $appends = ['full_address'];

    /**
     * Get orders for this customer
     */
    public function orders()
    {
        return $this->hasMany(Order::class);
    }
    
    /**
     * Get the full formatted address
     */
    public function getFullAddressAttribute()
    {
        $parts = [];
        
        if ($this->block) {
            $parts[] = $this->block;
        }
        if ($this->street) {
            $parts[] = $this->street;
        }
        if ($this->barangay) {
            $parts[] = $this->barangay;
        }
        if ($this->city) {
            $parts[] = $this->city;
        }
        if ($this->province) {
            $parts[] = $this->province;
        }
        if ($this->zip_code) {
            $parts[] = $this->zip_code;
        }
        
        $address = implode(', ', $parts);
        
        if ($this->address) {
            $address .= ($address ? ' - ' : '') . $this->address;
        }
        
        return $address ?: ($this->address ?? 'No address provided');
    }
}