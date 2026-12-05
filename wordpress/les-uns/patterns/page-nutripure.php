<?php
/**
 * Title: Page Commande groupée Nutripure
 * Slug: les-uns/page-nutripure
 * Categories: les-uns
 * Post Types: page
 */
echo lesuns_p( 'Plusieurs fois par an, le club regroupe les commandes de nutrition sportive Nutripure pour profiter de meilleures conditions et livrer tout le monde en une fois.' );
?>
<!-- wp:list {"ordered":true} -->
<ol class="wp-block-list"><!-- wp:list-item -->
<li><strong>Le club ouvre une commande</strong>, annoncée ici et sur les réseaux, avec une date limite.</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><strong>Vous remplissez le formulaire</strong> : produits, quantités, paiement en ligne.</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><strong>Le club passe la commande</strong> groupée à la date limite.</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><strong>Vous récupérez vos produits</strong> à un entraînement, la semaine de la livraison.</li>
<!-- /wp:list-item --></ol>
<!-- /wp:list -->
<?php
echo lesuns_h( 2, 'Commande en cours' );
echo lesuns_p( 'Date limite : ' . lesuns_todo() . '<br>Remise club : ' . lesuns_todo() . '<br>Formulaire de commande : ' . lesuns_todo( 'lien à compléter' ) );
