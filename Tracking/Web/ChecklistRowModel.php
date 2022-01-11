<?php

    /**
     * Created by Reliese Model.
     */

    namespace App\Models\Bsa\Tracking\Web;

    use Carbon\Carbon;
    use Illuminate\Database\Eloquent\Model;

    /**
     * Class ChecklistRowModel
     *
     * @property int                       $id
     * @property int                       $checklist_id
     * @property int|null                  $template_row_id
     * @property string                    $activity
     * @property bool                      $completed
     * @property string|null               $photo_path
     * @property Carbon|null               $time_completed
     *
     * @property Checklist                 $checklist
     * @property ChecklistTemplateRow|null $checklist_template_row
     * @property ChecklistRowHistory       $checklist_row_history
     *
     * @package App\Models\Bsa\Tracking\Web
     */
    class ChecklistRowModel extends Model
    {
        protected $connection = 'mysql_tracking_web';
        protected $table      = 'checklist_row';
        public    $timestamps = FALSE;

        protected $casts = [
            'checklist_id'    => 'int',
            'template_row_id' => 'int',
            'completed'       => 'bool',
        ];

        protected $dates = [
            'time_completed',
        ];

        protected $fillable = [
            'checklist_id',
            'template_row_id',
            'activity',
            'completed',
            'photo_path',
            'time_completed',
        ];

        public function checklist()
        {
            return $this->belongsTo(Checklist::class);
        }

        public function checklist_template_row()
        {
            return $this->belongsTo(ChecklistTemplateRow::class, 'template_row_id');
        }

        public function checklist_row_history()
        {
            return $this->hasOne(ChecklistRowHistory::class);
        }
    }
