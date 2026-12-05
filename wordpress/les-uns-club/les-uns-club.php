<?php
/**
 * Plugin Name: LES UNS – Club
 * Description: Espace membres du club (récits réservés aux membres par défaut, pages réservées, menu adapté, calendrier réservé) et mise en place des pages du site.
 * Version: 1.0.0
 * Requires at least: 6.6
 * Requires PHP: 7.4
 * Author: Club LES UNS
 * License: GPL-2.0-or-later
 * Text Domain: les-uns-club
 *
 * @package les-uns-club
 */

defined( 'ABSPATH' ) || exit;

const LESUNS_META = '_lesuns_visibilite'; // « membres » ou « public ».

/* -------------------------------------------------------------------------
 * 1. Qui peut voir quoi
 * ---------------------------------------------------------------------- */

/** Un article ou une page est-il réservé aux membres ? Articles : oui par défaut. Pages : non par défaut. */
function lesuns_est_reserve( $post = null ) {
	$post = get_post( $post );
	if ( ! $post || ! in_array( $post->post_type, array( 'post', 'page' ), true ) ) {
		return false;
	}
	$v = get_post_meta( $post->ID, LESUNS_META, true );
	if ( '' === $v ) {
		$v = ( 'post' === $post->post_type ) ? 'membres' : 'public';
	}
	return 'membres' === $v;
}

/** Le visiteur actuel peut-il voir ce contenu ? Tout utilisateur connecté est considéré comme membre. */
function lesuns_peut_voir( $post = null ) {
	return is_user_logged_in() || ! lesuns_est_reserve( $post );
}

/** Message affiché à la place d'un contenu réservé. */
function lesuns_message_verrou( $post ) {
	$login = wp_login_url( get_permalink( $post ) );
	$adh   = home_url( '/adhesion/' );
	$texte = ( 'post' === $post->post_type ) ? 'Ce récit est réservé aux membres du club.' : 'Cette page est réservée aux membres du club.';
	return '<div class="lesuns-verrou"><span class="lesuns-pastille">Réservé aux membres</span><p>' . esc_html( $texte ) . '</p>'
		. '<div class="wp-block-buttons"><div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="' . esc_url( $login ) . '">Se connecter</a></div>'
		. '<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="' . esc_url( $adh ) . '">Adhérer au club</a></div></div></div>';
}

add_filter(
	'the_content',
	function ( $content ) {
		$post = get_post();
		if ( $post && ! lesuns_peut_voir( $post ) ) {
			return lesuns_message_verrou( $post );
		}
		return $content;
	},
	PHP_INT_MAX
);

add_filter(
	'get_the_excerpt',
	function ( $excerpt, $post = null ) {
		if ( $post && ! lesuns_peut_voir( $post ) ) {
			return 'Récit réservé aux membres du club.';
		}
		return $excerpt;
	},
	PHP_INT_MAX,
	2
);

add_filter(
	'post_class',
	function ( $classes, $class, $post_id ) {
		if ( lesuns_est_reserve( $post_id ) ) {
			$classes[] = 'lesuns-reserve';
		}
		return $classes;
	},
	10,
	3
);

/**
 * N'importe quel bloc peut être réservé : ajoutez la classe CSS « reserve-membres » (visible seulement des membres)
 * ou « public-seulement » (visible seulement des visiteurs) dans Bloc > Avancé > Classe(s) CSS additionnelle(s).
 */
add_filter(
	'render_block',
	function ( $html, $block ) {
		$cls = isset( $block['attrs']['className'] ) ? ' ' . $block['attrs']['className'] . ' ' : '';
		if ( '' === $cls ) {
			return $html;
		}
		$connecte = is_user_logged_in();
		if ( ! $connecte && false !== strpos( $cls, ' reserve-membres ' ) ) {
			return '';
		}
		if ( $connecte && false !== strpos( $cls, ' public-seulement ' ) ) {
			return '';
		}
		return $html;
	},
	10,
	2
);

/** Bouton de connexion du bloc « Connexion/Déconnexion » : « Espace membres ». */
add_filter(
	'loginout',
	function ( $link ) {
		if ( ! is_user_logged_in() ) {
			$link = preg_replace( '#>[^<]*</a>#', '>Espace membres</a>', $link );
		}
		return $link;
	}
);

/** Les membres (abonnés) n'ont pas besoin de l'administration : pas de barre d'admin, retour au site après connexion. */
add_filter(
	'show_admin_bar',
	function ( $show ) {
		return current_user_can( 'edit_posts' ) ? $show : false;
	}
);
add_filter(
	'login_redirect',
	function ( $redirect, $requested, $user ) {
		if ( $user instanceof WP_User && ! $user->has_cap( 'edit_posts' ) && ( '' === $requested || false !== strpos( $requested, 'wp-admin' ) ) ) {
			return home_url( '/espace-membres/' );
		}
		return $redirect;
	},
	10,
	3
);

/* -------------------------------------------------------------------------
 * 2. Réglage « Visibilité » dans l'éditeur
 * ---------------------------------------------------------------------- */

add_action(
	'add_meta_boxes',
	function () {
		foreach ( array( 'post', 'page' ) as $type ) {
			add_meta_box( 'lesuns_visibilite', 'Visibilité (LES UNS)', 'lesuns_boite_visibilite', $type, 'side', 'high' );
		}
	}
);

function lesuns_boite_visibilite( $post ) {
	$v = lesuns_est_reserve( $post ) ? 'membres' : 'public';
	wp_nonce_field( 'lesuns_vis', 'lesuns_vis_nonce' );
	echo '<p><label><input type="radio" name="lesuns_visibilite" value="membres" ' . checked( $v, 'membres', false ) . '> Réservé aux membres</label><br>';
	echo '<label><input type="radio" name="lesuns_visibilite" value="public" ' . checked( $v, 'public', false ) . '> Public (visible par tous)</label></p>';
	echo '<p class="description">' . ( 'post' === $post->post_type ? 'Les récits sont réservés aux membres par défaut.' : 'Les pages sont publiques par défaut.' ) . '</p>';
}

add_action(
	'save_post',
	function ( $post_id ) {
		if ( ! isset( $_POST['lesuns_vis_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['lesuns_vis_nonce'] ) ), 'lesuns_vis' ) ) {
			return;
		}
		if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || ! current_user_can( 'edit_post', $post_id ) ) {
			return;
		}
		$v = ( isset( $_POST['lesuns_visibilite'] ) && 'public' === $_POST['lesuns_visibilite'] ) ? 'public' : 'membres';
		update_post_meta( $post_id, LESUNS_META, $v );
	}
);

/** Colonne « Visibilité » dans les listes d'articles et de pages. */
foreach ( array( 'post', 'page' ) as $lesuns_type ) {
	add_filter(
		"manage_{$lesuns_type}_posts_columns",
		function ( $cols ) {
			$cols['lesuns_vis'] = 'Visibilité';
			return $cols;
		}
	);
	add_action(
		"manage_{$lesuns_type}_posts_custom_column",
		function ( $col, $id ) {
			if ( 'lesuns_vis' === $col ) {
				echo lesuns_est_reserve( $id ) ? 'Membres' : 'Public';
			}
		},
		10,
		2
	);
}

/* -------------------------------------------------------------------------
 * 3. Calendrier (extension The Events Calendar) réservé aux membres
 * ---------------------------------------------------------------------- */

add_action(
	'template_redirect',
	function () {
		if ( is_user_logged_in() || ! function_exists( 'tribe_is_event_query' ) ) {
			return;
		}
		// Les liens d'abonnement (iCal, Outlook) restent utilisables depuis un agenda, qui ne peut pas se connecter.
		if ( isset( $_GET['ical'] ) || isset( $_GET['outlook-ical'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
			return;
		}
		if ( tribe_is_event_query() || is_singular( 'tribe_events' ) || is_post_type_archive( 'tribe_events' ) ) {
			wp_safe_redirect( home_url( '/espace-membres/' ) );
			exit;
		}
	}
);

/** [lesuns_prochainement nb="3"] : prochaines activités du calendrier (membres seulement). */
add_shortcode(
	'lesuns_prochainement',
	function ( $atts ) {
		if ( ! is_user_logged_in() ) {
			return '';
		}
		if ( ! function_exists( 'tribe_get_events' ) ) {
			return '<p>Installez l\'extension « The Events Calendar » pour afficher le calendrier.</p>';
		}
		$atts   = shortcode_atts( array( 'nb' => 3 ), $atts );
		$events = tribe_get_events( array( 'posts_per_page' => (int) $atts['nb'], 'start_date' => 'now' ) );
		if ( ! $events ) {
			return '<p>Aucune activité prévue pour le moment.</p>';
		}
		$out = '<ul class="lesuns-prochainement">';
		foreach ( $events as $e ) {
			$debut = tribe_get_start_date( $e, false, 'U' );
			$lieu  = function_exists( 'tribe_get_venue' ) ? tribe_get_venue( $e ) : '';
			$out  .= '<li><div class="d">' . esc_html( wp_date( 'j', $debut ) ) . '<small>' . esc_html( mb_strtolower( wp_date( 'D M', $debut ) ) ) . '</small></div><div>'
				. '<strong><a href="' . esc_url( get_permalink( $e ) ) . '">' . esc_html( get_the_title( $e ) ) . '</a></strong>'
				. '<div class="m">' . esc_html( tribe_get_start_date( $e, false, 'G\hi' ) . ' – ' . tribe_get_end_date( $e, false, 'G\hi' ) ) . ( $lieu ? ' · ' . esc_html( $lieu ) : '' ) . '</div></div></li>';
		}
		return $out . '</ul>';
	}
);

/* -------------------------------------------------------------------------
 * 4. Mise en place du site (pages, menu, réglages) – sans risque de doublon
 * ---------------------------------------------------------------------- */

/** Contenu d'une composition du thème LES UNS, compositions imbriquées dépliées. */
function lesuns_contenu_composition( $slug ) {
	$reg = WP_Block_Patterns_Registry::get_instance();
	if ( ! $reg->is_registered( $slug ) ) {
		return '<!-- wp:pattern {"slug":"' . esc_attr( $slug ) . '"} /-->';
	}
	$content = $reg->get_registered( $slug )['content'];
	return preg_replace_callback(
		'#<!-- wp:pattern \{"slug":"([^"]+)"\} /-->#',
		function ( $m ) use ( $reg ) {
			return $reg->is_registered( $m[1] ) ? $reg->get_registered( $m[1] )['content'] : $m[0];
		},
		$content
	);
}

function lesuns_installer() {
	$pages = array(
		'accueil'        => array( 'Accueil', 'les-uns/page-accueil', 'public' ),
		'activites'      => array( 'Activités', 'les-uns/page-activites', 'public' ),
		'adhesion'       => array( 'Adhérer au club', 'les-uns/page-adhesion', 'public' ),
		'blog'           => array( 'Blog', '', 'public' ),
		'espace-membres' => array( 'Espace membres', 'les-uns/page-espace-membres', 'public' ),
		'boutique'       => array( 'Boutique du club', 'les-uns/page-boutique', 'membres' ),
		'nutripure'      => array( 'Commande groupée Nutripure', 'les-uns/page-nutripure', 'membres' ),
	);
	$ids   = array();
	foreach ( $pages as $slug => $p ) {
		$existe = get_page_by_path( $slug );
		if ( $existe ) {
			$ids[ $slug ] = $existe->ID;
			continue;
		}
		$ids[ $slug ] = wp_insert_post(
			array(
				'post_type'    => 'page',
				'post_status'  => 'publish',
				'post_title'   => $p[0],
				'post_name'    => $slug,
				'post_content' => $p[1] ? lesuns_contenu_composition( $p[1] ) : '',
			)
		);
		update_post_meta( $ids[ $slug ], LESUNS_META, $p[2] );
	}
	update_option( 'show_on_front', 'page' );
	update_option( 'page_on_front', $ids['accueil'] );
	update_option( 'page_for_posts', $ids['blog'] );

	// Calendrier : adresse /calendrier/ pour The Events Calendar.
	if ( function_exists( 'tribe_update_option' ) ) {
		tribe_update_option( 'eventsSlug', 'calendrier' );
		tribe_update_option( 'singleEventSlug', 'activite' );
	}

	// Menu principal.
	$deja = get_posts( array( 'post_type' => 'wp_navigation', 'name' => 'menu-les-uns', 'post_status' => 'publish', 'numberposts' => 1 ) );
	if ( ! $deja ) {
		$lien = function ( $label, $slug, $classe = '' ) use ( $ids ) {
			$a = array( 'label' => $label );
			if ( isset( $ids[ $slug ] ) ) {
				$a += array( 'type' => 'page', 'id' => (int) $ids[ $slug ], 'url' => get_permalink( $ids[ $slug ] ), 'kind' => 'post-type' );
			} else {
				$a += array( 'url' => home_url( '/' . $slug . '/' ), 'kind' => 'custom' );
			}
			if ( $classe ) {
				$a['className'] = $classe;
			}
			return '<!-- wp:navigation-link ' . wp_json_encode( $a, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . ' /-->';
		};
		$menu = implode(
			"\n",
			array(
				$lien( 'Accueil', 'accueil' ),
				$lien( 'Activités', 'activites' ),
				$lien( 'Calendrier', 'calendrier', 'reserve-membres' ),
				$lien( 'Blog', 'blog' ),
				$lien( 'Boutique', 'boutique', 'reserve-membres' ),
				$lien( 'Nutripure', 'nutripure', 'reserve-membres' ),
				$lien( 'Adhérer', 'adhesion', 'public-seulement' ),
			)
		);
		wp_insert_post( array( 'post_type' => 'wp_navigation', 'post_status' => 'publish', 'post_title' => 'Menu LES UNS', 'post_name' => 'menu-les-uns', 'post_content' => $menu ) );
	}
	flush_rewrite_rules();
}

register_activation_hook( __FILE__, 'lesuns_installer' );

/** Bouton « Mettre en place le site » dans Réglages > LES UNS (au cas où le thème a été activé après l'extension). */
add_action(
	'admin_menu',
	function () {
		add_options_page(
			'LES UNS',
			'LES UNS',
			'manage_options',
			'les-uns',
			function () {
				if ( isset( $_POST['lesuns_installer'] ) && check_admin_referer( 'lesuns_installer' ) ) {
					lesuns_installer();
					echo '<div class="notice notice-success"><p>Pages, menu et réglages en place. Les pages déjà existantes n\'ont pas été modifiées.</p></div>';
				}
				echo '<div class="wrap"><h1>LES UNS</h1><p>Crée les pages du site (Accueil, Activités, Adhérer, Blog, Espace membres, Boutique, Nutripure), le menu et les réglages d\'accueil. Les pages existantes ne sont pas modifiées.</p><form method="post">';
				wp_nonce_field( 'lesuns_installer' );
				echo '<p><button class="button button-primary" name="lesuns_installer" value="1">Mettre en place le site</button></p></form>';
				echo '<h2>Mode d\'emploi</h2><ul style="list-style:disc;padding-left:20px"><li>Un membre = un compte utilisateur WordPress (rôle « Abonné »). Créez-le dans Comptes &gt; Ajouter.</li><li>Les articles sont réservés aux membres par défaut. Pour en rendre un public : encart « Visibilité (LES UNS) » dans l\'éditeur.</li><li>Pour réserver n\'importe quel bloc : classe CSS additionnelle <code>reserve-membres</code> (ou <code>public-seulement</code>).</li><li>Le calendrier (/calendrier/) est réservé aux membres ; les liens d\'abonnement iCal/Outlook restent utilisables depuis un agenda.</li></ul></div>';
			}
		);
	}
);
