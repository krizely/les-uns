<?php
/**
 * Title: Page Boutique
 * Slug: les-uns/page-boutique
 * Categories: les-uns
 * Post Types: page
 */
echo lesuns_p( 'Vêtements aux couleurs des UNS, réservés aux membres. Les commandes et le paiement se font sur HelloAsso ; la livraison se fait au club.' );
$lesuns_prod = array( array( 'T-shirt technique du club', 'Coupes homme et femme, du XS au XXL' ), array( 'Sweat à capuche', 'Coton bio, du XS au XXL' ), array( 'Tour de cou', 'Taille unique' ), array( 'Casquette de running', 'Taille réglable' ) );
echo "<!-- wp:group {\"layout\":{\"type\":\"grid\",\"minimumColumnWidth\":\"200px\"}} -->\n<div class=\"wp-block-group\">";
foreach ( $lesuns_prod as $lesuns_p ) {
	echo "<!-- wp:group {\"layout\":{\"type\":\"flow\"}} -->\n<div class=\"wp-block-group\">" . lesuns_h( 3, esc_html( $lesuns_p[0] ) ) . lesuns_p_gris( esc_html( $lesuns_p[1] ) . ' · prix ' . lesuns_todo() ) . "</div>\n<!-- /wp:group -->\n";
}
echo "</div>\n<!-- /wp:group -->\n";
echo lesuns_p( '<strong>Boutique HelloAsso :</strong> ' . lesuns_todo( 'lien ou formulaire à intégrer' ) );
echo lesuns_p_gris( 'Produits proposés à titre d\'exemple, à ajuster selon ce que le club commandera.' );
