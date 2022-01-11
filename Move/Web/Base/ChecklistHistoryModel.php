<?php

    /**
     * Created by Reliese Model.
     */

    namespace App\Models\Bsa\Move\Web\Base;

    use App\Models\Bsa\Move\Web\Checklist;
    use App\Models\Bsa\Move\Web\ChecklistRowHistory;
    use App\Models\Bsa\Move\Web\ChecklistTemplate;
    use App\Models\Bsa\Move\Web\DeviceService;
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
     * @package App\Models\Bsa\Move\Web\Base
     */
    class ChecklistHistoryModel extends Model
    {
        protected $connection = 'mysql_bsa_move_web';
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

        public function checklist()
        {
            return $this->belongsTo(Checklist::class);
        }

        public function device_service()
        {
            return $this->belongsTo(DeviceService::class, 'service_id');
        }

        public function checklist_template()
        {
            return $this->belongsTo(ChecklistTemplate::class, 'template_id');
        }

        public function checklist_row_history()
        {
            return $this->hasOne(ChecklistRowHistory::class);
        }
    }
