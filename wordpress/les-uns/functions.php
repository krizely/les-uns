<?php
/**
 * Thème LES UNS – fonctions.
 *
 * @package les-uns
 */

defined( 'ABSPATH' ) || exit;

/** Feuille de style du thème (site et éditeur). */
add_action( 'wp_enqueue_scripts', function () {
	wp_enqueue_style( 'les-uns', get_stylesheet_uri(), array(), wp_get_theme()->get( 'Version' ) );
} );
add_action( 'after_setup_theme', function () {
	add_theme_support( 'editor-styles' );
	add_editor_style( 'style.css' );
} );

/** Catégorie de compositions du club. */
add_action( 'init', function () {
	register_block_pattern_category( 'les-uns', array( 'label' => 'LES UNS' ) );
} );

/** Lien vers une page du site par son identifiant (slug). */
function lesuns_url( $slug ) {
	return esc_url( home_url( '/' . trim( $slug, '/' ) . ( $slug ? '/' : '' ) ) );
}

/** Mention « à compléter ». */
function lesuns_todo( $txt = 'à compléter' ) {
	return '<span class="a-completer">' . esc_html( $txt ) . '</span>';
}

/** Paragraphe simple. */
function lesuns_p( $html, $attrs = '' ) {
	$a = $attrs ? ' ' . $attrs : '';
	return "<!-- wp:paragraph{$a} -->\n<p>{$html}</p>\n<!-- /wp:paragraph -->\n";
}

/** Paragraphe petit et gris. */
function lesuns_p_gris( $html ) {
	return "<!-- wp:paragraph {\"textColor\":\"gris\",\"fontSize\":\"small\"} -->\n<p class=\"has-gris-color has-text-color has-small-font-size\">{$html}</p>\n<!-- /wp:paragraph -->\n";
}

/** Titre. */
function lesuns_h( $niveau, $txt ) {
	$attr = 2 === $niveau ? '' : ' {"level":' . (int) $niveau . '}';
	return "<!-- wp:heading{$attr} -->\n<h{$niveau} class=\"wp-block-heading\">{$txt}</h{$niveau}>\n<!-- /wp:heading -->\n";
}

/**
 * Boutons. $boutons = [ [libellé, url, plein(bool), classe CSS en plus] ].
 */
function lesuns_boutons( $boutons ) {
	$out = "<!-- wp:buttons -->\n<div class=\"wp-block-buttons\">";
	foreach ( $boutons as $b ) {
		$classes = array();
		if ( empty( $b[2] ) ) {
			$classes[] = 'is-style-outline';
		}
		if ( ! empty( $b[3] ) ) {
			$classes[] = $b[3];
		}
		$attr = $classes ? ' ' . wp_json_encode( array( 'className' => implode( ' ', $classes ) ) ) : '';
		$cls  = $classes ? ' ' . implode( ' ', $classes ) : '';
		$out .= "<!-- wp:button{$attr} -->\n<div class=\"wp-block-button{$cls}\"><a class=\"wp-block-button__link wp-element-button\" href=\"{$b[1]}\">{$b[0]}</a></div>\n<!-- /wp:button -->";
	}
	return $out . "</div>\n<!-- /wp:buttons -->\n";
}

/** Les activités du club. */
function lesuns_activites() {
	return array(
		array( 'Trail', 'Préparation trail', 'Entraînements encadrés pour préparer vos courses : fractionné, côtes, sorties longues, plans adaptés à votre objectif.' ),
		array( 'Vélo', 'Sorties VTT et gravel', 'Sorties en groupe dans les coteaux et chemins autour de L\'Union, plusieurs niveaux.' ),
		array( 'Yoga', 'Yoga', 'Souplesse, respiration et récupération, pour durer dans la saison.' ),
		array( 'Renfo', 'Renforcement musculaire et PPG', 'Préparation physique générale : gainage, proprioception, prévention des blessures.' ),
		array( 'Montagne', 'Rando-course en montagne', 'Sorties à la journée dans les Pyrénées, entre randonnée rapide et trail.' ),
		array( 'Courses', 'Courses club', 'Quelques courses entre membres dans l\'année, pour le plaisir de se retrouver sur une ligne de départ.' ),
		array( 'Week-end', 'Week-end montagne', 'Un week-end par an tous ensemble en montagne : itinéraires, refuge, convivialité.' ),
	);
}

/** Grille d'activités (les $n premières, ou toutes). */
function lesuns_grille_activites( $n = 0 ) {
	$acts = lesuns_activites();
	if ( $n ) {
		$acts = array_slice( $acts, 0, $n );
	}
	$out = "<!-- wp:group {\"align\":\"wide\",\"className\":\"lesuns-grid\",\"layout\":{\"type\":\"grid\",\"minimumColumnWidth\":\"250px\"}} -->\n<div class=\"wp-block-group alignwide lesuns-grid\">";
	foreach ( $acts as $a ) {
		$out .= "<!-- wp:group {\"style\":{\"spacing\":{\"blockGap\":\"0.4rem\"}},\"layout\":{\"type\":\"flow\"}} -->\n<div class=\"wp-block-group\">"
			. lesuns_p_gris( esc_html( $a[0] ) )
			. lesuns_h( 3, esc_html( $a[1] ) )
			. lesuns_p( esc_html( $a[2] ) )
			. "</div>\n<!-- /wp:group -->\n";
	}
	return $out . "</div>\n<!-- /wp:group -->\n";
}

/** Section pleine largeur avec marges verticales. */
function lesuns_section( $contenu, $classe = '' ) {
	$attrs = array(
		'align'  => 'full',
		'style'  => array( 'spacing' => array( 'padding' => array( 'top' => 'var:preset|spacing|50', 'bottom' => 'var:preset|spacing|50' ) ) ),
		'layout' => array( 'type' => 'constrained', 'contentSize' => '1240px' ),
	);
	if ( $classe ) {
		$attrs['className'] = $classe;
	}
	$cls = 'wp-block-group alignfull' . ( $classe ? ' ' . $classe : '' );
	return '<!-- wp:group ' . wp_json_encode( $attrs, JSON_UNESCAPED_SLASHES ) . " -->\n<div class=\"{$cls}\" style=\"padding-top:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--50)\">"
		. $contenu . "</div>\n<!-- /wp:group -->\n";
}
