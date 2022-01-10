<?php

    /**
     * Created by Reliese Model.
     */

    namespace App\Models\Bsa\Move\Web\Base;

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
     * @package App\Models\Bsa\Move\Web\Base
     */
    class ConfigModel extends Model
    {
        protected $connection = 'mysql_bsa_move_web';
        protected $table      = 'configs';
    }
