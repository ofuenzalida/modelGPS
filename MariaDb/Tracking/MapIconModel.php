<?php

    namespace App\Models\Bsa\MariaDb\Tracking;

    use Illuminate\Database\Eloquent\Collection;
    use Illuminate\Database\Eloquent\Model;

    /**
     * Class MapIconModel
     *
     * @property int               $id
     * @property string            $path
     * @property float             $width
     * @property float             $height
     *
     * @property Collection|User[] $users
     *
     * @package App\Models\Bsa\MariaDb\Tracking
     */
    class MapIconModel extends Model
    {
        protected $connection = 'mysql_bsa_tracking';
        protected $table      = 'map_icons';
        public    $timestamps = FALSE;

        protected $casts = [
            'width'  => 'float',
            'height' => 'float',
        ];

        protected $fillable = [
            'path',
            'width',
            'height',
        ];

        public function users()
        {
            return $this->belongsToMany(UserModel::class, 'user_map_icons')
                        ->withPivot('id', 'active', 'name', 'description', 'coordinates')
                        ->withTimestamps();
        }
    }
