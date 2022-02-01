<?php

    namespace App\Models\Bsa\MariaDb\Tracking;

    use Carbon\Carbon;
    use Illuminate\Database\Eloquent\Model;

    /**
     * Class ChecklistHistoryModel
     *
     * @property int                    $id
     * @property int|null               $template_id
     * @property int|null               $checklist_id
     * @property int|null               $service_id
     * @property string                 $name
     * @property int                    $type
     * @property string|null            $signature
     * @property Carbon|null            $time_completed
     * @property Carbon                 $created_at
     * @property Carbon                 $updated_at
     *
     * @property Checklist|null         $checklist
     * @property DeviceService|null     $device_service
     * @property ChecklistTemplate|null $checklist_template
     * @property ChecklistRowHistory    $checklist_row_history
     *
     * @package App\Models\Bsa\MariaDb\Tracking
     */
    class ChecklistHistoryModel extends Model
    {
        protected $connection = 'mysql_bsa_tracking';
        protected $table      = 'checklist_history';

        protected $casts = [
            'template_id'  => 'int',
            'checklist_id' => 'int',
            'service_id'   => 'int',
            'type'         => 'int',
        ];

        protected $dates = [
            'time_completed',
        ];

        protected $fillable = [
            'template_id',
            'checklist_id',
            'service_id',
            'name',
            'type',
            'signature',
            'time_completed',
        ];

        public function checklist()
        {
            return $this->belongsTo(ChecklistModel::class);
        }

        public function device_service()
        {
            return $this->belongsTo(DeviceServiceModel::class, 'service_id');
        }

        public function checklist_template()
        {
            return $this->belongsTo(ChecklistTemplateModel::class, 'template_id');
        }

        public function checklist_row_history()
        {
            return $this->hasOne(ChecklistRowHistoryModel::class);
        }
    }
