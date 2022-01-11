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
     * Class CompanyPhoneModel
     *
     * @property int                  $id
     * @property string               $name
     * @property string|null          $description
     * @property Carbon|null          $created_at
     * @property Carbon|null          $updated_at
     * @property string|null          $deleted_at
     *
     * @property Collection|Simcard[] $simcards
     *
     * @package App\Models\Bsa\Move\GpsBsa\Public
     */
    class CompanyPhoneModel extends Model
    {
        use SoftDeletes;

        protected $connection = 'pgsql_bsa_move_gps_bsa';
        protected $table      = 'company_phone';

        protected $fillable = [
            'name',
            'description',
        ];

        public function simcards()
        {
            return $this->hasMany(Simcard::class);
        }
    }
