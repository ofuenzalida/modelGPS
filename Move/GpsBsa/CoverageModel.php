<?php

    /**
     * Created by Reliese Model.
     */

    namespace App\Models\Bsa\Move\GpsBsa;

    use Carbon\Carbon;
    use Illuminate\Database\Eloquent\Collection;
    use Illuminate\Database\Eloquent\Model;
    use Illuminate\Database\Eloquent\SoftDeletes;

    /**
     * Class CoverageModel
     *
     * @property int                 $id
     * @property string              $name
     * @property string              $polygon
     * @property string|null         $description
     * @property string              $polygon_color
     * @property string              $polygon_color_border
     * @property string              $polygon_color_tag
     * @property Carbon|null         $created_at
     * @property Carbon|null         $updated_at
     * @property string|null         $deleted_at
     *
     * @property Collection|Ticket[] $tickets
     * @property Collection|Plant[]  $plants
     *
     * @package App\Models\Bsa\Move\GpsBsa\Public
     */
    class CoverageModel extends Model
    {
        use SoftDeletes;

        protected $connection = 'pgsql_bsa_move_gps_bsa';
        protected $table      = 'coverages';

        protected $fillable = [
            'name',
            'polygon',
            'description',
            'polygon_color',
            'polygon_color_border',
            'polygon_color_tag',
        ];

        public function tickets()
        {
            return $this->belongsToMany(TicketModel::class, 'tickets_has_coverages_has_plants', 'coverages_id', 'tickets_id')
                        ->withPivot('id', 'is_coverage', 'deleted_at')
                        ->withTimestamps();
        }

        public function plants()
        {
            return $this->belongsToMany(PlantModel::class, 'coverages_has_plants', 'coverages_id', 'plants_id')
                        ->withPivot('id');
        }
    }
