<?php

    namespace App\Models\Bsa\Move\Web;

    use App\Models\Bsa\Move\Web\Base\TaskModel as BaseTaskModel;

    class TaskModel extends BaseTaskModel
    {
        protected $fillable = [
            'device_id',
            'user_id',
            'title',
            'comment',
            'priority',
            'status',
            'invoice_number',
            'pickup_address',
            'pickup_address_lat',
            'pickup_address_lng',
            'pickup_time_from',
            'pickup_time_to',
            'delivery_address',
            'delivery_address_lat',
            'delivery_address_lng',
            'delivery_time_from',
            'delivery_time_to',
        ];
    }
