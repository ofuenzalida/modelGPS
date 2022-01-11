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
     * Class AlertTypeMailModel
     *
     * @property int                                    $id
     * @property string|null                            $name
     * @property Carbon|null                            $created_at
     * @property Carbon|null                            $updated_at
     * @property string|null                            $deleted_at
     *
     * @property Collection|ConfigurationDeliveryMail[] $configuration_delivery_mails
     *
     * @package App\Models\Bsa\Move\GpsBsa\Public
     */
    class AlertTypeMailModel extends Model
    {
        use SoftDeletes;

        protected $connection = 'pgsql_bsa_move_gps_bsa';
        protected $table      = 'alert_type_mails';

        protected $fillable = [
            'name',
        ];

        public function configuration_delivery_mails()
        {
            return $this->hasMany(ConfigurationDeliveryMail::class, 'alert_type_mails_id');
        }
    }
