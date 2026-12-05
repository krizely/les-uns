<?php
/**
 * Title: Page Adhésion
 * Slug: les-uns/page-adhesion
 * Categories: les-uns
 * Post Types: page
 */
echo lesuns_p( 'L\'inscription et le paiement de la cotisation se font en ligne sur HelloAsso, en quelques minutes.' );
echo lesuns_h( 3, 'L\'adhésion donne accès à' );
?>
<!-- wp:list -->
<ul class="wp-block-list"><!-- wp:list-item -->
<li>tous les entraînements trail encadrés</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>les sorties vélo VTT et gravel</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>le yoga, le renfo et la PPG</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>les sorties rando-course en montagne et le week-end montagne</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>les courses club, la boutique, les commandes groupées et le blog des membres</li>
<!-- /wp:list-item --></ul>
<!-- /wp:list -->
<?php
echo lesuns_h( 2, 'Saison 2026–2027' );
echo lesuns_p( 'Cotisation : ' . lesuns_todo() . '<br>Documents demandés (certificat médical ou questionnaire de santé) : ' . lesuns_todo() );
echo lesuns_p( '<strong>Formulaire HelloAsso :</strong> ' . lesuns_todo( 'à coller ici (bloc HTML personnalisé avec le code d\'intégration HelloAsso)' ) );
echo lesuns_p( 'Une question avant de vous lancer ? Venez essayer un entraînement : ' . lesuns_todo( 'conditions à compléter' ) );
