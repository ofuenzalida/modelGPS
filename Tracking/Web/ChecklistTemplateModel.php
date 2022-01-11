<?php

    /**
     * Created by Reliese Model.
     */

    namespace App\Models\Bsa\Tracking\Web;

    use Illuminate\Database\Eloquent\Collection;
    use Illuminate\Database\Eloquent\Model;

    /**
     * Class ChecklistTemplateModel
     *
     * @property int                               $id
     * @property string                            $name
     * @property int                               $type
     *
     * @property Collection|Checklist[]            $checklists
     * @property Collection|ChecklistHistory[]     $checklist_histories
     * @property Collection|ChecklistTemplateRow[] $checklist_template_rows
     *
     * @package App\Models\Bsa\Tracking\Web
     */
    class ChecklistTemplateModel extends Model
    {
        protected $connection = 'mysql_tracking_web';
        protected $table      = 'checklist_template';
        public    $timestamps = FALSE;

        protected $casts = [
            'type' => 'int',
        ];

        protected $fillable = [
            'name',
            'type',
        ];

        public function checklists()
        {
            return $this->hasMany(Checklist::class, 'template_id');
        }

        public function checklist_histories()
        {
            return $this->hasMany(ChecklistHistory::class, 'template_id');
        }

        public function checklist_template_rows()
        {
            return $this->hasMany(ChecklistTemplateRow::class, 'template_id');
        }
    }
