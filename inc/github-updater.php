<?php
/**
 * GitHub Releases updater. No updater plugin is required.
 *
 * Publish a GitHub Release with a tag such as v1.0.1 after updating Version
 * in style.css. The repository must remain public unless authentication is added.
 *
 * @package Hoordad
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'HOORDAD_GITHUB_REPO', 'Hormozdi/hoordad-theme' );

function hoordad_github_latest_release() {
	$cached = get_transient( 'hoordad_github_latest_release' );
	if ( false !== $cached ) {
		return $cached;
	}

	$response = wp_remote_get(
		'https://api.github.com/repos/' . HOORDAD_GITHUB_REPO . '/releases/latest',
		array(
			'timeout' => 8,
			'headers' => array(
				'Accept'     => 'application/vnd.github+json',
				'User-Agent' => 'Hoordad-WordPress-Theme-Updater',
				'X-GitHub-Api-Version' => '2022-11-28',
			),
		)
	);

	if ( is_wp_error( $response ) || 200 !== wp_remote_retrieve_response_code( $response ) ) {
		return false;
	}

	$release = json_decode( wp_remote_retrieve_body( $response ) );
	if ( ! is_object( $release ) || empty( $release->tag_name ) || empty( $release->zipball_url ) || ! empty( $release->draft ) || ! empty( $release->prerelease ) ) {
		return false;
	}

	set_transient( 'hoordad_github_latest_release', $release, 6 * HOUR_IN_SECONDS );
	return $release;
}

function hoordad_theme_update_transient( $transient ) {
	if ( ! is_object( $transient ) || empty( $transient->checked ) ) {
		return $transient;
	}

	$theme_slug = get_stylesheet();
	$theme      = wp_get_theme( $theme_slug );
	$current    = $theme->get( 'Version' );
	$release    = hoordad_github_latest_release();

	if ( ! $release ) {
		return $transient;
	}

	$latest = ltrim( (string) $release->tag_name, "vV" );
	if ( ! $latest || ! version_compare( $latest, $current, '>' ) ) {
		return $transient;
	}

	$transient->response[ $theme_slug ] = array(
		'theme'       => $theme_slug,
		'new_version' => $latest,
		'url'         => 'https://github.com/' . HOORDAD_GITHUB_REPO,
		'package'     => esc_url_raw( $release->zipball_url ),
	);

	return $transient;
}
add_filter( 'pre_set_site_transient_update_themes', 'hoordad_theme_update_transient' );

/**
 * GitHub's source archive includes a versioned top-level directory.
 * Rename it to the currently installed stylesheet directory before install.
 */
function hoordad_theme_github_source_directory( $source, $remote_source, $upgrader, $hook_extra = array() ) {
	if ( empty( $hook_extra['theme'] ) || get_stylesheet() !== $hook_extra['theme'] ) {
		return $source;
	}

	$destination = trailingslashit( $remote_source ) . get_stylesheet();
	if ( untrailingslashit( $source ) === untrailingslashit( $destination ) ) {
		return $source;
	}

	global $wp_filesystem;
	if ( ! $wp_filesystem || ! $wp_filesystem->move( $source, $destination, true ) ) {
		return new WP_Error( 'hoordad_theme_update_directory', 'امکان آماده‌سازی پوشه پوسته برای به‌روزرسانی وجود نداشت.' );
	}

	return trailingslashit( $destination );
}
add_filter( 'upgrader_source_selection', 'hoordad_theme_github_source_directory', 10, 4 );
