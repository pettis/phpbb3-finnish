<?php
/**
 *
 * This file is part of the Finnish language pack
 *
 * @copyright (c) phpBB Suomi <https://www.phpbbsuomi.com>
 * @license GNU General Public License, version 2 (GPL-2.0)
 *
 */

/**
* DO NOT CHANGE
*/
if (!defined('IN_PHPBB'))
{
	exit;
}

if (empty($lang) || !is_array($lang))
{
	$lang = [];
}

// DEVELOPERS PLEASE NOTE
//
// All language files should use UTF-8 as their encoding and the files must not contain a BOM.
//
// Placeholders can now contain order information, e.g. instead of
// 'Page %s of %s' you can (and should) write 'Page %1$s of %2$s', this allows
// translators to re-order the output of data while ensuring it remains correct
//
// You do not need this where single placeholders are used, e.g. 'Message %d' is fine
// equally where a string contains only two placeholders which are used to wrap text
// in a url you again do not need to specify an order e.g., 'Click %sHERE%s' is fine

$lang = array_merge($lang, [
	'ACP_STYLES_EXPLAIN'						=> 'Täällä voit hallita keskustelufoorumillasi käytettävissä olevia tyylejä.<br>Huomaa, että tyyliä “<strong>prosilver</strong>” ei voi poistaa, koska se on phpBB:n oletustyyli ja ensisijainen päätyyli.',

	'CANNOT_BE_INSTALLED'						=> 'Ei voi asentaa',
	'CONFIRM_UNINSTALL_STYLES'					=> 'Haluatko varmasti poistaa valitsemasi tyylit?',
	'COPYRIGHT'									=> 'Copyright',

	'DEACTIVATE_DEFAULT'						=> 'Et voi poistaa oletustyyliä käytöstä.',
	'DELETE_FROM_FS'							=> 'Poista tiedostojärjestelmästä',
	'DELETE_STYLE_FILES_FAILED'					=> 'Virhe poistettaessa tyylin "%s" tiedostoja.',
	'DELETE_STYLE_FILES_SUCCESS'				=> 'Tyylin "%s" tiedostot on poistettu.',
	'DETAILS'									=> 'Tiedot',

	'INHERITING_FROM'							=> 'Lainaa komponentteja tyylistä',
	'INSTALL_STYLE'								=> 'Asenna tyyli',
	'INSTALL_STYLES'							=> 'Asenna tyylejä',
	'INSTALL_STYLES_EXPLAIN'					=> 'Täällä voit asentaa uuden tyylin ja mahdollisesti siihen liittyviä elementtejä. Mikäli jotkin elementit ovat jo asennettu. Nitä ei ylikirjoiteta. Jotkut tyylit vaativat tiettyjen elementtien olevan asennettu. Mikäli näitä tyylin vaatimia elementtejä ei ole asennettu. Siitä ilmoitetaan.',
	'INVALID_STYLE_ID'							=> 'Tyyli ID ei kelpaa.',

	'NO_MATCHING_STYLES_FOUND'					=> 'Ei löydy etsimääsi tyyliä.',
	'NO_UNINSTALLED_STYLE'						=> 'En löytänyt asentamattomia tyylejä',

	'PURGED_CACHE'								=> 'Välimuisti tyhjennetty.',

	'REQUIRES_STYLE'							=> 'Tämä tyyli tarvitsee "%s" olla asennettu.',

	'STYLE_ACTIVATE'							=> 'Ota käyttöön',
	'STYLE_ACTIVE'								=> 'Käytössä',
	'STYLE_DEACTIVATE'							=> 'Poista käytöstä',
	'STYLE_DEFAULT'								=> 'Aseta oletustyyliksi',
	'STYLE_DEFAULT_CHANGE_INACTIVE'				=> 'Tyyli täytyy ensin ottaa käyttöön, ennen kuin sen voi asettaa oletustyyliksi.',
	'STYLE_ERR_INVALID_PARENT'					=> 'Päätyyli ei kelpaa.',
	'STYLE_ERR_NAME_EXIST'						=> 'Tämän niminen tyyli on jo olemassa',
	'STYLE_ERR_STYLE_NAME'						=> 'Sinun täytyy antaa nimi tälle tyylille',
	'STYLE_INSTALLED'							=> 'Tyyli "%s" on asennettu.',
	'STYLE_INSTALLED_RETURN_INSTALLED_STYLES'	=> 'Palaa asennettujen tyylien listaan',
	'STYLE_INSTALLED_RETURN_UNINSTALLED_STYLES'	=> 'Asenna lisää tyylejä',
	'STYLE_NAME'								=> 'Tyylin nimi',
	'STYLE_NAME_RESERVED'						=> 'Tyyliä "%s" ei voi asentaa, koska tiedostonimi on jo käytössä.',
	'STYLE_NOT_INSTALLED'						=> 'Tyyli "%s" ei asennettu.',
	'STYLE_PATH'								=> 'Tyylin polku',
	'STYLE_UNINSTALL'							=> 'Poista',
	'STYLE_UNINSTALL_DEPENDENT'					=> 'Tyyliä "%s" ei voi poistaa koska sillä on alatyylejä.',
	'STYLE_UNINSTALLED'							=> 'Tyyli "%s" poistettu.',
	'STYLE_PHPBB_VERSION'						=> 'phpBB-versio',
	'STYLE_USED_BY'								=> 'Käyttäjät (botit mukaan lukien)',
	'STYLE_VERSION'								=> 'Tyylin versio',

	'UNINSTALL_PROSILVER'						=> 'Et voi poistaa tyyliä "prosilver".',
	'UNINSTALL_DEFAULT'							=> 'Et voi poistaa oletus tyyliä.',

	'BROWSE_STYLES_DATABASE'					=> 'Selaa tyylien tietokantaa',
]);
