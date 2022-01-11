<?php

    /**
     * Created by Reliese Model.
     */

    namespace App\Models\Bsa\Move\GpsBsa\Public;

    use Carbon\Carbon;
    use Illuminate\Database\Eloquent\Collection;
    use Illuminate\Database\Eloquent\Model;
    use Illuminate\Database\Eloquent\SoftDeletes;

    /**
     * Class DevicesIconModel
     *
     * @property int                 $id
     * @property string              $name
     * @property string|null         $type
     * @property string|null         $width
     * @property string|null         $heigth
     * @property string|null         $path
     * @property Carbon|null         $created_at
     * @property Carbon|null         $updated_at
     * @property string|null         $deleted_at
     *
     * @property Collection|Device[] $devices
     *
     * @package App\Models\Bsa\Move\GpsBsa\Public
     */
    class DevicesIconModel extends Model
    {
        use SoftDeletes;

        protected $connection = 'pgsql_bsa_move_gps_bsa';
        protected $table      = 'devices_icons';

        protected $fillable = [
            'name',
            'type',
            'width',
            'heigth',
            'path',
        ];

        public function devices()
        {
            return $this->hasMany(Device::class, 'devices_icons_id');
        }
    }
