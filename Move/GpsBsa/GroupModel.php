<?php

namespace App\Models\Bsa\Move\GpsBsa;

use App\Models\Bsa\Move\GpsBsa\Base\GroupModel as BaseGroupModel;

class GroupModel extends BaseGroupModel
{
	protected $fillable = [
		'name',
		'description'
	];
}
