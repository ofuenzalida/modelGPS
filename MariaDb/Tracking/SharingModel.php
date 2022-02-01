<?php

    namespace App\Models\Bsa\MariaDb\Tracking;

    use Carbon\Carbon;
    use Illuminate\Database\Eloquent\Collection;
    use Illuminate\Database\Eloquent\Model;

    /**
     * Class SharingModel
     *
     * @property int                 $id
     * @property int                 $user_id
     * @property string|null         $name
     * @property string              $hash
     * @property Carbon|null         $expiration_date
     * @property bool|null           $active
     * @property Carbon              $created_at
     * @property Carbon              $updated_at
     * @property bool                $delete_after_expiration
     *
     * @property User                $user
     * @property Collection|Device[] $devices
     *
     * @package App\Models\Bsa\MariaDb\Tracking
     */
    class SharingModel extends Model
    {
        protected $connection = 'mysql_bsa_tracking';
        protected $table      = 'sharing';

        protected $casts = [
            'user_id'                 => 'int',
            'active'                  => 'bool',
            'delete_after_expiration' => 'bool',
        ];

        protected $dates = [
            'expiration_date',
        ];

        protected $fillable = [
            'user_id',
            'name',
            'hash',
            'expiration_date',
            'active',
            'delete_after_expiration',
        ];

        public function user()
        {
            return $this->belongsTo(UserModel::class);
        }

        public function devices()
        {
            return $this->belongsToMany(DeviceModel::class, 'sharing_device_pivot')
                        ->withPivot('user_id', 'expiration_date', 'active');
        }
    }
