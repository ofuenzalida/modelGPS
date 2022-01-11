<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models\Bsa\Move\GpsBsa\Base;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class PasswordResetModel
 * 
 * @property string $email
 * @property string $token
 * @property Carbon|null $created_at
 *
 * @package App\Models\Bsa\Move\GpsBsa\Base
 */
class PasswordResetModel extends Model
{
	protected $connection = 'pgsql_bsa_move_gps_bsa';
	protected $table = 'password_resets';
	public $incrementing = false;
	public $timestamps = false;
}
