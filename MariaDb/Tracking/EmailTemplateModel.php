<?php

    namespace App\Models\Bsa\MariaDb\Tracking;

    use Carbon\Carbon;
    use Illuminate\Database\Eloquent\Model;

    /**
     * Class EmailTemplateModel
     *
     * @property int    $id
     * @property string $name
     * @property string $title
     * @property string $note
     * @property Carbon $created_at
     * @property Carbon $updated_at
     *
     * @package App\Models\Bsa\MariaDb\Tracking
     */
    class EmailTemplateModel extends Model
    {
        protected $connection = 'mysql_bsa_tracking';
        protected $table      = 'email_templates';

        protected $fillable = [
            'name',
            'title',
            'note',
        ];
    }
