<?php

    /**
     * Created by Reliese Model.
     */

    namespace App\Models\Bsa\Tracking\Web;

    use Illuminate\Database\Eloquent\Collection;
    use Illuminate\Database\Eloquent\Model;

    /**
     * Class ChecklistTemplateRowModel
     *
     * @property int                       $id
     * @property int                       $template_id
     * @property string                    $activity
     *
     * @property ChecklistTemplate         $checklist_template
     * @property Collection|ChecklistRow[] $checklist_rows
     * @property ChecklistRowHistory       $checklist_row_history
     *
     * @package App\Models\Bsa\Tracking\Web
     */
    class ChecklistTemplateRowModel extends Model
    {
        protected $connection = 'mysql_tracking_web';
        protected $table      = 'checklist_template_row';
        public    $timestamps = FALSE;

        protected $casts = [
            'template_id' => 'int',
        ];

        protected $fillable = [
            'template_id',
            'activity',
        ];

        public function checklist_template()
        {
            return $this->belongsTo(ChecklistTemplate::class, 'template_id');
        }

        public function checklist_rows()
        {
            return $this->hasMany(ChecklistRow::class, 'template_row_id');
        }

        public function checklist_row_history()
        {
            return $this->hasOne(ChecklistRowHistory::class, 'template_row_id');
        }
    }
