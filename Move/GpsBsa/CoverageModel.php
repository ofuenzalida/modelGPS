<?php

namespace App\Models\Bsa\Move\GpsBsa;

use App\Models\Bsa\Move\GpsBsa\Base\CoverageModel as BaseCoverageModel;

class CoverageModel extends BaseCoverageModel
{
	protected $fillable = [
		'name',
		'polygon',
		'description',
		'polygon_color',
		'polygon_color_border',
		'polygon_color_tag'
	];
}
