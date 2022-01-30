<?php

    namespace App\Models\Bsa\MariaDb\Tracking;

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
     * @package App\Models\Bsa\MariaDb\Tracking
     */
    class ConfigModel extends Model
    {
        protected $connection = 'mysql_bsa_tracking';
        protected $table      = 'configs';

        protected $fillable = [
            'title',
            'value',
        ];
    }
