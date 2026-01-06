<?php
/**
 * LabkiChameleonSkin - Child Skin Class (Future Use)
 *
 * This file is preserved for future use if a proper child skin is needed.
 * Currently, we use Chameleon directly with custom layout/CSS configured
 * in LocalSettings.php.
 *
 * To use this as a child skin:
 * 1. Load via: wfLoadSkin('LabkiChameleonSkin', '/path/to/skin.json');
 * 2. Set: $wgDefaultSkin = 'labkichameleonskin';
 *
 * @see https://github.com/ProfessionalWiki/chameleon
 */

namespace LabkiChameleonSkin;

use Skins\Chameleon\Chameleon;

class SkinLabkiChameleon extends Chameleon {

	/**
	 * @inheritDoc
	 */
	public function __construct( array $options = [] ) {
		$options = array_merge( [
			'name' => 'labkichameleonskin',
		], $options );

		parent::__construct( $options );
	}

	/**
	 * @inheritDoc
	 */
	public function initPage( \OutputPage $out ) {
		parent::initPage( $out );

		// Add custom modules here if using child skin approach
		// $out->addModuleStyles( [ 'skin.labkichameleonskin.styles' ] );
	}

}
