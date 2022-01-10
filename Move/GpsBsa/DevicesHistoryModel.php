<?php

namespace App\Models\Bsa\Move\GpsBsa;

use App\Models\Bsa\Move\GpsBsa\Base\DevicesHistoryModel as BaseDevicesHistoryModel;

class DevicesHistoryModel extends BaseDevicesHistoryModel
{
	protected $fillable = [
		'id_device',
		'imei',
		'fracttal_send_hours',
		'fracttal_send_kms',
		'is_active_tg20_command',
		'purchase_lot',
		'observations',
		'devices_id',
		'vehicles_id',
		'devices_icons_id',
		'description',
		'serial',
		'firmware',
		'sensor_unload'
	];
}
