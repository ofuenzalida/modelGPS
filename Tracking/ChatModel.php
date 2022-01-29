<?php

namespace App\Models\Bsa\Tracking;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class ChatModel
 * 
 * @property int $id
 * @property Carbon $created_at
 * @property Carbon $updated_at
 *
 * @package App\Models\Bsa\Tracking
 */
class ChatModel extends Model
{
	protected $connection = 'mysql_bsa_tracking';
	protected $table = 'chats';
}
