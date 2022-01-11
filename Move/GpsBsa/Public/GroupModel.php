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
     * Class GroupModel
     *
     * @property int               $id
     * @property string|null       $name
     * @property string|null       $description
     * @property Carbon|null       $created_at
     * @property Carbon|null       $updated_at
     * @property string|null       $deleted_at
     *
     * @property Collection|User[] $users
     *
     * @package App\Models\Bsa\Move\GpsBsa\Public
     */
    class GroupModel extends Model
    {
        use SoftDeletes;

        protected $connection = 'pgsql_bsa_move_gps_bsa';
        protected $table      = 'groups';

        protected $fillable = [
            'name',
            'description',
        ];

        public function users()
        {
            return $this->belongsToMany(User::class, 'groups_has_users', 'groups_id', 'users_id')
                        ->withPivot('id');
        }
    }
