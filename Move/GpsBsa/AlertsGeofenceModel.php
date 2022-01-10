<?php

namespace App\Models\Bsa\Move\GpsBsa;

use App\Models\Bsa\Move\GpsBsa\Base\AlertsGeofenceModel as BaseAlertsGeofenceModel;

class AlertsGeofenceModel extends BaseAlertsGeofenceModel
{
	protected $fillable = [
		'polygon',
		'polygon_color',
		'polygon_color_border',
		'polygon_color_tag',
		'active',
		'alerts_id'
	];
}
