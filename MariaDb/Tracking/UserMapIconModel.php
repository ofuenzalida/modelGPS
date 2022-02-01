<?php

    namespace App\Models\Bsa\MariaDb\Tracking;

    use Carbon\Carbon;
    use Illuminate\Database\Eloquent\Model;

    /**
     * Class UserMapIconModel
     *
     * @property int     $id
     * @property int     $user_id
     * @property int     $map_icon_id
     * @property bool    $active
     * @property string  $name
     * @property string  $description
     * @property string  $coordinates
     * @property Carbon  $created_at
     * @property Carbon  $updated_at
     *
     * @property MapIcon $map_icon
     * @property User    $user
     *
     * @package App\Models\Bsa\MariaDb\Tracking
     */
    class UserMapIconModel extends Model
    {
        protected $connection = 'mysql_bsa_tracking';
        protected $table      = 'user_map_icons';

        protected $casts = [
            'user_id'     => 'int',
            'map_icon_id' => 'int',
            'active'      => 'bool',
        ];

        protected $fillable = [
            'user_id',
            'map_icon_id',
            'active',
            'name',
            'description',
            'coordinates',
        ];

        public function map_icon()
        {
            return $this->belongsTo(MapIconModel::class);
        }

        public function user()
        {
            return $this->belongsTo(UserModel::class);
        }
    }
