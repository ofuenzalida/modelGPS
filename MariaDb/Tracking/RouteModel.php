<?php

    namespace App\Models\Bsa\MariaDb\Tracking;

    use Carbon\Carbon;
    use Illuminate\Database\Eloquent\Model;

    /**
     * Class RouteModel
     *
     * @property int             $id
     * @property int|null        $user_id
     * @property bool            $active
     * @property string          $name
     * @property string          $coordinates
     * @property linestring|null $polyline
     * @property string          $color
     * @property Carbon          $created_at
     * @property Carbon          $updated_at
     *
     * @property User|null       $user
     *
     * @package App\Models\Bsa\MariaDb\Tracking
     */
    class RouteModel extends Model
    {
        protected $connection = 'mysql_bsa_tracking';
        protected $table      = 'routes';

        protected $casts = [
            'user_id'  => 'int',
            'active'   => 'bool',
            'polyline' => 'linestring',
        ];

        protected $fillable = [
            'user_id',
            'active',
            'name',
            'coordinates',
            'polyline',
            'color',
        ];

        public function user()
        {
            return $this->belongsTo(UserModel::class);
        }
    }
