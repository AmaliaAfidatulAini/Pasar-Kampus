<?php

class Session
{
	public static function create(array $session): void
	{
		session_regenerate_id(true);
		$_SESSION = $session;
	}

	public static function destroy(): void
	{
		if (ini_get('session.use_cookies')) {
			$params = session_get_cookie_params();
			setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
		}
		$_SESSION = [];
		session_destroy();
	}

	public static function get(bool $guard = true)
	{
		if (session_status() !== PHP_SESSION_ACTIVE) {
			session_start();
		}

		$session = $_SESSION ?: null;

		if ($guard && is_array($session)) {
			self::require_profile($session);
		}

		return $session;
	}

	/**
	 * Non-admin accounts without a profile are sent to onboarding. /my and its POST
	 * endpoint are exempt, otherwise the redirect would loop. Suspended and banned
	 * accounts are left to is_auth(), which ends their session with a flash.
	 */
	private static function require_profile(array $session): void
	{
		if ((int) ($session['user_id'] ?? 0) < 1) {
			return;
		}
		if (($session['role'] ?? '') === 'admin') {
			return;
		}
		if (($session['account_status'] ?? 'Aktif') !== 'Aktif') {
			return;
		}

		$path = current_request_path();
		if ($path === '/my' || str_starts_with($path, '/my/')) {
			return;
		}

		static $profiled = [];
		$userId = (int) $session['user_id'];

		if (!isset($profiled[$userId])) {
			$profiled[$userId] = DB::fetch(DB::query(
				'SELECT 1 FROM user_profiles WHERE user_id = ? LIMIT 1',
				[$userId]
			)) !== false;
		}

		if (!$profiled[$userId]) {
			redirect('/my', 302);
		}
	}

	/**
	 * Login URL for an unauthenticated bounce. Carries the current request (or
	 * pending form redirect / custom return path) as `?redirect=` so login can
	 * return the visitor to where they were going.
	 */
	public static function auth_redirect(string $target = '/login', ?string $returnTo = null): string
	{
		if ($target !== '/login') {
			return $target;
		}

		$postRedirect = redirect_target($_POST['redirect'] ?? '');
		$current = $returnTo !== null && redirect_target($returnTo) !== ''
			? redirect_target($returnTo)
			: ($postRedirect !== '' ? $postRedirect : current_request_path());

		if ($current === '' || $current === '/' || redirect_target($current) === '') {
			return $target;
		}

		return '/login?redirect=' . rawurlencode($current);
	}

	/**
	 * A logged-out visitor still owns a $_SESSION: the user header stamps
	 * expiry_sweep_at and flash() queues messages, so auth is the presence of an
	 * identity, not a non-empty session array. Login writes the users row, so a real
	 * session always carries user_id.
	 */
	private static function has_identity(mixed $session): bool
	{
		return is_array($session) && (int) ($session['user_id'] ?? 0) > 0;
	}

	/**
	 * A blocked account's flash must survive the redirect to /login, so the
	 * session is kept and only the identity keys are dropped — destroy() would
	 * wipe the flash queue with the session store.
	 */
	private static function drop_identity(): void
	{
		unset($_SESSION['user_id'], $_SESSION['role'], $_SESSION['account_status']);
	}

	public static function is_auth(string $redirect = '/login', int $response_code = 302)
	{
		$session = self::get();

		if (!self::has_identity($session)) {
			redirect(self::auth_redirect($redirect), $response_code);
			return;
		}

		$user = DB::fetch(DB::query(
			"SELECT user_id, account_status, updated_at, notes FROM users
			 WHERE user_id = ? AND (deleted_at IS FALSE OR deleted_at IS NULL)",
			[(int) $session['user_id']]
		));

		if (!$user) {
			flash('error', 'Sesi berakhir. Akun tidak ditemukan.');
			self::drop_identity();
			redirect('/login', 302);
			return;
		}

		$status = release_expired_suspend($user);
		if ($status === 'Banned') {
			flash('error', "Akses ditolak. Akun Anda sedang dalam status Banned.");
			self::drop_identity();
			redirect('/login', 302);
			return;
		}
		if ($status === 'Suspend') {
			flash('error', suspend_block_message($user));
			self::drop_identity();
			redirect('/login', 302);
			return;
		}

		// Reaktivasi (atau status sudah Aktif): sinkronkan sesi supaya require_profile()
		// (membaca $session['account_status']) menilai dengan status segar.
		if (($session['account_status'] ?? '') !== 'Aktif') {
			$_SESSION['account_status'] = 'Aktif';
		}
		$session['account_status'] = 'Aktif';
		return $session;
	}

	public static function is_guest(string $redirect = '/', int $response_code = 302)
	{
		$session = self::get();

		if (self::has_identity($session)) {
			redirect($redirect, $response_code);
			return;
		}

		return $session;
	}

	public static function role_include(array|string $list, string $redirect = '/403', int $response_code = 403): void
	{
		$session = self::is_auth();

		if (!in_array($session['role'] ?? null, (array) $list, true)) {
			redirect(self::auth_redirect($redirect), $response_code);
		}
	}

	public static function role_exclude(array $list, string $redirect = '/403', int $response_code = 403): void
	{
		$session = self::is_auth();

		if (in_array($session['role'] ?? null, $list, true)) {
			redirect($redirect, $response_code);
		}
	}
}
