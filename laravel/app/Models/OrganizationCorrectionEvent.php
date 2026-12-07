<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrganizationCorrectionEvent extends Model
{
	public const ACTION_CORRECTED = 'corrected';

	public const UPDATED_AT = null;

	protected $fillable = [
		'app_user_id',
		'action',
		'actor_app_user_id',
		'ip_address',
		'user_agent',
	];

	protected $casts = [
		'created_at' => 'datetime',
	];

	public function appUser(): BelongsTo
	{
		return $this->belongsTo(AppUser::class)->withTrashed();
	}

	public function actor(): BelongsTo
	{
		return $this->belongsTo(AppUser::class, 'actor_app_user_id')->withTrashed();
	}

	public function actionLabel(): string
	{
		return match ($this->action) {
			self::ACTION_CORRECTED => '所属を訂正',
			default => $this->action,
		};
	}
}
