<?php

namespace App\Models\Bsa\Move\GpsBsa;

use App\Models\Bsa\Move\GpsBsa\Base\ReportDeliveryMailModel as BaseReportDeliveryMailModel;

class ReportDeliveryMailModel extends BaseReportDeliveryMailModel
{
	protected $fillable = [
		'configuration_delivery_mails_id',
		'send'
	];
}
