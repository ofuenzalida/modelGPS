<?php

    /**
     * Created by Reliese Model.
     */

    namespace App\Models\Bsa\Move\Web\Base;

    use App\Models\Bsa\Move\Web\User;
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
     * @package App\Models\Bsa\Move\Web\Base
     */
    class MapIconModel extends Model
    {
        protected $connection = 'mysql_bsa_move_web';
        protected $table      = 'map_icons';
        public    $timestamps = FALSE;

        protected $casts = [
            'width'  => 'float',
            'height' => 'float',
        ];

        public function users()
        {
            return $this->belongsToMany(User::class, 'user_map_icons')
                        ->withPivot('id', 'active', 'name', 'description', 'coordinates')
                        ->withTimestamps();
        }
    }
