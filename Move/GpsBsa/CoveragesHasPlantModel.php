<?php

    /**
     * Created by Reliese Model.
     */

    namespace App\Models\Bsa\Move\GpsBsa;

    use Illuminate\Database\Eloquent\Model;

    /**
     * Class CoveragesHasPlantModel
     *
     * @property int      $plants_id
     * @property int      $coverages_id
     * @property int      $id
     *
     * @property Plant    $plant
     * @property Coverage $coverage
     *
     * @package App\Models\Bsa\Move\GpsBsa\Public
     */
    class CoveragesHasPlantModel extends Model
    {
        protected $connection = 'pgsql_bsa_move_gps_bsa';
        protected $table      = 'coverages_has_plants';
        public    $timestamps = FALSE;

        protected $casts = [
            'plants_id'    => 'int',
            'coverages_id' => 'int',
        ];

        protected $fillable = [
            'plants_id',
            'coverages_id',
        ];

        public function plant()
        {
            return $this->belongsTo(PlantModel::class, 'plants_id');
        }

        public function coverage()
        {
            return $this->belongsTo(CoverageModel::class, 'coverages_id');
        }
    }
