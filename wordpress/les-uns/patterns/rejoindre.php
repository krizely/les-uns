<?php
/**
 * Title: Rejoindre le club (visiteurs) et Prochainement (membres)
 * Slug: les-uns/rejoindre
 * Categories: les-uns, call-to-action
 * Description: Les visiteurs voient l'invitation à adhérer, les membres voient les prochaines activités.
 */
$lesuns_public = "<!-- wp:group {\"className\":\"public-seulement\",\"layout\":{\"type\":\"constrained\",\"contentSize\":\"760px\",\"justifyContent\":\"left\"}} -->\n<div class=\"wp-block-group public-seulement\">"
	. lesuns_h( 2, 'Rejoindre le club' )
	. lesuns_p( 'Le calendrier des entraînements et des sorties, la boutique du club et les commandes groupées Nutripure sont réservés aux adhérents.' )
	. lesuns_boutons( array( array( 'Adhérer au club', lesuns_url( 'adhesion' ), true ), array( 'Espace membres', lesuns_url( 'espace-membres' ), false ) ) )
	. "</div>\n<!-- /wp:group -->\n";
$lesuns_membres = "<!-- wp:group {\"className\":\"reserve-membres\",\"layout\":{\"type\":\"constrained\",\"contentSize\":\"760px\",\"justifyContent\":\"left\"}} -->\n<div class=\"wp-block-group reserve-membres\">"
	. lesuns_h( 2, 'Prochainement' )
	. "<!-- wp:shortcode -->\n[lesuns_prochainement nb=\"3\"]\n<!-- /wp:shortcode -->\n"
	. lesuns_p( '<a href="' . lesuns_url( 'calendrier' ) . '">Voir tout le calendrier</a>' )
	. "</div>\n<!-- /wp:group -->\n";
echo lesuns_section( $lesuns_public . $lesuns_membres );
