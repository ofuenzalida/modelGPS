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
     * Class SimcardModel
     *
     * @property int                         $id
     * @property string|null                 $serie
     * @property int|null                    $phone
     * @property string|null                 $pin
     * @property string|null                 $puk
     * @property string|null                 $sku
     * @property string|null                 $type
     * @property int|null                    $devices_id
     * @property int                         $company_phone_id
     * @property Carbon|null                 $created_at
     * @property Carbon|null                 $updated_at
     * @property string|null                 $deleted_at
     * @property string|null                 $imei
     *
     * @property Device|null                 $device
     * @property CompanyPhone                $company_phone
     * @property Collection|SimcardHistory[] $simcard_histories
     *
     * @package App\Models\Bsa\Move\GpsBsa\Public
     */
    class SimcardModel extends Model
    {
        use SoftDeletes;

        protected $connection = 'pgsql_bsa_move_gps_bsa';
        protected $table      = 'simcard';

        protected $casts = [
            'phone'            => 'int',
            'devices_id'       => 'int',
            'company_phone_id' => 'int',
        ];

        protected $fillable = [
            'serie',
            'phone',
            'pin',
            'puk',
            'sku',
            'type',
            'devices_id',
            'company_phone_id',
            'imei',
        ];

        public function device()
        {
            return $this->belongsTo(Device::class, 'devices_id');
        }

        public function company_phone()
        {
            return $this->belongsTo(CompanyPhone::class);
        }

        public function simcard_histories()
        {
            return $this->hasMany(SimcardHistory::class);
        }
    }
