<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProposalAnnualEquity extends Model
{
    use HasFactory;
    
    protected $fillable = ['user_id',
                        'profile_id',
                        'report_id',
                        'PaidUpLocal',
                        'PaidUpForeignKyat',
                        'PaidUpForeignUS',
                        'MachineLocal',
                        'MachineForeignKyat',
                        'MachineForeignUS',
                        'MaterialLocal',
                        'MaterialForeignKyat',
                        'MaterialForeignUS',
                        'VehicleLocal',
                        'VehicleForeignKyat',
                        'VehicleForeignUS',
                        'LandLocal',
                        'LandForeignKyat',
                        'LandForeignUS',
                        'BuildingLocal',
                        'BuildingForeignKyat',
                        'BuildingForeignUS',
                        'FurnitureLocal',
                        'FurnitureForeignKyat',
                        'FurnitureForeignUS',
                        'ShareLocal',
                        'ShareForeignKyat',
                        'ShareForeignUS',
                        'TechnologyLocal',
                        'TechnologyForeignKyat',
                        'TechnologyForeignUS',
                        'OthersLocal',
                        'OthersForeignKyat',
                        'OthersForeignUS',
                        'TotalLocal',
                        'TotalForeignKyat',
                        'TotalForeignUS',
                        'TotalAmount'];
}
