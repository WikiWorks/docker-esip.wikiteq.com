<?php

if ( $wgCommandLineMode ) {
	if ( isset( $_SERVER ) && array_key_exists( 'REQUEST_METHOD', $_SERVER ) ) {
		die( "This script must be run from the command line\n" );
	}
} else if ( empty( $wgNoOutputBuffer ) ) {
	## Compress output if the browser supports it
	if( !ini_get( 'zlib.output_compression' ) ) {
		@ob_start('ob_gzhandler');
	}
}

$wgNoFollowLinks = false;

$wgSitename = "Earth Science Information Partners (ESIP)";
$wgServer = getenv( 'MW_SITE_SERVER' );
$wgScriptPath = "/w";
$wgScriptExtension = ".php";
$wgArticlePath = "/$1";
$wgUsePathInfo = true;
$wgScript = "$wgScriptPath/index.php";

if ( getenv( 'ESIP_TEST_WIKI' ) === 'true' ) {
	// Test wiki
	$wgScriptPath = '/test/w';
	$wgArticlePath = '/test/$1';
	$wgScript = "$wgScriptPath/index.php";
	$wgResourceBasePath = $wgScriptPath;
	$wgSiteNotice = '<div style="background: red; padding: 1em;">You are on the TEST wiki!</div>';
	$wgPluggableAuth_EnableLocalLogin = true;
} else {
	wfLoadExtension( 'PluggableAuth' );
	wfLoadExtension( 'OpenIDConnect' );
	$wgGroupPermissions['*']['autocreateaccount'] = true;
	$wgPluggableAuth_EnableLocalLogin = false;
}

# $wgShowExceptionDetails = true;

$wgStylePath = "$wgScriptPath/skins";
$wgStyleDirectory = "$IP/skins";
$wgLogo = "$wgScriptPath/ESIP-logo-new-small.png";

$wgUploadPath = "$wgScriptPath/images";
$wgUploadDirectory = "$IP/images";

$wgEnableEmail = true;
$wgEnableUserEmail = true;

$wgEmergencyContact = "wiki@esipfed.org";
$wgPasswordSender	= "wiki@esipfed.org";

$wgEnotifUserTalk = true; # UPO
$wgEnotifWatchlist = true; # UPO
$wgEmailAuthentication = true;

$wgDBserver = "db";
$wgDBname = "mediawiki";
$wgDBuser = "root";
$wgDBprefix = "";
$wgDBpassword       = "mediawiki";

# If you're on MySQL 3.x, this next line must be FALSE:
#$wgDBmysql4 = true;

# Experimental charset support for MySQL 4.1/5.0.
$wgDBmysql5 = true;

## Shared memory settings
$wgMainCacheType = CACHE_NONE;
$wgMemCachedServers = array();

## To enable image uploads, make sure the 'images' directory
## is writable, then uncomment this:
$wgEnableUploads		= true;
$wgUseImageResize		= true;
$wgFileExtensions =
	array(
		'owl',
		'xml',
		'rdf',
		'ttl',
		'pptx',
		'docx',
		'gif',
		'png',
		'jpg',
		'jpeg',
		'xls',
		'xlsx',
		'doc',
		'ppt',
		'pdf',
		'tiff',
		'ps',
		'psd',
		'vsd',
		'txt',
		'svg',
		'html',
		'htm',
		'zip'
	);
$wgVerifyMimeType = false;
$wgRawHtml = true;
$wgAllowExternalImages = true;

$wgUseImageMagick = true;
$wgImageMagickConvertCommand = "/usr/bin/convert";

$wgLocalInterwiki = $wgSitename;

$wgLanguageCode = "en";

$wgRightsPage = ""; # Set to the title of a wiki page that describes your license/copyright
$wgRightsUrl = "http://www.gnu.org/copyleft/fdl.html";
$wgRightsText = "GNU Free Documentation License 1.2";
$wgRightsIcon = "${wgStylePath}/common/images/gnu-fdl.png";

$wgDiff3 = "/usr/bin/diff3";

# block anyone from being able to create accounts
$wgGroupPermissions['*']['createaccount'] = false;

# This snippet prevents editing from anonymous users
$wgGroupPermissions['*']['edit'] = false;
$wgGroupPermissions['user' ]['edit'] = true;
$wgGroupPermissions['sysop' ]['edit'] = true;
$wgGroupPermissions['*']['rollback'] = false;
$wgGroupPermissions['user']['rollback'] = false;
$wgGroupPermissions['rollback']['rollback'] = true;
$wgGroupPermissions['sysop']['rollback'] = true;

$configdate = gmdate("M d Y H:i:s", date_default_timezone_set('America/Denver')); # Disable page cache

$wgCacheEpoch = max( $wgCacheEpoch, $configdate );

# spam RegEx
$wgSpamRegex = "/s-e-x|zoofilia|sexyongpin|grusskarte|geburtstagskarten|animalsex|".
			   "sex-with|dogsex|adultchat|adultlive|camsex|sexcam|livesex|sexchat|".
			   "chatsex|onlinesex|adultporn|adultvideo|adultweb.|hardcoresex|hardcoreporn|".
			   "teenporn|xxxporn|lesbiansex|livegirl|livenude|livesex|livevideo|camgirl|".
			   "spycam|voyeursex|casino-online|online-casino|kontaktlinsen|cheapest-phone|".
			   "laser-eye|eye-laser|fuelcellmarket|lasikclinic|cragrats|parishilton|".
			   "paris-hilton|paris-tape|2large|fuel-dispenser|fueling-dispenser|huojia|".
			   "jinxinghj|telematicsone|telematiksone|a-mortgage|diamondabrasives|".
			   "reuterbrook|sex-plugin|sex-zone|lazy-stars|eblja|ringtone|liuhecai|".
			   "buy-viagra|-cialis|-levitra|boy-and-girl-kissing|eroticsexnow|". //These match spammy words
			   "dirare\.com|".                             //This matches dirare.com a spammer's domain name
			   "\<.*style.*?(display|position|overflow|visibility|height)\s*:.*?>/i";

########## SKINS ##########
# chameleon
wfLoadExtension( 'Bootstrap' );
wfLoadSkin( 'chameleon' );
$wgDefaultSkin = 'chameleon';
$egChameleonLayoutFile = $IP . '/extensions/WikiWorks/skins/chameleon/layouts/layout.xml';
$egChameleonExternalStyleModules = [
	$IP . '/extensions/WikiWorks/skins/chameleon/styles.scss' => 'afterMain'
];
$egChameleonExternalStyleVariables = [
	'font-family-base' => 'Lato, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, "Noto Sans", sans-serif, "Apple Color Emoji", "Segoe UI Emoji", "Segoe UI Symbol", "Noto Color Emoji"',
	'headings-font-family' => 'Lato, sans-serif',
	'h1-font-size' => '2.5rem',
	'theme-colors' => '("primary": #0f2943, "success": #7b9301, "info": #3ba1b9, "warning": #ffc170, "danger": #8d0147, "secondary": #9accdc )',
];
$egScssCacheType = CACHE_NONE;

wfLoadSkin('Vector');

########## EXTENSIONS ##########
## Google Analytics
require_once( "$IP/extensions/googleAnalytics/googleAnalytics.php" );
$wgGoogleAnalyticsAccount = "UA-20123872-3";
$wgGroupPermissions['noanalytics']['sysop'] = true;
$wgGroupPermissions['noanalytics']['bot'] = true;

## InputBox
wfLoadExtension('InputBox');

## Nuke
## Mass delete pages by admins for spam removal
wfLoadExtension('Nuke');
## Hold recent changes for 180 days so spam backlog can be removed via Nuke
$wgRCMaxAge = '15552000';

##Semantic MediaWiki Extension
enableSemantics( 'wiki.esipfed.org' );

## Semantic Forms 7-12-07 Matt
wfLoadExtension('PageForms');

## Semantic Drilldown
include_once("$IP/extensions/SemanticDrilldown/SemanticDrilldown.php");

## Semantic Internal Objects - Installed March 09, 2013 by PCW
include_once("$IP/extensions/SemanticInternalObjects/SemanticInternalObjects.php");

## Data Transfer
wfLoadExtension('DataTransfer');
$wgGroupPermissions['user']['datatransferimport'] = true;

## Semantic Result Formats
wfLoadExtension( 'SemanticResultFormats' );

## Parser Functions
wfLoadExtension('ParserFunctions');
$wgPFEnableStringFunctions = true;
$wgAmericanDates = true;

## UrlGetParameters
require_once "$IP/extensions/UrlGetParameters/UrlGetParameters.php";

## Variables
wfLoadExtension('Variables');

## GoogleDocTag
wfLoadExtension('GoogleDocTag');

$wgRestrictDisplayTitle = false;

## Page Schema - Installed March 27, 2013 by PCW
## http://www.mediawiki.org/wiki/Extension:Page_Schemas
wfLoadExtension('PageSchemas');

## DiscussionThreading 7-12-07 Matt
wfLoadExtension('DiscussionThreading');

## Google Maps 9-6-07 Matt
wfLoadExtension( 'Maps' );

## Access List
$wgGroupPermissions['user']['protected'] = false;  /* <-- prevents logged in users from seeing the pages */

## RenameUser
wfLoadExtension('Renameuser');

## Enabling subpages for a namespace
# March 09, 2013 - PCW
# See http://www.mediawiki.org/wiki/Manual:$wgNamespacesWithSubpages#Enabling_for_a_namespace
# Enable subpages in the main namespace
$wgNamespacesWithSubpages[NS_MAIN] = true;

// disable registration and sign-in from the wiki front page
$wgGroupPermissions['*']['edit'] = false; // MediaWiki 1.5+ Settings
$wgGroupPermissions['*']['createaccount'] = false; // MediaWiki 1.5+ Settings

## The RSS extension renders ("displays") one or more RSS feeds on a
# wiki page in a standard or user-definable format.
# May 13, 2013 - PCW
# http://www.mediawiki.org/wiki/Extension:RSS
wfLoadExtension('RSS');
$wgRSSUrlWhitelist = ['*'];

## WikiEditor
# May 13, 2013 - PCW
wfLoadExtension('WikiEditor');
# Enables use of WikiEditor by default but still allow users to disable
# it in preferences
$wgDefaultUserOptions['usebetatoolbar'] = 1;
$wgDefaultUserOptions['usebetatoolbar-cgd'] = 1;

# Displays the Preview and Changes tabs
$wgDefaultUserOptions['wikieditor-preview'] = 1;

# Displays the Publish and Cancel buttons on the top right side
$wgDefaultUserOptions['wikieditor-publish'] = 1;

# Maintenance Mode
#$wgReadOnly = 'The wiki is currently undergoing maintenance and is expected to reopen for editing at 2100 PT or thereabouts.';

# Elastic Search
wfLoadExtension( 'Elastica' );
wfLoadExtension( 'CirrusSearch' );
$wgSearchType = 'CirrusSearch';
#$wgCirrusSearchClusters = [
#        'default' => [ 'elasticsearch' ],
#];
$wgCirrusSearchServers = [ 'elasticsearch' ];

# VisualEditor
wfLoadExtension( 'VisualEditor' );
// Enable by default for everybody
$wgDefaultUserOptions['visualeditor-enable'] = 1;

// Don't allow users to disable it
$wgHiddenPrefs[] = 'visualeditor-enable';

# VEForAll
wfLoadExtension( 'VEForAll' );

# ORCID auth
$wgGroupPermissions['sysop']['editinterface'] = true;
$wgGroupPermissions['sysop']['editsitejs'] = true;
$wgGroupPermissions['sysop']['editsitecss'] = true;

$wgPluggableAuth_ButtonLabel = "Log in with ORCID";

# ORCID config
$wgOpenIDConnect_Config['https://orcid.org'] = [
	'clientID' => 'APP-TIJ33AXKCFYIAKTO',
	'clientsecret' => 'd9620323-f7dd-4ce4-8208-2d8423c85ac4',
	'verifyPeer' => false,
	'verifyHost' => false,
	'preferred_username' => 'name',
	'providerConfig' => [ 'token_endpoint_auth_methods_supported' => ['client_secret_post'] ]
];
$wgOpenIDConnect_UseRealNameAsUserName = true;

# @TODO: comment out for production
#$wgOpenIDConnect_Config['https://sandbox.orcid.org'] = [
#	'clientID' => 'APP-5N9Z0IRX5PQOE8V6', #'APP-FUGBM7NZIFXI5XT8',
#	'clientsecret' => '670b7f61-be0f-479a-805f-70513c153515', #'624887e0-f2cb-487d-a3a3-d8a4a0605d11',
#	'verifyPeer' => false,
#	'verifyHost' => false,
#	'preferred_username' => 'name',
#	'providerConfig' => [ 'token_endpoint_auth_methods_supported' => ['client_secret_post'] ]
#];

/* Displays ORCID icon and ORCID ID on user page */
$wgHooks['ArticleViewHeader'][] = function( Article &$article, &$outputDone, &$pcache ) {
	$user = $article->getContext()->getUser();
	$out = $article->getContext()->getOutput();
	if ( !$user->isAnon() ) {
		if ( $out->getTitle()->equals( $user->getUserPage() ) ) {
			$dbr = wfGetDB( DB_REPLICA );
			$orcid = $dbr->selectRow( 'openid_connect', [ 'oidc_subject', 'oidc_issuer' ], [ 'oidc_user' => $user->getId() ], __METHOD__ );
			if ( $orcid && $orcid->oidc_subject ) {
				$orcidURL = $orcid->oidc_issuer . '/' . $orcid->oidc_subject;
				$out->addHTML(
					'<span style="position: relative; top: 2px; width: 18px; height: 18px; display: inline-block; margin: 0 3px 0 0; background: url(data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAABIAAAASCAYAAABWzo5XAAAABGdBTUEAALGPC/xhBQAAACBjSFJNAAB6JgAAgIQAAPoAAACA6AAAdTAAAOpgAAA6mAAAF3CculE8AAAABmJLR0QAAAAAAAD5Q7t/AAAACXBIWXMAAAsSAAALEgHS3X78AAABnElEQVQ4y52UvUtCURjGf968lmQhFGXYEH3QUg0JhkPR4l5T0IUosMGxv6C1KdpahCZbGxscGiXBloIKo0ESEYpEM71+3NvgvXW0j3vp2c57zvPjPQ/nPWCheDrkiKdDDqtzjl/MQSAChAG/Uc4BCSCmBJKpP0HxdGgQOAY2LRo4BaJKIFn6BjIgCSDolPrQ9Caa3vwLlgLCJkwSNo6BIEBoYp8537ZVLEHD89WRkcmlWex3+WhqNeqtMrLk/nTWWxVA7wYuKYFkymksIuLO/FiEYjXDazXD6tQhJTWLLLmRezxkns+4zsfQdQ3B+wkK/9Z/Sc1yfrsFgFseYnnyAE1vcJM/QfSaGfmxoWrjhaunI2aG18WyvztsW6rUC/Q6vd/qJihnFzTuXeG5ciOWcgBmRglg9yejLLkZHVhEcrgY8SwwPbzGxcOeeCQhgmIi6LV6z5uaR20WKdYemR3ZQNMalNUs53c7vNcLIigGnS87jvVodOtUCSSV7rCjtJ+9XaUMT0fYGDMTpj2Qlp0gzFnH1UT95xuxlN2P7QOpwZChGlWkWQAAAABJRU5ErkJggg==) no-repeat;"></span>'
					. Html::rawElement('a', [ 'target' => '_blank', 'href' => $orcidURL ], $orcidURL ) );
			}
		}
	}
};


/**
 * Adds ORCID icon to the Pluggable Auth login button
 * @param OutputPage $out
 * @param Skin $skin
 */
$wgHooks['BeforePageDisplay'][] = function( $out, $skin ) {
	if (
		$out->getTitle()
		&& $out->getTitle()->getNamespace() == NS_SPECIAL
		&& $out->getTitle()->equals( SpecialPage::getTitleFor( 'UserLogin' ) )
	) {
		$css = <<<EOT
#mw-input-pluggableauthlogin::before {
	content: "";
	display: inline-block;
	width: 16px;
	height: 16px;
	margin: 0 4px 0 0;
	position: relative;
	top: 2px;
	background: url('data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAABAAAAAQCAYAAAAf8/9hAAAAGXRFWHRTb2Z0d2FyZQBBZG9iZSBJbWFnZVJlYWR5ccllPAAAA2ZpVFh0WE1MOmNvbS5hZG9iZS54bXAAAAAAADw/eHBhY2tldCBiZWdpbj0i77u/IiBpZD0iVzVNME1wQ2VoaUh6cmVTek5UY3prYzlkIj8+IDx4OnhtcG1ldGEgeG1sbnM6eD0iYWRvYmU6bnM6bWV0YS8iIHg6eG1wdGs9IkFkb2JlIFhNUCBDb3JlIDUuMC1jMDYwIDYxLjEzNDc3NywgMjAxMC8wMi8xMi0xNzozMjowMCAgICAgICAgIj4gPHJkZjpSREYgeG1sbnM6cmRmPSJodHRwOi8vd3d3LnczLm9yZy8xOTk5LzAyLzIyLXJkZi1zeW50YXgtbnMjIj4gPHJkZjpEZXNjcmlwdGlvbiByZGY6YWJvdXQ9IiIgeG1sbnM6eG1wTU09Imh0dHA6Ly9ucy5hZG9iZS5jb20veGFwLzEuMC9tbS8iIHhtbG5zOnN0UmVmPSJodHRwOi8vbnMuYWRvYmUuY29tL3hhcC8xLjAvc1R5cGUvUmVzb3VyY2VSZWYjIiB4bWxuczp4bXA9Imh0dHA6Ly9ucy5hZG9iZS5jb20veGFwLzEuMC8iIHhtcE1NOk9yaWdpbmFsRG9jdW1lbnRJRD0ieG1wLmRpZDo1N0NEMjA4MDI1MjA2ODExOTk0QzkzNTEzRjZEQTg1NyIgeG1wTU06RG9jdW1lbnRJRD0ieG1wLmRpZDozM0NDOEJGNEZGNTcxMUUxODdBOEVCODg2RjdCQ0QwOSIgeG1wTU06SW5zdGFuY2VJRD0ieG1wLmlpZDozM0NDOEJGM0ZGNTcxMUUxODdBOEVCODg2RjdCQ0QwOSIgeG1wOkNyZWF0b3JUb29sPSJBZG9iZSBQaG90b3Nob3AgQ1M1IE1hY2ludG9zaCI+IDx4bXBNTTpEZXJpdmVkRnJvbSBzdFJlZjppbnN0YW5jZUlEPSJ4bXAuaWlkOkZDN0YxMTc0MDcyMDY4MTE5NUZFRDc5MUM2MUUwNEREIiBzdFJlZjpkb2N1bWVudElEPSJ4bXAuZGlkOjU3Q0QyMDgwMjUyMDY4MTE5OTRDOTM1MTNGNkRBODU3Ii8+IDwvcmRmOkRlc2NyaXB0aW9uPiA8L3JkZjpSREY+IDwveDp4bXBtZXRhPiA8P3hwYWNrZXQgZW5kPSJyIj8+84NovQAAAR1JREFUeNpiZEADy85ZJgCpeCB2QJM6AMQLo4yOL0AWZETSqACk1gOxAQN+cAGIA4EGPQBxmJA0nwdpjjQ8xqArmczw5tMHXAaALDgP1QMxAGqzAAPxQACqh4ER6uf5MBlkm0X4EGayMfMw/Pr7Bd2gRBZogMFBrv01hisv5jLsv9nLAPIOMnjy8RDDyYctyAbFM2EJbRQw+aAWw/LzVgx7b+cwCHKqMhjJFCBLOzAR6+lXX84xnHjYyqAo5IUizkRCwIENQQckGSDGY4TVgAPEaraQr2a4/24bSuoExcJCfAEJihXkWDj3ZAKy9EJGaEo8T0QSxkjSwORsCAuDQCD+QILmD1A9kECEZgxDaEZhICIzGcIyEyOl2RkgwAAhkmC+eAm0TAAAAABJRU5ErkJggg==') 0 0 no-repeat;
}
EOT;

		$out->addInlineStyle( $css );
	}
};

$wgObjectCaches['redis'] = [
	'class'                => 'RedisBagOStuff',
	'servers'              => [ 'redis:6379' ]
];
$wgMainCacheType = CACHE_ACCEL;
$wgParserCacheType = 'redis';
$wgMessageCacheType = 'redis';
$wgSessionCacheType = CACHE_DB;

wfLoadExtension( 'WikiSEO' );

$wgProxyKey = "275d0fc0c93ca85aa1c79310ee2d00aeb5f85095699231038460d675fe5a9ed4";

$wgGoogleMapsKey = $egMapsGMaps3ApiKey = "ABQIAAAAGTT005ZE3_xsr3OgmSN9BhRPdxxZfxHjXs8-220w05c9wPAMgRRlckIewbWZvlvWk_4-lpIrRtKWuw";

$wgUseSquid = true;
$wgSquidServers = array( 'varnish:8081' );
$wgUsePrivateIPs = true;
# CloudFlare
$wgSquidServersNoPurge = array(
	'173.245.48.0/20',
	'103.21.244.0/22',
	'103.22.200.0/22',
	'103.31.4.0/22',
	'141.101.64.0/18',
	'108.162.192.0/18',
	'190.93.240.0/20',
	'188.114.96.0/20',
	'197.234.240.0/22',
	'198.41.128.0/17',
	'162.158.0.0/15',
	'104.16.0.0/12',
	'172.64.0.0/13',
	'131.0.72.0/22'
);
$wgUseCdn = true;

### This is needed for upgrading
/*if ( PHP_SAPI !== 'cli' ) {
        $wgReadOnly = 'This wiki is currently being upgraded to a newer software version. Please check back in a couple of hours.';
        $wgMessageCacheType = $wgMainCacheType = $wgParserCacheType = $wgSessionCacheType = CACHE_ACCEL;
        $wgLocalisationCacheConf['storeClass'] = 'LCStoreNull';
}*/

$wgHooks['BeforePageDisplay'][] = function ( $out, $skin ) {
	$gm = '<meta name="google-site-verification" content="8b7vf-Z9-hGm6FtZ1bwwyXrpBt0RrOCJBdEoWxIZVVc" />';
	$out->addHeadItem('google', $gm);

};

wfLoadExtension( 'TextExtracts' );
$wgWikiSeoEnableAutoDescription = true;
$wgWikiSeoTryCleanAutoDescription = true;
#$wgPluggableAuth_EnableLocalLogin = true;

wfLoadExtension( 'ExternalData' );
$edgAllowExternalDataFrom = [ 'https://www.semantic-mediawiki.org' ];

wfLoadExtension( 'ReplaceText' );
## $wgGroupPermissions['user']['replacetext'] = true;

# Fixes multiple CVEs https://www.mediawiki.org/wiki/2021-12_security_release/FAQ
$wgActions['mcrundo'] = false;
$wgActions['mcrrestore'] = false;
$wgWhitelistRead = [];
$wgWhitelistReadRegexp = [];

// Load resources
$wgFavicon = '/favicon/favicon.ico';
$wgAppleTouchIcon = '/favicon/apple-touch-icon.png';
$wgHooks['BeforePageDisplay'][] = function( $out, $skin ) {
	$code = <<<'START_END_MARKER'
<!-- Fonts -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Lato:ital@0;1&family=Open+Sans:wght@300;500&display=swap" rel="stylesheet"> 
<!-- Favicon -->
<link rel="apple-touch-icon" sizes="180x180" href="/favicon/apple-touch-icon.png">
<link rel="icon" type="image/png" sizes="32x32" href="/favicon/favicon-32x32.png">
<link rel="icon" type="image/png" sizes="16x16" href="/favicon/favicon-16x16.png">
<link rel="manifest" href="/favicon/site.webmanifest">
<link rel="mask-icon" href="/favicon/safari-pinned-tab.svg" color="#00aba9">
<meta name="msapplication-TileColor" content="#00aba9">
<meta name="theme-color" content="#ffffff">
START_END_MARKER;
	$out->addHeadItem( 'head-tags-load', $code );
};

wfLoadExtension( 'Widgets' );
wfLoadExtension( 'PageExchange' );
$wgGroupPermissions['sysop']['pageexchange'] = true;
$wgPageExchangePackageFiles[] = 'https://raw.githubusercontent.com/WikiTeq/mediawiki-pages-BootstrapTest/master/page-exchange.json';
