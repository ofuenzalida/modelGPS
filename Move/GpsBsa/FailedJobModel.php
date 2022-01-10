<?php

namespace App\Models\Bsa\Move\GpsBsa;

use App\Models\Bsa\Move\GpsBsa\Base\FailedJobModel as BaseFailedJobModel;

class FailedJobModel extends BaseFailedJobModel
{
	protected $fillable = [
		'connection',
		'queue',
		'payload',
		'exception',
		'failed_at'
	];
}
