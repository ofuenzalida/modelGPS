<?php

namespace App\Models\Bsa\MariaDb\Tracking;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class PasswordReminderModel
 * 
 * @property string $email
 * @property string $token
 * @property Carbon $created_at
 *
 * @package App\Models\Bsa\MariaDb\Tracking
 */
class PasswordReminderModel extends Model
{
	protected $connection = 'mysql_bsa_tracking';
	protected $table = 'password_reminders';
	public $incrementing = false;
	public $timestamps = false;

	protected $hidden = [
		'token'
	];

	protected $fillable = [
		'email',
		'token'
	];
}
