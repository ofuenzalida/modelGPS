<?php

    /**
     * Created by Reliese Model.
     */

    namespace App\Models\Bsa\Tracking\Web;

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
     * @package App\Models\Bsa\Tracking\Web
     */
    class CommandScheduleDeviceModel extends Model
    {
        protected $connection = 'mysql_tracking_web';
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
            return $this->belongsTo(CommandSchedule::class);
        }

        public function device()
        {
            return $this->belongsTo(Device::class);
        }
    }
