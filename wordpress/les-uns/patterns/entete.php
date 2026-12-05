<?php
/**
 * Title: En-tête LES UNS
 * Slug: les-uns/entete
 * Categories: les-uns, header
 * Block Types: core/template-part/header
 * Inserter: no
 */
?>
<!-- wp:group {"align":"full","className":"lesuns-header","style":{"spacing":{"padding":{"top":"10px","bottom":"10px"}},"border":{"bottom":{"color":"var:preset|color|filet","width":"1px"}}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
<div class="wp-block-group alignfull lesuns-header" style="border-bottom-color:var(--wp--preset--color--filet);border-bottom-width:1px;padding-top:10px;padding-bottom:10px"><!-- wp:html -->
<a class="lesuns-brand" href="<?php echo esc_url( home_url( '/' ) ); ?>"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/logo.svg' ) ); ?>" alt="Logo LES UNS" width="64" height="64"><span class="bt"><b>LES UNS</b><small><strong>U</strong>nion <strong>N</strong>ature <strong>S</strong>port · L'Union</small></span></a>
<!-- /wp:html -->

<!-- wp:group {"style":{"spacing":{"blockGap":"1rem"}},"layout":{"type":"flex","flexWrap":"wrap"}} -->
<div class="wp-block-group"><!-- wp:navigation {"overlayMenu":"mobile","layout":{"type":"flex","justifyContent":"right"}} /-->

<!-- wp:loginout {"className":"lesuns-acces"} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
