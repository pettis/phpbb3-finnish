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
	'ACP_STYLES_EXPLAIN'						=> 'Täällä voit hallita keskustelufoorumillasi käytettävissä olevia tyylejä.<br>Huomaa, että tyylin ”<strong>prosilver</strong>” asennusta ei voi poistaa, koska se on phpBB:n oletustyyli ja ensisijainen päätyyli.',

	'CANNOT_BE_INSTALLED'						=> 'Ei voi asentaa',
	'CONFIRM_UNINSTALL_STYLES'					=> 'Haluatko varmasti poistaa valitsemiesi tyylien asennuksen?',
	'COPYRIGHT'									=> 'Copyright',

	'DEACTIVATE_DEFAULT'						=> 'Et voi poistaa oletustyyliä käytöstä.',
	'DELETE_FROM_FS'							=> 'Poista tiedostojärjestelmästä',
	'DELETE_STYLE_FILES_FAILED'					=> 'Virhe poistettaessa tyylin ”%s” tiedostoja.',
	'DELETE_STYLE_FILES_SUCCESS'				=> 'Tyylin ”%s” tiedostot on poistettu.',
	'DETAILS'									=> 'Tiedot',

	'INHERITING_FROM'							=> 'Perii tyylistä',
	'INSTALL_STYLE'								=> 'Asenna tyyli',
	'INSTALL_STYLES'							=> 'Asenna tyylejä',
	'INSTALL_STYLES_EXPLAIN'					=> 'Täällä voit asentaa uusia tyylejä.<br>Jos et löydä tiettyä tyyliä alla olevasta listasta, tarkista, onko se jo asennettu. Jos sitä ei ole asennettu, tarkista, että se on siirretty palvelimelle oikein.',
	'INVALID_STYLE_ID'							=> 'Tyylin tunniste ei kelpaa.',

	'NO_MATCHING_STYLES_FOUND'					=> 'Hakuasi vastaavia tyylejä ei löytynyt.',
	'NO_UNINSTALLED_STYLE'						=> 'Asentamattomia tyylejä ei löytynyt.',

	'PURGED_CACHE'								=> 'Välimuisti on tyhjennetty.',

	'REQUIRES_STYLE'							=> 'Tämä tyyli edellyttää, että tyyli ”%s” on asennettu.',

	'STYLE_ACTIVATE'							=> 'Ota käyttöön',
	'STYLE_ACTIVE'								=> 'Käytössä',
	'STYLE_DEACTIVATE'							=> 'Poista käytöstä',
	'STYLE_DEFAULT'								=> 'Aseta oletustyyliksi',
	'STYLE_DEFAULT_CHANGE_INACTIVE'				=> 'Tyyli täytyy ensin ottaa käyttöön, ennen kuin sen voi asettaa oletustyyliksi.',
	'STYLE_ERR_INVALID_PARENT'					=> 'Päätyyli ei kelpaa.',
	'STYLE_ERR_NAME_EXIST'						=> 'Tämänniminen tyyli on jo olemassa.',
	'STYLE_ERR_STYLE_NAME'						=> 'Sinun täytyy antaa nimi tälle tyylille.',
	'STYLE_INSTALLED'							=> 'Tyyli ”%s” on asennettu.',
	'STYLE_INSTALLED_RETURN_INSTALLED_STYLES'	=> 'Palaa asennettujen tyylien listaan',
	'STYLE_INSTALLED_RETURN_UNINSTALLED_STYLES'	=> 'Asenna lisää tyylejä',
	'STYLE_NAME'								=> 'Tyylin nimi',
	'STYLE_NAME_RESERVED'						=> 'Tyyliä ”%s” ei voi asentaa, koska nimi on varattu.',
	'STYLE_NOT_INSTALLED'						=> 'Tyyliä ”%s” ei asennettu.',
	'STYLE_PATH'								=> 'Tyylin polku',
	'STYLE_UNINSTALL'							=> 'Poista asennus',
	'STYLE_UNINSTALL_DEPENDENT'					=> 'Tyylin ”%s” asennusta ei voi poistaa, koska sillä on alatyylejä.',
	'STYLE_UNINSTALLED'							=> 'Tyylin ”%s” asennus on poistettu.',
	'STYLE_PHPBB_VERSION'						=> 'phpBB-versio',
	'STYLE_USED_BY'								=> 'Käyttäjät (botit mukaan lukien)',
	'STYLE_VERSION'								=> 'Tyylin versio',

	'UNINSTALL_PROSILVER'						=> 'Et voi poistaa tyylin ”prosilver” asennusta.',
	'UNINSTALL_DEFAULT'							=> 'Et voi poistaa oletustyylin asennusta.',

	'BROWSE_STYLES_DATABASE'					=> 'Selaa tyylien tietokantaa',
]);
