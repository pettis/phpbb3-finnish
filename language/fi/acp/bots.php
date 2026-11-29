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

// Bot settings
$lang = array_merge($lang, array(
	'BOTS'				=> 'Bottien hallinta',
	'BOTS_EXPLAIN'		=> '”Botit”, ”spiderit” ja ”ryömijät” ovat automaattisia ohjelmia, jotka vierailevat sivustollasi. Hakukoneet käyttävät niitä yleensä omien tietokantojensa päivittämiseen. Botit eivät välttämättä osaa käyttää istuntoja oikein, joten ne voivat vääristää käyttäjien määrää, kuormittaa palvelinta ja joissain tapauksissa jopa epäonnistua sivuston indeksoinnissa. Täällä voit määrittää niille erityisen käyttäjätyypin näiden ongelmien ratkaisemiseksi.',
	'BOT_ACTIVATE'		=> 'Ota käyttöön',
	'BOT_ACTIVE'		=> 'Botti on käytössä',
	'BOT_ADD'			=> 'Lisää botti',
	'BOT_ADDED'			=> 'Uusi botti on lisätty.',
	'BOT_AGENT'			=> 'Agentin vastaavuus',
	'BOT_AGENT_EXPLAIN'	=> 'Merkkijono, joka täsmää botin selaimen agenttiin; osittaiset vastaavuudet ovat sallittuja.',
	'BOT_DEACTIVATE'	=> 'Poista käytöstä',
	'BOT_DELETED'		=> 'Botti on poistettu.',
	'BOT_EDIT'			=> 'Muokkaa botteja',
	'BOT_EDIT_EXPLAIN'	=> 'Täällä voit lisätä tai muokata olemassa olevan botin tietoja. Voit määrittää agentin merkkijonon ja/tai yhden tai useamman IP-osoitteen (tai osoitealueen), joiden perusteella botti tunnistetaan. Ole varovainen, kun määrittelet agentin merkkijonoja tai osoitteita. Voit myös määrittää tyylin ja kielen, joilla botti näkee keskustelufoorumin. Voit mahdollisesti pienentää kaistasi käyttöä antamalla boteille jonkin yksinkertaisen tyylin. Muista myös asettaa asianmukaiset oikeudet erityisryhmälle ”Botit”.',
	'BOT_GROUP'			=> 'Botin ryhmä',
	'BOT_GROUP_EXPLAIN'	=> 'Valitse ryhmä, johon tämä botti kuuluu.',
	'BOT_LANG'			=> 'Botin kieli',
	'BOT_LANG_EXPLAIN'	=> 'Botille näytettävä kieli.',
	'BOT_LAST_VISIT'	=> 'Vieraillut viimeksi',
	'BOT_IP'			=> 'Botin IP-osoite',
	'BOT_IP_EXPLAIN'	=> 'Osittaiset vastaavuudet ovat sallittuja, erota osoitteet toisistaan pilkulla.',
	'BOT_NAME'			=> 'Botin nimi',
	'BOT_NAME_EXPLAIN'	=> 'Käytetään vain omaan tietoosi.',
	'BOT_NAME_TAKEN'	=> 'Tämä nimi on jo käytössä keskustelufoorumillasi, joten sitä ei voi antaa botille.',
	'BOT_NEVER'			=> 'Ei koskaan',
	'BOT_STYLE'			=> 'Botin tyyli',
	'BOT_STYLE_EXPLAIN'	=> 'Tyyli, jolla botti näkee keskustelufoorumin.',
	'BOT_UPDATED'		=> 'Olemassa oleva botti on päivitetty.',

	'ERR_BOT_AGENT_MATCHES_UA'	=> 'Antamasi botin agentti on samankaltainen kuin oman selaimesi agentti. Muokkaa tämän botin agenttia.',
	'ERR_BOT_NO_IP'				=> 'Antamasi IP-osoite on epäkelpo tai isäntänimeä ei saatu selville.',
	'ERR_BOT_NO_MATCHES'		=> 'Anna ainakin yksi IP tai merkkijono, josta botti voidaan tunnistaa.',
	'ERR_BOT_NO_NAME'			=> 'Anna botille nimi.',

	'NO_BOT'		=> 'Antamallasi tunnisteella ei löytynyt botteja.',
	'NO_BOT_GROUP'	=> 'Bottien erityisryhmää ei löytynyt.',
));
