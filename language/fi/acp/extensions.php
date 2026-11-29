<?php
/**
 *
 * This file is part of the Finnish language pack
 *
 * @copyright (c) phpBB Suomi <https://www.phpbbsuomi.com>
 * @license GNU General Public License, version 2 (GPL-2.0)
 *
 */

if (!defined('IN_PHPBB'))
{
	exit;
}

/**
* DO NOT CHANGE
*/
if (empty($lang) || !is_array($lang))
{
	$lang = array();
}

// DEVELOPERS PLEASE NOTE
//
// Placeholders can now contain order information, e.g. instead of
// 'Page %s of %s' you can (and should) write 'Page %1$s of %2$s', this allows
// translators to re-order the output of data while ensuring it remains correct
//
// You do not need this where single placeholders are used, e.g. 'Message %d' is fine
// equally where a string contains only two placeholders which are used to wrap text
// in a url you again do not need to specify an order e.g., 'Click %sHERE%s' is fine

$lang = array_merge($lang, array(
	'EXTENSION'					=> 'Laajennus',
	'EXTENSIONS'				=> 'Laajennukset',
	'EXTENSIONS_ADMIN'			=> 'Laajennusten hallinta',
	'EXTENSIONS_EXPLAIN'		=> 'Laajennusten hallinta on phpBB-keskustelufoorumisi työkalu, jonka avulla voit hallita kaikkien laajennustesi tiloja ja katsoa niitä koskevia tietoja.',
	'EXTENSION_INVALID_LIST'	=> 'Haluttu “%s” laajennus ei löydy.<br />%s<br /><br />',
	'EXTENSION_NOT_AVAILABLE'	=> 'Valittu laajennus ei ole käytettävissä tälle keskustelufoorumille. Tarkista, että phpBB- ja PHP-versiosi ovat sallittuja (katso yksityiskohtien sivu).',
	'EXTENSION_DIR_INVALID'		=> 'Valitun laajennuksen hakemistorakenne on virheellinen, eikä laajennusta voi ottaa käyttöön.',
	'EXTENSION_NOT_ENABLEABLE'	=> 'Valittua laajennusta ei voi ottaa käyttöön, tarkista laajennuksen vaatimukset.',
	'EXTENSION_NOT_INSTALLED'	=> 'Laajennus %s ei ole saatavilla. Tarkista, että olet asentanut sen oikein.',

	'DETAILS'				=> 'Yksityiskohdat',

	'EXTENSIONS_DISABLED'		=> 'Käytöstä poistetut laajennukset',
	'EXTENSIONS_ENABLED'		=> 'Käytössä olevat laajennukset',

	'EXTENSION_DELETE_DATA'	=> 'Nollaa tieto',
	'EXTENSION_DISABLE'		=> 'Poista käytöstä',
	'EXTENSION_ENABLE'		=> 'Ota käyttöön',

	'EXTENSION_DELETE_DATA_EXPLAIN'	=> 'Laajennuksen tietojen nollaus poistaa sen datan ja asetukset. Laajennuksen tiedostot säilyvät, joten se voidaan ottaa uudelleen käyttöön.',
	'EXTENSION_DISABLE_EXPLAIN'		=> 'Laajennuksen poistaminen käytöstä säilyttää sen tiedostot, datan ja asetukset mutta poistaa kaiken laajennuksen lisäämän toiminnallisuuden.',
	'EXTENSION_ENABLE_EXPLAIN'		=> 'Kun laajennus otetaan käyttöön, voit käyttää sitä keskustelufoorumillasi.',

	'EXTENSION_DELETE_DATA_IN_PROGRESS'	=> 'Laajennuksen datan nollaus kesken. Älä vaihda sivua tai virkistä sitä enenkuin tehtävä on valmis.',
	'EXTENSION_DISABLE_IN_PROGRESS'	=> 'Laajennusta poistetaan parhaillaan käytöstä. Älä vaihda sivua tai virkistä sitä ennen kuin tehtävä on valmis.',
	'EXTENSION_ENABLE_IN_PROGRESS'	=> 'Laajennusta otetaan parhaillaan käyttöön. Älä vaihda sivua tai virkistä sitä ennen kuin tehtävä on valmis.',

	'EXTENSION_DELETE_DATA_SUCCESS'	=> 'Laajennuksen data nollattu onnistuneesti',
	'EXTENSION_DISABLE_SUCCESS'		=> 'Laajennus poistettiin käytöstä onnistuneesti',
	'EXTENSION_ENABLE_SUCCESS'		=> 'Laajennus otettiin käyttöön onnistuneesti',

	'EXTENSION_NAME'			=> 'Laajennuksen nimi',
	'EXTENSION_ACTIONS'			=> 'Toiminta',
	'EXTENSION_OPTIONS'			=> 'Vaihtoehdot',
	'EXTENSION_INSTALL_HEADLINE'=> 'Laajennuksen asennus',
	'EXTENSION_INSTALL_EXPLAIN'	=> '<ol>
			<li>Lataa laajennus phpBB:n laajennustietokannasta</li>
			<li>Pura laajennus ja lataa se phpBB-keskustelufoorumisi <samp>ext/</samp>-hakemistoon</li>
			<li>Ota laajennus käyttöön täällä laajennusten hallinnassa</li>
		</ol>',
	'EXTENSION_UPDATE_HEADLINE'	=> 'Laajennuksen päivitys',
	'EXTENSION_UPDATE_EXPLAIN'	=> '<ol>
			<li>Poista laajennus käytöstä</li>
			<li>Poista laajennuksen tiedostot tiedostojärjestelmästä</li>
			<li>Lataa uudet tiedostot</li>
			<li>Ota laajennus käyttöön</li>
		</ol>',
	'EXTENSION_REMOVE_HEADLINE'	=> 'Laajennuksen täydellinen poisto keskustelufoorumilta',
	'EXTENSION_REMOVE_EXPLAIN'	=> '<ol>
			<li>Poista laajennus käytöstä</li>
			<li>Nollaa laajennuksen data</li>
			<li>Poista laajennuksen tiedostot tiedostojärjestelmästä</li>
		</ol>',

	'EXTENSION_DELETE_DATA_CONFIRM'	=> 'Haluatko varmasti nollata datan joka liittyy “%s”?<br /><br />Tämä poistaa kaikki laajennuksen datan ja asetukset eikä niitä voi palauttaa!',
	'EXTENSION_DISABLE_CONFIRM'		=> 'Haluatko varmasti poistaa käytöstä laajennuksen “%s”?',
	'EXTENSION_ENABLE_CONFIRM'		=> 'Haluatko varmasti ottaa käyttöön laajennuksen “%s”?',
	'EXTENSION_FORCE_UNSTABLE_CONFIRM'	=> 'Haluatko varmasti ottaa epävakaan version käyttöön?',

	'RETURN_TO_EXTENSION_LIST'	=> 'Paluu laajennusten luetteloon',

	'EXT_DETAILS'			=> 'Laajennuksen yksityiskohtia',
	'DISPLAY_NAME'			=> 'Näytä Nimi',
	'CLEAN_NAME'			=> 'Normalisoitu nimi',
	'TYPE'					=> 'Tyyppi',
	'DESCRIPTION'			=> 'Kuvaus',
	'VERSION'				=> 'Versio',
	'HOMEPAGE'				=> 'Kotisivu',
	'PATH'					=> 'Polku',
	'TIME'					=> 'Julkaisu Aika',
	'LICENSE'				=> 'Lisenssi',

	'REQUIREMENTS'			=> 'Vaatimukset',
	'PHPBB_VERSION'			=> 'phpBB Versio',
	'PHP_VERSION'			=> 'PHP Versio',
	'AUTHOR_INFORMATION'	=> 'Julkaisijan Tiedot',
	'AUTHOR_NAME'			=> 'Nimi',
	'AUTHOR_EMAIL'			=> 'Sähköposti',
	'AUTHOR_HOMEPAGE'		=> 'Kotisivu',
	'AUTHOR_ROLE'			=> 'Rooli',

	'NOT_UP_TO_DATE'		=> '%s ei ole ajantasalla',
	'UP_TO_DATE'			=> '%s on ajantasalla',
	'ANNOUNCEMENT_TOPIC'	=> 'Julkaisutiedote',
	'DOWNLOAD_LATEST'		=> 'Ladattava versio',
	'NO_VERSIONCHECK'		=> 'Ei version tarkistus tietoa.',

	'VERSIONCHECK_FORCE_UPDATE_ALL'		=> 'Tarkista versiot uudestaan',
	'FORCE_UNSTABLE'					=> 'Tarkista aina epävakaat versiot',
	'EXTENSIONS_VERSION_CHECK_SETTINGS'	=> 'Versiotarkistuksen asetukset',

	'BROWSE_EXTENSIONS_DATABASE'		=> 'Selaa laajennustietokantaa',

	'META_FIELD_NOT_SET'	=> 'Vaadittavaa meta kenttää %s ei ole asetettu.',
	'META_FIELD_INVALID'	=> 'Meta kenttä %s ei käytössä.',
));
