<?php
/**
 * Migrate subject and issuer columns from the user table to the openid_connect
 * table.
 *
 * This program is free software; you can redistribute it and/or modify
 * it under the terms of the GNU General Public License as published by
 * the Free Software Foundation; either version 2 of the License, or
 * (at your option) any later version.
 *
 * This program is distributed in the hope that it will be useful,
 * but WITHOUT ANY WARRANTY; without even the implied warranty of
 * MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE. See the
 * GNU General Public License for more details.
 *
 * You should have received a copy of the GNU General Public License along
 * with this program; if not, write to the Free Software Foundation, Inc.,
 * 51 Franklin Street, Fifth Floor, Boston, MA 02110-1301, USA.
 * http://www.gnu.org/copyleft/gpl.html
 *
 * @file
 * @ingroup Maintenance
 */

if ( getenv( 'MW_INSTALL_PATH' ) ) {
	require_once getenv( 'MW_INSTALL_PATH' ) . '/maintenance/Maintenance.php';
} else {
	require_once __DIR__ . '/../../../maintenance/Maintenance.php';
}

/**
 * Maintenance script
 *
 * @ingroup Maintenance
 */
class PopulateOrcidLinks extends Maintenance {

	public function __construct() {
		parent::__construct();
		$this->addDescription( 'Populates ORCID links table' );
		$this->addOption('input', 'Input file (CSV)', true, true, 'i');
		$this->addOption('issuer', 'Issuer (https://sandbox.orcid.org, https://orcig.org)', true, true, 's');
	}

	public function execute() {
		$this->output('Starting..');
		$row = 1;
		$dbw = wfGetDB(DB_MASTER);
		if ( ( $handle = fopen( $this->getOption( 'input' ), "r" ) ) !== FALSE ) {
			while ( ( $data = fgetcsv( $handle, 1000, "," ) ) !== FALSE ) {
				$userName = $data[0];
				$orcid = $data[1];
				$user = User::newFromName( $userName );
				if ( $user->getId() !== 0 ) {
					$this->output("\nFound user '$userName'");
					$this->output("\n\tLinking to '$orcid' ORCID ID");
					$dbw->upsert(
						'openid_connect',
						[
							'oidc_user' => $user->getId(),
							'oidc_subject' => $orcid,
							'oidc_issuer' => $this->getOption( 'issuer' ),
						],
						['oidc_user'],
						[
							'oidc_user' => $user->getId(),
							'oidc_subject' => $orcid,
							'oidc_issuer' => $this->getOption( 'issuer' ),
						],
						__METHOD__
					);
					$this->output("\n\tDone.");
				}

			}
			fclose( $handle );
		}
	}

}

$maintClass = PopulateOrcidLinks::class;
require_once RUN_MAINTENANCE_IF_MAIN;
