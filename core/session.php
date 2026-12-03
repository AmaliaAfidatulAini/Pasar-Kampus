<?php

function create_session(array $session) {
	session_regenerate_id(true);
	$_SESSION = $session;
}

function destroy_session() {
	if (ini_get('session.use_cookies')) {
		$params = session_get_cookie_params();
		setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
	}
	$_SESSION = [];
	session_destroy();
}

function get_session(bool $guard = true) {
	if (session_status() !== PHP_SESSION_ACTIVE) {
		session_start();
	}

	$session = $_SESSION ?: null;

	if ($guard && is_array($session)) {
		session_require_profile($session);
	}

	return $session;
}

/**
 * Non-admin accounts without a profile are sent to onboarding. /my and its POST
 * endpoint are exempt, otherwise the redirect would loop. Suspended and banned
 * accounts are left to session_include(), which ends their session with a flash.
 */
function session_require_profile(array $session): void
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
		$profiled[$userId] = fetch(executeQuery(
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
function login_redirect_url(string $target = '/login', ?string $returnTo = null): string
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

function session_include(string $redirect = '/login', int $response_code = 302) {
	$session = get_session();

	if (!is_array($session)) {
		redirect(login_redirect_url($redirect), $response_code);
		return;
	}

	if (in_array($session['account_status'] ?? 'Aktif', ['Suspend', 'Banned'], true)) {
		$status = $session['account_status'];
		destroy_session();
		flash('error', "Akses ditolak. Akun Anda sedang dalam status {$status}.");
		redirect('/login', 302);
		return;
	}

	return $session;
}

function session_exclude(string $redirect = '/', int $response_code = 302) {
	$session = get_session();

	if (is_array($session)) {
		redirect($redirect, $response_code);
		return;
	}

	return $session;
}

function role_include(array|string $list, string $redirect = '/403', int $response_code = 403) {
	$session = session_include();

	if (!in_array($session['role'] ?? null, (array) $list, true)) {
		redirect(login_redirect_url($redirect), $response_code);
	}
}

function role_exclude(array $list, string $redirect = '/403', int $response_code = 403) {
	$session = session_include();

	if (in_array($session['role'] ?? null, $list, true)) {
		redirect($redirect, $response_code);
	}
}