<?php
/**
 * Title: Bandeau d'accueil (photo des Pyrénées)
 * Slug: les-uns/bandeau-accueil
 * Categories: les-uns, banner
 * Description: Photo panoramique avec le titre, le texte et les boutons par-dessus.
 */
$lesuns_img = esc_url( get_theme_file_uri( 'assets/images/pano.jpg' ) );
?>
<!-- wp:cover {"url":"<?php echo $lesuns_img; ?>","alt":"Les Pyrénées enneigées vues depuis les coteaux de Balma, près de L'Union","dimRatio":100,"overlayColor":"fond","isUserOverlayColor":true,"focalPoint":{"x":0.5,"y":1},"minHeight":440,"contentPosition":"top left","align":"full","className":"lesuns-hero","style":{"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|50"}}},"layout":{"type":"constrained","contentSize":"1240px"}} -->
<div class="wp-block-cover alignfull has-custom-content-position is-position-top-left lesuns-hero" style="padding-top:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--50);min-height:440px"><span aria-hidden="true" class="wp-block-cover__background has-fond-background-color has-background-dim-100 has-background-dim"></span><img class="wp-block-cover__image-background" alt="Les Pyrénées enneigées vues depuis les coteaux de Balma, près de L'Union" src="<?php echo $lesuns_img; ?>" style="object-position:50% 100%" data-object-fit="cover" data-object-position="50% 100%"/><div class="wp-block-cover__inner-container"><!-- wp:group {"style":{"spacing":{"blockGap":"1rem"}},"layout":{"type":"constrained","contentSize":"560px","justifyContent":"left"}} -->
<div class="wp-block-group"><!-- wp:heading {"level":1} -->
<h1 class="wp-block-heading">Club de trail et de sport outdoor à L'Union</h1>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>LES UNS, c'est l'Union Nature Sport : des entraînements pour préparer vos trails, et autour, du vélo, du yoga, du renfo, de la montagne et des courses entre membres.</p>
<!-- /wp:paragraph -->

<?php
echo lesuns_boutons( array(
	array( 'Adhérer au club', lesuns_url( 'adhesion' ), true, 'public-seulement' ),
	array( 'Découvrir les activités', lesuns_url( 'activites' ), false, 'public-seulement' ),
	array( 'Voir le calendrier', lesuns_url( 'calendrier' ), true, 'reserve-membres' ),
	array( 'Lire le blog', lesuns_url( 'blog' ), false, 'reserve-membres' ),
) );
?></div>
<!-- /wp:group --></div></div>
<!-- /wp:cover -->
