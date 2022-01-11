<?php

namespace App\Models\Bsa\Move\GpsBsa;

use App\Models\Bsa\Move\GpsBsa\Base\CompanyPhoneModel as BaseCompanyPhoneModel;

class CompanyPhoneModel extends BaseCompanyPhoneModel
{
	protected $fillable = [
		'name',
		'description'
	];
}
