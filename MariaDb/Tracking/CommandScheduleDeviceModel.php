<?php

    namespace App\Models\Bsa\MariaDb\Tracking;

    use Carbon\Carbon;
    use Illuminate\Database\Eloquent\Model;

    /**
     * Class CommandScheduleDeviceModel
     *
     * @property int             $id
     * @property int             $command_schedule_id
     * @property int             $device_id
     * @property Carbon          $created_at
     * @property Carbon          $updated_at
     *
     * @property CommandSchedule $command_schedule
     * @property Device          $device
     *
     * @package App\Models\Bsa\MariaDb\Tracking
     */
    class CommandScheduleDeviceModel extends Model
    {
        protected $connection = 'mysql_bsa_tracking';
        protected $table      = 'command_schedule_device';

        protected $casts = [
            'command_schedule_id' => 'int',
            'device_id'           => 'int',
        ];

        protected $fillable = [
            'command_schedule_id',
            'device_id',
        ];

        public function command_schedule()
        {
            return $this->belongsTo(CommandScheduleModel::class);
        }

        public function device()
        {
            return $this->belongsTo(DeviceModel::class);
        }
    }
