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
	$lang = array();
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

$lang = array_merge($lang, array(
	'CONFIG_NOT_EXIST'					=> 'Asetusta ”%s” ei yllättäen ole olemassa.',

	'GROUP_NOT_EXIST'					=> 'Ryhmää ”%s” ei yllättäen ole olemassa.',

	'MIGRATION_APPLY_DEPENDENCIES'		=> 'Suorita kohteen %s riippuvuudet.',
	'MIGRATION_DATA_DONE'				=> 'Asennetut tiedot: %1$s; aika: %2$.2f sekuntia',
	'MIGRATION_DATA_IN_PROGRESS'		=> 'Asennetaan tietoja: %1$s; aika: %2$.2f sekuntia',
	'MIGRATION_DATA_RUNNING'			=> 'Asennetaan tietoja: %s.',
	'MIGRATION_EFFECTIVELY_INSTALLED'	=> 'Migraatio on jo käytännössä asennettu (ohitettu): %s',
	'MIGRATION_EXCEPTION_ERROR'			=> 'Jotain meni pieleen pyynnön aikana ja poikkeus heitettiin. Ennen virhettä tehdyt muutokset peruttiin parhaan kykymme mukaan, mutta sinun tulisi tarkistaa keskustelufoorumi virheiden varalta.',
	'MIGRATION_NOT_FULFILLABLE'			=> 'Migraatiota ”%1$s” ei voi suorittaa, koska migraatio ”%2$s” puuttuu.',
	'MIGRATION_NOT_INSTALLED'			=> 'Migraatiota ”%s” ei ole asennettu.',
	'MIGRATION_NOT_VALID'				=> '%s ei ole kelvollinen migraatio.',
	'MIGRATION_SCHEMA_DONE'				=> 'Asennettu skeema: %1$s; aika: %2$.2f sekuntia',
	'MIGRATION_SCHEMA_IN_PROGRESS'		=> 'Asennetaan skeemaa: %1$s; aika: %2$.2f sekuntia',
	'MIGRATION_SCHEMA_RUNNING'			=> 'Asennetaan skeemaa: %s.',

	'MIGRATION_REVERT_DATA_DONE'		=> 'Palautetut tiedot: %1$s; aika: %2$.2f sekuntia',
	'MIGRATION_REVERT_DATA_IN_PROGRESS'	=> 'Palautetaan tietoja: %1$s; aika: %2$.2f sekuntia',
	'MIGRATION_REVERT_DATA_RUNNING'		=> 'Palautetaan tietoja: %s.',
	'MIGRATION_REVERT_SCHEMA_DONE'		=> 'Palautettu skeema: %1$s; aika: %2$.2f sekuntia',
	'MIGRATION_REVERT_SCHEMA_IN_PROGRESS'	=> 'Palautetaan skeemaa: %1$s; aika: %2$.2f sekuntia',
	'MIGRATION_REVERT_SCHEMA_RUNNING'	=> 'Palautetaan skeemaa: %s.',

	'MIGRATION_INVALID_DATA_MISSING_CONDITION'		=> 'Migraatio on virheellinen. Ehtolausekkeen apurista puuttuu ehto.',
	'MIGRATION_INVALID_DATA_MISSING_STEP'			=> 'Migraatio on virheellinen. Ehtolausekkeen apurista puuttuu toimiva migraatiovaiheen kutsu.',
	'MIGRATION_INVALID_DATA_CUSTOM_NOT_CALLABLE'	=> 'Migraatio on virheellinen. Mukautettua kutsuttavaa funktiota ei pystytty kutsumaan.',
	'MIGRATION_INVALID_DATA_UNKNOWN_TYPE'			=> 'Migraatio on virheellinen. Kohdattiin tuntematon migraatiotyökalun tyyppi.',
	'MIGRATION_INVALID_DATA_UNDEFINED_TOOL'			=> 'Migraatio on virheellinen. Kohdattiin tuntematon migraatiotyökalu.',
	'MIGRATION_INVALID_DATA_UNDEFINED_METHOD'		=> 'Migraatio on virheellinen. Kohdattiin tuntematon migraatiotyökalun metodi.',

	'MODULE_ERROR'						=> 'Moduulin luonnissa tapahtui virhe: %s',
	'MODULE_EXISTS'						=> 'Moduuli on jo olemassa: %s',
	'MODULE_EXIST_MULTIPLE'				=> 'Annetun isäntämoduulin langname-nimellä on jo useita moduuleja: %s. Yritä käyttää before- ja after-avaimia selvittääksesi moduulin sijainnin.',
	'MODULE_INFO_FILE_NOT_EXIST'		=> 'Tarvittava moduulin info-tiedosto puuttuu: %2$s',
	'MODULE_NOT_EXIST'					=> 'Tarvittavaa moduulia ei löydy: %s',

	'PARENT_MODULE_FIND_ERROR'			=> 'Ei voitu selvittää isäntämoduulin tunnistetta: %s',
	'PERMISSION_NOT_EXIST'				=> 'Oikeusasetusta ”%s” ei yllättäen ole olemassa.',

	'ROLE_ASSIGNED_NOT_EXIST'			=> 'Ryhmälle ”%1$s” määritettyä oikeusroolia ei yllättäen ole olemassa. Roolin ID: ”%2$s”',
	'ROLE_NOT_EXIST'					=> 'Oikeusroolia ”%s” ei yllättäen ole olemassa.',
));
