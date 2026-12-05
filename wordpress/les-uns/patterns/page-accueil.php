<?php
/**
 * Title: Page d'accueil complète
 * Slug: les-uns/page-accueil
 * Categories: les-uns
 * Post Types: page
 */
?>
<!-- wp:pattern {"slug":"les-uns/bandeau-accueil"} /-->
<?php
echo lesuns_section( "<!-- wp:group {\"align\":\"wide\",\"style\":{\"spacing\":{\"margin\":{\"bottom\":\"1rem\"}}},\"layout\":{\"type\":\"flex\",\"justifyContent\":\"space-between\"}} -->\n<div class=\"wp-block-group alignwide\" style=\"margin-bottom:1rem\">" . lesuns_h( 2, 'Nos activités' ) . lesuns_p( '<a href="' . lesuns_url( 'activites' ) . '">Tout voir</a>' ) . "</div>\n<!-- /wp:group -->\n" . lesuns_grille_activites( 4 ) );
?>
<!-- wp:pattern {"slug":"les-uns/rejoindre"} /-->
