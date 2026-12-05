<?php
/**
 * Title: Page Espace membres
 * Slug: les-uns/page-espace-membres
 * Categories: les-uns
 * Post Types: page
 */
echo "<!-- wp:group {\"className\":\"public-seulement\",\"layout\":{\"type\":\"constrained\"}} -->\n<div class=\"wp-block-group public-seulement\">"
	. lesuns_p( 'Le calendrier des activités, la boutique du club, les commandes groupées Nutripure et la plupart des récits du blog sont réservés aux adhérents.' )
	. lesuns_p( 'Votre compte vous est envoyé par le club après votre adhésion.' )
	. lesuns_boutons( array( array( 'Se connecter', esc_url( wp_login_url( home_url( '/espace-membres/' ) ) ), true ), array( 'Adhérer au club', lesuns_url( 'adhesion' ), false ) ) )
	. "</div>\n<!-- /wp:group -->\n";
echo "<!-- wp:group {\"className\":\"reserve-membres\",\"layout\":{\"type\":\"constrained\"}} -->\n<div class=\"wp-block-group reserve-membres\">"
	. lesuns_p( 'Bienvenue dans l\'espace membres !' )
	. lesuns_boutons( array( array( 'Calendrier', lesuns_url( 'calendrier' ), true ), array( 'Blog', lesuns_url( 'blog' ), false ), array( 'Boutique', lesuns_url( 'boutique' ), false ), array( 'Nutripure', lesuns_url( 'nutripure' ), false ) ) )
	. lesuns_h( 2, 'Prochainement' )
	. "<!-- wp:shortcode -->\n[lesuns_prochainement nb=\"5\"]\n<!-- /wp:shortcode -->\n"
	. "</div>\n<!-- /wp:group -->\n";
