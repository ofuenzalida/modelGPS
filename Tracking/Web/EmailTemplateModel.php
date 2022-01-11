<?php

    /**
     * Created by Reliese Model.
     */

    namespace App\Models\Bsa\Tracking\Web;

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
     * @package App\Models\Bsa\Tracking\Web
     */
    class EmailTemplateModel extends Model
    {
        protected $connection = 'mysql_tracking_web';
        protected $table      = 'email_templates';

        protected $fillable = [
            'name',
            'title',
            'note',
        ];
    }
