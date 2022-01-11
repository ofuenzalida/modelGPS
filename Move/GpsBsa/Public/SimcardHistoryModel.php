<?php

    /**
     * Created by Reliese Model.
     */

    namespace App\Models\Bsa\Move\GpsBsa\Public;

    use Carbon\Carbon;
    use Illuminate\Database\Eloquent\Model;
    use Illuminate\Database\Eloquent\SoftDeletes;

    /**
     * Class SimcardHistoryModel
     *
     * @property int         $id
     * @property int         $simcard_id
     * @property string      $description
     * @property string|null $serie
     * @property int|null    $phone
     * @property string|null $pin
     * @property string|null $puk
     * @property string|null $sku
     * @property string|null $type
     * @property int|null    $devices_id
     * @property int         $company_phone_id
     * @property Carbon|null $created_at
     * @property Carbon|null $updated_at
     * @property string|null $deleted_at
     * @property string|null $imei
     *
     * @property Simcard     $simcard
     *
     * @package App\Models\Bsa\Move\GpsBsa\Public
     */
    class SimcardHistoryModel extends Model
    {
        use SoftDeletes;

        protected $connection = 'pgsql_bsa_move_gps_bsa';
        protected $table      = 'simcard_history';

        protected $casts = [
            'simcard_id'       => 'int',
            'phone'            => 'int',
            'devices_id'       => 'int',
            'company_phone_id' => 'int',
        ];

        protected $fillable = [
            'simcard_id',
            'description',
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

        public function simcard()
        {
            return $this->belongsTo(Simcard::class);
        }
    }
