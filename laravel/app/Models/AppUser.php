<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

class AppUser extends Authenticatable
{
	use HasFactory, Notifiable, SoftDeletes;

	public const ROLE_USER = 'user';
	public const ROLE_ADMIN = 'admin';

	protected $table = 'app_users';

	protected $fillable = [
		'cognito_sub',
		'name',
		'email',
		'ja_name',
		'organization',
	];

	protected $hidden = [
	];

	protected $attributes = [
		'role' => self::ROLE_USER,
	];

	protected $casts = [
		'admin_granted_at' => 'datetime',
	];

	/**
	 * Cognito で認証するため、Laravel 側には remember token を持たない。
	 */
	public function getRememberTokenName()
	{
		return '';
	}

	public function isAdmin(): bool
	{
		return $this->role === self::ROLE_ADMIN;
	}

	public function hasOrganization(): bool
	{
		return $this->organization !== null && $this->organization !== '';
	}

	/**
	 * アプリユーザーが所有する農場とのリレーション
	 */
	public function farms(): HasMany
	{
		return $this->hasMany(Farm::class);
	}

	/**
	 * このユーザーが所有する圃場の測定。共有先としての圃場は含まない。
	 */
	public function ownedUploads(): HasManyThrough
	{
		return $this->hasManyThrough(Upload::class, Farm::class);
	}

	/**
	 * 管理者権限の変更履歴
	 */
	public function adminRoleEvents(): HasMany
	{
		return $this->hasMany(AdminRoleEvent::class)->latest('created_at')->latest('id');
	}

	/**
	 * 管理者が所属を訂正した履歴。権限の履歴とは別テーブル。
	 */
	public function organizationCorrectionEvents(): HasMany
	{
		return $this->hasMany(OrganizationCorrectionEvent::class)->latest('created_at')->latest('id');
	}
}
