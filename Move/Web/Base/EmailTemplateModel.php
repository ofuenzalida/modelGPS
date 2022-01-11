<?php

    /**
     * Created by Reliese Model.
     */

    namespace App\Models\Bsa\Move\Web\Base;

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
     * @package App\Models\Bsa\Move\Web\Base
     */
    class EmailTemplateModel extends Model
    {
        protected $connection = 'mysql_bsa_move_web';
        protected $table      = 'email_templates';
    }
