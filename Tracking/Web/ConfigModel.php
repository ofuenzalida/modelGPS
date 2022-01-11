<?php

    /**
     * Created by Reliese Model.
     */

    namespace App\Models\Bsa\Tracking\Web;

    use Carbon\Carbon;
    use Illuminate\Database\Eloquent\Model;

    /**
     * Class ConfigModel
     *
     * @property int    $id
     * @property string $title
     * @property string $value
     * @property Carbon $created_at
     * @property Carbon $updated_at
     *
     * @package App\Models\Bsa\Tracking\Web
     */
    class ConfigModel extends Model
    {
        protected $connection = 'mysql_tracking_web';
        protected $table      = 'configs';

        protected $fillable = [
            'title',
            'value',
        ];
    }
