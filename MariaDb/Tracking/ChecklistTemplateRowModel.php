<?php

    namespace App\Models\Bsa\MariaDb\Tracking;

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
     * @package App\Models\Bsa\MariaDb\Tracking
     */
    class ChecklistTemplateRowModel extends Model
    {
        protected $connection = 'mysql_bsa_tracking';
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
            return $this->belongsTo(ChecklistTemplateModel::class, 'template_id');
        }

        public function checklist_rows()
        {
            return $this->hasMany(ChecklistRowModel::class, 'template_row_id');
        }

        public function checklist_row_history()
        {
            return $this->hasOne(ChecklistRowHistoryModel::class, 'template_row_id');
        }
    }
